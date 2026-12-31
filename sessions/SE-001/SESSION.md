## Câu 1

### Trả lời
- `available_stock` không được phép <0
- `total_stock` là bất biến trừ khi có lệnh nhập hàng thêm
- tổng số lượng của `reserved_stock` và `sold_stock` phải <= `total_stock`
- tổng `available_stock` + `reserved_stock` + `sold_stock` phải bằng với `total_stock`
- khi khách hàng trả lại hàng, chỉ điều chỉnh `available_stock` và `reserved_stock` + `sold_stock` tùy thuộc vào khách trả lại hàng ở điều kiện nào

### Lý do
- dựa trên điều kiện giả định ràng buộc các trường hợp

### Giả định
- trong trường hợp khách bấm trả hàng trước khi giao -> `reserved_stock` sẽ được cập nhật lại cùng với `available_stock`
- trong trường hợp khách nhận hàng rồi yêu cầu trả hàng -> `sold_stock` sẽ được cập nhật lại cùng với `available_stock`

### Mức độ chắc chắn
100%