# Đề bài: một sản phẩm trong kho

[English](problem.md) · [Câu hỏi](questions.vi.md)

## Tình huống

Ban đầu, kho có 100 đơn vị sản phẩm A. Hiện tại, hệ thống đang lưu bản ghi sau:

| Trường | Giá trị |
|---|---:|
| `total_stock` (tổng số lượng) | 100 |
| `available_stock` (còn có thể bán) | 80 |
| `reserved_stock` (đang được giữ) | 15 |
| `sold_stock` (đã bán) | 5 |

## Giả định

- Kho không nhập thêm hàng.
- Không có hàng bị mất hoặc hư hỏng.
- Hàng khách trả lại có thể được nhập lại vào kho.
- `total_stock` là số lượng ban đầu.

## Các thao tác hệ thống hỗ trợ

- Đặt hàng.
- Hủy đơn hàng.
- Hoàn tất thanh toán.
- Trả hàng.
- Thay đổi số lượng trong đơn hàng.
- Tự động hủy việc giữ hàng khi quá hạn mà chưa thanh toán.
- Xử lý webhook thanh toán.
- Nhận webhook bị gửi trùng lặp.
- Xử lý các thao tác diễn ra đồng thời.
