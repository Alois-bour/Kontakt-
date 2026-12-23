<?php if (!function_exists('cadre')) { http_response_code(404); exit; } ?>
<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex, nofollow"><title>KC-TITRE | Administration Kontaktcom</title><link rel="icon" href="/favicon.svg" type="image/svg+xml"><style>/* instrument-sans-latin-ext-wght-normal */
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
  --fond: #ffffff;
  --surface: #f5f7fb;
  --encre: var(--kc-nuit);
  --nuit: var(--kc-nuit);
  --nuit-2: var(--kc-ciel);
  --texte-2: #4a5076;
  --texte-nuit: #cfd5f3;
  --filet: #cfd4ec;
  --bord-champ: #656b94;
  --focus: #3b55c9;
  --focus-nuit: var(--kc-focus);
  --accent: var(--kc-rue);
  --erreur: #b91c1c;
  --marque: #ff6938;
  --blanc: #fff;
  --fond-entete: rgb(16 19 44 / 0.98);
  --graisse-logo: 700;
  --serre-logo: -0.055em;
  --ecart-logo: 0.22em;
  --hauteur-logo: 1.12em;
  --capsule: 99px;
  --cible: 44px;
  /* Arrondis : commandes, puis panneaux. Les capsules sont à 99px. */
  --rayon: 0.5rem;
  --rayon-grand: 0.75rem;
  /* Tailles : note, interface, texte appuyé, intertitre, sous-titre, titre de section, titre de page. */
  --t-note: 0.875rem;
  --t-ui: 1rem;
  --t-appui: 1.1875rem;
  --t-inter: 1.3125rem;
  --t-sous: 1.625rem;
  --t-section: clamp(1.9rem, 1.45rem + 1.6vw, 2.75rem);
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
  --serre: -0.045em;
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
  --bloc: clamp(4.25rem, 8vw, 7.5rem);
}
/* Identité partagée par les pages et les illustrations. */
:root {
  --kc-titre-page: min(5.15vw, 5.65rem);
  --kc-titre-page-mobile: min(10.6vw, 4.75rem);
  /* Accueil nocturne */
  --kc-ciel: #1a2544;
  --kc-nuit: #10132c;
  --kc-horizon: #0a0e20;
  --kc-action: #ff7144;
  --devis-selection: color-mix(in srgb, var(--kc-action) 9%, var(--fond));
  --kc-survol: #ff986e;
  --kc-encre: #101124;
  --kc-intro: #c3cae0;
  --kc-lien: #8991ae;
  --kc-bord: #606984;
  --kc-filet: #ffffff36;
  --kc-rue: #ff895c;
  --kc-verre: #a6d4ff;
  --kc-focus: var(--kc-action);
  --menu-actif: var(--kc-action);

  /* Ville SVG */
  --ville-glace: #9ccaff;
  --ville-route: #46516f;
  --ville-voie: #6a443f;
  --ville-ombre: #10152b;
  --ville-contour: #6980a4;
  --ville-fenetre: #54719a;
  --ville-trame: #607aa4;
  --ville-arete: #829cca;
  --ville-toit: #24314e;
  --ville-ligne: #61759b;
  --ville-antenne: #adc5e9;
  --ville-ouest-haut: #1b2b47;
  --ville-ouest-bas: #10142a;
  --ville-est-haut: #10162e;
  --ville-est-bas: #080c1a;
  --ville-grille: #394665;

  /* Typographie et composition */
  --kc-largeur: 100rem;
  --kc-titre: min(6.14vw,6.65rem);
  --kc-titre-mobile: min(11.9vw,5.6rem);
  --kc-texte: clamp(1.05rem,1.42vw,1.42rem);
  --kc-bouton: clamp(.94rem,1.2vw,1.15rem);
  --kc-bouton-mobile: clamp(.81rem,3.55vw,1rem);
  --kc-parcours: clamp(1.2rem,1.9vw,2rem);
  --kc-legende: .81rem;
  --kc-legende-mobile: .72rem;
  --kc-approche: .13em;
  --kc-serre: -.055em;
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
h3 { font-size: var(--t-inter); line-height: 1.25; letter-spacing: -0.018em; }
p { text-wrap: pretty; }
a { color: inherit; text-underline-offset: 0.2em; text-decoration-thickness: 1px; }
a:hover { text-decoration-thickness: 2px; }
::selection { background: var(--kc-rue); color: var(--encre); }
:focus-visible { outline: 2px solid var(--focus); outline-offset: 3px; }
.nuit :focus-visible { outline-color: var(--focus-nuit); }

.cadre { width: 100%; max-width: 80rem; margin-inline: auto; padding-inline: var(--gouttiere); }
.section { padding-block: var(--bloc); }
.nuit { background: var(--nuit); color: #fff; }
.chapo { font-size: clamp(1.0625rem, 1rem + 0.3vw, 1.1875rem); line-height: 1.55; color: var(--texte-2); max-width: 38rem; }
.nuit .chapo { color: var(--texte-nuit); }
h2 + .chapo { margin-top: 1rem; }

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

.evitement { position: absolute; left: 1rem; top: -5rem; z-index: 10; padding: 0.75rem 1rem; background: var(--nuit); color: #fff; }
.evitement:focus { top: 1rem; }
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
body { background: var(--fond); }
  header { display: flex; flex-wrap: wrap; align-items: center; gap: 0 1.5rem; padding: 0.5rem var(--gouttiere); }
  header a { display: inline-flex; align-items: center; min-height: var(--cible); text-decoration: none; }
  .marque { gap: 0.4rem; margin-right: auto; font-weight: var(--graisse-logo); letter-spacing: var(--serre-logo); font-size: var(--t-inter); }
  .marque svg { height: 1.2rem; width: auto; }
  header nav { display: flex; gap: 1.5rem; }
  header [aria-current] { color: var(--menu-actif); }
  .simple { min-height: var(--cible); padding: 0; border: 0; background: none; color: inherit; font: inherit; text-decoration: underline; text-decoration-thickness: 1px; text-underline-offset: 0.2em; cursor: pointer; }
  .simple:disabled { opacity: 0.45; cursor: default; text-decoration: none; }
  main { max-width: 60rem; margin-inline: auto; padding: clamp(1.75rem, 5vw, 3.5rem) var(--gouttiere) 6rem; }
  h1 { font-size: var(--t-section); }
  .entree { max-width: 26rem; margin-inline: auto; }
  .tete { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; }
  .etat, .note, .aide, .liste p, small { color: var(--texte-2); font-size: var(--t-ui); }
  .etat { margin-top: 0.75rem; }
  .note { margin-top: 0.5rem; }
  .avis, .alerte { margin-bottom: 1.5rem; padding: 0.9rem 1.1rem; border-radius: var(--rayon); background: var(--surface); }
  .alerte { margin-top: 1rem; border: 1px solid var(--erreur); background: none; }
  .liste { margin-top: 2rem; border-top: 1px solid var(--filet); }
  .liste li { display: flex; flex-wrap: wrap; align-items: center; gap: 0.5rem 1.5rem; padding-block: 1rem; border-bottom: 1px solid var(--filet); }
  .liste li > div { flex: 1 1 16rem; min-width: 0; }
  .liste div > a { display: inline-flex; align-items: center; min-height: 2rem; font-weight: var(--demi); }
  .liste img { width: 8.5rem; height: 5rem; object-fit: cover; object-position: left top; border-radius: var(--rayon); background: var(--surface); }
  .liste form { display: flex; gap: 1.25rem; }
  .onglets { display: flex; gap: 0 1.5rem; margin-top: 1.25rem; overflow-x: auto; }
  .onglets a { flex: none; display: inline-flex; align-items: center; gap: 0.35rem; min-height: var(--cible); text-decoration: none; }
  .onglets a[aria-current] { box-shadow: inset 0 -2px var(--marque); font-weight: var(--demi); }
  .onglets + .liste { margin-top: 0.5rem; }
  .rien { margin-top: 1.5rem; }
  .retour + h1 { overflow-wrap: anywhere; }
  .fiche { margin-top: 2rem; }
  .fiche h2, form section h2 { font-size: var(--t-sous); }
  .besoin { margin-top: 0.75rem; white-space: pre-line; overflow-wrap: anywhere; }
  .fiche dl { margin-top: 1.5rem; border-top: 1px solid var(--filet); }
  .fiche dl div { display: grid; grid-template-columns: minmax(5.5rem, 22%) minmax(0, 1fr); gap: 1rem; padding-block: 0.6rem; border-bottom: 1px solid var(--filet); }
  .fiche dt { color: var(--texte-2); }
  .fiche dd { overflow-wrap: anywhere; }
  .suivi { margin-top: 0.75rem; color: var(--texte-2); }
  form[data-article], form[data-fiche], form[enctype], .entree form { display: grid; gap: 1.5rem; margin-top: 1.75rem; }
  fieldset { min-width: 0; display: grid; gap: 1.5rem; padding-block: 1.75rem; border: 0; border-top: 1px solid var(--filet); }
  legend { float: left; width: 100%; font-weight: var(--graisse); font-size: var(--t-sous); line-height: 1.2; }
  legend + * { clear: both; }
  .champ { min-width: 0; }
  .champ > label { display: block; font-weight: var(--demi); }
  .champ .aide { margin-top: 0.1rem; }
  .champ > :is(input, select, textarea) { width: 100%; min-height: 3rem; margin-top: 0.5rem; padding: 0.6rem 0.8rem; border: 1px solid var(--bord-champ); border-radius: var(--rayon); background: #fff; color: inherit; font: inherit; }
  .champ > input[type='color'] { width: 6rem; padding: 0.3rem; cursor: pointer; }
  textarea { display: block; resize: vertical; line-height: 1.6; field-sizing: content; min-height: 6rem; }
  #corps { min-height: 28rem; border-start-start-radius: 0; border-start-end-radius: 0; }
  .outils[hidden] + #corps { border-radius: var(--rayon); }
  .outils:not([hidden]) + #corps { margin-top: 0; }
  .outils:not([hidden]) { position: sticky; top: 0; z-index: 1; display: flex; flex-wrap: wrap; margin-top: 0.5rem; padding: 0.15rem 0.35rem; border: 1px solid var(--bord-champ); border-bottom-color: var(--filet); border-radius: var(--rayon) var(--rayon) 0 0; background: var(--surface); }
  .outils button { min-height: var(--cible); padding: 0 0.7rem; border: 0; background: none; color: inherit; font: inherit; font-size: var(--t-ui); cursor: pointer; }
  .outils button:hover { text-decoration: underline; text-underline-offset: 0.2em; }
  [aria-invalid='true'] { border-color: var(--erreur) !important; }
  .erreur { margin-top: 0.4rem; color: var(--erreur); font-weight: var(--demi); }
  .paire { display: grid; gap: 1.5rem; }
  .actuelle { width: 100%; max-width: 20rem; max-height: 14rem; margin-top: 0.75rem; object-fit: contain; object-position: left top; border-radius: var(--rayon); }
  .case { display: flex; align-items: center; gap: 0.6rem; min-height: var(--cible); }
  .actions { position: sticky; bottom: 0; display: flex; flex-wrap: wrap; gap: 0.75rem; padding-block: 1rem; border-top: 1px solid var(--filet); background: var(--fond); }
  .entree .bouton { justify-self: start; }
  .cache { position: absolute; width: 1px; height: 1px; overflow: hidden; clip-path: inset(50%); }
  details { border-block: 1px solid var(--filet); }
  summary { display: flex; align-items: center; min-height: 3rem; cursor: pointer; color: var(--texte-2); }
  details p { max-width: 38rem; margin-bottom: 1rem; }
  details .bouton { margin-bottom: 1.25rem; }
  dialog { width: min(84rem, 100vw - 1.5rem); max-width: none; height: calc(100dvh - 1.5rem); max-height: none; padding: 0; border: 0; border-radius: var(--rayon-grand); overflow: hidden; }
  dialog::backdrop { background: rgb(16 19 44 / 0.7); }
  dialog > div { display: flex; align-items: center; justify-content: space-between; height: 3.25rem; padding-inline: 1.25rem; }
  dialog iframe { display: block; width: 100%; height: calc(100% - 3.25rem); border: 0; border-top: 1px solid var(--filet); }
  @media (max-width: 47.99rem) { .outils:not([hidden]) { flex-wrap: nowrap; overflow-x: auto; } .outils button { flex: none; } }
  @media (min-width: 48rem) { .paire { grid-template-columns: 1fr 1fr; } }</style></head><body><header class="nuit"><a class="marque" href="/gestion/"><svg viewBox="0 0 108 100" aria-hidden="true" focusable="false" data-astro-cid-f7espo7c><path fill="var(--marque)" d="M0 0H34V100H0ZM40 35L68 0H108L68 46H40ZM40 54H68L108 100H68L40 65Z" data-astro-cid-f7espo7c></path></svg>Kontaktcom</a>KC-BARRE</header><main>KC-CONTENU</main><script type="module">var e=(e,t=document)=>t.querySelector(e),t=e(`form[data-article], form[data-fiche], form[enctype]`),n=e(`#corps`),r=!1,i=t?.dataset.article?`kc-gestion-${t.dataset.article}`:``,a=()=>JSON.stringify([...new FormData(t)].filter(([e])=>e!==`jeton`&&e!==`version`)),o=e(`[data-enregistre]`)?.dataset.enregistre;if(o&&localStorage.removeItem(`kc-gestion-${o}`),t){let n=a(),o=i&&localStorage.getItem(i);if(o&&o!==n){let e=document.createElement(`p`);e.className=`avis`,e.setAttribute(`role`,`status`),e.append(`Un texte non enregistré a été gardé dans ce navigateur. `);for(let[n,a]of[[`Le reprendre`,()=>{for(let[e,n]of JSON.parse(o)){let r=t.elements.namedItem(e);(r instanceof HTMLInputElement||r instanceof HTMLTextAreaElement||r instanceof HTMLSelectElement)&&(r.value=n)}r=!0}],[`L’oublier`,()=>localStorage.removeItem(i)]]){let t=document.createElement(`button`);t.type=`button`,t.className=`simple`,t.style.marginRight=`1rem`,t.textContent=n,t.addEventListener(`click`,()=>{a(),e.remove()}),e.append(t)}t.before(e)}t.addEventListener(`input`,()=>{r=!0,i&&localStorage.setItem(i,a())}),e(`.alerte`)&&(r=!0),addEventListener(`beforeunload`,e=>{r&&e.preventDefault()}),t.addEventListener(`submit`,n=>{let i=n.submitter;if(i&&`apercu`in i.dataset)return e(`dialog`).showModal();if(i?.closest(`details`)&&!confirm(`${i.textContent} ?`))return n.preventDefault();r=!1,setTimeout(()=>t.querySelectorAll(`button`).forEach(e=>{e.disabled=!0}))}),addEventListener(`pageshow`,e=>{e.persisted&&t.querySelectorAll(`button`).forEach(e=>{e.disabled=!1})}),setInterval(()=>{r&&fetch(`/gestion/?page=etat`).catch(()=>{})},9e5)}e(`[data-fermer]`)?.addEventListener(`click`,()=>e(`dialog`).close());var s=e(`#titre`),c=e(`#nom`);if(s&&c&&t?.dataset.article===`nouveau`){let e=c.value===``;c.addEventListener(`input`,()=>{e=c.value===``}),s.addEventListener(`input`,()=>{e&&(c.value=s.value.replace(/œ/gi,`oe`).normalize(`NFD`).replace(/[\u0300-\u036f]/g,``).toLowerCase().replace(/[^a-z0-9]+/g,`-`).slice(0,80).replace(/^-|-$/g,``))})}if(n){let t=e(`.outils`);t.hidden=!1;let r=(e,t,r,i=0,a=e.length)=>{n.focus(),n.setSelectionRange(t,r),document.execCommand(`insertText`,!1,e)||(n.setRangeText(e,t,r,`end`),n.dispatchEvent(new Event(`input`,{bubbles:!0}))),n.setSelectionRange(t+i,t+a)},i=(e,t)=>{let i=n.value,a=e=>{let t=i.indexOf(`

`,e);return t<0?i.length:t},o=a(n.selectionEnd);i.startsWith(`|`,o+2)&&i.slice(i.lastIndexOf(`
`,o-1)+1,o).startsWith(`**`)&&(o=a(o+2));let s=i.slice(0,o).trim()?`

`:``,c=i.slice(o).trim()&&!i.slice(o).startsWith(`

`)?`

`:``,l=s.length+e.indexOf(t);r(s+e+c,o,o,l,l+t.length)},a=e=>{let t=n.value,i=t.lastIndexOf(`
`,n.selectionStart-1)+1,a=t.indexOf(`
`,n.selectionEnd),o=a<0?t.length:a,s=t.slice(i,o).split(`
`).filter(e=>e.trim()||i===o).map((t,n)=>e(n)+t.replace(/^(#+|[-*]|\d+\.) +/,``)).join(`
`);r(s,i,o,s.length)},o={titre:()=>a(()=>`## `),liste:()=>a(()=>`- `),etapes:()=>a(e=>`${e+1}. `),gras:()=>{let{selectionStart:e,selectionEnd:t,value:i}=n,a=i.slice(e,t)||`texte`;r(`**${a}**`,e,t,2,2+a.length)},lien:()=>{let{selectionStart:e,selectionEnd:t,value:i}=n,a=i.slice(e,t)||`texte du lien`;r(`[${a}](https://)`,e,t,a.length+3,a.length+11)},tableau:()=>i(`**Titre du tableau**

| Question | Réponse |
| --- | --- |
| **Première ligne** | Texte |
| **Deuxième ligne** | Texte |`,`Titre du tableau`),exemple:()=>i(`> **Exemple fictif.** Décrivez la situation.
>
> Décrivez ce qui change.`,`Décrivez la situation.`),source:()=>i(`Source : [Titre de la page](https://), nom du site, page consultée le `,`Titre de la page`)};t.addEventListener(`click`,e=>o[e.target.dataset.outil??``]?.())}document.querySelectorAll(`input[type="file"]`).forEach(e=>e.addEventListener(`change`,()=>{let t=e.files?.[0];if(!t)return;let n=e.parentElement.querySelector(`.actuelle`)??document.createElement(`img`);n.className=`actuelle`,n.alt=`Image choisie`,n.src=URL.createObjectURL(t),e.before(n)}));var l=e(`[data-etat]`);if(l){let e=async()=>{let t=await fetch(`/gestion/?page=etat`).then(e=>e.json()).catch(()=>({etat:`encours`}));if(t.etat===`deconnecte`)return location.reload();t.html&&t.html!==l.innerHTML&&(l.innerHTML=t.html),t.etat===`encours`&&setTimeout(e,3e4)};e()}document.addEventListener(`submit`,e=>{let t=e.submitter;!e.defaultPrevented&&t&&!t.formTarget&&t.closest(`main`)&&(t.textContent=t.closest(`.entree`)?`Connexion…`:`Enregistrement, ne fermez pas la page…`)});</script></body></html>