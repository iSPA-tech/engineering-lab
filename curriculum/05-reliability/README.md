# 05 Reliability Engineering

This group covers how systems fail while they are in use, how those failures are detected, and how their effects are
limited.

[Back to the roadmap](../../ROADMAP.md)

## Topics

| ID | Topic | Guiding question |
|---|---|---|
| SE-017 | Failure Management | What fails, how is it noticed and who acts? |
| SE-018 | Resilience Patterns | When does a retry help, and when does it make things worse? |
| SE-019 | Observability and Service Objectives | Can you explain a problem that you did not predict? |
| SE-020 | Chaos Engineering | How do you safely test an assumption about how a system fails? |

## Learning objectives

- Classify failures by cause, effect and how they are detected.
- Explain timeouts, retries, backoff, circuit breakers and bulkheads by the failure that each one addresses.
- Define a service level objective from what users experience, and use it to make a decision.
- Design a failure experiment with a hypothesis, a limited blast radius and a stop condition.

## Prerequisites

- Group 04, for partial failure and message delivery.
- Basic statistics: averages, percentiles, and why they differ.

## Related concepts

Error budgets, tail latency, load shedding, graceful degradation, blameless postmortems, runbooks.

## Proposed experiments

These are early ideas. Each one still needs a proper design. They run in local, disposable environments only.

- SE-017: take one failure and compare how long it takes to detect it with three different signals.
- SE-018: put a slow dependency behind different retry policies and measure the load that reaches it.
- SE-019: hide a fault in a small service, then try to locate it using only its telemetry.
- SE-020: state what a system should do when a dependency disappears, remove the dependency, and compare.

## Expected competencies

After this group, a learner should be able to describe how a system fails before it fails, choose protections for a stated
reason, and write an incident analysis that separates facts from guesses.
