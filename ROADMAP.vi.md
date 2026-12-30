# Lộ trình

[English](ROADMAP.md)

Đây là danh sách chủ đề tui dự định học: 36 chủ đề, chia làm chín nhóm. Nó không phải danh sách những thứ tui đã giỏi, và
cũng không có hạn chót.

## Cách đọc

- Mã chủ đề không đổi. Thứ tự học có thay đổi thì mã vẫn giữ nguyên.
- Các nhóm nối tiếp nhau, đại khái là từ trên xuống. Trang giới thiệu của mỗi nhóm có ghi kiến thức cần trước, nên bạn đã nắm
  phần đó rồi thì bắt đầu ở nhóm khác cũng được.
- Chủ đề còn ghi `planned` thì mới có phần giới thiệu. Tới lượt mới viết bài, vì nên hỏi gì còn tùy bài trước lộ ra điều gì.

| Trạng thái | Ý nghĩa |
|---|---|
| `planned` | Mới có phần giới thiệu, chưa viết gì thêm. |
| `awaiting_learner_attempt` | Đề đã đăng, người học chưa trả lời. |
| `in_progress` | Người học đã làm thử, đang thảo luận hoặc làm thí nghiệm. |
| `awaiting_review` | Người học đã làm xong, chờ phản biện hoặc kiểm tra lại sau một thời gian. |
| `completed` | Đã phản biện, bằng chứng và các lần đính chính đã được ghi lại. |

`completed` nói về phần ghi chép, không có nghĩa là trong đó không còn chỗ nào sai.

## 01 Software Correctness: tính đúng đắn của phần mềm

[Giới thiệu (tiếng Anh)](curriculum/01-correctness/README.md)

| ID | Chủ đề | Tạm dịch | Trạng thái |
|---|---|---|---|
| SE-001 | [Invariants](labs/SE-001-invariants/README.vi.md) | Bất biến | `awaiting_learner_attempt` |
| SE-002 | State Machines | Máy trạng thái | `planned` |
| SE-003 | Design by Contract | Thiết kế theo hợp đồng | `planned` |
| SE-004 | Testing Fundamentals | Nền tảng kiểm thử | `planned` |

## 02 Database Engineering: kỹ thuật cơ sở dữ liệu

[Giới thiệu (tiếng Anh)](curriculum/02-database/README.md)

| ID | Chủ đề | Tạm dịch | Trạng thái |
|---|---|---|---|
| SE-005 | Storage Engines and Indexes | Bộ máy lưu trữ và chỉ mục | `planned` |
| SE-006 | Transactions and Durability | Giao dịch và tính bền vững của dữ liệu | `planned` |
| SE-007 | Isolation Levels and Anomalies | Mức cô lập và các bất thường | `planned` |
| SE-008 | Query Optimization | Tối ưu truy vấn | `planned` |

## 03 Concurrency: xử lý đồng thời

[Giới thiệu (tiếng Anh)](curriculum/03-concurrency/README.md)

| ID | Chủ đề | Tạm dịch | Trạng thái |
|---|---|---|---|
| SE-009 | Race Conditions and Atomicity | Tranh chấp và tính nguyên tử | `planned` |
| SE-010 | Locking and Deadlocks | Khóa và khóa chết | `planned` |
| SE-011 | Idempotency | Tính lũy đẳng | `planned` |
| SE-012 | Distributed Locks and Fencing Tokens | Khóa phân tán và fencing token | `planned` |

## 04 Distributed Systems: hệ thống phân tán

[Giới thiệu (tiếng Anh)](curriculum/04-distributed-systems/README.md)

| ID | Chủ đề | Tạm dịch | Trạng thái |
|---|---|---|---|
| SE-013 | Distributed State and Consistency | Trạng thái phân tán và tính nhất quán | `planned` |
| SE-014 | Messaging and Delivery Semantics | Hàng đợi tin nhắn và cách đảm bảo giao tin | `planned` |
| SE-015 | Transactional Outbox and Inbox | Outbox và inbox trong giao dịch | `planned` |
| SE-016 | Distributed Transactions and Sagas | Giao dịch phân tán và saga | `planned` |

## 05 Reliability Engineering: độ tin cậy khi vận hành

[Giới thiệu (tiếng Anh)](curriculum/05-reliability/README.md)

| ID | Chủ đề | Tạm dịch | Trạng thái |
|---|---|---|---|
| SE-017 | Failure Management | Quản lý lỗi và sự cố | `planned` |
| SE-018 | Resilience Patterns | Các mẫu thiết kế giúp hệ thống chịu lỗi | `planned` |
| SE-019 | Observability and Service Objectives | Khả năng quan sát và mục tiêu dịch vụ | `planned` |
| SE-020 | Chaos Engineering | Chủ động gây lỗi để kiểm tra hệ thống | `planned` |

## 06 Computer Science Foundations: nền tảng khoa học máy tính

[Giới thiệu (tiếng Anh)](curriculum/06-computer-science/README.md)

| ID | Chủ đề | Tạm dịch | Trạng thái |
|---|---|---|---|
| SE-021 | Operating Systems | Hệ điều hành | `planned` |
| SE-022 | Memory Management | Quản lý bộ nhớ | `planned` |
| SE-023 | Networking | Mạng máy tính | `planned` |
| SE-024 | Performance and Complexity | Hiệu năng và độ phức tạp | `planned` |

## 07 Software Architecture: kiến trúc phần mềm

[Giới thiệu (tiếng Anh)](curriculum/07-architecture/README.md)

| ID | Chủ đề | Tạm dịch | Trạng thái |
|---|---|---|---|
| SE-025 | Modularity | Chia hệ thống thành module | `planned` |
| SE-026 | Domain Modeling | Mô hình hóa nghiệp vụ | `planned` |
| SE-027 | Architecture Patterns | Các mẫu kiến trúc | `planned` |
| SE-028 | System Evolution | Thay đổi hệ thống theo thời gian | `planned` |

## 08 AI Engineering and Security: kỹ thuật AI và bảo mật

[Giới thiệu (tiếng Anh)](curriculum/08-ai-security/README.md)

| ID | Chủ đề | Tạm dịch | Trạng thái |
|---|---|---|---|
| SE-029 | Authorization and Access Control | Phân quyền và kiểm soát truy cập | `planned` |
| SE-030 | AI Agent Architecture | Kiến trúc AI agent | `planned` |
| SE-031 | AI Evaluation | Đánh giá hệ thống AI | `planned` |
| SE-032 | Agent Reliability and Governance | Độ tin cậy và quản trị agent | `planned` |

## 09 Engineering Judgment: ra quyết định kỹ thuật

[Giới thiệu (tiếng Anh)](curriculum/09-engineering-judgment/README.md)

| ID | Chủ đề | Tạm dịch | Trạng thái |
|---|---|---|---|
| SE-033 | System Design | Thiết kế hệ thống | `planned` |
| SE-034 | Engineering Economics | Bài toán chi phí trong kỹ thuật | `planned` |
| SE-035 | Technical Leadership | Dẫn dắt kỹ thuật | `planned` |
| SE-036 | Capstone Project | Dự án tổng kết | `planned` |
