// Le formulaire de devis, côté serveur : c'est la page la plus importante du site.
import assert from 'node:assert/strict';
import { existsSync, readFileSync, statSync, unlinkSync, writeFileSync } from 'node:fs';
import { after, before, beforeEach, test } from 'node:test';
import { demande, envoyer, monterBanc } from './banc.mjs';

let banc;
before(async () => { banc = await monterBanc(); });
after(() => banc?.fermer());
beforeEach(() => { banc.viderMails(); banc.remettreLimites(); });

const depuis = (ip) => ({ 'x-essai-adresse': ip });

test('une demande valable part à l’agence, au client, et crée une fiche', async () => {
  const avant = banc.fiches().length;
  const r = await envoyer(banc, demande({ besoin: 'Vendre mes bijoux.\n<img src=x onerror=alert(1)>' }));
  assert.equal(r.code, 200);
  const mails = banc.mails();
  assert.deepEqual(mails.map((m) => m.a).sort(), ['agence@exemple.fr', 'claire@exemple.fr']);
  const [agence, client] = ['agence@exemple.fr', 'claire@exemple.fr'].map((a) => mails.find((m) => m.a === a).texte);
  assert.match(agence, /Vendre mes bijoux/);
  assert.match(agence, /&lt;img src=x/, 'le HTML du visiteur est neutralisé');
  assert.match(agence, /gestion\/\?page=demande&ref=KC-/);
  assert.doesNotMatch(client, /Vendre mes bijoux|gestion/, 'le client ne reçoit ni le texte saisi ni le lien de la fiche');
  assert.equal(banc.fiches().length, avant + 1);
});

test('la confirmation ne s’affiche qu’une fois', async () => {
  const { recu } = await envoyer(banc, demande());
  const ouvrir = () => fetch(`${banc.origine}/devis/confirmation/?recu=${recu}`, { redirect: 'manual' });
  const premiere = await ouvrir();
  assert.equal(premiere.status, 200);
  assert.match(await premiere.text(), /KC-[A-F0-9]{10}/);
  assert.equal((await ouvrir()).status, 303);
});

test('sans JavaScript, la demande passe avec un avertissement', async () => {
  const { duree, ...champs } = demande();
  const r = await fetch(`${banc.origine}/devis.php`, { method: 'POST', body: new URLSearchParams(champs), redirect: 'manual' });
  assert.equal(r.status, 303);
  assert.match(r.headers.get('location'), /^\/devis\/confirmation\/\?recu=/);
  assert.match(banc.mails().map((m) => m.texte).join(), /sans JavaScript/);
});

test('les envois anormaux sont refusés, sans e-mail', async () => {
  const cas = [
    ['champ piège', demande({ site_perso: 'x' }), {}, 400],
    ['trop rapide', demande({ duree: '800' }), {}, 400],
    ['e-mail invalide', demande({ email: 'pas une adresse' }), {}, 422],
    ['besoin vide', demande({ besoin: '  ' }), {}, 422],
    ['projet inconnu', demande({ projet: 'pirate' }), {}, 422],
    ['autre site', demande(), { origin: 'https://exemple.com' }, 403],
  ];
  for (const [nom, champs, entetes, code] of cas) assert.equal((await envoyer(banc, champs, entetes)).code, code, nom);
  assert.equal((await fetch(`${banc.origine}/devis.php`)).status, 405);
  assert.equal(banc.mails().length, 0);
});

test('tous les choix du formulaire sont acceptés par le serveur', async () => {
  const page = readFileSync(banc.chemin('public_html/devis/index.html'), 'utf8');
  const choix = [...page.matchAll(/<input[^>]*name="projet"[^>]*>/g)].map((m) => m[0].match(/value="([^"]+)"/)[1]);
  assert.ok(choix.length >= 5);
  for (const projet of choix) {
    banc.remettreLimites();
    assert.equal((await envoyer(banc, demande({ projet }))).code, 200, projet);
  }
});

test('un retour à la ligne ne peut pas ajouter de destinataire', async () => {
  assert.equal((await envoyer(banc, demande({ nom: 'Claire\r\nBcc: pirate@exemple.com' }))).code, 200);
  assert.ok(!banc.mails().some((m) => /pirate/.test(m.a)));
  assert.equal((await envoyer(banc, demande({ email: 'a@exemple.fr\r\nBcc: pirate@exemple.com' }))).code, 422);
});

test('e-mail en panne : le client le sait, et aucune fiche ne reste', async () => {
  const avant = banc.fiches().length;
  writeFileSync(banc.chemin('panne'), '');
  try {
    assert.equal((await envoyer(banc, demande())).code, 500);
  } finally {
    unlinkSync(banc.chemin('panne'));
  }
  assert.equal(banc.fiches().length, avant);
});

test('un visiteur est arrêté après 5 demandes, les autres passent', async () => {
  for (let i = 1; i <= 5; i++) assert.equal((await envoyer(banc, demande(), depuis('203.0.113.7'))).code, 200, `demande ${i}`);
  const refus = await envoyer(banc, demande(), depuis('203.0.113.7'));
  assert.equal(refus.code, 400);
  assert.equal(refus.consigne, true);
  assert.match(refus.message, /déjà envoyé plusieurs demandes.*contact@kontaktcom\.fr/);
  assert.equal((await envoyer(banc, demande(), depuis('198.51.100.20'))).code, 200);
  assert.equal(banc.mails().filter((m) => m.a === 'claire@exemple.fr').length, 4, '3 accusés pour le premier visiteur, 1 pour le second');
});

test('un visiteur bloqué n’use pas la limite commune', async () => {
  for (let i = 0; i < 80; i++) await envoyer(banc, demande(), depuis('203.0.113.7'));
  assert.equal(JSON.parse(readFileSync(banc.registre(), 'utf8')).total, 5);
  assert.equal((await envoyer(banc, demande(), depuis('198.51.100.20'))).code, 200);
});

test('IPv6 : changer d’adresse sur le même accès ne suffit pas', async () => {
  for (let i = 1; i <= 5; i++) await envoyer(banc, demande(), depuis(`2a01:e0a:1:2::${i}`));
  assert.equal((await envoyer(banc, demande(), depuis('2a01:e0a:1:2:ffff::9'))).code, 400);
  assert.equal((await envoyer(banc, demande(), depuis('2a01:e0a:1:3::1'))).code, 200);
});

test('adresse interne : personne n’est bloqué à la place des autres', async () => {
  for (let i = 1; i <= 8; i++) assert.equal((await envoyer(banc, demande(), depuis('10.0.0.1'))).code, 200, `demande ${i}`);
});

test('la limite commune arrête une vague venue de partout', async () => {
  await envoyer(banc, demande(), depuis('203.0.113.1'));
  const f = banc.registre();
  writeFileSync(f, JSON.stringify({ ...JSON.parse(readFileSync(f, 'utf8')), total: 60 }));
  assert.match((await envoyer(banc, demande(), depuis('203.0.113.2'))).message, /Trop de demandes/);
});

test('le registre ne garde aucune adresse et s’efface à l’heure suivante', async () => {
  for (let i = 0; i < 5; i++) await envoyer(banc, demande(), depuis('203.0.113.7'));
  const f = banc.registre();
  const texte = readFileSync(f, 'utf8');
  assert.doesNotMatch(texte, /203\.0\.113|claire|Claire/);
  assert.equal(statSync(f).mode & 0o077, 0, 'illisible pour les autres comptes');
  const ancien = JSON.parse(texte);
  writeFileSync(f, JSON.stringify({ ...ancien, heure: '2020010100' }));
  assert.equal((await envoyer(banc, demande(), depuis('203.0.113.7'))).code, 200);
  const neuf = JSON.parse(readFileSync(f, 'utf8'));
  assert.equal(neuf.total, 1);
  assert.notEqual(neuf.sel, ancien.sel);
  assert.ok(Object.keys(ancien.visiteurs).every((v) => !(v in neuf.visiteurs)));
});

test('registre abîmé : la demande du client passe', async () => {
  await envoyer(banc, demande());
  writeFileSync(banc.registre(), 'abîmé');
  assert.equal((await envoyer(banc, demande())).code, 200);
  assert.ok(existsSync(banc.registre()));
});

test('PHP n’a signalé aucune erreur', () => assert.deepEqual(banc.incidents(), []));
