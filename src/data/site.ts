export const nom = 'Kontaktcom';

export const navigation = [
  { href: '/sites-internet/', label: 'Sites internet' },
  { href: '/logiciels-metier/', label: 'Logiciels métier' },
  { href: '/realisations/', label: 'Dernières réalisations' },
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
  | 'dureeConservation',
  string | null
> = {
  raisonSociale: null,
  statut: null,
  adresse: '30 rue Lazare Carnot, 54000 Nancy',
  siret: null,
  directeurPublication: 'Aloïs Bour',
  email: 'contact@kontaktcom.fr',
  telephone: '06 78 81 39 36',
  hebergeur: 'o2switch, 222 boulevard Gustave Flaubert, 63000 Clermont-Ferrand, 04 44 44 60 40',
  dureeConservation: 'Les demandes de devis sont conservées trois ans après le dernier contact.',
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
    // Activité et contenu : www.optimisepatrimoine.fr. Prestation confirmée par Kontaktcom.
    nom: 'Optimise Patrimoine',
    url: 'https://www.optimisepatrimoine.fr/',
    activite: 'Cabinet de conseil en gestion de patrimoine, dans le secteur de Metz.',
    prestation: 'Création du site internet, du logo et des textes. Le site présente le cabinet, ses solutions et ses actualités, avec un formulaire de contact.',
  },
  {
    // Activité et contenu : www.bouillon-rousselet.fr. Prestation confirmée par Kontaktcom.
    nom: 'Le Bouillon Rousselet',
    url: 'https://www.bouillon-rousselet.fr/',
    activite: 'Restaurant de cuisine française traditionnelle à Nancy.',
    prestation: 'Création du site internet, du logo et des textes. Le site présente le restaurant et sa carte, avec un accès à la réservation.',
  },
  {
    // Source : www.ouvran.fr (accueil et mentions légales, « Création, développement : KONTAKTCOM »). Logo et textes confirmés par Kontaktcom.
    nom: 'Ouvran',
    url: 'https://www.ouvran.fr/',
    activite: 'Portes, fenêtres et menuiserie pour l’habitat et l’industrie, en Lorraine.',
    prestation: 'Création du site internet, du logo et des textes. Le site comprend un espace pour les particuliers et un espace pour les professionnels.',
  },
];
