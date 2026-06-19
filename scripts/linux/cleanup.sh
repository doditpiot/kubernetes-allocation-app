#!/usr/bin/env bash
# Author: HAMAILI Ahmed-IMAD
set -euo pipefail
kubectl delete -k k8s/base --ignore-not-found=true
