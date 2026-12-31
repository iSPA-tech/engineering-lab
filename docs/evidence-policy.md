# Evidence policy

This policy applies one rule: never promote an assumption to a fact without evidence. Every conclusion in this
repository therefore carries a status and enough information for a reader to check it.

## Statuses

| Status | Use it when | Do not use it when |
|---|---|---|
| `HYPOTHESIS` | You have a prediction that a result could contradict | You already know the result |
| `SOURCE_VERIFIED` | You read a primary source (specification, official documentation, source code, paper) and it says this | You remember reading it, or an AI told you what it says |
| `DATA_VERIFIED` | Data that you inspected supports the claim, and you can say where the data came from | The data was summarized for you and you did not look at it |
| `REPRODUCED` | The effect was produced again by following the written steps | It happened once |
| `TEST_VERIFIED` | An automated test checks the claim, and you have seen that test fail when the claim is broken | The test has only ever passed |
| `INDEPENDENTLY_VERIFIED` | A different person, or a genuinely different method, reached the same result without relying on the first one | A second AI agreed |
| `PRODUCTION_VERIFIED` | The behavior was observed in a real system under real use, and publishing that is allowed | It was only run on a development machine |
| `UNVERIFIED` | Nobody has checked the claim yet, or the check was incomplete | The check was completed and contradicted the claim; use `DISPROVED` |
| `DISPROVED` | Evidence contradicts the claim | You doubt the claim, but have no evidence against it |
| `SUPERSEDED` | A later conclusion replaces this one. Link to it. | The claim was simply wrong; use `DISPROVED` |

The statuses are not a sequence of steps. A claim can hold several of them at once, such as `SOURCE_VERIFIED` and
`REPRODUCED`. It can skip most of them, and it can go from `PRODUCTION_VERIFIED` to `DISPROVED` when somebody finds the
condition that was missing.

Choose the statuses that describe what was actually done. When in doubt, use the weaker one.

## What a conclusion must state

| Field | Question it answers |
|---|---|
| Claim | What exactly do you say is true? One sentence, narrow enough to be wrong. |
| Supporting evidence | What did you observe? |
| Evidence source | Where can a reader find it? A file, a command, a link with a version or date. |
| Verification method | How was it checked, and by whom: a person, a tool or an AI? |
| Environment | Operating system, architecture, versions and relevant settings. |
| Limitations | Where might it not hold? |
| Remaining uncertainty | What do you still not know? |
| Last verification date | When was it last checked? |

Example:

```yaml
# Invented example. Not a real result.
claim: Program X uses less memory than program Y when it reads the sample file.
status: [REPRODUCED]
supporting_evidence: Peak memory was lower for X in 10 of 10 runs.
evidence_source: labs/SE-000-example/results/2030-01-15.txt
verification_method: Measured by a script, run by the author. No second person has repeated it.
environment: Example OS 1.0, arm64, PHP 8.4
limitations: One file size and one file format.
remaining_uncertainty: Unknown whether the difference remains for very small files.
last_verified: 2030-01-15
```

## Rules

1. **Observation first, interpretation second.** Write what happened before you write what it means, and keep them visibly
   separate.
2. **Keep the raw output.** A summary cannot be checked again.
3. **A measurement without an environment is not a result.**
4. **State what would disprove the claim.** If nothing could, it is an opinion. Opinions are welcome when labeled.
5. **Failed and contradictory runs stay in the record.** If you exclude a run, say so and say why.
6. **Absence of evidence is not evidence of absence.** "We did not see the problem in 100 runs" is the claim. "The
   problem does not exist" is not.

## AI and independence

Two AI systems that agree are not independent evidence. They may share training data, they may share the prompt that led
them there, and the second one may simply have accepted the first one's framing.

The same applies to one model that is asked twice, and to a person who approves an AI conclusion without checking it.

AI output becomes evidence when it points to something that can be checked, and somebody checks that thing: a command
that was run, a source that was opened, a test that can fail. The evidence is then the output, the source or the test,
not the AI's statement about it.

## Changing a conclusion

Do not edit a published conclusion silently. Mark it `DISPROVED` or `SUPERSEDED`, link to a record made with
[templates/correction.md](../templates/correction.md), and check which other pages depended on it. Fixing a typo does
not need a record.
