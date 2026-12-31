# 06 Computer Science Foundations

This group covers what happens below the framework, the language runtime and the container.

[Back to the roadmap](../../ROADMAP.md)

## Topics

| ID | Topic | Guiding question |
|---|---|---|
| SE-021 | Operating Systems | How do many programs share one machine? |
| SE-022 | Memory Management | Where does a value live, and when is it released? |
| SE-023 | Networking | What happens between sending bytes and receiving them? |
| SE-024 | Performance and Complexity | Why is it slow, and how does that change as the input grows? |

## Learning objectives

- Explain processes, threads, scheduling and system calls using a running program as the example.
- Describe the stack, the heap, virtual memory and garbage collection.
- Follow an HTTP request through DNS, TCP and TLS, and find where the time goes.
- Use complexity analysis and measurement together, and explain cases in which they seem to disagree.

## Prerequisites

- Comfort with the command line.
- School-level algebra, including logarithms.

These topics support every other group and can be studied alongside them.

## Related concepts

File descriptors, page cache, copy-on-write, congestion control, cache locality, amortized cost.

## Proposed experiments

These are early ideas. Each one still needs a proper design.

- SE-021: compare many processes with many threads on the same workload and observe context switches.
- SE-022: follow a PHP script's memory use while it reads a large file in different ways.
- SE-023: measure one request over a new connection and over a reused connection, and explain the difference.
- SE-024: find the input size at which an algorithm with better complexity actually becomes faster.

## Expected competencies

After this group, a learner should be able to form an explanation for a performance or resource problem at the right
layer, and choose a measurement that can prove that explanation wrong.
