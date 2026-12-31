# 07 Software Architecture

This group covers the structure of software systems, in particular the decisions that are expensive to change later.

[Back to the roadmap](../../ROADMAP.md)

## Topics

| ID | Topic | Guiding question |
|---|---|---|
| SE-025 | Modularity | What can change here without anyone else noticing? |
| SE-026 | Domain Modeling | Does the code say what the business means? |
| SE-027 | Architecture Patterns | Which problem was this pattern invented for? |
| SE-028 | System Evolution | How do you change a system while people are using it? |

## Learning objectives

- Evaluate a module boundary by what it hides and how often it has to change.
- Turn an informal business description into a model, and find the places where the description is ambiguous.
- Explain an architecture pattern by its forces and costs, including when not to use it.
- Plan a migration in which every intermediate step works.

## Prerequisites

- Group 01, for stating rules and contracts.
- Experience of maintaining a codebase that you did not write is helpful.

## Related concepts

Coupling and cohesion, information hiding, bounded contexts, dependency direction, backward compatibility, technical debt.

## Proposed experiments

These are early ideas. Each one still needs a proper design.

- SE-025: apply the same change request to two versions of a small program and compare what had to be touched.
- SE-026: give one written requirement to several readers and compare the models that they produce.
- SE-027: implement one use case with and without a pattern, then add an unexpected requirement to both.
- SE-028: rename a database column under constant traffic without a failed request.

## Expected competencies

After this group, a learner should be able to explain why a system is shaped the way it is, propose a change with its
costs, and write an architecture decision that a reader can disagree with precisely.
