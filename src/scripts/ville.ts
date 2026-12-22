import { creerTours } from './tours';
import { $, $$, grandEcran, sansAnimation } from './webgl';

const ville = $('.ville');
const vue = ville.dataset.vue;
const planRue = ville.querySelector<HTMLElement>('.rue');
const planTours = ville.querySelector<HTMLElement>('.tours');
const svg = planRue?.querySelector('svg');

/* Souris adoucie : la rue glisse par couches, la ville de verre tourne. */
const souris = { x: 0, y: 0, vx: 0, vy: 0 };
addEventListener('pointermove', (e) => {
  souris.vx = (e.clientX / innerWidth) * 2 - 1;
  souris.vy = (e.clientY / innerHeight) * 2 - 1;
  if (vue === 'accueil' && e.pointerType === 'mouse' && grandEcran() && scrollY < innerHeight * 0.6) {
    const gauche = e.clientX < innerWidth / 2;
    ville.classList.toggle('vers-gauche', gauche);
    ville.classList.toggle('vers-droite', !gauche);
  }
}, { passive: true });

/* À l'accueil, la rue se réduit pour rester sous les textes. Les tours s'alignent sur son trottoir. */
let sol = 120;
const cadrer = () => {
  if (vue !== 'accueil' || !svg) return;
  const w = ville.clientWidth;
  const l = Math.max(w, 1500);
  const e = grandEcran() ? Math.min(1, Math.max((w * 0.6) / l, (ville.clientHeight * 1.36) / l)) : 1;
  svg.style.transformOrigin = `${(l - w) / 2}px 100%`;
  svg.style.scale = String(e);
  sol = l * (175 / 2030) * e;
};
cadrer();

let tours: ReturnType<typeof creerTours> = null;
let pause = sansAnimation;
let visible = true;
let temps = 0;
let avant = 0;
let prevu = 0;
/* Machine trop lente : l'image fixe reprend sa place, et les plaques se rangent. */
const figerTours = () => {
  tours = null;
  planTours?.classList.replace('pret', 'fixe');
  planTours?.querySelectorAll<HTMLElement>('.plaque, .bulle').forEach((e) => e.removeAttribute('style'));
};
const image = (t: number) => {
  prevu = 0;
  const dt = Math.max(0, Math.min(100, t - avant));
  avant = t;
  souris.x += (souris.vx - souris.x) * 0.07;
  souris.y += (souris.vy - souris.y) * 0.07;
  if (!pause) temps += Math.min(50, dt) / 1000;
  if (!sansAnimation) ville.style.setProperty('--mx', souris.x.toFixed(3));
  const r = ville.getBoundingClientRect();
  const tient = tours?.({ temps, dt, defile: Math.max(0, Math.min(1, -r.top / r.height)), x: sansAnimation ? 0 : souris.x, y: sansAnimation ? 0 : souris.y, sol, cadreEntier: vue === 'pme' }) ?? true;
  if (!tient) figerTours();
  if (visible && !document.hidden && !pause) prevu = requestAnimationFrame(image);
};
const relancer = () => {
  if (prevu) return;
  avant = performance.now();
  prevu = requestAnimationFrame(image);
};
new IntersectionObserver(([v]) => { visible = v.isIntersecting; if (visible) relancer(); }).observe(ville);
addEventListener('visibilitychange', relancer);
addEventListener('resize', () => { cadrer(); relancer(); });

/* La 3D démarre une fois la page affichée. Sans carte graphique, une image la remplace. */
if (planTours) {
  const demarrer = () => {
    try {
      tours = creerTours(planTours, relancer);
      if (tours) relancer();
    } catch (e) { console.warn('Scène 3D indisponible', e); }
    planTours.classList.add(tours ? 'pret' : 'fixe');
  };
  const attendre = () => ('requestIdleCallback' in window ? requestIdleCallback(demarrer, { timeout: 1500 }) : setTimeout(demarrer, 200));
  if (document.readyState === 'complete') attendre();
  else addEventListener('load', attendre, { once: true });
}

const bouton = $<HTMLButtonElement>('.pause', ville);
bouton.addEventListener('click', () => {
  pause = !pause;
  ville.classList.toggle('figee', pause);
  bouton.setAttribute('aria-label', pause ? 'Relancer les animations' : 'Mettre les animations en pause');
  $('path', bouton).setAttribute('d', pause ? 'M4 2l10 6-10 6z' : 'M3 2h4v12H3zM9 2h4v12H9z');
  relancer();
});

/* Page des petites entreprises : boutiques à visiter et heure à régler. */
if (vue === 'petites' && planRue) {
  const nuit = $<HTMLInputElement>('.heure input', ville);
  nuit.addEventListener('input', () => ville.style.setProperty('--heure', String(nuit.valueAsNumber / 100)));
  const textes: Record<string, string> = JSON.parse(planRue.dataset.textes ?? '{}');
  const bulle = $('.bulle', planRue);
  const boutiques = $$<SVGGElement>('.shop', planRue);
  const survol = matchMedia('(hover: hover)').matches;
  const dire = (g: SVGGElement) => {
    boutiques.forEach((b) => b.classList.toggle('on', b === g));
    const r = g.getBoundingClientRect();
    const h = planRue.getBoundingClientRect();
    const titre = document.createElement('b');
    titre.textContent = g.dataset.k ?? '';
    bulle.replaceChildren(titre, textes[g.dataset.k ?? ''] ?? '');
    // Au doigt ou au clavier, la boutique choisie vient au centre. À la souris, la rue reste en place.
    const milieu = r.left + r.width / 2 - h.left + planRue.scrollLeft;
    let debut = planRue.scrollLeft;
    if (!survol || g.matches(':focus-visible')) {
      debut = Math.max(0, Math.min(planRue.scrollWidth - h.width, milieu - h.width / 2));
      planRue.scrollTo({ left: debut, behavior: sansAnimation ? 'instant' : 'smooth' });
    }
    const l = Math.min(145, h.width / 2 - 10);
    bulle.style.left = `${debut + Math.max(l + 8, Math.min(h.width - l - 8, milieu - debut))}px`;
    bulle.style.top = `${r.bottom - h.top - r.height * 0.36}px`;
    bulle.classList.add('visible');
  };
  for (const g of boutiques) {
    g.addEventListener('click', () => dire(g));
    g.addEventListener('focus', () => dire(g));
    g.addEventListener('pointerenter', (e) => { if (e.pointerType === 'mouse') dire(g); });
    g.addEventListener('keydown', (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); dire(g); } });
  }
}
