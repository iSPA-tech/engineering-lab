# AI collaboration

AI takes part in this project as an instructor, an engineer, a reviewer and an editor. This page explains where the
limits are and how AI involvement is disclosed. The binding rules for agents are in [AGENTS.md](../AGENTS.md).

## Who does what

| Work | Learner | AI |
|---|---|---|
| Answering a lesson's questions | Does it | Asks, challenges, gives hints on request |
| Core implementation in a Learning Lab | Does it | Explains, and reviews on request |
| Implementation in a Verification Lab | Reviews and decides | May do it, with disclosure |
| Environment, automation, repository checks | Reviews | May do it |
| Interpreting results | Writes the first interpretation | Looks for other explanations |
| Assessing knowledge | May disagree and ask for a second opinion | Proposes a level, with its evidence |
| Deciding what is published | Decides | Prepares and checks |

## Disclosure

State AI involvement where the reader needs it:

- **Assessed work** records an assistance level from A0 to A4 ([assessment](assessment.md#ai-assistance-levels)).
- **Experiments** say which parts an AI wrote, and who ran them.
- **Pull requests** have a section for it.
- **Corrections** say whether the mistake came from a person or an AI.

The initial structure, documents, templates and scripts of this repository were prepared by an AI agent from a brief
that the author provided. AI agents also edited the documents later, at the author's request.

## Working with an AI instructor

For the learner:

- Answer before you ask for the explanation. After you have read it, you cannot find out what you would have said.
- Ask for the smallest hint that lets you continue.
- Ask "how do you know?" and expect a source, a derivation or an experiment.
- When an answer sounds convincing, look for the case in which it fails.
- Say when you are guessing. A correct guess can hide a gap.

For the instructor: see [the role description](../AGENTS.md#role-instructor).

## When people and AI disagree

Neither side wins by default.

1. Write both positions as claims that could be wrong.
2. Find an observation that would be different depending on which one is right.
3. Make that observation, with a source or an experiment.
4. Record the result, and correct whoever was wrong.

If no such observation is possible at the moment, both positions stay `UNVERIFIED`.

Asking another AI may produce a new argument or a counterexample. It does not settle the question, for the reasons given in
[the evidence policy](evidence-policy.md#ai-and-independence).

## Known risks

| Risk | What we do about it |
|---|---|
| Fluent explanations that are wrong | Require a source or an experiment for important claims |
| The learner recognizes an explanation and believes that they understand it | Ask for an explanation from memory, later, without notes |
| AI finishes the exercise | Learning Labs protect the core implementation, and open labs have no published solution |
| AI agrees too easily | The reviewer is asked to look for counterexamples |
| AI reports work that it did not do | Reports separate what was read, run and inferred, and commands can be run again |
| Private information leaks through context | Private records stay outside the repository, and every publication is checked |

## Tools

The process does not depend on a specific vendor or model. When the behavior of a model matters to a result, record its
name, version and date, because the same name may behave differently later.
