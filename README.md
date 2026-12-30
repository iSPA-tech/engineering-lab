# iSPA Engineering Lab

**Becoming an Engineer** · Learning Software Engineering in Public

[![verify](https://github.com/iSPA-tech/engineering-lab/actions/workflows/verify.yml/badge.svg)](https://github.com/iSPA-tech/engineering-lab/actions/workflows/verify.yml)

[Tiếng Việt](README.vi.md) · [Philosophy](PHILOSOPHY.md) · [Roadmap](ROADMAP.md) · [First lab](labs/SE-001-invariants/README.md)

I started teaching myself programming in November 2011. My academic background is in biology.

Over the years, I have built websites, libraries, and software systems. Along the way, I have made mistakes, misunderstood
concepts, and discovered problems I never knew existed.

This repository is my public engineering notebook.

Whenever I encounter an interesting engineering problem, I try to understand it, reproduce it, experiment with possible
solutions, and document what I learn.

Some experiments may confirm my assumptions. Others may prove me wrong. Both are valuable.

You are welcome to run these experiments, challenge the conclusions, suggest better solutions, and share what you learn.

Knowledge grows when shared.

— Nguyễn Minh Vương

## Why this project exists

> I'm not afraid of people knowing that I'm wrong. I'm afraid of not knowing where I'm wrong.

You can build software for years and still carry a wrong idea of how part of it works, because nothing has forced you to
check. I want to find those ideas in my own head. So I am going back to the fundamentals, one topic at a time, and testing
what I believe instead of assuming that experience has already tested it.

I do it in public for two reasons. Other people can see mistakes that I cannot, and somebody else may have the same
question.

I am not writing as an expert. This is a learner's record, and parts of it will be wrong until someone, possibly you,
points it out.

## Learning philosophy

- **Learn by questioning. Build by experimenting. Grow by sharing.**
- Start from a real problem. The formal name comes later.
- Never promote an assumption to a fact without evidence.
- Keep the failed experiments and the corrections. They are part of the result.

The longer version is in [PHILOSOPHY.md](PHILOSOPHY.md).

## How to learn with this repository

1. Choose a lab. If you are not sure where to start, take [SE-001](labs/SE-001-invariants/README.md).
2. Read the problem and write down your own answers before you read anybody else's.
3. Look for a case that breaks your answer.
4. Write a hypothesis, then test it with an experiment.
5. Record what happened, including what surprised you.
6. Come back after a few days and explain it again without your notes.

[The learning method](docs/learning-method.md) describes the full process.

To run things locally you need Git, Make, Bash, and either PHP 8.3 or newer or Docker:

```bash
git clone https://github.com/iSPA-tech/engineering-lab.git
cd engineering-lab
make doctor            # check your tools
make lab LAB=SE-001    # show the lab's status and run its starter
make verify            # run the repository checks
```

This works on macOS and Linux. Without a suitable PHP on your machine, the commands use a pinned PHP 8.4 container.

## Curriculum

There are 36 topics in nine groups. Each group has a short overview; the lessons are written only when we get there.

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

The complete list is in [ROADMAP.md](ROADMAP.md).

## Experiment lifecycle

```text
question → hypothesis → experiment → raw evidence → interpretation → review → conclusion
               ↑                                                        │
               └──────────────── correction or new question ────────────┘
```

A conclusion states its evidence, its environment and its limits. It can be disproved or replaced later, and when that
happens the old version stays visible. See [the evidence policy](docs/evidence-policy.md) and
[the experiment standard](docs/experiment-standard.md).

## Current progress

| Lab | Status |
|---|---|
| [SE-001 Invariants](labs/SE-001-invariants/README.md) | The problem is ready. I have not answered it yet, so no solution is published. |
| SE-002 to SE-036 | Planned |

No experiment has been completed yet and there are no results to report.

## AI collaboration

I use AI in this project, and I want that to be visible:

- An AI instructor asks questions, challenges my reasoning and explains concepts.
- AI agents help with environments, automation, review and editing.
- The initial structure, documents, templates and scripts of this repository were prepared by an AI agent from my written
  brief.

What AI does not do is answer my exercises and let me call it learning. Every assessed piece of work records how much help
was involved. AI can also be wrong, so its explanations need evidence like everyone else's, and two models agreeing is not
evidence. Details are in [docs/ai-collaboration.md](docs/ai-collaboration.md) and [AGENTS.md](AGENTS.md).

## Contributing

Run an experiment, question a conclusion, or fix a mistake. [CONTRIBUTING.md](CONTRIBUTING.md) explains how. Please do not
post answers to labs that are still open.

## Corrections and reproducibility

If you find an error, or a result that you cannot reproduce, please
[open a correction](https://github.com/iSPA-tech/engineering-lab/issues/new?template=correction.yml). Meaningful corrections
are recorded, whether the mistake was mine or an AI's.

## License

- Original source code, including scripts, configuration and code samples: [MIT](LICENSE).
- Original documentation, including lessons, problems and templates: [CC BY 4.0](LICENSE-DOCS).
- Third-party libraries, quotations and referenced works stay under their owners' terms.

When you reuse the documentation, credit "Nguyễn Minh Vương, iSPA Engineering Lab" and link to this repository.

## Related projects

- [iSPA](https://ispa.tech)
- [iSPA CMS](https://github.com/iSPA-tech/ispa-cms)
- [iSPA Element](https://github.com/iSPA-tech/ispa-element)

This lab is independent. It does not depend on their code.
