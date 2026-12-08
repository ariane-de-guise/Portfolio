#!/usr/bin/env bash
set -euo pipefail

domaine=adegiz.com

if [[ $EUID -ne 0 ]]; then
    echo "Lancer ce script avec sudo." >&2
    exit 1
fi

if ! curl -sSI --max-time 15 "https://$domaine" | grep -qi '^server: cloudflare'; then
    echo "https://$domaine ne passe pas par Cloudflare : activer le nuage orange sur @ et www avant de restreindre le pare-feu." >&2
    exit 1
fi

temp=$(mktemp -d)
trap 'rm -rf "$temp"' EXIT

curl -fsS --max-time 15 https://www.cloudflare.com/ips-v4 -o "$temp/v4"
curl -fsS --max-time 15 https://www.cloudflare.com/ips-v6 -o "$temp/v6"
mapfile -t plages < <(for liste in "$temp/v4" "$temp/v6"; do cat "$liste"; echo; done | tr -d '\r' | grep -v '^[[:space:]]*$')
for plage in "${plages[@]}"; do
    if [[ ! "$plage" =~ ^[0-9a-fA-F:.]+/[0-9]+$ ]]; then
        echo "Plage Cloudflare illisible ($plage) : rien n'a été modifié." >&2
        exit 1
    fi
done
if (( ${#plages[@]} < 10 )); then
    echo "Liste des adresses Cloudflare incomplète (${#plages[@]} plages) : rien n'a été modifié." >&2
    exit 1
fi

{
    for plage in "${plages[@]}"; do
        echo "set_real_ip_from $plage;"
    done
    echo "real_ip_header CF-Connecting-IP;"
} > "$temp/cloudflare-real-ip.conf"
install -m 0644 "$temp/cloudflare-real-ip.conf" /etc/nginx/conf.d/cloudflare-real-ip.conf
nginx -t
systemctl reload nginx

for plage in "${plages[@]}"; do
    ufw allow proto tcp from "$plage" to any port 80,443 comment cloudflare > /dev/null
done

while read -r numero; do
    ufw --force delete "$numero" > /dev/null
done < <(
    ufw status numbered | awk -v liste="${plages[*]}" '
        BEGIN { n = split(liste, p, " "); for (i = 1; i <= n; i++) garder[p[i]] = 1 }
        /# cloudflare$/ && !($(NF - 2) in garder) { numero = $0; sub(/\].*/, "", numero); gsub(/[^0-9]/, "", numero); print numero }
    ' | sort -rn
)

ufw delete allow 'Nginx Full' > /dev/null 2>&1 || true

echo "Nginx lit l'adresse réelle des visiteurs, et seuls les ${#plages[@]} plages de Cloudflare atteignent les ports 80 et 443."
