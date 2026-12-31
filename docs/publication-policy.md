# Publication policy

Publishing cannot be undone. Once something is pushed, assume that it has been copied, even if it is deleted a minute later.

## Never published

- Credentials, tokens, keys, or files that contain them, including expired ones.
- Data about customers, employers, colleagues or users, including anonymized data that could be traced back.
- Internal host names, addresses, architecture or security details of real systems.
- Source code from other projects, unless its license was checked and permits it.
- The learner's private journal, assessment records, personal finances or AI budget.
- Raw exports or quotations from a memory service.
- An answer to a lab whose status says `solution_available: false`.

## Published only with the learner's agreement

- Their answers, wrong or right.
- Their knowledge or assistance levels.
- Quotations from a teaching session.

An agreement covers the specific text that was shown, not everything that is similar.

## Turning experience into a public case

Real problems make the best lessons, and they often belong to somebody else.

1. Write the problem again from memory of the *mechanism*, not by editing the original.
2. Change the domain, the names, the numbers and the sequence of events, wherever they are not essential.
3. Ask whether a person who was there could identify the organization. If so, change more or do not publish.
4. State that the case is reconstructed. Do not present invented numbers as measurements.

Use [templates/case-study.md](../templates/case-study.md).

## Before every publication

- [ ] I read every changed file, not only the summary of the change.
- [ ] `make verify` passes. It looks for home directory paths and unexpected email addresses, and scans for secrets when
  Gitleaks is installed.
- [ ] The Git author email is one that I am willing to make public.
- [ ] Commit messages contain nothing from the lists above.
- [ ] Every claim has a status and evidence, as described in [the evidence policy](evidence-policy.md).
- [ ] AI involvement is disclosed, as described in [AI collaboration](ai-collaboration.md).
- [ ] Third-party material is credited, and its license allows this use.
- [ ] No text describes the author as more qualified than the evidence shows.

Automated checks find patterns. They do not understand context, so they do not replace reading.

## Two languages

English is the primary language. The project's main pages and the lab exercises also have a Vietnamese version, stored
next to the original with the extension `.vi.md`.

- Both versions must say the same thing, and they change in the same commit.
- Vietnamese is written for Vietnamese readers. It is not a word-by-word translation. The [writing
  style](writing-style.md) covers the tone and the terminology of both languages.
- IDs, status values, file names and commands are not translated.
- If a translation is behind, say so at the top of the page.

## Corrections

Do not hide a correction. Follow [the evidence policy](evidence-policy.md#changing-a-conclusion): mark the old
conclusion, link the correction and keep the history.

The exception is private information. Remove it immediately, treat any exposed credential as compromised and replace it, and
describe the event without repeating the content.

## Licenses

Original code is MIT and original documentation is CC BY 4.0. Third-party material keeps its own license, and is marked
where it appears.
