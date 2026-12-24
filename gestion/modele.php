<?php if (!function_exists('cadre')) { http_response_code(404); exit; } ?>
<!DOCTYPE html><html lang="fr" data-astro-cid-hkbrpulz><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>KC-TITRE | Kontaktcom</title><meta name="description" content="KC-RESUME"><meta name="theme-color" content="#080808"><link rel="icon" href="/favicon.svg" type="image/svg+xml"><link rel="apple-touch-icon" href="/apple-touch-icon.png"><link rel="preload" href="/_astro/instrument-sans-latin-wght-normal.BbzFLZTg.woff2" as="font" type="font/woff2" crossorigin><meta property="og:type" content="article"><meta property="og:locale" content="fr_FR"><meta property="og:site_name" content="Kontaktcom"><meta property="og:title" content="KC-TITRE | Kontaktcom"><meta property="og:description" content="KC-RESUME"><meta name="robots" content="noindex"><link rel="sitemap" href="/sitemap-index.xml"><meta property="og:url" content="https://kontaktcom.fr/gestion/modele/"><meta property="og:image" content="https://kontaktcom.fr/og.jpg"><meta property="og:image:width" content="1200"><meta property="og:image:height" content="630"><meta property="og:image:alt" content="Kontaktcom, agence digitale à Nancy : boutiques et tours de verre au crépuscule"><meta name="twitter:card" content="summary_large_image"><script type="application/ld+json">{"@context":"https://schema.org","@graph":[{"@type":"Article","headline":"KC-TITRE","description":"KC-RESUME","inLanguage":"fr","datePublished":"2026-01-01","dateModified":"2026-01-01","image":"https://kontaktcom.fr/og.jpg","mainEntityOfPage":"https://kontaktcom.fr/gestion/modele/","author":{"@type":"Organization","name":"Kontaktcom","url":"https://kontaktcom.fr/"},"publisher":{"@type":"Organization","@id":"https://kontaktcom.fr/#kontaktcom","name":"Kontaktcom","logo":"https://kontaktcom.fr/logo.png"}}]}</script><script>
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
.appel-devis[data-astro-cid-eduygsij] {
  background: var(--fond);
  padding-block: clamp(3rem, 6vw, 6rem);
}

.cadre[data-astro-cid-eduygsij] {
  display: grid;
  gap: 1.75rem;
  justify-items: start;
}

h2[data-astro-cid-eduygsij] {
  font-size: clamp(2rem, 4vw, 3.75rem);
  max-width: 24ch;
}

.bouton[data-astro-cid-eduygsij] {
  gap: 1em;
  min-height: 3.5rem;
  font-size: var(--kc-bouton);
}

.bouton[data-astro-cid-eduygsij] svg[data-astro-cid-eduygsij] {
  width: 1.15em;
  height: 1.15em;
  flex: none;
}

@media (width <= 32rem) {
  .bouton[data-astro-cid-eduygsij] {
    width: 100%;
  }
}

@media (width >= 60rem) {
  .cadre[data-astro-cid-eduygsij] {
    grid-template-columns: minmax(0, 1fr) auto;
    align-items: center;
    gap: 4rem;
  }
}
.page[data-astro-cid-bnohfldf] {
  display: grid;
  gap: 2.5rem;
  padding-block: clamp(2.5rem, 5vw, 4.5rem) var(--bloc);
}

.sommaire[data-astro-cid-bnohfldf] p[data-astro-cid-bnohfldf] {
  font-weight: var(--demi);
}

.sommaire[data-astro-cid-bnohfldf] ol[data-astro-cid-bnohfldf] {
  margin-top: .6rem;
  border-top: 1px solid var(--filet);
}

.sommaire[data-astro-cid-bnohfldf] a[data-astro-cid-bnohfldf] {
  display: flex;
  align-items: center;
  min-height: 2.75rem;
  padding-block: .4rem;
  border-bottom: 1px solid var(--filet);
  font-size: var(--t-ui);
  line-height: 1.35;
  color: var(--texte-2);
  text-decoration: none;
}

.autres[data-astro-cid-bnohfldf] {
  background: var(--surface);
}

.tete[data-astro-cid-bnohfldf], .corps[data-astro-cid-bnohfldf] {
  max-width: 40rem;
  min-width: 0;
}

.corps[data-astro-cid-bnohfldf] {
  font-size: var(--t-lecture);
}

.corps[data-astro-cid-bnohfldf] > h2:first-child {
  margin-top: 0;
}

.date[data-astro-cid-bnohfldf] {
  font-size: var(--t-ui);
  color: var(--texte-2);
}

.date[data-astro-cid-bnohfldf] + .bref[data-astro-cid-bnohfldf] {
  margin-top: 1rem;
}

.bref[data-astro-cid-bnohfldf] {
  padding: clamp(1.25rem, 3vw, 2rem);
  border-radius: var(--rayon-grand);
  background: var(--surface);
}

.bref[data-astro-cid-bnohfldf] h2[data-astro-cid-bnohfldf] {
  font-size: var(--t-inter);
}

.bref[data-astro-cid-bnohfldf] p[data-astro-cid-bnohfldf] {
  margin-top: .5rem;
  font-size: var(--t-appui);
}

.corps[data-astro-cid-bnohfldf] > h2 {
  margin: 3.25rem 0 1rem;
  font-size: var(--t-sous);
}

.corps[data-astro-cid-bnohfldf] > h3 {
  margin: 2rem 0 .4rem;
}

.corps[data-astro-cid-bnohfldf] > p + p {
  margin-top: 1rem;
}

.corps[data-astro-cid-bnohfldf] > ul, .corps[data-astro-cid-bnohfldf] > ol {
  margin-block: 1rem;
  padding-left: 1.35rem;
  list-style: outside;
}

.corps[data-astro-cid-bnohfldf] > ol {
  list-style: decimal;
}

.corps[data-astro-cid-bnohfldf] li + li {
  margin-top: .5rem;
}

.corps[data-astro-cid-bnohfldf] li::marker {
  color: var(--texte-2);
}

.corps[data-astro-cid-bnohfldf] > table {
  width: 100%;
  margin-block: 1.5rem;
  border-collapse: collapse;
  border-top: 1px solid var(--filet);
}

.corps[data-astro-cid-bnohfldf] caption {
  padding-bottom: .75rem;
  text-align: left;
  font-weight: var(--demi);
}

.corps[data-astro-cid-bnohfldf] th, .corps[data-astro-cid-bnohfldf] td {
  padding: .85rem 1rem .85rem 0;
  border-bottom: 1px solid var(--filet);
  text-align: left;
  vertical-align: top;
  line-height: 1.45;
}

.corps[data-astro-cid-bnohfldf] thead th {
  font-size: var(--t-ui);
  font-weight: var(--fine);
  color: var(--texte-2);
}

.corps[data-astro-cid-bnohfldf] tbody th {
  width: 42%;
  font-weight: var(--demi);
}

.corps[data-astro-cid-bnohfldf] > .exemple {
  margin-block: 1.75rem;
  padding: .2rem 0 .2rem 1.5rem;
  border-left: 1px solid var(--encre);
}

.corps[data-astro-cid-bnohfldf] .exemple p + p {
  margin-top: .75rem;
}

.corps[data-astro-cid-bnohfldf] > .source {
  font-size: var(--t-ui);
  color: var(--texte-2);
}

@media (hover: hover) {
  .sommaire[data-astro-cid-bnohfldf] a[data-astro-cid-bnohfldf]:hover {
    color: var(--encre);
  }
}

@media (width >= 62rem) {
  .page[data-astro-cid-bnohfldf] {
    grid-template-columns: 17rem minmax(0, 1fr);
    gap: 3.25rem 5rem;
  }

  .tete[data-astro-cid-bnohfldf], .corps[data-astro-cid-bnohfldf] {
    grid-column: 2;
  }

  .sommaire[data-astro-cid-bnohfldf] {
    grid-area: 1 / 1 / 3 / 2;
    position: sticky;
    top: calc(var(--entete) + 2rem);
    align-self: start;
  }
}
.kc[data-astro-cid-y2oua2eg] {
  background: radial-gradient(ellipse at 75% 42%,var(--kc-ciel),transparent 48%),linear-gradient(var(--kc-nuit),var(--kc-horizon));
  color: var(--blanc);
  overflow: hidden;
  padding: 0 var(--gouttiere);
}

.kc-main[data-astro-cid-y2oua2eg], .kc-links[data-astro-cid-y2oua2eg] {
  max-width: var(--kc-largeur);
  margin: auto;
  display: grid;
  grid-template-columns: 1fr 1fr;
  align-items: center;
}

.kc-main[data-astro-cid-y2oua2eg] {
  min-height: clamp(34rem,calc(100svh - var(--entete) - var(--kc-bandeau)),52rem);
}

.kc-copy[data-astro-cid-y2oua2eg] {
  position: relative;
  z-index: 1;
  padding: 4rem 0;
}

.kc-tag[data-astro-cid-y2oua2eg] {
  display: flex;
  align-items: center;
  gap: .8rem;
  font-size: var(--kc-legende);
  font-weight: var(--fine);
  letter-spacing: 0;
  color: var(--kc-intro);
}

.kc-tag[data-astro-cid-y2oua2eg]:before {
  content: "";
  flex: none;
  width: 2.4rem;
  height: 2px;
  background: var(--blanc);
}

.kc[data-astro-cid-y2oua2eg] h1[data-astro-cid-y2oua2eg] {
  font-size: var(--kc-titre);
  font-weight: var(--kc-graisse);
  letter-spacing: var(--serre);
  line-height: var(--kc-ligne);
  margin: 1.6rem 0;
}

.kc[data-astro-cid-y2oua2eg] h1[data-astro-cid-y2oua2eg] .kc-tag[data-astro-cid-y2oua2eg] {
  margin-bottom: 1.6rem;
  line-height: 1.6;
  white-space: normal;
  text-wrap: pretty;
}

.kc[data-astro-cid-y2oua2eg]:not(.compact) h1[data-astro-cid-y2oua2eg] {
  margin-top: 0;
}

.kc-intro[data-astro-cid-y2oua2eg] {
  max-width: 25em;
  width: 92%;
  font-size: var(--kc-texte);
  color: var(--kc-intro);
  line-height: var(--kc-ligne-intro);
}

.kc[data-astro-cid-y2oua2eg] a[data-astro-cid-y2oua2eg] {
  color: inherit;
  text-decoration: none;
}

.kc-actions[data-astro-cid-y2oua2eg] {
  display: flex;
  align-items: center;
  gap: clamp(1rem, 2.2vw, 2.5rem);
  margin-top: 2.3rem;
  flex-wrap: wrap;
  font-weight: var(--kc-fort);
  font-size: var(--kc-bouton);
}

.kc-actions[data-astro-cid-y2oua2eg] a[data-astro-cid-y2oua2eg]:first-child {
  background: var(--kc-action);
  color: var(--kc-encre);
  padding: .9em 1.35em;
  border-radius: var(--capsule);
  display: flex;
  align-items: center;
  gap: 1em;
  transition: background var(--net);
}

.kc-actions[data-astro-cid-y2oua2eg] a[data-astro-cid-y2oua2eg]:first-child:hover {
  background: var(--kc-survol);
}

.kc-actions[data-astro-cid-y2oua2eg] a[data-astro-cid-y2oua2eg]:last-child {
  padding: .25em 0;
  border-bottom: 1px solid var(--kc-lien);
}

.kc-actions[data-astro-cid-y2oua2eg] a[data-astro-cid-y2oua2eg]:last-child:hover {
  border-color: var(--blanc);
}

.kc-arrow[data-astro-cid-y2oua2eg] {
  width: 1.15em;
  height: 1.15em;
  flex: none;
}

.kc-pause[data-astro-cid-y2oua2eg] svg[data-astro-cid-y2oua2eg] {
  width: 1.125rem;
  height: 1.125rem;
  margin: auto;
}

.kc-play[data-astro-cid-y2oua2eg], .kc-stop[data-astro-cid-y2oua2eg] .kc-bars[data-astro-cid-y2oua2eg] {
  display: none;
}

.kc-stop[data-astro-cid-y2oua2eg] .kc-play[data-astro-cid-y2oua2eg] {
  display: inline;
}

.kc-art[data-astro-cid-y2oua2eg] {
  position: relative;
  min-width: 0;
  align-self: stretch;
}

.kc-sky[data-astro-cid-y2oua2eg] {
  position: absolute;
  inset: -5% -14% -5% -7%;
  display: grid;
  align-content: center;
  mask-image: radial-gradient(closest-side, #000 69%, #0000 100%);
}

.kc-sky[data-astro-cid-y2oua2eg] svg {
  width: 100%;
  height: auto;
  max-height: min(50vw, 48rem);
  overflow: visible;
}

.kc-pause[data-astro-cid-y2oua2eg] {
  position: absolute;
  right: 0;
  bottom: 1.3rem;
  width: var(--cible);
  height: var(--cible);
  border-radius: 50%;
  border: 1px solid var(--kc-bord);
  color: var(--blanc);
  background: var(--kc-nuit);
  cursor: pointer;
  padding: 0;
}

.kc-links[data-astro-cid-y2oua2eg] {
  border-top: 1px solid var(--kc-filet);
  min-height: var(--kc-bandeau);
}

.kc-links[data-astro-cid-y2oua2eg] a[data-astro-cid-y2oua2eg] {
  display: flex;
  align-items: center;
  gap: 1rem;
  font-size: var(--kc-parcours);
  letter-spacing: var(--kc-serre-liens);
  font-weight: var(--fine);
  min-height: 3rem;
  padding-right: 2.5rem;
}

.kc-links[data-astro-cid-y2oua2eg] a[data-astro-cid-y2oua2eg] + a[data-astro-cid-y2oua2eg] {
  border-left: 1px solid var(--kc-filet);
  padding: 0 0 0 2.5rem;
}

.kc-links[data-astro-cid-y2oua2eg] .kc-arrow[data-astro-cid-y2oua2eg] {
  margin-left: auto;
}

.kc-links[data-astro-cid-y2oua2eg] a[data-astro-cid-y2oua2eg]:hover {
  color: var(--kc-action);
}

.kc[data-astro-cid-y2oua2eg] [data-astro-cid-y2oua2eg]:focus-visible {
  outline: 2px solid var(--kc-focus);
  outline-offset: 4px;
}

.kc[data-astro-cid-y2oua2eg] .kc-trace {
  stroke-dasharray: 6 94;
  stroke-linecap: round;
}

@media (prefers-reduced-motion: no-preference) {
  .kc-sky[data-astro-cid-y2oua2eg] {
    transition: transform var(--kc-parallaxe) ease-out;
  }

  .kc[data-astro-cid-y2oua2eg] .kc-trace {
    animation: kc-drive var(--kc-trajet) linear infinite;
  }

  .kc[data-astro-cid-y2oua2eg] .kc-rise {
    animation: kc-build var(--kc-entree) var(--kc-courbe) backwards;
  }

  .kc[data-astro-cid-y2oua2eg] .kc-fil {
    stroke-dasharray: 1;
    animation: kc-relier var(--kc-entree) var(--kc-courbe) 1.5s backwards;
  }

  .kc-stop[data-astro-cid-y2oua2eg] .kc-fil, .kc-stop[data-astro-cid-y2oua2eg] .kc-trace, .kc-away[data-astro-cid-y2oua2eg] .kc-trace, .kc-stop[data-astro-cid-y2oua2eg] .kc-rise {
    animation-play-state: paused;
  }

  .kc[data-astro-cid-y2oua2eg] a[data-astro-cid-y2oua2eg] .kc-arrow[data-astro-cid-y2oua2eg] {
    transition: transform var(--net);
  }

  .kc[data-astro-cid-y2oua2eg] a[data-astro-cid-y2oua2eg]:hover .kc-arrow[data-astro-cid-y2oua2eg] {
    transform: translate(3px, -3px);
  }
}

@keyframes kc-relier {
  from {
    stroke-dashoffset: 1px;
  }
}

@keyframes kc-drive {
  to {
    stroke-dashoffset: -100px;
  }
}

@keyframes kc-build {
  from {
    transform: scaleY(.04);
    opacity: 0;
  }
}

@media (prefers-reduced-motion: reduce) {
  .kc-pause[data-astro-cid-y2oua2eg] {
    display: none;
  }

  .kc-sky[data-astro-cid-y2oua2eg] {
    transform: none !important;
  }
}

@media (width <= 54rem) {
  .kc-main[data-astro-cid-y2oua2eg], .kc-links[data-astro-cid-y2oua2eg] {
    display: block;
    min-height: 0;
  }

  .kc-copy[data-astro-cid-y2oua2eg] {
    padding: 2.4rem 0 0;
  }

  .kc[data-astro-cid-y2oua2eg] h1[data-astro-cid-y2oua2eg] {
    font-size: var(--kc-titre-mobile);
    margin: 1rem 0;
  }

  .kc-tag[data-astro-cid-y2oua2eg] {
    font-size: var(--kc-legende-mobile);
  }

  .kc[data-astro-cid-y2oua2eg] h1[data-astro-cid-y2oua2eg] .kc-tag[data-astro-cid-y2oua2eg] {
    margin-bottom: 1rem;
  }

  .kc-intro[data-astro-cid-y2oua2eg] {
    width: 100%;
    max-width: 32rem;
  }

  .kc-actions[data-astro-cid-y2oua2eg] {
    margin-top: 1.4rem;
    font-size: var(--kc-bouton-mobile);
    gap: 1.1rem;
  }

  .kc-actions[data-astro-cid-y2oua2eg] a[data-astro-cid-y2oua2eg]:first-child {
    padding: 1em 1.1em;
    gap: .5em;
  }

  .kc-art[data-astro-cid-y2oua2eg] {
    height: min(84vw, 26rem);
  }

  .kc-sky[data-astro-cid-y2oua2eg] {
    inset: 0 -12%;
    justify-items: center;
  }

  .kc-sky[data-astro-cid-y2oua2eg] svg {
    max-width: 38rem;
    max-height: min(89vw, 28rem);
  }

  .kc-links[data-astro-cid-y2oua2eg] a[data-astro-cid-y2oua2eg], .kc-links[data-astro-cid-y2oua2eg] a[data-astro-cid-y2oua2eg] + a[data-astro-cid-y2oua2eg] {
    min-height: 4.7rem;
    border-left: 0;
    padding: 0;
    gap: .75rem;
  }

  .kc-links[data-astro-cid-y2oua2eg] a[data-astro-cid-y2oua2eg] + a[data-astro-cid-y2oua2eg] {
    border-top: 1px solid var(--kc-filet);
  }
}

.interieur[data-astro-cid-y2oua2eg] .kc-main[data-astro-cid-y2oua2eg] {
  min-height: clamp(32rem, 73svh, 48rem);
  grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
}

.interieur[data-astro-cid-y2oua2eg] h1[data-astro-cid-y2oua2eg] {
  font-size: var(--kc-titre-page);
  white-space: normal;
  text-wrap: balance;
}

.interieur[data-astro-cid-y2oua2eg]:not(.compact) h1[data-astro-cid-y2oua2eg] .kc-accent[data-astro-cid-y2oua2eg] {
  display: block;
}

.interieur[data-astro-cid-y2oua2eg] .kc-tag[data-astro-cid-y2oua2eg], .interieur[data-astro-cid-y2oua2eg] h1[data-astro-cid-y2oua2eg] .kc-tag[data-astro-cid-y2oua2eg] {
  line-height: 1.5;
}

.kc-suite[data-astro-cid-y2oua2eg] {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 1.5rem;
  margin-top: 2rem;
}

.kc-suite[data-astro-cid-y2oua2eg] .bouton {
  padding: .9em 1.35em;
  font-size: var(--kc-bouton);
}

.kc-suite[data-astro-cid-y2oua2eg] .lien {
  color: var(--blanc);
}

.compact[data-astro-cid-y2oua2eg] .kc-main[data-astro-cid-y2oua2eg] {
  display: block;
  min-height: 0;
}

.compact[data-astro-cid-y2oua2eg] .kc-copy[data-astro-cid-y2oua2eg] {
  max-width: 62rem;
  padding-block: clamp(2rem, 5vw, 5rem);
}

.compact[data-astro-cid-y2oua2eg] h1[data-astro-cid-y2oua2eg] {
  font-size: var(--t-page);
}

@media (width <= 54rem) {
  .interieur[data-astro-cid-y2oua2eg] .kc-main[data-astro-cid-y2oua2eg] {
    min-height: 0;
  }

  .interieur[data-astro-cid-y2oua2eg]:not(.compact) h1[data-astro-cid-y2oua2eg] {
    font-size: var(--kc-titre-page-mobile);
  }

  .kc-suite[data-astro-cid-y2oua2eg] {
    gap: 1rem;
    margin-top: 1.35rem;
  }

  .kc-suite[data-astro-cid-y2oua2eg] .bouton {
    font-size: var(--kc-bouton-mobile);
  }
}
</style></head><body id="haut" data-univers="commun" data-astro-cid-hkbrpulz><a class="evitement" href="#contenu" data-astro-cid-hkbrpulz>Aller au contenu</a><header data-astro-cid-3axb2k7x><div class="barre" data-astro-cid-3axb2k7x><a class="marque" href="/" data-astro-cid-3axb2k7x><svg viewBox="0 0 108 100" aria-hidden="true" focusable="false" data-astro-cid-f7espo7c><path fill="var(--marque)" d="M0 0H34V100H0ZM40 35L68 0H108L68 46H40ZM40 54H68L108 100H68L40 65Z" data-astro-cid-f7espo7c></path></svg>Kontaktcom</a><nav class="large" aria-label="Navigation principale" data-astro-cid-3axb2k7x><ul class="choix" data-astro-cid-3axb2k7x><li data-astro-cid-3axb2k7x><a href="/petites-entreprises/" data-astro-cid-3axb2k7x>Petites entreprises</a></li><li data-astro-cid-3axb2k7x><a href="/pme/" data-astro-cid-3axb2k7x>PME et organisations</a></li></ul></nav><a class="devis" href="/devis/" aria-label="Demander un devis" data-astro-cid-3axb2k7x><span class="long" data-astro-cid-3axb2k7x>Demander un devis</span><span class="court" data-astro-cid-3axb2k7x>Devis</span></a><button class="ouvrir" type="button" popovertarget="menu" data-astro-cid-3axb2k7x><span class="mot" data-astro-cid-3axb2k7x><span class="fermee" data-astro-cid-3axb2k7x>Menu</span><span class="ouverte" data-astro-cid-3axb2k7x>Fermer</span></span><span class="traits" aria-hidden="true" data-astro-cid-3axb2k7x></span></button></div><nav id="menu" popover aria-label="Toutes les pages" data-astro-cid-3axb2k7x><div class="groupes" data-astro-cid-3axb2k7x><div data-astro-cid-3axb2k7x><a class="groupe" href="/petites-entreprises/" data-astro-cid-3axb2k7x>Petites entreprises</a><ul data-astro-cid-3axb2k7x><li data-astro-cid-3axb2k7x><a href="/petites-entreprises/#kits" data-astro-cid-3axb2k7x>Kits</a></li><li data-astro-cid-3axb2k7x><a href="/sites-internet/" data-astro-cid-3axb2k7x>Sites internet</a></li><li data-astro-cid-3axb2k7x><a href="/site-e-commerce/" data-astro-cid-3axb2k7x>Site e-commerce</a></li><li data-astro-cid-3axb2k7x><a href="/refonte-site-wordpress/" data-astro-cid-3axb2k7x>Refonte WordPress</a></li></ul></div><div data-astro-cid-3axb2k7x><a class="groupe" href="/pme/" data-astro-cid-3axb2k7x>PME et organisations</a><ul data-astro-cid-3axb2k7x><li data-astro-cid-3axb2k7x><a href="/logiciels-metier/" data-astro-cid-3axb2k7x>Logiciels métier</a></li><li data-astro-cid-3axb2k7x><a href="/automatisation-devis-en-ligne/" data-astro-cid-3axb2k7x>Automatisation et devis en ligne</a></li><li data-astro-cid-3axb2k7x><a href="/maintenance-site-internet/" data-astro-cid-3axb2k7x>Maintenance</a></li></ul></div><div data-astro-cid-3axb2k7x><a class="groupe" href="/" data-astro-cid-3axb2k7x>Accueil</a><ul data-astro-cid-3axb2k7x><li data-astro-cid-3axb2k7x><a href="/realisations/" data-astro-cid-3axb2k7x>Dernières réalisations</a></li><li data-astro-cid-3axb2k7x><a href="/conseils/" data-astro-cid-3axb2k7x>Conseils</a></li><li data-astro-cid-3axb2k7x><a href="/devis/" data-astro-cid-3axb2k7x>Demander un devis</a></li></ul></div></div><button type="button" popovertarget="menu" popovertargetaction="hide" data-astro-cid-3axb2k7x>Fermer le menu</button></nav></header><main id="contenu" tabindex="-1" data-astro-cid-hkbrpulz><section class="kc interieur compact" aria-labelledby="kc-titre" data-astro-cid-y2oua2eg><div class="kc-main" data-astro-cid-y2oua2eg><div class="kc-copy" data-astro-cid-y2oua2eg><p class="kc-tag" data-astro-cid-y2oua2eg>Conseils</p><h1 id="kc-titre" data-astro-cid-y2oua2eg>KC-TITRE</h1><p class="kc-intro" data-astro-cid-y2oua2eg>KC-RESUME</p><div class="kc-suite" data-astro-cid-y2oua2eg></div></div></div></section><script type="module">var e=document.querySelector(`.kc`),t=e?.querySelector(`.kc-pause`);if(e&&t){t.hidden=!1,t.onclick=()=>{let n=e.classList.toggle(`kc-stop`);t.setAttribute(`aria-label`,n?`Reprendre l’animation`:`Suspendre l’animation`)},new IntersectionObserver(([t])=>e.classList.toggle(`kc-away`,!t.isIntersecting)).observe(e);let n=e.querySelector(`.kc-sky`);e.onpointermove=t=>{if(t.pointerType!==`mouse`||e.classList.contains(`kc-stop`))return;let r=e.getBoundingClientRect();n.style.transform=`translate(`+((t.clientX-r.left)/r.width-.5)*24+`px,`+((t.clientY-r.top)/r.height-.5)*18+`px)`},e.onpointerleave=()=>n.style.transform=``}</script><article class="cadre page" data-astro-cid-bnohfldf><div class="tete" data-astro-cid-bnohfldf><div class="bref" data-astro-cid-bnohfldf><h2 data-astro-cid-bnohfldf>En bref</h2><p data-astro-cid-bnohfldf>KC-BREF</p></div></div><nav class="sommaire" aria-label="Dans cet article" data-astro-cid-bnohfldf><p data-astro-cid-bnohfldf>Dans cet article</p><ol data-astro-cid-bnohfldf><li data-astro-cid-bnohfldf><a href="#kc-sommaire" data-astro-cid-bnohfldf>KC-SOMMAIRE</a></li></ol></nav><div class="corps" data-astro-cid-bnohfldf><h2 id="kc-sommaire">KC-SOMMAIRE</h2>KC-CORPS</div></article><section class="section autres" data-astro-cid-bnohfldf><div class="cadre duo" data-astro-cid-bnohfldf><div data-astro-cid-bnohfldf><h2 data-astro-cid-bnohfldf>À lire aussi</h2><a class="lien" href="/conseils/" data-astro-cid-bnohfldf>Tous les conseils</a></div><ul class="lignes" data-astro-cid-bnohfldf><li data-astro-cid-bnohfldf><h3 data-astro-cid-bnohfldf><a href="/conseils/cout-site-internet-artisan/" data-astro-cid-bnohfldf>Combien coûte un site internet pour un artisan ?</a></h3><p data-astro-cid-bnohfldf>Les fourchettes publiées par France Num, ce qui fait varier le prix et comment comparer deux devis.</p></li><li data-astro-cid-bnohfldf><h3 data-astro-cid-bnohfldf><a href="/conseils/automatiser-gestion-devis/" data-astro-cid-bnohfldf>Automatiser la gestion de ses devis</a></h3><p data-astro-cid-bnohfldf>Ce qui peut se faire tout seul, ce qui doit rester entre vos mains, et par où commencer.</p></li><li data-astro-cid-bnohfldf><h3 data-astro-cid-bnohfldf><a href="/conseils/cout-logiciel-sur-mesure/" data-astro-cid-bnohfldf>Combien coûte un logiciel de gestion sur mesure ?</a></h3><p data-astro-cid-bnohfldf>Ce qui fait varier le prix, et une méthode pour estimer votre budget à partir du temps perdu.</p></li></ul></div></section><section class="appel-devis support-clair" data-astro-cid-eduygsij><div class="cadre" data-astro-cid-eduygsij><div data-astro-cid-eduygsij><h2 data-astro-cid-eduygsij>KC-APPEL-TITRE</h2><p class="chapo" data-astro-cid-eduygsij>KC-APPEL-TEXTE</p></div><a class="bouton" href="/devis/" data-astro-cid-eduygsij>Demander un devis<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-astro-cid-eduygsij><path d="M5 19 19 5M5 5h14v14" data-astro-cid-eduygsij></path></svg></a></div></section></main><footer class="nuit" data-astro-cid-f5dh2kh2><div class="cadre haut" data-astro-cid-f5dh2kh2><div class="identite" data-astro-cid-f5dh2kh2><a class="marque" href="/" data-astro-cid-f5dh2kh2><svg viewBox="0 0 108 100" aria-hidden="true" focusable="false" data-astro-cid-f7espo7c><path fill="var(--marque)" d="M0 0H34V100H0ZM40 35L68 0H108L68 46H40ZM40 54H68L108 100H68L40 65Z" data-astro-cid-f7espo7c></path></svg>Kontaktcom</a><p data-astro-cid-f5dh2kh2>Agence digitale à Nancy, depuis 2010. Sites internet, vente en ligne et logiciels métier.</p><address data-astro-cid-f5dh2kh2><a href="mailto:contact@kontaktcom.fr" data-astro-cid-f5dh2kh2>contact@kontaktcom.fr</a></address></div><nav aria-label="Pied de page" data-astro-cid-f5dh2kh2><div data-astro-cid-f5dh2kh2><a class="titre" href="/petites-entreprises/" data-astro-cid-f5dh2kh2>Petites entreprises</a><ul data-astro-cid-f5dh2kh2><li data-astro-cid-f5dh2kh2><a href="/petites-entreprises/#kits" data-astro-cid-f5dh2kh2>Kits</a></li><li data-astro-cid-f5dh2kh2><a href="/sites-internet/" data-astro-cid-f5dh2kh2>Sites internet</a></li><li data-astro-cid-f5dh2kh2><a href="/site-e-commerce/" data-astro-cid-f5dh2kh2>Site e-commerce</a></li><li data-astro-cid-f5dh2kh2><a href="/refonte-site-wordpress/" data-astro-cid-f5dh2kh2>Refonte WordPress</a></li></ul></div><div data-astro-cid-f5dh2kh2><a class="titre" href="/pme/" data-astro-cid-f5dh2kh2>PME et organisations</a><ul data-astro-cid-f5dh2kh2><li data-astro-cid-f5dh2kh2><a href="/logiciels-metier/" data-astro-cid-f5dh2kh2>Logiciels métier</a></li><li data-astro-cid-f5dh2kh2><a href="/automatisation-devis-en-ligne/" data-astro-cid-f5dh2kh2>Automatisation et devis en ligne</a></li><li data-astro-cid-f5dh2kh2><a href="/maintenance-site-internet/" data-astro-cid-f5dh2kh2>Maintenance</a></li></ul></div><div data-astro-cid-f5dh2kh2><a class="titre" href="/" data-astro-cid-f5dh2kh2>Kontaktcom</a><ul data-astro-cid-f5dh2kh2><li data-astro-cid-f5dh2kh2><a href="/realisations/" data-astro-cid-f5dh2kh2>Dernières réalisations</a></li><li data-astro-cid-f5dh2kh2><a href="/conseils/" data-astro-cid-f5dh2kh2>Conseils</a></li><li data-astro-cid-f5dh2kh2><a href="/devis/" data-astro-cid-f5dh2kh2>Demander un devis</a></li></ul></div></nav></div><svg class="horizon" viewBox="0 0 1600 170" preserveAspectRatio="xMidYMax slice" aria-hidden="true" focusable="false" data-astro-cid-f5dh2kh2><path d="M-10 170V96l5 -18q1-4 5-4H38v-9h7v9H52q4 0 5 4L62 96V96l12 -18H98v-9h7v9H104L116 96V96l5 -18q1-4 5-4H138v-9h7v9H178q4 0 5 4L188 96V104l5 -18q1-4 5-4H236v-9h7v9H250q4 0 5 4L260 104V144h5V96l12 -18H285v-9h7v9H319L331 96V122l5 -18q1-4 5-4H379v-9h7v9H393q4 0 5 4L403 122V114l5 -18q1-4 5-4H419v-9h7v9H447q4 0 5 4L457 114V104L508 80v-22h2v22L561 104V144h5V104l5 -18q1-4 5-4H586v-9h7v9H622q4 0 5 4L632 104V114l5 -18q1-4 5-4H654v-9h7v9H694q4 0 5 4L704 114V96l12 -18H744v-9h7v9H752L764 96V122l5 -18q1-4 5-4H784v-9h7v9H820q4 0 5 4L830 122V144h5V81L879 81V110h6V68L949 68V110h6V83L999 69V110h6V68L1049 68V110h6V65L1119 79V110h6V36H1156v-20h2v20H1189V110h6V67L1259 53V110h6V52L1309 52V110h6V39L1367 39V110h6V40L1437 40V110h6V47L1495 47V110h6V92L1559 78V110h6V84L1609 84V110h6V170z" data-astro-cid-f5dh2kh2></path><path class="lumieres" d="M38 106h7v10h-7zM78 106h7v10h-7zM164 106h7v10h-7zM132 127h7v10h-7zM220 114h7v10h-7zM236 114h7v10h-7zM204 135h7v10h-7zM220 135h7v10h-7zM236 135h7v10h-7zM294 106h7v10h-7zM310 106h7v10h-7zM278 127h7v10h-7zM294 127h7v10h-7zM348 132h7v10h-7zM434 124h7v10h-7zM472 116h7v12h-7zM488 116h7v12h-7zM506 116h7v12h-7zM540 116h7v12h-7zM612 114h7v10h-7zM580 135h7v10h-7zM596 135h7v10h-7zM612 135h7v10h-7zM648 124h7v10h-7zM664 124h7v10h-7zM714 106h7v10h-7zM730 106h7v10h-7zM746 106h7v10h-7zM714 127h7v10h-7zM778 132h7v10h-7zM846 105h4v5h-4zM855 105h4v5h-4zM846 117h4v5h-4zM855 117h4v5h-4zM864 117h4v5h-4zM846 129h4v5h-4zM864 129h4v5h-4zM897 92h4v5h-4zM906 92h4v5h-4zM933 92h4v5h-4zM897 116h4v5h-4zM906 116h4v5h-4zM915 116h4v5h-4zM933 116h4v5h-4zM924 140h4v5h-4zM915 152h4v5h-4zM924 152h4v5h-4zM975 93h4v5h-4zM984 93h4v5h-4zM966 105h4v5h-4zM966 117h4v5h-4zM975 117h4v5h-4zM966 129h4v5h-4zM975 153h4v5h-4zM984 153h4v5h-4zM1034 92h4v5h-4zM1025 104h4v5h-4zM1016 140h4v5h-4zM1076 89h4v5h-4zM1085 89h4v5h-4zM1094 89h4v5h-4zM1103 89h4v5h-4zM1067 101h4v5h-4zM1085 101h4v5h-4zM1067 125h4v5h-4zM1076 125h4v5h-4zM1085 125h4v5h-4zM1103 125h4v5h-4zM1067 149h4v5h-4zM1103 149h4v5h-4zM1137 52h4v5h-4zM1155 52h4v5h-4zM1173 64h4v5h-4zM1137 76h4v5h-4zM1146 88h4v5h-4zM1155 88h4v5h-4zM1173 88h4v5h-4zM1137 100h4v5h-4zM1173 100h4v5h-4zM1164 112h4v5h-4zM1173 112h4v5h-4zM1146 124h4v5h-4zM1173 124h4v5h-4zM1146 136h4v5h-4zM1155 136h4v5h-4zM1173 136h4v5h-4zM1146 148h4v5h-4zM1155 148h4v5h-4zM1164 148h4v5h-4zM1225 77h4v5h-4zM1243 77h4v5h-4zM1207 89h4v5h-4zM1234 89h4v5h-4zM1243 89h4v5h-4zM1207 101h4v5h-4zM1234 113h4v5h-4zM1216 125h4v5h-4zM1225 149h4v5h-4zM1294 88h4v5h-4zM1294 100h4v5h-4zM1276 112h4v5h-4zM1294 124h4v5h-4zM1285 136h4v5h-4zM1276 148h4v5h-4zM1285 148h4v5h-4zM1334 99h4v5h-4zM1326 111h4v5h-4zM1334 123h4v5h-4zM1344 123h4v5h-4zM1326 135h4v5h-4zM1352 135h4v5h-4zM1326 147h4v5h-4zM1352 147h4v5h-4zM1403 64h4v5h-4zM1403 76h4v5h-4zM1421 76h4v5h-4zM1421 88h4v5h-4zM1385 100h4v5h-4zM1412 100h4v5h-4zM1385 112h4v5h-4zM1394 112h4v5h-4zM1403 112h4v5h-4zM1421 112h4v5h-4zM1385 124h4v5h-4zM1403 124h4v5h-4zM1421 124h4v5h-4zM1394 136h4v5h-4zM1403 136h4v5h-4zM1412 148h4v5h-4zM1421 148h4v5h-4zM1480 71h4v5h-4zM1480 83h4v5h-4zM1454 95h4v5h-4zM1472 95h4v5h-4zM1462 107h4v5h-4zM1472 107h4v5h-4zM1454 119h4v5h-4zM1462 119h4v5h-4zM1462 131h4v5h-4zM1454 143h4v5h-4zM1462 143h4v5h-4zM1528 102h4v5h-4zM1537 102h4v5h-4zM1546 102h4v5h-4zM1510 114h4v5h-4zM1546 114h4v5h-4zM1510 126h4v5h-4zM1519 126h4v5h-4zM1510 138h4v5h-4zM1519 138h4v5h-4zM1510 150h4v5h-4zM1576 108h4v5h-4zM1585 120h4v5h-4zM1594 120h4v5h-4zM1585 132h4v5h-4z" data-astro-cid-f5dh2kh2></path></svg><div class="base" data-astro-cid-f5dh2kh2><div class="cadre" data-astro-cid-f5dh2kh2><p data-astro-cid-f5dh2kh2>© 2026 Kontaktcom, Aloïs Bour EI</p><ul data-astro-cid-f5dh2kh2><li data-astro-cid-f5dh2kh2><a href="/mentions-legales/" data-astro-cid-f5dh2kh2>Mentions légales</a></li><li data-astro-cid-f5dh2kh2><a href="/confidentialite/" data-astro-cid-f5dh2kh2>Confidentialité</a></li></ul></div></div></footer><a class="remonter" href="#haut" aria-label="Remonter en haut de la page" data-astro-cid-6mmfg2tx><svg viewBox="0 0 24 24" aria-hidden="true" data-astro-cid-6mmfg2tx><path d="M12 19V5m-6 6 6-6 6 6" data-astro-cid-6mmfg2tx></path></svg></a><script type="module">document.querySelector(`.remonter`)?.addEventListener(`click`,e=>{e.preventDefault(),scrollTo({top:0,behavior:matchMedia(`(prefers-reduced-motion: reduce)`).matches?`instant`:`smooth`}),document.querySelector(`.evitement`)?.focus({preventScroll:!0}),document.activeElement?.blur()});</script><script type="module">var e=[{clipPath:`inset(100% 0 0 0)`},{clipPath:`inset(0)`}],t=[{opacity:0,transform:`translateY(1.25rem)`},{opacity:1,transform:`none`}],n=e=>e.matches(`ul, ol`)||e.querySelector(`:scope > :is(h2, ul, ol)`)?[...e.children].flatMap(e.matches(`ul, ol`)?e=>[e]:n):[e];if(!matchMedia(`(prefers-reduced-motion: reduce)`).matches){let r=new Map,i=new IntersectionObserver(e=>{let t=0;for(let{isIntersecting:n,target:a}of e){if(!n)continue;let e=r.get(a);a.hasAttribute(`data-devoiler`)||e?.effect?.updateTiming({delay:Math.min(t++,5)*60}),e?.play(),r.delete(a),i.unobserve(a)}},{rootMargin:`0px 0px -8% 0px`}),a=(e,t,n)=>{for(let a of e.filter(e=>e.getBoundingClientRect().top>innerHeight)){let e=a.animate(t,{duration:600,delay:n(a),easing:`cubic-bezier(0.2, 0.75, 0.2, 1)`,fill:`backwards`});e.pause(),r.set(a,e),i.observe(a)}};a([...document.querySelectorAll(`[data-devoiler]`)],e,e=>Number(e.dataset.devoiler)*60),a([...document.querySelectorAll(`main :is(section, aside) .cadre`)].filter(e=>!e.closest(`.kc`)).flatMap(e=>[...e.children].flatMap(n)).filter(e=>!e.matches(`:has([data-devoiler]), script, style, input`)),t,()=>0),addEventListener(`beforeprint`,()=>r.forEach(e=>e.finish()))}</script></body></html>