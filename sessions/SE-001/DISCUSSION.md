# SE-001 · Những lần thay đổi cách đặt vấn đề

Ghi chép do ChatGPT biên tập, diễn ý cuộc trao đổi ngày 31/12/2026. Các phương án dưới đây còn chờ kiểm chứng. [Bản phản biện](REVIEW-GPT.md) phân biệt phần ban đầu và phần bổ sung sau khi đọc Claude.

## Từ một bản ghi đến một thao tác

**Vương** bổ sung điều kiện không âm cho ba nhóm hàng. Khi một điều kiện đã suy ra được từ hai điều kiện khác, Vương lo chi phí duy trì quy tắc khi nghiệp vụ thay đổi.

**ChatGPT** đề nghị bỏ thử từng điều kiện và tìm bản ghi sai lọt qua. Một hệ quả có thể hữu ích trong thông báo lỗi dù không cần thêm ràng buộc tương đương vào cùng bảng.

Khi xét thanh toán 5 món đã giữ, Vương phát hiện chương trình đã trừ nhầm A thay vì R. Phép cộng vẫn đúng. Điểm mấu chốt là xác định hàng đi từ nhóm nào sang nhóm nào.

**Đính chính của ChatGPT.** Hai ví dụ nhập thêm và hàng hỏng nằm ngoài đề. Chúng chỉ dùng để thử giới hạn của mô hình. Vương cũng yêu cầu giải thích thuật ngữ bằng câu hỏi thông thường và nói rõ mức độ chi tiết cần trả lời. Thiếu một ý trong câu trả lời ngắn chưa cho biết người viết có biết ý ấy hay không.

## Hai bài tập với CMS

**Xuất bản.** Vương đề xuất so version của job với bài hiện tại. ChatGPT đặt thêm tình huống hai phiên bản đều là 2 nhưng webmaster mới duyệt bản 1. Lúc ghi cần đảm bảo đúng phiên bản được giao, phiên bản hiện hành và phiên bản có phê duyệt còn hiệu lực. Nếu một bản nháp mới có thể tồn tại cạnh bản đang công khai, phải phân biệt hai phiên bản đó.

**Chuyển chủ sở hữu.** Vương quan tâm đến quyền còn sót trong phiên cũ. Đề yêu cầu người cũ vẫn là thành viên. Việc đăng xuất khỏi mọi dự án là đề xuất mở rộng. Cần kiểm tra người cũ mất quyền riêng của chủ sở hữu ở đúng website và các website khác không bị ảnh hưởng.

## Khi lệch năm sản phẩm

**Vương** nghi ngờ lưu đơn thành công nhưng ghi kho thất bại. Khi chưa rõ nguyên nhân, Vương chọn tạm chỉ bán 75 để tránh hủy nhầm đơn hoặc ngừng bán toàn bộ.

**ChatGPT** phân biệt giới hạn bán tạm thời với sửa số liệu chính thức. Năm món bằng 5% số ban đầu và 6,25% số còn bán theo bản ghi. Chưa biết doanh thu mất đi. Nếu lỗi tiếp tục phát sinh, mức dự phòng 5 có thể không đủ.

Vương chọn đọc Inventory khi đặt hàng và định kỳ đối chiếu. Cần xác định nguồn đáng tin cho từng thông tin. Đơn đặt 10 và giữ 7 có thể cùng đúng nếu cho phép giữ một phần. Ví dụ này mở rộng ngoài đề.

### Ngưỡng tự sửa

Vương đã làm rõ ý định. Chỉ xét tự sửa khi **đồng thời** lệch dưới 5% và dưới 10 đơn vị. Lệch 3 trên 10 vẫn phải báo vì tỷ lệ là 30%. Nếu dùng số giữ hợp lệ làm mẫu số, cần quy định riêng khi nó bằng 0. Chỉ áp dụng ngưỡng sau khi đã xác định nguồn sửa đáng tin. Đây là chính sách đề xuất, chưa được thử trên dữ liệu thực tế.

### Khi phiên bản không đổi

Vương đề xuất kiểm tra lại version. Trong ví dụ, Worker B đã thêm 5 vào Reservations nhưng để version của Inventory ở 50. Vì vậy điều kiện version = 50 vẫn đúng với Worker A đang dùng số liệu cũ. Nếu chọn một version chung, mọi đường ghi liên quan phải tăng nó cùng với thay đổi tương ứng. Khi xung đột cần đọc và tính lại.

### 288 lần sửa trong ngày

Vương nhận xét rằng với yêu cầu khớp tức thời, một ngày bình thường nên có 288 lần kiểm tra và 0 lần phải sửa. ChatGPT bổ sung khả năng chính chương trình đối chiếu đếm sai. Cần ghi cả số lần lệch trước khi sửa, chiều lệch, sản phẩm, nguyên nhân và kết quả sau sửa. Chưa đủ bằng chứng để quy lỗi riêng cho hệ thống đơn hàng.

## Một triệu sản phẩm có làm thay đổi lựa chọn?

Vương cân nhắc bốn cột lưu độc lập cùng lịch sử, đặt câu hỏi về chi phí trên bảng lớn và chưa chốt phương án. ChatGPT đề xuất thử cột tự tính. Một triệu dòng sản phẩm khác với một triệu biến động của một sản phẩm. Cần đo riêng đọc theo mã, lọc theo số còn bán, ghi đồng thời và chuyển đổi bảng cũ.

Vương nhận diện độ trễ nếu giao việc tính kho cho tác vụ nền. Cách cập nhật theo biến động mới tránh cộng lại toàn bộ lịch sử cho từng đơn. Khi dùng số tổng hợp để giữ hàng, cần bảo vệ ngay quyết định đó.

**Webhook.** Vương đề xuất một mã giao dịch để chống xử lý trùng. Nếu dùng cùng mã đơn cho mọi biến động sẽ chặn cả hoàn trả hợp lệ lần hai. Hai tác vụ có thể cùng thấy mã chưa tồn tại. Việc ghi mã duy nhất và thay đổi kho phải cùng thành công hoặc cùng bị hủy.

**Mất lịch sử.** Vương đề xuất đối chiếu đơn, sổ biến động và kho. Nếu cả ba cùng xuất phát từ một đầu vào sai, chúng vẫn có thể khớp. Hãy dựng thử trạng thái ở nơi riêng trước khi ghi đè dữ liệu đang phục vụ khách.

## Từ trình duyệt đến MCP

Vương phân biệt việc kiểm tra ở nơi nhận yêu cầu với sự tin cậy trong nội bộ. Khi MCP gọi thẳng PHP, lớp xử lý nghiệp vụ không thể mặc định dữ liệu đã đi qua biểu mẫu HTTP. Cần xác định ai đang thao tác, thay mặt ai, được làm gì và có cần phê duyệt không.

Trong ví dụ, agent chỉ được đề xuất nhưng gửi trạng thái đã xác nhận. Dữ liệu đúng kiểu và kho đủ hàng vẫn chưa trao quyền xác nhận cho agent. Đây là tình huống giả định, không phải kết quả kiểm tra mã nguồn iSPA CMS.

## Còn mở

Khi nào ghi nhận bán? Đơn đã thanh toán nhưng chưa giao được hoàn tác thế nào? Hàng khách trả đang chờ nhập lại thuộc nhóm nào? Cần chốt các quy ước này trước khi viết kiểm thử.

[Tự tổng kết](REFLECTION.md) · [Dự đoán trước khi chạy](HYPOTHESES.md)
