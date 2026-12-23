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
// x, largeur, hauteur, pente du toit, colonnes de fenêtres. Le fond d'abord.
const TOURS = [
  [1530, 120, 300, 26, 5], [1772, 130, 372, -34, 5], [2050, 120, 330, 0, 5], [2300, 130, 352, 30, 5],
  [1425, 142, 214, 0, 6], [1590, 152, 268, -30, 6], [1690, 168, 420, 44, 7], [1880, 150, 300, 0, 6],
  [1985, 160, 236, 26, 6], [2150, 172, 388, -40, 7], [2345, 170, 262, 0, 7],
];
const tour = ([x, l, h, pente, colonnes]: number[], n: number) => {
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
      if (hasard() < (n < 4 ? 0.1 : 0.22)) allumees[Math.floor(hasard() * 3)] += vitre;
      else eteintes += vitre;
    }
  }
  const [g, d] = pente > 0 ? [pente, 0] : [0, -pente];
  return `<path class="${n < 4 ? 'loin' : 'pres'}" d="M${x} 600V${haut + g}L${x + l} ${haut + d}V600z"/><path class="eteinte" d="${eteintes}"/>${allumees.map((a, i) => `<path class="lum glace" style="--s:${[0.35, 0.55, 0.72][i]}" d="${a}"/>`).join('')}`;
};

/** La ville entière, de la rue aux tours. */
export const dessinVille = dessinRue
  .replace(/viewBox="[^"]*"/, 'viewBox="330 150 2160 560"')
  .replace('</defs>', `<clipPath id="cote"><path d="M-200-400H${LIMITE}V900H-200z"/></clipPath></defs><g class="cote-rue" clip-path="url(#cote)">`)
  .replace(/<\/svg>\s*$/, `</g><g class="cote-verre"><g class="mur"><path d="M${LIMITE} 600h1300v190h-1300z" fill="#5b5f9c"/><path d="M${LIMITE} 600h1300v12h-1300z" fill="#a9abd8"/></g>${TOURS.map(tour).join('')}</g></svg>`);
