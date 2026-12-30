# iSPA Engineering Lab

**Becoming an Engineer** · Học Software Engineering công khai

[![verify](https://github.com/iSPA-tech/engineering-lab/actions/workflows/verify.yml/badge.svg)](https://github.com/iSPA-tech/engineering-lab/actions/workflows/verify.yml)

[English](README.md) · [Triết lý](PHILOSOPHY.vi.md) · [Lộ trình](ROADMAP.vi.md) · [Bài đầu tiên](labs/SE-001-invariants/README.vi.md)

Tháng 11/2011 tui bắt đầu tự học lập trình. Còn ở trường thì tui học Sinh học.

Từ đó tới giờ tui làm website, viết thư viện, xây hệ thống phần mềm. Trong lúc làm tui cũng sai nhiều, hiểu nhầm nhiều khái
niệm, và gặp cả những vấn đề mà trước đó tui còn không biết là nó tồn tại.

Repository này là cuốn sổ tay kỹ thuật tui để công khai.

Gặp bài toán nào hay, tui ráng hiểu nó, dựng lại nó, thử vài cách giải rồi ghi lại mình học được gì.

Có thí nghiệm sẽ cho thấy tui nghĩ đúng, có cái sẽ cho thấy tui nghĩ sai. Cái nào cũng đáng giữ lại.

Bạn cứ chạy thử, phản biện kết luận, góp cách giải tốt hơn, rồi kể lại điều bạn học được.

Kiến thức có chia sẻ thì mới lớn lên.

— Nguyễn Minh Vương

## Vì sao có dự án này

> Tui không ngại cho người khác biết mình sai, tui chỉ ngại bản thân mình không biết mình sai ở đâu thôi.

Làm phần mềm nhiều năm vẫn có thể hiểu sai một chỗ nào đó mà không hay, vì chưa có chuyện gì buộc mình phải kiểm tra lại.
Tui muốn tìm ra mấy chỗ đó trong đầu mình. Nên tui quay lại từ nền tảng, học từng chủ đề một, đem điều mình đang tin ra thử,
chứ không mặc định là làm lâu rồi thì chắc đúng.

Tui làm công khai vì hai lý do. Người khác nhìn ra được cái sai mà tui không thấy, và biết đâu cũng có người đang thắc mắc
giống tui.

Tui không viết với tư cách chuyên gia. Đây là ghi chép của một người đang học, sẽ có chỗ sai cho tới khi có người chỉ ra, và
người đó có thể là bạn.

## Cách tui học

- **Học bằng cách đặt câu hỏi. Xây bằng cách thử nghiệm. Lớn lên nhờ chia sẻ.**
- Bắt đầu từ một bài toán thật, thuật ngữ tính sau.
- Chưa có bằng chứng thì giả định vẫn là giả định, đừng gọi nó là sự thật.
- Thí nghiệm hỏng và những lần đính chính đều giữ lại, vì đó cũng là kết quả.

Bản đầy đủ nằm ở [PHILOSOPHY.vi.md](PHILOSOPHY.vi.md).

## Học với repository này như thế nào

1. Chọn một bài. Chưa biết bắt đầu từ đâu thì làm [SE-001](labs/SE-001-invariants/README.vi.md).
2. Đọc đề rồi viết câu trả lời của mình ra trước, khoan xem của người khác.
3. Tìm một trường hợp làm câu trả lời đó sai.
4. Viết giả thuyết rồi làm thí nghiệm để kiểm tra.
5. Ghi lại chuyện gì đã xảy ra, kể cả chỗ làm mình bất ngờ.
6. Vài ngày sau quay lại, thử giải thích lần nữa mà không nhìn ghi chú.

Quy trình đầy đủ nằm trong [docs/learning-method.md](docs/learning-method.md) (tiếng Anh).

Muốn chạy trên máy thì cần Git, Make, Bash, và PHP 8.3 trở lên hoặc Docker:

```bash
git clone https://github.com/iSPA-tech/engineering-lab.git
cd engineering-lab
make doctor            # kiểm tra công cụ trên máy
make lab LAB=SE-001    # xem trạng thái bài học và chạy phần khởi đầu
make verify            # chạy các bước kiểm tra của repository
```

Các lệnh này chạy trên macOS và Linux. Máy không có PHP phù hợp thì lệnh sẽ dùng container PHP 8.4 đã ghim phiên bản.

## Chương trình học

Có 36 chủ đề, chia làm chín nhóm. Mỗi nhóm có một trang giới thiệu ngắn (tiếng Anh), học tới đâu mới viết bài tới đó.

| Nhóm | Chủ đề |
|---|---|
| [01 Software Correctness](curriculum/01-correctness/README.md): tính đúng đắn của phần mềm | SE-001 đến SE-004 |
| [02 Database Engineering](curriculum/02-database/README.md): cơ sở dữ liệu | SE-005 đến SE-008 |
| [03 Concurrency](curriculum/03-concurrency/README.md): xử lý đồng thời | SE-009 đến SE-012 |
| [04 Distributed Systems](curriculum/04-distributed-systems/README.md): hệ thống phân tán | SE-013 đến SE-016 |
| [05 Reliability Engineering](curriculum/05-reliability/README.md): độ tin cậy khi vận hành | SE-017 đến SE-020 |
| [06 Computer Science Foundations](curriculum/06-computer-science/README.md): nền tảng khoa học máy tính | SE-021 đến SE-024 |
| [07 Software Architecture](curriculum/07-architecture/README.md): kiến trúc phần mềm | SE-025 đến SE-028 |
| [08 AI Engineering and Security](curriculum/08-ai-security/README.md): AI và bảo mật | SE-029 đến SE-032 |
| [09 Engineering Judgment](curriculum/09-engineering-judgment/README.md): ra quyết định kỹ thuật | SE-033 đến SE-036 |

Danh sách đầy đủ nằm ở [ROADMAP.vi.md](ROADMAP.vi.md).

## Một thí nghiệm đi qua những bước nào

```text
câu hỏi → giả thuyết → thí nghiệm → dữ liệu gốc → diễn giải → phản biện → kết luận
              ↑                                                   │
              └────────────── đính chính hoặc câu hỏi mới ────────┘
```

Kết luận nào cũng phải ghi rõ bằng chứng, môi trường và giới hạn của nó. Sau này kết luận có thể bị bác bỏ hoặc thay bằng cái
khác, lúc đó bản cũ vẫn được giữ lại. Xem thêm [chính sách bằng chứng](docs/evidence-policy.md) và
[tiêu chuẩn thí nghiệm](docs/experiment-standard.md) (tiếng Anh).

## Đang học tới đâu

| Bài | Trạng thái |
|---|---|
| [SE-001 Invariants](labs/SE-001-invariants/README.vi.md) | Đề đã sẵn sàng. Tui chưa trả lời nên chưa có lời giải. |
| SE-002 đến SE-036 | Dự kiến |

Hiện chưa có thí nghiệm nào hoàn thành, nên cũng chưa có kết quả để công bố.

## AI tham gia tới mức nào

Dự án này có dùng AI, và tui muốn nói rõ chuyện đó:

- Một AI đóng vai người hướng dẫn: đặt câu hỏi, bắt bẻ lập luận của tui và giải thích khái niệm.
- Các AI agent phụ dựng môi trường, tự động hóa, phản biện và biên tập.
- Cấu trúc, tài liệu, template và script ban đầu của repository do một AI agent soạn theo bản yêu cầu tui viết.

Bài tập thì tui tự làm, AI làm giùm thì đâu còn là học nữa. Bài nào có đánh giá đều ghi rõ AI đã giúp tới mức nào. AI cũng có
thể sai, nên lời giải thích của AI vẫn cần bằng chứng như của mọi người, và hai AI cùng nói giống nhau thì chưa phải là bằng
chứng. Chi tiết nằm ở [docs/ai-collaboration.md](docs/ai-collaboration.md) và [AGENTS.md](AGENTS.md) (tiếng Anh).

## Đóng góp

Bạn có thể chạy lại thí nghiệm, chất vấn một kết luận hoặc sửa một chỗ sai. Cách làm nằm trong
[CONTRIBUTING.md](CONTRIBUTING.md) (tiếng Anh), còn issue thì viết tiếng Việt cũng được. Bài nào còn đang mở thì đừng đăng
đáp án giùm tui nha.

## Đính chính và chạy lại kết quả

Thấy chỗ nào sai, hoặc chạy lại mà không ra kết quả như đã ghi, bạn
[báo giúp tui ở đây](https://github.com/iSPA-tech/engineering-lab/issues/new?template=correction.yml). Những lần đính chính
đáng kể đều được ghi lại, dù là tui sai hay AI sai.

## Giấy phép

- Mã nguồn gốc của dự án, gồm script, cấu hình và code mẫu: [MIT](LICENSE).
- Tài liệu gốc của dự án, gồm bài học, đề bài và template: [CC BY 4.0](LICENSE-DOCS).
- Thư viện, trích dẫn và tài liệu của bên thứ ba vẫn theo giấy phép của chủ sở hữu.

Khi dùng lại tài liệu, bạn ghi nguồn "Nguyễn Minh Vương, iSPA Engineering Lab" kèm liên kết tới repository này.

## Dự án liên quan

- [iSPA](https://ispa.tech)
- [iSPA CMS](https://github.com/iSPA-tech/ispa-cms)
- [iSPA Element](https://github.com/iSPA-tech/ispa-element)

Dự án này độc lập, không phụ thuộc vào mã nguồn của các dự án trên.
