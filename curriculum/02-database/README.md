# 02 Database Engineering

This group covers what a relational database does with data between the query and the disk, and what it guarantees along
the way.

[Back to the roadmap](../../ROADMAP.md)

## Topics

| ID | Topic | Guiding question |
|---|---|---|
| SE-005 | Storage Engines and Indexes | How is a row stored, and how is it found again? |
| SE-006 | Transactions and Durability | What is guaranteed after a commit, and what can still be lost? |
| SE-007 | Isolation Levels and Anomalies | What can one transaction see of another? |
| SE-008 | Query Optimization | Why did the optimizer choose this plan? |

## Learning objectives

- Explain how a B+ tree index is laid out and what it costs to maintain.
- Describe what happens between `COMMIT` and data being safe on disk.
- Reproduce the common isolation anomalies and say which isolation level prevents each of them.
- Read an execution plan and test an explanation for it.

## Prerequisites

- Working SQL: joins, aggregation, and creating tables and indexes.
- Group 01, in particular the habit of stating what must be true.

## Related concepts

Pages and buffer pools, write-ahead logging, multiversion concurrency control, cardinality estimates, covering indexes.

## Proposed experiments

These are early ideas. Each one still needs a proper design. Labs that need a database are expected to use MySQL 8.4 in
a disposable container.

- SE-005: compare the insert time and size of the same table with sequential and random primary keys.
- SE-006: kill the database process at different moments and check what survived, under different durability settings.
- SE-007: run two scripted sessions side by side and record what each one reads at every isolation level.
- SE-008: change the data distribution without changing the query, and observe when the plan changes.

## Expected competencies

After this group, a learner should be able to predict how a schema or query will behave before running it, check the
prediction with a measurement, and explain the difference when the prediction was wrong.
