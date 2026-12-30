#!/usr/bin/env bash
# Run PHP for this repository.
#
#   scripts/php.sh FILE [ARGS...]   run PHP with the given arguments
#   scripts/php.sh --which          print the runtime that would be used
#
# LAB_PHP=auto    local PHP if it is new enough, otherwise Docker (default)
# LAB_PHP=local   local PHP only
# LAB_PHP=docker  pinned container only
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
IMAGE="php:8.4.29-cli-alpine3.25@sha256:c9d55046ede7de592a7af08e95bad3d634c9872042ecc4dfc6c86309dc7a3f0e"
MODE="${LAB_PHP:-auto}"

local_php_ok() {
  command -v php >/dev/null 2>&1 &&
    php -r 'exit(PHP_VERSION_ID >= 80300 && extension_loaded("mbstring") ? 0 : 1);' >/dev/null 2>&1
}

docker_ok() {
  command -v docker >/dev/null 2>&1 && docker info >/dev/null 2>&1
}

case "$MODE" in
  auto)
    if local_php_ok; then
      runtime=local
    elif docker_ok; then
      runtime=docker
    else
      echo "No PHP runtime: install PHP 8.3 or newer with mbstring, or start Docker." >&2
      exit 1
    fi
    ;;
  local)
    if ! local_php_ok; then
      echo "LAB_PHP=local, but there is no local PHP 8.3 or newer with mbstring." >&2
      exit 1
    fi
    runtime=local
    ;;
  docker)
    if ! docker_ok; then
      echo "LAB_PHP=docker, but Docker is not installed or not running." >&2
      exit 1
    fi
    runtime=docker
    ;;
  *)
    echo "LAB_PHP must be auto, local or docker, not '$MODE'." >&2
    exit 2
    ;;
esac

if [[ "${1:-}" == "--which" ]]; then
  if [[ "$runtime" == local ]]; then
    echo "local PHP $(php -r 'echo PHP_VERSION;')"
  else
    echo "container ${IMAGE%%@*}"
  fi
  exit 0
fi

cd "$ROOT"

if [[ "$runtime" == local ]]; then
  exec php "$@"
fi

# No network, no ports, no extra privileges, and the container is removed when it exits.
exec docker run --rm --init --network none \
  --user "$(id -u):$(id -g)" \
  --volume "$ROOT:/lab" --workdir /lab \
  "$IMAGE" php "$@"
