# Contributing

Thank you for your interest in contributing. Corrections are the most useful contribution to this repository.

## Ways to help

- **Report a mistake.** A wrong explanation, a missing condition, a result you cannot reproduce. Use the
  [correction form](https://github.com/iSPA-tech/engineering-lab/issues/new?template=correction.yml).
- **Run an experiment and report what you saw,** even when your result matches. Your environment is new information.
- **Propose an experiment** with a question and a hypothesis that could turn out to be wrong.
- **Ask a question.** If a page confused you, the page may be the problem.

Anyone can correct something here, whatever their level of experience. What matters is the evidence.

## Open labs: please do not post answers

A lab with `solution_available: false` in its status block is one the author is still working through. Please do not open a
pull request with a solution, and do not write the answer in an issue title.

If you want to discuss your own answer, open an issue and hide the answer inside a collapsed block:

```markdown
<details>
<summary>Spoiler: my answer to SE-001</summary>

Your answer here.

</details>
```

## Making a change

1. Fork the repository and create a branch.
2. Make one change per pull request.
3. If the page has a Vietnamese version (`.vi.md`), update both. If you do not write Vietnamese, say so in the pull
   request and the maintainer will do that part. The [writing style](docs/writing-style.md) covers the tone and the
   terminology of both languages.
4. Run the checks:

   ```bash
   make doctor
   make verify
   ```

5. Open the pull request and fill in the template.

## What a claim needs

Follow [docs/evidence-policy.md](docs/evidence-policy.md). In short: say what you claim, how you checked it, in which
environment, and what you are still unsure about. "I think" is fine as long as it is labeled as a hypothesis.

## Using AI

AI assistance is allowed and must be disclosed. Say which parts were produced with AI, and which parts you checked yourself
and how. Do not submit output that nobody has checked. Agents must follow [AGENTS.md](AGENTS.md).

## Licensing of contributions

By contributing you agree that your code is released under the [MIT License](LICENSE) and your documentation under
[CC BY 4.0](LICENSE-DOCS). Only submit work that you have the right to license this way. Do not paste code or text from
projects with incompatible licenses.

## Conduct

Be direct about ideas and kind to people. The [code of conduct](CODE_OF_CONDUCT.md) applies everywhere in the project.
