// L'administration : accès, articles, réalisations et demandes de devis, dans un vrai navigateur.
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { after, before, test } from 'node:test';
import { demande, envoyer, monterBanc, MOT_DE_PASSE } from './banc.mjs';
import { deborde, nouvellePage, ouvrirNavigateur } from './navigateur.mjs';

const LISTE = 'src/content/realisations.json';
const erreurs = [];
let banc, navigateur, contexte, page;
/** Les essais partent des contenus du moment, que Kontaktcom modifie librement : ne jamais supposer un article ou un client précis. */
let articles;
const aller = (suite = '') => page.goto(`${banc.origine}/gestion/${suite}`);
const publier = () => Promise.all([page.waitForURL(/page=(articles|realisations)$/), page.click('.actions [value=publier]')]);
const refuser = async () => { await page.click('.actions [value=publier]'); await page.waitForSelector('.alerte'); };
const clients = () => JSON.parse(banc.lire(LISTE));
const sites = () => clients().filter((r) => ['site', 'vente'].includes(r.type) && !r.masquee);
const indice = (type) => clients().findIndex((r) => (type === 'site' ? ['site', 'vente'] : [type]).includes(r.type) && !r.masquee);
const choisir = (type) => page.click(`.quatre label:has([value=${type}])`);

before(async () => {
  banc = await monterBanc();
  articles = banc.fichiers().filter((f) => f.startsWith('src/content/conseils/')).map((f) => f.slice(21, -3));
  assert.ok(articles.length, 'il faut au moins un article publié');
  navigateur = await ouvrirNavigateur();
  contexte = await navigateur.newContext({ viewport: { width: 1366, height: 850 }, locale: 'fr-FR' });
  contexte.setDefaultTimeout(6000);
  page = await nouvellePage(contexte, erreurs);
  page.on('dialog', (d) => d.accept());
});
after(async () => { await navigateur?.close(); banc?.fermer(); });

test('sans connexion, rien n’est montré ni enregistré', async () => {
  for (const u of ['', '?page=articles', `?page=article&nom=${articles[0]}`, '?page=realisations', '?page=demandes', '?page=export', '?page=reglages']) {
    const texte = await (await fetch(`${banc.origine}/gestion/${u}`)).text();
    assert.match(texte, /Mot de passe/, u);
    assert.doesNotMatch(texte, /Se déconnecter|Tous les articles/, u);
  }
  const envoi = await fetch(`${banc.origine}/gestion/?page=article`, { method: 'POST', body: new URLSearchParams({ titre: 'x', faire: 'publier' }) });
  assert.equal(envoi.status, 403);
  for (const f of ['cadre', 'modele', 'installer']) assert.equal((await fetch(`${banc.origine}/gestion/${f}.php`)).status, 404, f);
  for (const f of ['acces', 'depot', 'contenus', 'demandes', 'vues']) assert.equal(await (await fetch(`${banc.origine}/gestion/${f}.php`)).text(), '', f);
});

test('connexion : un mauvais mot de passe est refusé, le bon ouvre l’accueil', async () => {
  await aller();
  await page.fill('#mot_de_passe', 'mauvais');
  await page.click('.bouton');
  await page.waitForSelector('#mot_de_passe');
  assert.equal(await page.locator('.accueil').count(), 0);
  await page.fill('#mot_de_passe', MOT_DE_PASSE);
  await page.click('.bouton');
  await page.waitForSelector('.accueil');
});

test('un envoi sans jeton est refusé, même connecté', async () => {
  const avant = banc.git('rev-parse', 'main');
  for (const [u, champs] of [['?page=article', { titre: 'Pirate', faire: 'brouillon' }], ['?page=realisations', { jeton: 'faux', n: '0', faire: 'descendre' }]]) {
    assert.equal((await contexte.request.post(`${banc.origine}/gestion/${u}`, { form: champs })).status(), 403);
  }
  assert.equal(banc.git('rev-parse', 'main'), avant);
});

test('ouvrir et publier un article sans rien changer ne modifie pas son fichier', async () => {
  const avant = banc.git('rev-parse', 'main');
  for (const nom of articles) { await aller(`?page=article&nom=${nom}`); await publier(); }
  assert.equal(banc.git('diff', avant, 'main'), '');
});

test('un article incomplet ou dangereux est refusé, et le texte reste', async () => {
  const avant = banc.git('rev-parse', 'main');
  await aller(`?page=article&nom=${articles[0]}`);
  if (await page.isHidden('#corps')) await page.click('[data-brut]');
  const corps = await page.inputValue('#corps');
  for (const ajout of ['<script>alert(1)</script>', '[lien](/page-absente/)', '[À COMPLÉTER : prix]']) {
    if (await page.isHidden('#corps')) await page.click('[data-brut]');
    await page.fill('#corps', `${corps}\n\n${ajout}`);
    await refuser();
    assert.ok((await page.inputValue('#corps')).endsWith(ajout), ajout);
  }
  await page.fill('#titre', '');
  await refuser();
  assert.equal(banc.git('rev-parse', 'main'), avant);
  await page.evaluate(() => localStorage.clear());
});

test('un brouillon reste hors du site', async () => {
  await aller('?page=article');
  await page.fill('#titre', 'Une idée d’article');
  await Promise.all([page.waitForURL(/page=articles$/), page.click('.actions [value=brouillon]')]);
  assert.ok(banc.fichiers().includes('src/content/brouillons/une-idee-d-article.md'));
  assert.ok(!banc.fichiers().includes('src/content/conseils/une-idee-d-article.md'));
});

test('deux personnes modifient le même article : rien n’est écrasé', async () => {
  const fichier = `src/content/conseils/${articles[0]}.md`;
  await aller(`?page=article&nom=${articles[0]}`);
  const autre = await nouvellePage(contexte, erreurs);
  autre.on('dialog', (d) => d.accept());
  await autre.goto(page.url());
  await autre.fill('#resume', 'Changé ailleurs.');
  await Promise.all([autre.waitForURL(/page=articles$/), autre.click('.actions [value=publier]')]);
  await autre.close();
  await page.fill('#resume', 'Mon texte.');
  await refuser();
  assert.match(await page.innerText('.alerte'), /modifié ailleurs/);
  assert.equal(await page.inputValue('#resume'), 'Mon texte.');
  assert.match(banc.lire(fichier), /Changé ailleurs/);
  await page.evaluate(() => localStorage.clear());
});

test('réalisations : enregistrer sans rien changer ne modifie rien', async () => {
  const avant = banc.lire(LISTE);
  for (let n = 0; n < clients().length; n++) { await aller(`?page=realisation&n=${n}`); await publier(); }
  assert.equal(banc.lire(LISTE), avant);
});

test('réalisations : la fiche s’adapte au type, et changer de type ne perd rien', async (t) => {
  if (sites().length < 2) return t.skip('un seul site : son type ne peut pas changer');
  const n = indice('site');
  const depart = clients()[n];
  await aller(`?page=realisation&n=${n}`);
  assert.ok(await page.isVisible('#url'));
  await choisir('logiciel');
  assert.ok(await page.isHidden('#url'));
  assert.ok(await page.isVisible('#prestation'));
  await publier();
  assert.equal(clients()[n].type, 'logiciel');
  await aller(`?page=realisation&n=${n}`);
  await choisir(depart.type);
  await publier();
  assert.deepEqual(clients()[n], depart);
});

test('réalisations : masquer un projet le garde dans l’administration', async (t) => {
  if (sites().length < 2) return t.skip('un seul site affiché');
  const n = indice('site');
  const depart = clients()[n];
  await aller(`?page=realisation&n=${n}`);
  await page.locator('#affichee').uncheck({ force: true });
  await publier();
  assert.deepEqual(clients()[n], { ...depart, masquee: true });
  assert.match(await page.innerText(`.galerie li[data-n="${n}"]`), /Masqué/);
  await aller(`?page=realisation&n=${n}`);
  assert.equal(await page.isChecked('#affichee'), false);
  await page.locator('#affichee').check({ force: true });
  await publier();
  assert.deepEqual(clients()[n], depart);
});

test('réalisations : l’interrupteur affiche ou masque la page', async () => {
  const etat = () => JSON.parse(banc.lire('src/content/affichage.json')).pageRealisations;
  const depart = etat();
  for (const attendu of [!depart, depart]) {
    await aller('?page=realisations');
    const bouton = page.getByRole('switch', { name: /Afficher la page Réalisations/ });
    assert.equal(await bouton.getAttribute('aria-checked'), String(!attendu));
    await bouton.click();
    await page.waitForSelector(`.interrupteur[aria-checked="${attendu}"]`);
    assert.equal(etat(), attendu);
  }
});

test('réalisations : ajouter une application demande un nom et une phrase', async () => {
  await aller('?page=realisation');
  await choisir('logiciel');
  await refuser();
  assert.equal(await page.locator('.erreur:visible').count(), 2);
  await page.fill('#nom', 'Client d’essai');
  await page.fill('#prestation', 'Un outil d’essai.');
  await publier();
  assert.deepEqual(clients().at(-1), { nom: 'Client d’essai', type: 'logiciel', prestation: 'Un outil d’essai.' });
});

test('réalisations : une fausse image et une adresse dangereuse sont refusées', async () => {
  await aller('?page=realisation');
  await page.fill('#nom', '<b>Pirate</b>');
  await page.fill('#url', 'javascript:alert(1)');
  await page.setInputFiles('#capture', { name: 'x.png', mimeType: 'image/png', buffer: Buffer.from('<?php echo 1;') });
  await refuser();
  assert.match(await page.innerText('#e-capture'), /JPG/);
  assert.match(await page.innerText('#e-url'), /https/);
  assert.equal(await page.locator('h1 b').count(), 0);
});

test('réalisations : il reste toujours un site, sinon la publication échouerait', async () => {
  while (sites().length > 1) {
    await aller(`?page=realisation&n=${indice('site')}`);
    await choisir('autre');
    await publier();
  }
  await aller(`?page=realisation&n=${indice('site')}`);
  await choisir('autre');
  await refuser();
  assert.ok(await page.isVisible('#e-type'));
  await aller(`?page=realisation&n=${indice('site')}`);
  await page.locator('#affichee').uncheck({ force: true });
  await refuser();
  assert.ok(await page.isVisible('#e-affichee'));
  await aller(`?page=realisation&n=${indice('site')}`);
  await page.click('.fin summary');
  await page.click('.fin button');
  await page.waitForSelector('text=au moins un site');
  assert.ok(indice('site') >= 0);
});

test('demandes : notes, état et recherche', async () => {
  await envoyer(banc, demande({ nom: 'Anne <i>Exemple</i>', structure: 'Menuiserie d’essai' }));
  const { reference } = banc.fiches()[0];
  const fiche = () => banc.fiches().find((f) => f.reference === reference);
  const enregistre = () => page.waitForFunction(() => document.querySelector('.sauvegarde')?.textContent === 'Enregistré');
  await aller(`?page=demande&ref=${reference}`);
  assert.equal(await page.locator('.volet h2 i').count(), 0, 'le HTML du visiteur est neutralisé');
  await page.fill('#notes', 'Appelée mardi.');
  await enregistre();
  assert.equal(fiche().notes, 'Appelée mardi.');
  await page.click('.segments span:has-text("Devis envoyé")');
  await page.waitForSelector(`[data-colonne=devis-envoye] [data-ref=${reference}]`);
  await enregistre();
  assert.equal(fiche().etat, 'devis-envoye');

  // Réseau coupé : la note reste à l'écran, puis part.
  await contexte.setOffline(true);
  await page.fill('#notes', 'Écrit sans réseau.');
  await page.waitForSelector('.avis:has-text("Pas de connexion")');
  assert.equal(fiche().notes, 'Appelée mardi.');
  await contexte.setOffline(false);
  await page.click('.avis button');
  await enregistre();
  assert.equal(fiche().notes, 'Écrit sans réseau.');

  await aller('?page=demandes');
  await page.fill('#recherche', 'MENUISERIE');
  assert.equal(await page.locator('.carte:visible').count(), 1);
  await page.fill('#recherche', 'introuvable');
  assert.equal(await page.locator('.carte:visible').count(), 0);
});

test('demandes : une adresse trafiquée ne mène nulle part', async () => {
  for (const ref of ['../../kontaktcom-gestion', 'KC-aaaaaaaaaa', 'KC-AAAAAAAAAA%0A']) {
    assert.equal((await contexte.request.get(`${banc.origine}/gestion/?page=demande&ref=${ref}`)).status(), 404, ref);
  }
  const texte = await (await contexte.request.get(`${banc.origine}/gestion/?page=article&nom=../../../CLAUDE`)).text();
  assert.doesNotMatch(texte, /Règle absolue/);
});

test('aucun défilement horizontal, du téléphone à l’ordinateur', async () => {
  for (const width of [320, 390, 768, 1366]) {
    await page.setViewportSize({ width, height: 844 });
    for (const u of ['', '?page=demandes', '?page=articles', `?page=article&nom=${articles[0]}`, '?page=realisations', '?page=realisation&n=0', '?page=reglages']) {
      await aller(u);
      assert.ok(await deborde(page) <= 0, `${width} px, ${u || 'accueil'}`);
    }
  }
});

test('le mot de passe et la clé ne sont écrits nulle part en clair', () => {
  const reglages = readFileSync(banc.chemin('kontaktcom-gestion.php'), 'utf8');
  assert.ok(!reglages.includes(MOT_DE_PASSE));
  assert.ok(!banc.fichiers().some((f) => f.includes('kontaktcom-gestion.php')));
});

test('ni erreur PHP, ni erreur JavaScript', () => {
  assert.deepEqual(banc.incidents(), []);
  assert.deepEqual(erreurs, []);
});
