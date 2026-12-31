# 03 Concurrency

This group covers what can go wrong when several operations overlap in time, and the ways to keep the result correct.

[Back to the roadmap](../../ROADMAP.md)

## Topics

| ID | Topic | Guiding question |
|---|---|---|
| SE-009 | Race Conditions and Atomicity | Which steps must take effect as a single step, and what can interfere between them? |
| SE-010 | Locking and Deadlocks | What does a lock protect, and what does it cost? |
| SE-011 | Idempotency | What happens if the same request arrives twice? |
| SE-012 | Distributed Locks and Fencing Tokens | What if the lock holder is paused and does not know it lost the lock? |

## Learning objectives

- Find the window in which a race condition can occur, and reproduce it on purpose.
- Compare pessimistic locking, optimistic locking and atomic updates for a given workload.
- Explain how a deadlock forms and what the system does about it.
- Explain why a lock with an expiry time is not enough to guarantee exclusive access.

## Prerequisites

- Group 02, especially transactions and isolation levels.
- Basic knowledge of processes and threads. SE-021 covers them in more depth.

## Related concepts

Critical sections, compare-and-swap, lock ordering, leases, retries, linearizability.

## Proposed experiments

These are early ideas. Each one still needs a proper design.

- SE-009: increment one counter from many processes and measure how many updates are lost.
- SE-010: create a deadlock on demand with two sessions, then change one thing at a time until it stops.
- SE-011: deliver the same request many times, in parallel and in sequence, and compare the final state.
- SE-012: pause a lock holder for longer than the lease and observe what it does when it wakes up.

## Expected competencies

After this group, a learner should be able to look at code that is correct for one user, describe an interleaving that
breaks it, reproduce that interleaving, and justify the choice of protection.
