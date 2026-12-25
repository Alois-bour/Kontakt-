// Étals et enseignes des boutiques, dessinés une fois dans une toile. Six genres, sans aucun texte.
import { CanvasTexture, LinearFilter, LinearMipmapLinearFilter } from 'three';

const L = 1024;
const H = 340;
type G = CanvasRenderingContext2D;
const hasard = (() => { let s = 7; return () => (s = (s * 16807) % 2147483647) / 2147483647; })();
const forme = (g: G, d: string, fond = '#1b1b1b', trait = '#f4f4f4', l = 3) => {
  const p = new Path2D(d);
  if (fond) { g.fillStyle = fond; g.fill(p); }
  if (trait) { g.strokeStyle = trait; g.lineWidth = l; g.stroke(p); }
};
const CORAIL = '#ff5a4e';

const vetements = (g: G) => {
  forme(g, 'M20 60H1004', '', '#1b1b1b', 7);
  for (let i = 0; i < 9; i++) { const x = 610 + i * 30; forme(g, `M${x} 60v14l-16 16v${95 + (i % 3) * 14}h32v-${95 + (i % 3) * 14}Z`, ['#262626', '#6a6a6a', '#3d3d3d'][i % 3], '#d8d8d8', 2); }
  [[110, '#1d1d1d', 0], [290, CORAIL, 1], [470, '#2b2b2b', 0]].forEach(([x, c, robe]) => {
    g.save(); g.translate(x as number, 0);
    forme(g, 'M0 330V200M-34 334H34', '', '#1b1b1b', 7);
    forme(g, 'M-9 74v-16a9 11 0 0 1 18 0v16Z', '#2a2a2a', '#eee', 2);
    if (robe) forme(g, 'M-34 84Q0 68 34 84L24 160L70 286H-70L-24 160Z', c as string, '#fff', 3);
    else { forme(g, 'M-44 88Q0 66 44 88L58 210H42L36 130V222H-36V130L-42 210H-58Z', c as string, '#eee', 3); forme(g, 'M0 80V222M-16 78L0 112L16 78', '', '#eee', 2); forme(g, 'M-32 222H32L26 318H6L0 246L-6 318H-26Z', '#4c4c4c', '#ddd', 2); }
    g.restore();
  });
};
const boulangerie = (g: G) => {
  forme(g, 'M0 340V210H1024V340Z', '#202020', '#f0f0f0', 3);
  for (let i = 0; i < 6; i++) forme(g, `M${20 + i * 168} 226h148v96h-148Z`, '#8d8d8d', '#eee', 2);
  for (let i = 0; i < 6; i++) for (let j = 0; j < 5; j++) forme(g, `M${32 + i * 168 + j * 26} 314q11-34 22 0Z`, i === 2 ? CORAIL : '#3a3a3a', '#eee', 1.5);
  for (let i = 0; i < 4; i++) {
    const x = 90 + i * 240;
    for (let j = 0; j < 6; j++) forme(g, `M${x + j * 16} 200L${x - 26 + j * 27} 74q9-15 17-2L${x + 13 + j * 16} 200Z`, j % 2 ? '#474747' : '#2c2c2c', '#e8e8e8', 2);
    forme(g, `M${x - 14} 150h124l-16 62h-92Z`, '#191919', '#f0f0f0', 3);
  }
};
const fleurs = (g: G) => {
  for (let i = 0; i < 9; i++) {
    const x = 60 + i * 112; const h = 120 + hasard() * 110; const y = 336;
    for (let k = 0; k < 13; k++) {
      const a = -1.57 + (k / 12 - 0.5) * 1.9; const r = h * (0.65 + hasard() * 0.4);
      const X = x + Math.cos(a) * r * 0.62; const Y = y - 70 + Math.sin(a) * r;
      forme(g, `M${x} ${y - 60}Q${x + (X - x) * 0.2} ${Y + r * 0.4} ${X} ${Y}`, '', '#202020', 3);
      if (i % 3 === 2) forme(g, `M${X} ${Y}q-20 14-34 46q30-6 34-46q18 18 34 42q-28-4-34-42`, '#262626', '#ddd', 1.5);
      else { g.beginPath(); g.arc(X, Y, 11 + hasard() * 7, 0, 7); g.fillStyle = i === 4 ? CORAIL : hasard() > 0.5 ? '#3b3b3b' : '#1f1f1f'; g.fill(); g.strokeStyle = '#f2f2f2'; g.lineWidth = 2; g.stroke(); }
    }
    forme(g, `M${x - 34} ${y - 74}h68l-10 74h-48Z`, i % 2 ? '#1a1a1a' : '#5b5b5b', '#f0f0f0', 3);
  }
};
const cafe = (g: G) => {
  for (let i = 0; i < 5; i++) { const x = 110 + i * 200; forme(g, `M${x} 0V66M${x - 40} 104Q${x - 34} 64 ${x} 64Q${x + 34} 64 ${x + 40} 104Z`, i === 1 ? CORAIL : '#1d1d1d', '#f0f0f0', 3); }
  for (let i = 0; i < 4; i++) {
    const x = 130 + i * 250;
    forme(g, `M${x - 62} 222h124v11h-124ZM${x - 5} 233h10v96h-10ZM${x - 34} 329h68v8h-68Z`, '#1b1b1b', '#eee', 2.5);
    forme(g, `M${x - 26} 222v-20h28v20ZM${x + 2} 206q13 0 0 11`, '#fafafa', '#222', 2.5);
    for (const s of [-1, 1]) forme(g, `M${x + s * 100} 150V332M${x + s * 100} 252H${x + s * 62}V332`, '', '#1b1b1b', 8);
  }
};
const livres = (g: G) => {
  for (let e = 0; e < 3; e++) {
    const y = 104 + e * 112; let x = 14;
    forme(g, `M0 ${y}H1024v9H0Z`, '#1b1b1b', '#eee', 2);
    while (x < 980) {
      const l = 11 + hasard() * 18; const h = 58 + hasard() * 34; const t = hasard();
      if (t < 0.06) { x += 46; continue; }
      forme(g, `M${x} ${y}v-${h}h${l}v${h}Z`, t > 0.975 ? CORAIL : ['#1c1c1c', '#3c3c3c', '#6c6c6c', '#a5a5a5'][Math.floor(t * 4)], '#eee', 1.3);
      x += l + 1.5;
    }
  }
};
const atelier = (g: G) => {
  forme(g, 'M0 236H1024v22H0ZM60 258h26v82h-26ZM938 258h26v82h-26Z', '#1d1d1d', '#eee', 3);
  for (let i = 0; i < 9; i++) {
    const x = 60 + i * 112;
    if (i % 3 === 0) forme(g, `M${x - 6} 60h12v110h-12ZM${x - 32} 40h64v26h-64Z`, i === 3 ? CORAIL : '#222', '#eee', 2.5);
    else if (i % 3 === 1) forme(g, `M${x - 40} 50h30l70 100-14 12-96-88Z`, '#4a4a4a', '#eee', 2.5);
    else forme(g, `M${x - 5} 84h10v90h-10ZM${x - 18} 40a22 22 0 1 0 36 0v20h-36Z`, '#2c2c2c', '#eee', 2.5);
  }
  forme(g, 'M150 236v-84h120v84M150 194h120', '#7c7c7c', '#1b1b1b', 5);
  forme(g, 'M560 236v-30h230v30Z', '#a5a5a5', '#1b1b1b', 4);
  forme(g, 'M430 236l24-74h20l24 74Z', '#383838', '#eee', 3);
};
const GENRES = [vetements, boulangerie, fleurs, cafe, livres, atelier];

const texture = (toile: HTMLCanvasElement) => {
  const t = new CanvasTexture(toile);
  t.minFilter = LinearMipmapLinearFilter; t.magFilter = LinearFilter; t.anisotropy = 8;
  return t;
};
export function etals() {
  const toile = document.createElement('canvas');
  toile.width = L; toile.height = H * 6;
  const g = toile.getContext('2d')!;
  g.lineJoin = g.lineCap = 'round';
  GENRES.forEach((f, i) => { g.save(); g.beginPath(); g.rect(0, i * H + 2, L, H - 4); g.clip(); g.translate(0, i * H); f(g); g.restore(); });
  return texture(toile);
}
/** Cintre, pain, fleur, tasse, livre, marteau. */
const SIGNES = [
  'M64 46c0-9 13-9 13 0 0 7-13 7-13 16L24 88h80L64 62',
  'M28 88C22 52 48 34 64 34s42 18 36 54ZM46 48l8 16M64 42v18M82 48l-8 16',
  'M64 62V104M64 104C50 92 42 90 34 92M64 100C78 88 86 86 94 88M64 62a13 13 0 1 0-13-13 13 13 0 1 0 13 13 13 13 0 1 0 13-13 13 13 0 1 0-13 13',
  'M34 50h50v26a18 18 0 0 1-18 18H52a18 18 0 0 1-18-18ZM84 56h6a11 11 0 0 1 0 22h-6M50 28v10M66 28v10',
  'M64 44C52 34 38 34 28 38v52c10-4 24-4 36 6 12-10 26-10 36-6V38c-10-4-24-4-36 6v52',
  'M36 34h44l12 12v12H36ZM56 58h14v44H56Z',
];
export function signes() {
  const toile = document.createElement('canvas');
  toile.width = 768; toile.height = 128;
  const g = toile.getContext('2d')!;
  g.fillStyle = '#000'; g.fillRect(0, 0, 768, 128);
  g.lineJoin = g.lineCap = 'round'; g.lineWidth = 6; g.strokeStyle = '#fff';
  SIGNES.forEach((d, i) => { g.save(); g.translate(i * 128, 0); g.stroke(new Path2D(d)); g.restore(); });
  return texture(toile);
}
