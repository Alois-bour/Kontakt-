#!/usr/bin/env bash
# Lancé par le serveur toutes les 5 minutes : installe la branche « production » dans le dossier public.
#   deployer.sh          installe la dernière version, si elle a changé
#   deployer.sh retour   remet la version précédente, jusqu'à la prochaine publication
# Ne supprime que des fichiers installés par ce script : les autres fichiers du dossier public restent.
set -euo pipefail
umask 022

# « github-kontaktcom » est décrit dans ~/.ssh/config (voir README) : dépôt privé, clé en lecture seule.
SOURCE=${SOURCE:-github-kontaktcom:Alois-bour/Kontakt-.git}
PUBLIC=${PUBLIC:-$HOME/public_html}
SUIVI=${SUIVI:-$HOME/kontaktcom-deploiement}
DEPOT=$SUIVI/depot.git

[ -d "$PUBLIC" ] || { echo "Dossier public introuvable : $PUBLIC"; exit 1; }
mkdir -p "$SUIVI"
exec 9> "$SUIVI/verrou"
flock -n 9 || exit 0

lire() { cat "$SUIVI/$1" 2>/dev/null || true; }
actuelle=$(lire version)

if [ "${1:-}" = retour ]; then
  cible=$(lire precedente)
  [ -n "$cible" ] || { echo "Aucune version précédente"; exit 1; }
  echo "$actuelle" > "$SUIVI/ecartee"
else
  [ -d "$DEPOT" ] || git init -q --bare "$DEPOT"
  git -C "$DEPOT" fetch -q "$SOURCE" '+refs/heads/production:refs/heads/production'
  cible=$(git -C "$DEPOT" rev-parse refs/heads/production)
  # Une version écartée par « retour » n'est pas réinstallée.
  if [ "$cible" = "$actuelle" ] || [ "$cible" = "$(lire ecartee)" ]; then exit 0; fi
fi

neuf=$(mktemp -d "$SUIVI/neuf.XXXXXX")
trap 'rm -rf "$neuf"' EXIT
git -C "$DEPOT" -c tar.umask=0022 archive "$cible" | tar -x -C "$neuf"
for f in index.html 404.html devis.php .htaccess; do
  [ -s "$neuf/$f" ] || { echo "$f manque : version refusée"; exit 1; }
done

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
