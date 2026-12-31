# SE-001 · Tra thuật ngữ theo tình huống

Diễn giải ngắn của ChatGPT theo ví dụ trong [bài học](THEORY.md). Các ví dụ chưa được chạy thử.

| Khi cần diễn đạt | Thuật ngữ | Ví dụ |
|---|---|---|
| Điều đúng ở mọi trạng thái hợp lệ | Invariant | A + R + S = 100 |
| Giá trị không cho phép sửa sau khi tạo | Immutability | Mã định danh bất biến |
| Miền giá trị cho phép | Domain constraint | Số nguyên dương |
| Điều kiện suy ra từ điều kiện khác | Redundant constraint | R + S ≤ T nếu A ≥ 0 và tổng đúng |
| Quy tắc chuyển trạng thái | State transition | Thanh toán chuyển hàng đang giữ thành hàng đã bán |
| Trường hợp bác bỏ một khẳng định | Counterexample | Bốn số không âm nhưng sai tổng |
| Điều bắt buộc phải có | Necessary condition | Đúng tổng khi ba nhóm bao phủ toàn bộ kho |
| Điều đã đủ để kết luận | Sufficient condition | R âm đủ bác bỏ tính hợp lệ trong mô hình này |
| Cam kết của thao tác | Design by Contract | Nêu rõ yêu cầu đầu vào và kết quả |
| Điều cần đúng trước khi làm | Precondition | Đơn đang giữ đủ q |
| Điều được đảm bảo khi thành công | Postcondition | Sau hủy, lượng giữ giảm q |
| Phần phải giữ nguyên | Frame condition | Hủy đơn A không đổi lượng giữ đơn B |
| Nguồn được chọn làm căn cứ | Source of truth | Các lượt giữ hợp lệ cho từng đơn |
| Số có thể tính từ dữ liệu khác | Derived data | A = T − R − S |
| Giá trị đã lưu kết quả tính | Materialized value | Tổng giữ được lưu sẵn |
| Bản dữ liệu phục vụ một cách đọc | Projection | Bảng tổng hợp từ biến động |
| Sổ ghi biến động nghiệp vụ | Ledger | Ghi giữ, hủy, hoàn trả |
| Chỉ ghi thêm | Append-only | Giữ bản gốc và thêm dòng điều chỉnh |
| Cập nhật phần thay đổi | Incremental update | Cộng thêm 3 thay vì tính lại cả lịch sử |
| Đối chiếu và giải thích chênh lệch | Reconciliation | Tìm đơn tạo ra phần lệch 5 |
| Dữ liệu cùng thời điểm nhất quán | Consistent snapshot | So hai nguồn trước cùng một lần ghi |
| Dấu vết truy vết | Audit trail | Ai sửa số nào, khi nào, vì sao |
| Dữ liệu cũ | Stale data | Màn hình vẫn báo còn hàng sau khi bán hết |
| Thay đổi cùng thành công hoặc cùng bị hủy | Atomicity | Ghi giữ và đổi số kho trong một giao dịch |
| Mức tách biệt giữa các giao dịch | Isolation level | Quy định các lần đọc có thể thấy thay đổi nào |
| Kết quả phụ thuộc thứ tự thực thi | Race condition | Thanh toán cùng lúc với hết hạn |
| Ghi đè mất cập nhật của bên khác | Lost update | Hai lần giữ 3 nhưng tổng chỉ tăng 3 |
| Trạng thái đổi giữa kiểm tra và sử dụng | TOCTOU | Duyệt bản 1, lúc ghi đã là bản 2 |
| Phát hiện xung đột khi ghi | Optimistic locking | Chỉ ghi nếu phiên bản vẫn khớp |
| Khóa tài nguyên trước thao tác xung đột | Pessimistic locking | Các bên cùng khóa dòng sản phẩm |
| Chờ nhau thành vòng | Deadlock | Mỗi giao dịch giữ một dòng và chờ dòng kia |
| Gửi lại vẫn chỉ có một hiệu lực nghiệp vụ | Idempotency | Cùng giao dịch chỉ chuyển hàng một lần |
| Cột tự tính trong cùng bản ghi | Generated column | Tính A từ T, R, S |
| Một nơi định nghĩa quy tắc | DRY | Dùng chung chính sách giới hạn mua |
| Điểm chuyển giữa các phạm vi tin cậy | Trust boundary | Khi dữ liệu từ agent vào ứng dụng |
| Xác định người gọi | Authentication | Agent nào đang kết nối? |
| Xác định hành động được phép | Authorization | Được đề xuất hay được xác nhận? |
| Cách một việc có thể đem lại lợi ích và chi phí | Trade-off | Đọc nhanh hơn nhưng phải duy trì số lưu sẵn |
