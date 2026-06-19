#!/usr/bin/env bash
# Author: HAMAILI Ahmed-IMAD
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
cd "$ROOT_DIR"

# Build images inside Minikube's Docker daemon so Kubernetes can use local tags.
eval "$(minikube docker-env)"
./scripts/linux/build-images.sh
kubectl apply -k k8s/base
kubectl -n allocation-app rollout status deployment/allocation-web
kubectl -n allocation-app get pods,svc
