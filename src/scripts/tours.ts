import source from './tours.glsl?raw';
import { $, $$, grandEcran, programme, sansAnimation, sansCarteGraphique, toile } from './webgl';

type V3 = [number, number, number];
// x, z, demi-largeur, demi-profondeur, hauteur, orientation, pente du toit, graine
const TOURS = [
  [0, 0.1, 0.52, 0.52, 4.15, 0.5, 0.55, 1], [-1.45, 0.75, 0.5, 0.42, 2.75, 0.18, 0, 2], [1.4, 0.8, 0.46, 0.5, 3.1, -0.35, -0.5, 3],
  [-2.55, 0.45, 0.52, 0.46, 2.05, 0.35, 0.4, 4], [2.55, 0.55, 0.55, 0.44, 2.2, -0.12, 0, 5], [-0.75, -1.5, 0.45, 0.5, 3.35, 0.1, 0, 6],
  [0.95, -1.7, 0.55, 0.45, 3.75, -0.2, 0.35, 7], [-2.15, -1.4, 0.5, 0.5, 2.95, 0.6, 0, 8], [2.25, -1.5, 0.45, 0.5, 3, 0.3, -0.4, 9],
  [-3.7, -0.9, 0.55, 0.5, 2.3, 0.1, 0, 10], [3.75, -0.8, 0.5, 0.5, 2.6, -0.4, 0.3, 11], [-4.9, 0.2, 0.5, 0.5, 1.7, 0.3, 0, 12],
  [4.8, 0.1, 0.55, 0.5, 1.75, 0.2, 0, 13], [-5.4, -1.9, 0.6, 0.5, 2.6, 0, 0.3, 14], [5.5, -1.9, 0.6, 0.5, 2.9, 0.1, 0, 15],
];
// Services reliés deux à deux : les cinq premières tours portent une plaque.
const LIENS = [[3, 1], [1, 0], [0, 2], [2, 4], [3, 0], [0, 4]];

const croix = (a: V3, b: V3): V3 => [a[1] * b[2] - a[2] * b[1], a[2] * b[0] - a[0] * b[2], a[0] * b[1] - a[1] * b[0]];
const produit = (a: V3, b: V3) => a[0] * b[0] + a[1] * b[1] + a[2] * b[2];
const unite = (a: V3): V3 => { const l = Math.hypot(...a); return [a[0] / l, a[1] / l, a[2] / l]; };

export interface Vue { temps: number; dt: number; defile: number; x: number; y: number; sol: number; cadreEntier: boolean }

export function creerTours(plan: HTMLElement, redessiner: () => void) {
  const plaques = $$<HTMLButtonElement>('.plaque', plan);
  const bulle = $('.bulle', plan);
  let choix = -1;
  plaques.forEach((b, i) => {
    const dire = () => {
      choix = i;
      const titre = document.createElement('b');
      titre.textContent = b.textContent;
      bulle.replaceChildren(titre, b.dataset.texte ?? '');
      bulle.classList.add('visible');
      plaques.forEach((p) => p.classList.toggle('active', p === b));
      redessiner();
    };
    b.addEventListener('click', dire);
    b.addEventListener('focus', dire);
    b.addEventListener('pointerenter', (e) => { if (e.pointerType === 'mouse') dire(); });
  });

  const cv = $<HTMLCanvasElement>('.verre', plan);
  // Sans vraie carte graphique, l'image fixe du quartier reste affichée.
  const gl = cv.getContext('webgl', { alpha: false, antialias: false, failIfMajorPerformanceCaveat: true });
  if (!gl || sansCarteGraphique(gl)) return null;
  const u = programme(gl, source);
  gl.uniform4fv(u('A'), TOURS.flatMap((t) => t.slice(0, 4)));
  gl.uniform4fv(u('B'), TOURS.flatMap((t) => t.slice(4)));
  const fine = toile(cv, 1.5);
  const cvLiens = $<HTMLCanvasElement>('.liens', plan);
  const c = cvLiens.getContext('2d')!;
  const fineLiens = toile(cvLiens, 2);

  return ({ temps: s, dt, defile, x, y, sol: solRue, cadreEntier }: Vue) => {
    const [w, h] = fine.taille();
    const q = fine.q;
    const W = w / q;
    const H = h / q;
    const large = grandEcran();
    gl.viewport(0, 0, w, h);
    // Caméra : elle tourne légèrement avec la souris, et s'élève au défilement.
    const a = Math.sin(s * 0.11) * 0.12 + x * (cadreEntier ? 0.34 : 0.16) + defile * 0.5;
    const oy = (cadreEntier ? 1.25 : 1.5) - y * 0.35 + defile * 2.6;
    const o: V3 = [Math.sin(a) * 9, oy, Math.cos(a) * 9];
    const f = unite([-o[0], 1.7 - oy, -o[2]]);
    const droite = unite(croix(f, [0, 1, 0]));
    const haut = croix(droite, f);
    const projeter = (p: V3) => {
      const v: V3 = [p[0] - o[0], p[1] - o[1], p[2] - o[2]];
      const z = produit(v, f);
      return [(produit(v, droite) * 1.8) / z, (produit(v, haut) * 1.8) / z];
    };
    const taille = large
      ? (cadreEntier ? Math.min(W * 0.39, H * 0.76) : Math.min(W * 0.46, H * 0.52))
      : (cadreEntier ? Math.min(W * 0.66, H * 0.44) : W * 0.62);
    const cx = W * (large ? (cadreEntier ? 0.75 : 0.79) : (cadreEntier ? 0.5 : 0.55));
    const sol = large ? (cadreEntier ? H * 0.13 : solRue) : H * (cadreEntier ? 0.11 : 0.045);
    const cy = sol - projeter([0, 0, 1.3])[1] * taille;
    gl.uniform2f(u('C'), cx * q, cy * q);
    gl.uniform1f(u('S'), taille * q);
    gl.uniform1f(u('T'), s);
    gl.uniform1f(u('Q'), choix < 0 ? -9 : choix);
    gl.uniform3fv(u('O'), o);
    gl.uniform3fv(u('F'), f);
    gl.uniform3fv(u('U'), droite);
    gl.uniform3fv(u('V'), haut);
    gl.drawArrays(gl.TRIANGLES, 0, 3);
    const tient = sansAnimation || fine.mesurer(dt);

    const toits = TOURS.slice(0, 5).map((t) => {
      const [px, py] = projeter([t[0], t[4] + 0.02, t[1]]);
      return [cx + px * taille, H - cy - py * taille];
    });
    fineLiens.taille();
    c.setTransform(fineLiens.q, 0, 0, fineLiens.q, 0, 0);
    c.clearRect(0, 0, W, H);
    c.lineCap = 'round';
    LIENS.forEach(([i, j], k) => {
      const [p, r] = [toits[i], toits[j]];
      const m = [(p[0] + r[0]) / 2, Math.min(p[1], r[1]) - Math.abs(p[0] - r[0]) * 0.32 - 14];
      const vif = choix === i || choix === j;
      c.beginPath();
      c.moveTo(p[0], p[1]);
      c.quadraticCurveTo(m[0], m[1], r[0], r[1]);
      c.strokeStyle = `rgba(150,205,255,${vif ? 0.95 : 0.4})`;
      c.lineWidth = vif ? 2.4 : 1.4;
      c.stroke();
      c.shadowColor = '#9fd0ff';
      c.shadowBlur = 12;
      c.fillStyle = '#fff';
      for (let n = 0; n < 2; n++) {
        const z = (s * 0.2 + n * 0.5 + k * 0.17) % 1;
        const v = 1 - z;
        const en = (e: number) => v * v * p[e] + 2 * v * z * m[e] + z * z * r[e];
        c.beginPath();
        c.arc(en(0), en(1), 3.4, 0, 7);
        c.fill();
      }
      c.shadowBlur = 0;
    });
    plaques.forEach((b, i) => {
      const l = b.offsetWidth / 2 + 8;
      b.style.transform = `translate(${Math.max(l, Math.min(W - l, toits[i][0]))}px,${toits[i][1]}px) translate(-50%,-50%)`;
    });
    if (choix >= 0) {
      const l = Math.min(150, W / 2 - 12);
      bulle.style.left = `${Math.max(l + 10, Math.min(W - l - 10, toits[choix][0]))}px`;
      bulle.style.top = `${toits[choix][1] + 30}px`;
    }
    return tient;
  };
}
