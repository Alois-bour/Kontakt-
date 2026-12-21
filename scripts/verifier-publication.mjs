// À lancer après « npm run build » et avant toute mise en ligne.
import { readdir, readFile } from 'node:fs/promises';

const fichiers = (await readdir('dist', { recursive: true })).filter((f) => f.endsWith('.html'));
const problemes = [];
if (!fichiers.length) problemes.push('dist ne contient aucune page');

for (const fichier of fichiers) {
  const html = await readFile(`dist/${fichier}`, 'utf8');
  for (const m of html.matchAll(/\[À COMPLÉTER[^\]]*\]/g)) problemes.push(`${fichier} : ${m[0]}`);
  if (html.includes('content="noindex"')) problemes.push(`${fichier} : SITE_URL absente, page non indexable`);
  if (html.includes('data-envoi-inactif')) problemes.push(`${fichier} : PUBLIC_DEVIS_ENDPOINT absente, formulaire désactivé`);
}

if (problemes.length) {
  console.error(`Publication impossible, ${problemes.length} point(s) à régler :\n- ${problemes.join('\n- ')}`);
  process.exit(1);
}
console.log(`${fichiers.length} pages prêtes à publier.`);
