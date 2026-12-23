import { getCollection } from 'astro:content';

/** Articles publiés, du plus récent au plus ancien, puis par ordre alphabétique. Ils s'écrivent dans src/content/conseils. */
export const conseils = (await getCollection('conseils', ({ data }) => !data.brouillon))
  .map(({ id, data, rendered }) => {
    const html = rendered?.html ?? '';
    if (html.includes('__ASTRO_IMAGE_')) throw new Error(`Les images ne sont pas prévues dans le texte d'un article : ${id}`);
    return { ...data, id, href: `/conseils/${id}/`, html };
  })
  .sort((a, b) => b.publie.localeCompare(a.publie) || a.titre.localeCompare(b.titre, 'fr'));
export type Conseil = (typeof conseils)[number];
export const dateLongue = (d: string) => new Date(`${d}T12:00:00Z`).toLocaleDateString('fr-FR', { day: 'numeric', month: 'long', year: 'numeric' });
