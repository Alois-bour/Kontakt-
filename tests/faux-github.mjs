// Imite les quelques adresses de l'API GitHub que l'administration utilise, au-dessus d'un vrai dépôt Git local.
import { execFileSync } from 'node:child_process';
import { rmSync } from 'node:fs';
import { createServer } from 'node:http';
import { join } from 'node:path';

const RACINE = '/repos/Alois-bour/Kontakt-';
export const CLE = 'github_pat_essai';

/** @param {string} depot Dépôt Git sans copie de travail. */
export function fauxGitHub(depot) {
  const git = (args, options = {}) => execFileSync('git', ['-C', depot, ...args], { encoding: 'utf8', maxBuffer: 1e8, ...options }).trim();
  const sha = (ref) => git(['rev-parse', ref]);

  const lireArbre = (arbre) => git(['ls-tree', '-r', '-z', arbre]).split('\0').filter(Boolean).map((ligne) => {
    const [infos, path] = ligne.split('\t');
    const [mode, type, s] = infos.split(' ');
    return { path, mode, type, sha: s };
  });
  const ecrireArbre = ({ base_tree, tree }) => {
    const env = { ...process.env, GIT_INDEX_FILE: join(depot, `index-${Math.random()}`) };
    git(['read-tree', base_tree], { env });
    for (const f of tree) {
      if (f.sha === null) git(['rm', '--cached', '-q', f.path], { env });
      else git(['update-index', '--add', '--cacheinfo', `${f.mode},${f.sha},${f.path}`], { env });
    }
    const s = git(['write-tree'], { env });
    rmSync(env.GIT_INDEX_FILE);
    return s;
  };

  /** Chaque règle : méthode, adresse, réponse [code, contenu]. */
  const regles = [
    ['GET', /^$/, () => [200, { permissions: { push: true } }]],
    ['GET', /^\/actions\/runs/, () => [200, { workflow_runs: [{ status: 'completed', conclusion: 'success', head_sha: sha('main'), html_url: 'https://github.com/essai' }] }]],
    ['GET', /^\/git\/ref\/heads\/(main|production)$/, (m) => [200, { object: { sha: sha(m[1]) } }]],
    ['GET', /^\/git\/trees\/(\w+)\?recursive=1$/, (m) => [200, { tree: lireArbre(m[1]) }]],
    ['GET', /^\/git\/blobs\/(\w+)$/, (m) => [200, { content: execFileSync('git', ['-C', depot, 'cat-file', 'blob', m[1]], { maxBuffer: 1e8 }).toString('base64') }]],
    ['GET', /^\/git\/commits\/(\w+)$/, (m) => [200, { tree: { sha: sha(`${m[1]}^{tree}`) } }]],
    ['POST', /^\/git\/blobs$/, (_, j) => [201, { sha: git(['hash-object', '-w', '--stdin'], { input: Buffer.from(j.content, 'base64') }) }]],
    ['POST', /^\/git\/trees$/, (_, j) => [201, { sha: ecrireArbre(j) }]],
    ['POST', /^\/git\/commits$/, (_, j) => [201, { sha: git(['commit-tree', j.tree, ...j.parents.flatMap((p) => ['-p', p]), '-m', j.message]) }]],
    ['PATCH', /^\/git\/refs\/heads\/main$/, (_, j) => {
      // Comme GitHub : refuse d'écraser un enregistrement arrivé entre-temps.
      if (git(['merge-base', 'main', j.sha]) !== sha('main')) return [422, { message: 'Update is not a fast forward' }];
      git(['update-ref', 'refs/heads/main', j.sha]);
      return [200, {}];
    }],
  ];

  return createServer((req, res) => {
    const morceaux = [];
    req.on('data', (d) => morceaux.push(d)).on('end', () => {
      let [code, contenu] = [404, { message: 'Not Found' }];
      try {
        if (req.headers.authorization !== `Bearer ${CLE}`) [code, contenu] = [401, { message: 'Bad credentials' }];
        else {
          const chemin = req.url.slice(RACINE.length);
          const envoi = morceaux.length ? JSON.parse(Buffer.concat(morceaux).toString()) : null;
          for (const [methode, motif, agir] of regles) {
            const m = req.method === methode && chemin.match(motif);
            if (m) { [code, contenu] = agir(m, envoi); break; }
          }
        }
      } catch (e) {
        [code, contenu] = [500, { message: String(e) }];
      }
      res.writeHead(code, { 'content-type': 'application/json' }).end(JSON.stringify(contenu));
    });
  });
}
