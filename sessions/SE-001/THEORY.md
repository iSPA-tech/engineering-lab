# SE-001 · Đúng tổng rồi thì còn sai ở đâu?

Ghi chú học tập do ChatGPT tổng hợp. Số liệu dưới đây dùng để suy luận. Chưa chạy thí nghiệm.

## 1. Xác định điều cần bảo vệ

Kho có T = 100 sản phẩm. A còn bán được, R đang giữ, S đã bán ròng. Ta giả định hàng thuộc đúng một nhóm tại mỗi lần hoàn tất thao tác. Quy ước thử nghiệm là thanh toán thành công chuyển R sang S, hàng trả đủ điều kiện nhập lại chuyển S sang A. Nếu hàng chờ kiểm định không nằm trong ba nhóm, phải sửa mô hình trước khi dùng công thức.

Với sản phẩm đếm theo chiếc, các giá trị là số nguyên, có giá trị xác định và thỏa:

- T = 100.
- A, R và S đều không âm.
- A + R + S = T.

Điều kiện vẫn đúng dù từng con số thay đổi được gọi là điều kiện bất biến (invariant). T = 100 cũng là một điều kiện bất biến. Từ phương trình và A ≥ 0 suy ra R + S ≤ T. Nếu tính A từ ba cột khác, cần tiếp tục chặn trường hợp R + S > T.

## 2. Mô tả thao tác

Trước khi bắt đầu cần điều gì (precondition)? Khi thành công phải đảm bảo điều gì (postcondition)? Những gì phải giữ nguyên (frame condition)?

Giả sử q nguyên dương, các lệnh thuộc đúng đơn, đúng sản phẩm và đã được phép. Các điều kiện trong bảng chỉ nêu phần riêng của từng thao tác.

| Thao tác | Điều kiện trước | ΔA | ΔR | ΔS |
|---|---|---:|---:|---:|
| Giữ hoặc tăng lượng giữ | A ≥ q, đơn cho phép giữ | −q | +q | 0 |
| Hủy hoặc giảm | Chính đơn còn giữ ít nhất q | +q | −q | 0 |
| Thanh toán | Còn giữ đủ q, giao dịch hợp lệ chưa áp dụng | 0 | −q | +q |
| Nhập lại hàng trả | Còn đủ q đã bán được phép trả và nhập lại | +q | 0 | −q |
| Hết hạn | Đơn chưa thanh toán, đã hết hạn, còn giữ q | +q | −q | 0 |
| Nhận lại cùng giao dịch | Đã áp dụng, nội dung khớp | 0 | 0 | 0 |

Mỗi dòng có tổng biến động bằng 0. Điều này chứng minh bảo toàn tổng cho các phép chuyển nêu trên. Nó chưa chứng minh đúng đơn, đúng thời điểm hay đúng số lần. Cần kiểm tra thêm lượng giữ của từng đơn và đối chiếu tổng R với các lượt giữ còn hiệu lực nếu mô hình yêu cầu hai bên khớp tức thời.

## 3. Kiểm tra một kết luận

Muốn bác bỏ “nếu P thì Q”, tìm một trường hợp P đúng, Q sai. Muốn bác bỏ “mọi số không âm thì kho đúng”, không được dùng số âm. Muốn bác bỏ “mọi số không âm và tổng đúng thì kho đúng”, giữ cả hai điều kiện rồi tìm một thao tác sai. Xem [hai phản ví dụ](REVIEW-GPT.md).

## 4. Đối chiếu và khôi phục

Đọc số 15 trước lúc đơn mới ghi thành công rồi đọc 20 sau đó có thể tạo chênh lệch giả. Trước khi sửa, thống nhất sản phẩm, trạng thái, thời điểm và cách tính. Cộng số lượng của từng dòng thay vì đếm dòng.

Nếu vẫn lệch, giữ bằng chứng trước sửa, phân biệt truy vấn đếm nhầm với dữ liệu ghi thiếu. Xác định nguồn chính thức cho từng thông tin. Tính thử, kiểm tra dữ liệu chưa đổi trong lúc tính, ghi điều chỉnh có lý do rồi đối chiếu lại. Nếu chưa xác định được số đúng, tạm giảm rủi ro và chuyển cho người điều tra.

## 5. Đặt quy tắc đúng chỗ

| Quy tắc | Cách bảo vệ đề xuất | Cách thử |
|---|---|---|
| Số lượng đặt dương | Giao diện báo sớm, đầu vào nghiệp vụ kiểm tra, bảng dòng đơn chặn giá trị trống hoặc không dương | Gửi qua MCP và thử ghi trực tiếp trên kho thử |
| Hủy đúng đơn | Nghiệp vụ kiểm tra lượng chính đơn còn giữ khi ghi | Kho giữ 15, đơn giữ 5, yêu cầu hủy 10 |
| Không giữ vượt kho | Ghi có điều kiện và kiểm tra kết quả trong cùng giao dịch với bản ghi giữ | Hai khách cùng mua ba món cuối |
| Không áp dụng hai lần | Mã duy nhất ở cấp giao dịch cùng với cập nhật kho trong một lần ghi trọn vẹn | Hai worker cùng nhận một giao dịch |
| Không xác nhận vượt quyền | Luồng nghiệp vụ chung kiểm tra quyền, phạm vi và phê duyệt | Agent chỉ được đề xuất nhưng yêu cầu xác nhận |

Một giao dịch chỉ bao trùm các bước được đưa vào nó. Nếu quên ghi lịch sử, việc ghi thành công các bước còn lại không tự phát hiện được thiếu sót đó. Cần kiểm thử cả trạng thái sau cùng của từng bảng.

## 6. Chọn cách lưu

Để so sánh công bằng, giữ cùng yêu cầu lịch sử khi thử bốn phương án. A lưu cả bốn trường và chặn sai tổng. B tính A khi đọc. C1 dùng cột tự tính khi đọc, C2 dùng cột tự tính khi ghi và lưu kết quả. Các biểu thức này chỉ xét cùng dòng. Cộng lại sổ biến động là bài toán khác.

Khi thêm cột vào bảng có sẵn, đo riêng thời gian chuyển đổi, dung lượng tạm và ảnh hưởng tới ghi đồng thời. Khi đã vận hành, đo riêng đọc theo mã, lọc và sắp xếp, cập nhật nhiều mặt hàng và tranh chấp trên cùng sản phẩm.

Tài liệu đối chiếu cho MySQL 8.4, không suy rộng cho mọi môi trường hosting:

- [Cột tự tính](https://dev.mysql.com/doc/refman/8.4/en/create-table-generated-columns.html)
- [Thay đổi cấu trúc bảng InnoDB](https://dev.mysql.com/doc/refman/8.4/en/innodb-online-ddl-operations.html)
- [Ràng buộc CHECK](https://dev.mysql.com/doc/refman/8.4/en/create-table-check-constraints.html)

[Tra thuật ngữ](GLOSSARY.md) · [Dự đoán](HYPOTHESES.md)
