import { $, $$, sansAnimation } from './page';

const ville = $('.ville');
const planRue = $('.rue', ville);

/* Souris adoucie : la rue glisse par couches. */
let x = 0;
let vise = 0;
let pause = sansAnimation;
let visible = true;
let prevu = 0;
const image = () => {
  prevu = 0;
  x += (vise - x) * 0.07;
  ville.style.setProperty('--mx', x.toFixed(3));
  if (visible && !document.hidden && !pause && Math.abs(vise - x) > 0.002) prevu = requestAnimationFrame(image);
};
const relancer = () => { if (!prevu && !pause) prevu = requestAnimationFrame(image); };
addEventListener('pointermove', (e) => { vise = (e.clientX / innerWidth) * 2 - 1; relancer(); }, { passive: true });
new IntersectionObserver(([v]) => { visible = v.isIntersecting; if (visible) relancer(); }).observe(ville);
addEventListener('visibilitychange', relancer);

const bouton = $<HTMLButtonElement>('.pause', ville);
bouton.addEventListener('click', () => {
  pause = !pause;
  ville.classList.toggle('figee', pause);
  bouton.setAttribute('aria-label', pause ? 'Relancer les animations' : 'Mettre les animations en pause');
  $('path', bouton).setAttribute('d', pause ? 'M4 2l10 6-10 6z' : 'M3 2h4v12H3zM9 2h4v12H9z');
  relancer();
});

/* Boutiques à visiter et heure à régler. */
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
