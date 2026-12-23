// À lancer après « npm run build » et avant toute mise en ligne.
import { execFileSync } from 'node:child_process';
import { readdir, readFile } from 'node:fs/promises';

const tous = await readdir('dist', { recursive: true });
const confirmation = 'devis/confirmation/index.php';
const fichiers = tous.filter((f) => f.endsWith('.html') || f === confirmation);
const problemes = [];
const scriptsDevis = ['devis.php', 'emails-devis.php', 'recu-devis.php', confirmation];
for (const script of scriptsDevis) {
  if (!tous.includes(script)) problemes.push(`${script} manque dans dist`);
  else if (process.env.GITHUB_ACTIONS) execFileSync('php', ['-l', `dist/${script}`]);
}
if (tous.includes('devis/confirmation/index.html')) {
  problemes.push('La confirmation doit passer par le contrôle PHP du reçu.');
}
if (!fichiers.length) problemes.push('dist ne contient aucune page');

for (const fichier of fichiers) {
  const html = await readFile(`dist/${fichier}`, 'utf8');
  for (const m of html.matchAll(/\[À COMPLÉTER[^\]]*\]/g)) problemes.push(`${fichier} : ${m[0]}`);
}

if (problemes.length) {
  console.error(`Publication impossible, ${problemes.length} point(s) à régler :\n- ${problemes.join('\n- ')}`);
  process.exit(1);
}
console.log(`${fichiers.length} pages prêtes à publier.`);
