#!/usr/bin/env bash
# Check which tools are available. Fails only when a required one is missing.
set -uo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
missing=0

row() { printf '  %-9s %-11s %s\n' "$1" "$2" "$3"; }

required() {
  if command -v "$1" >/dev/null 2>&1; then
    row "ok" "$1" "$2"
  else
    row "MISSING" "$1" "required: $2"
    missing=1
  fi
}

optional() {
  if command -v "$1" >/dev/null 2>&1; then
    row "ok" "$1" "$2"
  else
    row "optional" "$1" "not installed: $2"
  fi
}

echo "System: $(uname -s) $(uname -m)"
echo
required git "version control"
required make "runs the commands"

if runtime="$("$ROOT/scripts/php.sh" --which 2>&1)"; then
  row "ok" "PHP" "$runtime"
  case "$runtime" in
    "local PHP 8.4."*|container*) ;;
    *) row "note" "PHP" "the reference version is 8.4; use LAB_PHP=docker for results that depend on the version" ;;
  esac
else
  row "MISSING" "PHP" "$runtime"
  missing=1
fi

if command -v docker >/dev/null 2>&1; then
  if docker info >/dev/null 2>&1; then
    row "ok" "docker" "running"
  else
    row "optional" "docker" "installed but not running"
  fi
else
  row "optional" "docker" "not installed: only needed for containers"
fi

optional shellcheck "lints the shell scripts in make verify"
optional gitleaks "scans for secrets in make verify"

echo
if [[ "$missing" -ne 0 ]]; then
  echo "Something required is missing."
  exit 1
fi
echo "Ready."
