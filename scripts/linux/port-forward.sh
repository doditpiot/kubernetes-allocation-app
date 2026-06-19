#!/usr/bin/env bash
# Author: HAMAILI Ahmed-IMAD
set -euo pipefail
kubectl -n allocation-app port-forward svc/allocation-web 8080:80
