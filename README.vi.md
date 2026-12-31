# iSPA Engineering Lab

**Becoming an Engineer** · Tự học kỹ thuật phần mềm và chia sẻ công khai

[![verify](https://github.com/iSPA-tech/engineering-lab/actions/workflows/verify.yml/badge.svg)](https://github.com/iSPA-tech/engineering-lab/actions/workflows/verify.yml)

[English](README.md) · [Triết lý học tập](PHILOSOPHY.vi.md) · [Lộ trình](ROADMAP.vi.md) · [Bài đầu tiên](labs/SE-001-invariants/README.vi.md)

> Just a newbie at everything.

Đó là dòng giới thiệu trên GitHub cá nhân của tui, cũng là tâm thế mà tui muốn giữ trong suốt quá trình học tập của mình.

Tui bắt đầu tự học lập trình từ tháng 11/2011, dù chuyên ngành trước đó của tui là Sinh học. Phần lớn kiến thức lập
trình của tui đến từ quá trình làm việc thực tế: gặp một vấn đề thì tìm hiểu, thử nghiệm, chọn giải pháp phù hợp rồi
tiếp tục với những vấn đề khác.

Sau hơn 15 năm, có những kỹ thuật tui đã sử dụng từ rất lâu nhưng gần đây mới biết tên gọi. Có những vấn đề tưởng chừng
đã hiểu rõ, đến khi cần giải thích cho người khác mới nhận ra mình vẫn còn khá nhiều điều phải học.

Vậy nên tui quyết định dành thời gian để học lại, bắt đầu từ những kiến thức nền tảng của kỹ thuật phần mềm. iSPA
Engineering Lab là nơi tui ghi lại hành trình đó.

Tui công khai quá trình học của mình vì nghĩ rằng những câu hỏi mà tui gặp phải cũng có thể là thắc mắc của nhiều người
khác, đặc biệt là những người tự học lập trình như tui. Nếu bạn có cùng mối quan tâm, rất mong được cùng bạn tìm hiểu,
thử nghiệm và trao đổi.

Nguyễn Minh Vương

## Nội dung học

Lộ trình gồm 36 chủ đề, chia thành chín nhóm. Mỗi nhóm có một trang giới thiệu ngắn bằng tiếng Anh. Nội dung chi tiết
của từng bài chỉ được viết khi bắt đầu học bài đó.

| Nhóm | Chủ đề |
|---|---|
| [01 Software Correctness](curriculum/01-correctness/README.md): tính đúng đắn của phần mềm | SE-001 đến SE-004 |
| [02 Database Engineering](curriculum/02-database/README.md): kỹ thuật cơ sở dữ liệu | SE-005 đến SE-008 |
| [03 Concurrency](curriculum/03-concurrency/README.md): xử lý đồng thời | SE-009 đến SE-012 |
| [04 Distributed Systems](curriculum/04-distributed-systems/README.md): hệ thống phân tán | SE-013 đến SE-016 |
| [05 Reliability Engineering](curriculum/05-reliability/README.md): độ tin cậy của hệ thống | SE-017 đến SE-020 |
| [06 Computer Science Foundations](curriculum/06-computer-science/README.md): kiến thức nền tảng về khoa học máy tính | SE-021 đến SE-024 |
| [07 Software Architecture](curriculum/07-architecture/README.md): kiến trúc phần mềm | SE-025 đến SE-028 |
| [08 AI Engineering and Security](curriculum/08-ai-security/README.md): kỹ thuật AI và bảo mật | SE-029 đến SE-032 |
| [09 Engineering Judgment](curriculum/09-engineering-judgment/README.md): đánh giá và ra quyết định kỹ thuật | SE-033 đến SE-036 |

Danh sách chủ đề và trạng thái từng bài nằm trong [ROADMAP.vi.md](ROADMAP.vi.md).

## Phương pháp học

Mỗi bài bắt đầu bằng một bài toán thực tế. Người học tự trả lời trước, sau đó mới thảo luận, tìm phản ví dụ, đặt giả
thuyết và làm thí nghiệm để kiểm chứng. Thuật ngữ và lý thuyết được giới thiệu sau khi người học đã hiểu vấn đề.

```text
câu hỏi → giả thuyết → thí nghiệm → dữ liệu thô → diễn giải → phản biện → kết luận
              ↑                                                   │
              └────────────── đính chính hoặc câu hỏi mới ────────┘
```

Mỗi kết luận đều ghi kèm bằng chứng, môi trường thực hiện và giới hạn. Khi có bằng chứng mới, kết luận có thể bị bác bỏ
hoặc thay thế, còn phiên bản cũ vẫn được giữ lại.

Phần giải thích đầy đủ nằm trong [triết lý học tập](PHILOSOPHY.vi.md) và các tài liệu tiếng Anh về
[phương pháp học](docs/learning-method.md), [chính sách bằng chứng](docs/evidence-policy.md) và
[tiêu chuẩn thí nghiệm](docs/experiment-standard.md).

## Tiến độ hiện tại

| Bài | Trạng thái |
|---|---|
| [SE-001 Invariants](labs/SE-001-invariants/README.vi.md) | Đề bài đã sẵn sàng. Tui chưa trả lời nên chưa công bố lời giải. |
| SE-002 đến SE-036 | Dự kiến |

Hiện chưa có thí nghiệm nào hoàn thành và chưa có kết quả để công bố.

## Học cùng dự án

Nếu chưa biết bắt đầu từ đâu, bạn có thể làm bài [SE-001](labs/SE-001-invariants/README.vi.md).

1. Đọc đề bài và viết câu trả lời của mình trước khi xem câu trả lời của người khác.
2. Tìm một trường hợp khiến câu trả lời đó không còn đúng.
3. Đặt giả thuyết rồi làm thí nghiệm để kiểm tra.
4. Ghi lại kết quả, kể cả những điều nằm ngoài dự đoán.
5. Vài ngày sau, thử giải thích lại mà không xem ghi chú.

Để chạy trên máy, bạn cần có Git, Make, Bash, cùng với PHP 8.3 trở lên (có mbstring) hoặc Docker:

```bash
git clone https://github.com/iSPA-tech/engineering-lab.git
cd engineering-lab
make doctor            # kiểm tra công cụ trên máy
make lab LAB=SE-001    # xem trạng thái bài học và chạy phần khởi đầu
make verify            # chạy các bước kiểm tra của repository
```

Các lệnh này chạy được trên macOS và Linux. Nếu máy không có PHP phù hợp, các lệnh sẽ chạy bằng Docker với một phiên bản
PHP 8.4 cố định, khi đó Docker cần đang chạy.

## Vai trò của AI

Dự án này có sử dụng AI trong những việc sau:

- Hướng dẫn học: đặt câu hỏi, phản biện lập luận của tui và giải thích khái niệm.
- Hỗ trợ dựng môi trường, tự động hóa, review và biên tập.
- Soạn cấu trúc, tài liệu, template và script ban đầu của repository theo bản yêu cầu của tui.

Tui tự làm phần bài tập của mình. Mỗi lần đánh giá đều ghi rõ mức độ hỗ trợ của AI. AI cũng có thể sai, vì vậy những gì
AI giải thích vẫn cần bằng chứng, và việc hai mô hình AI đưa ra cùng một câu trả lời không được tính là bằng chứng. Quy
định chi tiết nằm trong [docs/ai-collaboration.md](docs/ai-collaboration.md) và [AGENTS.md](AGENTS.md) (tiếng Anh).

## Đóng góp và đính chính

Repository này là ghi chép học tập nên có thể còn nội dung chưa chính xác. Bạn có thể chạy lại thí nghiệm, đặt câu hỏi
về một kết luận hoặc sửa những chỗ sai. Cách thực hiện nằm trong [CONTRIBUTING.md](CONTRIBUTING.md) (tiếng Anh), còn
issue có thể viết bằng tiếng Việt.

Với những bài chưa có lời giải, bạn vui lòng không đăng đáp án trực tiếp. Nếu muốn trao đổi về câu trả lời của mình, bạn
có thể mở issue và đặt câu trả lời trong khối ẩn nội dung như CONTRIBUTING.md hướng dẫn.

Nếu phát hiện sai sót hoặc không tái lập được một kết quả, bạn có thể
[gửi đính chính tại đây](https://github.com/iSPA-tech/engineering-lab/issues/new?template=correction.yml). Những đính chính
đáng kể đều được lưu lại, dù sai sót đến từ tui hay từ AI.

## Giấy phép

- Mã nguồn gốc của dự án, gồm script, cấu hình và code mẫu: [MIT](LICENSE).
- Tài liệu gốc của dự án, gồm bài học, đề bài và template: [CC BY 4.0](LICENSE-DOCS).
- Thư viện, trích dẫn và tài liệu của bên thứ ba vẫn theo giấy phép của chủ sở hữu.

Khi sử dụng lại tài liệu, vui lòng ghi nguồn "Nguyễn Minh Vương, iSPA Engineering Lab" kèm liên kết tới repository này.

## Dự án liên quan

- [iSPA](https://ispa.tech)
- [iSPA CMS](https://github.com/iSPA-tech/ispa-cms)
- [iSPA Element](https://github.com/iSPA-tech/ispa-element)

Engineering Lab là dự án độc lập, không phụ thuộc vào mã nguồn của các dự án trên.
