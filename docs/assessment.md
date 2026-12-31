# Assessment

An assessment records what the learner can do now, how much help was involved, and which evidence supports that judgment.

It uses two separate scales. One describes knowledge, the other describes AI assistance. They are independent: a learner
can explain a topic very well (L2) while all the code was written by AI (A4), and can write working code alone (A0)
without being able to explain why it works.

## Knowledge levels

| Level | Name | What the learner can do | Typical evidence |
|---|---|---|---|
| L0 | Unknown | Not yet able to say what it is, or not assessed yet | None |
| L1 | Awareness | Recognize the concept and say what it is for | Names it in a relevant situation |
| L2 | Explanation | Explain how and why it works, without notes | An explanation that survives follow-up questions |
| L3 | Application | Use it correctly in a familiar kind of problem | Working result, with the choices justified |
| L4 | Analysis | Find where it fails, compare alternatives and explain the trade-offs | A counterexample or a comparison produced by the learner |
| L5 | Transfer and Teaching | Use it in an unfamiliar problem that does not mention it, and teach it | Solution to a new problem, and another person who now understands |

Recognizing a term is L1. Years of using something are a reason to assess it, not a level.

## AI assistance levels

| Level | Description | What the learner did |
|---|---|---|
| A0 | Independent | Everything, with ordinary documentation and no AI |
| A1 | Assisted with hints | The reasoning and the implementation, after hints or questions from AI |
| A2 | Assisted implementation | The design and parts of the implementation, while AI wrote other parts |
| A3 | AI implementation reviewed by learner | The review: found problems, and can explain and defend the result |
| A4 | AI implementation and explanation | Read the result |

If the level changed during the work, record the highest level that affected the assessed part.

## Rules

1. **Write both values together,** for example `L3 / A1`. A knowledge level without an assistance level is incomplete.
2. **Code written by AI is not evidence of the learner's ability to implement.** At A2, only the learner's own part
   counts. At A3 it can show analysis and review skill. At A4 it shows nothing about implementation.
3. **Assess one topic at a time.** Skill in one topic is not evidence for a neighboring topic.
4. **Record what was observed** before the level. Another person should be able to disagree with the level by looking at
   the same evidence.
5. **Self-assessment is recorded separately** and labeled as such.
6. **Not assessed is a valid state.** Write "not assessed" rather than guessing. L0 with evidence and "not assessed" are
   different things.
7. **Levels can go down.** A failed delayed review is new evidence.

L3 and above need a problem that the learner had not seen before. L5 also needs a delayed review.

## Recording an assessment

Use [templates/assessment.md](../templates/assessment.md). A short form is enough for small checks:

```yaml
# Invented example. It does not describe a real learner.
learner: example-learner
topic: SE-004
knowledge: L2
assistance: A1
observed: Explained what a passing test does not prove, after one hint about untested inputs.
not_shown: Did not write a test for an unfamiliar problem.
assessor: AI instructor
date: 2030-01-15
next_review: 2030-01-22
```

Personal assessment records belong in the learner's private journal. They are published only when the learner decides to do
that, as described in [the publication policy](publication-policy.md).

## Limits of this scale

The levels are a shared vocabulary. They are not a measurement. Two assessors may disagree, and an AI assessor
may be too generous. When a level matters, ask a second person to look at the evidence without seeing the first level.
