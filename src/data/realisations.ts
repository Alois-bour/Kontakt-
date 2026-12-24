// Réalisations saisies dans l'administration (public/gestion), dans l'ordre d'affichage.
// Sources des trois premières : sites des clients, prestations confirmées par Kontaktcom ; pour Ouvran, voir aussi ses mentions légales.
import { z } from 'astro/zod';
import liste from '../content/realisations.json';
import { adresse, ponctuer } from './texte';

const vide = (v: unknown) => (v === '' || v === null ? undefined : v);
const texte = (nom: string) => z.preprocess(vide, z.string({ error: `Champ à remplir : ${nom}` }).transform(ponctuer));
const facultatif = z.preprocess(vide, z.string().transform(ponctuer).optional());
const commun = {
  nom: texte('nom du client'),
  prestation: texte('travail réalisé'),
  /** Sites : page montrée sur l'image, si ce n'est pas l'accueil. Applications : légende des images. */
  page: facultatif,
  /** Même écran vu sur téléphone. */
  mobile: facultatif,
  /** Gardée dans l'administration, absente du site. */
  masquee: z.boolean().optional(),
};
/** Site ou boutique : présenté en grand sur la page Réalisations et en aperçu ailleurs. */
const Site = z.object({
  ...commun,
  type: z.enum(['site', 'vente']),
  /** Résumé affiché dans la liste de l'accueil. */
  secteur: texte('secteur'),
  url: z.url({ error: 'Adresse du site à vérifier : elle commence par https://' }),
  activite: texte('activité'),
  capture: texte('capture du site'),
  /** Couleur relevée sur le site du client : elle teinte légèrement son fond. */
  teinte: z.string().regex(/^#[0-9a-f]{6}$/i, { error: 'Couleur à vérifier, par exemple #d6b56e' }),
  /** Lieu affiché au bas de la page des réalisations. */
  lieu: facultatif,
});
/** Application ou autre projet : une ligne, images facultatives. */
const Reference = z.object({ ...commun, type: z.enum(['logiciel', 'autre']), capture: facultatif });
const toutes = z.array(z.discriminatedUnion('type', [Site, Reference], { error: 'Type de projet à choisir' })).parse(liste).map((r) => ({ ...r, /** Ancre dans la page. */ id: adresse(r.nom) })).filter((r) => !r.masquee);

/** Sites et boutiques. */
export const realisations = toutes.filter((r) => 'url' in r);
/** Applications, montrées aussi sur les pages PME et Logiciels métier. */
export const logiciels = toutes.filter((r) => r.type === 'logiciel');
export const autres = toutes.filter((r) => r.type === 'autre');
if (!realisations.length) throw new Error('Gardez au moins un site internet ou une vente en ligne affiché.');
