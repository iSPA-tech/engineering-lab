# Đề bài: một sản phẩm trong kho

[English](problem.md) · [Câu hỏi](questions.vi.md)

## Tình huống

Ban đầu, kho có 100 đơn vị sản phẩm A. Tại thời điểm này, hệ thống đang lưu bản ghi sau:

| Trường | Giá trị |
|---|---:|
| `total_stock` (tổng tồn kho) | 100 |
| `available_stock` (có thể bán) | 80 |
| `reserved_stock` (đang giữ chỗ) | 15 |
| `sold_stock` (đã bán) | 5 |

## Giả định

- Kho không nhập thêm hàng.
- Không có hàng bị mất hoặc hư hỏng.
- Hàng khách trả lại có thể nhập lại vào kho để bán tiếp.
- `total_stock` là số lượng ban đầu.

## Các thao tác hệ thống hỗ trợ

- Đặt hàng.
- Hủy đơn hàng.
- Hoàn tất thanh toán.
- Trả hàng.
- Thay đổi số lượng trong đơn hàng.
- Tự động hủy giữ chỗ khi quá hạn mà chưa thanh toán.
- Xử lý webhook thanh toán.
- Nhận webhook bị gửi trùng.
- Xử lý nhiều thao tác cùng lúc.
