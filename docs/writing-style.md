# Writing style

Read this page before you write or edit text in this repository, in English or in Vietnamese. It is for people and for
AI agents, and it needs no tool.

These are defaults. When a rule makes a sentence harder to understand, choose the clearer sentence. Do not apply the
rules with search and replace: read the whole paragraph, then edit it.

## Audience

Write for working developers and for people who are teaching themselves. Assume that they can program. Do not assume
that they know the formal name of a concept, or that English or Vietnamese is their first language.

## Author voice

The author has built software for many years and is studying the fundamentals again. The text should sound like that
person: experienced, curious, calm and honest about what is not known yet.

- Do not present the author as an expert who teaches a community.
- Do not present the author as someone who is ashamed of missing knowledge. Say what is being studied, once, and move on.
- Do not turn the author into an inspiring story.

The tone depends on the document:

| Document | Tone |
|---|---|
| README | Personal, approachable, professional |
| Philosophy | Reflective, sincere, restrained |
| Roadmap | Structured, objective |
| Lab problem | Precise, neutral |
| Questions | Open-ended, non-leading |
| Theory | Clear, technically accurate |
| Experiment report | Based on evidence, with observations and interpretation kept apart |
| Personal reflection | Authentic, first person |
| Contribution guide | Friendly, professional |
| Agent instructions | Explicit, unambiguous |

## Vietnamese

- The author's pronoun is "tui". Use it where the author speaks personally: introductions, reasons, opinions and
  reflections. Do not put it in every sentence, and do not replace every "tôi" with "tui" mechanically.
- "Mình" is fine where the grammar asks for it. Use "bạn" for the reader. Use "chúng ta" only when the text works
  through a problem together with the reader.
- Exercises and technical pages usually need no pronoun.
- "Tui" is the only regional marker that the text needs. Do not add particles and spoken forms such as "nha", "nghen",
  "giùm", "ráng" or "mấy cái" to make the text sound casual.
- Write complete sentences that are joined naturally. Several very short sentences in a row sound like advertising.
- Write from the facts. If a sentence only makes sense after you translate it back into English, write it again.

## English

- Be clear, direct and professional. Use "I" for the author and "you" for the reader.
- Prefer common words and short sentences. Avoid idioms, jokes that depend on culture, and marketing language.
- Do not imitate "tui" with slang. Plain English is the equivalent.
- Use American spelling.

In both languages, avoid slogans, invented proverbs, emotional endings, repeated "not A but B" contrasts, lists of
parallel phrases that exist only for rhythm, long dashes, and bold text or lists where a normal paragraph works better.
Say each point once.

## Technical terminology

Use the same term for the same concept in every file. On a Vietnamese page, give both languages the first time a term
appears if readers may not recognize the Vietnamese one. Never translate the names of classes, methods, commands,
settings, environment variables, protocols, statuses or IDs.

| English | Vietnamese | Note |
|---|---|---|
| Invariant | điều kiện bất biến | |
| Correctness | tính đúng đắn | |
| Transaction | transaction | "Giao dịch" can also mean a payment |
| Atomicity | tính nguyên tử | |
| Isolation | tính cô lập | |
| Durability | tính bền vững | |
| Consistency | tính nhất quán | Say which one: the C in ACID, or a consistency model for replicated data |
| Concurrency | xử lý đồng thời | Operations overlap in time. They may still share one processor. |
| Parallelism | xử lý song song | Operations run at the same instant |
| Race condition, deadlock | race condition, deadlock | |
| Idempotency | tính lũy đẳng | |
| Distributed system | hệ thống phân tán | |
| Fault tolerance | khả năng chịu lỗi | The system keeps working while a part of it is faulty |
| Resilience | khả năng chống chịu và phục hồi | Includes recovery after a failure |
| Reliability | độ tin cậy | The system works correctly over a period of time |
| Availability | tính sẵn sàng | The system can be used when it is needed |
| Observability | khả năng quan sát hệ thống | |
| Trade-off | sự đánh đổi | |
| Engineering judgment | khả năng đánh giá và ra quyết định kỹ thuật | |
| Hypothesis | giả thuyết | A prediction that a result could contradict |
| Assumption | giả định | Something taken as true without a check |
| Counterexample | phản ví dụ | |
| Evidence | bằng chứng | |
| Raw evidence | dữ liệu thô | The unedited output of a run |
| Reproducibility | khả năng tái lập kết quả | |

If the Vietnamese term is less clear than the English one, keep the English one.

## Personal statements and attribution

Text in the first person speaks for the author, so it needs a source: something the author wrote, said or approved.

- Do not invent achievements, titles, failures, feelings, motives or numbers.
- Do not write new quotations. Use a blockquote for the author's words only when they are the author's own words.
- If you rephrase something the author said, keep the meaning and do not make it stronger.
- When a personal passage needs a fact that you do not have, ask the author or leave it out.
- The introduction of [README.vi.md](../README.vi.md) uses the author's own wording. Keep it unless the author asks for
  a change.
- A learner's recorded answers stay as the learner wrote them. Where a mistake is described elsewhere, its wording may
  be improved, but never its content.

## AI-assisted writing

AI may draft and edit text here. The person or agent who submits the text is responsible for reading all of it, checking
the technical claims, and confirming that personal statements have a source. Disclosure follows [AI
collaboration](ai-collaboration.md#disclosure).

## Bilingual consistency

The two versions of a page must agree on facts, goals, scope, conditions, rules, responsibilities, level of commitment
and lesson status. The sentences, their order and their number may differ. Write each version for its own readers, and
compare the meaning afterwards.

Both versions keep the same heading levels in the same order, because `make verify` compares them. The questions of a
lab must also have the same difficulty in both languages: a translation must not add a hint or remove one.

## Review checklist

- [ ] I read the page from start to end, as a first-time visitor would.
- [ ] Every sentence gives the reader something, and no point is made twice.
- [ ] Nothing in the first person lacks a source.
- [ ] The technical terms match the table above, and similar terms are not mixed up.
- [ ] English and Vietnamese say the same thing.
- [ ] Nothing hints at the answer to an open lab.
- [ ] Links and heading anchors still work, and `make verify` passes.

## Examples

The sentences in the first column come from earlier versions of this repository.

| Before | After | Reason |
|---|---|---|
| Thấy chỗ nào sai, hoặc chạy lại mà không ra kết quả như đã ghi, bạn báo giúp tui ở đây. | Nếu phát hiện sai sót hoặc không tái lập được một kết quả, bạn có thể gửi đính chính tại đây. | Imitated speech in an instruction |
| Kiến thức có chia sẻ thì mới lớn lên. | *(removed)* | Invented proverb |
| Bài nào còn đang mở thì đừng đăng đáp án giùm tui nha. | Với những bài chưa có lời giải, bạn vui lòng không đăng đáp án trực tiếp. | Spoken particles |
| Chủ đề còn ghi `planned` thì mới có phần giới thiệu. | Các chủ đề có trạng thái `planned` mới chỉ có phần giới thiệu. | Ambiguous sentence |
| A mistake that you do not know about keeps making decisions for you. | *(removed)* | Aphorism in the author's name, without a source |
| You do not need to be senior to correct something here. Evidence counts, titles do not. | Anyone can correct something here, whatever their level of experience. What matters is the evidence. | Slogan with a contrast |
| How does a system behave on its worst day, and who notices first? | This group covers how systems fail while they are in use, how those failures are detected, and how their effects are limited. | Dramatic opening on a reference page |
