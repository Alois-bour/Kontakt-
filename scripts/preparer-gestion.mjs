// Range les deux modèles de l'administration dans des fichiers PHP, illisibles sans passer par elle.
import { readFile, rm, writeFile } from 'node:fs/promises';
const reperes = { cadre: ['KC-TITRE', 'KC-GENRE', 'KC-BARRE', 'KC-CONTENU'], modele: ['KC-TITRE', 'KC-RESUME', 'KC-BREF', 'KC-CORPS', 'KC-APPEL-TITRE', 'KC-APPEL-TEXTE', '#kc-sommaire'] };
for (const [nom, attendus] of Object.entries(reperes)) {
  const page = await readFile(`dist/gestion/${nom}/index.html`, 'utf8');
  for (const r of attendus) if (!page.includes(r)) throw new Error(`Administration : le repère ${r} manque dans ${nom}`);
  if (page.includes('<?')) throw new Error(`Administration : modèle ${nom} inattendu`);
  await writeFile(`dist/gestion/${nom}.php`, `<?php if (!function_exists('cadre')) { http_response_code(404); exit; } ?>\n${page}`);
  await rm(`dist/gestion/${nom}`, { recursive: true });
}
