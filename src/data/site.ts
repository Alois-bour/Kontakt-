export const nom = 'Kontaktcom';

export const navigation = [
  { href: '/sites-internet/', label: 'Sites internet' },
  { href: '/logiciels-metier/', label: 'Logiciels métier' },
  { href: '/realisations/', label: 'Réalisations' },
];

/**
 * Informations légales. `null` = non fournie : la page affiche « [À COMPLÉTER : …] ».
 * Ne renseigner que des données confirmées.
 */
export const entreprise: Record<
  | 'raisonSociale'
  | 'statut'
  | 'adresse'
  | 'siret'
  | 'directeurPublication'
  | 'email'
  | 'telephone'
  | 'hebergeur'
  | 'serviceFormulaire'
  | 'dureeConservation',
  string | null
> = {
  raisonSociale: null,
  statut: null,
  adresse: null,
  siret: null,
  directeurPublication: null,
  email: null,
  telephone: null,
  hebergeur: null,
  serviceFormulaire: null,
  dureeConservation: null,
};

export interface Realisation {
  nom: string;
  url: string | null;
  activite: string | null;
  prestation: string | null;
}

/** Seules réalisations autorisées. `null` = information à confirmer par Kontaktcom. */
export const realisations: Realisation[] = [
  { nom: 'Optimise Patrimoine', url: null, activite: null, prestation: null },
  { nom: 'Le Bouillon Rousselet', url: null, activite: null, prestation: null },
  { nom: 'Ouvran', url: 'https://ouvran.fr', activite: null, prestation: null },
];
