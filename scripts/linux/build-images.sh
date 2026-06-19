#!/usr/bin/env bash
# Author: HAMAILI Ahmed-IMAD
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
cd "$ROOT_DIR"

docker build -t allocation-php:local app/php
docker build -t allocation-nginx:local app/nginx
