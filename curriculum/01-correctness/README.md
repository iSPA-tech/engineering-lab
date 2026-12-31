# 01 Software Correctness

This group covers how to state what correct behavior means for a piece of software, and how to check that the software
behaves that way.

[Back to the roadmap](../../ROADMAP.md)

## Topics

| ID | Topic | Guiding question |
|---|---|---|
| SE-001 | [Invariants](../../labs/SE-001-invariants/README.md) | What must stay true, whatever the software does? |
| SE-002 | State Machines | Which states can a thing be in, and which moves between them are allowed? |
| SE-003 | Design by Contract | What does each side of a call promise, and who is at fault when it breaks? |
| SE-004 | Testing Fundamentals | What does a passing test tell you, and what does it not? |

## Learning objectives

- Describe correct behavior precisely enough that somebody else can check it.
- Tell the difference between an example that works and a rule that holds.
- Decide where in a system a rule should be checked.
- Explain what a set of tests does and does not demonstrate.

## Prerequisites

- Ability to read and write small programs in one language. The labs use PHP.
- Basic boolean logic: and, or, not, implies.

## Related concepts

Preconditions and postconditions, data validation, type systems, property-based testing, regression tests.

## Proposed experiments

These are early ideas. Each one still needs a proper design. The experiment for SE-001 is chosen after the learner's
first attempt.

- SE-002: generate random sequences of events for a small workflow and record which illegal states are reachable.
- SE-003: break one side of a contract on purpose and compare where the failure becomes visible, with and without checks.
- SE-004: introduce small faults into a function and count how many of them its tests detect.

## Expected competencies

After this group, a learner should be able to examine an unfamiliar feature, state what correct means for it, find a
sequence of events that would break it, and write a test that fails for the right reason.
