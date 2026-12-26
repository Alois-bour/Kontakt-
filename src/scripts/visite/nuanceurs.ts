// Nuanceurs de la visite. Les couleurs sont écrites telles qu'elles s'affichent : aucune conversion n'est appliquée ensuite.
const commun = /* glsl */ `
  precision highp float;
  uniform vec3 uCam;
  uniform float uBrume;
  uniform float uTemps;
  const vec3 CORAIL = vec3(1., .353, .306);
  float hasard(vec2 p) { vec3 q = fract(vec3(p.xyx) * .1031); q += dot(q, q.yzx + 33.33); return fract((q.x + q.y) * q.z); }
  float bruit(vec2 p) {
    vec2 i = floor(p), f = fract(p); f = f * f * (3. - 2. * f);
    return mix(mix(hasard(i), hasard(i + vec2(1, 0)), f.x), mix(hasard(i + vec2(0, 1)), hasard(i + 1.), f.x), f.y);
  }
  vec3 ciel(vec3 d) { float h = clamp(d.y * 2.2 + .12, 0., 1.); return mix(vec3(.082), vec3(.018), pow(h, .55)); }
  vec3 brume(vec3 c, vec3 p) {
    vec3 d = p - uCam; float l = length(d);
    return mix(ciel(d / l), c, exp(-pow(l * uBrume, 1.6)));
  }
`;

export const batiment = {
  vertexShader: /* glsl */ `
    attribute vec3 aPos; attribute vec3 aTaille; attribute vec2 aInfo;
    uniform float uNaissance;
    varying vec3 vMonde; varying vec3 vLocal; varying float vCentre;
    flat varying vec3 vNorm; flat varying vec3 vTaille; flat varying vec2 vInfo;
    void main() {
      float r = length(aPos.xz);
      float n = clamp(uNaissance * 2.4 - r / 330. - aInfo.x * .25, 0., 1.);
      n = 1. - pow(1. - n, 4.);
      vec3 t = aTaille; t.y *= max(n, .002);
      vLocal = position * t; vTaille = t; vInfo = aInfo; vNorm = normal; vCentre = r;
      vMonde = vLocal + aPos;
      gl_Position = projectionMatrix * viewMatrix * vec4(vMonde, 1.);
    }`,
  fragmentShader: commun + /* glsl */ `
    uniform float uAllume; uniform float uMontee; uniform float uOnde;
    varying vec3 vMonde; varying vec3 vLocal; varying float vCentre;
    flat varying vec3 vNorm; flat varying vec3 vTaille; flat varying vec2 vInfo;
    // Une pièce derrière chaque fenêtre : le regard y entre, sans géométrie en plus.
    float piece(vec2 pos, vec3 dir, vec3 dim, float g) {
      vec3 t3 = vec3((dir.x > 0. ? dim.x - pos.x : -pos.x) / dir.x, (dir.y > 0. ? dim.y - pos.y : -pos.y) / dir.y, dim.z / dir.z);
      float t = min(t3.x, min(t3.y, t3.z));
      vec3 q = vec3(pos, 0.) + dir * t;
      float fond = 1. - q.z / dim.z * .45;
      float v;
      if (t == t3.y && dir.y > 0.) v = .72 + .5 * step(abs(q.x - dim.x * .5), dim.x * .16);
      else if (t == t3.y) v = .26;
      else if (t == t3.x) v = .5 * fond;
      else { v = .68; v *= mix(1., .62, step(.5, g) * step(abs(q.x / dim.x - .5), .27) * step(abs(q.y / dim.y - .62), .17)); }
      float d = 1.3 + g;
      vec2 m = pos + dir.xy * (d / dir.z);
      if (d / dir.z < t) {
        float x = m.x / dim.x;
        if (m.y < .95 && x > .2 && x < .85) v = .1;
        float ex = abs(x - .42 - g * .2);
        if (m.y > 1.02 && m.y < 1.55 && ex < .14) v = .97;
        // Quelqu'un travaille encore.
        if (g > .62) { vec2 s = vec2((x - .74) * dim.x, m.y - 1.36); if (length(s) < .16 || (abs(s.x) < .27 - max(0., s.y + .3) * .5 && s.y < -.14)) v = .07; }
      }
      return v;
    }
    void main() {
      vec3 n = vNorm; vec3 c;
      float tourK = step(.5, vInfo.y) * step(vInfo.y, 1.5);
      float onde = 1. - smoothstep(uOnde - 14., uOnde, vCentre);
      float front = exp(-abs(vCentre - uOnde) * .09) * step(.5, uOnde);
      if (n.y > .5) {
        vec2 b = min(vLocal.xz + vTaille.xz * .5, vTaille.xz * .5 - vLocal.xz);
        vec2 f = fwidth(vLocal.xz);
        c = vec3(.085);
        float raie = abs(fract((vLocal.x + vTaille.x * .5) / vTaille.x * 4.) - .5) * vTaille.x / 4.;
        c += .09 * (1. - smoothstep(0., max(f.x, .05) * 1.2, .5 * vTaille.x / 4. - raie));
        float a = min(b.x / max(f.x, .02), b.y / max(f.y, .02));
        c = mix(c, vec3(.82), (1. - smoothstep(.7, 1.7, a)) * .85);
        c += front * .12;
      } else {
        vec3 tg = vec3(n.z, 0., -n.x);
        float larg = abs(tg.x) > .5 ? vTaille.x : vTaille.z;
        vec2 p = vec2(dot(vLocal, tg) + larg * .5, vLocal.y);
        vec2 dim = vec2(larg, vTaille.y);
        vec2 pas = dim / max(vec2(1.), floor(dim / (tourK > .5 ? vec2(2.7, 3.4) : vec2(2.5, 3.3))));
        vec2 g = p / pas, id = floor(g), f = fract(g), aa = fwidth(g);
        float loin = smoothstep(.18, .5, max(aa.x, aa.y));
        float face = dot(n, vec3(1., 0., 2.));
        float h1 = hasard(id + vInfo.x * 91.7 + face * 17.3), h2 = hasard(id * 1.7 + vInfo.x * 37.1 + face * 5.1);
        float haut = n.x + n.z < 0. ? 1. : 0.;
        c = mix(vec3(.04), mix(vec3(.09), vec3(.06), haut), clamp(vLocal.y / 60., 0., 1.));
        // Trame
        vec2 tr = min(f, 1. - f) / max(aa, .001);
        c += .085 * (1. - smoothstep(.3, 1.2, min(tr.x, tr.y))) * (1. - loin);
        // Fenêtres
        vec2 e = abs(f - vec2(.5, .52)) - vec2(.36, .31);
        vec2 em = smoothstep(aa, -aa, e);
        float fen = mix(em.x * em.y, .45, loin);
        float allume = uAllume;
        allume = mix(allume, h2 < .5 ? .62 : .46, onde);
        if (tourK > .5) allume = max(allume, mix(.07, .84, smoothstep(uMontee + 5., uMontee - 5., vLocal.y)));
        // Chaque fenêtre s'allume à son tour, en fondu.
        float lit = smoothstep(h1 - .035, h1 + .035, allume);
        float v = .55 + .55 * h2;
        vec3 lum = vec3(v);
        float pres = (1. - smoothstep(.05, .13, max(aa.x, aa.y))) * lit;
        if (pres > .01) {
          vec3 r = normalize(vMonde - uCam);
          vec3 dir = vec3(dot(r, tg), r.y, max(-dot(r, n), .02));
          lum = mix(lum, vec3(piece(f * pas, dir, vec3(pas, 3.8), h2)) * (.55 + .5 * v), pres);
          lum = min(lum, 1.02);
        }
        float corail = step(.988, hasard(id * 3.1 + vInfo.x * 13.)) * (1. - loin) * step(18., vTaille.y) * (1. - tourK * step(72., vLocal.y));
        lum = mix(lum, CORAIL, corail * .95);
        vec3 eteint = vec3(.05) + .06 * step(.68, h2);
        c = mix(c, mix(eteint, lum, lit), fen * mix(1., .75, loin));
        c += front * .16 * fen;
        // Arêtes blanches, comme sur le dessin de l'accueil.
        vec2 fp = fwidth(p);
        float bord = min(min(p.x, dim.x - p.x) / max(fp.x, .02), (dim.y - p.y) / max(fp.y, .02));
        c = mix(c, vec3(.78), (1. - smoothstep(.6, 1.5, bord)) * .8);
        c *= mix(.45, 1., smoothstep(0., 9., vMonde.y + 4.));
      }
      gl_FragColor = vec4(brume(c, vMonde), 1.);
    }`,
};

export const vitrine = {
  vertexShader: /* glsl */ `
    attribute vec3 aPos; attribute vec4 aInfo; // côté, largeur, genre, rang
    uniform float uNaissance;
    varying vec3 vMonde; varying vec2 vP; flat varying vec4 vInfo; flat varying float vZ;
    void main() {
      vec3 p = aPos + vec3(0., position.y * 4.5 * step(.6, uNaissance), -position.x * aInfo.x * aInfo.y);
      vP = vec2((position.x + .5) * aInfo.y, position.y * 4.5); vInfo = aInfo; vMonde = p; vZ = aPos.z;
      gl_Position = projectionMatrix * viewMatrix * vec4(p, 1.);
    }`,
  fragmentShader: commun + /* glsl */ `
    uniform sampler2D uEtals; uniform float uRideau;
    varying vec3 vMonde; varying vec2 vP; flat varying vec4 vInfo; flat varying float vZ;
    float barre(float x, float c, float l) { float a = fwidth(x) + .004; return smoothstep(l + a, l - a, abs(x - c)); }
    void main() {
      float W = vInfo.y, H = 4.5;
      vec3 n = vec3(vInfo.x, 0., 0.), tg = vec3(0., 0., -vInfo.x);
      vec3 r = normalize(vMonde - uCam);
      vec3 dir = vec3(dot(r, tg), r.y, max(-dot(r, n), .015));
      float ouvert = smoothstep(uRideau, uRideau + 16., vZ + vInfo.w * 5.);
      // Intérieur
      vec3 dim = vec3(W, H, 5.);
      vec3 t3 = vec3((dir.x > 0. ? dim.x - vP.x : -vP.x) / dir.x, (dir.y > 0. ? dim.y - vP.y : -vP.y) / dir.y, dim.z / dir.z);
      float t = min(t3.x, min(t3.y, t3.z));
      vec3 q = vec3(vP, 0.) + dir * t;
      float v;
      if (t == t3.y && dir.y > 0.) v = .7 + .5 * step(.42, fract(q.x * .55)) * step(abs(fract(q.z * .4) - .5), .13);
      else if (t == t3.y) v = .3 + .07 * mod(floor(q.x * 1.4) + floor(q.z * 1.4), 2.);
      else if (t == t3.x) v = .62 - q.z * .06;
      else { v = .8; float et = abs(fract(q.y / .85) - .5); v -= .4 * step(.44, et) * step(q.y, 3.2); v -= .28 * step(et, .28) * step(.35, hasard(floor(vec2(q.x * 4.5, q.y / .85)) + vInfo.zw)) * step(q.y, 3.2); }
      vec3 c = vec3(v) * (1. - .05 * q.z);
      // Étal, posé un peu en retrait derrière la vitre
      float prof = 1.1; vec2 m = vP + dir.xy * (prof / dir.z);
      if (prof / dir.z < t && m.y > .45 && m.y < 3.6) {
        vec2 uv = vec2(m.x / W, (m.y - .45) / 3.15);
        uv.y = (uv.y + (5. - vInfo.z)) / 6.;
        vec4 e = texture2D(uEtals, clamp(uv, 0., 1.));
        c = mix(c, e.rgb / max(e.a, .01), e.a);
      }
      // Vitre : léger reflet
      c += .05 * smoothstep(.1, .0, abs(fract((vP.x + vP.y * .7) / W * 1.3) - .5) - .08);
      // Rideau métallique
      float bas = .12 + 3.75 * ouvert;
      float lame = .5 + .5 * sin(vP.y * 44.);
      vec3 rid = vec3(.09 + .075 * lame);
      float cache = smoothstep(-.01, .01, vP.y - bas);
      c = mix(c, rid, cache);
      c = mix(c, vec3(.75), barre(vP.y, bas, .035) * step(ouvert, .98));
      // Cadre, porte, soubassement
      float porte = W - 2.1;
      float cadre = max(max(barre(vP.x, .12, .14), barre(vP.x, W - .12, .14)), barre(vP.x, porte, .05));
      cadre = max(cadre, barre(vP.x, porte * .5, .03));
      cadre = max(cadre, step(vP.y, .5) * step(vP.x, porte));
      cadre = max(cadre, step(3.85, vP.y)); cadre = max(cadre, step(vP.y, .1));
      c = mix(c, vec3(.045), cadre);
      c = mix(c, vec3(.55), max(barre(vP.y, 3.87, .018), barre(vP.y, .5, .015) * step(vP.x, porte)));
      c = mix(c, vec3(.7), barre(vP.x, porte + .25, .025) * barre(vP.y, 1.5, .28));
      gl_FragColor = vec4(brume(c, vMonde), 1.);
    }`,
};

/** Stores rayés, halos de lumière sur le trottoir et enseignes : une forme répétée devant chaque boutique. */
export const devant = {
  vertexShader: /* glsl */ `
    attribute vec3 aPos; attribute vec4 aInfo;
    uniform float uNaissance;
    varying vec2 vUv; flat varying vec4 vInfo; varying vec3 vMonde; flat varying float vZ; varying vec3 vNorm;
    void main() {
      vec3 l = position; l.z *= aInfo.y;
      vec3 p = aPos + vec3(l.x * aInfo.x, l.y, -l.z * aInfo.x);
      p.y -= (1. - step(.6, uNaissance)) * 30.;
      vUv = uv; vInfo = aInfo; vMonde = p; vZ = aPos.z; vNorm = normal;
      gl_Position = projectionMatrix * viewMatrix * vec4(p, 1.);
    }`,
  store: commun + /* glsl */ `
    uniform float uRideau;
    varying vec2 vUv; flat varying vec4 vInfo; varying vec3 vMonde; flat varying float vZ;
    void main() {
      float ouvert = smoothstep(uRideau, uRideau + 16., vZ + vInfo.w * 5.);
      float n = 12.;
      if (vUv.y < .0) discard;
      if (vUv.y < .22) { float s = abs(fract(vUv.x * n) - .5) * 2.; if (vUv.y < .11 * s * s) discard; }
      float raie = step(.5, fract(vUv.x * n * .5));
      vec3 clair = vInfo.w > .5 && vInfo.w < 1.5 && vInfo.z < .5 ? CORAIL : vec3(.86);
      vec3 c = mix(vec3(.05), clair, raie);
      c *= gl_FrontFacing ? mix(.42, .7, vUv.y < .22 ? .7 : vUv.y) : mix(.2, 1., ouvert);
      gl_FragColor = vec4(brume(c, vMonde), 1.);
    }`,
  halo: commun + /* glsl */ `
    uniform float uRideau;
    varying vec2 vUv; flat varying vec4 vInfo; varying vec3 vMonde; flat varying float vZ;
    void main() {
      float ouvert = smoothstep(uRideau, uRideau + 16., vZ + vInfo.w * 5.);
      float a = pow(max(0., 1. - vUv.y), 1.8) * smoothstep(0., .3, vUv.x) * smoothstep(1., .7, vUv.x);
      gl_FragColor = vec4(vec3(.42 * a * ouvert * exp(-length(vMonde - uCam) * uBrume)), 1.);
    }`,
  enseigne: commun + /* glsl */ `
    uniform sampler2D uSignes; uniform float uRideau;
    varying vec2 vUv; flat varying vec4 vInfo; varying vec3 vMonde; flat varying float vZ;
    void main() {
      float ouvert = smoothstep(uRideau, uRideau + 16., vZ + vInfo.w * 5.);
      vec2 p = vUv - .5; float d = length(p), a = fwidth(d);
      if (d > .5) discard;
      float x = gl_FrontFacing ? vUv.x : 1. - vUv.x;
      float s = texture2D(uSignes, vec2((x + vInfo.z) / 6., vUv.y)).r;
      vec3 c = mix(vec3(.03), vec3(.95), s * mix(.35, 1., ouvert));
      c = mix(c, vec3(.9), smoothstep(.45 - a, .45 + a, d));
      gl_FragColor = vec4(brume(c, vMonde), 1.);
    }`,
};

export const sol = {
  vertexShader: /* glsl */ `
    uniform mat4 uProjReflet;
    varying vec3 vMonde; varying vec4 vReflet;
    void main() {
      vec4 m = modelMatrix * vec4(position, 1.); vMonde = m.xyz; vReflet = uProjReflet * m;
      gl_Position = projectionMatrix * viewMatrix * m;
    }`,
  fragmentShader: commun + /* glsl */ `
    uniform sampler2D uReflet; uniform float uMiroir; uniform float uOnde; uniform float uPlace;
    varying vec3 vMonde; varying vec4 vReflet;
    float trait(float d, float l, float a) { return smoothstep(l + a, l, abs(d)) * min(1., l * 2.5 / a + .12); }
    void main() {
      vec2 p = vMonde.xz; vec2 a = fwidth(p) + .002;
      vec2 k = abs(mod(p, 40.) - 20.); // distance à l'axe des rues
      float place = smoothstep(118., 114., length(p - vec2(0., -425.)));
      float rue = min(k.x, k.y);
      float chaussee = smoothstep(6.1, 6., rue);
      vec3 c = mix(vec3(.066), vec3(.036), chaussee);
      // Dalles, bordures, axes et passages piétons
      vec2 d = abs(fract(p / 2.) - .5) * 2.;
      float fin = 1. - smoothstep(.25, 1.2, max(a.x, a.y));
      c += .045 * fin * (1. - chaussee) * max(smoothstep(1. - a.x * 1.2, 1., d.x), smoothstep(1. - a.y * 1.2, 1., d.y));
      float lar = max(a.x, a.y);
      float bordure = trait(rue - 6., .07, lar); c += bordure * .34;
      float hors = step(6.5, max(k.x, k.y));
      float axe = k.x < k.y ? trait(k.x, .06, a.x) * step(.5, fract(p.y / 5.)) : trait(k.y, .06, a.y) * step(.5, fract(p.x / 5.));
      c += axe * .3 * hors;
      vec2 z = k.x < k.y ? vec2(p.x, k.y) : vec2(p.y, k.x);
      float zebre = step(7., z.y) * step(z.y, 9.8) * chaussee * smoothstep(-.05, .05, sin(z.x * 4.)) * fin;
      c = mix(c, vec3(.4), zebre * .75);
      // La place : pavés en éventail
      vec2 o = p - vec2(0., -425.); float ro = length(o); float an = atan(o.y, o.x) * 24.;
      float pav = max(smoothstep(.93, 1., abs(fract(ro / 2.4) - .5) * 2.), smoothstep(.96, 1., abs(fract(an + floor(ro / 2.4) * .5) - .5) * 2.));
      c = mix(c, vec3(.05) + .05 * pav * fin, place * uPlace);
      // Sol mouillé
      vec3 r = vMonde - uCam; float dist = length(r); r /= dist;
      float fr = .2 + .8 * pow(1. - abs(r.y), 2.5);
      float flaque = smoothstep(.32, .72, bruit(p * .16) * .65 + bruit(p * .61) * .35);
      if (uMiroir > .5) {
        vec2 uv = vReflet.xy / vReflet.w;
        vec2 on = (vec2(bruit(p * 1.4), bruit(p * 1.4 + 9.)) - .5) * .009;
        vec3 m = vec3(0.); float s = mix(.03, .009, flaque);
        for (int i = 0; i < 6; i++) { float f = (float(i) - 2.5) / 2.5; m += texture2D(uReflet, uv + on * (1. - flaque * .6) + vec2(0., f * s)).rgb; }
        m /= 6.;
        c = c * (1. - .4 * fr) + m * fr * mix(.34, .8, flaque) * mix(.75, 1., chaussee);
      }
      float cr = length(p); c += exp(-abs(cr - uOnde) * .16) * step(.5, uOnde) * .2;
      gl_FragColor = vec4(brume(c, vMonde), 1.);
    }`,
};

export const voitures = {
  vertexShader: /* glsl */ `
    attribute vec4 aRoute; attribute vec2 aAllure; // axe, position, sens, phase ; vitesse, teinte
    uniform float uTemps; uniform float uNaissance;
    varying vec3 vMonde; varying float vT; varying float vQ;
    void main() {
      float s = (fract(aRoute.w + uTemps * aAllure.x / 640.) - .5) * 640.;
      vec3 l = position * vec3(.5, .16, 5.5 * uNaissance);
      l.y += .75; l.z += s; l.z *= aRoute.z; l.x += aRoute.y + 2.6 * aRoute.z;
      vec3 p = aRoute.x > .5 ? l.zyx : l; 
      vMonde = p; vT = aAllure.y; vQ = position.z + .5;
      gl_Position = projectionMatrix * viewMatrix * vec4(p, 1.);
    }`,
  fragmentShader: commun + /* glsl */ `
    varying vec3 vMonde; varying float vT; varying float vQ;
    void main() {
      vec3 c = vT > .5 ? CORAIL : vec3(.95);
      gl_FragColor = vec4(c * exp(-pow(length(vMonde - uCam) * uBrume, 1.6)) * pow(max(0., vQ), 2.2), 1.);
    }`,
};

/** Pièces simples à couleur unie : mâts, lanternes, cadres, enseigne K. */
export const uni = {
  vertexShader: /* glsl */ `
    uniform float uNaissance;
    varying vec3 vMonde; varying vec3 vNorm; varying vec3 vTeinte;
    attribute vec3 color;
    void main() {
      vec4 p = vec4(position, 1.); vNorm = normal; vTeinte = color;
      #ifdef USE_INSTANCING
        p = instanceMatrix * p;
      #endif
      p = modelMatrix * p; p.y *= 1. - pow(1. - clamp(uNaissance * 2.4 - .1, 0., 1.), 4.);
      vMonde = p.xyz; gl_Position = projectionMatrix * viewMatrix * p;
    }`,
  fragmentShader: commun + /* glsl */ `
    varying vec3 vMonde; varying vec3 vNorm; varying vec3 vTeinte;
    void main() { gl_FragColor = vec4(brume(vTeinte * (.72 + .28 * abs(vNorm.z)), vMonde), 1.); }`,
};

export const halos = {
  vertexShader: /* glsl */ `
    attribute float aTaille; uniform float uEchelle; uniform float uNaissance; varying float vF; uniform float uBrume;
    void main() {
      vec4 v = viewMatrix * vec4(position, 1.);
      vF = exp(-pow(length(v.xyz) * uBrume, 1.6)) * smoothstep(.7, 1., uNaissance) * smoothstep(1., 6., -v.z);
      gl_PointSize = min(aTaille * uEchelle / max(-v.z, .1), 400.); gl_Position = projectionMatrix * v;
    }`,
  fragmentShader: /* glsl */ `
    precision highp float; varying float vF;
    void main() { float d = length(gl_PointCoord - .5) * 2.; float a = pow(max(0., 1. - d), 3.); gl_FragColor = vec4(vec3(a * .4 * vF), 1.); }`,
};

export const fils = {
  vertexShader: /* glsl */ `
    varying float vS; varying vec3 vMonde;
    void main() { vS = uv.x; vMonde = position; gl_Position = projectionMatrix * viewMatrix * vec4(position, 1.); }`,
  fragmentShader: commun + /* glsl */ `
    uniform float uTrace; uniform float uRang;
    varying float vS; varying vec3 vMonde;
    void main() {
      float t = clamp(uTrace * 1.7 - uRang * .09, 0., 1.);
      if (vS > t) discard;
      float g = fract(vS * 1.5 - uTemps * .22 - uRang * .37);
      float grain = smoothstep(.88, 1., g);
      vec3 c = mix(vec3(.34), CORAIL, max(grain, smoothstep(.06, 0., t - vS) * step(t, .999)));
      gl_FragColor = vec4(brume(c, vMonde), 1.);
    }`,
};

export const ecran = {
  vertexShader: /* glsl */ `
    varying vec2 vUv; varying vec3 vMonde;
    void main() { vUv = uv; vec4 p = modelMatrix * vec4(position, 1.); vMonde = p.xyz; gl_Position = projectionMatrix * viewMatrix * p; }`,
  fragmentShader: commun + /* glsl */ `
    uniform sampler2D uImage; uniform float uRevele; uniform vec2 uCadrage; uniform float uPlafond;
    varying vec2 vUv; varying vec3 vMonde;
    vec3 lire(vec2 u) { return texture2D(uImage, vec2(.5 + (u.x - .5) * uCadrage.x, 1. - (1. - u.y) * uCadrage.y)).rgb; }
    void main() {
      // L'écran s'allume point par point, puis l'image devient nette.
      vec2 n = vec2(56., 33.);
      vec2 id = floor(vUv * n), f = fract(vUv * n) - .5;
      float h = hasard(id) * .45 + (1. - vUv.x) * .55;
      float on = smoothstep(h * .6, h * .6 + .12, uRevele);
      vec3 gros = lire((id + .5) / n) * smoothstep(.5, .36, length(f)) * 1.25;
      vec3 c = mix(gros, lire(vUv), smoothstep(.62, 1., uRevele));
      // Sous le seuil de la lueur : un menu blanc doit rester lisible.
      c = mix(vec3(.035), min(c, 1.) * uPlafond, on);
      gl_FragColor = vec4(brume(c, vMonde), 1.);
    }`,
};

export const place = {
  vertexShader: ecran.vertexShader,
  fragmentShader: commun + /* glsl */ `
    uniform sampler2D uImage; uniform float uOpacite;
    varying vec2 vUv; varying vec3 vMonde;
    void main() {
      vec4 c = texture2D(uImage, vUv);
      float a = c.a * smoothstep(0., .02, vUv.x) * smoothstep(1., .98, vUv.x);
      // Quatre fenêtres corail, comme au pied de page.
      vec2 px = vec2(vUv.x * 2172., (1. - vUv.y) * 320.);
      float f = 0.;
      f += step(abs(px.x - 688.), 7.) * step(abs(px.y - 208.), 14.);
      f += step(abs(px.x - 1217.), 7.) * step(abs(px.y - 208.), 14.);
      f += step(abs(px.x - 814.), 7.) * step(abs(px.y - 260.), 14.);
      f += step(abs(px.x - 1434.), 7.) * step(abs(px.y - 208.), 14.);
      vec3 l = mix(c.rgb, CORAIL * (.75 + c.r * .4), f * smoothstep(.6, 1., uOpacite));
      gl_FragColor = vec4(l * 1.05, a * uOpacite);
      if (gl_FragColor.a < .01) discard;
    }`,
};

export const voute = {
  vertexShader: /* glsl */ `varying vec3 vD; void main() { vD = position; vec4 p = projectionMatrix * mat4(mat3(viewMatrix)) * vec4(position, 1.); gl_Position = p.xyww; }`,
  fragmentShader: commun + /* glsl */ `
    varying vec3 vD;
    void main() { gl_FragColor = vec4(ciel(normalize(vD)), 1.); }`,
};

/** Dernière passe : vignettage et grain très léger, qui évite les bandes dans les noirs. */
export const finition = {
  uniforms: { tDiffuse: { value: null }, uTemps: { value: 0 } },
  vertexShader: /* glsl */ `varying vec2 vUv; void main() { vUv = uv; gl_Position = vec4(position.xy, 0., 1.); }`,
  fragmentShader: /* glsl */ `
    uniform sampler2D tDiffuse; uniform float uTemps; varying vec2 vUv;
    float h(vec2 p) { vec3 q = fract(vec3(p.xyx) * .1031); q += dot(q, q.yzx + 33.33); return fract((q.x + q.y) * q.z); }
    void main() {
      vec3 c = texture2D(tDiffuse, vUv).rgb;
      vec2 v = vUv - .5; c *= 1. - dot(v, v) * .55;
      c += (h(gl_FragCoord.xy + fract(uTemps) * 61.) - .5) * .018;
      gl_FragColor = vec4(c, 1.);
    }`,
};
