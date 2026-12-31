# 08 AI Engineering and Security

This group covers how to control what users, services and AI agents are allowed to do, and how to evaluate systems that
contain a model.

[Back to the roadmap](../../ROADMAP.md)

## Topics

| ID | Topic | Guiding question |
|---|---|---|
| SE-029 | Authorization and Access Control | Who may do what, to which object, and where is that decided? |
| SE-030 | AI Agent Architecture | What does the model decide, and what does ordinary code decide? |
| SE-031 | AI Evaluation | How do you measure something that answers differently each time? |
| SE-032 | Agent Reliability and Governance | What happens when an agent is wrong, and who can stop it? |

## Learning objectives

- Separate authentication from authorization, and compare role-based and attribute-based access control.
- Describe the loop, tools, memory and permissions of an AI agent.
- Build an evaluation with a defined task, a baseline and a known error rate.
- Explain prompt injection, and why instructions found in data must not be trusted.

## Prerequisites

- Group 01, for precise rules.
- Group 05, for failure handling and observability.

## Related concepts

Least privilege, confused deputy, audit logs, human approval, test-set contamination, model and prompt versioning.

## Proposed experiments

These are early ideas. Each one still needs a proper design. Security experiments run only against local systems built
for the lab.

- SE-029: build a small application with an authorization gap, then find it with a systematic test instead of by reading.
- SE-030: move one decision from the model to code and compare the failure cases.
- SE-031: run the same evaluation many times and measure how much the score varies by itself.
- SE-032: place a hostile instruction inside a document that an agent reads, and record what the agent does.

## Expected competencies

After this group, a learner should be able to design access rules that can be tested, evaluate an AI feature without
misleading themselves, and state which actions an agent must never take alone.
