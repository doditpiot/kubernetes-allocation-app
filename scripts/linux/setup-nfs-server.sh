#!/usr/bin/env bash
# Author: HAMAILI Ahmed-IMAD
set -euo pipefail

sudo apt update
sudo apt install -y nfs-kernel-server
sudo mkdir -p /srv/nfs/postgres
sudo chown nobody:nogroup /srv/nfs/postgres
if ! grep -q "/srv/nfs/postgres" /etc/exports; then
  echo "/srv/nfs/postgres *(rw,sync,no_subtree_check,no_root_squash)" | sudo tee -a /etc/exports
fi
sudo exportfs -ra
sudo systemctl enable --now nfs-server
