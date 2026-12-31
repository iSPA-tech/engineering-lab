# Lộ trình

[English](ROADMAP.md)

Lộ trình gồm 36 chủ đề, chia thành chín nhóm. Đây là những chủ đề tui dự định học, không kèm thời hạn hoàn thành.

## Cách đọc

- Mỗi chủ đề giữ nguyên mã, kể cả khi thứ tự học thay đổi.
- Nhìn chung, nhóm sau dựa trên kiến thức của nhóm trước. Trang giới thiệu của mỗi nhóm có ghi kiến thức cần chuẩn bị,
  nên bạn có thể bắt đầu từ nhóm khác nếu đã có đủ kiến thức đó.
- Các chủ đề có trạng thái `planned` mới chỉ có phần giới thiệu. Bài học được viết khi đến lượt, vì câu hỏi của bài sau
  được đặt ra dựa trên kết quả của các bài trước.

| Trạng thái | Ý nghĩa |
|---|---|
| `planned` | Mới có phần giới thiệu của nhóm, chưa viết nội dung khác. |
| `awaiting_learner_attempt` | Đề bài đã được công bố, người học chưa trả lời. |
| `in_progress` | Người học đã có câu trả lời đầu tiên, đang thảo luận hoặc làm thí nghiệm. |
| `awaiting_review` | Người học đã làm xong, đang chờ phản biện hoặc kiểm tra lại sau một thời gian. |
| `completed` | Bài làm đã được phản biện, bằng chứng và các đính chính đã được ghi lại. |

Một chủ đề đã `completed` vẫn có thể được đính chính về sau.

## 01 Software Correctness: tính đúng đắn của phần mềm

[Giới thiệu (tiếng Anh)](curriculum/01-correctness/README.md)

| ID | Chủ đề | Tên tiếng Việt | Trạng thái |
|---|---|---|---|
| SE-001 | [Invariants](labs/SE-001-invariants/README.vi.md) | Điều kiện bất biến | `awaiting_learner_attempt` |
| SE-002 | State Machines | Máy trạng thái | `planned` |
| SE-003 | Design by Contract | Thiết kế theo hợp đồng | `planned` |
| SE-004 | Testing Fundamentals | Kiến thức nền tảng về kiểm thử | `planned` |

## 02 Database Engineering: kỹ thuật cơ sở dữ liệu

[Giới thiệu (tiếng Anh)](curriculum/02-database/README.md)

| ID | Chủ đề | Tên tiếng Việt | Trạng thái |
|---|---|---|---|
| SE-005 | Storage Engines and Indexes | Storage engine và chỉ mục | `planned` |
| SE-006 | Transactions and Durability | Transaction và tính bền vững của dữ liệu | `planned` |
| SE-007 | Isolation Levels and Anomalies | Các mức cô lập và hiện tượng bất thường | `planned` |
| SE-008 | Query Optimization | Tối ưu truy vấn | `planned` |

## 03 Concurrency: xử lý đồng thời

[Giới thiệu (tiếng Anh)](curriculum/03-concurrency/README.md)

| ID | Chủ đề | Tên tiếng Việt | Trạng thái |
|---|---|---|---|
| SE-009 | Race Conditions and Atomicity | Race condition và tính nguyên tử | `planned` |
| SE-010 | Locking and Deadlocks | Khóa (lock) và deadlock | `planned` |
| SE-011 | Idempotency | Tính lũy đẳng | `planned` |
| SE-012 | Distributed Locks and Fencing Tokens | Khóa phân tán và fencing token | `planned` |

## 04 Distributed Systems: hệ thống phân tán

[Giới thiệu (tiếng Anh)](curriculum/04-distributed-systems/README.md)

| ID | Chủ đề | Tên tiếng Việt | Trạng thái |
|---|---|---|---|
| SE-013 | Distributed State and Consistency | Trạng thái phân tán và tính nhất quán | `planned` |
| SE-014 | Messaging and Delivery Semantics | Trao đổi message và các mức đảm bảo gửi nhận | `planned` |
| SE-015 | Transactional Outbox and Inbox | Mẫu Transactional Outbox và Inbox | `planned` |
| SE-016 | Distributed Transactions and Sagas | Transaction phân tán và saga | `planned` |

## 05 Reliability Engineering: độ tin cậy của hệ thống

[Giới thiệu (tiếng Anh)](curriculum/05-reliability/README.md)

| ID | Chủ đề | Tên tiếng Việt | Trạng thái |
|---|---|---|---|
| SE-017 | Failure Management | Quản lý lỗi và sự cố | `planned` |
| SE-018 | Resilience Patterns | Các mẫu thiết kế giúp hệ thống chống chịu và phục hồi | `planned` |
| SE-019 | Observability and Service Objectives | Khả năng quan sát hệ thống và mục tiêu chất lượng dịch vụ | `planned` |
| SE-020 | Chaos Engineering | Chủ động gây lỗi để kiểm chứng hệ thống | `planned` |

## 06 Computer Science Foundations: kiến thức nền tảng về khoa học máy tính

[Giới thiệu (tiếng Anh)](curriculum/06-computer-science/README.md)

| ID | Chủ đề | Tên tiếng Việt | Trạng thái |
|---|---|---|---|
| SE-021 | Operating Systems | Hệ điều hành | `planned` |
| SE-022 | Memory Management | Quản lý bộ nhớ | `planned` |
| SE-023 | Networking | Mạng máy tính | `planned` |
| SE-024 | Performance and Complexity | Hiệu năng và độ phức tạp thuật toán | `planned` |

## 07 Software Architecture: kiến trúc phần mềm

[Giới thiệu (tiếng Anh)](curriculum/07-architecture/README.md)

| ID | Chủ đề | Tên tiếng Việt | Trạng thái |
|---|---|---|---|
| SE-025 | Modularity | Chia hệ thống thành module | `planned` |
| SE-026 | Domain Modeling | Mô hình hóa nghiệp vụ | `planned` |
| SE-027 | Architecture Patterns | Các mẫu kiến trúc | `planned` |
| SE-028 | System Evolution | Thay đổi hệ thống theo thời gian | `planned` |

## 08 AI Engineering and Security: kỹ thuật AI và bảo mật

[Giới thiệu (tiếng Anh)](curriculum/08-ai-security/README.md)

| ID | Chủ đề | Tên tiếng Việt | Trạng thái |
|---|---|---|---|
| SE-029 | Authorization and Access Control | Phân quyền và kiểm soát truy cập | `planned` |
| SE-030 | AI Agent Architecture | Kiến trúc AI agent | `planned` |
| SE-031 | AI Evaluation | Đánh giá hệ thống AI | `planned` |
| SE-032 | Agent Reliability and Governance | Độ tin cậy và quản trị agent | `planned` |

## 09 Engineering Judgment: đánh giá và ra quyết định kỹ thuật

[Giới thiệu (tiếng Anh)](curriculum/09-engineering-judgment/README.md)

| ID | Chủ đề | Tên tiếng Việt | Trạng thái |
|---|---|---|---|
| SE-033 | System Design | Thiết kế hệ thống | `planned` |
| SE-034 | Engineering Economics | Chi phí và lợi ích của quyết định kỹ thuật | `planned` |
| SE-035 | Technical Leadership | Dẫn dắt về kỹ thuật | `planned` |
| SE-036 | Capstone Project | Dự án tổng kết | `planned` |
