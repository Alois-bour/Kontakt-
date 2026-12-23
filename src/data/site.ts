export const nom = 'Kontaktcom';

/** Les deux entrées du site. */
export const univers = [
  { id: 'petites', href: '/petites-entreprises/', label: 'Petites entreprises' },
  { id: 'pme', href: '/pme/', label: 'PME et organisations' },
];

/** Univers d'une page : il fixe ses couleurs, ses lettres et son illustration. */
const parUnivers: Record<string, 'petites' | 'pme'> = {
  '/petites-entreprises/': 'petites', '/sites-internet/': 'petites', '/refonte-site-wordpress/': 'petites', '/site-e-commerce/': 'petites',
  '/pme/': 'pme', '/logiciels-metier/': 'pme', '/automatisation-devis-en-ligne/': 'pme',
};
export const universDe = (chemin: string) => parUnivers[chemin] ?? 'commun';

/** Kits pour les petites entreprises. Aucun tarif sur le site : les prix se donnent dans le devis. */
export const options = [
  { id: 'logo', nom: 'Logo' },
  { id: 'textes', nom: 'Textes' },
  { id: 'site', nom: 'Site internet' },
  { id: 'vente', nom: 'Vente en ligne' },
  { id: 'maintenance', nom: 'Maintenance' },
];
export const kits = [
  { nom: 'Kit Lancement', detail: 'Logo et identité', avec: ['logo'], compris: [
    'Votre logo, en couleur et en noir et blanc', 'Vos couleurs et vos polices', 'Une carte de visite prête à imprimer', 'Tous les fichiers, remis à la fin', 'Deux séries de corrections',
  ] },
  { nom: 'Kit Vitrine', detail: 'Logo, textes et site internet', avec: ['logo', 'textes', 'site'], compris: [
    'Tout le Kit Lancement', 'Un site de cinq pages au maximum', 'Les textes, écrits pour vous', 'Un formulaire de contact', 'La mise en ligne et la prise en main',
  ] },
  { nom: 'Kit Boutique en ligne', detail: 'Logo, textes et site de vente en ligne', avec: ['logo', 'textes', 'site', 'vente'], compris: [
    'Tout le Kit Vitrine', 'Vingt produits mis en place', 'Le paiement en ligne', 'La livraison ou le retrait', 'Une commande de test et la formation', 'En option : la maintenance',
  ] },
  { nom: 'Kit Vitrine suivie', detail: 'Le Kit Vitrine, avec la maintenance mensuelle', avec: ['logo', 'textes', 'site', 'maintenance'], compris: [
    'Tout le Kit Vitrine', 'L’hébergement du site', 'Mises à jour, sauvegardes et sécurité', '30 minutes de modifications par mois, non reportables', 'Engagement de douze mois',
  ] },
];

/** Toutes les pages, rangées par clientèle : menu et pied de page. */
export const plan = [
  { titre: 'Petites entreprises', href: '/petites-entreprises/', liens: [
    { href: '/petites-entreprises/#kits', label: 'Kits' },
    { href: '/sites-internet/', label: 'Sites internet' },
    { href: '/site-e-commerce/', label: 'Site e-commerce' },
    { href: '/refonte-site-wordpress/', label: 'Refonte WordPress' },
  ] },
  { titre: 'PME et organisations', href: '/pme/', liens: [
    { href: '/logiciels-metier/', label: 'Logiciels métier' },
    { href: '/automatisation-devis-en-ligne/', label: 'Automatisation et devis en ligne' },
    { href: '/maintenance-site-internet/', label: 'Maintenance' },
  ] },
  { titre: 'Kontaktcom', href: '/', liens: [
    { href: '/realisations/', label: 'Dernières réalisations' },
    { href: '/conseils/', label: 'Conseils' },
    { href: '/devis/', label: 'Demander un devis' },
  ] },
];

export const navigation = [
  { href: '/sites-internet/', label: 'Sites internet' },
  { href: '/logiciels-metier/', label: 'Logiciels métier' },
  { href: '/realisations/', label: 'Dernières réalisations' },
  { href: '/conseils/', label: 'Conseils' },
];

/**
 * Informations légales. `null` = non fournie : la page affiche « [À COMPLÉTER : …] ».
 * Ne renseigner que des données confirmées.
 */
export const entreprise: Record<
  | 'raisonSociale'
  | 'statut'
  | 'adresse'
  | 'immatriculation'
  | 'directeurPublication'
  | 'email'
  | 'telephone'
  | 'hebergeur'
  | 'dureeConservation',
  string | null
> = {
  raisonSociale: 'Aloïs Bour, entrepreneur individuel (EI)',
  statut: 'Entreprise individuelle',
  adresse: '30 rue Lazare Carnot, 54000 Nancy',
  // SIREN vérifié dans l'annuaire officiel des entreprises. Le SIRET change avec l'adresse : ne pas l'afficher sans vérification.
  immatriculation: 'SIREN 523 980 985, Registre national des entreprises',
  directeurPublication: 'Aloïs Bour',
  email: 'contact@kontaktcom.fr',
  // Affiché seulement dans les mentions légales, où la loi le demande.
  telephone: '06 78 81 39 36',
  hebergeur: 'o2switch, 222 boulevard Gustave Flaubert, 63000 Clermont-Ferrand, 04 44 44 60 40',
  dureeConservation: 'Les demandes de devis sont conservées trois ans après le dernier contact.',
};

export interface Realisation {
  /** Ancre dans la page des réalisations. */
  id: string;
  nom: string;
  /** Couleur relevée sur le site du client : elle teinte légèrement son fond. */
  teinte: string;
  /** Fichier dans src/assets/realisations. Sans image, le nom du client sert d'affiche. */
  capture: string | null;
  /** Même site vu sur téléphone, dans le même dossier. */
  mobile?: string;
  /** Page montrée sur l'image, si ce n'est pas l'accueil. */
  page?: string;
  url: string | null;
  /** Résumé affiché dans la liste de l'accueil. */
  secteur: string;
  activite: string | null;
  prestation: string | null;
}

/** Seules réalisations autorisées. `null` = information à confirmer par Kontaktcom. */
export const realisations: Realisation[] = [
  {
    // Activité et contenu : www.optimisepatrimoine.fr. Prestation confirmée par Kontaktcom.
    id: 'optimise-patrimoine',
    nom: 'Optimise Patrimoine',
    teinte: '#d6b56e',
    capture: 'optimise-patrimoine.jpg',
    secteur: 'Conseil en gestion de patrimoine',
    url: 'https://www.optimisepatrimoine.fr/',
    activite: 'Cabinet de conseil en gestion de patrimoine, dans le secteur de Metz.',
    prestation: 'Création du site internet, du logo et des textes. Le site présente le cabinet, ses solutions et ses actualités, avec un formulaire de contact.',
  },
  {
    // Activité et contenu : www.bouillon-rousselet.fr. Prestation confirmée par Kontaktcom.
    id: 'le-bouillon-rousselet',
    nom: 'Le Bouillon Rousselet',
    teinte: '#0f0d09',
    capture: 'le-bouillon-rousselet.jpg',
    page: 'Page « À propos »',
    secteur: 'Restaurant à Nancy',
    url: 'https://www.bouillon-rousselet.fr/',
    activite: 'Restaurant de cuisine française traditionnelle à Nancy.',
    prestation: 'Création du site internet, du logo et des textes. Le site présente le restaurant et sa carte, avec un accès à la réservation.',
  },
  {
    // Source : www.ouvran.fr (accueil et mentions légales, « Création, développement : KONTAKTCOM »). Logo et textes confirmés par Kontaktcom.
    id: 'ouvran',
    nom: 'Ouvran',
    teinte: '#c91a08',
    capture: 'ouvran.jpg',
    mobile: 'ouvran-mobile.jpg',
    secteur: 'Portes, fenêtres et menuiserie',
    url: 'https://www.ouvran.fr/',
    activite: 'Portes, fenêtres et menuiserie pour l’habitat et l’industrie, en Lorraine.',
    prestation: 'Création du site internet, du logo et des textes. Le site comprend un espace pour les particuliers et un espace pour les professionnels.',
  },
];
