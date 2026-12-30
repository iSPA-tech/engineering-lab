# Experiment standard

An experiment is useful when somebody else can run it, and when its result could have been different.

## Before running

Write these down first, using [templates/experiment.md](../templates/experiment.md):

- the research question;
- the hypothesis, and the result that would contradict it;
- what you change, what you measure and what you keep fixed;
- when you will stop.

A hypothesis written after the run is an explanation. Label it as one.

## Lab layout

```text
labs/SE-NNN-short-name/
├── README.md, README.vi.md        what the lab is, how to run it, status block
├── problem.md, problem.vi.md      the situation
├── questions.md, questions.vi.md  what the learner has to answer
├── starter/                       a neutral starting point
│   └── main.php                   what `make lab` runs
└── results/                       raw output, created by the first real run
```

A lab may leave out what it does not need. Do not create empty folders to match this picture.

### Status block

The `README.md` of every lab begins with this block, and `README.vi.md` repeats it with the same values:

```yaml
id: SE-NNN
topic: Topic name as written in ROADMAP.md
status: awaiting_learner_attempt
solution_available: false
experiment_completed: false
results_verified: false
```

`status` uses the values defined in [ROADMAP.md](../ROADMAP.md#how-to-read-it), and must match the roadmap. `make verify` checks
this.

### Starter files

A starter saves typing. It must not contain the answer or hint at it. Check the file names, function names, comments, test titles
and error messages: each of them can reveal the design.

## Environment

- **Reference version:** PHP 8.4. Plain PHP is preferred. Use a framework only when the framework is the subject.
- `scripts/php.sh` uses the local PHP when it is 8.3 or newer, and a pinned PHP 8.4 container otherwise. To force one of them, set
  `LAB_PHP=local` or `LAB_PHP=docker`.
- A result that depends on the PHP version must be produced with `LAB_PHP=docker`, so that the version is pinned.
- Labs must run on macOS and Linux, on both x86-64 and ARM (including Apple Silicon) when their dependencies allow it. State
  the exception if they do not.
- Record the environment together with the result: operating system, architecture, versions, and settings that matter.

### Services

Most labs need no service. A lab that needs one brings its own `compose.yaml` inside its folder:

- MySQL 8.4 for labs about databases, Redis for labs about queues or coordination;
- images pinned to an exact version;
- data in disposable volumes, with a documented command that removes everything;
- no published ports unless something outside the containers must connect. In that case bind to `127.0.0.1` and let the user
  change the port.

There is no shared `compose.yaml` at the moment, because no lab needs a service yet.

## Isolation

An experiment never:

- connects to a production system or to a service that belongs to somebody else;
- uses customer data, real credentials or personal information;
- runs a container in privileged mode or mounts the Docker socket;
- leaves a process, container or volume behind without telling the user how to remove it;
- depends on iSPA CMS or any other private or unrelated codebase.

Use generated data, and commit the generator together with its seed.

## Measuring

- Run more than once, and report the spread, not only the average.
- Say what was warmed up, cached or excluded.
- Compare against a baseline measured in the same session.
- Save the raw output in `results/` before you summarize it, and never edit it by hand.
- If the measurement surprises you, check the measurement first.

[templates/benchmark.md](../templates/benchmark.md) covers this in more detail.

## Commands

| Command | What it does |
|---|---|
| `make help` | Lists the commands |
| `make doctor` | Checks the tools on this machine |
| `make verify` | Runs the repository checks |
| `make lab LAB=SE-001` | Shows a lab's status block and runs its starter |

There is no `make test` yet, because no lab has tests. It will be added with the first lab that needs it. A command that cannot
do its job must fail with an explanation. It must never report success.

## Finished

An experiment is finished when the raw evidence is stored, the interpretation is written separately, alternative explanations were
considered, the limits are stated, and the steps were followed once from a clean checkout. A disproved hypothesis is a normal way
to finish.
