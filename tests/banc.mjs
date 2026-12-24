// Banc d'essai : une copie du site construit, servie par PHP, avec un faux envoi d'e-mails et un faux GitHub.
// Aucun e-mail ne part et rien n'est écrit dans le dépôt.
import { execFileSync, spawn } from 'node:child_process';
import { once } from 'node:events';
import { cpSync, existsSync, mkdirSync, mkdtempSync, readdirSync, readFileSync, rmSync, unlinkSync, writeFileSync } from 'node:fs';
import { createServer } from 'node:net';
import { tmpdir } from 'node:os';
import { join, resolve } from 'node:path';
import { CLE, fauxGitHub } from './faux-github.mjs';

const RACINE = resolve(import.meta.dirname, '..');
export const MOT_DE_PASSE = 'un mot de passe d’essai';

const portLibre = () => new Promise((ok) => {
  const s = createServer().listen(0, '127.0.0.1', () => { const { port } = s.address(); s.close(() => ok(port)); });
});

export async function monterBanc() {
  if (!existsSync(join(RACINE, 'dist/index.html'))) throw new Error('Lancez d’abord « npm run build ».');
  const dossier = mkdtempSync(join(tmpdir(), 'kontaktcom-essai-'));
  const chemin = (...p) => join(dossier, ...p);
  for (const d of ['mails', 'tmp', 'kontaktcom-deploiement']) mkdirSync(chemin(d));
  cpSync(join(RACINE, 'dist'), chemin('public_html'), { recursive: true });

  // Dépôt : l'état de travail actuel devient « main » et « production ».
  const depot = chemin('depot.git');
  const env = { ...process.env, GIT_INDEX_FILE: chemin('index'), GIT_AUTHOR_NAME: 'essai', GIT_AUTHOR_EMAIL: 'essai@exemple.fr', GIT_COMMITTER_NAME: 'essai', GIT_COMMITTER_EMAIL: 'essai@exemple.fr' };
  Object.assign(process.env, { GIT_AUTHOR_NAME: 'essai', GIT_AUTHOR_EMAIL: 'essai@exemple.fr', GIT_COMMITTER_NAME: 'essai', GIT_COMMITTER_EMAIL: 'essai@exemple.fr' });
  const git = (...args) => execFileSync('git', ['--git-dir', depot, ...args], { encoding: 'utf8', maxBuffer: 1e8, env, cwd: RACINE }).trim();
  execFileSync('git', ['init', '-q', '--bare', '-b', 'main', depot]);
  git('--work-tree', RACINE, 'add', '-A');
  const depart = git('commit-tree', git('write-tree'), '-m', 'État de départ');
  git('update-ref', 'refs/heads/main', depart);
  git('update-ref', 'refs/heads/production', depart);
  writeFileSync(chemin('kontaktcom-deploiement/version'), depart);

  const github = fauxGitHub(depot);
  await new Promise((ok) => github.listen(0, '127.0.0.1', ok));

  // Réglages du serveur. L'e-mail est écrit dans un fichier ; « panne » simule un refus.
  writeFileSync(chemin('kontaktcom-devis.php'), "<?php return ['destinataire' => 'agence@exemple.fr', 'expediteur' => 'site@exemple.fr'];");
  writeFileSync(chemin('kontaktcom-gestion.php'), `<?php return ['mot_de_passe' => 'x', 'cle_github' => 'x', 'api' => 'http://127.0.0.1:${github.address().port}'];`);
  writeFileSync(chemin('poster.sh'), `#!/bin/bash\n[ -e "${chemin('panne')}" ] && exit 1\ncat > "${chemin('mails')}/$(date +%s%N).eml"\n`, { mode: 0o755 });
  // Le serveur d'essai ne voit que 127.0.0.1 : cet en-tête, propre au banc, simule d'autres visiteurs.
  writeFileSync(chemin('avant.php'), "<?php if (isset($_SERVER['HTTP_X_ESSAI_ADRESSE'])) $_SERVER['REMOTE_ADDR'] = $_SERVER['HTTP_X_ESSAI_ADRESSE'];");
  // L'installateur interroge le faux GitHub : il ne doit pas bloquer ce programme.
  const installer = spawn('php', [chemin('public_html/gestion/installer.php')], { stdio: ['pipe', 'ignore', 'inherit'] });
  installer.stdin.end(`${MOT_DE_PASSE}\n${MOT_DE_PASSE}\n${CLE}\nn\n`);
  await once(installer, 'exit');

  const port = await portLibre();
  const journal = [];
  const php = spawn('php', ['-d', `sendmail_path=${chemin('poster.sh')}`, '-d', `auto_prepend_file=${chemin('avant.php')}`, '-d', 'upload_max_filesize=16M', '-d', 'post_max_size=20M', '-S', `localhost:${port}`, '-t', chemin('public_html')],
    { env: { ...process.env, TMPDIR: chemin('tmp'), PHP_CLI_SERVER_WORKERS: '4' }, detached: true });
  php.stderr.on('data', (d) => journal.push(String(d)));
  const origine = `http://localhost:${port}`;
  for (let i = 0; ; i++) {
    try { await fetch(`${origine}/robots.txt`); break; } catch (e) { if (i > 50) throw e; await new Promise((ok) => setTimeout(ok, 100)); }
  }

  const fiches = chemin('kontaktcom-gestion/demandes');
  return {
    origine, chemin, git,
    /** Fichier de la branche « main ». */
    lire: (fichier) => git('show', `main:${fichier}`),
    fichiers: () => git('ls-tree', '-r', 'main', '--name-only').split('\n'),
    /** E-mails partis, texte décodé, du plus ancien au plus récent. */
    mails: () => readdirSync(chemin('mails')).sort().map((f) => {
      const brut = readFileSync(chemin('mails', f), 'utf8');
      const texte = [...brut.matchAll(/base64\r?\n\r?\n([\s\S]*?)\r?\n--/g)].map((m) => Buffer.from(m[1], 'base64').toString()).join('\n');
      return { a: brut.match(/^To: (.*)$/m)?.[1].trim(), texte };
    }),
    viderMails: () => readdirSync(chemin('mails')).forEach((f) => unlinkSync(chemin('mails', f))),
    fiches: () => (existsSync(fiches) ? readdirSync(fiches).map((f) => JSON.parse(readFileSync(join(fiches, f), 'utf8'))) : []),
    /** Registre des envois de l'heure, dans le dossier temporaire du serveur. */
    registre: (quoi = 'demandes') => {
      const f = readdirSync(chemin('tmp')).find((n) => n.startsWith(`kontaktcom-limite-${quoi}-`));
      return f && chemin('tmp', f);
    },
    remettreLimites: () => readdirSync(chemin('tmp')).filter((n) => n.startsWith('kontaktcom-limite-')).forEach((n) => unlinkSync(chemin('tmp', n))),
    /** Avertissements et erreurs de PHP : il ne doit y en avoir aucun. La panne d'e-mail, provoquée par un essai, est signalée par les PHP récents. */
    incidents: () => journal.join('').split('\n').filter((l) => /Warning|Fatal|Deprecated|Notice/.test(l) && !/mail\(\): Sendmail exited/.test(l)),
    fermer: () => {
      try { process.kill(-php.pid); } catch { /* déjà arrêté */ }
      github.closeAllConnections();
      github.close();
      rmSync(dossier, { recursive: true, force: true });
    },
  };
}

/** Demande de devis valable, à modifier selon l'essai. */
export const demande = (autres = {}) => ({ projet: 'site', profil: 'Artisan', besoin: 'Un site de quelques pages.', nom: 'Claire Exemple', email: 'claire@exemple.fr', duree: '60000', ...autres });

export async function envoyer(banc, champs, entetes = {}) {
  const r = await fetch(`${banc.origine}/devis.php`, { method: 'POST', body: new URLSearchParams(champs), headers: { accept: 'application/json', ...entetes }, redirect: 'manual' });
  return { code: r.status, ...(await r.json()) };
}
