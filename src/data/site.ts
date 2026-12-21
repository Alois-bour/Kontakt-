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
  {
    // Activité : www.optimisepatrimoine.fr. Le site ne mentionne pas Kontaktcom : prestation à confirmer.
    nom: 'Optimise Patrimoine',
    url: 'https://www.optimisepatrimoine.fr/',
    activite: 'Cabinet de conseil en gestion de patrimoine, dans le secteur de Metz.',
    prestation: null,
  },
  {
    // Activité : www.bouillon-rousselet.fr. Le site ne mentionne pas Kontaktcom : prestation à confirmer.
    nom: 'Le Bouillon Rousselet',
    url: 'https://www.bouillon-rousselet.fr/',
    activite: 'Restaurant de cuisine française traditionnelle à Nancy.',
    prestation: null,
  },
  {
    // Source : www.ouvran.fr (accueil et mentions légales, « Création, développement : KONTAKTCOM »).
    nom: 'Ouvran',
    url: 'https://www.ouvran.fr/',
    activite: 'Portes, fenêtres et menuiserie pour l’habitat et l’industrie, en Lorraine.',
    prestation: 'Création et développement du site internet, avec un espace pour les particuliers et un espace pour les professionnels.',
  },
];
