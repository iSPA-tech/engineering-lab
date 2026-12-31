# SE-001: Câu trả lời ban đầu

## Câu 1

Những điều kiện nào phải luôn đúng, bất kể hệ thống thực hiện thao tác nào?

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

## Câu 2

Nếu tất cả các trường tồn kho đều không âm, có thể kết luận rằng dữ liệu tồn kho là đúng không? Hãy đưa ra một phản ví dụ.

### Trả lời
Dựa trên giả định của đề bài, nếu tất cả các trường tồn kho đều không âm, có thể kết luận sơ bộ dữ liệu tồn kho là đúng kèm điều kiện: tổng `available_stock` + `reserved_stock` + `sold_stock` phải bằng với `total_stock`

- Tuy nhiên, câu hỏi đưa ra khá đánh đố khi nói "tất cả các trường tồn kho", theo cá nhân tiếp cận ban đầu tui hiểu là trường `total_stock` không âm, nhưng nếu 1 trong 3 trường còn lại mang số âm thì sao? Ở luồng nghiệp vụ, liệu rằng `available_stock` / `reserved_stock` / `sold_stock` có được phép mang số âm hay không? Nếu mang số âm thì tính đúng đắn của dữ liệu có còn không? Ví dụ `reserved_stock` mang số âm -1, vậy có nghĩa là "có -1 sản phẩm đang được giữ"; vậy đây là một case về "phản ví dụ" mà câu hỏi đã đưa ra: Nếu tất cả các trường tồn kho (`total_stock`) đều không âm, thì một trong ba trường còn lại mang số âm sẽ khiến cho dữ liệu tồn kho bị sai theo nghiệp vụ(?)
- Nếu "tất cả các trường tồn kho" là bao gồm cả 4 cột `available_stock` / `reserved_stock` / `sold_stock` / `total_stock` thì có thể kết luận dữ liệu tồn kho là đúng với điều kiện  tổng `available_stock` + `reserved_stock` + `sold_stock` phải bằng với `total_stock`

### Lý do và giả định
Lý do kèm trong câu trả lời, giả định liên quan tới trường hợp phân tích nội dung bên trên

### Mức độ chắc chắn
100%

## Câu 3

Bản ghi tồn kho cho biết có 15 đơn vị đang được giữ, trong khi chi tiết các đơn hàng cho biết là 20. Dữ liệu nào sai?
Bạn sẽ điều tra và xử lý chênh lệch này như thế nào?

### Trả lời
Không thể kết luận dữ liệu nào sai dựa trên câu hỏi thiếu dữ kiện.
Điều tra:
- Kiểm tra `reserved_stock` được ghi log thế nào
- Kiểm tra `chi tiết các đơn hàng cho biết là 20` ở đây là thuộc trường `reserved_stock` hay bao gồm cả `sold_stock` (Vì 15+5 = 20)
- kiểm tra trình trạng sản phẩm trong chi tiết đơn hàng có khớp với số lượng `sold_stock` và `reserved_stock` hay không

### Lý do
Có số liệu cho thấy:
Chi tiết các đơn hàng (20) = `reserved_stock` (15) + `sold_stock` (5)

### Giả định
Thiếu quy trình ghi nhận/cập nhật chi tiết đơn hàng cho các sản phẩm thay đổi trạng thái theo `sold_stock` và `reserved_stock`

### Mức độ chắc chắn
90%

## Câu 4

Nếu được thiết kế cơ sở dữ liệu từ đầu, bạn có lưu cả bốn trường này không? Hãy giải thích lý do.

### Trả lời
Có. Nhưng cần bổ sung thêm các trường khác để phù hợp với nghiệp vụ của quản lý kho.

### Lý do
Cả 4 cột này đều có thể làm dạng calculation column, nhưng vẫn có thể để độc lập để tham chiếu nhanh khi cần, do đó vẫn có tác dụng riêng của nó. Tuy nhiên việc cần mở rộng ra để ghi log cho chính xác cũng là một điều đáng cân nhắc trong quản lý tồn kho, vì có thể dễ dàng quản lý được vòng đời của hàng hóa, các mẫu mã, sản phẩm sắp hết hạn sử dụng, tồn kho lâu năm...

### Giả định
Không giả định

### Mức độ chắc chắn
100%

## Câu 5

Frontend, controller, service, model và database, mỗi phần chịu trách nhiệm gì trong việc bảo vệ tính đúng đắn của dữ liệu tồn kho?

### Trả lời
- Frontend: phải tôn trọng dữ liệu được nhận
- Controller: phải luôn kiểm tra dữ liệu đầu vào từ frontend
- Service: phải luôn kiểm tra tính đúng đắn của dữ liệu đầu vào và đầu ra
- Model: phải luôn tôn trọng dữ liệu từ database, kiểm tra logic trước khi cập nhật
- database: phải có cơ chế bảo vệ, rollback, transaction hợp lý để các commit hoạt động trơn tru và không gây nghẽn/lock

### Lý do
Dựa trên mô hình MCV, có thể tui sẽ trả lời sai hoặc hiểu sai về mô hình.

### Giả định
Mọi thứ hoạt động trơn tru, không lỗi, không cố ý gây lỗi

### Mức độ chắc chắn
90%