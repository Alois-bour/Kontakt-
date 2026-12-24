<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/recu-devis.php';

header('Cache-Control: private, no-store, max-age=0');
header('X-Robots-Tag: noindex');
header('Referrer-Policy: no-referrer');
$reference = ($_SERVER['REQUEST_METHOD'] ?? '') === 'GET' ? ouvrirRecu($_GET['recu'] ?? null) : null;
if ($reference === null) {
    header('Location: /devis/', true, 303);
    exit;
}
?>
<!DOCTYPE html><html lang="fr" data-astro-cid-hkbrpulz><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Demande envoyée | Kontaktcom</title><meta name="description" content="Votre demande de devis a bien été envoyée à Kontaktcom."><meta name="theme-color" content="#080808"><link rel="icon" href="/favicon.svg" type="image/svg+xml"><link rel="apple-touch-icon" href="/apple-touch-icon.png"><link rel="preload" href="/_astro/instrument-sans-latin-wght-normal.BbzFLZTg.woff2" as="font" type="font/woff2" crossorigin><meta property="og:type" content="website"><meta property="og:locale" content="fr_FR"><meta property="og:site_name" content="Kontaktcom"><meta property="og:title" content="Demande envoyée | Kontaktcom"><meta property="og:description" content="Votre demande de devis a bien été envoyée à Kontaktcom."><meta name="robots" content="noindex"><link rel="sitemap" href="/sitemap-index.xml"><meta property="og:url" content="https://kontaktcom.fr/devis/confirmation/"><meta property="og:image" content="https://kontaktcom.fr/og.jpg"><meta property="og:image:width" content="1200"><meta property="og:image:height" content="630"><meta property="og:image:alt" content="Kontaktcom, agence digitale à Nancy : boutiques et tours de verre au crépuscule"><meta name="twitter:card" content="summary_large_image"><script>
      // Vers un univers, son quartier entre en scène derrière une lame.
      addEventListener('pageswap', (e) => { if (e.viewTransition) document.documentElement.classList.add('passage'); });
      addEventListener('pagereveal', (e) => {
        if (!e.viewTransition) return;
        const c = document.documentElement.classList;
        const sens = { '/pme/': 'vers-tours', '/petites-entreprises/': 'vers-rue' }[location.pathname] ?? 'simple';
        c.add('passage', sens);
        e.viewTransition.finished.finally(() => c.remove('passage', sens));
      });
    </script><script type="speculationrules">{"prefetch":[{"where":{"and":[{"href_matches":"/*"},{"not":{"href_matches":"/*.php"}}]},"eagerness":"moderate"}]}</script><meta name="referrer" content="strict-origin"><script>
  // Appelée aussi par RefusMesure.astro quand le visiteur accepte à nouveau.
  window.mesurer = () => {
    const refuse = () => /(^|; )refus-mesure=1/.test(document.cookie);
    if (location.hostname !== 'kontaktcom.fr' || window._paq || refuse()) return;
    const sansParametres = (adresse) => adresse.split(/[?#]/)[0];
    window._paq = [
      ['disableCookies'],
      ['disableBrowserFeatureDetection'],
      // En POST, la protection de l'hébergeur déposerait un cookie : tout passe en GET.
      ['disableAlwaysUseSendBeacon'],
      ['setCustomUrl', sansParametres(location.href)],
      ['setReferrerUrl', sansParametres(document.referrer)],
      ['setTrackerUrl', '/matomo/matomo.php'],
      ['setSiteId', '1'],
      // Le visiteur a pu refuser pendant le chargement de Matomo.
      [function () { if (!refuse()) this.trackPageView(); }],
    ];
    const s = document.createElement('script');
    s.async = true;
    s.src = '/matomo/matomo.js';
    document.head.append(s);
  };
  mesurer();
</script><style>/* instrument-sans-latin-ext-wght-normal */
@font-face {
  font-family: 'Instrument Sans Variable';
  font-style: normal;
  font-display: swap;
  font-weight: 400 700;
  src: url(/_astro/instrument-sans-latin-ext-wght-normal.B5bTHO_g.woff2) format('woff2-variations');
  unicode-range: U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2020,U+20A0-20AB,U+20AD-20C0,U+2113,U+2C60-2C7F,U+A720-A7FF;
}

/* instrument-sans-latin-wght-normal */
@font-face {
  font-family: 'Instrument Sans Variable';
  font-style: normal;
  font-display: swap;
  font-weight: 400 700;
  src: url(/_astro/instrument-sans-latin-wght-normal.BbzFLZTg.woff2) format('woff2-variations');
  unicode-range: U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD;
}:root {
  /* Noir et blanc. Corail électrique pour la signature, les actions et les signaux ponctuels. */
  color-scheme: dark;
  --fond: #0b0b0b;
  --surface: #141414;
  --panneau: #202020;
  --encre: var(--blanc);
  --nuit: var(--kc-nuit);
  --nuit-2: var(--kc-ciel);
  --texte-2: #c4c4c4;
  --texte-nuit: #d8d8d8;
  --filet: #383838;
  --bord-champ: #838383;
  --focus: var(--kc-focus);
  --focus-nuit: var(--kc-focus);
  --accent: var(--kc-rue);
  --erreur: #ff938b;
  --marque: var(--kc-action);
  --blanc: #ffffff;
  --fond-entete: rgb(10 10 10 / 0.98);
  --graisse-logo: 700;
  --serre-logo: -0.055em;
  --ecart-logo: 0.22em;
  --hauteur-logo: 1.12em;
  --capsule: 99px;
  --cible: 44px;
  /* Arrondis : commandes, puis panneaux. Les capsules sont à 99px. */
  --rayon: 0.5rem;
  --rayon-grand: 0.75rem;
  /* Tailles : note, interface, lecture longue, texte appuyé, intertitre, sous-titre, titre de section, titre de page. */
  --t-note: 0.875rem;
  --t-ui: 1rem;
  --t-lecture: 1.125rem;
  --t-appui: 1.1875rem;
  --t-inter: 1.3125rem;
  --t-sous: 1.625rem;
  --t-section: clamp(1.8rem, 1.35rem + 1.7vw, 2.65rem);
  --t-page: clamp(2.3rem, 1.4rem + 2.7vw, 3.75rem);
  /* Hauts de page de nuit : grand titre, puis très grand titre. */
  --t-heros: clamp(2.7rem, 1.2rem + 5.4vw, 6.25rem);
  --t-affiche: clamp(3rem, 1.2rem + 6.9vw, 7.75rem);
  --texte: 'Instrument Sans Variable', system-ui, sans-serif;
  --titres: var(--texte);
  /* Lettres peintes sur les devantures. */
  --enseigne: 'Bricolage Grotesque Variable', system-ui, sans-serif;
  /* Graisses : les titres, et ce qui se clique ou s'étiquette. */
  --graisse: 550;
  --demi: 560;
  --fine: 500;
  /* Approche des titres : elle se resserre avec la taille (−0,012 em à 21 px, −0,03 em à 44 px, −0,038 em à 88 px). */
  --serre: calc(0.045rem - 0.046em);
  /* Mouvement : une courbe, et trois durées. Appui et survol, changement d'état, panneau. */
  --souple: cubic-bezier(0.2, 0.75, 0.2, 1);
  --vite: 0.15s;
  --net: 0.25s;
  --pose: 0.35s;
  --sortie: 0.12s;
  --passage: 0.6s;
  --courbe-passage: cubic-bezier(0.7, 0, 0.15, 1);
  --capture: 0.4s;
  --entete: clamp(4.5rem, 6vw, 5.25rem);
  --gouttiere: clamp(1.25rem, 4.5vw, 4rem);
  /* Largeur commune, gouttières comprises : en-tête, bandeaux, contenus et pied démarrent sur le même bord. */
  --largeur: 90rem;
  --bloc: clamp(4.25rem, 8vw, 7.5rem);
}
/* Identité partagée par les pages et les illustrations. */
:root {
  --kc-titre-page: min(4.8vw, 4.33rem);
  --kc-titre-page-mobile: min(10.6vw, 4.75rem);
  /* Accueil nocturne */
  --kc-ciel: #111111;
  --kc-nuit: #060606;
  --kc-horizon: #030303;
  --kc-action: #ff5a4e;
  --devis-selection: color-mix(in srgb, var(--kc-action) 9%, var(--panneau));
  --kc-survol: #ff7b71;
  --kc-encre: #080808;
  --kc-intro: #dedede;
  --kc-lien: #adadad;
  --kc-bord: #707070;
  --kc-filet: #ffffff36;
  --kc-rue: #eeeeee;
  --kc-verre: #dedede;
  --kc-focus: var(--kc-action);
  --signal: var(--kc-action);
  --menu-actif: var(--kc-action);

  /* Ville SVG */
  --ville-glace: #ffffff;
  --ville-route: #555555;
  --ville-voie: #393939;
  --ville-ombre: #101010;
  --ville-contour: #999999;
  --ville-fenetre: #606060;
  --ville-trame: #686868;
  --ville-arete: #c0c0c0;
  --ville-toit: #383838;
  --ville-ligne: #707070;
  --ville-antenne: #dddddd;
  --ville-ouest-haut: #242424;
  --ville-ouest-bas: #111111;
  --ville-est-haut: #141414;
  --ville-est-bas: #070707;
  --ville-grille: #303030;

  /* Typographie et composition */
  --kc-largeur: calc(var(--largeur) - 2 * var(--gouttiere));
  --kc-titre: min(6.14vw,5.5rem);
  --kc-titre-mobile: min(11.9vw,5.6rem);
  --kc-texte: clamp(1.05rem,1.42vw,1.3rem);
  --kc-bouton: clamp(.94rem,1.2vw,1.08rem);
  --kc-bouton-mobile: clamp(.9375rem,3.55vw,1rem);
  --kc-parcours: clamp(1.2rem,1.9vw,1.75rem);
  --kc-legende: 1.0625rem;
  --kc-legende-mobile: .95rem;
  --kc-serre-liens: -.035em;

  --kc-graisse: 550;
  --kc-fort: 600;
  --kc-ligne: 1.04;
  --kc-ligne-intro: 1.53;
  --kc-bandeau: 7rem;

  /* Mouvement */
  --kc-parallaxe: .65s;
  --kc-entree: .84s;
  --kc-courbe: cubic-bezier(.22,.78,.28,1);
  --kc-trajet: 6s;
  --kc-trajet-min: 4s;
  --kc-trajet-variation: 5s;
  --kc-dephasage: 8s;
  --kc-decalage: 1.5ms;
}

[data-univers='pme'] { --accent: var(--kc-verre); }

/* Les fonds des projets reprennent uniquement la luminosité de la couleur du client. */
.ecran, .rendu {
  --fond-projet: #141414;
}
@supports (color: oklch(from white l 0 0)) {
  .ecran, .rendu { --fond-projet: color-mix(in oklab, oklch(from var(--teinte) l 0 0) 9%, #0b0b0b); }
}

/* Outils de gestion et simulations sur papier. */
.support-clair {
  color-scheme: light;
  --fond: #fff;
  --surface: #f4f4f4;
  --panneau: #fff;
  --encre: var(--kc-encre);
  --texte-2: #535353;
  --filet: #d7d7d7;
  --bord-champ: #737373;
  --focus: #272727;
  --erreur: #982620;
  color: var(--encre);
}
*, *::before, *::after { box-sizing: border-box; }
html { scroll-padding-top: calc(var(--entete) + 1rem); -webkit-text-size-adjust: 100%; }
body {
  margin: 0;
  background: var(--fond);
  color: var(--encre);
  font-family: var(--texte);
  font-size: 1.0625rem;
  line-height: 1.6;
}
h1, h2, h3, p, ul, ol, dl, dd, figure, fieldset { margin: 0; padding: 0; }
ul, ol { list-style: none; }
svg, img { display: block; max-width: 100%; }
h1, h2, h3 { line-height: 1.08; text-wrap: balance; overflow-wrap: break-word; }
h1, h2, h3 { font-family: var(--titres); font-weight: var(--graisse); letter-spacing: var(--serre); }
h1, .slogan { font-size: var(--t-page); line-height: 1.08; }
.slogan { font-family: var(--titres); font-weight: var(--graisse); letter-spacing: var(--serre); text-wrap: balance; }
/* Titre principal affiché en petit au-dessus d'un slogan : il nomme le métier et la ville. */
h1.sujet { margin-bottom: 1rem; font-family: inherit; font-size: clamp(1rem, 0.95rem + 0.25vw, 1.15rem); font-weight: 500; line-height: 1.4; letter-spacing: 0; color: var(--texte-2); }
.nuit h1.sujet { color: var(--texte-nuit); }
h2 { font-size: var(--t-section); line-height: 1.12; }
h3 { font-size: var(--t-inter); line-height: 1.25; }
p { text-wrap: pretty; }
a { color: inherit; text-underline-offset: 0.2em; text-decoration-thickness: 1px; }
a:hover { text-decoration-thickness: 2px; }
::selection { background: var(--kc-action); color: var(--kc-encre); }
:focus-visible { outline: 2px solid var(--focus); outline-offset: 3px; }
.nuit :focus-visible { outline-color: var(--focus-nuit); }

.cadre { width: 100%; max-width: var(--largeur); margin-inline: auto; padding-inline: var(--gouttiere); }
.section { padding-block: var(--bloc); }
.nuit { background: var(--nuit); color: var(--blanc); }
.chapo { font-size: clamp(1.0625rem, 1rem + 0.3vw, 1.1875rem); line-height: 1.55; color: var(--texte-2); max-width: 38rem; }
.nuit .chapo { color: var(--texte-nuit); }
h2 + .chapo { margin-top: 1rem; }
h2 + .lien { margin-top: 0.6rem; }

/* Deux niveaux : l'action principale est pleine, les autres (.discret) tiennent dans un filet. */
.bouton {
  display: inline-flex; align-items: center; justify-content: center;
  min-height: 2.75rem; padding: 0.5rem 1.35rem;
  border: 1px solid transparent; border-radius: var(--capsule);
  background: var(--kc-action); color: var(--kc-encre);
  font: inherit; font-size: var(--t-ui); font-weight: var(--kc-fort); line-height: 1.2; letter-spacing: -0.005em; text-decoration: none; cursor: pointer;
  transition: background var(--vite), border-color var(--vite), color var(--vite), scale var(--vite) var(--souple);
}

.bouton.discret { border-color: color-mix(in srgb, currentColor 38%, transparent); background: transparent; color: inherit; }
/* Tout ce qui se presse répond sous le doigt. */
.bouton:not(:disabled):active, button:not(:disabled):active { scale: 0.98; }

/* Lien d'action isolé : zone tactile de 44 px, filet dessiné sous le texte */
.lien {
  display: inline-flex; align-items: center; min-height: 2.75rem; text-decoration: none;
  background: linear-gradient(currentColor, currentColor) 0 calc(100% - 0.45rem) / 100% 1px no-repeat;
  transition: background-size var(--net) var(--souple);
}
@media (hover: hover) {
  .bouton:not(:disabled):hover { background: var(--kc-survol); }
  .bouton.discret:not(:disabled):hover { border-color: currentColor; background: color-mix(in srgb, currentColor 7%, transparent); }
  .lien:hover { background-position: 100% calc(100% - 0.45rem); background-size: 0 1px; }
}

/* Liste intitulé / explication, séparée par des filets */
.lignes { border-top: 1px solid var(--filet); }
.lignes > * { position: relative; display: grid; gap: 0.4rem 2rem; padding-block: 1.4rem; }
.lignes > *::after { content: ''; position: absolute; inset: auto 0 0; height: 1px; background: var(--filet); transform-origin: left; }
.lignes h3 a { text-decoration-color: color-mix(in srgb, currentColor 40%, transparent); }
.lignes p { color: var(--texte-2); }
.nuit .lignes { border-color: var(--nuit-2); }
.nuit .lignes > *::after { background: var(--nuit-2); }
.nuit .lignes p { color: var(--texte-nuit); }
.duo { display: grid; gap: 2.5rem; }
/* Action principale et action secondaire. */
.agir { display: flex; flex-wrap: wrap; align-items: center; gap: 1rem 2rem; margin-top: clamp(1.75rem, 3vw, 2.75rem); }

.evitement { position: absolute; left: 1rem; top: -5rem; z-index: 10; padding: 0.75rem 1rem; background: var(--nuit); color: var(--blanc); }
.evitement:focus { top: 1rem; }
.evitement:focus-visible { outline-color: var(--focus-nuit); outline-offset: -4px; }
.invisible { position: absolute; width: 1px; height: 1px; overflow: hidden; clip-path: inset(50%); white-space: nowrap; }

@media (min-width: 48rem) {
  .lignes > * { grid-template-columns: minmax(0, 2fr) minmax(0, 3fr); }
}
@media (min-width: 62rem) {
  .duo { grid-template-columns: minmax(0, 1fr) minmax(0, 1.6fr); gap: 5rem; }
}
@media (prefers-reduced-motion: reduce) {
  *, *::before, *::after { animation: none !important; transition: none !important; }
}
svg[data-astro-cid-f7espo7c] {
  height: var(--hauteur-logo);
  width: auto;
  flex: none;
}
/* bricolage-grotesque-vietnamese-wght-normal */
@font-face {
  font-family: 'Bricolage Grotesque Variable';
  font-style: normal;
  font-display: swap;
  font-weight: 200 800;
  src: url(/_astro/bricolage-grotesque-vietnamese-wght-normal.CP_kUC2S.woff2) format('woff2-variations');
  unicode-range: U+0102-0103,U+0110-0111,U+0128-0129,U+0168-0169,U+01A0-01A1,U+01AF-01B0,U+0300-0301,U+0303-0304,U+0308-0309,U+0323,U+0329,U+1EA0-1EF9,U+20AB;
}

/* bricolage-grotesque-latin-ext-wght-normal */
@font-face {
  font-family: 'Bricolage Grotesque Variable';
  font-style: normal;
  font-display: swap;
  font-weight: 200 800;
  src: url(/_astro/bricolage-grotesque-latin-ext-wght-normal.BzvOKk0a.woff2) format('woff2-variations');
  unicode-range: U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2020,U+20A0-20AB,U+20AD-20C4,U+2113,U+2C60-2C7F,U+A720-A7FF;
}

/* bricolage-grotesque-latin-wght-normal */
@font-face {
  font-family: 'Bricolage Grotesque Variable';
  font-style: normal;
  font-display: swap;
  font-weight: 200 800;
  src: url(/_astro/bricolage-grotesque-latin-wght-normal.CSj8YlpE.woff2) format('woff2-variations');
  unicode-range: U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD;
}/* Couche de mouvement. Sans elle, ou dans un navigateur qui ne la comprend pas, tout reste affiché.
   Deux principes : ce qui raconte se joue une fois (src/scripts/mouvement.ts), ce qui donne de la
   profondeur suit le défilement (ici, en CSS seul). */
@media (prefers-reduced-motion: no-preference) {
  /* D'une page à l'autre : l'en-tête reste en place, le contenu se relaie. */
  @view-transition { navigation: auto; }
  /* Nommé seulement pendant le passage : en permanence, ce nom annulerait le flou de l'en-tête. */
  .passage header { view-transition-name: entete; }
  ::view-transition-old(root) { animation: partir var(--sortie) ease-out both; }
  ::view-transition-new(root) { animation: entrer var(--pose) var(--souple) both; }
  .vers-tours::view-transition-old(root), .vers-rue::view-transition-old(root) { animation: none; }
  .vers-tours::view-transition-new(root) { animation: lame-tours var(--passage) var(--courbe-passage) both; }
  .vers-rue::view-transition-new(root) { animation: lame-rue var(--passage) var(--courbe-passage) both; }
  ::view-transition-group(.capture) { animation-duration: var(--capture); animation-timing-function: var(--souple); }
  ::view-transition-old(.capture):only-child { animation: partir var(--sortie) ease-out both; }
  ::view-transition-old(.capture), ::view-transition-new(.capture) { width: 100%; height: 100%; object-fit: cover; object-position: left top; }

  @supports (animation-timeline: view()) {
    /* Les filets des listes se tracent à l'arrivée. */
    .lignes > *::after { animation: tracer-filet linear both; animation-timeline: view(); animation-range: entry 0% cover 26%; }
  }
}
@keyframes partir { to { opacity: 0; } }
@keyframes entrer { from { opacity: 0; transform: translateY(0.5rem); } }
@keyframes tracer-filet { from { transform: scaleX(0); } }
@keyframes lame-tours { from { clip-path: polygon(112% 0, 112% 0, 100% 100%, 100% 100%); } to { clip-path: polygon(0 0, 112% 0, 100% 100%, -12% 100%); } }
@keyframes lame-rue { from { clip-path: polygon(0 0, 0 0, -12% 100%, -12% 100%); } to { clip-path: polygon(0 0, 112% 0, 100% 100%, -12% 100%); } }
header[data-astro-cid-3axb2k7x] {
  position: sticky;
  top: 0;
  z-index: 5;
  color: var(--blanc);
}

header[data-astro-cid-3axb2k7x]:before {
  content: "";
  position: absolute;
  inset: 0;
  z-index: -1;
  background: var(--fond-entete);
  backdrop-filter: blur(18px);
}

@media (height <= 30rem) {
  header[data-astro-cid-3axb2k7x] {
    position: static;
  }
}

.barre[data-astro-cid-3axb2k7x] {
  display: flex;
  align-items: center;
  gap: 1.1rem;
  width: 100%;
  max-width: var(--largeur);
  min-height: var(--entete);
  margin-inline: auto;
  padding-inline: var(--gouttiere);
}

.marque[data-astro-cid-3axb2k7x] {
  display: flex;
  flex-shrink: 0;
  align-items: center;
  gap: var(--ecart-logo);
  min-height: 2.75rem;
  margin-right: auto;
  font-size: var(--t-sous);
  font-weight: var(--graisse-logo);
  letter-spacing: var(--serre-logo);
  line-height: 1;
  text-decoration: none;
}

.large[data-astro-cid-3axb2k7x] {
  display: none;
  align-items: center;
  gap: 1.6rem;
}

.choix[data-astro-cid-3axb2k7x] {
  display: flex;
  gap: .25rem;
}

.choix[data-astro-cid-3axb2k7x] a[data-astro-cid-3axb2k7x] {
  display: flex;
  align-items: center;
  min-height: 2.75rem;
  padding: 0 .85rem;
  font-size: var(--t-ui);
  font-weight: var(--fine);
  text-decoration: none;
  background: linear-gradient(currentColor, currentColor) 50% calc(100% - .5rem) / 0 1px no-repeat;
  transition: background-size var(--net) var(--souple);
}

.choix[data-astro-cid-3axb2k7x] .ici[data-astro-cid-3axb2k7x] {
  background-image: linear-gradient(var(--menu-actif), var(--menu-actif));
  background-size: calc(100% - 1.7rem) 1px;
}

.choix[data-astro-cid-3axb2k7x] a[data-astro-cid-3axb2k7x] {
  white-space: nowrap;
}

.devis[data-astro-cid-3axb2k7x], .ouvrir[data-astro-cid-3axb2k7x], #menu[data-astro-cid-3axb2k7x] button[data-astro-cid-3axb2k7x] {
  display: inline-flex;
  align-items: center;
  min-height: 2.75rem;
  padding: .4rem 1.15rem;
  border: 1px solid #ffffff80;
  border-radius: var(--capsule);
  background: none;
  color: var(--blanc);
  font: inherit;
  font-size: var(--t-ui);
  font-weight: var(--fine);
  white-space: nowrap;
  text-decoration: none;
  cursor: pointer;
  transition: background var(--vite), border-color var(--vite), color var(--vite);
}

.ouvrir[data-astro-cid-3axb2k7x] {
  border-color: #0000;
}

header[data-astro-cid-3axb2k7x] [data-astro-cid-3axb2k7x]:focus-visible {
  outline-color: var(--focus-nuit);
}

#menu[data-astro-cid-3axb2k7x] {
  position: fixed;
  inset: 0;
  width: 100%;
  max-width: none;
  height: 100dvh;
  max-height: none;
  overflow: auto;
  margin: 0;
  border: 0;
  padding: 1.6rem var(--gouttiere);
  background: var(--nuit);
  color: var(--blanc);
}

.groupes[data-astro-cid-3axb2k7x] {
  display: grid;
  gap: 1.75rem;
}

#menu[data-astro-cid-3axb2k7x] a[data-astro-cid-3axb2k7x] {
  display: flex;
  align-items: center;
  min-height: 2.75rem;
  line-height: 1.25;
  text-decoration: none;
}

#menu[data-astro-cid-3axb2k7x] .groupe[data-astro-cid-3axb2k7x] {
  padding-block: .4rem;
  border-bottom: 1px solid var(--nuit-2);
  font-size: var(--t-sous);
  font-weight: var(--demi);
  letter-spacing: var(--serre);
}

#menu[data-astro-cid-3axb2k7x] ul[data-astro-cid-3axb2k7x] {
  margin-top: .4rem;
}

#menu[data-astro-cid-3axb2k7x] li[data-astro-cid-3axb2k7x] a[data-astro-cid-3axb2k7x] {
  color: var(--texte-nuit);
  font-size: var(--t-appui);
}

.ouvrir[data-astro-cid-3axb2k7x] {
  gap: .6rem;
}

.traits[data-astro-cid-3axb2k7x] {
  position: relative;
  width: 1.1rem;
  height: .75rem;
}

.traits[data-astro-cid-3axb2k7x]:before, .traits[data-astro-cid-3axb2k7x]:after {
  content: "";
  position: absolute;
  left: 0;
  right: 0;
  top: .1rem;
  height: 1.5px;
  background: currentColor;
  transition: transform var(--net) var(--souple);
}

.traits[data-astro-cid-3axb2k7x]:after {
  top: auto;
  bottom: .1rem;
}

.mot[data-astro-cid-3axb2k7x] {
  display: grid;
}

.mot[data-astro-cid-3axb2k7x] > span[data-astro-cid-3axb2k7x] {
  grid-area: 1 / 1;
}

.ouverte[data-astro-cid-3axb2k7x] {
  visibility: hidden;
}

@media (width <= 61.99rem) {
  .ouverte[data-astro-cid-3axb2k7x] {
    display: none;
  }
}

#menu[data-astro-cid-3axb2k7x] .groupe[data-astro-cid-3axb2k7x][aria-current], #menu[data-astro-cid-3axb2k7x] li[data-astro-cid-3axb2k7x] a[data-astro-cid-3axb2k7x][aria-current], .choix[data-astro-cid-3axb2k7x] a[data-astro-cid-3axb2k7x][aria-current], .devis[data-astro-cid-3axb2k7x][aria-current] {
  color: var(--menu-actif);
}

#menu[data-astro-cid-3axb2k7x] button[data-astro-cid-3axb2k7x] {
  margin-top: 1.6rem;
}

#menu[data-astro-cid-3axb2k7x] {
  clip-path: inset(0 0 100%);
  transition: clip-path var(--net) var(--souple), display var(--net) allow-discrete, overlay var(--net) allow-discrete;
}

#menu[data-astro-cid-3axb2k7x]:popover-open {
  clip-path: inset(0);
  transition-duration: var(--pose);
}

@starting-style {
  #menu[data-astro-cid-3axb2k7x]:popover-open {
    clip-path: inset(0 0 100%);
  }
}

@media (hover: hover) {
  .choix[data-astro-cid-3axb2k7x] a[data-astro-cid-3axb2k7x]:not(.ici):hover {
    background-size: calc(100% - 1.7rem) 1px;
  }

  .devis[data-astro-cid-3axb2k7x]:hover, #menu[data-astro-cid-3axb2k7x] button[data-astro-cid-3axb2k7x]:hover {
    border-color: var(--blanc);
    background: var(--blanc);
    color: var(--kc-encre);
  }

  .ouvrir[data-astro-cid-3axb2k7x]:hover {
    border-color: #ffffff80;
  }
}

.devis[data-astro-cid-3axb2k7x] .court[data-astro-cid-3axb2k7x] {
  display: none;
}

@media (width <= 34rem) {
  .devis[data-astro-cid-3axb2k7x] .long[data-astro-cid-3axb2k7x] {
    display: none;
  }

  .devis[data-astro-cid-3axb2k7x] .court[data-astro-cid-3axb2k7x] {
    display: inline;
  }

  .traits[data-astro-cid-3axb2k7x] {
    display: none;
  }
}

@media (width <= 30rem) {
  .barre[data-astro-cid-3axb2k7x] {
    gap: .5rem;
  }

  .marque[data-astro-cid-3axb2k7x] {
    gap: .45rem;
    font-size: var(--t-appui);
  }

  .marque[data-astro-cid-3axb2k7x] svg {
    height: 1.2rem;
  }

  .devis[data-astro-cid-3axb2k7x], .ouvrir[data-astro-cid-3axb2k7x] {
    padding-inline: .8rem;
    font-size: var(--t-note);
  }

  .ouvrir[data-astro-cid-3axb2k7x] {
    margin-right: -.5rem;
  }
}

@media (width <= 25.5rem) {
  .marque[data-astro-cid-3axb2k7x] {
    font-size: var(--t-appui);
  }

  .devis[data-astro-cid-3axb2k7x], .ouvrir[data-astro-cid-3axb2k7x] {
    padding-inline: .7rem;
    font-size: .8125rem;
  }
}

@media (width <= 21.5rem) {
  .barre[data-astro-cid-3axb2k7x] {
    gap: .35rem;
    padding-inline: .9rem;
  }

  .marque[data-astro-cid-3axb2k7x] {
    gap: .3rem;
    font-size: var(--t-ui);
  }

  .devis[data-astro-cid-3axb2k7x], .ouvrir[data-astro-cid-3axb2k7x] {
    padding-inline: .55rem;
  }
}

@media (hover: hover) {
  #menu[data-astro-cid-3axb2k7x] a[data-astro-cid-3axb2k7x]:hover {
    color: var(--blanc);
    text-decoration: underline;
    text-underline-offset: .25em;
  }
}

@media (width >= 62rem) {
  .large[data-astro-cid-3axb2k7x] {
    display: flex;
  }

  .ouvrir[data-astro-cid-3axb2k7x] {
    margin-right: -1.15rem;
  }

  #menu[data-astro-cid-3axb2k7x] {
    inset: var(--entete) 0 auto;
    height: auto;
    max-height: calc(100dvh - var(--entete));
    padding-block: clamp(2rem, 3.5vw, 3.25rem) clamp(2.25rem, 4vw, 3.75rem);
    border-top: 1px solid var(--nuit-2);
  }

  #menu[data-astro-cid-3axb2k7x] button[data-astro-cid-3axb2k7x] {
    display: none;
  }

  #menu[data-astro-cid-3axb2k7x]::backdrop {
    inset: var(--entete) 0 0;
    background: #12121273;
  }

  .groupes[data-astro-cid-3axb2k7x] {
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 3rem;
    max-width: var(--kc-largeur);
    margin-inline: auto;
  }

  header[data-astro-cid-3axb2k7x]:has(#menu:popover-open) .fermee[data-astro-cid-3axb2k7x] {
    visibility: hidden;
  }

  header[data-astro-cid-3axb2k7x]:has(#menu:popover-open) .ouverte[data-astro-cid-3axb2k7x] {
    visibility: visible;
  }

  header[data-astro-cid-3axb2k7x]:has(#menu:popover-open) .traits[data-astro-cid-3axb2k7x]:before {
    transform: translateY(.2rem) rotate(45deg);
  }

  header[data-astro-cid-3axb2k7x]:has(#menu:popover-open) .traits[data-astro-cid-3axb2k7x]:after {
    transform: translateY(-.2rem) rotate(-45deg);
  }
}

@media (width >= 62rem) and (height <= 30rem) {
  #menu[data-astro-cid-3axb2k7x] {
    inset: 0;
    height: 100dvh;
    max-height: none;
  }

  #menu[data-astro-cid-3axb2k7x] button[data-astro-cid-3axb2k7x] {
    display: inline-flex;
  }
}
.remonter[data-astro-cid-6mmfg2tx] {
  position: fixed;
  z-index: 4;
  right: max(1.25rem, env(safe-area-inset-right));
  bottom: max(1.25rem, env(safe-area-inset-bottom));
  display: grid;
  place-items: center;
  width: 2.75rem;
  height: 2.75rem;
  border-radius: 50%;
  background: var(--panneau);
  color: var(--encre);
  box-shadow: 0 0 0 1px var(--filet), 0 4px 16px #1b1b1b1a;
  transition: background .2s;
}

svg[data-astro-cid-6mmfg2tx] {
  width: 1.15rem;
  fill: none;
  stroke: currentColor;
  stroke-width: 1.5px;
  stroke-linecap: round;
  stroke-linejoin: round;
}

@media (hover: hover) {
  .remonter[data-astro-cid-6mmfg2tx]:hover {
    background: var(--kc-action);
    color: var(--kc-encre);
  }
}

@supports (animation-timeline: scroll()) {
  .remonter[data-astro-cid-6mmfg2tx] {
    animation: linear both arriver !important;
    animation-timeline: scroll(root) !important;
    animation-range: 60vh 95vh !important;
  }
}

@keyframes arriver {
  from {
    opacity: 0;
    visibility: hidden;
  }

  to {
    opacity: 1;
    visibility: visible;
  }
}

@media print {
  .remonter[data-astro-cid-6mmfg2tx] {
    display: none;
  }
}
footer[data-astro-cid-f5dh2kh2] {
  --sol: var(--kc-horizon);
  border-top: 1px solid var(--nuit-2);
}

.haut[data-astro-cid-f5dh2kh2] {
  display: grid;
  gap: 3rem;
  padding-block: clamp(3rem, 6vw, 4.75rem) clamp(2rem, 4vw, 3rem);
}

.marque[data-astro-cid-f5dh2kh2] {
  display: inline-flex;
  align-items: center;
  gap: var(--ecart-logo);
  min-height: 2.75rem;
  font-size: var(--t-sous);
  font-weight: var(--graisse-logo);
  letter-spacing: var(--serre-logo);
  line-height: 1;
  text-decoration: none;
}

.marque[data-astro-cid-f5dh2kh2] svg {
  height: var(--hauteur-logo);
}

.identite[data-astro-cid-f5dh2kh2] p[data-astro-cid-f5dh2kh2] {
  max-width: 23rem;
  margin-block: .9rem 1.4rem;
  color: var(--texte-nuit);
}

address[data-astro-cid-f5dh2kh2] {
  display: grid;
  justify-items: start;
  font-style: normal;
  font-size: var(--t-appui);
  font-weight: var(--demi);
}

address[data-astro-cid-f5dh2kh2] a[data-astro-cid-f5dh2kh2] {
  display: inline-flex;
  align-items: center;
  min-height: 2.75rem;
  text-decoration: none;
}

nav[data-astro-cid-f5dh2kh2] {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(min(100%, 9.5rem), 1fr));
  gap: 2.25rem 2rem;
  align-content: start;
}

.titre[data-astro-cid-f5dh2kh2] {
  display: inline-flex;
  align-items: center;
  min-height: 2.75rem;
  font-size: var(--t-ui);
  font-weight: var(--demi);
  white-space: nowrap;
  text-decoration: none;
}

nav[data-astro-cid-f5dh2kh2] li[data-astro-cid-f5dh2kh2] a[data-astro-cid-f5dh2kh2] {
  display: flex;
  align-items: center;
  min-height: 2.5rem;
  font-size: var(--t-ui);
  line-height: 1.3;
  color: var(--texte-nuit);
  text-decoration: none;
}

.horizon[data-astro-cid-f5dh2kh2] {
  display: block;
  width: 100%;
  height: clamp(5.5rem, 10.6vw, 12rem);
  fill: var(--sol);
}

.lumieres[data-astro-cid-f5dh2kh2] {
  fill: var(--accent);
  opacity: .5;
}

.base[data-astro-cid-f5dh2kh2] {
  background: var(--sol);
}

.base[data-astro-cid-f5dh2kh2] .cadre[data-astro-cid-f5dh2kh2] {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  gap: .25rem 2rem;
  padding-block: .9rem 1.1rem;
  font-size: var(--t-ui);
  color: var(--texte-nuit);
}

.base[data-astro-cid-f5dh2kh2] ul[data-astro-cid-f5dh2kh2] {
  display: flex;
  flex-wrap: wrap;
  gap: 0 1.6rem;
}

.base[data-astro-cid-f5dh2kh2] a[data-astro-cid-f5dh2kh2] {
  display: inline-flex;
  align-items: center;
  min-height: 2.75rem;
  text-decoration: none;
}

@media (width <= 95rem) {
  .base[data-astro-cid-f5dh2kh2] .cadre[data-astro-cid-f5dh2kh2] {
    padding-right: 5rem;
  }
}

@media (hover: hover) {
  footer[data-astro-cid-f5dh2kh2] a[data-astro-cid-f5dh2kh2]:not(.marque):hover {
    color: var(--blanc);
    text-decoration: underline;
  }
}

@media (width >= 62rem) {
  .haut[data-astro-cid-f5dh2kh2] {
    grid-template-columns: minmax(0, 1fr) minmax(0, 1.75fr);
    gap: 5rem;
  }

  nav[data-astro-cid-f5dh2kh2] {
    grid-template-columns: repeat(3, auto);
    justify-content: space-between;
  }
}
main[data-astro-cid-hkbrpulz]:focus {
  outline: none;
}
.devis[data-astro-cid-ezi5y2xp] {
  background: radial-gradient(ellipse at 24% 57%, var(--kc-ciel), transparent 49%), linear-gradient(var(--kc-nuit), var(--kc-horizon));
  padding: clamp(1.5rem, 4vw, 4.5rem) var(--gouttiere) clamp(2.5rem, 6vw, 6rem);
  min-height: calc(100svh - var(--entete));
  display: grid;
  align-content: center;
}

.composition[data-astro-cid-ezi5y2xp] {
  width: 100%;
  max-width: 42rem;
  margin-inline: auto;
  display: grid;
  grid-template-columns: minmax(0, 1fr);
  gap: 1.5rem;
}

.intro[data-astro-cid-ezi5y2xp] {
  color: var(--blanc);
}

.sujet[data-astro-cid-ezi5y2xp] {
  display: flex;
  align-items: center;
  gap: .8rem;
  font-size: var(--kc-legende-mobile);
  font-weight: var(--fine);
  color: var(--kc-intro);
}

.sujet[data-astro-cid-ezi5y2xp]:before {
  content: "";
  width: 2.4rem;
  height: 2px;
  background: var(--blanc);
}

h1[data-astro-cid-ezi5y2xp] {
  margin: .85rem 0;
  font-size: clamp(2.1rem, 10.4vw, 3.8rem);
  line-height: var(--kc-ligne);
  letter-spacing: var(--serre);
  font-weight: var(--kc-graisse);
}

h1[data-astro-cid-ezi5y2xp] span[data-astro-cid-ezi5y2xp] {
  display: block;
}

.resume[data-astro-cid-ezi5y2xp] {
  font-size: var(--kc-texte);
  color: var(--kc-intro);
  line-height: var(--kc-ligne-intro);
  max-width: 25em;
}

.direct[data-astro-cid-ezi5y2xp] {
  color: var(--kc-intro);
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  column-gap: .55rem;
  font-size: var(--t-ui);
}

.direct[data-astro-cid-ezi5y2xp] a[data-astro-cid-ezi5y2xp] {
  color: var(--blanc);
  gap: .4rem;
  font-weight: var(--demi);
}

.direct[data-astro-cid-ezi5y2xp] svg[data-astro-cid-ezi5y2xp] {
  width: 1em;
  color: var(--kc-action);
}

.direct[data-astro-cid-ezi5y2xp] a[data-astro-cid-ezi5y2xp]:focus-visible {
  outline-color: var(--kc-focus);
}

@media (width >= 62rem) {
  .composition[data-astro-cid-ezi5y2xp] {
    max-width: var(--kc-largeur);
    grid-template-columns: minmax(0, 1fr) minmax(0, 1.17fr);
    gap: .5rem clamp(2.75rem, 6vw, 6.5rem);
    grid-template-rows: auto 1fr;
    align-items: start;
  }

  .composition[data-astro-cid-ezi5y2xp] > :is(form, .suite-devis) {
    grid-area: 1 / 2 / 3 / 3;
  }

  .intro[data-astro-cid-ezi5y2xp] {
    padding-top: 1.25rem;
  }

  .sujet[data-astro-cid-ezi5y2xp] {
    font-size: var(--kc-legende);
  }

  h1[data-astro-cid-ezi5y2xp] {
    font-size: min(5.15vw, 4.65rem);
    margin-block: 1.3rem;
  }
}

@media (width <= 35rem) {
  .devis[data-astro-cid-ezi5y2xp] {
    padding: 1.15rem .75rem 2rem;
  }

  .intro[data-astro-cid-ezi5y2xp], .direct[data-astro-cid-ezi5y2xp] {
    padding-inline: .5rem;
  }

  .composition[data-astro-cid-ezi5y2xp] {
    gap: 1rem;
  }

  h1[data-astro-cid-ezi5y2xp] {
    margin-block: .65rem;
  }

  .resume[data-astro-cid-ezi5y2xp] {
    font-size: var(--t-ui);
  }
}
.envoi[data-astro-cid-biqlpvjg] {
  display: none;
}

@media (width >= 62rem) {
  .envoi[data-astro-cid-biqlpvjg] {
    display: block;
    width: 100%;
    margin-block: 1.75rem 1rem;
    mask-image: radial-gradient(66% 70%, #000 70%, #0000);
  }
}

@media (width >= 62rem) and (prefers-reduced-motion: no-preference) {
  .lettre[data-astro-cid-biqlpvjg] {
    animation: lever var(--kc-entree) var(--kc-courbe) backwards;
  }

  .coche[data-astro-cid-biqlpvjg] {
    stroke-dasharray: 1;
    animation: tracer var(--pose) var(--souple) var(--pose) backwards;
  }

  .vol[data-astro-cid-biqlpvjg] {
    animation: envol var(--kc-entree) var(--kc-courbe) var(--net) backwards;
  }
}

@keyframes lever {
  from {
    transform: translateY(28px);
  }
}

@keyframes tracer {
  from {
    stroke-dashoffset: 1px;
  }
}

@keyframes envol {
  from {
    transform: translate(-18px, 12px);
    opacity: 0;
  }
}
.suite-devis[data-astro-cid-fssb4zbv] {
  padding: clamp(1.25rem, 3.2vw, 3rem);
  background: var(--surface);
  border-radius: var(--rayon-grand);
}

.reference[data-astro-cid-fssb4zbv] {
  display: flex;
  flex-wrap: wrap;
  gap: .25rem .75rem;
  justify-content: space-between;
  padding-bottom: 1rem;
  margin-bottom: 1.4rem;
  border-bottom: 1px solid var(--filet);
  color: var(--texte-2);
  font-size: var(--t-note);
}

.reference[data-astro-cid-fssb4zbv] strong[data-astro-cid-fssb4zbv] {
  color: var(--encre);
  font-variant-numeric: tabular-nums;
}

#titre-suite[data-astro-cid-fssb4zbv] {
  font-size: clamp(1.6rem, 2.6vw, 2.5rem);
}

ol[data-astro-cid-fssb4zbv] {
  margin-block: clamp(1.5rem, 2.6vw, 2.75rem);
}

li[data-astro-cid-fssb4zbv] {
  position: relative;
  display: grid;
  grid-template-columns: auto 1fr;
  gap: clamp(.85rem, 1.5vw, 1.5rem);
}

li[data-astro-cid-fssb4zbv] + li[data-astro-cid-fssb4zbv] {
  margin-top: 1.8rem;
}

li[data-astro-cid-fssb4zbv]:not(:last-child):after {
  content: "";
  position: absolute;
  top: 3.5rem;
  bottom: -1.3rem;
  left: 1.5rem;
  width: 1px;
  background: var(--filet);
}

li[data-astro-cid-fssb4zbv] svg[data-astro-cid-fssb4zbv] {
  width: 3rem;
  height: 3rem;
  padding: .7rem;
  border-radius: var(--rayon);
  background: var(--surface);
}

h3[data-astro-cid-fssb4zbv] {
  font-size: clamp(1.1rem, 1.45vw, 1.35rem);
}

li[data-astro-cid-fssb4zbv] p[data-astro-cid-fssb4zbv] {
  margin-top: .35rem;
  font-size: var(--t-ui);
  color: var(--texte-2);
  line-height: 1.5;
}

.actions[data-astro-cid-fssb4zbv] {
  display: grid;
  gap: .75rem;
}

.bouton[data-astro-cid-fssb4zbv] {
  min-height: 3.15rem;
  gap: .8rem;
}

.bouton[data-astro-cid-fssb4zbv] svg[data-astro-cid-fssb4zbv] {
  width: 1.2rem;
  height: 1.2rem;
  transition: transform var(--net) var(--souple);
}

@media (hover: hover) {
  .bouton[data-astro-cid-fssb4zbv]:hover svg[data-astro-cid-fssb4zbv] {
    transform: translateX(3px);
  }
}

.lien[data-astro-cid-fssb4zbv] {
  justify-self: center;
  font-size: var(--t-ui);
}

#titre-projets[data-astro-cid-fssb4zbv] {
  margin-bottom: 2rem;
}

@media (width <= 35rem) {
  li[data-astro-cid-fssb4zbv] + li[data-astro-cid-fssb4zbv] {
    margin-top: 1.35rem;
  }

  li[data-astro-cid-fssb4zbv] svg[data-astro-cid-fssb4zbv] {
    width: 2.4rem;
    height: 2.4rem;
    padding: .5rem;
  }

  li[data-astro-cid-fssb4zbv]:not(:last-child):after {
    top: 2.8rem;
    bottom: -.95rem;
    left: 1.2rem;
  }

  li[data-astro-cid-fssb4zbv] p[data-astro-cid-fssb4zbv] {
    font-size: .95rem;
  }

  .actions[data-astro-cid-fssb4zbv] {
    gap: .4rem;
  }
}
ul[data-astro-cid-pqunotxp] {
  display: grid;
  gap: 1.25rem;
}

li[data-astro-cid-pqunotxp] {
  --marge: clamp(1.1rem, 2vw, 1.75rem);
  position: relative;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  gap: 1.5rem;
  overflow: hidden;
  border-radius: var(--rayon-grand);
  background: var(--surface);
  background: color-mix(in oklab, oklch(from var(--teinte) l 0 0) 14%, var(--surface));
}

span[data-astro-cid-pqunotxp] {
  color: var(--texte-2);
}

a[data-astro-cid-pqunotxp] {
  display: grid;
  gap: .2rem;
  padding: 1.5rem var(--marge) 0;
  text-decoration: none;
}

a[data-astro-cid-pqunotxp]:after {
  content: "";
  position: absolute;
  inset: 0;
  z-index: 2;
}

a[data-astro-cid-pqunotxp]:focus-visible {
  outline: 0;
}

li[data-astro-cid-pqunotxp]:has(a:focus-visible) {
  outline: 2px solid var(--focus);
  outline-offset: 3px;
}

b[data-astro-cid-pqunotxp] {
  justify-self: start;
  font-family: var(--titres);
  font-size: var(--t-inter);
  font-weight: var(--graisse);
  line-height: 1.15;
  background: linear-gradient(currentColor, currentColor) 0 100% / 0 1px no-repeat;
  transition: background-size var(--net) var(--souple);
}

.vue[data-astro-cid-pqunotxp], .mobile[data-astro-cid-pqunotxp] {
  overflow: hidden;
  border: 1px solid #1b1b1b29;
  border-bottom: 0;
  background: var(--nuit);
  box-shadow: 0 .5rem 2.5rem -.5rem #1b1b1b47;
}

.vue[data-astro-cid-pqunotxp] {
  margin-inline: var(--marge);
  border-radius: .5rem .5rem 0 0;
  view-transition-class: capture;
  transition: transform var(--net) var(--souple);
}

.vue[data-astro-cid-pqunotxp] img {
  width: 100%;
  height: auto;
  aspect-ratio: 1.7;
  object-fit: cover;
  object-position: 50% 0;
}

.mobile[data-astro-cid-pqunotxp] {
  position: absolute;
  z-index: 1;
  right: 5%;
  bottom: 0;
  width: 17%;
  border: .25rem solid var(--nuit);
  border-bottom: 0;
  border-radius: 1.2rem 1.2rem 0 0;
}

.mobile[data-astro-cid-pqunotxp] img {
  width: 100%;
  height: auto;
  aspect-ratio: .56;
  object-fit: cover;
  object-position: 50% 0;
}

li[data-astro-cid-pqunotxp]:has(a:focus-visible) b[data-astro-cid-pqunotxp] {
  background-size: 100% 1px;
}

@media (hover: hover) {
  li[data-astro-cid-pqunotxp]:hover b[data-astro-cid-pqunotxp] {
    background-size: 100% 1px;
  }

  li[data-astro-cid-pqunotxp]:hover .vue[data-astro-cid-pqunotxp] {
    transform: translateY(.5rem);
  }
}

@media (width <= 47.99rem) {
  .mobile[data-astro-cid-pqunotxp] {
    right: 3%;
    width: 24%;
    border-width: .15rem;
    border-radius: .7rem .9rem 0 0;
  }
}

@media (width >= 60rem) {
  ul[data-astro-cid-pqunotxp] {
    grid-template-columns: repeat(3, 1fr);
  }

  .vedette[data-astro-cid-pqunotxp] {
    grid-template-columns: 1fr 1fr;
  }

  .vedette[data-astro-cid-pqunotxp] li[data-astro-cid-pqunotxp]:first-child {
    grid-column: 1 / -1;
  }

  .vedette[data-astro-cid-pqunotxp] li[data-astro-cid-pqunotxp]:first-child .vue[data-astro-cid-pqunotxp] {
    width: 82%;
  }
}
p[data-astro-cid-x4tf737y] {
  font-family: var(--titres);
  font-weight: var(--graisse);
  font-size: clamp(4.1rem, 10vw, 9.5rem);
  line-height: .95;
  letter-spacing: -.02em;
}
</style></head><body id="haut" data-univers="commun" data-astro-cid-hkbrpulz><a class="evitement" href="#contenu" data-astro-cid-hkbrpulz>Aller au contenu</a><header data-astro-cid-3axb2k7x><div class="barre" data-astro-cid-3axb2k7x><a class="marque" href="/" data-astro-cid-3axb2k7x><svg viewBox="0 0 108 100" aria-hidden="true" focusable="false" data-astro-cid-f7espo7c><path fill="var(--marque)" d="M0 0H34V100H0ZM40 35L68 0H108L68 46H40ZM40 54H68L108 100H68L40 65Z" data-astro-cid-f7espo7c></path></svg>Kontaktcom</a><nav class="large" aria-label="Navigation principale" data-astro-cid-3axb2k7x><ul class="choix" data-astro-cid-3axb2k7x><li data-astro-cid-3axb2k7x><a href="/petites-entreprises/" data-astro-cid-3axb2k7x>Petites entreprises</a></li><li data-astro-cid-3axb2k7x><a href="/pme/" data-astro-cid-3axb2k7x>PME et organisations</a></li></ul></nav><a class="devis" href="/devis/" aria-label="Demander un devis" data-astro-cid-3axb2k7x><span class="long" data-astro-cid-3axb2k7x>Demander un devis</span><span class="court" data-astro-cid-3axb2k7x>Devis</span></a><button class="ouvrir" type="button" popovertarget="menu" data-astro-cid-3axb2k7x><span class="mot" data-astro-cid-3axb2k7x><span class="fermee" data-astro-cid-3axb2k7x>Menu</span><span class="ouverte" data-astro-cid-3axb2k7x>Fermer</span></span><span class="traits" aria-hidden="true" data-astro-cid-3axb2k7x></span></button></div><nav id="menu" popover aria-label="Toutes les pages" data-astro-cid-3axb2k7x><div class="groupes" data-astro-cid-3axb2k7x><div data-astro-cid-3axb2k7x><a class="groupe" href="/petites-entreprises/" data-astro-cid-3axb2k7x>Petites entreprises</a><ul data-astro-cid-3axb2k7x><li data-astro-cid-3axb2k7x><a href="/petites-entreprises/#kits" data-astro-cid-3axb2k7x>Kits</a></li><li data-astro-cid-3axb2k7x><a href="/sites-internet/" data-astro-cid-3axb2k7x>Sites internet</a></li><li data-astro-cid-3axb2k7x><a href="/site-e-commerce/" data-astro-cid-3axb2k7x>Site e-commerce</a></li><li data-astro-cid-3axb2k7x><a href="/refonte-site-wordpress/" data-astro-cid-3axb2k7x>Refonte WordPress</a></li></ul></div><div data-astro-cid-3axb2k7x><a class="groupe" href="/pme/" data-astro-cid-3axb2k7x>PME et organisations</a><ul data-astro-cid-3axb2k7x><li data-astro-cid-3axb2k7x><a href="/logiciels-metier/" data-astro-cid-3axb2k7x>Logiciels métier</a></li><li data-astro-cid-3axb2k7x><a href="/automatisation-devis-en-ligne/" data-astro-cid-3axb2k7x>Automatisation et devis en ligne</a></li><li data-astro-cid-3axb2k7x><a href="/maintenance-site-internet/" data-astro-cid-3axb2k7x>Maintenance</a></li></ul></div><div data-astro-cid-3axb2k7x><a class="groupe" href="/" data-astro-cid-3axb2k7x>Accueil</a><ul data-astro-cid-3axb2k7x><li data-astro-cid-3axb2k7x><a href="/realisations/" data-astro-cid-3axb2k7x>Dernières réalisations</a></li><li data-astro-cid-3axb2k7x><a href="/conseils/" data-astro-cid-3axb2k7x>Conseils</a></li><li data-astro-cid-3axb2k7x><a href="/devis/" data-astro-cid-3axb2k7x>Demander un devis</a></li></ul></div></div><button type="button" popovertarget="menu" popovertargetaction="hide" data-astro-cid-3axb2k7x>Fermer le menu</button></nav></header><main id="contenu" tabindex="-1" data-astro-cid-hkbrpulz><script>
    // Ne pas conserver le ticket consommé dans la barre d’adresse.
    if (location.search) history.replaceState(history.state, '', location.pathname + location.hash);
  </script><div class="devis" data-astro-cid-ezi5y2xp><div class="composition" data-astro-cid-ezi5y2xp><div class="intro" data-astro-cid-ezi5y2xp><p class="sujet" data-astro-cid-ezi5y2xp>Demande de devis envoyée</p><h1 data-astro-cid-ezi5y2xp>Votre demande <span data-astro-cid-ezi5y2xp>est bien arrivée.</span></h1><p class="resume" data-astro-cid-ezi5y2xp>Nous vous répondrons par e‑mail à l’adresse indiquée. Pensez à vérifier vos courriers indésirables.</p><svg class="envoi" viewBox="0 0 580 276" fill="none" stroke="var(--ville-contour)" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true" focusable="false" data-astro-cid-biqlpvjg><path d="M-650 296l930 -330M-650 -34l930 330M-575 296l930 -330M-575 -34l930 330M-500 296l930 -330M-500 -34l930 330M-425 296l930 -330M-425 -34l930 330M-350 296l930 -330M-350 -34l930 330M-275 296l930 -330M-275 -34l930 330M-200 296l930 -330M-200 -34l930 330M-125 296l930 -330M-125 -34l930 330M-50 296l930 -330M-50 -34l930 330M25 296l930 -330M25 -34l930 330M100 296l930 -330M100 -34l930 330M175 296l930 -330M175 -34l930 330M250 296l930 -330M250 -34l930 330M325 296l930 -330M325 -34l930 330M400 296l930 -330M400 -34l930 330M475 296l930 -330M475 -34l930 330M550 296l930 -330M550 -34l930 330M625 296l930 -330M625 -34l930 330M700 296l930 -330M700 -34l930 330" stroke="var(--ville-grille)" stroke-width=".75" data-astro-cid-biqlpvjg></path><path d="M22 215l75-27 83 30 55-20m120 12 92-33 89 32M76 246l49-17 62 22 58-21m114 7 73-26 72 26" data-astro-cid-biqlpvjg></path><g stroke="var(--kc-action)" stroke-width="2.5" data-astro-cid-biqlpvjg><path d="M75 196l22-8 26 9m284-6 40-14 16 6m-61 39 30-11" data-astro-cid-biqlpvjg></path><circle cx="97" cy="188" r="3" fill="var(--kc-action)" data-astro-cid-biqlpvjg></circle><circle cx="432" cy="211" r="3" fill="var(--kc-action)" data-astro-cid-biqlpvjg></circle></g><g transform="translate(261 197)" data-astro-cid-biqlpvjg><path d="M-148 0 0-53 148 0 0 53Z" fill="var(--ville-toit)" data-astro-cid-biqlpvjg></path><path d="M-148 0 0 53 148 0v13L0 66-148 13Z" fill="var(--ville-ombre)" data-astro-cid-biqlpvjg></path><path d="M0 53v13m-115-66L0-41 115 0 0 41Z" data-astro-cid-biqlpvjg></path><path d="M-103 23l70 25m60 2 32-12" stroke="var(--kc-action)" stroke-width="3" data-astro-cid-biqlpvjg></path></g><g transform="translate(166 122) skewY(-14)" stroke="var(--ville-glace)" stroke-width="1.5" data-astro-cid-biqlpvjg><path d="M-9-5 86-69l9 5 95 64v102L0 102l-9-5Z" fill="var(--ville-toit)" stroke="var(--ville-contour)" data-astro-cid-biqlpvjg></path><path d="M0 0 95-64l95 64v102H0Z" fill="var(--ville-ouest-haut)" data-astro-cid-biqlpvjg></path><g class="lettre" data-astro-cid-biqlpvjg><rect x="21" y="-52" width="148" height="132" rx="5" fill="var(--ville-toit)" data-astro-cid-biqlpvjg></rect><path d="M36-38h26m-26 7h15M69 32h52m-43 9h34" stroke="var(--ville-arete)" data-astro-cid-biqlpvjg></path><path class="coche" d="M71-6 88 11l35-38" pathLength="1" stroke="var(--kc-action)" stroke-width="8" data-astro-cid-biqlpvjg></path></g><path d="M0 0 95 63 190 0v102H0Z" fill="var(--kc-nuit)" data-astro-cid-biqlpvjg></path><path d="M0 102 81 54l14 9 14-9 81 48Z" fill="var(--ville-ouest-haut)" data-astro-cid-biqlpvjg></path><path d="M-9-5 0 0" data-astro-cid-biqlpvjg></path></g><g class="vol" data-astro-cid-biqlpvjg><path d="M345 68c68 34 71-32 40-22-30 10 5 58 71 8" stroke="var(--ville-glace)" stroke-width="1.75" stroke-dasharray="4 6" data-astro-cid-biqlpvjg></path><path d="m434 42 73-20-32 58-9-24Z" fill="var(--kc-action)" stroke="var(--kc-action)" data-astro-cid-biqlpvjg></path><path d="m507 22-41 34-9 14 1-17Z" fill="var(--ville-ombre)" stroke="var(--kc-action)" data-astro-cid-biqlpvjg></path></g></svg></div><section class="suite-devis" aria-labelledby="titre-suite" data-astro-cid-fssb4zbv><p class="reference" data-astro-cid-fssb4zbv>Référence de votre demande <strong data-astro-cid-fssb4zbv><?= htmlspecialchars($reference, ENT_QUOTES, "UTF-8") ?></strong></p><h2 id="titre-suite" data-astro-cid-fssb4zbv>Et maintenant ?</h2><ol data-astro-cid-fssb4zbv><li data-astro-cid-fssb4zbv><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-astro-cid-fssb4zbv><path d="M6 3h8l4 4v4M14 3v5h4M6 3H4v18h7M8 11h3M8 15h1M19 18l3 3" data-astro-cid-fssb4zbv></path><path d="M20 15.5a4 4 0 1 1-8 0 4 4 0 1 1 8 0Z" stroke="var(--marque)" stroke-width="2" data-astro-cid-fssb4zbv></path></svg><div data-astro-cid-fssb4zbv><h3 data-astro-cid-fssb4zbv>Nous étudions votre demande</h3><p data-astro-cid-fssb4zbv>Nous lisons votre message et notons ce qu’il reste à préciser.</p></div></li><li data-astro-cid-fssb4zbv><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-astro-cid-fssb4zbv><path d="M12 16H8l-5 4v-6a7 7 0 0 1 7-11h2a7 7 0 0 1 7 7M7 8h6M7 11h3" data-astro-cid-fssb4zbv></path><path d="M17 11a5 5 0 0 1 5 5v5l-3-1h-2a4.5 4.5 0 0 1 0-9Z" stroke="var(--marque)" stroke-width="2" data-astro-cid-fssb4zbv></path></svg><div data-astro-cid-fssb4zbv><h3 data-astro-cid-fssb4zbv>Nous échangeons avec vous</h3><p data-astro-cid-fssb4zbv>Ensemble, nous précisons vos priorités et les contraintes de votre projet.</p></div></li><li data-astro-cid-fssb4zbv><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-astro-cid-fssb4zbv><path d="M20 11v9a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1h11" data-astro-cid-fssb4zbv></path><path d="m8 11 4 4 10-11" stroke="var(--marque)" stroke-width="2" data-astro-cid-fssb4zbv></path></svg><div data-astro-cid-fssb4zbv><h3 data-astro-cid-fssb4zbv>Vous décidez</h3><p data-astro-cid-fssb4zbv>Vous recevez un devis détaillé. Rien ne commence sans votre accord.</p></div></li></ol><div class="actions" data-astro-cid-fssb4zbv><a class="bouton" href="/" data-astro-cid-fssb4zbv>Revenir à l’accueil<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" data-astro-cid-fssb4zbv><path d="M3 12h17m-7-7 7 7-7 7" data-astro-cid-fssb4zbv></path></svg></a><a class="lien" href="#realisations" data-astro-cid-fssb4zbv>Voir nos réalisations</a></div></section><p class="direct" data-astro-cid-ezi5y2xp>Un oubli ? Écrivez-nous à <a class="lien" href="mailto:contact@kontaktcom.fr" data-astro-cid-ezi5y2xp>contact@kontaktcom.fr<svg aria-hidden="true" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" data-astro-cid-ezi5y2xp><path d="M4 16 16 4M5 4h11v11" data-astro-cid-ezi5y2xp></path></svg></a></p></div></div><section class="section" id="realisations" aria-labelledby="titre-projets" data-astro-cid-fssb4zbv><div class="cadre" data-astro-cid-fssb4zbv><h2 id="titre-projets" data-astro-cid-fssb4zbv>Nos dernières réalisations</h2><ul data-astro-cid-pqunotxp><li style="--teinte:#0f0d09" data-astro-cid-pqunotxp><a href="/realisations/#le-bouillon-rousselet" data-astro-cid-pqunotxp><b data-astro-cid-pqunotxp>Le Bouillon Rousselet</b><span data-astro-cid-pqunotxp>Restaurant à Nancy</span></a><div class="vue" data-devoiler="0" style="view-transition-name:capture-le-bouillon-rousselet" data-astro-cid-pqunotxp><img src="/_astro/le-bouillon-rousselet.Dsgh2mxn_14uyuU.webp" srcset="/_astro/le-bouillon-rousselet.Dsgh2mxn_Z1UatyU.webp 480w, /_astro/le-bouillon-rousselet.Dsgh2mxn_Z1mgHaB.webp 640w, /_astro/le-bouillon-rousselet.Dsgh2mxn_kOzmi.webp 960w, /_astro/le-bouillon-rousselet.Dsgh2mxn_Lf2Ra.webp 1280w, /_astro/le-bouillon-rousselet.Dsgh2mxn_14uyuU.webp 1904w" alt="Page « À propos » du site Le Bouillon Rousselet" sizes="(min-width: 60rem) 30vw, 90vw" loading="lazy" data-astro-cid-x4tf737y="true" decoding="async" width="1904" height="914"></div></li><li style="--teinte:#c91a08" data-astro-cid-pqunotxp><a href="/realisations/#ouvran" data-astro-cid-pqunotxp><b data-astro-cid-pqunotxp>Ouvran</b><span data-astro-cid-pqunotxp>Portes, fenêtres et menuiserie</span></a><div class="vue" data-devoiler="1" style="view-transition-name:capture-ouvran" data-astro-cid-pqunotxp><img src="/_astro/ouvran.wrHx3qGb_25SGKf.webp" srcset="/_astro/ouvran.wrHx3qGb_Z1bn8Kh.webp 480w, /_astro/ouvran.wrHx3qGb_I5Q7U.webp 640w, /_astro/ouvran.wrHx3qGb_Z1fz1DQ.webp 960w, /_astro/ouvran.wrHx3qGb_Z2wDXOo.webp 1280w, /_astro/ouvran.wrHx3qGb_25SGKf.webp 1920w" alt="Page d’accueil du site Ouvran" sizes="(min-width: 60rem) 30vw, 90vw" loading="lazy" data-astro-cid-x4tf737y="true" decoding="async" width="1920" height="1185"></div></li><li style="--teinte:#d6b56e" data-astro-cid-pqunotxp><a href="/realisations/#optimise-patrimoine" data-astro-cid-pqunotxp><b data-astro-cid-pqunotxp>Optimise Patrimoine</b><span data-astro-cid-pqunotxp>Conseil en gestion de patrimoine</span></a><div class="vue" data-devoiler="2" style="view-transition-name:capture-optimise-patrimoine" data-astro-cid-pqunotxp><img src="/_astro/optimise-patrimoine.CnjIOQsR_Z2huf8J.webp" srcset="/_astro/optimise-patrimoine.CnjIOQsR_1fij3N.webp 480w, /_astro/optimise-patrimoine.CnjIOQsR_ZeBK0v.webp 640w, /_astro/optimise-patrimoine.CnjIOQsR_2dojo4.webp 960w, /_astro/optimise-patrimoine.CnjIOQsR_Zg17Bc.webp 1280w, /_astro/optimise-patrimoine.CnjIOQsR_Z2huf8J.webp 1920w" alt="Page d’accueil du site Optimise Patrimoine" sizes="(min-width: 60rem) 30vw, 90vw" loading="lazy" data-astro-cid-x4tf737y="true" decoding="async" width="1920" height="1095"></div></li></ul></div></section></main><footer class="nuit" data-astro-cid-f5dh2kh2><div class="cadre haut" data-astro-cid-f5dh2kh2><div class="identite" data-astro-cid-f5dh2kh2><a class="marque" href="/" data-astro-cid-f5dh2kh2><svg viewBox="0 0 108 100" aria-hidden="true" focusable="false" data-astro-cid-f7espo7c><path fill="var(--marque)" d="M0 0H34V100H0ZM40 35L68 0H108L68 46H40ZM40 54H68L108 100H68L40 65Z" data-astro-cid-f7espo7c></path></svg>Kontaktcom</a><p data-astro-cid-f5dh2kh2>Agence digitale à Nancy, depuis 2010. Sites internet, vente en ligne et logiciels métier.</p><address data-astro-cid-f5dh2kh2><a href="mailto:contact@kontaktcom.fr" data-astro-cid-f5dh2kh2>contact@kontaktcom.fr</a></address></div><nav aria-label="Pied de page" data-astro-cid-f5dh2kh2><div data-astro-cid-f5dh2kh2><a class="titre" href="/petites-entreprises/" data-astro-cid-f5dh2kh2>Petites entreprises</a><ul data-astro-cid-f5dh2kh2><li data-astro-cid-f5dh2kh2><a href="/petites-entreprises/#kits" data-astro-cid-f5dh2kh2>Kits</a></li><li data-astro-cid-f5dh2kh2><a href="/sites-internet/" data-astro-cid-f5dh2kh2>Sites internet</a></li><li data-astro-cid-f5dh2kh2><a href="/site-e-commerce/" data-astro-cid-f5dh2kh2>Site e-commerce</a></li><li data-astro-cid-f5dh2kh2><a href="/refonte-site-wordpress/" data-astro-cid-f5dh2kh2>Refonte WordPress</a></li></ul></div><div data-astro-cid-f5dh2kh2><a class="titre" href="/pme/" data-astro-cid-f5dh2kh2>PME et organisations</a><ul data-astro-cid-f5dh2kh2><li data-astro-cid-f5dh2kh2><a href="/logiciels-metier/" data-astro-cid-f5dh2kh2>Logiciels métier</a></li><li data-astro-cid-f5dh2kh2><a href="/automatisation-devis-en-ligne/" data-astro-cid-f5dh2kh2>Automatisation et devis en ligne</a></li><li data-astro-cid-f5dh2kh2><a href="/maintenance-site-internet/" data-astro-cid-f5dh2kh2>Maintenance</a></li></ul></div><div data-astro-cid-f5dh2kh2><a class="titre" href="/" data-astro-cid-f5dh2kh2>Kontaktcom</a><ul data-astro-cid-f5dh2kh2><li data-astro-cid-f5dh2kh2><a href="/realisations/" data-astro-cid-f5dh2kh2>Dernières réalisations</a></li><li data-astro-cid-f5dh2kh2><a href="/conseils/" data-astro-cid-f5dh2kh2>Conseils</a></li><li data-astro-cid-f5dh2kh2><a href="/devis/" data-astro-cid-f5dh2kh2>Demander un devis</a></li></ul></div></nav></div><svg class="horizon" viewBox="0 0 1600 170" preserveAspectRatio="xMidYMax slice" aria-hidden="true" focusable="false" data-astro-cid-f5dh2kh2><path d="M-10 170V96l5 -18q1-4 5-4H38v-9h7v9H52q4 0 5 4L62 96V96l12 -18H98v-9h7v9H104L116 96V96l5 -18q1-4 5-4H138v-9h7v9H178q4 0 5 4L188 96V104l5 -18q1-4 5-4H236v-9h7v9H250q4 0 5 4L260 104V144h5V96l12 -18H285v-9h7v9H319L331 96V122l5 -18q1-4 5-4H379v-9h7v9H393q4 0 5 4L403 122V114l5 -18q1-4 5-4H419v-9h7v9H447q4 0 5 4L457 114V104L508 80v-22h2v22L561 104V144h5V104l5 -18q1-4 5-4H586v-9h7v9H622q4 0 5 4L632 104V114l5 -18q1-4 5-4H654v-9h7v9H694q4 0 5 4L704 114V96l12 -18H744v-9h7v9H752L764 96V122l5 -18q1-4 5-4H784v-9h7v9H820q4 0 5 4L830 122V144h5V81L879 81V110h6V68L949 68V110h6V83L999 69V110h6V68L1049 68V110h6V65L1119 79V110h6V36H1156v-20h2v20H1189V110h6V67L1259 53V110h6V52L1309 52V110h6V39L1367 39V110h6V40L1437 40V110h6V47L1495 47V110h6V92L1559 78V110h6V84L1609 84V110h6V170z" data-astro-cid-f5dh2kh2></path><path class="lumieres" d="M38 106h7v10h-7zM78 106h7v10h-7zM164 106h7v10h-7zM132 127h7v10h-7zM220 114h7v10h-7zM236 114h7v10h-7zM204 135h7v10h-7zM220 135h7v10h-7zM236 135h7v10h-7zM294 106h7v10h-7zM310 106h7v10h-7zM278 127h7v10h-7zM294 127h7v10h-7zM348 132h7v10h-7zM434 124h7v10h-7zM472 116h7v12h-7zM488 116h7v12h-7zM506 116h7v12h-7zM540 116h7v12h-7zM612 114h7v10h-7zM580 135h7v10h-7zM596 135h7v10h-7zM612 135h7v10h-7zM648 124h7v10h-7zM664 124h7v10h-7zM714 106h7v10h-7zM730 106h7v10h-7zM746 106h7v10h-7zM714 127h7v10h-7zM778 132h7v10h-7zM846 105h4v5h-4zM855 105h4v5h-4zM846 117h4v5h-4zM855 117h4v5h-4zM864 117h4v5h-4zM846 129h4v5h-4zM864 129h4v5h-4zM897 92h4v5h-4zM906 92h4v5h-4zM933 92h4v5h-4zM897 116h4v5h-4zM906 116h4v5h-4zM915 116h4v5h-4zM933 116h4v5h-4zM924 140h4v5h-4zM915 152h4v5h-4zM924 152h4v5h-4zM975 93h4v5h-4zM984 93h4v5h-4zM966 105h4v5h-4zM966 117h4v5h-4zM975 117h4v5h-4zM966 129h4v5h-4zM975 153h4v5h-4zM984 153h4v5h-4zM1034 92h4v5h-4zM1025 104h4v5h-4zM1016 140h4v5h-4zM1076 89h4v5h-4zM1085 89h4v5h-4zM1094 89h4v5h-4zM1103 89h4v5h-4zM1067 101h4v5h-4zM1085 101h4v5h-4zM1067 125h4v5h-4zM1076 125h4v5h-4zM1085 125h4v5h-4zM1103 125h4v5h-4zM1067 149h4v5h-4zM1103 149h4v5h-4zM1137 52h4v5h-4zM1155 52h4v5h-4zM1173 64h4v5h-4zM1137 76h4v5h-4zM1146 88h4v5h-4zM1155 88h4v5h-4zM1173 88h4v5h-4zM1137 100h4v5h-4zM1173 100h4v5h-4zM1164 112h4v5h-4zM1173 112h4v5h-4zM1146 124h4v5h-4zM1173 124h4v5h-4zM1146 136h4v5h-4zM1155 136h4v5h-4zM1173 136h4v5h-4zM1146 148h4v5h-4zM1155 148h4v5h-4zM1164 148h4v5h-4zM1225 77h4v5h-4zM1243 77h4v5h-4zM1207 89h4v5h-4zM1234 89h4v5h-4zM1243 89h4v5h-4zM1207 101h4v5h-4zM1234 113h4v5h-4zM1216 125h4v5h-4zM1225 149h4v5h-4zM1294 88h4v5h-4zM1294 100h4v5h-4zM1276 112h4v5h-4zM1294 124h4v5h-4zM1285 136h4v5h-4zM1276 148h4v5h-4zM1285 148h4v5h-4zM1334 99h4v5h-4zM1326 111h4v5h-4zM1334 123h4v5h-4zM1344 123h4v5h-4zM1326 135h4v5h-4zM1352 135h4v5h-4zM1326 147h4v5h-4zM1352 147h4v5h-4zM1403 64h4v5h-4zM1403 76h4v5h-4zM1421 76h4v5h-4zM1421 88h4v5h-4zM1385 100h4v5h-4zM1412 100h4v5h-4zM1385 112h4v5h-4zM1394 112h4v5h-4zM1403 112h4v5h-4zM1421 112h4v5h-4zM1385 124h4v5h-4zM1403 124h4v5h-4zM1421 124h4v5h-4zM1394 136h4v5h-4zM1403 136h4v5h-4zM1412 148h4v5h-4zM1421 148h4v5h-4zM1480 71h4v5h-4zM1480 83h4v5h-4zM1454 95h4v5h-4zM1472 95h4v5h-4zM1462 107h4v5h-4zM1472 107h4v5h-4zM1454 119h4v5h-4zM1462 119h4v5h-4zM1462 131h4v5h-4zM1454 143h4v5h-4zM1462 143h4v5h-4zM1528 102h4v5h-4zM1537 102h4v5h-4zM1546 102h4v5h-4zM1510 114h4v5h-4zM1546 114h4v5h-4zM1510 126h4v5h-4zM1519 126h4v5h-4zM1510 138h4v5h-4zM1519 138h4v5h-4zM1510 150h4v5h-4zM1576 108h4v5h-4zM1585 120h4v5h-4zM1594 120h4v5h-4zM1585 132h4v5h-4z" data-astro-cid-f5dh2kh2></path></svg><div class="base" data-astro-cid-f5dh2kh2><div class="cadre" data-astro-cid-f5dh2kh2><p data-astro-cid-f5dh2kh2>© 2026 Kontaktcom, Aloïs Bour EI</p><ul data-astro-cid-f5dh2kh2><li data-astro-cid-f5dh2kh2><a href="/mentions-legales/" data-astro-cid-f5dh2kh2>Mentions légales</a></li><li data-astro-cid-f5dh2kh2><a href="/confidentialite/" data-astro-cid-f5dh2kh2>Confidentialité</a></li></ul></div></div></footer><a class="remonter" href="#haut" aria-label="Remonter en haut de la page" data-astro-cid-6mmfg2tx><svg viewBox="0 0 24 24" aria-hidden="true" data-astro-cid-6mmfg2tx><path d="M12 19V5m-6 6 6-6 6 6" data-astro-cid-6mmfg2tx></path></svg></a><script type="module">document.querySelector(`.remonter`)?.addEventListener(`click`,e=>{e.preventDefault(),scrollTo({top:0,behavior:matchMedia(`(prefers-reduced-motion: reduce)`).matches?`instant`:`smooth`}),document.querySelector(`.evitement`)?.focus({preventScroll:!0}),document.activeElement?.blur()});</script><script type="module">var e=[{clipPath:`inset(100% 0 0 0)`},{clipPath:`inset(0)`}],t=[{opacity:0,transform:`translateY(1.25rem)`},{opacity:1,transform:`none`}],n=e=>e.matches(`ul, ol`)||e.querySelector(`:scope > :is(h2, ul, ol)`)?[...e.children].flatMap(e.matches(`ul, ol`)?e=>[e]:n):[e];if(!matchMedia(`(prefers-reduced-motion: reduce)`).matches){let r=new Map,i=new IntersectionObserver(e=>{let t=0;for(let{isIntersecting:n,target:a}of e){if(!n)continue;let e=r.get(a);a.hasAttribute(`data-devoiler`)||e?.effect?.updateTiming({delay:Math.min(t++,5)*60}),e?.play(),r.delete(a),i.unobserve(a)}},{rootMargin:`0px 0px -8% 0px`}),a=(e,t,n)=>{for(let a of e.filter(e=>e.getBoundingClientRect().top>innerHeight)){let e=a.animate(t,{duration:600,delay:n(a),easing:`cubic-bezier(0.2, 0.75, 0.2, 1)`,fill:`backwards`});e.pause(),r.set(a,e),i.observe(a)}};a([...document.querySelectorAll(`[data-devoiler]`)],e,e=>Number(e.dataset.devoiler)*60),a([...document.querySelectorAll(`main :is(section, aside) .cadre`)].filter(e=>!e.closest(`.kc`)).flatMap(e=>[...e.children].flatMap(n)).filter(e=>!e.matches(`:has([data-devoiler]), script, style, input`)),t,()=>0),addEventListener(`beforeprint`,()=>r.forEach(e=>e.finish()))}</script></body></html>