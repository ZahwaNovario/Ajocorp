#!/usr/bin/env sh
# Copies the host vendor/ directory into the ajocorp_vendor Docker volume.
# The volume exists because reading 17k autoload files straight off a Windows
# bind mount costs 4-11s per request. Re-run after `composer update`.
set -eu

ROOT="$(cd "$(dirname "$0")/.." && pwd)"

docker volume create ajocorp_vendor >/dev/null

docker run --rm \
    -v "$ROOT/vendor:/src:ro" \
    -v ajocorp_vendor:/dst \
    alpine sh -c "rm -rf /dst/* && cp -a /src/. /dst/ && echo 'vendor volume synced'"
