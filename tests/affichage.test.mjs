// Page Réalisations masquée : un vrai site est construit à part, car ce réglage sert rarement et se casserait sans bruit.
import assert from 'node:assert/strict';
import { execFileSync } from 'node:child_process';
import { cpSync, mkdtempSync, readdirSync, readFileSync, rmSync, symlinkSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join, resolve } from 'node:path';
import { after, before, test } from 'node:test';

const RACINE = resolve(import.meta.dirname, '..');
let dossier, masque;
const lire = (f) => readFileSync(join(dossier, 'dist', f), 'utf8');

before(() => {
  dossier = mkdtempSync(join(tmpdir(), 'kontaktcom-masque-'));
  for (const f of ['src', 'public', 'scripts', 'astro.config.mjs', 'package.json', 'tsconfig.json']) cpSync(join(RACINE, f), join(dossier, f), { recursive: true });
  symlinkSync(join(RACINE, 'node_modules'), join(dossier, 'node_modules'));
  writeFileSync(join(dossier, 'src/content/affichage.json'), '{"pageRealisations": false}');
  // Un site est masqué aussi, s'il en reste un autre.
  const fichier = join(dossier, 'src/content/realisations.json');
  const liste = JSON.parse(readFileSync(fichier, 'utf8'));
  const sites = liste.filter((r) => ['site', 'vente'].includes(r.type) && !r.masquee);
  if (sites.length > 1) { sites[0].masquee = true; masque = sites[0]; }
  writeFileSync(fichier, JSON.stringify(liste));
  execFileSync('npm', ['run', 'build'], { cwd: dossier, stdio: 'pipe' });
});
after(() => rmSync(dossier, { recursive: true, force: true }));

test('la page reste à son adresse, hors de Google', () => {
  assert.match(lire('realisations/index.html'), /<meta name="robots" content="noindex"/);
  assert.doesNotMatch(readdirSync(join(dossier, 'dist')).filter((f) => f.startsWith('sitemap')).map(lire).join(), /\/realisations\//);
});

test('aucune page n’y mène', () => {
  const pages = readdirSync(join(dossier, 'dist'), { recursive: true }).filter((f) => f.endsWith('.html') || f.endsWith('confirmation/index.php'));
  // Un article peut citer la page : c'est un choix de rédaction, et l'adresse répond.
  for (const p of pages.filter((f) => !f.startsWith('conseils/'))) assert.doesNotMatch(lire(p), /href="\/realisations\//, p);
});

test('un projet masqué n’est plus montré', (t) => {
  if (!masque) return t.skip('un seul site affiché');
  for (const p of ['index.html', 'realisations/index.html', 'sites-internet/index.html', 'petites-entreprises/index.html']) assert.ok(!lire(p).includes(masque.url), p);
});
