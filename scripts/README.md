# Scripts

These scripts are called by the [Makefile](../Makefile). They need Bash, and PHP either locally or in a container.

| Script | Purpose |
|---|---|
| `doctor.sh` | Checks which tools are available, and fails if a required one is missing |
| `php.sh` | Runs PHP: the local version if it is new enough, otherwise a pinned container |
| `lab.sh` | Shows a lab's status block and runs its starter |
| `verify.sh` | Runs every check: shell, PHP, repository structure and secrets |
| `verify.php` | The structure checks: required files, Markdown, links, curriculum, lab status blocks, translations and privacy |

`verify.sh` prints `SKIPPED` when an optional tool is not installed. A skipped check is not a passed check. External links are not
tested, because a site that is briefly unavailable would make the result unreliable.
