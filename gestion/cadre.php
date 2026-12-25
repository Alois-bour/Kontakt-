<?php if (!function_exists('cadre')) { http_response_code(404); exit; } ?>
<!DOCTYPE html><html class="support-clair" lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"><meta name="robots" content="noindex, nofollow"><meta name="theme-color" content="#080808"><title>KC-TITRE | Kontaktcom</title><link rel="icon" href="/favicon.svg" type="image/svg+xml"><link rel="manifest" href="/gestion/application.webmanifest"><meta name="apple-mobile-web-app-title" content="Kontaktcom"><link rel="apple-touch-icon" href="/apple-touch-icon.png"><style>/* instrument-sans-latin-ext-wght-normal */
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
/* Application d'administration. Couleurs, rayons et courbes viennent de tokens.css ; tailles fixes, comme dans un outil. */
:root {
  --app-rail: 14.5rem;
  --app-fond: var(--surface);
  --app-creux: color-mix(in srgb, var(--filet) 34%, var(--surface));
  --app-survol: color-mix(in srgb, var(--encre) 5%, transparent);
  --app-titre: 1.5rem;
  --app-corps: 0.9375rem;
  --app-petit: 0.84375rem;
  /* Couleurs d'état : gagnée. Les autres reprennent la palette. */
  --app-gagne: #303030;
  --app-ombre: 0 1px 2px rgb(27 27 27 / 0.07), 0 4px 12px rgb(27 27 27 / 0.05);
  --app-ombre-haute: 0 2px 6px rgb(27 27 27 / 0.08), 0 18px 48px rgb(27 27 27 / 0.18);
}
html { scroll-padding-top: 5rem; }
body { background: var(--app-fond); font-size: var(--app-corps); line-height: 1.5; -webkit-font-smoothing: antialiased; }
h1, h2, h3 { letter-spacing: -0.02em; line-height: 1.25; }
h1 { font-size: var(--app-titre); }
h2 { font-size: 1.0625rem; }
.icone { width: 1.25rem; height: 1.25rem; flex: none; fill: none; stroke: currentColor; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; }
button, input, select, textarea { font: inherit; color: inherit; }
input, textarea { caret-color: var(--marque); }
textarea[hidden], .editeur[hidden], .bouton[hidden] { display: none; }
::placeholder { color: var(--texte-2); opacity: 1; }
.aide, small { font-size: var(--app-petit); font-weight: 400; color: var(--texte-2); }
.erreur { margin-top: 0.35rem; font-size: var(--app-petit); font-weight: var(--demi); color: var(--erreur); }
.cache { position: absolute; width: 1px; height: 1px; overflow: hidden; clip-path: inset(50%); }
.bouton { gap: 0.45rem; min-height: 2.5rem; padding: 0.4rem 1.05rem; font-size: var(--app-corps); white-space: nowrap; }
.bouton .icone { width: 1.1rem; height: 1.1rem; margin-left: -0.2rem; }
.bouton.discret { background: var(--panneau); border-color: var(--filet); }
.bouton.danger { background: none; border-color: var(--erreur); color: var(--erreur); }
.bouton:disabled { opacity: 0.55; cursor: progress; }
.rond { display: inline-grid; place-items: center; width: 2.5rem; height: 2.5rem; flex: none; padding: 0; border: 0; border-radius: 50%; background: none; color: var(--texte-2); text-decoration: none; cursor: pointer; transition: background var(--vite), color var(--vite); }
.rond:disabled { opacity: 0.3; cursor: default; }
.alerte { margin-bottom: 1.25rem; padding: 0.75rem 1rem; border: 1px solid var(--erreur); border-radius: var(--rayon); background: var(--panneau); color: var(--erreur); font-weight: var(--demi); }
/* Le lien couvre toute la carte ou la ligne, sans gêner les boutons posés dessus. */
.carte > a::after, .lignes-app li > a:first-child::after, .galerie li > div > a::after { content: ''; position: absolute; inset: 0; border-radius: inherit; }

/* Champs */
.champ { min-width: 0; }
.champ > label { display: block; font-size: var(--app-petit); font-weight: var(--demi); }
.champ > :is(input, select, textarea), .recherche input, .date input, #notes { width: 100%; min-height: 2.6rem; padding: 0.5rem 0.75rem; border: 1px solid var(--bord-champ); border-radius: var(--rayon); background: var(--panneau); transition: border-color var(--vite), box-shadow var(--vite); }
.champ > :is(input, select, textarea) { margin-top: 0.35rem; }
.champ > textarea { min-height: 5.5rem; }
:is(.champ, .recherche, .date) :is(input, select, textarea):focus-visible, #notes:focus-visible { outline: none; border-color: var(--focus); box-shadow: 0 0 0 3px color-mix(in srgb, var(--focus) 22%, transparent); }
textarea { display: block; resize: none; field-sizing: content; min-height: 4.75rem; line-height: 1.55; }
.champ > input[type='color'] { width: 4.5rem; padding: 0.25rem; cursor: pointer; }
[aria-invalid='true'] { border-color: var(--erreur) !important; }
fieldset { min-width: 0; border: 0; }
legend { padding: 0; font-weight: var(--demi); }
summary { display: flex; align-items: center; min-height: 2.75rem; font-weight: var(--demi); cursor: pointer; list-style: none; }
summary::-webkit-details-marker { display: none; }
summary::after { content: ''; width: 0.45rem; height: 0.45rem; margin: 0 0.25rem 0.2rem auto; border: solid var(--texte-2); border-width: 0 1.5px 1.5px 0; rotate: 45deg; transition: rotate var(--vite) var(--souple); }
[open] > summary::after { rotate: 225deg; margin-bottom: -0.2rem; }

/* Navigation */
.app { display: grid; grid-template-columns: var(--app-rail) minmax(0, 1fr); min-height: 100dvh; }
.rail { position: sticky; top: 0; z-index: 3; display: flex; flex-direction: column; height: 100dvh; padding: 1.25rem 0.85rem 0.85rem; background: var(--nuit); color: var(--blanc); }
.rail :focus-visible { outline-color: var(--focus-nuit); outline-offset: -2px; }
.marque { display: flex; align-items: center; gap: 0.35rem; padding: 0 0.65rem; font-size: 1.25rem; font-weight: var(--graisse-logo); letter-spacing: var(--serre-logo); text-decoration: none; }
.marque svg { height: 1.05rem; }
.menu { display: grid; gap: 0.15rem; margin-top: 1.75rem; }
.menu a, .pied > a, .pied button { display: flex; align-items: center; gap: 0.7rem; width: 100%; min-height: 2.75rem; padding: 0 0.65rem; border: 0; border-radius: var(--rayon); background: none; color: var(--texte-nuit); font-weight: var(--fine); text-align: left; text-decoration: none; cursor: pointer; transition: background var(--vite), color var(--vite); }
.rail [aria-current] { background: var(--kc-ciel); color: var(--blanc); }
.rail [aria-current] .icone { color: var(--kc-action); }
#attente { min-width: 1.5rem; margin-left: auto; padding: 0.05rem 0.4rem; border-radius: var(--capsule); background: var(--kc-action); color: var(--kc-encre); font-size: 0.78rem; text-align: center; font-variant-numeric: tabular-nums; }
#attente[hidden] { display: none; }
.pied { display: grid; margin-top: auto; }
[data-etat] { margin: 0 0.65rem 0.6rem; padding-bottom: 0.85rem; border-bottom: 1px solid var(--kc-filet); font-size: var(--app-petit); color: var(--kc-intro); }
[data-etat] p + p { margin-top: 0.4rem; color: var(--blanc); }

/* Écrans de liste */
.ecran { padding: 1.5rem clamp(1rem, 2.5vw, 2.25rem) 3rem; }
.tete { display: flex; flex-wrap: wrap; align-items: center; gap: 0.75rem; min-height: 3.25rem; margin-bottom: 1.5rem; }
.tete > div { flex: 1 1 16rem; }
.tete p { color: var(--texte-2); }
.recherche { position: relative; flex: 0 1 17rem; }
.recherche .icone { position: absolute; left: 0.7rem; top: 0.7rem; color: var(--texte-2); pointer-events: none; }
.recherche input { padding-left: 2.4rem; border-color: var(--filet); border-radius: var(--capsule); }
.ecran > .vide { max-width: 32rem; color: var(--texte-2); }

/* Tableau des demandes */
.demandes { display: flex; flex-direction: column; height: 100dvh; padding-bottom: 0; }
.tableau { flex: 1; display: grid; grid-template-columns: repeat(5, minmax(13rem, 1fr)); gap: 0.75rem; min-height: 0; margin-inline: calc(clamp(1rem, 2.5vw, 2.25rem) * -1); padding: 0 clamp(1rem, 2.5vw, 2.25rem) 1rem; overflow-x: auto; }
.colonne { display: flex; flex-direction: column; min-height: 0; border-radius: var(--rayon-grand); background: var(--app-creux); transition: background var(--vite), box-shadow var(--vite); }
.colonne h2 { display: flex; align-items: baseline; gap: 0.5rem; padding: 0.8rem 0.95rem 0.5rem; font-size: var(--app-corps); }
.colonne h2 .n { margin-left: auto; white-space: nowrap; }
.colonne h2 small { white-space: nowrap; }
.colonne h2 span, .groupe h2 span, .panneau h2 span { font-weight: 400; color: var(--texte-2); font-variant-numeric: tabular-nums; }
.colonne ul { flex: 0 1 auto; display: grid; align-content: start; gap: 0.55rem; padding: 3px 0.55rem 0.7rem; overflow-y: auto; scrollbar-width: thin; }
.colonne ul:has(.carte:not([hidden])) + .vide { display: none; }
.tableau.filtre :is(.vide, h2 small) { display: none; }
#resultat { display: flex; flex-wrap: wrap; align-items: center; gap: 0 0.75rem; color: var(--encre); }
#resultat[hidden], #resume[hidden] { display: none; }
.effacer { min-height: 2rem; padding: 0; border: 0; background: none; text-decoration: underline; text-decoration-thickness: 1px; text-underline-offset: 0.2em; cursor: pointer; }
::highlight(trouve) { background-color: #e4e4e4; color: var(--kc-encre); }
.colonne .vide { padding: 0.25rem 0.95rem 1rem; font-size: var(--app-petit); color: var(--texte-2); }
.colonne.cible { background: color-mix(in srgb, var(--kc-verre) 38%, var(--surface)); box-shadow: inset 0 0 0 1.5px var(--focus); }
.carte { position: relative; padding: 0.8rem 0.9rem; border-radius: var(--rayon); background: var(--panneau); box-shadow: var(--app-ombre); cursor: grab; transition: box-shadow var(--vite), opacity var(--vite); }
.carte:has([aria-current]) { box-shadow: 0 0 0 2px var(--focus); }
.carte > a { font-weight: 600; text-decoration: none; }
.carte > a:focus-visible, .lignes-app li > a:first-child:focus-visible, .galerie li > div > a:focus-visible { outline: none; }
.carte > a:focus-visible::after, .lignes-app li > a:first-child:focus-visible::after, .galerie li > div > a:focus-visible::after { outline: 2px solid var(--focus); outline-offset: 2px; }
.carte p { font-size: var(--app-petit); color: var(--texte-2); }
.carte p, .carte a { overflow-wrap: anywhere; }
.extrait { display: -webkit-box; margin-top: 0.4rem; overflow: hidden; -webkit-box-orient: vertical; -webkit-line-clamp: 2; }
.carte .bas { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 0 0.75rem; margin-top: 0.6rem; }
.carte .somme { margin-top: 0.4rem; color: var(--encre); font-weight: 600; font-variant-numeric: tabular-nums; }
.carte strong { font-weight: var(--demi); color: var(--encre); }
.carte .presse { color: #474747; }
.carte.tenue { opacity: 0.4; }
.carte[hidden], .lignes-app [hidden] { display: none; }

/* Fiche ouverte à côté du tableau */
.volet { position: fixed; inset: 0 0 0 auto; z-index: 2; display: flex; flex-direction: column; width: min(32rem, 100vw - var(--app-rail)); background: var(--panneau); box-shadow: var(--app-ombre-haute); transition: translate 0.28s var(--souple), opacity 0.2s, display 0.28s allow-discrete; }
.volet[hidden] { display: none; translate: 2.5rem 0; opacity: 0; transition-duration: 0.16s; }
@starting-style { .volet:not([hidden]) { translate: 2.5rem 0; opacity: 0; } }
.volet-tete { display: flex; align-items: flex-start; gap: 1rem; padding: 1.25rem 1rem 1rem 1.5rem; border-bottom: 1px solid var(--filet); }
.volet-tete > div { flex: 1; min-width: 0; }
.volet-tete h2 { font-size: 1.3125rem; overflow-wrap: anywhere; }
.volet-tete h2:focus { outline: none; }
.volet-tete p { font-size: var(--app-petit); color: var(--texte-2); overflow-wrap: anywhere; }
.volet-corps { flex: 1; padding: 1.25rem 1.5rem 2rem; overflow-y: auto; overscroll-behavior: contain; }
.gestes { display: flex; flex-wrap: wrap; gap: 0.5rem; }
.volet section { margin-top: 1.5rem; }
.volet h3 { font-size: var(--app-corps); font-weight: var(--demi); letter-spacing: 0; }
.besoin { margin-top: 0.35rem; white-space: pre-line; overflow-wrap: anywhere; }
.volet dl { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0.85rem 1.25rem; margin-top: 1.1rem; }
.volet dt { font-size: var(--app-petit); color: var(--texte-2); }
.volet dd { overflow-wrap: anywhere; }
.copier { min-height: 1.75rem; padding: 0; border: 0; background: none; text-align: left; text-decoration: underline; text-decoration-thickness: 1px; text-underline-offset: 0.2em; cursor: copy; overflow-wrap: anywhere; }
[data-fiche] { display: grid; gap: 1.4rem; margin-top: 1.5rem; padding-top: 1.4rem; border-top: 1px solid var(--filet); }
[data-fiche] legend { margin-bottom: 0.5rem; }
[data-fiche] details { margin-block: -0.5rem; border-top: 1px solid var(--filet); }
[data-fiche] details > :last-child { margin-bottom: 1rem; }
.segments { display: grid; grid-template-columns: repeat(5, 1fr); gap: 3px; padding: 3px; border-radius: var(--rayon-grand); background: var(--app-creux); }
.segments input { position: absolute; opacity: 0; pointer-events: none; }
.segments span { display: grid; place-items: center; min-height: 2.5rem; padding: 0.2rem; border-radius: calc(var(--rayon-grand) - 3px); font-size: var(--app-petit); text-align: center; line-height: 1.2; color: var(--texte-2); cursor: pointer; transition: background var(--vite), color var(--vite), box-shadow var(--vite); }
.segments input:checked + span { background: var(--panneau); color: var(--encre); font-weight: 600; box-shadow: var(--app-ombre); }
.segments input[value='a-repondre']:checked + span { background: var(--kc-action); color: var(--kc-encre); }
.segments input[value='en-discussion']:checked + span { background: #e4e4e4; color: var(--encre); }
.segments input[value='devis-envoye']:checked + span { background: var(--kc-verre); }
.segments input[value='gagnee']:checked + span { background: var(--app-gagne); color: var(--blanc); }
.segments input:focus-visible + span { outline: 2px solid var(--focus); outline-offset: 2px; }
.repondre { position: relative; }
.repondre summary { min-height: 2.5rem; font-weight: 600; }
.repondre summary::after { margin: 0 0 0.2rem 0.15rem; border-color: currentColor; }
.repondre ul { position: absolute; top: calc(100% + 0.35rem); left: 0; z-index: 2; width: max-content; max-width: min(20rem, 80vw); padding: 0.35rem; border-radius: var(--rayon-grand); background: var(--panneau); box-shadow: var(--app-ombre-haute); }
.repondre li a { display: flex; align-items: center; min-height: 2.5rem; padding: 0.3rem 0.8rem; border-radius: var(--rayon); text-decoration: none; }
.repondre li:last-child { margin-top: 0.35rem; padding-top: 0.35rem; border-top: 1px solid var(--app-creux); font-size: var(--app-petit); }
.deja { display: grid; gap: 0.35rem; margin-top: 0.4rem; }
.deja li { font-size: var(--app-petit); color: var(--texte-2); }
.deja a { color: var(--encre); font-size: var(--app-corps); }
/* Le montant se demande une fois la discussion engagée, la raison seulement si la demande est perdue. */
[data-fiche]:has([value='a-repondre']:checked) .montant, [data-fiche]:not(:has([value='perdue']:checked)) .raison { display: none; }
.unite { position: relative; display: block; max-width: 12rem; margin-top: 0.35rem; }
.unite input { width: 100%; min-height: 2.6rem; padding: 0.5rem 2.2rem 0.5rem 0.75rem; border: 1px solid var(--bord-champ); border-radius: var(--rayon); background: var(--panneau); font-variant-numeric: tabular-nums; }
.unite > span { position: absolute; right: 0.8rem; top: 0.55rem; color: var(--texte-2); }
.montant .aide { margin-top: 0.25rem; }
[data-nouvelle] { display: grid; gap: 1.1rem; }
.rapides { display: flex; flex-wrap: wrap; gap: 0.4rem; }
.rapides button, .date button, .largeurs button { min-height: 2.25rem; padding: 0.2rem 0.8rem; border: 1px solid var(--filet); border-radius: var(--capsule); background: var(--panneau); font-size: var(--app-petit); cursor: pointer; transition: background var(--vite), border-color var(--vite); }
[aria-pressed='true'] { border-color: var(--encre) !important; background: var(--encre) !important; color: var(--blanc); }
.date { display: flex; align-items: center; gap: 0.6rem; margin-top: 0.6rem; }
.date input { width: 11rem; }
.date:has(input[value='']) button { visibility: hidden; }
.sauvegarde { font-size: var(--app-petit); color: var(--texte-2); }
.histoire { display: grid; gap: 0.35rem; margin-bottom: 1.1rem; font-size: var(--app-petit); color: var(--texte-2); }
.histoire span { display: inline-block; min-width: 9rem; color: var(--encre); }

/* Accueil */
.accueil { max-width: 78rem; }
.panneau { padding: 1.2rem 1.35rem; border-radius: var(--rayon-grand); background: var(--panneau); box-shadow: var(--app-ombre); }
.panneau h2 { font-size: var(--app-corps); }
.panneau h2 + p { max-width: 38rem; margin-top: 0.4rem; color: var(--texte-2); }
.calme { display: flex; align-items: center; gap: 0.6rem; }
.calme .icone { color: var(--app-gagne); }
.lignes-app.faire li { grid-template-columns: minmax(0, 1fr) auto; }
.faire p { text-align: right; }
.faire .presse { color: #474747; font-weight: var(--demi); }
.suite { margin-top: 0.6rem; font-size: var(--app-petit); }
.chiffres { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 1.25rem 0; }
.chiffres > div + div { padding-left: 1.35rem; border-left: 1px solid var(--filet); }
.chiffres > div { padding-right: 1rem; }
.chiffres dt { font-size: var(--app-petit); color: var(--texte-2); }
.chiffres strong { display: block; margin-top: 0.15rem; font-size: 1.3125rem; font-weight: 600; line-height: 1.25; letter-spacing: -0.02em; }
.chiffres span { display: block; margin-top: 0.2rem; font-size: var(--app-petit); line-height: 1.35; color: var(--texte-2); }
.graphes { display: grid; align-items: start; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1rem; margin: 2rem 0 1rem; }
.graphes .large { grid-column: 1 / -1; }
.mois { --haut: 9rem; display: grid; grid-template-columns: repeat(12, minmax(0, 1fr)); margin-top: 1.25rem; }
.mois li { position: relative; display: grid; grid-template-rows: calc(var(--haut) + 1.4rem) auto; justify-items: center; align-items: end; }
.mois i { grid-area: 1 / 1; display: block; width: min(1.5rem, 70%); height: calc(var(--haut) * var(--h)); border-radius: 4px 4px 0 0; background: var(--focus); }
.mois b { grid-area: 1 / 1; margin-bottom: calc(var(--haut) * var(--h) + 0.15rem); line-height: 1.2; font-size: var(--app-petit); font-weight: 600; font-variant-numeric: tabular-nums; }
.mois li > span:last-child { grid-row: 2; width: 100%; min-height: 2.6rem; padding-top: 0.35rem; border-top: 1px solid var(--bord-champ); font-size: 0.78rem; line-height: 1.3; text-align: center; color: var(--texte-2); }
.mois .info { position: absolute; bottom: calc(100% - 1.2rem); left: 50%; z-index: 1; width: max-content; max-width: 13rem; padding: 0.5rem 0.75rem; border-radius: var(--rayon); background: var(--encre); color: var(--kc-intro); font-size: var(--app-petit); line-height: 1.35; translate: -50% 0; opacity: 0; pointer-events: none; transition: opacity var(--vite); }
.mois .info strong { color: var(--blanc); }
.mois li:nth-child(n + 10) .info { left: auto; right: 0; translate: none; }
.mois li:nth-child(-n + 2) .info { left: 0; translate: none; }
.mois li:hover .info { opacity: 1; }
.mois li:hover i { background: color-mix(in srgb, var(--focus) 82%, #fff); }
.panneau details { margin: 0.5rem 0 -0.6rem; }
.panneau summary { font-size: var(--app-petit); }
.panneau table { width: 100%; max-width: 26rem; margin-bottom: 0.8rem; border-collapse: collapse; font-size: var(--app-petit); font-variant-numeric: tabular-nums; }
.panneau :is(th, td) { padding: 0.35rem 0.5rem 0.35rem 0; border-bottom: 1px solid var(--app-creux); text-align: right; font-weight: 400; }
.panneau th:first-child { text-align: left; }
.panneau thead th { color: var(--texte-2); }
.barres { display: grid; gap: 0.7rem; margin-top: 1rem; }
.barres li { display: grid; grid-template-columns: minmax(6rem, 10.5rem) minmax(0, 1fr) auto; align-items: center; gap: 0.75rem; }
.barres i { display: block; width: max(4px, var(--l)); height: 0.8rem; border-radius: 0 4px 4px 0; background: var(--focus); }
.barres b { font-weight: 600; font-variant-numeric: tabular-nums; }

.parcours { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); }
.parcours li + li { padding-left: 1.35rem; border-left: 1px solid var(--filet); }
.parcours li { padding-right: 1rem; }
.parcours span { display: block; font-size: var(--app-petit); color: var(--texte-2); }
.parcours strong { display: block; margin: 0.15rem 0; font-size: 1.3125rem; font-weight: 600; line-height: 1.25; }
.visites { margin-top: 2.25rem; }
.visites .graphes { margin: 1rem 0; }
.visites .barres li { grid-template-columns: minmax(6rem, 14rem) minmax(0, 1fr) auto; }

/* Réglages */
.reglages-app { max-width: 52rem; }
.reglages-app .panneau + .panneau { margin-top: 1rem; }
.reglages-app .panneau h2 { font-size: 1.0625rem; }
.reglages-app form { display: grid; gap: 1.35rem; justify-items: start; margin-top: 1rem; }
.reglages-app form > * { max-width: 100%; }
.reglages-app :is(fieldset, .champ) { width: 100%; }
.reglages-app legend { margin-bottom: 0.4rem; }
.reglages-app details { margin: 0; border-top: 1px solid var(--app-creux); }
.appareils { margin-top: 1rem; border-top: 1px solid var(--app-creux); }
.appareils li { display: flex; align-items: center; justify-content: space-between; gap: 1rem; min-height: 2.9rem; border-bottom: 1px solid var(--app-creux); }
.reglages-app .appareils form { margin: 0; }
[data-notifications]:not(:has(:is(.bouton, [data-info]):not([hidden]))) { display: none !important; }
.modele { display: grid; gap: 0.9rem; padding-bottom: 1.2rem; }
.modele textarea { min-height: 9rem; }
.choix { display: flex; align-items: flex-start; gap: 0.65rem; padding: 0.5rem 0; cursor: pointer; }
.choix input { width: 1.1rem; height: 1.1rem; margin: 0.15rem 0 0; accent-color: var(--encre); }
.choix b { font-weight: var(--demi); }
.choix span span { display: block; font-size: var(--app-petit); color: var(--texte-2); }
.commande { display: flex; flex-wrap: wrap; align-items: center; gap: 0.75rem; margin-top: 0.6rem; }
.commande code { flex: 1 1 20rem; padding: 0.7rem 0.85rem; border-radius: var(--rayon); background: var(--surface); font-size: 0.8rem; line-height: 1.5; overflow-wrap: anywhere; }

/* Liste des articles */
.groupe + .groupe { margin-top: 2rem; }
.groupe h2 { margin-bottom: 0.6rem; }
.lignes-app { border-radius: var(--rayon-grand); background: var(--panneau); box-shadow: var(--app-ombre); }
.lignes-app li { position: relative; display: grid; grid-template-columns: minmax(0, 1fr) 8.5rem 10rem 2.5rem; align-items: center; gap: 1.25rem; min-height: 4.25rem; padding: 0.7rem 0.75rem 0.7rem 1.15rem; transition: background var(--vite); }
.lignes-app li + li { border-top: 1px solid var(--app-creux); }
.lignes-app li:first-child { border-radius: var(--rayon-grand) var(--rayon-grand) 0 0; }
.lignes-app li:last-child { border-radius: 0 0 var(--rayon-grand) var(--rayon-grand); }
.lignes-app li:only-child { border-radius: var(--rayon-grand); }
.lignes-app a:first-child { min-width: 0; text-decoration: none; }
.lignes-app b { display: block; font-weight: 600; }
.lignes-app a span:not(.invisible) { display: block; overflow: hidden; font-size: var(--app-petit); color: var(--texte-2); text-overflow: ellipsis; white-space: nowrap; }
.lignes-app p { font-size: var(--app-petit); color: var(--texte-2); }
.lignes-app .rond { position: relative; z-index: 1; }

/* Galerie des réalisations */
.galerie { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 18rem), 1fr)); gap: 1.25rem; }
.galerie li { position: relative; overflow: hidden; border-radius: var(--rayon-grand); background: var(--panneau); box-shadow: var(--app-ombre); cursor: grab; transition: box-shadow var(--vite), opacity var(--vite); }
.galerie li.tenue { opacity: 0.4; }
.galerie li.cible { box-shadow: 0 0 0 2px var(--focus); }
.galerie img { width: 100%; height: auto; aspect-ratio: 16 / 9; object-fit: cover; object-position: left top; background: color-mix(in oklab, var(--teinte) 14%, var(--surface)); }
.galerie li > div { padding: 0.85rem 6.25rem 1rem 1.1rem; }
.galerie a { font-weight: 600; text-decoration: none; }
.galerie p { font-size: var(--app-petit); color: var(--texte-2); }
.galerie form { position: absolute; right: 0.6rem; bottom: 0.8rem; z-index: 1; display: flex; }

/* Écriture : barre, feuille, réglages */
.redaction { display: grid; grid-template-columns: minmax(0, 1fr) 21rem; grid-template-rows: auto 1fr; min-height: 100dvh; }
.barre { position: sticky; top: 0; z-index: 2; grid-column: 1 / -1; display: flex; align-items: center; gap: 0.75rem; min-height: 4rem; padding: 0.6rem 1.25rem 0.6rem 0.85rem; border-bottom: 1px solid var(--filet); background: var(--panneau); }
.barre > p { font-weight: var(--demi); }
.barre h1 { min-width: 0; overflow: hidden; font-size: 1.0625rem; text-overflow: ellipsis; white-space: nowrap; }
.actions { display: flex; gap: 0.5rem; margin-left: auto; }
.feuille { width: 100%; max-width: 50rem; margin-inline: auto; padding: 2.5rem clamp(1.1rem, 4vw, 3rem) 6rem; }
.reglages { position: sticky; top: 4rem; align-self: start; height: calc(100dvh - 4rem); padding: 1.25rem 1.25rem 3rem; border-left: 1px solid var(--filet); background: var(--panneau); overflow-y: auto; }
.reglages .champ { margin-bottom: 1rem; }
.reglages details { border-top: 1px solid var(--filet); }
.reglages .fin > :last-child, .feuille .fin > :last-child { margin: 0.75rem 0 1rem; }
.controle { margin-bottom: 1rem; }
#controle { margin-top: 0.5rem; }
#controle button { display: flex; align-items: center; gap: 0.5rem; width: 100%; min-height: 2.25rem; padding: 0; border: 0; background: none; text-align: left; cursor: pointer; text-decoration: underline; text-decoration-thickness: 1px; text-underline-offset: 0.2em; text-decoration-color: var(--filet); }
#controle li:not(:has(button)) { display: flex; align-items: center; gap: 0.5rem; color: var(--app-gagne); font-weight: var(--demi); }
.google { margin-bottom: 1rem; padding: 0.85rem 0.95rem; border-radius: var(--rayon); background: var(--surface); font-size: var(--app-petit); overflow-wrap: anywhere; }
.google p { color: var(--texte-2); }
.google #g-titre { font-size: 1.0625rem; line-height: 1.3; color: var(--focus); }
.compte { margin: -0.7rem 0 1rem; font-size: var(--app-petit); color: var(--texte-2); font-variant-numeric: tabular-nums; }
.nu { width: 100%; min-height: 0; padding: 0; border: 0; border-radius: 0; background: none; }
.nu:focus-visible { outline: none; }
.titre .nu { font-size: clamp(1.75rem, 1.2rem + 2vw, 2.5rem); font-weight: var(--graisse); line-height: 1.12; letter-spacing: -0.035em; }
.resume .nu { margin-top: 0.85rem; font-size: 1.1875rem; color: var(--texte-2); }
.bref { margin-top: 1.75rem; padding: 1.15rem 1.35rem; border-radius: var(--rayon-grand); background: var(--panneau); box-shadow: var(--app-ombre); }
.bref .nu { margin-top: 0.3rem; font-size: 1.0625rem; }
.outils:not([hidden]) { position: sticky; top: 4.5rem; z-index: 1; display: flex; align-items: center; gap: 0.1rem; margin-top: 2rem; padding: 0.25rem; border-radius: var(--rayon-grand); background: var(--panneau); box-shadow: var(--app-ombre); overflow-x: auto; scrollbar-width: none; }
.outils button { display: inline-flex; flex: none; align-items: center; justify-content: center; gap: 0.35rem; min-width: 2.5rem; min-height: 2.5rem; padding: 0 0.6rem; border: 0; border-radius: var(--rayon); background: none; font-size: var(--app-petit); cursor: pointer; transition: background var(--vite); }
.outils .brut { margin-left: auto; color: var(--texte-2); }
.outils button.actif { background: var(--app-creux); }
.outils-tableau:not([hidden]) { position: sticky; top: 8rem; z-index: 1; display: flex; gap: 0.25rem; margin-top: 0.4rem; padding: 0.25rem; border-radius: var(--rayon-grand); background: var(--encre); color: var(--blanc); overflow-x: auto; }
.outils-tableau button { flex: none; min-height: 2.25rem; padding: 0 0.75rem; border: 0; border-radius: var(--rayon); background: none; font-size: var(--app-petit); cursor: pointer; }
#corps { width: 100%; min-height: 28rem; margin-top: 1.25rem; padding: 1rem 1.15rem; border: 1px solid var(--filet); border-radius: var(--rayon-grand); background: var(--panneau); }
.editeur { min-height: 22rem; margin-top: 1.5rem; font-size: 1.0625rem; line-height: 1.65; white-space: pre-wrap; overflow-wrap: anywhere; }
.editeur:focus { outline: none; }
.editeur.vierge::before { content: 'Écrivez comme vous parlez à un client…'; position: absolute; color: var(--texte-2); pointer-events: none; }
.editeur > * + * { margin-top: 1rem; }
.editeur h2 { margin-top: 2.5rem; font-size: 1.5rem; }
.editeur h3 { margin-top: 1.75rem; font-size: 1.1875rem; }
.editeur > :first-child { margin-top: 0; }
.editeur :is(ul, ol) { padding-left: 1.4rem; list-style: disc; }
.editeur ol { list-style: decimal; }
.editeur li + li { margin-top: 0.4rem; }
.editeur strong, .editeur b { font-weight: 640; }
.editeur blockquote { margin-inline: 0; padding: 1rem 1.25rem; border-radius: var(--rayon-grand); background: var(--app-creux); }
.editeur blockquote > * + * { margin-top: 0.6rem; }
.editeur table { width: 100%; border-collapse: collapse; }
.editeur :is(th, td) { padding: 0.6rem 0.75rem; border: 1px solid var(--filet); background: var(--panneau); text-align: left; vertical-align: top; font-weight: inherit; }
.editeur th { background: var(--app-creux); font-size: var(--app-petit); color: var(--texte-2); }
.editeur a { color: var(--focus); }

/* Fiche d'un client */
.client .feuille { display: grid; align-content: start; gap: 1.75rem; max-width: 46rem; }
.client fieldset { display: grid; gap: 1.1rem; padding: 1.35rem; border-radius: var(--rayon-grand); background: var(--panneau); box-shadow: var(--app-ombre); }
.client legend { float: left; font-size: 1.0625rem; }
.client legend + * { clear: both; }
.paire, .depots { display: grid; gap: 1.1rem; }
/* La fiche ne montre que ce qui sert à son type. */
.client:has([name='type']:is([value='logiciel'], [value='autre']):checked) [data-site],
.client:has([name='type']:is([value='site'], [value='vente']):checked) [data-ligne],
.client:not(:has([name='type'][value='logiciel']:checked)) [data-type='logiciel'],
.client:not(:has([name='type'][value='autre']:checked)) [data-type='autre'],
.client:has([name='type'][value='autre']:checked) [data-image] { display: none; }
.segments.quatre { grid-template-columns: repeat(auto-fit, minmax(8rem, 1fr)); }
.segments.quatre label:last-child { grid-column: auto; }
.sans-image { display: grid; place-items: center; aspect-ratio: 16 / 9; background: var(--surface); color: var(--texte-2); }
.depot { position: relative; min-width: 0; }
.depot > label:first-child { display: block; padding: 0.75rem; border: 1px dashed var(--bord-champ); border-radius: var(--rayon-grand); cursor: pointer; transition: background var(--vite), border-color var(--vite); }
.depot > input { position: absolute; width: 1px; height: 1px; opacity: 0; }
.depot:has(input:focus-visible) > label:first-child { outline: 2px solid var(--focus); outline-offset: 2px; }
.depot.cible > label:first-child { border-color: var(--focus); background: color-mix(in srgb, var(--kc-verre) 30%, #fff); }
.depot .aide { display: block; }
.vignette { display: grid; place-items: center; height: 9rem; margin-bottom: 0.65rem; border-radius: var(--rayon); background: var(--surface); color: var(--texte-2); overflow: hidden; }
.vignette img { width: 100%; height: 100%; object-fit: contain; }
/* Interrupteur : un bouton qui enregistre aussitôt, ou une case dans un formulaire. */
.interrupteur { display: flex; align-items: center; gap: 1rem; width: 100%; min-height: var(--cible); padding: 0; border: 0; background: none; color: inherit; font: inherit; text-align: left; cursor: pointer; }
.interrupteur > span { flex: 1; }
.interrupteur b { display: block; font-weight: 600; }
.interrupteur span span { display: block; max-width: 42rem; margin-top: 0.15rem; font-size: var(--app-petit); color: var(--texte-2); }
.interrupteur input { position: absolute; opacity: 0; }
.interrupteur::after { content: ''; flex: none; width: 3rem; height: 1.75rem; border-radius: var(--capsule); background: radial-gradient(circle at 0.875rem 50%, #fff 0.625rem, transparent 0.67rem) var(--bord-champ); transition: background-color var(--vite), background-position var(--vite); }
.interrupteur:is([aria-checked='true'], :has(:checked))::after { background: radial-gradient(circle at 2.125rem 50%, #fff 0.625rem, transparent 0.67rem) var(--app-gagne); }
.interrupteur:has(:focus-visible) { outline: 2px solid var(--focus); outline-offset: 4px; border-radius: var(--rayon); }
.tete + form.panneau { margin-bottom: 1.5rem; }
.galerie .masquee > :is(img, .sans-image) { opacity: 0.35; filter: grayscale(1); }
.case { display: flex; align-items: center; gap: 0.5rem; min-height: 2.5rem; font-size: var(--app-petit); }
.rendu { margin: 0.75rem 0 1.25rem; border-radius: var(--rayon-grand); background: var(--fond-projet); color: var(--blanc); overflow: hidden; }
.rendu > div { padding: 1.25rem 1.25rem 0; }
.rendu b { font-size: 1.375rem; font-weight: var(--graisse); letter-spacing: -0.035em; line-height: 1.1; overflow-wrap: anywhere; }
.rendu p { margin-top: 0.5rem; font-size: 0.8rem; overflow-wrap: anywhere; }
.rendu u { display: block; margin-top: 0.6rem; font-size: 0.8rem; text-underline-offset: 0.2em; }
.rendu img { width: calc(100% - 1.25rem); margin: 1.1rem 0 0 1.25rem; aspect-ratio: 16 / 10; object-fit: cover; object-position: left top; }

/* Annonces */
.annonces { position: fixed; inset: auto 0 1.25rem; z-index: 5; display: grid; justify-items: center; gap: 0.5rem; padding-inline: 1rem; pointer-events: none; }
.avis { display: flex; flex-wrap: wrap; align-items: center; gap: 0.2rem 1.1rem; max-width: 34rem; padding: 0.7rem 1.1rem; border-radius: var(--rayon-grand); background: var(--encre); color: var(--blanc); box-shadow: var(--app-ombre-haute); pointer-events: auto; transition: translate 0.3s var(--souple), opacity 0.2s; }
.avis.part { translate: 0 0.75rem; opacity: 0; }
@starting-style { .avis { translate: 0 1rem; opacity: 0; } }
.avis button { flex: none; min-height: 2rem; padding: 0; border: 0; background: none; color: var(--kc-rue); font-weight: 600; cursor: pointer; }
.avis :focus-visible { outline-color: var(--focus-nuit); }

/* Fenêtres */
dialog { padding: 0; border: 0; border-radius: var(--rayon-grand); color: inherit; box-shadow: var(--app-ombre-haute); transition: opacity 0.2s, scale 0.2s var(--souple), overlay 0.2s allow-discrete, display 0.2s allow-discrete; opacity: 0; scale: 0.98; }
dialog[open] { opacity: 1; scale: 1; }
@starting-style { dialog[open] { opacity: 0; scale: 0.98; } }
dialog::backdrop { background: rgb(27 27 27 / 0.55); }
.petit { width: min(26rem, 100vw - 2rem); padding: 1.35rem; }
.petit form { display: grid; gap: 1.1rem; }
.plein { width: min(84rem, 100vw - 1.5rem); max-width: none; height: calc(100dvh - 1.5rem); max-height: none; overflow: hidden; }
.plein > div { display: flex; align-items: center; justify-content: space-between; gap: 1rem; height: 3.5rem; padding-inline: 1.25rem 0.6rem; }
.largeurs { display: flex; gap: 0.35rem; }
.plein iframe { display: block; width: 100%; height: calc(100% - 3.5rem); margin-inline: auto; border: 0; border-top: 1px solid var(--filet); background: var(--panneau); }

/* Connexion */
.seuil { display: grid; grid-template-rows: auto 1fr; min-height: 100dvh; background: radial-gradient(ellipse at 50% 0, var(--kc-ciel), transparent 60%), linear-gradient(var(--kc-nuit), var(--kc-horizon)); }
.seuil .rail { position: static; height: auto; align-items: center; padding-top: 3rem; background: none; }
.seuil main { display: grid; align-content: start; justify-items: center; padding: 2rem 1rem; }
.seuil main > :not(.entree) { max-width: 30rem; color: var(--blanc); }
.entree { width: min(24rem, 100%); padding: 2rem; border-radius: var(--rayon-grand); background: var(--panneau); box-shadow: var(--app-ombre-haute); }
.entree > p:not(.alerte) { margin: 0.25rem 0 1.5rem; color: var(--texte-2); }
.entree form { display: grid; gap: 1.1rem; }
.entree .bouton { min-height: 2.75rem; }

@media (hover: hover) and (pointer: fine) {
  .carte:hover, .galerie li:hover { box-shadow: 0 2px 4px rgb(27 27 27 / 0.08), 0 8px 24px rgb(27 27 27 / 0.12); }
  .carte:has([aria-current]):hover { box-shadow: 0 0 0 2px var(--focus); }
  .rond:not(:disabled):hover, .lignes-app li:hover, .outils button:hover, .rapides button:hover, .date button:hover { background: var(--app-survol); }
  .rond:not(:disabled):hover { color: var(--encre); }
  .repondre li a:hover { background: var(--app-survol); }
  .menu a:hover, .pied > a:hover, .pied button:hover { background: var(--kc-ciel); color: var(--blanc); }
  .outils-tableau button:hover { background: var(--kc-ciel); }
  .bouton.danger:not(:disabled):hover { background: color-mix(in srgb, var(--erreur) 8%, #fff); }
  .depot > label:first-child:hover { background: var(--surface); }
}
@media (min-width: 48rem) { .paire, .depots { grid-template-columns: 1fr 1fr; } }
@media (max-width: 71.99rem) {
  .redaction { grid-template-columns: minmax(0, 1fr); grid-template-rows: auto; }
  .reglages { position: static; height: auto; width: 100%; max-width: 50rem; margin: 0 auto 2rem; border: 0; border-radius: var(--rayon-grand); box-shadow: var(--app-ombre); }
  .feuille { padding-bottom: 2.5rem; }
}
/* Tablette droite : la place manque à côté du menu, les barres et les montants doivent rester justes. */
@media (max-width: 59.99rem) {
  .graphes { grid-template-columns: minmax(0, 1fr); }
  .chiffres { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .chiffres > div:nth-child(odd) { padding-left: 0; border-left: 0; }
}
/* Téléphone : la navigation passe sous le pouce, la fiche prend tout l'écran. */
@media (max-width: 47.99rem) {
  .app { --bas: calc(3.75rem + env(safe-area-inset-bottom)); display: block; padding-bottom: var(--bas); }
  .app .rail { position: static; flex-direction: row; align-items: center; height: auto; padding: 0.35rem 0.35rem 0.35rem 0.5rem; }
  .menu { position: fixed; inset: auto 0 0; z-index: 3; grid-auto-flow: column; grid-auto-columns: 1fr; gap: 0; height: var(--bas); margin: 0; padding: 0.25rem 0.5rem env(safe-area-inset-bottom); background: var(--nuit); }
  .menu a { position: relative; flex-direction: column; justify-content: center; gap: 0.15rem; padding: 0; font-size: 0.75rem; }
  .menu [aria-current] { background: none; }
  #attente { position: absolute; top: 0.1rem; left: calc(50% + 0.5rem); min-width: 1.2rem; margin: 0; padding: 0 0.3rem; font-size: 0.7rem; }
  .app .pied { display: flex; align-items: center; margin: 0 0 0 auto; }
  .app [data-etat] { max-width: 8rem; margin: 0; padding: 0; border: 0; font-size: 0.75rem; line-height: 1.3; text-align: right; }
  .app [data-etat] p + p { display: none; }
  .app .pied > a, .app .pied button { width: 2.75rem; justify-content: center; padding: 0; }
  .app .pied :is(a, button) > span { position: absolute; width: 1px; height: 1px; overflow: hidden; clip-path: inset(50%); }
  .ecran { padding-top: 1.1rem; }
  .tete { margin-bottom: 1rem; }
  .recherche { flex: 1 1 10rem; }
  .demandes { height: calc(100dvh - var(--bas) - 3.45rem); }
  .tableau { grid-template-columns: repeat(5, min(84vw, 22rem)); scroll-snap-type: x mandatory; scroll-padding-inline: 1rem; scrollbar-width: none; }
  .colonne { scroll-snap-align: start; }
  .volet { width: 100%; z-index: 4; }
  .segments { grid-template-columns: 1fr 1fr; }
  .segments label:last-child { grid-column: 1 / -1; }
  .faire li { grid-template-columns: minmax(0, 1fr) !important; }
  .faire p { text-align: left; }
  .visites .barres li { grid-template-columns: minmax(6rem, 9rem) minmax(0, 1fr) auto; }
  .parcours { grid-template-columns: minmax(0, 1fr); gap: 1rem; }
  .parcours li + li { padding: 1rem 0 0; border: 0; border-top: 1px solid var(--filet); }
  .chiffres { grid-template-columns: 1fr 1fr; }
  .chiffres > div:nth-child(odd) { padding-left: 0; border-left: 0; }
  .graphes { grid-template-columns: minmax(0, 1fr); }
  .mois li > span:last-child { font-size: 0.68rem; }
  .mois li:nth-child(odd):not(:last-child) > span:last-child { color: transparent; }
  .lignes-app li { grid-template-columns: auto minmax(0, 1fr) auto; gap: 0.3rem 0.75rem; padding-right: 0.5rem; }
  .lignes-app li > a:first-child { grid-column: 1 / 3; }
  .lignes-app a span:not(.invisible) { white-space: normal; }
  .lignes-app .rond { grid-area: 1 / 3 / 3 / 4; }
  .barre { padding-right: 0.75rem; }
  .barre > p { display: none; }
  .barre .bouton { padding-inline: 0.8rem; }
  [data-apercu] span { position: absolute; width: 1px; height: 1px; overflow: hidden; clip-path: inset(50%); }
  [data-apercu] .icone { margin: 0; }
  .feuille { padding-top: 1.5rem; }
  .annonces { bottom: calc(var(--bas) + 0.75rem); }
  input, select, textarea { font-size: 1rem; }
}
@media (max-width: 25rem) { .app .pied > a[href='/'] { display: none; } .barre .bouton { font-size: 0.82rem; padding-inline: 0.65rem; } .barre { gap: 0.35rem; } .actions { gap: 0.3rem; } }
/* Une carte qui change de colonne glisse vers sa place. */
::view-transition-group(*) { animation-duration: 0.24s; animation-timing-function: cubic-bezier(0.2, 0.75, 0.2, 1); }
::view-transition-old(root), ::view-transition-new(root) { animation: none; }
</style></head><body class="KC-GENRE"><header class="rail"><a class="marque" href="/gestion/"><svg viewBox="0 0 108 100" aria-hidden="true" focusable="false" data-astro-cid-f7espo7c><path fill="var(--marque)" d="M0 0H34V100H0ZM40 35L68 0H108L68 46H40ZM40 54H68L108 100H68L40 65Z" data-astro-cid-f7espo7c></path></svg><span>Kontaktcom</span></a>KC-BARRE</header><main>KC-CONTENU</main><script type="module" src="/_astro/cadre.astro_astro_type_script_index_0_lang.CHfU4-sE.js"></script></body></html>