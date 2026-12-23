// Petits raccourcis partagés par les scripts du site.
export const sansAnimation = matchMedia('(prefers-reduced-motion: reduce)').matches;
export const grandEcran = () => innerWidth >= 992;
export const $ = <T extends Element = HTMLElement>(s: string, r: ParentNode = document) => r.querySelector<T>(s)!;
export const $$ = <T extends Element = HTMLElement>(s: string, r: ParentNode = document) => [...r.querySelectorAll<T>(s)];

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
