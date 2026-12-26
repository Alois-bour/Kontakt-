#!/usr/bin/env bash
# Lancé par le serveur toutes les 5 minutes : installe la branche « production » dans le dossier public.
# Pour le site de dev, lancé une seconde fois avec d'autres réglages (voir docs/site-de-dev.md).
#   deployer.sh          installe la dernière version, si elle a changé
#   deployer.sh retour   remet la version précédente, jusqu'à la prochaine publication
# Ne supprime que des fichiers installés par ce script : les autres fichiers du dossier public restent.
set -euo pipefail
umask 022

# « github-kontaktcom » est décrit dans ~/.ssh/config (voir README) : dépôt privé, clé en lecture seule.
SOURCE=${SOURCE:-github-kontaktcom:Alois-bour/Kontakt-.git}
PUBLIC=${PUBLIC:-$HOME/public_html}
SUIVI=${SUIVI:-$HOME/kontaktcom-deploiement}
BRANCHE=${BRANCHE:-production}
DEPOT=$SUIVI/depot.git
MOT_DE_PASSE=$SUIVI/motdepasse
ADRESSE=${ADRESSE:-https://dev.kontaktcom.fr/}

[ -d "$PUBLIC" ] || { echo "Dossier public introuvable : $PUBLIC"; exit 1; }
# Tout autre site que celui en ligne reste fermé : sans mot de passe, rien n'est installé.
if [ "$BRANCHE" != production ]; then
  # « -ef » compare les dossiers eux-mêmes : une barre finale ou un raccourci ne trompe pas le contrôle.
  [ ! "$PUBLIC" -ef "$HOME/public_html" ] || { echo "$BRANCHE ne s'installe pas dans le dossier du site en ligne"; exit 1; }
  [ -s "$MOT_DE_PASSE" ] || { echo "Mot de passe absent : $MOT_DE_PASSE"; exit 1; }
fi
mkdir -p "$SUIVI"
exec 9> "$SUIVI/verrou"
if ! flock -n 9; then
  # Une installation dure quelques secondes : au-delà de dix minutes, le dire dans le journal.
  if [ -n "$(find "$SUIVI/debut" -mmin +10 2>/dev/null)" ]; then echo "$(date '+%Y-%m-%d %H:%M') une installation est bloquée, voir README"; fi
  exit 0
fi
touch "$SUIVI/debut"

lire() { cat "$SUIVI/$1" 2>/dev/null || true; }
actuelle=$(lire version)

if [ "${1:-}" = retour ]; then
  cible=$(lire precedente)
  [ -n "$cible" ] || { echo "Aucune version précédente"; exit 1; }
  echo "$actuelle" > "$SUIVI/ecartee"
else
  [ -d "$DEPOT" ] || git init -q --bare "$DEPOT"
  # Sans limite, une connexion figée garderait le verrou et bloquerait toutes les installations suivantes.
  # « 9>&- » : git et ses tâches de fond ne gardent pas le verrou.
  GIT_SSH_COMMAND='ssh -o BatchMode=yes -o ConnectTimeout=20 -o ServerAliveInterval=15 -o ServerAliveCountMax=3' \
    timeout -k 10 "${DELAI:-120}" git -C "$DEPOT" fetch -q "$SOURCE" "+refs/heads/$BRANCHE:refs/heads/$BRANCHE" 9>&- ||
    { echo "$(date '+%Y-%m-%d %H:%M') GitHub ne répond pas, nouvel essai dans 5 minutes"; exit 1; }
  cible=$(git -C "$DEPOT" rev-parse "refs/heads/$BRANCHE")
  # Une version écartée par « retour » n'est pas réinstallée.
  if [ "$cible" = "$actuelle" ] || [ "$cible" = "$(lire ecartee)" ]; then exit 0; fi
fi

neuf=$(mktemp -d "$SUIVI/neuf.XXXXXX")
trap 'rm -rf "$neuf"' EXIT
git -C "$DEPOT" -c tar.umask=0022 archive "$cible" | tar -x -C "$neuf"
for f in index.html 404.html devis.php .htaccess; do
  [ -s "$neuf/$f" ] || { echo "$f manque : version refusée"; exit 1; }
done

if [ "$BRANCHE" != production ]; then
  # Le renouvellement du certificat HTTPS doit pouvoir lire son dossier sans mot de passe.
  # Sans HTTPS, tout est refusé et renvoyé vers l'adresse sûre : le mot de passe n'est jamais demandé en clair.
  # Pas de <RequireAny> : cPanel le refuse, et deux lignes « Require » ont le même effet.
  cat - "$neuf/.htaccess" > "$neuf/.htaccess.protege" <<FIN
AuthType Basic
AuthName "Site de dev"
AuthUserFile "$MOT_DE_PASSE"
SetEnvIf Request_URI "^/\.well-known/acme-challenge/" certificat
Require valid-user
Require env certificat
ErrorDocument 401 "Site de dev : mot de passe requis."
<If "%{HTTPS} != 'on' && %{HTTP:X-Forwarded-Proto} != 'https'">
  Require env certificat
  ErrorDocument 403 $ADRESSE
</If>
<IfModule mod_headers.c>
  Header always set X-Robots-Tag "noindex, nofollow"
  Header always set Strict-Transport-Security "max-age=31536000"
</IfModule>

FIN
  mv "$neuf/.htaccess.protege" "$neuf/.htaccess"
  # La protection avant les pages.
  cp "$neuf/.htaccess" "$PUBLIC/.htaccess"
fi

# Les styles et polices d'abord, pour que les nouvelles pages les trouvent.
if [ -d "$neuf/_astro" ]; then
  mkdir -p "$PUBLIC/_astro"
  cp -R "$neuf/_astro/." "$PUBLIC/_astro/"
fi
cp -R "$neuf/." "$PUBLIC/"

if [ -n "$actuelle" ]; then
  git -C "$DEPOT" diff --name-only -z --no-renames --diff-filter=D "$actuelle" "$cible" |
    while IFS= read -r -d '' f; do
      rm -f -- "$PUBLIC/$f"
      (cd "$PUBLIC" && rmdir -p -- "$(dirname "$f")" 2>/dev/null) || true
    done
fi

echo "$actuelle" > "$SUIVI/precedente"
echo "$cible" > "$SUIVI/version"
echo "$(date '+%Y-%m-%d %H:%M') version ${cible:0:7} installée"
