// Réalisations saisies dans l'administration (public/gestion), dans l'ordre d'affichage.
// Sources des trois premières : sites des clients, prestations confirmées par Kontaktcom ; pour Ouvran, voir aussi ses mentions légales.
import { z } from 'astro/zod';
import liste from '../content/realisations.json';
import { adresse, ponctuer } from './texte';

const vide = (v: unknown) => (v === '' || v === null ? undefined : v);
const texte = (nom: string) => z.preprocess(vide, z.string({ error: `Champ à remplir : ${nom}` }).transform(ponctuer));
const facultatif = z.preprocess(vide, z.string().transform(ponctuer).optional());
const Realisation = z.object({
  nom: texte('nom du client'),
  /** Résumé affiché dans la liste de l'accueil. */
  secteur: texte('secteur'),
  url: z.url({ error: 'Adresse du site à vérifier : elle commence par https://' }),
  activite: texte('activité'),
  prestation: texte('travail réalisé'),
  capture: texte('capture du site'),
  /** Page montrée sur l'image, si ce n'est pas l'accueil. */
  page: facultatif,
  /** Même site vu sur téléphone. */
  mobile: facultatif,
  /** Couleur relevée sur le site du client : elle teinte légèrement son fond. */
  teinte: z.string().regex(/^#[0-9a-f]{6}$/i, { error: 'Couleur à vérifier, par exemple #d6b56e' }),
  /** Lieu et phrase affichés au bas de la page des réalisations. */
  lieu: facultatif,
  lieuTexte: facultatif,
});
export const realisations = z.array(Realisation).min(1).parse(liste).map((r) => ({ ...r, /** Ancre dans la page. */ id: adresse(r.nom) }));
