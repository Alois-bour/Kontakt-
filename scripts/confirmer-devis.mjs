// Ne publier que la version PHP protégée. Astro conserve la mise en page et les ressources.
import { readFile, writeFile, unlink } from 'node:fs/promises';
const base = 'dist/devis/confirmation/index';
const page = await readFile(base + '.html', 'utf8');
const garde = await readFile('scripts/confirmation.php', 'utf8');
const repere = 'KC-REFERENCE';
if (page.split(repere).length !== 2 || page.includes('<?')) throw new Error('Modèle de confirmation inattendu');
await writeFile(base + '.php', garde + page.replace(repere, '<?= htmlspecialchars($reference, ENT_QUOTES, "UTF-8") ?>'));
await unlink(base + '.html');
