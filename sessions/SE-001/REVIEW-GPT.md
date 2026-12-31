# SE-001 · Phản biện của ChatGPT

31/12/2026 · Bài đang mở. Hãy tự làm [năm câu hỏi](https://github.com/iSPA-tech/engineering-lab/blob/main/labs/SE-001-invariants/questions.vi.md) trước khi đọc tiếp.

Bản này do ChatGPT biên tập từ trao đổi với Vương. Phần phản biện ban đầu diễn ra trước khi đọc Claude. Phần đối chiếu cuối trang được viết sau đó. Vương đã đọc phản biện sơ bộ câu 1 trước khi hoàn tất các câu còn lại. Các ví dụ dưới đây được suy luận trên giấy.

[Đề](https://github.com/iSPA-tech/engineering-lab/blob/main/labs/SE-001-invariants/problem.vi.md) · [Bài làm gốc](https://github.com/iSPA-tech/engineering-lab/blob/df853f0/sessions/SE-001/SESSION.md) · [Claude](https://github.com/iSPA-tech/engineering-lab/blob/main/sessions/SE-001/REVIEW-CLAUDE.md) · [Thảo luận](DISCUSSION.md)

## 1. Một bản ghi có thể sai ở đâu?

Vương đã tìm được quan hệ bảo toàn. Gọi T là số ban đầu, A là số còn bán được, R là số đang giữ và S là số đã bán chưa nhập lại. Với giả định mỗi đơn vị thuộc đúng một nhóm, ta có A + R + S = T. Khi A không âm thì R + S ≤ T tự động đúng.

Thử bộ (T, A, R, S) = (100, 70, −10, 40). Bốn điều kiện số học ban đầu đều qua. Vậy cần kiểm tra riêng R và S không âm. Vương đã bổ sung cả hai trong vòng sau. Quy tắc trả hàng cần xét trạng thái trước thao tác. Mốc giao hàng tự nó chưa cho biết hàng đang nằm ở R hay S.

## 2. Thế nào là một phản ví dụ?

Nếu giả thiết là cả bốn số đều không âm thì ví dụ có R âm không kiểm tra được mệnh đề ấy. Bộ (100, 90, 15, 5) thỏa giả thiết nhưng sai tổng.

Còn nếu thêm điều kiện đúng tổng? Từ (100, 80, 15, 5), thanh toán 5 món đã giữ, quy ước thanh toán chuyển R sang S. Kết quả (100, 75, 15, 10) vẫn đúng tổng. Vương chỉ ra ngay rằng R phải giảm 5. Kết quả cần có là (100, 80, 10, 10). Đây là lý do cần kiểm tra cả thao tác đã xảy ra.

## 3. Khi hai số khác nhau

Trì hoãn kết luận là hợp lý. Thử tách hai khả năng bằng cách kiểm tra từng dòng tạo nên số 20.

- Nếu có 15 đang giữ và 5 đã bán, truy vấn báo cáo có thể đếm nhầm nhóm. Sửa truy vấn, kiểm tra lại trước khi đụng dữ liệu.
- Nếu cả 20 đều đang giữ hợp lệ ở cùng thời điểm, kiểm tra lần cập nhật kho, các lần thử lại và lịch sử hủy. Chưa thể chọn phía đúng chỉ dựa vào tổng.

Phần ban đầu còn thiếu bước xử lý. Trong thảo luận, Vương đề xuất giới hạn bán ở 75. Cách này giảm rủi ro nếu sai lệch thực sự bị chặn ở 5. Lưu lại bằng chứng trước khi điều chỉnh và kiểm tra xem lỗi còn tiếp diễn hay không.

## 4. Lưu bốn trường có sai không?

Đây là một lựa chọn thiết kế. Cần nêu rõ nguồn của từng giá trị, cách ngăn các đường ghi làm lệch số và cách khôi phục khi lịch sử thiếu. Một phương trình cho phép suy ra trường thứ tư khi biết ba trường còn lại. Muốn suy ra cả bốn cần thêm đầu vào độc lập.

Điểm đáng thử là liệu đọc nhanh hơn có bù được chi phí ghi, lưu trữ và chuyển đổi bảng hiện hữu. Chưa có số đo để chọn phương án thắng.

## 5. Ai bảo vệ điều gì?

Controller có thể lọc số lượng sai định dạng. Khi hai khách cùng mua 3 món cuối, cả hai yêu cầu đều có thể hợp lệ. Cần bảo vệ quyết định giữ hàng ngay lúc ghi và xác nhận số dòng thực sự thay đổi. Nếu không giữ được hàng, không được để lại đơn đã xác nhận. Thử lại cùng yêu cầu không được tạo thêm lần giữ.

Phân chia theo tên lớp chưa đủ để kiểm tra thiết kế. Hãy thử đi từ một webhook, một tác vụ hết hạn và một lệnh MCP rồi chỉ ra chỗ chặn mỗi sai phạm.

## Đối chiếu sau khi đọc Claude

| Câu | Điều cần giữ hoặc điều chỉnh |
|---|---|
| 1 | Claude chỉ ra khoảng trống giữa hoàn tiền và nhập lại. ChatGPT đã dùng thanh toán làm mốc bán trong ví dụ. Đây là giả định bổ sung. |
| 2 | Cả hai cùng phân biệt đúng tổng với đúng nghiệp vụ. Claude dùng sự lệch giữa hai nguồn, ChatGPT dùng thao tác thanh toán sai. Hai ví dụ kiểm tra hai lớp khác nhau. |
| 3 | Đồng ý cần tách giả thuyết và bằng chứng. Việc nêu khả năng đếm gộp hợp lý. Chỉ suy ra chắc chắn nguyên nhân từ phép cộng mới là lỗi logic. |
| 4 | Claude bổ sung giá trị kiểm tra chéo của số ban đầu. Nếu tự tính T từ ba số, ta đánh mất mốc 100 trừ khi còn lưu mốc ấy ở nơi khác. |
| 5 | Cụm “không lỗi” mơ hồ. Một lượt chạy bình thường hoàn toàn có thể đi qua các bước kiểm tra và không cần hoàn tác. Chưa đủ cơ sở kết luận người viết tự mâu thuẫn. |

ChatGPT rút lại việc dùng trung bình 96% như thước đo khả năng tự đánh giá. Phép tính đúng nhưng mỗi câu chứa nhiều nhận định khác nhau. Lần sau hãy gắn mức chắc chắn với từng kết luận cần thử.

[Kiến thức](THEORY.md) · [Thuật ngữ](GLOSSARY.md) · [Tự tổng kết](REFLECTION.md) · [Dự đoán](HYPOTHESES.md)
