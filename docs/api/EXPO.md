# Portal API — Tích hợp Expo (React Native)

> Hướng dẫn cụ thể để app **Expo** kết nối Portal API: cấu hình, xác thực, lưu token, gọi API, và các bẫy thường gặp.
>
> Cập nhật: 2026-11-28 · Đối tượng: Expo SDK 51+ (React Native 0.74+)

---

## 1. Bối cảnh — Expo cần gì từ Portal

| Expo cần | Portal hiện có | Khoảng cách |
|---|---|---|
| JSON API đọc dữ liệu | ❌ 0 endpoint dùng được | Phải xây (xem [ROADMAP](ROADMAP.md)) |
| Bearer token auth | ⚠️ Sanctum đã cài, chưa bật `HasApiTokens` | Bật + endpoint cấp token |
| CORS (nếu chạy Expo Web) | ❌ Chưa có `config/cors.php` | Tạo config |
| 401 JSON thay vì redirect | ❌ Đang trả 302 | Sửa `bootstrap/app.php` |
| Endpoint `/me` để test auth | ❌ Chưa có | Viết mới |

**Kết luận: Expo chưa kết nối được Portal ở thời điểm này.** Cần Phase 0 (nền tảng) trước.

---

## 2. Đặc điểm Expo ảnh hưởng đến thiết kế API

| Đặc điểm Expo | Ảnh hưởng đến Portal |
|---|---|
| **Không bị CORS khi chạy native** (iOS/Android) | CORS chỉ cần cho **Expo Web** (`expo start --web`) |
| **Không có cookie jar mặc định** | Phải dùng **Bearer token**, không dùng session cookie |
| **Chạy trên thiết bị thật → cần IP/domain public** | Dev phải dùng `portal.diepxuan.corp` hoặc tunnel, không dùng `localhost` |
| **SecureStore cho token** | Token lưu Keychain/Keystore, không AsyncStorage |
| **OTA update** | Version API phải ổn định, không breaking giữa các bản app đã phát hành |
| **Deep linking** | Có thể dùng cho luồng reset password / xác nhận |
| **Không có `window`** | Không dùng Sanctum SPA mode (dựa vào cookie) |

---

## 3. Cấu hình Portal cho Expo

### 3.1. Bật Sanctum token

```php
// app/Models/User.php
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;   // ← thêm
}
```

### 3.2. Tạo `config/cors.php`

Hiện Portal **chưa có** file này. Cần tạo:

```php
<?php
// config/cors.php

return [
    'paths' => ['api/*'],

    'allowed_methods' => ['*'],

    'allowed_origins' => [
        // Expo Web dev server
        'http://localhost:8081',
        'http://localhost:19006',
        // Expo Web production (nếu deploy)
        env('APP_URL', 'https://portal.diepxuan.io.vn'),
    ],

    // Cho phép origin động ở môi trường dev (Expo đổi port liên tục)
    'allowed_origins_patterns' => app()->environment('local')
        ? ['#^http://localhost:\d+$#', '#^http://192\.168\.\d+\.\d+:\d+$#']
        : [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    // Bearer token → KHÔNG cần credentials (cookie)
    'supports_credentials' => false,
];
```

> **Quan trọng:** `supports_credentials => false` vì dùng Bearer token. Nếu để `true` mà `allowed_origins => ['*']` thì browser sẽ từ chối.

### 3.3. Trả 401 JSON thay vì 302

```php
// bootstrap/app.php
->withExceptions(function (Exceptions $exceptions): void {
    $exceptions->shouldRenderJsonWhen(
        fn (Request $request) => $request->is('api/*') || $request->expectsJson()
    );
})
```

Nếu không sửa, Expo gọi API không token sẽ nhận HTML trang login (302) thay vì `401 {"message":"Unauthenticated."}` → rất khó debug.

### 3.4. Sanctum stateful domains

`config/sanctum.php` hiện có:

```php
'stateful' => explode(',', env('SANCTUM_STATEFUL_DOMAINS', sprintf(
    '%s%s',
    'localhost,localhost:3000,127.0.0.1,127.0.0.1:8000,::1',
    Sanctum::currentApplicationUrlWithPort()
))),
```

**Với Expo dùng token, KHÔNG cần thêm domain Expo vào `stateful`** — vì token auth không dùng cookie/CSRF. Chỉ thêm nếu dùng Sanctum SPA mode (không khuyến nghị cho Expo).

---

## 4. Code mẫu phía Expo

### 4.1. Cấu hình API client

```typescript
// src/api/client.ts
import * as SecureStore from 'expo-secure-store';

const BASE_URL = __DEV__
  ? 'http://portal.diepxuan.corp'      // dev: domain nội bộ
  : 'https://portal.diepxuan.io.vn';   // production

const TOKEN_KEY = 'portal_access_token';

export async function getToken(): Promise<string | null> {
  return SecureStore.getItemAsync(TOKEN_KEY);
}

export async function setToken(token: string): Promise<void> {
  await SecureStore.setItemAsync(TOKEN_KEY, token);
}

export async function clearToken(): Promise<void> {
  await SecureStore.deleteItemAsync(TOKEN_KEY);
}

export class ApiError extends Error {
  constructor(
    public status: number,
    message: string,
    public errors?: Record<string, string[]>,
  ) {
    super(message);
  }
}

export async function apiFetch<T>(
  path: string,
  options: RequestInit = {},
): Promise<T> {
  const token = await getToken();

  const res = await fetch(`${BASE_URL}/api/v1${path}`, {
    ...options,
    headers: {
      'Accept': 'application/json',          // ← BẮT BUỘC: để Laravel trả JSON
      'Content-Type': 'application/json',
      ...(token ? { Authorization: `Bearer ${token}` } : {}),
      ...options.headers,
    },
  });

  if (res.status === 401) {
    await clearToken();
    throw new ApiError(401, 'Phiên đăng nhập đã hết hạn.');
  }

  const body = await res.json().catch(() => ({}));

  if (!res.ok) {
    throw new ApiError(res.status, body.message ?? 'Lỗi không xác định.', body.errors);
  }

  return body as T;
}
```

> **`Accept: application/json` là bắt buộc.** Thiếu header này, Laravel sẽ trả 302 redirect về `/login` thay vì 401 JSON (xem [ENDPOINTS §6.1](ENDPOINTS.md)).

### 4.2. Đăng nhập

```typescript
// src/api/auth.ts
import { apiFetch, setToken } from './client';

interface LoginResponse {
  token: string;
  abilities: string[];
  expires_at: string;
  user: { id: number; name: string; email: string };
}

export async function login(email: string, password: string): Promise<LoginResponse> {
  const res = await apiFetch<LoginResponse>('/auth/token', {
    method: 'POST',
    body: JSON.stringify({
      email,
      password,
      device_name: `expo-${Platform.OS}`,   // "expo-ios" / "expo-android"
    }),
  });

  await setToken(res.token);

  return res;
}

export async function logout(): Promise<void> {
  try {
    await apiFetch('/auth/revoke', { method: 'POST' });
  } finally {
    await clearToken();
  }
}
```

### 4.3. Context quản lý auth

```typescript
// src/contexts/AuthContext.tsx
import { createContext, useContext, useEffect, useState } from 'react';
import { getToken } from '../api/client';
import { login as apiLogin, logout as apiLogout } from '../api/auth';

interface User {
  id: number;
  name: string;
  email: string;
}

interface AuthContextValue {
  user: User | null;
  loading: boolean;
  signIn: (email: string, password: string) => Promise<void>;
  signOut: () => Promise<void>;
}

const AuthContext = createContext<AuthContextValue | null>(null);

export function AuthProvider({ children }: { children: React.ReactNode }) {
  const [user, setUser] = useState<User | null>(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    (async () => {
      const token = await getToken();

      if (token) {
        try {
          const res = await apiFetch<{ data: User }>('/me');
          setUser(res.data);
        } catch {
          // token hết hạn hoặc không hợp lệ → coi như chưa đăng nhập
        }
      }

      setLoading(false);
    })();
  }, []);

  const signIn = async (email: string, password: string) => {
    const res = await apiLogin(email, password);
    setUser(res.user);
  };

  const signOut = async () => {
    await apiLogout();
    setUser(null);
  };

  return (
    <AuthContext.Provider value={{ user, loading, signIn, signOut }}>
      {children}
    </AuthContext.Provider>
  );
}

export function useAuth() {
  const ctx = useContext(AuthContext);

  if (!ctx) throw new Error('useAuth phải nằm trong AuthProvider');

  return ctx;
}
```

### 4.4. Gọi API danh sách

```typescript
// src/api/doiTuong.ts
import { apiFetch } from './client';

export interface DoiTuong {
  ma_kh: string;
  ten_kh: string;
  dia_chi: string;
  dien_thoai: string;
  is_kh: boolean;
  is_ncc: boolean;
  is_nv: boolean;
}

export async function listDoiTuong(params: {
  module?: 'ar' | 'ap' | 'ca';
  search?: string;
  page?: number;
}): Promise<{ data: DoiTuong[]; meta: any }> {
  const qs = new URLSearchParams();

  if (params.module) qs.set('module', params.module);
  if (params.search) qs.set('search', params.search);
  if (params.page) qs.set('page', String(params.page));

  return apiFetch(`/doi-tuong?${qs.toString()}`);
}
```

---

## 5. Các bẫy với Expo & cách tránh

| # | Bẫy | Triệu chứng | Cách tránh |
|---|---|---|---|
| 1 | Thiếu `Accept: application/json` | Nhận HTML login, 302 | Luôn set header trong `apiFetch` |
| 2 | Dùng `localhost` trên thiết bị thật | `Network request failed` | Dùng `portal.diepxuan.corp` hoặc IP LAN |
| 3 | Lưu token vào `AsyncStorage` | Token bị đọc được trên máy root/jailbreak | Dùng `expo-secure-store` |
| 4 | Không xử lý 401 | App "treo" ở màn hình trắng | Interceptor clear token + về login |
| 5 | Token hết hạn giữa phiên | Mọi request fail | Refresh token hoặc logout + thông báo |
| 6 | CORS khi test Expo Web | `blocked by CORS policy` | Cấu hình `config/cors.php` (mục 3.2) |
| 7 | Gọi `http://` trên iOS | ATS chặn | Dev: cấu hình ATS exception; Prod: bắt buộc https |
| 8 | Response SP trả cột SQL | Field không khớp TypeScript type | API phải có Resource map rõ ràng |
| 9 | Timezone lệch | Ngày hiển thị sai | API trả ISO 8601 kèm offset, app parse bằng `date-fns`/`dayjs` |
| 10 | Số thực mất precision | Tiền `23750002` thành `23750002.0000001` | API trả số đã round, app format theo locale VN |

---

## 6. Dev workflow với Expo

### 6.1. Kết nối thiết bị thật

```bash
# Portal chạy trên domain nội bộ
http://portal.diepxuan.corp

# Thiết bị thật phải cùng mạng LAN và resolve được domain này
# Nếu không dùng được, chạy tunnel:
expo start --tunnel
```

Nếu `portal.diepxuan.corp` chỉ resolve trong mạng nội bộ, thiết bị di động ngoài mạng cần VPN hoặc dùng IP trực tiếp:

```typescript
const BASE_URL = __DEV__
  ? 'http://10.0.0.122'    // IP server nội bộ
  : 'https://portal.diepxuan.io.vn';
```

### 6.2. Test CORS (chỉ khi dùng Expo Web)

```bash
# Kiểm tra CORS preflight
curl -i -X OPTIONS http://portal.diepxuan.corp/api/v1/me \
  -H "Origin: http://localhost:8081" \
  -H "Access-Control-Request-Method: GET"
```

Kỳ vọng: `204` + header `Access-Control-Allow-Origin`.

### 6.3. Test auth flow

```bash
# 1. Lấy token
curl -X POST http://portal.diepxuan.corp/api/v1/auth/token \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"email":"ductn@diepxuan.com","password":"***","device_name":"expo-android"}'

# 2. Dùng token
curl http://portal.diepxuan.corp/api/v1/me \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <token>"
```

---

## 7. Cấu trúc project Expo đề xuất

```
app/
├── app/                          # Expo Router (file-based routing)
│   ├── (auth)/
│   │   ├── _layout.tsx
│   │   └── login.tsx
│   ├── (app)/
│   │   ├── _layout.tsx           # protected layout
│   │   ├── index.tsx             # dashboard
│   │   ├── doi-tuong/
│   │   │   ├── index.tsx         # danh sách
│   │   │   └── [maKh].tsx        # chi tiết
│   │   ├── hoa-don-ban/
│   │   │   ├── index.tsx
│   │   │   └── [sttRec].tsx
│   │   └── bao-cao/
│   │       └── ton-kho.tsx
│   └── _layout.tsx               # AuthProvider + QueryClient
├── src/
│   ├── api/
│   │   ├── client.ts             # fetch wrapper + token
│   │   ├── auth.ts
│   │   ├── doiTuong.ts
│   │   ├── hoaDonBan.ts
│   │   └── vatTu.ts
│   ├── contexts/
│   │   └── AuthContext.tsx
│   ├── hooks/
│   │   └── useDoiTuong.ts        # TanStack Query hooks
│   └── types/
│       └── api.ts                # TypeScript types khớp API Resource
├── app.json
└── package.json
```

---

## 8. Checklist tích hợp

### Phía Portal (phải làm trước)

- [ ] `HasApiTokens` trên `User`
- [ ] `config/cors.php` tạo mới (mục 3.2)
- [ ] `bootstrap/app.php` render JSON cho `api/*`
- [ ] `POST /api/v1/auth/token` hoạt động
- [ ] `POST /api/v1/auth/revoke` hoạt động
- [ ] `GET /api/v1/me` trả đúng user
- [ ] `throttle:5,1` cho login, `throttle:60,1` cho resource
- [ ] Test: không token → **401 JSON** (không phải 302)
- [ ] Test: CORS preflight từ `http://localhost:8081` → 204

### Phía Expo

- [ ] `expo-secure-store` đã cài (`npx expo install expo-secure-store`)
- [ ] `apiFetch` luôn gửi `Accept: application/json`
- [ ] Token lưu SecureStore, không AsyncStorage
- [ ] Xử lý 401 → clear token + redirect login
- [ ] `BASE_URL` đúng môi trường (`__DEV__` check)
- [ ] Thiết bị thật resolve được domain Portal
- [ ] Test login trên iOS + Android thật (không chỉ simulator)
- [ ] Test mất mạng → hiển thị lỗi thân thiện, không crash

---

## 9. Đề xuất ưu tiên triển khai

Với Expo, app cần **read trước, write sau**:

| Giai đoạn app | Endpoint Portal cần | Phase |
|---|---|---|
| Đăng nhập | `auth/token`, `auth/revoke`, `me` | **0** |
| Xem danh sách đối tượng | `doi-tuong` | 1 |
| Xem danh mục vật tư/kho | `vat-tu`, `kho` | 1 |
| Xem hóa đơn | `hoa-don-ban`, `hoa-don-mua` | 1 |
| Xem công nợ | `bao-cao/cong-no-*` | 1 |
| Tạo hóa đơn | `POST hoa-don-ban` | 2 |
| Xem báo cáo | `bao-cao/*` | 3 |

**Khuyến nghị: làm Phase 0 + Phase 1 trước** để app có bản dùng được (read-only), sau đó mới mở write.

---

## Liên quan

- [`README.md`](README.md) — kiến trúc tổng thể
- [`AUTH.md`](AUTH.md) — thiết kế auth chi tiết (Sanctum)
- [`ENDPOINTS.md`](ENDPOINTS.md) — hiện trạng API + lỗi hạ tầng
- [`ROADMAP.md`](ROADMAP.md) — mapping kiểm chứng màn hình ↔ SP, endpoint Phase 1
- `config/cors.php` (cần tạo), `config/sanctum.php`, `bootstrap/app.php`
