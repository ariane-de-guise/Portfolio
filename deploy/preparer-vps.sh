#!/usr/bin/env bash
set -euo pipefail

if [[ $EUID -ne 0 ]]; then
    echo "Lancer ce script avec sudo." >&2
    exit 1
fi

utilisateur="${SUDO_USER:-}"
if [[ -z "$utilisateur" || "$utilisateur" == root ]]; then
    echo "Lancer ce script avec sudo depuis le compte qui administre le VPS, pas depuis root." >&2
    exit 1
fi

cles="$(getent passwd "$utilisateur" | cut -d: -f6)/.ssh/authorized_keys"
if [[ ! -s "$cles" ]]; then
    echo "Aucune clé SSH dans $cles : les mots de passe ne seront pas désactivés tant qu'une clé n'y est pas." >&2
    exit 1
fi

export DEBIAN_FRONTEND=noninteractive
apt-get update
apt-get -y upgrade
apt-get install -y ca-certificates curl ufw fail2ban unattended-upgrades nginx certbot python3-certbot-nginx

install -m 0755 -d /etc/apt/keyrings
curl -fsSL https://download.docker.com/linux/ubuntu/gpg -o /etc/apt/keyrings/docker.asc
chmod a+r /etc/apt/keyrings/docker.asc
codename="$(sed -n 's/^VERSION_CODENAME=//p' /etc/os-release)"
echo "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.asc] https://download.docker.com/linux/ubuntu $codename stable" > /etc/apt/sources.list.d/docker.list
apt-get update
apt-get install -y docker-ce docker-ce-cli containerd.io docker-buildx-plugin docker-compose-plugin
usermod -aG docker "$utilisateur"

cat > /etc/ssh/sshd_config.d/00-adegiz.conf <<'CONFIG'
PasswordAuthentication no
KbdInteractiveAuthentication no
PermitRootLogin no
CONFIG
sshd -t
systemctl restart ssh

ufw default deny incoming
ufw default allow outgoing
ufw allow OpenSSH
ufw allow 'Nginx Full'
ufw --force enable

echo 'unattended-upgrades unattended-upgrades/enable_auto_updates boolean true' | debconf-set-selections
dpkg-reconfigure -f noninteractive unattended-upgrades
systemctl enable --now fail2ban

install -d -o "$utilisateur" -g "$utilisateur" -m 0750 /srv/adegiz

echo "VPS prêt. Se déconnecter puis se reconnecter pour que $utilisateur puisse utiliser Docker."
