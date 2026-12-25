// Conduit la visite : le défilement de la page fait avancer la caméra. Le texte reste du texte, dans l'ordre de la page.
import type { Ville } from './ville';

const borne = (x: number) => Math.min(1, Math.max(0, x));

export async function visiter(racine: HTMLElement) {
  const toile = racine.querySelector<HTMLCanvasElement>('canvas')!;
  const chapitres = [...racine.querySelectorAll<HTMLElement>('.chapitre')];
  const propos = [...racine.querySelectorAll<HTMLElement>('.propos')];
  const liens = [...racine.querySelectorAll<HTMLAnchorElement>('.plan a')];
  const pause = racine.querySelector<HTMLButtonElement>('.pause')!;
  const { ecrans, place } = JSON.parse(racine.dataset.scene!);
  const leger = matchMedia('(pointer: coarse)').matches || innerWidth < 800;

  const { creerVille } = await import('./ville');
  let ville: Ville;
  try { ville = creerVille(toile, ecrans, place, leger); } catch { location.replace('/?simple'); return; }
  toile.addEventListener('webglcontextlost', () => location.replace('/?simple'));

  // « /?visite=max » garde la qualité maximale, pour les captures.
  const force = new URLSearchParams(location.search).get('visite') === 'max';

  let l = 0; let h = 0;
  const mesurer = () => {
    // La barre d'adresse d'un téléphone change la hauteur sans arrêt : la toile garde la plus grande.
    const w = toile.clientWidth; const k = toile.clientHeight;
    if (w === l && k === h) return;
    l = w; h = k; ville.taille(w, k); change = true;
  };
  const position = () => {
    const y = scrollY;
    for (let i = chapitres.length - 1; i >= 0; i--) {
      const c = chapitres[i]; const haut = c.offsetTop + racine.offsetTop;
      if (y >= haut || i === 0) return i + borne((y - haut) / Math.max(1, c.offsetHeight - (i === chapitres.length - 1 ? innerHeight : 0)));
    }
    return 0;
  };

  let change = true; let arret = false; let temps = 0; let naissance = 0; let avant = 0; let visible = true;
  let ici = position(); let retard = 0; let actif = -1;
  const souris = { x: 0, y: 0 }; const vise = { x: 0, y: 0 };
  // Arrivée en cours de page : la ville est déjà construite.
  if (ici > 0.3) naissance = 1;

  const image = (t: number) => {
    requestAnimationFrame(image);
    const dt = Math.min(100, t - (avant || t)) / 1000; avant = t;
    if (!visible || document.hidden) return;
    const but = position();
    // Saut par un lien : on arrive directement, sans traverser toute la ville.
    if (Math.abs(but - ici) > 0.9) { ici = but; toile.animate([{ opacity: 0 }, { opacity: 1 }], { duration: 700, easing: 'ease-out' }); }
    const ecart = but - ici;
    ici = Math.abs(ecart) < 0.0004 ? but : ici + ecart * (1 - Math.exp(-dt * 5.5));
    souris.x += (vise.x - souris.x) * (1 - Math.exp(-dt * 3)); souris.y += (vise.y - souris.y) * (1 - Math.exp(-dt * 3));
    naissance = Math.min(1, naissance + dt / 2.6);
    if (!arret) temps += dt;
    if (arret && !change && ecart === 0 && naissance === 1) return;
    change = false;
    ville.rendre(ici, temps, naissance, souris);
    if (naissance > 0) racine.classList.add('prete');

    const n = Math.min(chapitres.length - 1, Math.floor(but + 0.02));
    if (n !== actif) { actif = n; racine.classList.toggle('arrivee', n === chapitres.length - 1); liens.forEach((a, i) => (i === n ? a.setAttribute('aria-current', 'step') : a.removeAttribute('aria-current'))); }
    for (const p of propos) {
      const r = p.getBoundingClientRect(); const m = innerHeight;
      const entree = borne((m * 0.5 - r.top) / (m * 0.32)); const sortie = p.closest('.chapitre:last-of-type') ? 1 : borne((r.bottom - m * 0.62) / (m * 0.3));
      p.style.opacity = String(p.classList.contains('premier') ? sortie : Math.min(entree, sortie));
    }

    // Machine lente : on retire un effet, puis de la finesse, avant de saccader.
    if (naissance === 1 && !force) {
      retard = dt > 0.03 ? retard + dt : Math.max(0, retard - dt * 0.6);
      if (retard > 0.9) { retard = 0; if (ville.alleger()) change = true; }
    }
  };
  mesurer();
  await ville.preparer().catch(() => undefined);
  new ResizeObserver(mesurer).observe(toile);
  new IntersectionObserver(([v]) => { visible = v.isIntersecting; change = true; }).observe(racine);
  if (matchMedia('(hover: hover)').matches) addEventListener('pointermove', (e) => {
    if (arret) return;
    vise.x = (e.clientX / innerWidth) * 2 - 1; vise.y = (e.clientY / innerHeight) * 2 - 1;
  }, { passive: true });
  // Au clavier, le texte visé se place en entier à l'écran.
  racine.addEventListener('focusin', (e) => {
    const p = (e.target as HTMLElement).closest('.propos');
    if (p && (e.target as HTMLElement).matches(':focus-visible')) (p.closest('.moitie') ?? p.closest('.chapitre'))?.scrollIntoView();
  });
  pause.hidden = false;
  pause.addEventListener('click', () => {
    arret = !arret;
    if (arret) { vise.x = souris.x; vise.y = souris.y; }
    pause.classList.toggle('arretee', arret);
    pause.setAttribute('aria-label', arret ? 'Reprendre l’animation' : 'Suspendre l’animation');
  });
  requestAnimationFrame(image);
}
