// Installation sur le serveur : le site en ligne reste ouvert, le site de dev n'existe jamais sans mot de passe.
import assert from 'node:assert/strict';
import { execFileSync, spawnSync } from 'node:child_process';
import { existsSync, mkdirSync, mkdtempSync, readFileSync, rmSync, symlinkSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join, resolve } from 'node:path';
import { after, test } from 'node:test';

const scripts = resolve(import.meta.dirname, '../scripts');
const maison = mkdtempSync(join(tmpdir(), 'kontaktcom-deploiement-'));
after(() => rmSync(maison, { recursive: true, force: true }));
const chemin = (...p) => join(maison, ...p);
const identite = { GIT_AUTHOR_NAME: 'essai', GIT_AUTHOR_EMAIL: 'essai@exemple.fr', GIT_COMMITTER_NAME: 'essai', GIT_COMMITTER_EMAIL: 'essai@exemple.fr' };
const git = (...a) => execFileSync('git', a, { cwd: chemin('travail'), encoding: 'utf8', env: { ...process.env, ...identite } }).trim();

const dist = (page, plus = {}) => {
  rmSync(chemin('travail/dist'), { recursive: true, force: true });
  mkdirSync(chemin('travail/dist'));
  for (const [f, t] of Object.entries({ 'index.html': page, '404.html': 'absente', 'devis.php': '<?php', '.htaccess': 'Options -Indexes\n', ...plus })) writeFileSync(chemin('travail/dist', f), t);
};
const deposer = (branche) => spawnSync('bash', [join(scripts, 'deposer-production.sh')], { cwd: chemin('travail'), encoding: 'utf8', env: { ...process.env, GITHUB_REF_NAME: branche } });
const installer = (plus = {}, ...args) => {
  const { BRANCHE, PUBLIC, SUIVI, ...env } = process.env;
  return spawnSync('bash', [join(scripts, 'deployer.sh'), ...args], { encoding: 'utf8', env: { ...env, HOME: maison, SOURCE: chemin('depot.git'), ...plus } });
};
const dev = { BRANCHE: 'production-dev', PUBLIC: chemin('dev/public'), SUIVI: chemin('dev/deploiement') };
const lire = (f) => readFileSync(chemin(f), 'utf8');

for (const d of ['travail', 'public_html', 'dev/public', 'dev/deploiement']) mkdirSync(chemin(d), { recursive: true });
execFileSync('git', ['init', '-q', '--bare', chemin('depot.git')]);
git('init', '-q');
git('remote', 'add', 'origin', chemin('depot.git'));
git('commit', '-q', '--allow-empty', '-m', 'départ');

test('chaque branche alimente son propre site, les autres sont refusées', () => {
  dist('en ligne');
  assert.equal(deposer('main').status, 0);
  dist('essai', { 'nouveau.html': 'n' });
  assert.equal(deposer('dev').status, 0);
  assert.notEqual(deposer('autre').status, 0);
  assert.equal(git('--git-dir', chemin('depot.git'), 'show', 'production:index.html'), 'en ligne');
  assert.equal(git('--git-dir', chemin('depot.git'), 'show', 'production-dev:index.html'), 'essai');
});

test('le site en ligne s’installe sans mot de passe ni changement du .htaccess', () => {
  const r = installer();
  assert.equal(r.status, 0, r.stdout + r.stderr);
  assert.equal(lire('public_html/index.html'), 'en ligne');
  assert.equal(lire('public_html/.htaccess'), 'Options -Indexes\n');
});

test('le site de dev refuse de s’installer sans mot de passe, ou à la place du site en ligne', () => {
  assert.notEqual(installer(dev).status, 0);
  assert.ok(!existsSync(chemin('dev/public/index.html')));
  writeFileSync(chemin('dev/deploiement/motdepasse'), 'essai:x\n');
  symlinkSync(chemin('public_html'), chemin('www'));
  for (const PUBLIC of [chemin('public_html'), `${chemin('public_html')}/`, chemin('www'), chemin('dev/../public_html')]) {
    const r = installer({ ...dev, PUBLIC });
    assert.notEqual(r.status, 0, PUBLIC);
    assert.match(r.stdout, /dossier du site en ligne/, PUBLIC);
  }
  assert.equal(lire('public_html/index.html'), 'en ligne');
});

test('le site de dev garde sa protection à chaque version et après un retour', () => {
  const protege = (page) => {
    const h = lire('dev/public/.htaccess');
    assert.equal(lire('dev/public/index.html'), page);
    assert.ok(h.includes(`AuthUserFile "${chemin('dev/deploiement/motdepasse')}"`));
    assert.match(h, /Require valid-user/);
    assert.match(h, /noindex/);
    assert.match(h, /ErrorDocument 403 https:\/\/dev\.kontaktcom\.fr\//);
    assert.doesNotMatch(h, /RequireAny/);
    assert.equal(h.match(/AuthType/g).length, 1);
    assert.ok(h.endsWith('Options -Indexes\n'));
  };
  const r = installer(dev);
  assert.equal(r.status, 0, r.stdout + r.stderr);
  protege('essai');
  dist('essai 2');
  assert.equal(deposer('dev').status, 0);
  assert.equal(installer(dev).status, 0);
  protege('essai 2');
  assert.ok(!existsSync(chemin('dev/public/nouveau.html')));
  assert.equal(installer(dev, 'retour').status, 0);
  protege('essai');
  assert.equal(lire('public_html/index.html'), 'en ligne');
});
