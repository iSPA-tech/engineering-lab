# Benchmark: <short name>

- Topic: SE-NNN
- Date: <YYYY-MM-DD>
- Run by: <person or tool>

## Question

<What decision or explanation does this measurement support?>

## What is compared

| Variant | Description | Commit or version |
|---|---|---|
| Baseline | | |
| A | | |

## Workload

- Data: <size, distribution, and generator with its seed>
- Operations: <what runs, how often and with how much concurrency>
- Why this workload is relevant: <or say that it is artificial>

## Environment

| Item | Value |
|---|---|
| Machine and CPU | |
| Memory and storage | |
| Operating system | |
| Runtime and versions | |
| Settings that matter | |
| Other load on the machine | |

## Method

- Warm-up: <what is excluded, and why>
- Runs: <how many, and in which order>
- Timer: <which clock or tool>
- Correctness check: <how do you know that every variant did the same work?>

## Results

| Variant | Runs | Median | p95 | Min | Max |
|---|---|---|---|---|---|
| Baseline | | | | | |
| A | | | | | |

Raw output: <link to the file in `results/`>

Do not fill in this table by hand from memory. If the benchmark was not run, leave it empty and say so.

## Is the difference real?

<Compare the difference with the spread between runs of the same variant.>

## Limitations

<Which conclusions does this benchmark not support?>
