# Phản biện độc lập cho SE-001 (Claude)

Đây là phản biện độc lập do AI viết (Claude Opus 5.6, ngày 31/12/2026). Nội dung có thể chứa nhận định sai và cần được
kiểm chứng trước khi sử dụng. Tài liệu này không phải lời giải chính thức và không thay đổi trạng thái của bài học.

Phản biện dựa trên [đề bài](../../labs/SE-001-invariants/problem.vi.md),
[câu hỏi](../../labs/SE-001-invariants/questions.vi.md) và [câu trả lời ban đầu](SESSION.md) của tác giả repository,
theo nội dung tại commit `df853f0`. Trong quá trình viết, AI không đọc phản biện nào khác, không chạy thí nghiệm và
không đánh giá trình độ của tác giả. Khi một ý không xuất hiện trong câu trả lời, tài liệu chỉ ghi nhận rằng ý đó chưa
được trình bày.

SE-001 vẫn là bài đang mở. Nếu muốn tự làm, bạn nên trả lời năm câu hỏi trước khi đọc tiếp. Các phản ví dụ được đặt
trong khối thu gọn để người đọc có thể tự tìm trước.

## Tổng quan

| Loại nhận xét | Nội dung | Câu |
|---|---|---|
| Sai về mặt logic | Dùng số âm làm phản ví dụ cho một mệnh đề có điều kiện là mọi trường đều không âm | 2 |
| Sai về mặt logic | Xem đẳng thức tổng là đủ để kết luận dữ liệu đúng | 2 |
| Sai về mặt logic | Dùng phép cộng 15 + 5 = 20 làm lý do và dùng một nguyên nhân chưa kiểm tra làm giả định | 3 |
| Sai về mặt logic | Giả định "không lỗi" mâu thuẫn với các biện pháp bảo vệ trong cùng câu trả lời | 5 |
| Thiếu thông tin | Điều kiện riêng cho `reserved_stock` và `sold_stock` | 1 |
| Thiếu thông tin | Cách xử lý chênh lệch sau khi điều tra | 3 |
| Thiếu thông tin | Cái giá của việc lưu cả bốn trường và nguồn để tính ra chúng | 4 |
| Thiếu thông tin | Quy tắc cụ thể mà từng phần phải bảo vệ | 5 |
| Thiếu thông tin | Nghĩa của các từ "calculation column" và "lock" trong câu trả lời | 4, 5 |
| Lựa chọn thiết kế | Lưu cả bốn trường, phân chia việc kiểm tra giữa controller, service và model | 4, 5 |
| Ngoài phạm vi đề bài | Nhập thêm hàng, hạn sử dụng, mẫu mã, tồn kho lâu năm | 1, 4 |

## Câu 1

### Cách tiếp cận

Tác giả đưa ra bốn điều kiện về các con số trong bản ghi, sau đó thêm một quy tắc cập nhật khi khách trả hàng. Phần giả
định phân biệt hai trường hợp là trả hàng trước khi giao và trả hàng sau khi đã nhận.

### Nhận định chính xác

- Đẳng thức `available_stock + reserved_stock + sold_stock = total_stock` khớp với số liệu và các giả định của đề bài.
  Đẳng thức này nối cả bốn trường với nhau, thay vì xét riêng từng trường.
- Theo đề bài, `total_stock` là số lượng ban đầu và kho không nhập thêm hàng, nên giá trị này không đổi.
- `available_stock` không âm là điều kiện hợp lý, vì trường này được định nghĩa là số lượng còn có thể bán.
- Việc trả hàng được xét theo trạng thái của đơn vị hàng tại thời điểm trả.

### Nhận định chưa chính xác

Phản biện này không tìm thấy lỗi logic trong bốn điều kiện đầu tiên. Có hai điểm chưa chặt chẽ về cách trình bày:

- Ý thứ ba (`reserved_stock + sold_stock <= total_stock`) không sai, nhưng không bổ sung ràng buộc mới. Khi đẳng thức
  tổng đã đúng, ý này tương đương với `available_stock >= 0`, tức là ý thứ nhất.
- Ý thứ năm mô tả cách một thao tác thay đổi các con số. Đề bài lại hỏi về những điều kiện luôn đúng, bất kể thao tác
  nào vừa diễn ra. Đây là hai loại phát biểu khác nhau. Quy tắc trả hàng có thể đúng, nhưng chưa phải là một điều kiện
  như vậy.

### Chưa đủ thông tin để kết luận

- Thiếu thông tin trong câu trả lời: chỉ `available_stock` có điều kiện không âm. Ở câu 2, tác giả đã nhận ra rằng
  `reserved_stock = -1` là không hợp lý, nên có thể đây chỉ là một ý chưa được ghi vào câu 1.
- Cả bốn điều kiện đều chỉ nói về các con số trong bản ghi. Câu trả lời chưa cho biết bản ghi có phải khớp với dữ liệu
  nào bên ngoài nó hay không.
- Đề bài không nói khi nào một đơn vị chuyển từ `reserved_stock` sang `sold_stock`. Vì vậy chưa thể kết luận quy tắc trả
  hàng trong phần giả định là đúng hay sai.
- Ngoại lệ "trừ khi có lệnh nhập hàng thêm" nằm ngoài phạm vi, vì đề bài đã loại trừ việc nhập hàng. Ngoại lệ này không
  làm câu trả lời sai, nhưng nếu áp dụng thì định nghĩa "số lượng ban đầu" cũng phải thay đổi.

### Giả định cần làm rõ

- Câu trả lời dường như giả định `sold_stock` tăng khi khách nhận hàng. Đề bài có thao tác "Hoàn tất thanh toán" nhưng
  không có thao tác "Giao hàng".
- "Trả hàng trước khi giao" có phải là "Hủy đơn hàng" hay không? Đề bài liệt kê hủy đơn và trả hàng thành hai thao tác.
- Đẳng thức tổng ngầm giả định rằng mỗi đơn vị hàng luôn thuộc đúng một trong ba nhóm. Đề bài chỉ nói hàng trả lại "có
  thể" được nhập lại vào kho, nên cần nói rõ một đơn vị đã trả nhưng chưa nhập lại được tính vào đâu.

### Phản ví dụ

<details>
<summary>Phản ví dụ cho câu 1</summary>

Bản ghi sau thỏa mãn cả bốn điều kiện đầu tiên, nhưng có một trường mang giá trị không hợp lý:

| `total_stock` | `available_stock` | `reserved_stock` | `sold_stock` |
|---:|---:|---:|---:|
| 100 | 80 | -5 | 25 |

`available_stock` không âm, `reserved_stock + sold_stock = 20` không vượt quá 100, và tổng ba trường bằng 100.

Trường hợp thứ hai liên quan đến quy tắc trả hàng. Giả sử `sold_stock` tăng ngay khi thanh toán hoàn tất. Khách đã thanh
toán ba đơn vị, chưa nhận hàng và yêu cầu trả lại. Lúc này ba đơn vị đang nằm trong `sold_stock`, trong khi quy tắc của
tác giả lại giảm `reserved_stock`. Bạn có thể viết bản ghi trước và sau thao tác, rồi xem các điều kiện ở câu 1 có phát
hiện được sai lệch hay không.

</details>

### Kiến thức nền tảng

- Một giá trị không đổi (constant) khác với một phát biểu luôn đúng trong khi các giá trị có thể thay đổi (invariant).
  `total_stock` thuộc loại thứ nhất, còn đẳng thức tổng thuộc loại thứ hai.
- Có điều kiện kiểm tra được chỉ bằng cách nhìn vào một bản ghi tại một thời điểm (state invariant). Có điều kiện phải
  so sánh trước và sau một thao tác mới kiểm tra được (transition constraint). Nếu chỉ nhìn vào bản ghi hiện tại, không
  thể biết `total_stock` đã từng bị sửa hay chưa.
- Khi một điều kiện suy ra được từ các điều kiện khác, nó là hệ quả (implied condition). Tách hệ quả khỏi điều kiện gốc
  giúp dễ thấy danh sách còn thiếu điều gì.

### Câu hỏi để tự kiểm tra

1. Nếu bỏ từng điều kiện ra khỏi danh sách, có bản ghi sai nào lọt qua mà trước đó bị chặn lại không?
2. Chọn một thao tác trong đề bài và viết các bước cập nhật từng trường. Ở giữa các bước, đẳng thức tổng có đúng không?
   Vậy "luôn đúng" được tính tại những thời điểm nào?
3. Ai hoặc điều gì quyết định một đơn vị hàng đang được giữ? Con số trong bản ghi hay một dữ liệu khác?

## Câu 2

### Cách tiếp cận

Tác giả thấy rằng điều kiện không âm chưa đủ và bổ sung đẳng thức tổng. Sau đó tác giả xét hai cách hiểu cụm từ "tất cả
các trường tồn kho": chỉ `total_stock`, hoặc cả bốn trường. Với cách hiểu thứ nhất, tác giả đưa ra ví dụ
`reserved_stock = -1`. Với cách hiểu thứ hai, tác giả kết luận dữ liệu đúng khi đẳng thức tổng đúng.

### Nhận định chính xác

- Chỉ biết các trường không âm thì chưa thể kết luận dữ liệu đúng. Việc thêm đẳng thức tổng cho thấy tác giả đã nhận ra
  điều này, dù câu trả lời chưa nói thẳng là "không".
- Đẳng thức tổng là điều kiện mà dữ liệu đúng phải thỏa mãn, theo các giả định của đề bài.
- Số lượng đang được giữ bằng -1 không có ý nghĩa về nghiệp vụ.
- Tác giả nói rõ hai cách hiểu và trả lời riêng cho từng cách, nên người đọc có thể kiểm tra từng nhánh lập luận.

### Nhận định chưa chính xác

- Sai về mặt logic: câu hỏi có dạng "nếu mọi trường đều không âm thì dữ liệu đúng". Phản ví dụ phải là một trường hợp
  trong đó mọi trường đều không âm nhưng dữ liệu vẫn sai. Bản ghi có `reserved_stock = -1` không thỏa phần "nếu", nên
  không bác bỏ được mệnh đề. Ví dụ này chỉ hợp lệ khi "tất cả các trường" được hiểu là một mình `total_stock`. Cách hiểu
  đó khó phù hợp với chữ "tất cả", vì đề bài liệt kê bốn trường.
- Sai về mặt logic: ở cách hiểu cả bốn trường, tác giả kết luận dữ liệu đúng khi đẳng thức tổng đúng. Dữ liệu đúng thì
  phải thỏa đẳng thức, nhưng thỏa đẳng thức chưa chắc đã là dữ liệu đúng. Đoạn đầu của câu trả lời có viết "kết luận sơ
  bộ", nhưng phần kết luận ở cuối đã bỏ giới hạn này.

### Chưa đủ thông tin để kết luận

- Câu trả lời chưa định nghĩa "dữ liệu tồn kho đúng" là gì. Nếu "đúng" chỉ có nghĩa là bốn con số khớp với nhau, kết
  luận của tác giả gần như hiển nhiên. Nếu "đúng" có nghĩa là phản ánh đúng tình trạng của kho và đơn hàng, cần thêm dữ
  liệu ngoài bản ghi.
- Với cách hiểu cả bốn trường, câu trả lời chưa có phản ví dụ như đề bài yêu cầu.
- Nhận xét của tác giả rằng câu hỏi dễ gây hiểu nhầm là đáng ghi nhận. Câu hỏi có thể rõ hơn nếu nêu tên cả bốn trường.
  Đây là góp ý về cách ra đề và không làm thay đổi hai nhận xét về logic ở trên.

### Giả định cần làm rõ

- Đúng so với cái gì: với các trường khác trong cùng bản ghi, với chi tiết đơn hàng hay với số hàng thực tế trong kho?
- Câu trả lời có giả định rằng mọi thao tác trước đó đều đã được ghi nhận đúng một lần không?

### Phản ví dụ

<details>
<summary>Phản ví dụ cho câu 2</summary>

Tình huống ở câu 3 đủ để kiểm tra kết luận này. Bản ghi hiện tại là 100, 80, 15 và 5. Bốn số đều không âm và tổng của ba
số sau bằng 100, nên theo câu 2 thì dữ liệu đúng. Nếu kiểm tra cho thấy 20 đơn vị thật sự đang được giữ cho các đơn
hàng, bản ghi đó sai dù thỏa mọi điều kiện đã nêu.

Phản ví dụ này phụ thuộc vào chữ "nếu": đề bài chưa cho biết phía nào sai. Tuy vậy, chỉ cần khả năng đó tồn tại là đủ để
thấy hai điều kiện ở câu 2 chưa bảo đảm dữ liệu đúng.

</details>

### Kiến thức nền tảng

- Điều phải có để kết luận đúng (necessary condition) khác với điều mà chỉ cần có nó là kết luận chắc chắn đúng
  (sufficient condition). Đẳng thức tổng thuộc loại thứ nhất.
- Trường hợp bác bỏ một mệnh đề "nếu P thì Q" (counterexample) phải làm cho P đúng và Q sai.
- Các con số trong cùng một bản ghi khớp với nhau (internal consistency) chưa cho biết bản ghi có mô tả đúng sự việc bên
  ngoài hay không. Không thể kiểm tra điều thứ hai nếu chỉ nhìn vào bản ghi đó.

### Câu hỏi để tự kiểm tra

1. Dựa vào đẳng thức mà bạn đã thêm, bạn có viết được một bản ghi gồm bốn số không âm nhưng chắc chắn sai không?
2. Bắt đầu từ bản ghi trong đề bài, có thao tác nào bị thực hiện sai mà đẳng thức tổng vẫn đúng không?
3. Nếu chỉ được xem bốn con số này, loại sai lệch nào bạn sẽ không bao giờ phát hiện được?

## Câu 3

### Cách tiếp cận

Tác giả từ chối kết luận phía nào sai, sau đó đề xuất ba việc cần kiểm tra: nhật ký của `reserved_stock`, ý nghĩa của
con số 20, và trạng thái sản phẩm trong chi tiết đơn hàng. Tác giả nhận thấy 15 + 5 = 20 và nghi ngờ con số 20 đã gồm cả
`sold_stock`.

### Nhận định chính xác

- Hai con số trong đề bài không đủ để biết phía nào sai.
- Kiểm tra xem hai con số có cùng đo một thứ hay không là bước hợp lý trước khi sửa dữ liệu.
- Đối chiếu trạng thái của từng dòng trong chi tiết đơn hàng là cách kiểm tra có thể xác nhận hoặc bác bỏ nghi vấn
  15 + 5.

### Nhận định chưa chính xác

- Sai về mặt logic: phần lý do viết "Có số liệu cho thấy" chi tiết đơn hàng (20) bằng `reserved_stock` (15) cộng
  `sold_stock` (5). Số liệu chỉ cho thấy ba con số này khớp về mặt cộng trừ. Nhiều nguyên nhân khác nhau có thể tạo ra
  cùng con số 20, nên đây là một giả thuyết đáng kiểm tra và chưa phải là bằng chứng.
- Sai về mặt logic: phần giả định cho rằng quy trình cập nhật chi tiết đơn hàng bị thiếu. Nếu xem điều này là đúng thì
  phía đơn hàng là phía sai, trái với câu mở đầu nói rằng chưa thể kết luận. Nội dung này phù hợp hơn khi được ghi là
  một giả thuyết về nguyên nhân.

### Chưa đủ thông tin để kết luận

- Thiếu thông tin trong câu trả lời: câu hỏi yêu cầu cả điều tra và xử lý, nhưng câu trả lời mới có phần điều tra. Chưa
  rõ sau khi tìm ra nguyên nhân thì sửa số nào, dựa vào đâu, và làm thế nào để chênh lệch không lặp lại.
- Có hai giả thuyết khác nhau đang được gộp lại. Theo giả thuyết thứ nhất, con số 20 được đếm gộp cả hàng đã bán, và dữ
  liệu gốc có thể không sai. Theo giả thuyết thứ hai, trạng thái của năm đơn vị trong chi tiết đơn hàng chưa được cập
  nhật sau khi bán. Hai trường hợp này cần cách xử lý khác nhau.
- Đề bài không nói hệ thống có nhật ký thay đổi. Việc kiểm tra đầu tiên phụ thuộc vào điều này.
- Con số 90% chưa cho biết tác giả chắc chắn về điều gì. Nhận định "chưa thể kết luận" có cơ sở vững hơn nhiều so với
  giả thuyết 15 + 5.

### Giả định cần làm rõ

- Hai con số 15 và 20 có được đọc tại cùng một thời điểm không?
- Trạng thái nào của đơn hàng được tính là "đang được giữ"? Đơn đã quá hạn thanh toán có còn được tính không?
- Khi hai nơi không khớp, nơi nào được quy ước là căn cứ để sửa nơi còn lại?

### Phản ví dụ

<details>
<summary>Phản ví dụ cho câu 3</summary>

Cả hai tình huống giả định dưới đây đều cho ra đúng những con số trong câu hỏi, và không tình huống nào liên quan đến
việc năm đơn vị đã bán bị đếm nhầm.

| Tình huống | Bản ghi tồn kho | Chi tiết đơn hàng | Phía sai |
|---|---|---|---|
| Một đơn giữ 5 đơn vị đã quá hạn. Bản ghi đã được cập nhật, chi tiết đơn hàng thì chưa. | 15 | 20 | Chi tiết đơn hàng |
| Một đơn mới giữ 5 đơn vị. Chi tiết đơn hàng đã được ghi, bản ghi tồn kho thì chưa. | 15 | 20 | Bản ghi tồn kho |

Việc `sold_stock` cũng bằng 5 trong hai tình huống này chỉ là trùng hợp.

</details>

### Kiến thức nền tảng

- Một dự đoán có thể bị kết quả kiểm tra bác bỏ (hypothesis) cần được ghi riêng với điều đã quan sát được (evidence).
  Cách ghi này được trình bày trong [chính sách bằng chứng](../../docs/evidence-policy.md) của repository.
- Khi cùng một thông tin nằm ở nhiều nơi, cần quy ước nơi nào là căn cứ khi có chênh lệch (source of truth). Quy ước này
  là một quyết định thiết kế và không tự suy ra được từ các con số.
- Việc so sánh hai nguồn dữ liệu, tìm phần lệch và giải thích từng phần lệch được gọi là đối soát (reconciliation). Sửa
  số chỉ là một bước trong quá trình đó.

### Câu hỏi để tự kiểm tra

1. Kết quả kiểm tra nào sẽ khiến bạn bác bỏ giả thuyết 15 + 5 = 20?
2. Có trường hợp nào cả 15 và 20 đều sai không?
3. Nếu sửa ngay `reserved_stock` thành 20, những trường nào khác phải thay đổi, và bạn sẽ mất thông tin gì cho việc điều
   tra?
4. Trong lúc bạn điều tra, khách vẫn tiếp tục đặt hàng. Điều đó ảnh hưởng thế nào đến hai con số bạn đang so sánh?

## Câu 4

### Cách tiếp cận

Tác giả chọn lưu cả bốn trường. Lý do là có thể tính được chúng, nhưng lưu sẵn thì tham chiếu nhanh hơn. Tác giả cũng đề
xuất thêm các trường khác và ghi nhật ký để theo dõi vòng đời hàng hóa.

### Nhận định chính xác

- Có thể tính ra ít nhất một phần dữ liệu này từ dữ liệu khác, nên việc lưu là một lựa chọn chứ không bắt buộc.
- Đọc nhanh là một lý do hợp lệ để lưu sẵn kết quả có thể tính được.
- Bốn con số hiện tại không cho biết chúng đã thay đổi như thế nào. Nhật ký giúp trả lời câu hỏi đó, và cũng liên quan
  trực tiếp đến việc điều tra ở câu 3.

Lưu cả bốn trường là một lựa chọn thiết kế. Phản biện này không xem lựa chọn đó là sai. Các nhận xét dưới đây chỉ nói về
phần giải thích.

### Nhận định chưa chính xác

- "Cả 4 cột này đều có thể làm dạng calculation column" chỉ đúng khi có một nguồn dữ liệu khác để tính. Nếu bốn trường
  được suy ra lẫn nhau thì đây là lỗi logic, vì lập luận bị vòng tròn: một đẳng thức chỉ cho phép tính một trường khi đã
  biết ba trường còn lại.
- Thiếu thông tin trong câu trả lời: phần giả định ghi "Không giả định", nhưng lý do "tham chiếu nhanh" đã ngầm giả định
  rằng việc tính lại đủ chậm hoặc đủ thường xuyên để đáng lưu sẵn, và các giá trị lưu sẵn luôn được cập nhật đúng.

### Chưa đủ thông tin để kết luận

- Chưa rõ "calculation column" là cột do database tự tính hay là kết quả tổng hợp từ đơn hàng hoặc nhật ký. Với nghĩa
  thứ nhất, trong PostgreSQL và MySQL, cả bốn cột chỉ tính được nếu cùng dòng đó còn có những cột khác làm đầu vào. Tài
  liệu [PostgreSQL 19](https://www.postgresql.org/docs/19/ddl-generated-columns.html) nói rõ biểu thức không được dùng
  truy vấn con và chỉ được tham chiếu đến dòng hiện tại. Tài liệu
  [MySQL 8.4](https://dev.mysql.com/doc/refman/8.4/en/create-table-generated-columns.html) cũng không cho phép truy vấn
  con.
- Thiếu thông tin trong câu trả lời: lợi ích của việc lưu đã được nêu, nhưng cái giá thì chưa. Tác giả cũng chưa nói sẽ
  làm gì khi giá trị lưu sẵn lệch với giá trị tính lại.
- Câu trả lời nói cần thêm "các trường khác" nhưng chưa nêu tên trường. Thêm cột vào bản ghi và lưu nhật ký thay đổi là
  hai hướng thiết kế khác nhau.
- Hạn sử dụng, mẫu mã và tồn kho lâu năm nằm ngoài phạm vi đề bài. Đây là các nhu cầu có thật trong quản lý kho, nhưng
  chúng chưa giải thích vì sao nên lưu bốn trường đang được hỏi.

### Giả định cần làm rõ

- Hệ thống đọc và ghi tồn kho với tần suất nào? Chưa có số liệu thì "tham chiếu nhanh" vẫn là một dự đoán.
- Phần nào của hệ thống chịu trách nhiệm cập nhật các giá trị lưu sẵn, và mọi thao tác có đều đi qua phần đó không?
- Bốn trường có vai trò ngang nhau không? `total_stock` là số lượng ban đầu, còn ba trường kia thay đổi theo thao tác.

### Phản ví dụ

<details>
<summary>Phản ví dụ cho câu 4</summary>

Câu 3 là một phản ví dụ cho giả định ngầm rằng giá trị lưu sẵn luôn được cập nhật đúng. Số lượng đang giữ có mặt ở hai
nơi và hai nơi cho ra hai kết quả khác nhau.

Trường hợp thứ hai nói về việc tính `total_stock` bằng tổng ba trường còn lại. Giả sử một lỗi làm `available_stock` giảm
từ 80 xuống 70 mà không có thao tác nào tương ứng. `total_stock` được tính lại thành 90 và đẳng thức tổng vẫn đúng. Nếu
`total_stock` được lưu độc lập là 100, đẳng thức sẽ sai và lỗi lộ ra.

Như vậy, lưu thừa dữ liệu có thể gây chênh lệch, nhưng cũng có thể giúp phát hiện chênh lệch.

</details>

### Kiến thức nền tảng

- Dữ liệu tính lại được từ dữ liệu khác (derived data) có thể được lưu hoặc tính khi cần. Muốn chọn, trước hết phải biết
  nó được tính từ đâu.
- Cố ý lưu trùng thông tin để đọc nhanh hơn (denormalization) đổi lại việc mỗi lần ghi phải giữ các bản sao khớp với
  nhau.
- Cột mà database tự tính từ các cột khác trong cùng dòng được gọi là cột tính toán (generated column hoặc computed
  column, tùy hệ quản trị). Cách này khác với việc tổng hợp từ nhiều dòng ở bảng khác.

### Câu hỏi để tự kiểm tra

1. Nếu chỉ được giữ lại những dữ liệu không thể tính từ nơi khác, bạn sẽ giữ gì?
2. Với mỗi trường mà bạn chọn lưu, điều gì xảy ra khi giá trị của nó sai, và làm sao bạn biết nó sai?
3. Bạn cần số đo nào để biết việc tính lại có quá chậm hay không?

## Câu 5

### Cách tiếp cận

Tác giả giao cho mỗi phần một trách nhiệm kiểm tra hoặc bảo vệ, đi từ frontend đến database. Câu trả lời dựa trên mô
hình MVC, kèm giả định rằng hệ thống hoạt động trơn tru và không có lỗi. Tác giả cũng nói rõ rằng mình có thể hiểu sai
về mô hình.

### Nhận định chính xác

- Dữ liệu từ frontend phải được kiểm tra lại ở phía server.
- Việc bảo vệ tính đúng đắn cần nhiều phần phối hợp, và database cũng có vai trò bảo vệ riêng ngoài việc lưu trữ.
- Transaction và rollback liên quan trực tiếp đến câu hỏi, vì một thao tác tồn kho thường thay đổi nhiều trường.
- Cần kiểm tra logic trước khi cập nhật dữ liệu.

### Nhận định chưa chính xác

- Sai về mặt logic: giả định "Mọi thứ hoạt động trơn tru, không lỗi" mâu thuẫn với chính câu trả lời. Rollback chỉ cần
  khi có thao tác không hoàn tất, và controller chỉ cần kiểm tra khi dữ liệu đầu vào có thể sai. Đề bài cũng liệt kê
  webhook trùng lặp và các thao tác đồng thời. Hai tình huống này có thể xảy ra ngay cả khi không ai cố ý gây lỗi. Nếu
  giả định chỉ nhằm loại trừ sự cố hạ tầng thì hợp lý hơn, nhưng cần được viết rõ.
- Thiếu thông tin trong câu trả lời: phần database xem "lock" là điều cần tránh, cùng với nghẽn. Khóa là một trong những
  cơ chế mà database dùng để kiểm soát truy cập đồng thời. Theo tài liệu
  [PostgreSQL 19](https://www.postgresql.org/docs/19/explicit-locking.html), phần lớn câu lệnh tự động lấy khóa phù hợp.
  Có thể tác giả muốn nói đến việc phải chờ khóa quá lâu (lock wait), hoặc các transaction chờ khóa của nhau nên không
  bên nào tiếp tục được (deadlock). Đó là các vấn đề thật, nhưng khác với việc có khóa.

### Chưa đủ thông tin để kết luận

- Thiếu thông tin trong câu trả lời: các cụm từ "tôn trọng dữ liệu", "kiểm tra logic" và "cơ chế bảo vệ" chưa cho biết
  quy tắc nào được bảo vệ. Chưa có trách nhiệm nào được nối với các điều kiện ở câu 1.
- Controller, service và model đều có việc kiểm tra, nhưng chưa rõ ba lần kiểm tra khác nhau ở điểm nào. Phân chia ra
  sao là lựa chọn thiết kế, miễn là nói được mỗi quy tắc do phần nào chịu trách nhiệm cuối cùng.
- Câu trả lời chưa đề cập đến các thao tác không bắt đầu từ frontend. Webhook thanh toán do hệ thống bên ngoài gửi đến,
  còn việc hủy giữ hàng quá hạn do hệ thống tự kích hoạt.
- Transaction được nhắc đến, nhưng mục tiêu được mô tả là commit trơn tru và không nghẽn. Đây là yêu cầu về hiệu năng.
  Phần liên quan đến tính đúng đắn chưa được giải thích.

### Giả định cần làm rõ

- "Tôn trọng dữ liệu được nhận" ở frontend nói về dữ liệu từ server hay từ người dùng? Dữ liệu trên màn hình có thể đã
  cũ vào lúc khách bấm đặt hàng không?
- "Model" ở đây là lớp ánh xạ tới bảng dữ liệu hay toàn bộ phần nghiệp vụ? Hai cách hiểu dẫn đến hai cách chia trách
  nhiệm.
- Có đường nào thay đổi dữ liệu mà không đi qua service hay không, chẳng hạn script hoặc thao tác trực tiếp trên
  database?

### Phản ví dụ

<details>
<summary>Phản ví dụ cho câu 5</summary>

Tình huống sau được suy luận trên giấy và chưa được chạy thử. Kho còn 3 đơn vị có thể bán, với bản ghi là 100, 3, 92 và
5 (theo thứ tự `total_stock`, `available_stock`, `reserved_stock`, `sold_stock`). Hai khách cùng đặt 3 đơn vị.

| Bước | Đơn A | Đơn B |
|---:|---|---|
| 1 | Đọc `available_stock` = 3 | |
| 2 | | Đọc `available_stock` = 3 |
| 3 | Kiểm tra 3 >= 3, hợp lệ | Kiểm tra 3 >= 3, hợp lệ |
| 4 | Ghi `available_stock` = 0, `reserved_stock` = 95 | |
| 5 | | Ghi `available_stock` = 0, `reserved_stock` = 95 |

Dữ liệu đầu vào của cả hai đơn đều hợp lệ và mỗi đơn đều được kiểm tra trước khi cập nhật. Kết quả là hai đơn giữ tổng
cộng 6 đơn vị, trong khi `reserved_stock` chỉ tăng 3. Bản ghi cuối vẫn không có số âm và 0 + 95 + 5 = 100.

Tình huống này có xảy ra trên thực tế hay không còn tùy vào hệ quản trị, cách các transaction đồng thời được tách khỏi
nhau (isolation level) và cách viết câu lệnh cập nhật. Vì vậy, chỉ nói "có transaction" thì chưa đủ để loại trừ nó.

</details>

### Kiến thức nền tảng

- Kiểm tra dữ liệu gửi lên có đúng định dạng và phạm vi hay không (input validation) khác với bảo vệ một điều kiện phụ
  thuộc vào trạng thái hiện tại của kho. Một yêu cầu hợp lệ vẫn có thể không thực hiện được vì trạng thái đã thay đổi.
- Khi kết quả phụ thuộc vào thứ tự xen kẽ của các thao tác đồng thời, ta gặp tình huống được gọi là race condition.
- Mức độ mà các transaction đang chạy cùng lúc nhìn thấy thay đổi của nhau được gọi là mức cô lập (isolation level). Mức
  mặc định của PostgreSQL là Read Committed. Ở mức này, hai lệnh `SELECT` liên tiếp trong cùng một transaction có thể
  thấy dữ liệu khác nhau, theo [tài liệu PostgreSQL 19](https://www.postgresql.org/docs/19/transaction-iso.html).
- MVC mô tả cách tách phần dữ liệu và nghiệp vụ, phần hiển thị và phần điều khiển. Tên gọi này không gồm service và
  database, và không tự trả lời câu hỏi phần nào phải bảo vệ điều kiện nào.

### Câu hỏi để tự kiểm tra

1. Lấy từng điều kiện ở câu 1. Nếu bỏ việc kiểm tra ở một phần, điều kiện đó còn được bảo vệ không?
2. Phần nào vẫn bảo vệ được dữ liệu khi có hai tiến trình ứng dụng cùng chạy?
3. Webhook báo thanh toán của cùng một đơn đến hai lần, cả hai lần đều có nội dung hợp lệ. Trong thiết kế bạn mô tả,
   phần nào nhận ra điều đó, và dựa vào thông tin gì?
4. Nếu bỏ giả định "không lỗi", bạn sẽ sửa dòng nào trong câu trả lời trước tiên?

## Liên hệ giữa các câu trả lời

Một số giới hạn chỉ lộ ra khi đọc các câu cùng nhau:

- Câu 2 xem `reserved_stock` âm là sai, nhưng danh sách ở câu 1 không loại trừ trường hợp đó.
- Câu 2 kết luận dữ liệu đúng khi đẳng thức tổng đúng. Ở câu 3, bản ghi thỏa đẳng thức mà tác giả vẫn nói chưa biết phía
  nào sai. Cách trả lời ở câu 3 thận trọng hơn và phù hợp với dữ kiện hơn.
- Câu 4 lưu nhiều giá trị có thể tính được, còn câu 3 cho thấy điều gì xảy ra khi các giá trị đó lệch nhau. Câu trả lời
  chưa nối hai ý này.

Về mức độ chắc chắn, mỗi con số đang áp dụng cho cả câu trả lời, trong khi mỗi câu gồm nhiều nhận định có cơ sở khác
nhau. Câu 2 ghi 100% nhưng có đoạn kết thúc bằng dấu "(?)". Câu 5 ghi 90% nhưng nói rằng có thể hiểu sai về mô hình. Ghi
mức chắc chắn cho từng nhận định sẽ cho biết nên kiểm tra ý nào trước.

## Giới hạn của phản biện này

- Các nhận xét về logic và các phép tính có thể kiểm tra bằng tay từ đề bài và câu trả lời. Chưa có người nào xác nhận
  chúng.
- Các nhận xét về PostgreSQL và MySQL đã được đối chiếu với tài liệu chính thức được dẫn ở trên, vào ngày 31/12/2026.
  Không có câu lệnh nào được chạy thử.
- Các định nghĩa ở phần kiến thức nền tảng không có liên kết nguồn thì chưa được đối chiếu, và nên được xem là
  `UNVERIFIED`.
- Một số nhận xét dựa trên cách AI hiểu câu chữ của tác giả, nhất là "calculation column", "lock", "tôn trọng dữ liệu"
  và thời điểm tăng `sold_stock`. Nếu tác giả muốn nói điều khác, nhận xét tương ứng cần được sửa hoặc rút lại.
- Nếu một AI khác đưa ra cùng nhận xét, sự trùng hợp đó không phải là bằng chứng độc lập, theo
  [chính sách bằng chứng](../../docs/evidence-policy.md#ai-and-independence).
