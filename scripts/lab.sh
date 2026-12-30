#!/usr/bin/env bash
# Show a lab's status block and run its starter.
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
id="${1:-}"

if [[ ! "$id" =~ ^SE-[0-9]{3}$ ]]; then
  echo "Usage: make lab LAB=SE-001" >&2
  exit 2
fi

shopt -s nullglob
matches=("$ROOT/labs/$id-"*/)
if [[ ${#matches[@]} -ne 1 ]]; then
  echo "There is no lab for $id yet. See ROADMAP.md for the planned topics." >&2
  exit 1
fi

dir="${matches[0]%/}"
name="labs/${dir##*/}"

echo "$name"
echo
awk '/^---$/ { fence++; next } fence == 1 { print "  " $0 } fence == 2 { exit }' "$dir/README.md"
echo
echo "Read: $name/README.md"

if [[ ! -f "$dir/starter/main.php" ]]; then
  echo
  echo "This lab has no starter to run." >&2
  exit 1
fi

echo
echo "Running $name/starter/main.php with $("$ROOT/scripts/php.sh" --which)"
echo
"$ROOT/scripts/php.sh" "$name/starter/main.php"
