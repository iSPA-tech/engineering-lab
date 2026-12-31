# iSPA Engineering Lab

**Becoming an Engineer** · Learning Software Engineering in Public

[![verify](https://github.com/iSPA-tech/engineering-lab/actions/workflows/verify.yml/badge.svg)](https://github.com/iSPA-tech/engineering-lab/actions/workflows/verify.yml)

[Tiếng Việt](README.vi.md) · [Learning philosophy](PHILOSOPHY.md) · [Roadmap](ROADMAP.md) · [First lab](labs/SE-001-invariants/README.md)

> Just a newbie at everything.

That is the bio on my personal GitHub profile, and it is the attitude I want to keep while I learn.

I started teaching myself programming in November 2011. My field of study before that was biology. Most of what I know
about programming comes from work: I ran into a problem, read about it, experimented, chose a solution that fit and
moved on to the next problem.

After more than 15 years, there are techniques I have used for a long time but only recently learned the names of. There
are also things I thought I understood until I had to explain them to someone else, and then I saw how much I still had
to learn.

So I decided to take the time to study again, starting with the fundamentals of software engineering. iSPA Engineering
Lab is where I record that work.

I am doing this in public because the questions I run into are probably not only mine, especially among people who
taught themselves to program. If you are interested in the same topics, I would be glad to explore, experiment and
discuss them with you.

Nguyễn Minh Vương

## Curriculum

The roadmap has 36 topics in nine groups. Each group has a short overview. The detailed content of a lesson is written
only when work on that lesson begins.

| Group | Topics |
|---|---|
| [01 Software Correctness](curriculum/01-correctness/README.md) | SE-001 to SE-004 |
| [02 Database Engineering](curriculum/02-database/README.md) | SE-005 to SE-008 |
| [03 Concurrency](curriculum/03-concurrency/README.md) | SE-009 to SE-012 |
| [04 Distributed Systems](curriculum/04-distributed-systems/README.md) | SE-013 to SE-016 |
| [05 Reliability Engineering](curriculum/05-reliability/README.md) | SE-017 to SE-020 |
| [06 Computer Science Foundations](curriculum/06-computer-science/README.md) | SE-021 to SE-024 |
| [07 Software Architecture](curriculum/07-architecture/README.md) | SE-025 to SE-028 |
| [08 AI Engineering and Security](curriculum/08-ai-security/README.md) | SE-029 to SE-032 |
| [09 Engineering Judgment](curriculum/09-engineering-judgment/README.md) | SE-033 to SE-036 |

[ROADMAP.md](ROADMAP.md) lists every topic and its status.

## How the learning works

Each lesson starts with a real-world problem. The learner answers it alone first. Discussion, counterexamples, a
hypothesis and an experiment come after that. Terminology and theory are introduced once the problem is understood.

```text
question → hypothesis → experiment → raw evidence → interpretation → review → conclusion
               ↑                                                        │
               └──────────────── correction or new question ────────────┘
```

Every conclusion states its evidence, its environment and its limits. New evidence can disprove or replace a conclusion,
and the old version stays visible when that happens.

For the details, see the [learning philosophy](PHILOSOPHY.md), the [learning method](docs/learning-method.md), the
[evidence policy](docs/evidence-policy.md) and the [experiment standard](docs/experiment-standard.md).

## Current progress

| Lab | Status |
|---|---|
| [SE-001 Invariants](labs/SE-001-invariants/README.md) | The problem is ready. I have not answered it yet, so no solution is published. |
| SE-002 to SE-036 | Planned |

No experiment has been completed yet, and there are no results to report.

## Working through a lab

If you are not sure where to start, take [SE-001](labs/SE-001-invariants/README.md).

1. Read the problem and write down your own answers before you read anyone else's.
2. Look for a case that breaks your answer.
3. Write a hypothesis, then test it with an experiment.
4. Record what happened, including anything you did not expect.
5. Come back after a few days and explain it again without your notes.

To run things locally, you need Git, Make and Bash, plus either PHP 8.3 or newer (with mbstring) or Docker:

```bash
git clone https://github.com/iSPA-tech/engineering-lab.git
cd engineering-lab
make doctor            # check your tools
make lab LAB=SE-001    # show the lab's status and run its starter
make verify            # run the repository checks
```

The commands work on macOS and Linux. If your machine has no suitable PHP, they use a PHP 8.4 container pinned to an
exact version, and Docker must be running.

## How AI is used

This project uses AI for the following work:

- Teaching: asking questions, challenging my reasoning and explaining concepts.
- Support: environments, automation, review and editing.
- Preparing the initial structure, documents, templates and scripts of this repository, from a brief that I provided.

I do my own exercises. Every assessment records how much AI helped. AI can also be wrong, so its explanations need
evidence, and two models giving the same answer does not count as evidence. The rules are in
[docs/ai-collaboration.md](docs/ai-collaboration.md) and [AGENTS.md](AGENTS.md).

## Contributing and corrections

This repository is a record of learning, so parts of it may be wrong. You can rerun an experiment, question a conclusion
or fix a mistake. [CONTRIBUTING.md](CONTRIBUTING.md) explains how.

Please do not post answers in the open for labs that have no published solution yet. If you want to discuss your own
answer, open an issue and put the answer in a collapsed block, as described in CONTRIBUTING.md.

If you find an error, or cannot reproduce a result, please [open a
correction](https://github.com/iSPA-tech/engineering-lab/issues/new?template=correction.yml). Significant corrections
are kept on record, whether the mistake was mine or an AI's.

## License

- Original source code, including scripts, configuration and code samples: [MIT](LICENSE).
- Original documentation, including lessons, problems and templates: [CC BY 4.0](LICENSE-DOCS).
- Third-party libraries, quotations and referenced works stay under their owners' terms.

When you reuse the documentation, please credit "Nguyễn Minh Vương, iSPA Engineering Lab" and link to this repository.

## Related projects

- [iSPA](https://ispa.tech)
- [iSPA CMS](https://github.com/iSPA-tech/ispa-cms)
- [iSPA Element](https://github.com/iSPA-tech/ispa-element)

Engineering Lab is an independent project and does not depend on their code.
