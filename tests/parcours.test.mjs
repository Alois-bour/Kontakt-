// Le site vu par un visiteur : le devis de bout en bout, puis chaque page.
import assert from 'node:assert/strict';
import { readdirSync } from 'node:fs';
import { after, before, test } from 'node:test';
import { monterBanc } from './banc.mjs';
import { deborde, nouvellePage, ouvrirNavigateur } from './navigateur.mjs';

const erreurs = [];
let banc, navigateur;
before(async () => { banc = await monterBanc(); navigateur = await ouvrirNavigateur(); });
after(async () => { await navigateur?.close(); banc?.fermer(); });

const visiteur = async (options = {}) => {
  const contexte = await navigateur.newContext({ viewport: { width: 390, height: 844 }, locale: 'fr-FR', reducedMotion: 'reduce', ...options });
  contexte.setDefaultTimeout(6000);
  return nouvellePage(contexte, erreurs);
};
const remplir = async (page) => {
  await page.goto(`${banc.origine}/devis/`);
  await page.locator('[name=projet]').first().check({ force: true });
  await page.selectOption('[name=profil]', { index: 1 });
  await page.click('button.suivant');
  await page.fill('[name=besoin]', 'Un site pour mon atelier.');
  await page.click('button.suivant');
  await page.fill('[name=nom]', 'Claire Exemple');
  await page.fill('[name=email]', 'claire@exemple.fr');
};

test('devis : trois étapes, puis la confirmation', async () => {
  const page = await visiteur();
  await remplir(page);
  await page.waitForTimeout(3100); // En dessous de trois secondes, le serveur croit à un robot.
  await page.click('button.envoyer');
  await page.waitForURL('**/devis/confirmation/**');
  assert.match(await page.innerText('main'), /KC-[A-F0-9]{10}/);
  assert.equal(banc.mails().length, 2);
  await page.context().close();
});

test('devis : une étape incomplète ne passe pas, et l’erreur est expliquée', async () => {
  const page = await visiteur();
  await page.goto(`${banc.origine}/devis/`);
  await page.click('button.suivant');
  assert.ok(await page.locator('.erreur:not(:empty)').count() > 0);
  assert.ok(await page.isHidden('[name=besoin]'));
  await page.context().close();
});

test('devis : un envoi qui échoue se voit, et la saisie reste', async () => {
  const page = await visiteur();
  await page.route('**/devis.php', (r) => r.abort());
  await remplir(page);
  await page.click('button.envoyer');
  await page.waitForSelector('.statut.echec');
  assert.equal(await page.getAttribute('.statut a', 'href'), 'mailto:contact@kontaktcom.fr');
  assert.equal(await page.inputValue('[name=email]'), 'claire@exemple.fr');
  assert.ok(await page.isEnabled('button.envoyer'));
  await page.context().close();
});

test('devis : tout le formulaire est là sans JavaScript', async () => {
  const page = await visiteur({ javaScriptEnabled: false });
  await page.goto(`${banc.origine}/devis/`);
  for (const nom of ['besoin', 'nom', 'email']) assert.ok(await page.isVisible(`[name=${nom}]`), nom);
  assert.ok(await page.isVisible('button.envoyer'));
  await page.context().close();
});

test('chaque page : un seul grand titre, aucun débordement, aucune image cassée', async () => {
  const pages = readdirSync(banc.chemin('public_html'), { recursive: true }).filter((f) => f.endsWith('.html')).map((f) => f.replace(/index\.html$/, ''));
  assert.ok(pages.length > 10);
  await Promise.all([320, 390, 768, 1440].map(async (width) => {
    const page = await visiteur({ viewport: { width, height: 900 } });
    for (const p of pages) {
      await page.goto(`${banc.origine}/${p}`);
      assert.ok(await deborde(page) <= 0, `${width} px, /${p}`);
      if (width !== 1440) continue;
      assert.equal(await page.locator('h1').count(), 1, `/${p}`);
      const cassees = await page.evaluate(async () => {
        const images = [...document.images];
        images.forEach((i) => { i.loading = 'eager'; });
        await Promise.all(images.map((i) => i.decode().catch(() => {})));
        return images.filter((i) => i.src && !i.naturalWidth).map((i) => i.src);
      });
      assert.deepEqual(cassees, [], `/${p}`);
    }
    await page.context().close();
  }));
});

test('portfolio : filtrer, sélectionner et retrouver une réalisation par son ancre', async () => {
  const page = await visiteur({ viewport: { width: 1440, height: 900 } });
  await page.goto(`${banc.origine}/realisations/`);
  await page.waitForSelector('[data-active]');
  const projets = page.locator('[data-projet]:visible');
  assert.equal(await projets.count(), 1);
  const cibles = page.locator('.index a');
  if (await cibles.count() > 1) {
    const cible = cibles.nth(1);
    const id = await cible.getAttribute('data-choix');
    await cible.hover();
    assert.equal(await projets.getAttribute('id'), id);
    await cible.focus();
    await page.keyboard.press('Enter');
    // L'adresse change un instant après la touche : l'attendre, sinon l'essai échoue au hasard.
    await page.waitForURL((u) => u.hash === '#' + id);
    await page.reload();
    await page.waitForSelector('[data-active]');
    assert.equal(await projets.getAttribute('id'), id);
  }
  const filtre = page.locator('[data-filtre=sites]');
  // Sans autre type de projet affiché, il n'y a pas de filtre.
  if (await filtre.count()) await filtre.click();
  assert.equal(await projets.getAttribute('data-famille'), 'sites');
  assert.equal(await page.locator('.index li[data-famille=logiciels]:visible').count(), 0);
  await page.context().close();
});

test('portfolio : la première capture se voit dès l’arrivée, et rien ne s’étire en filtrant', async () => {
  for (const [width, height] of [[1440, 900], [390, 844]]) {
    const page = await visiteur({ viewport: { width, height } });
    await page.goto(`${banc.origine}/realisations/`);
    await page.waitForSelector('[data-active]');
    const cadre = await page.locator('[data-projet]:visible .visuel').first().boundingBox();
    assert.ok(cadre.y + cadre.height * 0.75 < height, `${width} px : la capture finit à ${Math.round(cadre.y + cadre.height)} px`);
    for (const filtre of await page.locator('[data-filtre]').all()) {
      await filtre.click();
      assert.equal(await page.locator('[data-projet]:visible img:visible').count(), 1);
      for (const m of await page.locator('.miniature:visible').all()) assert.ok((await m.boundingBox()).width < 160);
    }
    await page.context().close();
  }
});

test('portfolio : sur mobile et sans JavaScript, les projets restent accessibles', async () => {
  const page = await visiteur({ hasTouch: true });
  await page.goto(`${banc.origine}/realisations/`);
  await page.waitForSelector('[data-active]');
  const premier = page.locator('.pellicule a').first();
  await premier.tap();
  assert.equal(await page.locator('[data-projet]:visible').getAttribute('id'), await premier.getAttribute('data-choix'));
  await page.context().close();
  const statique = await visiteur({ javaScriptEnabled: false });
  await statique.goto(`${banc.origine}/realisations/`);
  assert.equal(await statique.locator('[data-projet]:visible').count(), await statique.locator('.index a').count());
  await statique.context().close();
});

test('aucune erreur JavaScript ni PHP', () => {
  assert.deepEqual(erreurs, []);
  assert.deepEqual(banc.incidents(), []);
});
