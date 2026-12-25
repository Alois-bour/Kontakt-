// Essai immersif : la visite en 3D s'ouvre, et l'accueil habituel reste là pour les autres.
import assert from 'node:assert/strict';
import { after, before, test } from 'node:test';
import { monterBanc } from './banc.mjs';
import { deborde, nouvellePage, ouvrirNavigateur } from './navigateur.mjs';

const erreurs = [];
let banc, navigateur;
// Rendu logiciel : les machines de contrôle n'ont pas de carte graphique.
before(async () => { banc = await monterBanc(); navigateur = await ouvrirNavigateur({ args: ['--use-angle=swiftshader', '--enable-unsafe-swiftshader', '--ignore-gpu-blocklist'] }); });
after(async () => { await navigateur?.close(); banc?.fermer(); });

const ouvrir = async (chemin, options = {}) => {
  const contexte = await navigateur.newContext({ viewport: { width: 390, height: 700 }, reducedMotion: 'no-preference', ...options });
  // Sans carte graphique, la page refuserait la 3D : on lève cette limite pour vérifier les autres.
  await contexte.addInitScript(() => { const g = HTMLCanvasElement.prototype.getContext; HTMLCanvasElement.prototype.getContext = function (t) { return g.call(this, t); }; });
  const page = await nouvellePage(contexte, erreurs);
  await page.goto(banc.origine + chemin);
  return page;
};

test('la visite s’affiche, avec un seul grand titre et sans débordement', { timeout: 60000 }, async () => {
  const page = await ouvrir('/?visite', { viewport: { width: 320, height: 480 } });
  await page.waitForSelector('.visite.prete', { timeout: 40000 });
  assert.equal(await page.locator('h1').count(), 1);
  assert.ok(await deborde(page) <= 0);
  assert.equal(await page.locator('#place form[action="/devis/"]').count(), 1);
  // Chaque étape du plan mène à un chapitre présent.
  for (const h of await page.locator('.plan a').evaluateAll((l) => l.map((a) => a.getAttribute('href')))) assert.equal(await page.locator(h).count(), 1, h);
  await page.context().close();
});

test('à la demande, la visite s’ouvre malgré les animations réduites', async () => {
  const page = await ouvrir('/?visite', { reducedMotion: 'reduce' });
  assert.equal(await page.locator('.visite').count(), 1);
  await page.context().close();
});

for (const [cas, chemin, options] of [
  ['animations réduites', '/', { reducedMotion: 'reduce' }],
  ['version simple', '/?simple', {}],
  ['sans JavaScript', '/?visite', { javaScriptEnabled: false }],
]) test(`${cas} : l’accueil habituel reste en place`, async () => {
  const page = await ouvrir(chemin, options);
  assert.equal(await page.locator('.visite').count(), 0);
  assert.ok(await page.locator('.kc h1').isVisible());
  await page.context().close();
});

test('aucune erreur JavaScript', () => assert.deepEqual(erreurs, []));
