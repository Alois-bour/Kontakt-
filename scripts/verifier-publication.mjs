// À lancer après « npm run build » et avant toute mise en ligne.
import { execFileSync } from 'node:child_process';
import { readdir, readFile } from 'node:fs/promises';

const tous = await readdir('dist', { recursive: true });
const confirmation = 'devis/confirmation/index.php';
const fichiers = tous.filter((f) => f.endsWith('.html') || f === confirmation);
const problemes = [];
const scriptsDevis = ['devis.php', 'emails-devis.php', 'recu-devis.php', confirmation, ...['index', 'acces', 'depot', 'contenus', 'demandes', 'preferences', 'visites', 'notifications', 'matin', 'vues', 'installer', 'cadre', 'modele'].map((f) => `gestion/${f}.php`)];
for (const script of scriptsDevis) {
  if (!tous.includes(script)) problemes.push(`${script} manque dans dist`);
  else if (process.env.GITHUB_ACTIONS) execFileSync('php', ['-l', `dist/${script}`]);
}
if (tous.includes('devis/confirmation/index.html')) {
  problemes.push('La confirmation doit passer par le contrôle PHP du reçu.');
}
if (!fichiers.length) problemes.push('dist ne contient aucune page');

const pages = new Map();
for (const fichier of fichiers) pages.set(fichier, await readFile(`dist/${fichier}`, 'utf8'));

for (const [fichier, html] of pages) {
  for (const m of html.matchAll(/\[À COMPLÉTER[^\]]*\]/g)) problemes.push(`${fichier} : ${m[0]}`);
  // Signalé sans bloquer : un signe seul en début de ligne n'empêche pas de publier.
  const texte = html.replace(/<(script|style)\b[\s\S]*?<\/\1>|<!--[\s\S]*?-->/g, '').replace(/<[^>]+>/g, '\n');
  for (const m of texte.matchAll(/[^\n]{0,40}\p{L} [:;?!»](?=\s|$)/gu)) console.warn(`${fichier} : espace insécable à mettre avant le signe, « ${m[0].trim()} »`);
  // Un article retiré ou un nom de client modifié dans l'administration ne doit pas laisser de lien cassé.
  // Mêmes règles dans liensAbsents() de public/gestion/contenus.php.
  for (const lien of new Set([...html.matchAll(/<a\b[^>]*?\shref="([^"]*)"/g)].map((m) => m[1]))) {
    if (!/^[/#]/.test(lien) || lien.startsWith('//')) continue;
    const [chemin, ancre] = lien.split('#');
    const cible = decodeURI(chemin.split('?')[0]).slice(1);
    const page = chemin ? [`${cible}index.html`, `${cible}index.php`, `${cible}/index.html`, `${cible}/index.php`, cible].find((f) => tous.includes(f)) : fichier;
    if (!page) problemes.push(`${fichier} : le lien ${lien} mène à une page absente`);
    else if (ancre && !pages.get(page)?.includes(`id="${ancre}"`)) problemes.push(`${fichier} : le lien ${lien} mène à une partie absente`);
  }
}

if (problemes.length) {
  console.error(`Publication impossible, ${problemes.length} point(s) à régler :\n- ${problemes.join('\n- ')}`);
  process.exit(1);
}
console.log(`${fichiers.length} pages prêtes à publier.`);
