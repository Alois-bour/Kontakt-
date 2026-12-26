// La ville en trois dimensions. Une rue commerçante mène à la tour K, puis à l'avenue des réalisations et à la place Stanislas.
// Repère : la tour est à l'origine, les rues passent tous les 40 mètres, la visite avance vers les z négatifs.
import {
  AdditiveBlending, BackSide, BoxGeometry, BufferAttribute, BufferGeometry, Color, ColorManagement, CylinderGeometry, DoubleSide, ExtrudeGeometry, Group,
  HalfFloatType, InstancedBufferAttribute, InstancedBufferGeometry, InstancedMesh, LinearSRGBColorSpace, Matrix4, Mesh, PerspectiveCamera, PlaneGeometry, Points,
  QuadraticBezierCurve3, Scene, ShaderMaterial, Shape, SphereGeometry, Texture, TextureLoader, TubeGeometry, Vector2, Vector3, WebGLRenderer, WebGLRenderTarget,
} from 'three';
import { EffectComposer } from 'three/examples/jsm/postprocessing/EffectComposer.js';
import { RenderPass } from 'three/examples/jsm/postprocessing/RenderPass.js';
import { ShaderPass } from 'three/examples/jsm/postprocessing/ShaderPass.js';
import { UnrealBloomPass } from 'three/examples/jsm/postprocessing/UnrealBloomPass.js';
import { mergeGeometries } from 'three/examples/jsm/utils/BufferGeometryUtils.js';
import { etals, signes } from './etals';
import * as N from './nuanceurs';

ColorManagement.enabled = false;

export interface Ecran { image: string }
type Repere = [quand: number, position: number[], cible: number[], champ: number, brume: number];

const TOUR = 104;
const CENTRE_PLACE = -425;
const RAYON_PLACE = 95;
const borne = (x: number, a = 0, b = 1) => Math.min(b, Math.max(a, x));
const doux = (a: number, b: number, x: number) => { const t = borne((x - a) / (b - a)); return t * t * (3 - 2 * t); };

export function creerVille(toile: HTMLCanvasElement, ecrans: Ecran[], imagePlace: string, leger: boolean, imagePrete: () => void) {
  const moteur = new WebGLRenderer({ canvas: toile, antialias: leger, powerPreference: 'high-performance' });
  moteur.outputColorSpace = LinearSRGBColorSpace;
  moteur.setClearColor(0x060606);
  const scene = new Scene();
  const camera = new PerspectiveCamera(50, 1, 0.3, 1400);
  camera.matrixAutoUpdate = true;

  const U = {
    uCam: { value: new Vector3() }, uBrume: { value: 0.003 }, uTemps: { value: 0 }, uNaissance: { value: 0 },
    uAllume: { value: 0.16 }, uMontee: { value: -20 }, uOnde: { value: 0 }, uRideau: { value: 999 }, uTrace: { value: 0 },
    uEchelle: { value: 800 }, uReflet: { value: null as Texture | null }, uProjReflet: { value: new Matrix4() }, uMiroir: { value: 0 }, uPlace: { value: 0 },
  };
  const matiere = (vertexShader: string, fragmentShader: string, plus: object = {}, propres: object = {}) =>
    new ShaderMaterial({ vertexShader, fragmentShader, uniforms: { ...U, ...propres }, ...plus });
  const ajouter = <T extends Mesh | Points>(o: T): T => { o.frustumCulled = false; scene.add(o); return o; };

  let graine = 217;
  const hasard = () => (graine = (graine * 16807) % 2147483647) / 2147483647;

  /* ---------- Bâtiments ---------- */
  const posImm: number[] = []; const taiImm: number[] = []; const infImm: number[] = [];
  const immeuble = (x: number, z: number, l: number, h: number, p = l, genre = 0) => { posImm.push(x, 0, z); taiImm.push(l, h, p); infImm.push(hasard(), genre); };
  const sommets: Vector3[] = [];
  immeuble(0, 0, 22, TOUR, 22, 1);
  immeuble(0, 0, 13, TOUR + 7, 13, 2);
  const nEcrans = ecrans.length;
  const pasEcran = nEcrans > 1 ? Math.min(80, 200 / (nEcrans - 1)) : 80;
  const zEcran = (i: number) => -80 - i * pasEcran;

  for (let i = -9; i <= 9; i++) for (let j = -11; j <= 9; j++) {
    const x = i * 40; const z = j * 40;
    if (i === 0 && j === 0) continue;
    if (Math.hypot(x, z - CENTRE_PLACE) < 128 || (z < -300 && Math.abs(x) < 118)) continue;
    // Rue commerçante, de part et d'autre de x = 20 : maisons mitoyennes, basses.
    if ((i === 0 || i === 1) && j >= 2 && j <= 6) {
      for (let k = -1; k <= 1; k++) for (const c of [-1, 1]) immeuble(x + c * 7, z + k * 9.33, 14, 10 + Math.round(hasard() * 3) * 3.3, 9.33);
      continue;
    }
    if ((i === 0 || i === 1 || i === -1) && (j === 1) && i !== -1) continue; // parvis
    if (i === 1 && j === 0) { immeuble(x + 5, z, 17, 9, 24); continue; }
    // Avenue des réalisations : côté ouest bas, pour porter les écrans et laisser voir la tour.
    if (i === 0 && j < 0) { immeuble(x, z, 26, 6.6, 26); continue; }
    if (i === 1 && j < 0 && j > -9) { immeuble(x + 2, z + 6.5, 22, 10 + hasard() * 16, 12); immeuble(x + 2, z - 7, 22, 12 + hasard() * 22, 13); continue; }
    const r = Math.hypot(x, z);
    const haut = 78 * Math.exp(-r / 150) + 12;
    const t = hasard();
    if (t < 0.36) { const h = haut * (0.7 + hasard() * 0.75); immeuble(x, z, 24 + hasard() * 4, h); if (h > 34) sommets.push(new Vector3(x, h, z)); }
    else if (t < 0.7) {
      const h = haut * (0.6 + hasard()); immeuble(x - 7, z, 13, h, 27); immeuble(x + 7.5, z - 7, 12, h * (0.4 + hasard() * 0.5), 12); immeuble(x + 7.5, z + 7, 12, h * (0.3 + hasard() * 0.4), 13);
      if (h > 34) sommets.push(new Vector3(x - 7, h, z));
    } else {
      const h = haut * (0.8 + hasard() * 0.6); immeuble(x, z, 27, h * 0.32); immeuble(x + 1, z - 1, 17, h);
      if (h > 34) sommets.push(new Vector3(x + 1, h, z - 1));
    }
  }
  const repeter = (base: BufferGeometry, n: number, attributs: Record<string, [number[], number]>) => {
    const g = new InstancedBufferGeometry();
    g.index = base.index;
    for (const [nom, a] of Object.entries(base.attributes)) g.setAttribute(nom, a);
    for (const [nom, [valeurs, taille]] of Object.entries(attributs)) g.setAttribute(nom, new InstancedBufferAttribute(new Float32Array(valeurs), taille));
    g.instanceCount = n;
    return g;
  };
  const cube = new BoxGeometry(1, 1, 1).translate(0, 0.5, 0);
  ajouter(new Mesh(repeter(cube, posImm.length / 3, { aPos: [posImm, 3], aTaille: [taiImm, 3], aInfo: [infImm, 2] }), matiere(N.batiment.vertexShader, N.batiment.fragmentShader)));

  /* ---------- Boutiques ---------- */
  const posB: number[] = []; const infB: number[] = []; const posS: number[] = []; const infS: number[] = []; const posE: number[] = []; const infE: number[] = []; const posH: number[] = [];
  let rang = 0;
  for (let j = 6; j >= 2; j--) for (let k = 1; k >= -1; k--) for (const cote of [1, -1]) {
    const z = j * 40 + k * 9.33; const x = 20 - cote * 6; // côté 1 : façade tournée vers les x positifs, à gauche de la visite
    const genre = (rang * 5 + (cote > 0 ? 2 : 0)) % 6; const avance = hasard();
    posB.push(x + cote * 0.06, 0, z); infB.push(cote, 9.1, genre, avance);
    posH.push(x + cote * 0.1, 0.03, z);
    if (rang % 3 !== 1) { posS.push(x + cote * 0.08, 3.95, z); infS.push(cote, 9.1, rang % 5 === 2 ? 0 : 1, rang % 5 === 2 ? 0.99 : avance); }
    posE.push(x + cote * 1.05, 5.5, z - 3.6); infE.push(cote, 1, genre, avance);
    rang++;
  }
  const tEtals = { value: etals() }; const tSignes = { value: signes() };
  // L'axe des immeubles tombe à x = 14 et x = 26 : la rue fait douze mètres de large.
  const plan = new PlaneGeometry(1, 1).translate(0, 0.5, 0);
  ajouter(new Mesh(repeter(plan, posB.length / 3, { aPos: [posB, 3], aInfo: [infB, 4] }), matiere(N.vitrine.vertexShader, N.vitrine.fragmentShader, { side: DoubleSide }, { uEtals: tEtals })));
  const geoStore = new BufferGeometry();
  geoStore.setAttribute('position', new BufferAttribute(new Float32Array([0, 0.35, -0.5, 0, 0.35, 0.5, 1.7, -0.55, -0.5, 1.7, -0.55, 0.5, 1.7, -0.95, -0.5, 1.7, -0.95, 0.5]), 3));
  geoStore.setAttribute('uv', new BufferAttribute(new Float32Array([0, 1, 1, 1, 0, 0.22, 1, 0.22, 0, 0, 1, 0]), 2));
  geoStore.setAttribute('normal', new BufferAttribute(new Float32Array(18), 3));
  geoStore.setIndex([0, 1, 2, 2, 1, 3, 2, 3, 4, 4, 3, 5]);
  ajouter(new Mesh(repeter(geoStore, posS.length / 3, { aPos: [posS, 3], aInfo: [infS, 4] }), matiere(N.devant.vertexShader, N.devant.store, { side: DoubleSide })));
  const geoHalo = new BufferGeometry();
  geoHalo.setAttribute('position', new BufferAttribute(new Float32Array([0, 0, -0.62, 0, 0, 0.62, 6, 0, -0.75, 6, 0, 0.75]), 3));
  geoHalo.setAttribute('uv', new BufferAttribute(new Float32Array([0, 0, 1, 0, 0, 1, 1, 1]), 2));
  geoHalo.setAttribute('normal', new BufferAttribute(new Float32Array(12), 3));
  geoHalo.setIndex([0, 1, 2, 2, 1, 3]);
  const halosSol = ajouter(new Mesh(repeter(geoHalo, posH.length / 3, { aPos: [posH, 3], aInfo: [infB, 4] }), matiere(N.devant.vertexShader, N.devant.halo, { side: DoubleSide, transparent: true, depthWrite: false, blending: AdditiveBlending })));
  halosSol.renderOrder = 3;
  ajouter(new Mesh(repeter(new PlaneGeometry(1.25, 1.25), posE.length / 3, { aPos: [posE, 3], aInfo: [infE, 4] }), matiere(N.devant.vertexShader, N.devant.enseigne, { side: DoubleSide }, { uSignes: tSignes })));

  /* ---------- Mobilier, enseigne K, supports d'écrans ---------- */
  const teinter = (g: BufferGeometry, c: string) => {
    const k = new Color(c); const n = g.attributes.position.count; const t = new Float32Array(n * 3);
    for (let i = 0; i < n; i++) t.set([k.r, k.g, k.b], i * 3);
    g.setAttribute('color', new BufferAttribute(t, 3)); g.deleteAttribute('uv');
    return g.index ? g.toNonIndexed() : g;
  };
  const boite = (l: number, h: number, p: number, x: number, y: number, z: number, c: string) => teinter(new BoxGeometry(l, h, p).translate(x, y, z), c);
  // Lanterne à trois têtes, dans l'esprit de celles de la place.
  const lampe = mergeGeometries([
    teinter(new CylinderGeometry(0.055, 0.1, 4.6, 8).translate(0, 2.3, 0), '#4a4a4a'), teinter(new CylinderGeometry(0.2, 0.28, 0.7, 8).translate(0, 0.35, 0), '#3a3a3a'),
    boite(0.05, 0.05, 1.5, 0, 4.25, 0, '#5a5a5a'),
    ...[-0.72, 0, 0.72].flatMap((z) => { const y = z ? 4.62 : 5.1; return [teinter(new CylinderGeometry(0.2, 0.12, 0.42, 6).translate(0, y, z), '#ffffff'), teinter(new CylinderGeometry(0.03, 0.24, 0.17, 6).translate(0, y + 0.29, z), '#444444')]; }),
  ])!;
  const lampes: number[][] = [];
  for (let z = 256; z >= 62; z -= 24) lampes.push([15.6, z], [24.4, z - 12]);
  for (const [x, z] of [[-14, 27], [-14, 50], [8, 27], [8, 50], [32, 27], [50, 27], [32, 50], [50, 50]]) lampes.push([x, z]);
  for (let z = -40; z > -300; z -= 40) lampes.push([14.8, z + 18], [25.2, z + 18]);
  const matUni = matiere(N.uni.vertexShader, N.uni.fragmentShader, { side: DoubleSide });
  const mats = new InstancedMesh(lampe, matUni, lampes.length);
  const m4 = new Matrix4();
  const halo: number[] = []; const tHalo: number[] = [];
  lampes.forEach(([x, z], i) => { mats.setMatrixAt(i, m4.makeTranslation(x, 0, z)); halo.push(x, 4.8, z); tHalo.push(5.5); });
  ajouter(mats);

  const pieces = ['M0 0H34V100H0Z', 'M40 35L68 0H108L68 46H40Z', 'M40 54H68L108 100H68L40 65Z'].map((d) => {
    const s = new Shape(); let x = 0; let y = 0; let premier = true;
    for (const [, c, a] of d.matchAll(/([MLHV])([^MLHVZ]*)/g)) {
      const v = a.trim().split(/[ ,]+/).map(Number);
      if (c === 'H') x = v[0]; else if (c === 'V') y = v[0]; else [x, y] = v;
      if (premier) s.moveTo(x - 54, 50 - y); else s.lineTo(x - 54, 50 - y);
      premier = false;
    }
    return new ExtrudeGeometry(s, { depth: 9, bevelEnabled: false });
  });
  const enseigne = mergeGeometries(pieces)!;
  enseigne.scale(0.135, 0.135, 0.135);
  const kNu = enseigne; kNu.deleteAttribute('uv');
  const kCouleur = new Float32Array(kNu.attributes.position.count * 3);
  for (let i = 0; i < kCouleur.length; i += 3) { const face = Math.abs(kNu.attributes.normal.getZ(i / 3)) > 0.5; kCouleur.set(face ? [1, 0.353, 0.306] : [0.5, 0.15, 0.13], i); }
  kNu.setAttribute('color', new BufferAttribute(kCouleur, 3));
  for (const [x, z, a] of [[0, 11.15, 0], [0, -11.15, Math.PI], [11.15, 0, Math.PI / 2]]) { const k = ajouter(new Mesh(kNu, matUni)); k.position.set(x, TOUR - 11, z); k.rotation.y = a; }
  // Mâts au sommet de la tour
  ajouter(new Mesh(mergeGeometries([boite(0.25, 16, 0.25, -2, TOUR + 15, 0, '#dddddd'), boite(0.2, 10, 0.2, 1.5, TOUR + 12, 1, '#aaaaaa'), boite(0.5, 0.5, 0.5, -2, TOUR + 23, 0, '#ff5a4e')])!, matUni));
  halo.push(-2, TOUR + 23, 0); tHalo.push(9);

  /* ---------- Réalisations ---------- */
  const charger = new TextureLoader();
  const LE = 27; const HE = LE / 1.7;
  const panneaux = ecrans.map((e, i) => {
    const uniformes = { uImage: { value: null as Texture | null }, uRevele: { value: 0 }, uCadrage: { value: new Vector2(1, 1) }, uPlafond: { value: leger ? 0.95 : 0.87 } };
    const g = new Group();
    const face = new Mesh(new PlaneGeometry(LE, HE), matiere(N.ecran.vertexShader, N.ecran.fragmentShader, {}, uniformes));
    face.position.z = 0.32;
    const cadre = new Mesh(mergeGeometries([
      boite(LE + 0.7, HE + 0.7, 0.4, 0, 0, 0, '#d8d8d8'), boite(LE + 0.5, HE + 0.5, 0.5, 0, 0, 0, '#0b0b0b'),
      ...[-9, 0, 9].flatMap((x) => [boite(0.35, 8, 0.35, x, -HE / 2 - 2.5, -0.8, '#6a6a6a'), teinter(new BoxGeometry(0.22, 10, 0.22).rotateX(0.55).translate(x, -HE / 2 - 1.5, -3.2), '#444444')]),
    ])!, matUni);
    g.add(face, cadre);
    g.position.set(-1.5, 6.6 + 3.2 + HE / 2, zEcran(i));
    g.rotation.y = Math.PI - 0.5; // tournés vers le visiteur, qui recule dans l'avenue
    g.traverse((o) => { o.frustumCulled = false; });
    scene.add(g);
    const image = () => { if (!uniformes.uImage.value) charger.load(e.image, (t) => { t.anisotropy = 8; const { width, height } = t.image as HTMLImageElement; uniformes.uCadrage.value.set(Math.min(1, (1.7 * height) / width), Math.min(1, width / 1.7 / height)); moteur.initTexture(t); uniformes.uImage.value = t; imagePrete(); }); };
    return { uniformes, image, groupe: g };
  });

  /* ---------- Liaisons de la tour ---------- */
  const matFils: ShaderMaterial[] = [];
  sommets.filter((s) => Math.hypot(s.x, s.z) < 175 && !(s.z < 0 && s.x > -30 && s.x < 60)).slice(0, 13).forEach((s, i) => {
    const depart = new Vector3(Math.sign(s.x) * 11, 46 + ((i * 17) % 48), borne(s.z, -9, 9));
    const milieu = depart.clone().lerp(s, 0.5); milieu.y = Math.max(depart.y, s.y) + 16;
    const m = matiere(N.fils.vertexShader, N.fils.fragmentShader, {}, { uRang: { value: i } });
    matFils.push(m);
    ajouter(new Mesh(new TubeGeometry(new QuadraticBezierCurve3(depart, milieu, s), 48, 0.16, 5), m));
    halo.push(s.x, s.y + 0.5, s.z); tHalo.push(7);
  });

  /* ---------- Circulation ---------- */
  const route: number[] = []; const allure: number[] = [];
  for (let n = -8; n <= 8; n++) for (const axe of [0, 1]) {
    const pos = 20 + n * 40;
    if ((axe === 0 && pos === 20) || (axe === 1 && ((pos > 50 && pos < 290) || pos < -290))) continue; // rue piétonne et place
    for (let k = 0; k < (leger ? 4 : 8); k++) { const sens = k % 2 ? 1 : -1; route.push(axe, pos, sens, hasard()); allure.push(11 + hasard() * 9, sens < 0 && (axe === 0 ? pos === -20 || pos === 60 : pos === 20) ? 1 : 0); }
  }
  ajouter(new Mesh(repeter(new BoxGeometry(1, 1, 1), route.length / 4, { aRoute: [route, 4], aAllure: [allure, 2] }), matiere(N.voitures.vertexShader, N.voitures.fragmentShader, { transparent: true, blending: AdditiveBlending, depthWrite: false })));

  const geoPoints = new BufferGeometry();
  geoPoints.setAttribute('position', new BufferAttribute(new Float32Array(halo), 3));
  geoPoints.setAttribute('aTaille', new BufferAttribute(new Float32Array(tHalo), 1));
  ajouter(new Points(geoPoints, matiere(N.halos.vertexShader, N.halos.fragmentShader, { transparent: true, blending: AdditiveBlending, depthWrite: false })));

  /* ---------- Place Stanislas ---------- */
  const angle = 1.9; const HP = (RAYON_PLACE * angle * 320) / 2172;
  const geoPlace = new CylinderGeometry(RAYON_PLACE, RAYON_PLACE, HP, 64, 1, true, -angle / 2, angle);
  const uPlace = { uImage: { value: null as Texture | null }, uOpacite: { value: 0 } };
  const facade = ajouter(new Mesh(geoPlace, matiere(N.place.vertexShader, N.place.fragmentShader, { side: BackSide, transparent: true }, uPlace)));
  facade.position.set(0, HP / 2 - 0.6, CENTRE_PLACE);
  // La statue à gauche, la tour K au-dessus des toits.
  facade.rotation.y = 0.2;
  facade.renderOrder = 4;
  // Vu de l'intérieur, le panorama se lirait à l'envers.
  const uv = geoPlace.attributes.uv; for (let i = 0; i < uv.count; i++) uv.setX(i, 1 - uv.getX(i));

  /* ---------- Sol et ciel ---------- */
  const matSol = matiere(N.sol.vertexShader, N.sol.fragmentShader);
  const terrain = ajouter(new Mesh(new PlaneGeometry(1600, 1600).rotateX(-Math.PI / 2), matSol));
  terrain.renderOrder = 1;
  const dome = ajouter(new Mesh(new SphereGeometry(10, 24, 16), matiere(N.voute.vertexShader, N.voute.fragmentShader, { side: BackSide, depthWrite: false })));
  dome.renderOrder = -1;

  /* ---------- Parcours de la caméra ---------- */
  // Un numéro par chapitre de la page : 0 arrivée, 1 tour, 2 avenue, 3 ville la nuit, 4 place.
  const etapes: Repere[] = [
    [0, [132, 92, 196], [0, 46, 0], 44, 0.0019],
    [0.4, [72, 52, 232], [12, 34, 60], 48, 0.0026],
    [0.58, [23, 30, 214], [19, 24, 120], 52, 0.0036],
    [0.7, [21, 7, 172], [20.5, 14, 110], 54, 0.0046],
    [0.88, [19, 3.4, 118], [18, 15, 60], 55, 0.005],
    [1.04, [21, 5, 74], [10, 30, 10], 55, 0.0044],
    [1.2, [30, 14, 45], [2, 32, 2], 56, 0.0036],
    [1.45, [36, 46, 23], [0, 50, 2], 54, 0.003],
    [1.68, [37, 76, -16], [0, 78, -3], 52, 0.0026],
    [1.92, [31, 82, -72], [0, 86, 0], 50, 0.0026],
    [2 + 0.55 / (nEcrans + 1), [26, 40, -78], [4, 38, -30], 49, 0.0032],
  ];
  // Un arrêt devant chaque écran, puis on reprend de la hauteur.
  for (let i = 0; i < nEcrans; i++) {
    const t = 2 + (i + 1.12) / (nEcrans + 1); const z = zEcran(i); const l = 0.14 / (nEcrans + 1);
    etapes.push([t - l, [23, 15.5, z - 31], [0.5, 17, z - 1], 48, 0.0046], [t + l, [23.4, 15, z - 37], [0.5, 17.5, z], 48, 0.0046]);
  }
  etapes.push(
    [3.2, [44, 74, -318], [2, 40, -120], 48, 0.0022],
    [3.65, [30, 116, -352], [0, 34, -60], 48, 0.0018],
    [4.12, [6, 58, -404], [0, 30, -200], 48, 0.002],
    [4.6, [0, 7, -414], [0, 21, -330], 50, 0.0022],
    [5, [0, 6, -418], [0, 22.5, -330], 50, 0.0022],
  );
  const valeurs = etapes.map(([, p, c, f, b]) => [...p, ...c, f, b]);
  const lire = (t: number, rendu: number[]) => {
    let i = 0; while (i < etapes.length - 2 && t > etapes[i + 1][0]) i++;
    const a = etapes[i][0]; const h = etapes[i + 1][0] - a; const u = borne((t - a) / h); const u2 = u * u; const u3 = u2 * u;
    // Hermite, pente bornée : la caméra ne dépasse jamais ses repères.
    const pente = (k: number, c: number) => {
      if (k <= 0 || k >= etapes.length - 1) return 0;
      const g = (valeurs[k][c] - valeurs[k - 1][c]) / (etapes[k][0] - etapes[k - 1][0]); const d = (valeurs[k + 1][c] - valeurs[k][c]) / (etapes[k + 1][0] - etapes[k][0]);
      return g * d <= 0 ? 0 : (2 * g * d) / (g + d);
    };
    for (let c = 0; c < 8; c++) rendu[c] = (2 * u3 - 3 * u2 + 1) * valeurs[i][c] + (u3 - 2 * u2 + u) * h * pente(i, c) + (3 * u2 - 2 * u3) * valeurs[i + 1][c] + (u3 - u2) * h * pente(i + 1, c);
  };

  /* ---------- Rendu ---------- */
  const cible = new WebGLRenderTarget(1, 1, { type: HalfFloatType });
  const miroir = new PerspectiveCamera();
  U.uReflet.value = cible.texture;
  let composeur: EffectComposer | null = null; let eclat: UnrealBloomPass | null = null; let fin: ShaderPass | null = null;
  let finesse = Math.min(devicePixelRatio || 1, leger ? 1.5 : 1.75);
  let reflet = true; let lueur = !leger;
  let L = 1; let H = 1;
  const composer = () => {
    if (!lueur) { eclat?.dispose(); fin?.dispose(); composeur?.dispose(); composeur = eclat = fin = null; return; }
    // Créé une seule fois, puis redimensionné : le recréer remplirait la mémoire graphique.
    if (!composeur) {
      composeur = new EffectComposer(moteur, new WebGLRenderTarget(1, 1, { type: HalfFloatType, samples: 4 }));
      eclat = new UnrealBloomPass(new Vector2(1, 1), 0.36, 0.55, 0.88);
      fin = new ShaderPass(N.finition);
      composeur.addPass(new RenderPass(scene, camera)); composeur.addPass(eclat); composeur.addPass(fin);
    }
    composeur.setPixelRatio(finesse); composeur.setSize(L, H);
  };
  const taille = (l: number, h: number) => {
    L = l; H = h;
    moteur.setPixelRatio(finesse); moteur.setSize(l, h, false);
    const e = leger ? 0.4 : 0.5; cible.setSize(Math.ceil(l * finesse * e), Math.ceil(h * finesse * e));
    composer();
  };

  const v = new Array<number>(8).fill(0); const vise = new Vector3(); const pointe = new Vector2();
  let imagesDemandees = -1;
  return {
    taille,
    /** Prépare les nuanceurs sans bloquer la page. */
    preparer: () => moteur.compileAsync(scene, camera),
    /** Allège le rendu d'un cran. Rend `false` quand il n'y a plus rien à retirer. */
    alleger() {
      if (lueur) lueur = false;
      else if (reflet) reflet = false;
      else if (finesse > 0.7) finesse = Math.max(0.65, finesse * 0.72);
      else return false;
      taille(L, H); return true;
    },
    rendre(t: number, temps: number, naissance: number, souris: { x: number; y: number }) {
      lire(t, v);
      const etroit = borne((1.25 - L / H) / 0.75);
      pointe.set(souris.x, souris.y);
      camera.position.set(v[0], v[1], v[2]);
      vise.set(v[3], v[4], v[5]);
      // Le regard suit un peu la souris, davantage quand la scène est vaste.
      // Sur un écran étroit, un peu de recul pour voir chaque réalisation en entier.
      camera.position.lerp(vise, -0.2 * etroit * doux(2.05, 2.25, t) * (1 - doux(3, 3.25, t)));
      const d = camera.position.distanceTo(vise);
      camera.up.set(0, 1, 0); camera.lookAt(vise);
      camera.translateX(pointe.x * Math.min(d * 0.035, 5)); camera.translateY(-pointe.y * Math.min(d * 0.018, 2.4));
      camera.position.y = Math.max(camera.position.y, 1.6);
      camera.lookAt(vise);
      camera.fov = v[6] + etroit * (20 - 8 * doux(3.8, 4.4, t)); camera.aspect = L / H;
      // Le sujet se place à droite du texte ; en hauteur sur un téléphone, au-dessus de lui.
      const place = doux(4.15, 4.6, t);
      const dx = (1 - etroit) * (1 - place) * -0.2; const dy = etroit * (1 - place) * 0.17 - place * (0.2 + etroit * 0.08);
      camera.setViewOffset(L, H, dx * L, dy * H, L, H);
      camera.updateMatrixWorld();

      U.uCam.value.copy(camera.position); U.uBrume.value = v[7]; U.uTemps.value = temps; U.uNaissance.value = naissance;
      U.uRideau.value = Math.min(camera.position.z - 44, 260 - 44);
      U.uMontee.value = -20 + 130 * doux(0.95, 1.75, t);
      U.uTrace.value = doux(1.3, 1.95, t);
      U.uOnde.value = 460 * borne((t - 3.1) / 0.75);
      U.uAllume.value = 0.17;
      U.uEchelle.value = (H * finesse) / (2 * Math.tan((camera.fov * Math.PI) / 360)) ;
      U.uPlace.value = uPlace.uOpacite.value = doux(3.75, 4.2, t);
      facade.visible = uPlace.uOpacite.value > 0.01;
      panneaux.forEach((p, i) => { const n = nEcrans + 1; const c = 2 + (i + 1) / n; p.uniformes.uRevele.value = p.uniformes.uImage.value ? doux(c - 0.3 / n, c + 0.12 / n, t) : 0; });
      if (t > 0.6 && imagesDemandees < 0) { imagesDemandees = 1; panneaux.forEach((p) => p.image()); }
      if (t > 2 && !uPlace.uImage.value) { const vide = new Texture(); uPlace.uImage.value = vide; charger.load(imagePlace, (x) => { x.anisotropy = 8; moteur.initTexture(x); uPlace.uImage.value = x; imagePrete(); }); }

      U.uMiroir.value = reflet && camera.position.y < 70 ? 1 : 0;
      if (U.uMiroir.value) {
        miroir.position.set(camera.position.x, -camera.position.y, camera.position.z);
        const dir = new Vector3(); camera.getWorldDirection(dir);
        miroir.up.set(0, 1, 0); miroir.lookAt(miroir.position.x + dir.x, miroir.position.y - dir.y, miroir.position.z + dir.z);
        miroir.projectionMatrix.copy(camera.projectionMatrix); miroir.projectionMatrix.elements[9] *= -1;
        miroir.projectionMatrixInverse.copy(miroir.projectionMatrix).invert(); miroir.updateMatrixWorld();
        U.uProjReflet.value.set(0.5, 0, 0, 0.5, 0, 0.5, 0, 0.5, 0, 0, 0.5, 0.5, 0, 0, 0, 1).multiply(miroir.projectionMatrix).multiply(miroir.matrixWorldInverse);
        terrain.visible = halosSol.visible = false;
        U.uCam.value.y *= -1;
        moteur.setRenderTarget(cible); moteur.clear(); moteur.render(scene, miroir); moteur.setRenderTarget(null);
        U.uCam.value.y *= -1;
        terrain.visible = halosSol.visible = true;
      }
      if (composeur && fin) { fin.uniforms.uTemps.value = temps; composeur.render(); } else moteur.render(scene, camera);
    },
  };
}
export type Ville = ReturnType<typeof creerVille>;
