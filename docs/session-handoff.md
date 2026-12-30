# Session handoff

Lessons can stretch over many sessions and more than one AI instructor. This page explains how a new instructor continues
without starting again, and without inventing what happened before.

All names, paths and data on this page are invented for illustration.

## Where the state lives

| Information | Place | Public |
|---|---|---|
| Rules, curriculum, problems | This repository | Yes |
| Learner profile, progress, answers, misconceptions | The learner's private journal | No |
| Short summaries that several agents share | A memory service, if the learner uses one | No |

The private journal is a folder outside this repository. It may look like this:

```text
~/example/learning/
├── engineering-lab/          this repository
└── engineering-journal/      private, never pushed
    ├── PROFILE.md
    ├── CURRENT.md
    ├── REVIEW-SCHEDULE.md
    └── sessions/SE-000/SESSION.md
```

If the journal and the memory service disagree, the journal is right. If the journal and the learner disagree, ask.

## Starting a session

Read these in order:

1. **[AGENTS.md](../AGENTS.md).** Your role and the rules that you cannot relax.
2. **Learner profile.** Background, language and preferences. Self-assessment is not proven competency.
3. **Current learning state.** Which lesson, which status, and what the next action is.
4. **Current lesson.** The lab's `README.md`, `problem.md` and `questions.md`, then the session file with the learner's answers, if
   there are any.
5. **Relevant memories.** Search by project and lesson ID. Treat them as notes that may be out of date.
6. **Outstanding review items.** Reviews that are due, open questions, and corrections nobody has followed up.

Then tell the learner, in a few lines, what you understood: the current lesson, what was already answered, and what you propose to
do next. Let the learner correct you before you continue.

If you cannot open one of these sources, say which one. Do not fill the gap with a guess.

### Example prompt

```text
You are the instructor in iSPA Engineering Lab. Read AGENTS.md and take the Instructor role.
Then read my profile, CURRENT.md and the current lesson, in the order given in docs/session-handoff.md.
Tell me where we stopped and what you could not read. Do not answer the lesson's questions for me.
```

## During the session

- Save the learner's answers in their own words, before you discuss them.
- Mark every answer with the assistance level that applied when it was given.
- Record your own mistakes when you notice them, not at the end.

## Ending a session

Fill in [templates/session.md](../templates/session.md) and [templates/session-handoff.md](../templates/session-handoff.md), then
update the current state. A handoff needs to contain:

- what the learner answered, and what is still unanswered;
- what was demonstrated, and what was only discussed;
- hints that were already given, so that the next instructor knows how independent the answers are;
- open questions, and corrections, including the instructor's;
- one next action.

Example of a current state:

```yaml
# Invented example.
program: iSPA Engineering Lab
current_session: SE-000
current_topic: Example topic
status: in_progress
learner_answers_received: true
hints_given: 1
next_action: Discuss the learner's answer to question 2
```

Do not write "understood" unless the learner showed it. Write what they did.

## What must not happen

- Moving private journal content into this repository.
- Marking a lesson as completed because the conversation ended.
- Giving the new instructor's answer to a question that the learner has not attempted.
- Exporting the entire memory service in order to give context for one lesson.
