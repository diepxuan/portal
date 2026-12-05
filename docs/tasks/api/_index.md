# API Documentation theo Task

Thư mục này ghi lại **những API đã xuất cho từng task**.

## Quy ước

| Mục | Quy ước |
|---|---|
| Tên file | `{task-id}.md` — khớp ID task gốc (vd `056.md` cho task 056) |
| Nội dung | Checklist API đã làm: endpoint, method, URL, trạng thái |
| Liên kết | Task gốc (`docs/tasks/{id}-*.md`) phải có dòng `**API docs:** api/{id}.md` |

## Cách Task Manager dùng

1. `TaskRepository` đọc `docs/tasks/{id}-*.md`, tìm dòng `**API docs:** api/{id}.md`
2. Nếu có → task được gắn tag **`[api]`** màu xanh
3. Khi mở panel chi tiết → hiển thị thêm khối **"API đã làm"** với checklist đọc từ `api/{id}.md`
4. % hoàn thành API hiển thị riêng, không lẫn với checklist của task gốc

## Khi nào tạo file

Khi làm API cho một task đã có (task port màn hình web), tạo `api/{id}.md` ghi rõ:

- Endpoint nào đã xuất
- Method + URL đầy đủ
- Nguồn dữ liệu (Query/SP)
- Trạng thái từng endpoint (xong / chưa)
