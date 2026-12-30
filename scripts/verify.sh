#!/usr/bin/env bash
# Run every repository check. A missing optional tool is reported as SKIPPED, never as passed.
set -uo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT" || exit 1

failed=0
skipped=0

run() {
  local name="$1"
  shift
  echo "== $name"
  if "$@"; then
    echo "   passed"
  else
    echo "   FAILED"
    failed=$((failed + 1))
  fi
}

skip() {
  echo "== $1"
  echo "   SKIPPED: $2"
  skipped=$((skipped + 1))
}

files() { find . \( -name .git -o -name vendor -o -name node_modules \) -prune -o -type f -name "$1" -print0; }

shell_files=()
while IFS= read -r -d '' file; do shell_files+=("$file"); done < <(files '*.sh')
php_files=()
while IFS= read -r -d '' file; do php_files+=("$file"); done < <(files '*.php')

check_shell_syntax() {
  local file status=0
  for file in "${shell_files[@]}"; do bash -n "$file" || status=1; done
  return "$status"
}

check_php_syntax() {
  local file output status=0
  for file in "${php_files[@]}"; do
    if ! output="$(scripts/php.sh -l "$file" 2>&1)"; then
      echo "$output"
      status=1
    fi
  done
  return "$status"
}

scan_secrets() {
  gitleaks dir --no-banner --redact --log-level warn . || return 1
  if git rev-parse --verify --quiet HEAD >/dev/null 2>&1; then
    gitleaks git --no-banner --redact --log-level warn . || return 1
  fi
}

run "Shell syntax (${#shell_files[@]} files)" check_shell_syntax

if command -v shellcheck >/dev/null 2>&1; then
  run "ShellCheck" shellcheck "${shell_files[@]}"
else
  skip "ShellCheck" "shellcheck is not installed"
fi

run "PHP syntax (${#php_files[@]} files)" check_php_syntax
run "Repository structure" scripts/php.sh scripts/verify.php

if command -v gitleaks >/dev/null 2>&1; then
  run "Secret scan" scan_secrets
else
  skip "Secret scan" "gitleaks is not installed"
fi

echo
if [[ "$failed" -ne 0 ]]; then
  echo "$failed check(s) failed, $skipped skipped."
  exit 1
fi
echo "All checks that ran have passed, $skipped skipped."
