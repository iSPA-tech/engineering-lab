# Learning method

This page describes how a lesson works, for the learner and for whoever is teaching it, human or AI.

The order matters. When a lesson starts with a problem, the learner's own reasoning becomes visible before a definition
can influence it. The rest of the lesson can then address the gaps that this reasoning shows.

## The process

| Step | What happens | What is written down |
|---|---|---|
| 1. Present a real-world problem | The learner gets a concrete situation, with no terminology that hints at the answer. | `problem.md` |
| 2. Collect the learner's initial reasoning | The learner answers alone, before any explanation. Incomplete answers are fine. | The answers, unedited |
| 3. Challenge the assumptions | The instructor asks what the answer depends on, including when the answer is right. | The assumptions found |
| 4. Introduce counterexamples | A specific case is tested against the answer. The learner looks for one first. | The case and its effect |
| 5. Identify knowledge gaps | What was missing: a fact, a mechanism, a term or a habit? | Open questions |
| 6. Introduce formal terminology | The idea now gets its name, so that the learner can look it up. | Terms, in the learner's words |
| 7. Explain underlying principles | Why does it work this way, and under which conditions does it stop working? | A short explanation with sources |
| 8. Form an experiment hypothesis | A prediction that a result could contradict. | [hypothesis](../templates/hypothesis.md) |
| 9. Implement the experiment | The learner builds the core part in a Learning Lab. | [experiment](../templates/experiment.md) |
| 10. Observe and measure | Run it and keep the raw output, before interpreting anything. | Raw evidence |
| 11. Interpret results | What does the evidence support? What else could explain it? | [result](../templates/result.md) |
| 12. Explain trade-offs and limitations | Where would this conclusion be wrong or too expensive to apply? | Limits, stated with the conclusion |
| 13. Apply knowledge to an unfamiliar problem | A new situation in which the same idea is not announced. | [assessment](../templates/assessment.md) |
| 14. Record corrections | Mistakes by the learner and by the instructor. | [correction](../templates/correction.md) |
| 15. Review after a delay | The learner explains the idea again without notes. | Date and result of the review |

Steps 3 to 7 usually repeat. If the learner cannot do step 13 yet, return to the step where the gap is. This is a normal
part of a lesson.

A lesson can stop at any step. Its status must then make clear that it is unfinished. Do not mark it as completed.

## The methods behind it

| Method | How it is used here |
|---|---|
| Socratic Method | The instructor asks questions that make the learner's own reasoning visible, and lets the learner find the contradiction. |
| First Principles Thinking | Before using a known pattern, list what must be true and what is only customary. |
| Problem-based Learning | Every lesson begins with a problem. Theory is introduced when the problem needs it. |
| Experiential Learning | The learner does something, observes it, reflects on it and tries again with a changed idea. |
| Retrieval Practice | The learner recalls and explains from memory instead of rereading. |
| Feynman Technique | The learner explains the idea in plain language to somebody who does not know it, and marks where the explanation breaks. |
| Spaced Repetition | Reviews are spread out over time, with longer gaps after success and shorter gaps after failure. |

Sources are listed in [the references](../references/README.md#learning-methods). Retrieval practice and spacing have
solid experimental support. The Feynman Technique is a popular name for explaining something simply; treat it as a
practical habit, not as a research result.

## Two kinds of lab

### Learning Lab

The goal is that the learner understands a principle. The learner builds the core implementation.

AI may explain, give hints and review, when the learner asks for it. AI does not write the core part, and the setup it
provides must not give the solution away.

### Verification Lab

The goal is a reliable answer to a question. Who typed the code matters less than whether the result can be checked.

AI may help to build the environment, automate the runs, benchmark, simulate and test hypotheses. The result must be
verifiable independently: another person, starting from a clean checkout, can run it and compare.

### Choosing between them

| | Learning Lab | Verification Lab |
|---|---|---|
| Question | Does the learner understand this? | Is this claim true? |
| Core implementation | Learner | Anyone, with disclosure |
| Counts as evidence of the learner's skill | Yes, at the recorded assistance level | No, only of the ability to review it |
| Finished when | The learner can apply it to a new problem | The result was reproduced and its limits are stated |

One topic may need both. Keep them in separate folders, so that nobody mistakes one for the other.

## Review schedule

A common starting point is to review after 2 days, 1 week, 3 weeks and 2 months. These intervals are only a convenient
default: shorten them after a failed review and lengthen them after an easy one.

A review is a question answered from memory. Rereading the notes does not count.

## When the instructor is wrong

Instructors make mistakes too, whether they are human or AI. When that happens, the instructor says so clearly, records
the mistake with the [correction template](../templates/correction.md), and checks which earlier conclusions depended on
it.
