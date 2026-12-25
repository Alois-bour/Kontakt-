#!/usr/bin/env bash
# Lancé par GitHub : enregistre le contenu de dist/ dans la branche « production »,
# ou « production-dev » quand il vient de la branche « dev ».
set -euo pipefail

case "${GITHUB_REF_NAME:-}" in
  main) cible=production ;;
  dev) cible=production-dev ;;
  *) echo "La branche « ${GITHUB_REF_NAME:-} » ne se publie pas"; exit 1 ;;
esac

for f in index.html 404.html devis.php .htaccess; do
  [ -f "dist/$f" ] || { echo "dist/$f manque : rien n'est publié"; exit 1; }
done

git fetch -q origin '+refs/heads/production*:refs/remotes/origin/production*'
parent=$(git rev-parse -q --verify "refs/remotes/origin/$cible" || true)

index=$(mktemp -u)
GIT_INDEX_FILE=$index git --work-tree=dist add -A -f .
arbre=$(GIT_INDEX_FILE=$index git write-tree)
rm -f "$index"

if [ -n "$parent" ] && [ "$arbre" = "$(git rev-parse "$parent^{tree}")" ]; then
  echo "Aucun changement à publier"
  exit 0
fi

export GIT_AUTHOR_NAME='github-actions[bot]' GIT_COMMITTER_NAME='github-actions[bot]'
export GIT_AUTHOR_EMAIL='41898282+github-actions[bot]@users.noreply.github.com'
export GIT_COMMITTER_EMAIL=$GIT_AUTHOR_EMAIL
commit=$(git commit-tree "$arbre" ${parent:+-p "$parent"} -m "Site construit depuis $(git rev-parse --short HEAD)")
git push origin "$commit:refs/heads/$cible"
