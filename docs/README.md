# Portal Project Documentation

Documentation index cho Portal Project.

---

## Project Documentation

Tài liệu chung cho toàn bộ dự án.

| File | Mô tả |
|------|-------|
| **[Design System (DESIGN.md)](DESIGN.md)** | Design tokens (color/typography/radius/spacing/components) chuẩn Google Labs `design.md` spec — nguồn sự thật cho AI agents và humans khi build Blade/Livewire UI |
| **[Development Setup](DEVELOPMENT.md)** | Hướng dẫn setup môi trường dev (PHP, Composer, Vite, Mailpit, Redis) |
| **[Simba Docs Mount](SIMBA-DOCS.md)** | Hướng dẫn đọc `simba-docs/` (readonly) để tra cứu logic SimbaERP / SP / field |
| **[Project Conventions](PROJECT_CONVENTIONS.md)** | Quy ước dự án bắt buộc: `ksd`, canonical ARDMKH/dictionary, default khi save ARDMKH |
| **[Workspace Guide](project/workspace-guide.md)** | Cấu trúc thư mục, quy tắc tạo file, Git workflow |
| **[Core Package Loading](project/core-package-loading.md)** | Hệ thống auto-discovery và auto-registration packages |
| **[Package Namespace Conventions](project/package-namespace-conventions.md)** | Quy ước namespace cho 14 packages |
| **[Serve:Dev Commands](project/serve-dev-commands.md)** | Hướng dẫn development server commands |
| **[Model Architecture](project/model-architecture.md)** | Kiến trúc Model 3 lớp (SModel → Simba\Models → Catalog\Models) |

---

## API Documentation

Tài liệu API — **bắt buộc đọc khi làm task chạm API, mobile app, hoặc tích hợp Expo**.

| File | Mô tả |
|------|-------|
| **[API Overview (api/README.md)](api/README.md)** | Kiến trúc tổng thể, **phương án logic song song web + app** (tầng `Actions`/`Queries`/`Data`/`Resources` dùng chung), ma trận tác động, quy ước API, hiện trạng (0/16 endpoint dùng được) |
| **[API Endpoints (api/ENDPOINTS.md)](api/ENDPOINTS.md)** | Chi tiết 16 endpoint hiện có: code, lỗi cụ thể, kết quả test HTTP thật, 5 vấn đề hạ tầng (auth, CORS, 401 JSON, rate limit, versioning) |
| **[API Auth (api/AUTH.md)](api/AUTH.md)** | Thiết kế Sanctum personal access token cho app: luồng, code mẫu, bảo mật, checklist triển khai |
| **[API Expo (api/EXPO.md)](api/EXPO.md)** | Tích hợp app **Expo (React Native)**: cấu hình CORS, `SecureStore` cho token, `apiFetch` wrapper, AuthContext, cấu trúc project, 10 bẫy thường gặp |
| **[API Roadmap (api/ROADMAP.md)](api/ROADMAP.md)** | **Mapping đã kiểm chứng**: 89 màn có component (85 dùng SP, 4 Eloquent) + 404 shell chưa port, đối chiếu `sysMenu` 100% khớp. Kèm endpoint Phase 1 đề xuất |
| **[Mapping đầy đủ (api/_mapping-full.md)](api/_mapping-full.md)** | Bảng 493 route: menuid, route name, tên, kind, nguồn dữ liệu (SP/Eloquent), cờ active |

> **Quan trọng:** API hiện chưa dùng được (0/16 endpoint). Mọi task viết API phải đọc `api/README.md` §4 (kiến trúc) và `api/ROADMAP.md` (đặt tên) trước khi code. **Không tự đặt tên resource** — dùng tiếng Việt kebab-case theo nghiệp vụ SimbaERP (`doi-tuong`, `vat-tu`, `hoa-don-ban`), không dùng `products`/`categories`.

---

## Package Documentation

Tài liệu riêng cho từng package trong `diepxuan/`.

| Package | README | Docs |
|---------|--------|------|
| **laravel-catalog** | [README](../../diepxuan/laravel-catalog/README.md) | - |
| **laravel-core** | [README](../../diepxuan/laravel-core/README.md) | - |
| **laravel-simba** | [README](../../diepxuan/laravel-simba/README.md) | - |
| **laravel-support** | [README](../../diepxuan/laravel-support/README.md) | - |
| **laravel-magento** | [README](../../diepxuan/laravel-magento/README.md) | - |
| **laravel-ronaldjack** | [README](../../diepxuan/laravel-ronaldjack/README.md) | - |
| **laravel-log** | [README](../../diepxuan/laravel-log/README.md) | - |
| **laravel-disreg** | [README](../../diepxuan/laravel-disreg/README.md) | - |
| **laravel-gmail** | [README](../../diepxuan/laravel-gmail/README.md) | - |
| **laravel-scavenger** | [README](../../diepxuan/laravel-scavenger/README.md) | - |
| **laravel-currency** | [README](../../diepxuan/laravel-currency/README.md) | - |
| **laravel-eloquent-composite** | [README](../../diepxuan/laravel-eloquent-composite/README.md) | - |
| **php-charset** | [README](../../diepxuan/php-charset/README.md) | - |

---

## External Documentation (root-level)

| Tài liệu | Link |
|----------|------|
| **AI Agent Guide** | [AI_AGENT_GUIDE.md](../AI_AGENT_GUIDE.md) |
| **Architecture** | [ARCHITECTURE.md](../ARCHITECTURE.md) |
| **Packages Overview** | [PACKAGES.md](../PACKAGES.md) |
| **SOUL** | [SOUL.md](../SOUL.md) |
| **IDENTITY** | [IDENTITY.md](../IDENTITY.md) |

---

## Documentation Structure

```
docs/
├── README.md                    # File này - Documentation index
├── DESIGN.md                    # Design system (DESIGN.md spec alpha)
├── DEVELOPMENT.md               # Setup môi trường dev
├── SIMBA-DOCS.md                # Hướng dẫn đọc simba-docs/ mount
├── PROJECT_CONVENTIONS.md       # Quy ước dự án bắt buộc (ksd, canonical, ARDMKH)
├── project/                     # Project-wide documentation
│   ├── workspace-guide.md
│   ├── core-package-loading.md
│   ├── package-namespace-conventions.md
│   ├── serve-dev-commands.md
│   └── model-architecture.md
└── packages/                    # Package-specific documentation (nếu có)
    └── {package-name}/
        └── ...
```

---

## Documentation Guidelines

### Khi tạo tài liệu mới

1. **Project-wide docs** → `docs/project/`
2. **Package-specific docs** → `diepxuan/{package}/docs/`
3. **Update logs** → `docs/project/UPDATE-YYYY-MM-DD.md`

### Quy tắc đặt tên

- **File names:** lowercase, dash-separated
- **Date format:** `UPDATE-YYYY-MM-DD.md`
- **Package docs:** Theo tên package

### Nội dung tối thiểu

- Mục đích
- Cách sử dụng
- Cấu trúc (nếu áp dụng)
- Examples
- Troubleshooting

---

**Last Updated:** 2026-07-17  
**Maintained by:** Bột
