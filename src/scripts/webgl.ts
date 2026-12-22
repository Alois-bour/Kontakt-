export const sansAnimation = matchMedia('(prefers-reduced-motion: reduce)').matches;
export const grandEcran = () => innerWidth >= 992;
export const $ = <T extends Element = HTMLElement>(s: string, r: ParentNode = document) => r.querySelector<T>(s)!;
export const $$ = <T extends Element = HTMLElement>(s: string, r: ParentNode = document) => [...r.querySelectorAll<T>(s)];

/** Compile un shader de fragment plein cadre et donne accès à ses uniformes. */
export function programme(gl: WebGLRenderingContext, source: string) {
  const compiler = (type: number, texte: string) => {
    const s = gl.createShader(type)!;
    gl.shaderSource(s, texte);
    gl.compileShader(s);
    return s;
  };
  const p = gl.createProgram();
  gl.attachShader(p, compiler(gl.VERTEX_SHADER, 'attribute vec2 a;void main(){gl_Position=vec4(a,0.,1.);}'));
  gl.attachShader(p, compiler(gl.FRAGMENT_SHADER, source));
  gl.linkProgram(p);
  if (!gl.getProgramParameter(p, gl.LINK_STATUS)) throw new Error(gl.getProgramInfoLog(p) ?? 'shader refusé');
  gl.useProgram(p);
  gl.bindBuffer(gl.ARRAY_BUFFER, gl.createBuffer());
  gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 3, -1, -1, 3]), gl.STATIC_DRAW);
  const a = gl.getAttribLocation(p, 'a');
  gl.enableVertexAttribArray(a);
  gl.vertexAttribPointer(a, 2, gl.FLOAT, false, 0, 0);
  const places: Record<string, WebGLUniformLocation | null> = {};
  return (nom: string) => (places[nom] ??= gl.getUniformLocation(p, nom));
}

/** Vrai quand le processeur dessine à la place d'une carte graphique : la 3D bloquerait la page. */
export function sansCarteGraphique(gl: WebGLRenderingContext) {
  const info = gl.getExtension('WEBGL_debug_renderer_info');
  const moteur = String(gl.getParameter(info ? info.UNMASKED_RENDERER_WEBGL : gl.RENDERER));
  return /swiftshader|llvmpipe|softpipe|software|basic render/i.test(moteur);
}

/** Toile dont la finesse baisse d'elle-même quand la machine peine. */
export function toile(cv: HTMLCanvasElement, max: number) {
  let q = Math.min(devicePixelRatio || 1, max);
  let retard = 0;
  return {
    get q() { return q; },
    taille(): [number, number] {
      const w = Math.round(cv.clientWidth * q);
      const h = Math.round(cv.clientHeight * q);
      if (cv.width !== w || cv.height !== h) { cv.width = w; cv.height = h; }
      return [w, h];
    },
    /** Rend `false` quand la machine reste trop lente malgré la finesse minimale. */
    mesurer(dt: number) {
      // Temps passé au ralenti, en millisecondes.
      retard = dt > 40 ? retard + dt : Math.max(0, retard - dt / 2);
      if (retard < 500) return true;
      if (q <= 0.45) return retard < 1500;
      q *= 0.72;
      retard = 0;
      return true;
    },
  };
}
