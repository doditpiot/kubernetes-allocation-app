# Kubernetes Allocation App

**Author:** HAMAILI Ahmed-IMAD

A small PHP/PostgreSQL allocation web application deployed on Kubernetes with Nginx, PHP-FPM, PostgreSQL, service exposure, replicas and persistence experiments.

The project was built as a virtualization and infrastructure lab. The goal was not only to run a web page in Kubernetes, but to understand what happens when the application is split into containers, exposed through Services, replicated, and then connected to persistent storage.

![Kubernetes allocation architecture](docs/figures/kubernetes-allocation-architecture.png)

## What the application does

The web application keeps three simple tables:

- people
- items
- allocations between people and items

It provides four pages:

- add a person
- add an item
- allocate an item to a person
- display all allocations sorted by person and item

The app is intentionally small because the important part of the project is the deployment: Nginx, PHP-FPM, PostgreSQL, Kubernetes Services, replicas and storage.

## Screenshots

### Web application

| Home | Add person |
|---|---|
| ![Home page](docs/screenshots/web-home.png) | ![Add person](docs/screenshots/web-add-person.png) |

| Add item | Allocate item |
|---|---|
| ![Add item](docs/screenshots/web-add-item.png) | ![Allocate item](docs/screenshots/web-allocate-item.png) |

| Allocation table | Database test |
|---|---|
| ![Allocations](docs/screenshots/web-show-allocations.png) | ![Database table](docs/screenshots/database-table-test.png) |

### Kubernetes environment

| Cluster nodes | Pods and services |
|---|---|
| ![Cluster overview](docs/screenshots/cluster-virtualbox-overview.png) | ![kubectl pods and services](docs/screenshots/kubectl-pods-services.png) |

### Persistence checks

| Pod deletion | Data after restart |
|---|---|
| ![Deleting pods](docs/screenshots/persistence-delete-pods.png) | ![Data after restart](docs/screenshots/persistence-data-after-restart.png) |

## Repository layout

```txt
app/
  nginx/              Nginx image and virtual host configuration
  php/                PHP-FPM image and application pages

db/
  init.sql            PostgreSQL schema and sample rows

k8s/
  base/               Main Kubernetes deployment: namespace, secrets, services, deployments
  persistence/        Local PV/PVC and NFS persistence examples
  nextcloud/          Compact Nextcloud/PostgreSQL example used for the persistence lab

scripts/
  linux/              Build, deploy, port-forward and cleanup helpers
  windows/            Same workflow for Windows

docs/
  figures/            Architecture and persistence diagrams
  screenshots/        Lab and application screenshots
  reports/            Original lab reports in PDF

results/
  persistence-observations.md
```

## Architecture

The application uses two web containers and one database container.

```txt
Browser
  |
  | HTTP
  v
Kubernetes Service: allocation-web
  |
  v
allocation-web Deployment, 2 replicas
  |-- Nginx container, port 80
  |-- PHP-FPM container, port 9000
  |
  | PDO PostgreSQL connection
  v
PostgreSQL Service: postgres
  |
  v
PostgreSQL Deployment
```

The web layer can run with two replicas because it does not keep state locally. PostgreSQL is different: it stores data, so it needs a persistent volume if the data must survive pod recreation.

## Local Docker run

This is useful to check the PHP pages before deploying to Kubernetes.

```bash
docker compose up --build
```

Open:

```txt
http://localhost:8080
```

Stop the local stack:

```bash
docker compose down
```

## Kubernetes deployment

The Kubernetes manifests are written for a small lab cluster or Minikube-style environment.

### Linux / macOS

```bash
chmod +x scripts/linux/*.sh
./scripts/linux/deploy-minikube.sh
```

Then expose the web service locally:

```bash
./scripts/linux/port-forward.sh
```

Open:

```txt
http://localhost:8080
```

### Windows

```bat
scripts\windows\deploy-minikube.bat
scripts\windows\port-forward.bat
```

Open:

```txt
http://localhost:8080
```

## Manual Kubernetes commands

Build local images:

```bash
docker build -t allocation-php:local app/php
docker build -t allocation-nginx:local app/nginx
```

Apply the base deployment:

```bash
kubectl apply -k k8s/base
```

Check pods and services:

```bash
kubectl -n allocation-app get pods
kubectl -n allocation-app get svc
```

Open the application with port-forward:

```bash
kubectl -n allocation-app port-forward svc/allocation-web 8080:80
```

Remove the deployment:

```bash
kubectl delete -k k8s/base
```

## Persistence work

The first deployment intentionally starts PostgreSQL without persistent storage. This makes the behavior clear: if the PostgreSQL pod is deleted and recreated, data stored inside the container disappears.

The persistence part then compares two approaches.

![Persistence comparison](docs/figures/persistence-comparison.png)

### Local PV/PVC

`k8s/persistence/local-postgres-pv-pvc.yaml` defines a node-bound local volume.

This keeps the data after a PostgreSQL restart, but the pod must stay on the node that owns the local directory.

### NFS shared storage

`k8s/persistence/nfs-postgres-pv-pvc.yaml` defines an NFS-backed volume.

This is more flexible in a multi-node cluster because the storage can be mounted from different workers.

The lab observation is kept in:

```txt
results/persistence-observations.md
```

## Nextcloud persistence example

The lab also included a more complex stateful example with Nextcloud and PostgreSQL.

A compact version is kept in:

```txt
k8s/nextcloud/nextcloud-postgres.yaml
```

Apply it with:

```bash
kubectl apply -f k8s/nextcloud/nextcloud-postgres.yaml
```

Then access Nextcloud through the configured NodePort:

```txt
http://NODE_IP:30081
```

## NFS setup notes

On the NFS server node:

```bash
./scripts/linux/setup-nfs-server.sh
```

On each worker node, the NFS client package is required:

```bash
sudo apt update
sudo apt install -y nfs-common
```

Then update the NFS server IP and exported path inside:

```txt
k8s/persistence/nfs-postgres-pv-pvc.yaml
```

## What this project shows

- how to package a PHP/PostgreSQL web app into containers
- how to expose a web app with a Kubernetes Service
- how to run a web Deployment with multiple replicas
- why a database needs persistent storage
- the difference between ephemeral storage, local PV and NFS shared storage
- how to inspect pods, services and node behavior with `kubectl`

## Reports

The original lab reports are kept here:

```txt
docs/reports/lab2-kubernetes-deployment-report.pdf
docs/reports/lab3-kubernetes-persistence-report.pdf
```

They include the raw lab steps, screenshots and observations from the Kubernetes deployment and persistence experiments.
