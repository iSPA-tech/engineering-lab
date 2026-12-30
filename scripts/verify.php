<?php

declare(strict_types=1);

/**
 * Structure checks for this repository. Needs nothing but PHP with mbstring.
 *
 * Every check adds messages to $errors. The script exits with 1 if there is at least one.
 */

const TOPIC_COUNT = 36;

const REQUIRED_FILES = [
    '.editorconfig', '.gitignore', '.github/workflows/verify.yml', '.github/pull_request_template.md',
    '.github/ISSUE_TEMPLATE/correction.yml', '.github/ISSUE_TEMPLATE/experiment.yml', '.github/ISSUE_TEMPLATE/question.yml',
    'README.md', 'README.vi.md', 'PHILOSOPHY.md', 'PHILOSOPHY.vi.md', 'ROADMAP.md', 'ROADMAP.vi.md',
    'AGENTS.md', 'CLAUDE.md', 'CONTRIBUTING.md', 'SECURITY.md', 'CODE_OF_CONDUCT.md', 'LICENSE', 'LICENSE-DOCS', 'Makefile',
    'docs/learning-method.md', 'docs/assessment.md', 'docs/evidence-policy.md', 'docs/experiment-standard.md',
    'docs/publication-policy.md', 'docs/ai-collaboration.md', 'docs/session-handoff.md',
    'templates/lesson.md', 'templates/problem.md', 'templates/experiment.md', 'templates/hypothesis.md',
    'templates/benchmark.md', 'templates/result.md', 'templates/case-study.md', 'templates/correction.md',
    'templates/misconception.md', 'templates/assessment.md', 'templates/session.md', 'templates/session-handoff.md',
    'templates/architecture-decision.md', 'templates/postmortem.md',
];

const LAB_FILES = ['README.md', 'README.vi.md', 'problem.md', 'problem.vi.md', 'questions.md', 'questions.vi.md'];
const LAB_STATUSES = ['awaiting_learner_attempt', 'in_progress', 'awaiting_review', 'completed'];
const LAB_FLAGS = ['solution_available', 'experiment_completed', 'results_verified'];

/** Addresses that may appear in public files. Add one only if it is meant to be public. */
const PUBLIC_EMAILS = ['hello@ispa.tech', 'git@github.com'];

$root = dirname(__DIR__);
$errors = [];

/** @return list<string> paths relative to the root, without Git data and dependencies */
function repositoryFiles(string $root): array
{
    $filter = new RecursiveCallbackFilterIterator(
        new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS),
        static fn (SplFileInfo $file): bool => !in_array($file->getFilename(), ['.git', 'vendor', 'node_modules'], true),
    );
    $files = [];
    foreach (new RecursiveIteratorIterator($filter) as $file) {
        $files[] = substr($file->getPathname(), strlen($root) + 1);
    }
    sort($files);

    return $files;
}

/** Blank out fenced code and the front matter, keeping line numbers. */
function proseLines(string $markdown, string $path, array &$errors): array
{
    $lines = explode("\n", $markdown);
    $fence = null;
    $frontMatter = $lines[0] === '---';
    foreach ($lines as $i => $line) {
        if ($frontMatter) {
            $lines[$i] = '';
            $frontMatter = $i === 0 || $line !== '---';
            continue;
        }
        if ($fence === null && preg_match('/^\s*(`{3,}|~{3,})/', $line, $match)) {
            $fence = $match[1];
            $lines[$i] = '';
        } elseif ($fence !== null) {
            if (preg_match('/^\s*' . $fence[0] . '{' . strlen($fence) . ',}\s*$/', $line)) {
                $fence = null;
            }
            $lines[$i] = '';
        }
    }
    if ($fence !== null) {
        $errors[] = "$path: a code block is never closed";
    }
    if ($frontMatter) {
        $errors[] = "$path: the front matter is never closed";
    }

    return $lines;
}

/** @return list<array{level: int, text: string, line: int}> */
function headings(array $lines): array
{
    $headings = [];
    foreach ($lines as $i => $line) {
        if (preg_match('/^(#{1,6})\s+(.+?)\s*#*$/', $line, $match)) {
            $headings[] = ['level' => strlen($match[1]), 'text' => $match[2], 'line' => $i + 1];
        }
    }

    return $headings;
}

/** The anchors GitHub creates for the headings of a page. */
function anchors(array $headings): array
{
    $anchors = [];
    $seen = [];
    foreach ($headings as $heading) {
        $text = preg_replace('/!?\[([^\]]*)\]\([^)]*\)/', '$1', $heading['text']);
        $slug = str_replace(' ', '-', preg_replace('/[^\p{L}\p{M}\p{N}\p{Pc}\- ]/u', '', mb_strtolower($text)));
        $count = $seen[$slug] ?? 0;
        $seen[$slug] = $count + 1;
        $anchors[] = $count === 0 ? $slug : "$slug-$count";
    }

    return $anchors;
}

/** Cells of the table rows whose first cell is a curriculum ID: [ID => [topic, last cell]]. */
function curriculumRows(array $lines, string $path, array &$errors): array
{
    $rows = [];
    foreach ($lines as $line) {
        if (!preg_match('/^\|\s*(SE-\d{3})\s*\|(.+)\|\s*$/', $line, $match)) {
            continue;
        }
        $cells = array_map(trim(...), explode('|', $match[2]));
        $topic = preg_replace('/^\[([^\]]+)\]\([^)]*\)$/', '$1', $cells[0]);
        if (isset($rows[$match[1]])) {
            $errors[] = "$path: {$match[1]} is listed twice";
        }
        $rows[$match[1]] = [$topic, trim(end($cells), '`')];
    }

    return $rows;
}

/** @return array<string, string> the simple "key: value" pairs at the top of a page */
function frontMatter(string $markdown): array
{
    if (!preg_match('/\A---\n(.*?)\n---\n/s', $markdown, $match)) {
        return [];
    }
    preg_match_all('/^([a-z_]+):\s*(.+?)\s*$/m', $match[1], $pairs);

    return array_combine($pairs[1], $pairs[2]);
}

$files = repositoryFiles($root);

// Required files
foreach (REQUIRED_FILES as $path) {
    if (!is_file("$root/$path") || trim((string) file_get_contents("$root/$path")) === '') {
        $errors[] = "$path: required, but missing or empty";
    }
}

// Markdown structure
$prose = [];
$pages = [];
foreach ($files as $path) {
    if (!str_ends_with($path, '.md')) {
        continue;
    }
    $prose[$path] = proseLines((string) file_get_contents("$root/$path"), $path, $errors);
    $pages[$path] = headings($prose[$path]);
    if ($path === '.github/pull_request_template.md') {
        continue; // GitHub adds the title, so this page starts at level 2.
    }
    $titles = array_filter($pages[$path], static fn (array $heading): bool => $heading['level'] === 1);
    if (count($titles) !== 1 || $pages[$path][0]['level'] !== 1) {
        $errors[] = "$path: must have exactly one level 1 heading, and it must come first";
    }
    $previous = 1;
    foreach ($pages[$path] as $heading) {
        if ($heading['level'] > $previous + 1) {
            $errors[] = "$path:{$heading['line']}: heading level jumps from $previous to {$heading['level']}";
        }
        $previous = $heading['level'];
    }
}

// Internal links and anchors
$linkCount = 0;
foreach ($prose as $path => $lines) {
    foreach ($lines as $i => $line) {
        $line = preg_replace('/`[^`]*`/', '', $line);
        preg_match_all('/\]\(\s*<?([^)\s>]+)>?(?:\s+"[^"]*")?\s*\)/', $line, $matches);
        foreach ($matches[1] as $target) {
            if (preg_match('/^[a-z][a-z0-9+.\-]*:/i', $target)) {
                continue; // External links are not tested here.
            }
            $linkCount++;
            $where = "$path:" . ($i + 1);
            [$file, $anchor] = array_pad(explode('#', rawurldecode($target), 2), 2, null);
            $resolved = realpath($file === '' ? "$root/$path" : dirname("$root/$path") . "/$file");
            if ($resolved === false || !str_starts_with("$resolved/", "$root/")) {
                $errors[] = "$where: broken link to $target";
                continue;
            }
            if ($anchor !== null && !in_array($anchor, anchors($pages[substr($resolved, strlen($root) + 1)] ?? []), true)) {
                $errors[] = "$where: no heading for the anchor in $target";
            }
        }
    }
}

// Curriculum: the same 36 topics in both roadmaps and in the group overviews
$roadmap = curriculumRows($prose['ROADMAP.md'] ?? [], 'ROADMAP.md', $errors);
$expected = array_map(static fn (int $n): string => sprintf('SE-%03d', $n), range(1, TOPIC_COUNT));
if (array_keys($roadmap) !== $expected) {
    $errors[] = 'ROADMAP.md: must list SE-001 to SE-' . sprintf('%03d', TOPIC_COUNT) . ' once each, in order';
}
$translated = curriculumRows($prose['ROADMAP.vi.md'] ?? [], 'ROADMAP.vi.md', $errors);
if ($translated !== $roadmap) {
    $errors[] = 'ROADMAP.vi.md: IDs, topics or statuses differ from ROADMAP.md';
}
$overview = [];
foreach (array_keys($prose) as $path) {
    if (!str_starts_with($path, 'curriculum/')) {
        continue;
    }
    foreach (curriculumRows($prose[$path], $path, $errors) as $id => [$topic]) {
        if (isset($overview[$id])) {
            $errors[] = "$path: $id already belongs to another group";
        }
        $overview[$id] = $topic;
        if (($roadmap[$id][0] ?? null) !== $topic) {
            $errors[] = "$path: the topic of $id differs from ROADMAP.md";
        }
    }
}
foreach (array_diff(array_keys($roadmap), array_keys($overview)) as $id) {
    $errors[] = "curriculum: $id is missing from the group overviews";
}

// Labs: folder, status block and roadmap must agree
$labs = glob("$root/labs/SE-*", GLOB_ONLYDIR) ?: [];
$labIds = [];
foreach ($labs as $directory) {
    $lab = 'labs/' . basename($directory);
    if (!preg_match('/^(SE-\d{3})-[a-z0-9-]+$/', basename($directory), $match)) {
        $errors[] = "$lab: the folder name must look like SE-001-short-name";
        continue;
    }
    $id = $match[1];
    if (in_array($id, $labIds, true)) {
        $errors[] = "$lab: $id already has a lab";
    }
    $labIds[] = $id;
    foreach (LAB_FILES as $file) {
        if (!is_file("$directory/$file")) {
            $errors[] = "$lab/$file: missing";
        }
    }
    $meta = frontMatter((string) @file_get_contents("$directory/README.md"));
    $keys = ['id', 'topic', 'status', ...LAB_FLAGS];
    if (array_diff($keys, array_keys($meta)) !== []) {
        $errors[] = "$lab/README.md: the status block must contain " . implode(', ', $keys);
        continue;
    }
    if (frontMatter((string) @file_get_contents("$directory/README.vi.md")) !== $meta) {
        $errors[] = "$lab/README.vi.md: the status block differs from README.md";
    }
    if ($meta['id'] !== $id) {
        $errors[] = "$lab/README.md: id is {$meta['id']}, but the folder says $id";
    }
    if (!in_array($meta['status'], LAB_STATUSES, true)) {
        $errors[] = "$lab/README.md: unknown status {$meta['status']}";
    }
    if ([$meta['topic'], $meta['status']] !== ($roadmap[$id] ?? null)) {
        $errors[] = "$lab/README.md: topic or status differs from ROADMAP.md";
    }
    foreach (LAB_FLAGS as $flag) {
        if (!in_array($meta[$flag], ['true', 'false'], true)) {
            $errors[] = "$lab/README.md: $flag must be true or false";
        }
    }
    if ($meta['results_verified'] === 'true' && $meta['experiment_completed'] !== 'true') {
        $errors[] = "$lab/README.md: results cannot be verified before the experiment is completed";
    }
    if ($meta['status'] === 'awaiting_learner_attempt' && in_array('true', array_intersect_key($meta, array_flip(LAB_FLAGS)), true)) {
        $errors[] = "$lab/README.md: nothing can be available or completed before the learner's attempt";
    }
    if ($meta['solution_available'] === 'false') {
        foreach (preg_grep('#^' . preg_quote($lab, '#') . '/.*(solution|answer|loi-giai|dap-an)#i', $files) as $file) {
            $errors[] = "$file: looks like a solution, but solution_available is false";
        }
    }
}
foreach ($roadmap as $id => [, $status]) {
    if ($status !== 'planned' && !in_array($id, $labIds, true)) {
        $errors[] = "ROADMAP.md: $id is $status, but it has no lab";
    }
}

// Translations: both versions of a page have the same outline
$pairs = 0;
foreach (array_keys($pages) as $path) {
    if (!str_ends_with($path, '.vi.md')) {
        continue;
    }
    $pairs++;
    $original = substr($path, 0, -strlen('.vi.md')) . '.md';
    if (!isset($pages[$original])) {
        $errors[] = "$path: there is no English original";
    } elseif (array_column($pages[$path], 'level') !== array_column($pages[$original], 'level')) {
        $errors[] = "$path: the headings do not follow the same outline as $original";
    }
}

// Privacy: patterns only, reading the change is still necessary
foreach ($files as $path) {
    if (is_link("$root/$path")) {
        $errors[] = "$path: symbolic links are not allowed, because they can point outside the repository";
        continue;
    }
    $text = (string) file_get_contents("$root/$path");
    if (preg_match('#(?:/Users|/home)/(?!runner\b)[A-Za-z][\w.-]*#', $text)) {
        $errors[] = "$path: contains the path of a home directory";
    }
    preg_match_all('/[\w.+-]+@[\w-]+(?:\.[\w-]+)*\.[a-z]{2,}/i', $text, $emails);
    foreach (array_diff(array_unique($emails[0]), PUBLIC_EMAILS) as $email) {
        if (!str_ends_with($email, '@example.com')) {
            $errors[] = "$path: contains an email address that is not on the public list";
        }
    }
}

foreach ($errors as $error) {
    fwrite(STDERR, "   $error\n");
}
printf(
    "   %d files, %d Markdown pages, %d internal links, %d topics, %d lab(s), %d translated pages: %d problem(s)\n",
    count($files), count($pages), $linkCount, count($roadmap), count($labs), $pairs, count($errors),
);
exit($errors === [] ? 0 : 1);
