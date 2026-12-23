// Articles publiés, écrits dans l'administration (public/gestion). Les brouillons restent dans src/content/brouillons, hors du site. Une fiche incomplète arrête la publication : le site en ligne ne change pas.
import { defineCollection } from 'astro:content';
import { glob } from 'astro/loaders';
import { z } from 'astro/zod';
import { ponctuer } from './data/texte';

const vide = (v: unknown) => (v === '' || v === null ? undefined : v);
const texte = (nom: string) => z.preprocess(vide, z.string({ error: `Champ à remplir : ${nom}` }).transform(ponctuer));
const jour = (nom: string) => z.coerce.date({ error: `Date à vérifier : ${nom}` }).transform((d) => d.toISOString().slice(0, 10));

export const collections = {
  conseils: defineCollection({
    loader: glob({ base: './src/content/conseils', pattern: '*.md' }),
    schema: z.object({
      titre: texte('titre'),
      resume: texte('résumé'),
      theme: z.enum(['logiciel', 'site'], { error: 'Thème à choisir' }),
      /** Date de publication, puis de dernière relecture. */
      publie: jour('publication'),
      relu: z.preprocess(vide, jour('mise à jour').optional()),
      /** La réponse, en quelques phrases, avant le détail. */
      bref: texte('en bref'),
      description: texte('description pour Google'),
      /** Titre pour les moteurs de recherche, s'il diffère du grand titre. */
      titreSeo: z.preprocess(vide, z.string().transform(ponctuer).optional()),
      appel: z.object({
        titre: texte('invitation, titre'),
        texte: texte('invitation, texte'),
        projet: z.preprocess(vide, z.enum(['site', 'vente', 'logiciel', 'maintenance']).optional()),
      }),
    }),
  }),
};
