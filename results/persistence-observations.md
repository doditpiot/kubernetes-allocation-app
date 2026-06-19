# Persistence observations

**Author:** HAMAILI Ahmed-IMAD

## First run without persistent storage

PostgreSQL starts correctly and the web application can insert people, items and allocations. After deleting or restarting the PostgreSQL pod, the inserted data disappears because the database files were stored inside the container filesystem.

This is the expected behavior for an ephemeral pod: Kubernetes can recreate the pod, but it does not preserve the container's internal disk unless a persistent volume is mounted.

## Local PV/PVC

With a local PersistentVolume and PersistentVolumeClaim, the data remains available after a pod restart, as long as the PostgreSQL pod stays on the node that owns the local storage path.

The drawback is scheduling: if the pod is moved to another worker node, the local path is not available there.

## NFS shared storage

With NFS, the PostgreSQL volume is exported by a storage server and mounted from worker nodes. This makes the data available even if the pod is moved to another node.

NFS is therefore more suitable for the shared-storage part of the lab, while local PV is useful to understand the difference between node-bound and shared persistence.
