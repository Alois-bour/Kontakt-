import affichage from '../content/affichage.json';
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
/** Réglé dans l'administration. Masquée, la page reste à son adresse, hors du menu, des liens et de Google. */
export const pageRealisations: boolean = affichage.pageRealisations;
const visible = (l: { href: string }) => pageRealisations || l.href !== '/realisations/';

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
  ].filter(visible) },
];

export const navigation = [
  { href: '/sites-internet/', label: 'Sites internet' },
  { href: '/logiciels-metier/', label: 'Logiciels métier' },
  { href: '/realisations/', label: 'Dernières réalisations' },
  { href: '/conseils/', label: 'Conseils' },
].filter(visible);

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
