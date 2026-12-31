# 04 Distributed Systems

This group covers how to build a dependable system from machines that can fail separately and that communicate over an
unreliable network.

[Back to the roadmap](../../ROADMAP.md)

## Topics

| ID | Topic | Guiding question |
|---|---|---|
| SE-013 | Distributed State and Consistency | When two copies disagree, what is a reader allowed to see? |
| SE-014 | Messaging and Delivery Semantics | What does "delivered" mean, and to whom? |
| SE-015 | Transactional Outbox and Inbox | How do a database change and a message stay in agreement? |
| SE-016 | Distributed Transactions and Sagas | How do you undo work that has already happened elsewhere? |

## Learning objectives

- Describe partial failure, and explain why a timeout does not tell you what happened.
- Compare consistency models by what a client can observe.
- Explain the difference between at-most-once and at-least-once delivery, and where duplicates come from.
- Compare two-phase commit with a saga in terms of failure handling, not only structure.

## Prerequisites

- Group 02, for transactions.
- Group 03, for idempotency and locking.

## Related concepts

Replication lag, quorums, logical clocks, consensus, message ordering, compensation, dead-letter queues.

## Proposed experiments

These are early ideas. Each one still needs a proper design.

- SE-013: read from a delayed replica and record which guarantees a client loses.
- SE-014: stop a consumer at different points around the acknowledgement and count lost and repeated messages.
- SE-015: crash a process between a database commit and a message publish, with and without an outbox.
- SE-016: fail each step of a multi-step workflow in turn and check the final state of every participant.

## Expected competencies

After this group, a learner should be able to list the ways in which a remote call can fail, say what each side believes
after each failure, and design a recovery that is safe to run more than once.
