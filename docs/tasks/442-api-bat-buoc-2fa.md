# Task 442: API bắt buộc 2FA khi user đã bật

## Status

**DONE** — đã vá lỗ hổng, verify HTTP thật.

## Nhóm: SYSTEM (API security)

---

## 1. Lỗ hổng phát hiện

Sếp kiểm tra: *"đã có đăng nhập phải auth bằng mã code 6 số, nhưng trên app không có"*.

### Bằng chứng

| Kiểm chứng | Kết quả |
|---|---|
| User `ductn@diepxuan.com` bật 2FA trên web | **CÓ** — *"You have enabled two factor authentication"* |
| Web có route `two-factor-challenge` | Có, hoạt động |
| `POST /api/v1/auth/token` với **chỉ email + password** | **CẤP TOKEN THÀNH CÔNG 51 ký tự** |

**Kết luận:** 2FA trên web bị **vô hiệu hoá hoàn toàn** — API là đường vòng.

### Nguyên nhân

```php
// AuthController::token() — TRƯỚC khi sửa
$user = User::where('email', ...)->first();
if (!$user || !Hash::check($password, $user->password)) { throw ... }
$token = $user->createToken(...);   // ← cấp ngay, không hỏi 2FA
```

Không đọc `two_factor_secret`, không đọc `two_factor_confirmed_at`.

---

## 2. Phương án — Sếp chọn

> **A + cho user chưa bật 2FA login bình thường + thu hồi token cũ + Cache**

### Nguyên tắc

**API không được yếu hơn web.** Nếu web bắt 2FA thì API cũng phải — nhưng không phá vỡ app hiện tại.

### Phân loại trạng thái

Fortify cấu hình `'confirm' => true` → chỉ tính là bật khi **đã confirm**:

| `two_factor_secret` | `two_factor_confirmed_at` | API hành vi |
|---|---|---|
| `null` | `null` | **Cấp token luôn** |
| có | `null` | **Cấp token luôn** (Fortify coi là chưa bật) |
| có | có | **Yêu cầu 2FA** |

---

## 3. Triển khai

### File mới

| File | Vai trò |
|---|---|
| `Support/TwoFactorChallenge.php` | Tạo/đọc/xoá challenge trong Cache, đếm attempts |
| `Exceptions/TwoFactorChallengeException.php` | 422 expired/invalid, 429 too many |
| `Http/Api/V1/TwoFactorController.php` | Verify TOTP + recovery code |
| `Console/Commands/RevokeApiTokens.php` | Thu hồi token cũ |
| `tests/Unit/Packages/Catalog/TwoFactorChallengeTest.php` | 14 tests |

### File sửa

| File | Thay đổi |
|---|---|
| `Http/Api/V1/AuthController.php` | `token()` kiểm 2FA; tách `issueToken()` dùng chung |
| `routes/api.php` | Thêm `POST auth/two-factor` (throttle 5,1) |
| `Providers/CatalogServiceProvider.php` | Đăng ký command |
| `docs/api/AUTH.md` | §2.2b — luồng 2FA chi tiết |
| `docs/api/EXPO.md` | (cần cập nhật màn hình nhập mã) |

### Cấu hình

| Thông số | Giá trị |
|---|---|
| TTL challenge | **5 phút** |
| Số lần thử tối đa | **5** |
| Rate limit route | `throttle:5,1` |
| Cache key | `api:2fa:challenge:{64 ký tự}` |
| Dùng 1 lần | Xoá sau khi thành công |

---

## Checklist

- [x] `TwoFactorChallenge` — Cache, TTL 5 phút, đếm attempts
- [x] `TwoFactorChallengeException` — 422/429
- [x] `AuthController::requiresTwoFactor()` — dùng `two_factor_confirmed_at`
- [x] `AuthController::issueToken()` — tách logic cấp token dùng chung
- [x] `token()` trả `two_factor_required` thay vì cấp token
- [x] `TwoFactorController` — verify TOTP qua Fortify provider
- [x] `TwoFactorController` — verify recovery code (dùng 1 lần)
- [x] Không log mã/challenge
- [x] Route `POST auth/two-factor` throttle 5,1
- [x] Command `api:revoke-tokens` với `--dry-run`, `--user`, `--expired-only`
- [x] Docs `AUTH.md` §2.2b
- [x] Test 14 cases

**Hoàn thành: 12/12 mục (100%)**

---

## 4. Bằng chứng kiểm chứng — HTTP thật

| # | Test | Kết quả |
|---|---|---|
| 1 | `POST auth/token` user đã bật 2FA | **200**, `two_factor_required: true`, `ttl: 300`, `methods: [totp, recovery_code]`, **không có token** |
| 2 | `POST auth/two-factor` mã sai | **422** "Mã xác thực không đúng. Còn 4 lần thử." |
| 3 | Challenge không tồn tại | **422** "Phiên xác thực đã hết hạn." |
| 4 | Nhập sai 5 lần | lần 1-4 = **422**, lần 5 = **429** "Quá nhiều lần thử." |
| 5 | `api:revoke-tokens --dry-run` | **"[DRY-RUN] Sẽ thu hồi 10 token."** |
| 6 | `--user=abc` | Báo lỗi "--user phải là số nguyên" |
| 7 | `--expired-only` | "Không có token nào khớp điều kiện." |

### Web không hồi quy — 15 trang, 0 lỗi

`/simba`, `indmkho` (20 dòng), `indmvt` (3663), `ardmkh` SO (666), `ardmkh` PO (97), `cadmku` (2), `gldmtk` (311), `codmbom` (9), `sovchso3`, `povchpo3`, `cavchca4` (3), `smks`, `sorptbk01`, `farptbcts01`.

### Test

| Bộ | Kết quả |
|---|---|
| `TwoFactorChallengeTest` (mới) | **14 tests, 31 assertions** |
| 6 file test thuần logic | **66 tests, 135 assertions** |

---

## 5. Quy trình deploy

```
1. Merge PR
2. Deploy code
3. php artisan api:revoke-tokens --dry-run    → xem số token
4. php artisan api:revoke-tokens              → thu hồi
5. App nhận 401 ở request kế tiếp → tự logout
6. User đăng nhập lại theo luồng 2 bước
```

**Lưu ý:** bước 4 sẽ đăng xuất **toàn bộ** client. Nên làm ngoài giờ cao điểm.

---

## 6. Việc còn lại

| # | Việc | Ghi chú |
|---|---|---|
| 1 | Cập nhật màn hình đăng nhập app (Expo) | Cần thêm bước nhập mã 6 số |
| 2 | Cập nhật `docs/api/EXPO.md` | Code mẫu React Native |
| 3 | Đổi `CACHE_DRIVER` sang `redis` nếu scale nhiều server | Hiện `file` — OK cho 1 server |

---

## Liên quan

- [`docs/api/AUTH.md`](../api/AUTH.md) §2.2b — luồng 2FA chi tiết
- [`docs/api/EXPO.md`](../api/EXPO.md) — tích hợp app
- [Task 441](441-api-header-company-year.md) — header `X-Company-Id`/`X-Year`
