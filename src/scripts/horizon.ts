// Dessin de la ville : la rue commerçante, puis, à sa suite, le quartier de verre. Même trait, même nuit.
import rue from '../assets/ville/rue.svg?raw';

/** La rue seule : ni étoiles, ni lune, ni boutiques cliquables. */
export const dessinRue = rue
  .replace(/<g class="et">.*?<\/g>/s, '')
  .replace(/<g class="lune et">.*?<\/g>/s, '')
  .replace(/<g class="shop".*?<\/g>/gs, '')
  .replace('role="group" aria-label="Une rue commerçante"', 'aria-hidden="true"');

/** Abscisse où la rue laisse place aux tours. */
const LIMITE = 1410;
// x, largeur, hauteur, pente du toit, colonnes de fenêtres, et service logé dans la tour.
type Tour = [number, number, number, number, number, string?];
const FOND: Tour[] = [[1530, 120, 300, 26, 5], [1772, 130, 372, -34, 5], [2050, 120, 330, 0, 5], [2300, 130, 352, 30, 5]];
const DEVANT: Tour[] = [
  [1425, 142, 214, 0, 6], [1590, 152, 268, -30, 6], [1690, 168, 420, 44, 7], [1880, 150, 300, 0, 6],
  [1985, 160, 236, 26, 6], [2150, 172, 388, -40, 7], [2345, 170, 262, 0, 7],
];
// Le quartier de verre seul, sur toute la largeur.
const QUARTIER_FOND: Tour[] = [[60, 120, 290, 24, 5], [330, 130, 340, -30, 5], [640, 120, 300, 0, 5], [930, 130, 372, 30, 5], [1250, 124, 318, -26, 5], [1560, 130, 356, 0, 5], [1840, 120, 300, 28, 5], [2050, 124, 336, 0, 5]];
const QUARTIER: Tour[] = [
  [-30, 150, 210, 0, 6], [140, 172, 330, 36, 7, 'commercial'], [340, 150, 232, 0, 6], [505, 168, 286, -32, 7, 'planning'], [700, 160, 214, 0, 6],
  [885, 186, 430, 46, 8, 'direction'], [1100, 150, 250, 0, 6], [1270, 172, 316, -34, 7, 'administratif'], [1465, 160, 222, 24, 6], [1650, 176, 372, 0, 7, 'stock'],
  [1850, 156, 246, -26, 6], [2025, 170, 300, 0, 7],
];
const tour = ([x, l, h, pente, colonnes, service]: Tour, n: number, loin: boolean) => {
  // Suite fixe : la ville est la même à chaque construction du site.
  let graine = 97 * (n + 3);
  const hasard = () => (graine = (graine * 16807) % 2147483647) / 2147483647;
  const haut = 600 - h;
  const pas = (l - 20) / colonnes;
  const allumees = ['', '', ''];
  let eteintes = '';
  for (let y = haut + Math.abs(pente) + 16; y < 580; y += 21) {
    for (let c = 0; c < colonnes; c++) {
      const vitre = `M${(x + 10 + c * pas + 2.5).toFixed(1)} ${y}h${(pas - 5).toFixed(1)}v12h-${(pas - 5).toFixed(1)}z`;
      if (hasard() < (loin ? 0.1 : 0.22)) allumees[Math.floor(hasard() * 3)] += vitre;
      else eteintes += vitre;
    }
  }
  const [g, d] = pente > 0 ? [pente, 0] : [0, -pente];
  return `<g${service ? ` class="service ${service}"` : ''}><path class="${loin ? 'loin' : 'pres'}" d="M${x} 600V${haut + g}L${x + l} ${haut + d}V600z"/><path class="eteinte" d="${eteintes}"/>${allumees.map((a, i) => `<path class="lum glace" style="--s:${[0.35, 0.55, 0.72][i]}" d="${a}"/>`).join('')}</g>`;
};
const tours = (fond: Tour[], devant: Tour[]) => fond.map((t, i) => tour(t, i, true)).join('') + devant.map((t, i) => tour(t, i + fond.length, false)).join('');
const sol = (x: number) => `<g class="mur"><path d="M${x} 600h2400v190h-2400z" fill="#5b5f9c"/><path d="M${x} 600h2400v12h-2400z" fill="#a9abd8"/></g>`;

/** La ville entière, de la rue aux tours. */
export const dessinVille = dessinRue
  .replace(/viewBox="[^"]*"/, 'viewBox="330 150 2160 560"')
  .replace('</defs>', `<clipPath id="cote"><path d="M-200-400H${LIMITE}V900H-200z"/></clipPath></defs><g class="cote-rue" clip-path="url(#cote)">`)
  .replace(/<\/svg>\s*$/, `</g><g class="cote-verre">${sol(LIMITE)}${tours(FOND, DEVANT)}</g></svg>`);

/** Le quartier de verre seul. */
export const dessinTours = `<svg viewBox="0 130 2160 560" aria-hidden="true">${sol(-100)}${tours(QUARTIER_FOND, QUARTIER)}</svg>`;
