# Kontaktcom : site vitrine

Site de Kontaktcom, qui crée des sites internet et des logiciels métier.

- **Objectif principal** : obtenir des demandes de devis.
- **Offres** : sites internet (logo, textes, devis en ligne, configurateur, refonte WordPress, multilingue, formation à la mise à jour), logiciels métier (dont automatisation), et maintenance mensuelle des deux (mises à jour, sauvegardes, sécurité, petites modifications).
- **Clients visés** : artisans, commerçants, PME, grandes entreprises, associations et collectivités.
- **Langue** : français uniquement (`lang="fr"`), vouvoiement.
- **Ton** : direct et concret. Partir du problème du client, montrer le bénéfice, amener au devis. « Nous » pour Kontaktcom (« je » uniquement dans la présentation d'Aloïs Bour sur l'accueil), phrases courtes, pas de jargon ni de promesse de résultat.
- **Style** : sobre et très élégant. Blanc, marine `#111D2E`, gris clair ; titres en Marcellus, textes en Plus Jakarta Sans ; filets fins, angles droits, sans ombre. Logo : un cercle et un carré qui se touchent. Accueil plein écran : une demande faite sur un site arrive dans un logiciel (exemple animé). La couleur ne vient que des clients : chaque réalisation s'affiche dans la teinte de son site. Animations soignées, en CSS natif (`animation-timeline`, View Transitions) et `src/scripts/mouvement.ts`, sans bibliothèque : le contenu reste visible sans elles, et `prefers-reduced-motion` les coupe. Valeurs dans `src/styles/global.css`.

## Règle absolue : ne rien inventer

- Aucun avis client, chiffre, référence, logo, label, prix ou délai qui n'a pas été fourni par Kontaktcom.
- Seules réalisations autorisées : Optimise Patrimoine, Le Bouillon Rousselet, Ouvran (ouvran.fr).
- La page s'intitule « Dernières réalisations » : c'est une sélection, pas une liste complète.
- Ne décrire une réalisation (prestation, fonctionnalités, résultats) qu'avec des faits confirmés par Kontaktcom.
- Information manquante : écrire `[À COMPLÉTER : …]` et la signaler dans la pull request. Ne jamais la deviner, surtout dans les pages légales.
- Aucun `[À COMPLÉTER]` ne doit rester à la mise en ligne.

## Pages

| Page | URL |
| --- | --- |
| Accueil | `/` |
| Sites internet | `/sites-internet/` |
| Logiciels métier | `/logiciels-metier/` |
| Automatisation et devis en ligne | `/automatisation-devis-en-ligne/` |
| Refonte WordPress | `/refonte-site-wordpress/` |
| Maintenance | `/maintenance-site-internet/` |
| Dernières réalisations | `/realisations/` |
| Devis | `/devis/` |
| Mentions légales | `/mentions-legales/` |
| Confidentialité | `/confidentialite/` |
| Page introuvable (hors index) | `/404.html` |

Ne pas ajouter de page sans accord. Le lien « Demander un devis » est présent dans l'en-tête de toutes les pages et à la fin de chaque page commerciale.

## Technique

- Astro en génération statique, TypeScript strict, CSS natif avec variables.
- JavaScript côté client seulement si nécessaire. Pas de framework d'interface ni de nouvelle dépendance sans justification.
- Polices hébergées localement, images optimisées avec `astro:assets`.
- Hébergement o2switch, domaine `https://kontaktcom.fr`. Le formulaire de devis passe par `public/devis.php` ; ses adresses e-mail sont réglées sur le serveur (voir README).
- Tout ce qui arrive sur `main` est publié automatiquement (voir README). La branche `production` est générée : ne pas la modifier.
- Aucun secret dans le dépôt, qui est public.

## Qualité attendue

- **Responsive** : conception mobile d'abord, aucun défilement horizontal dès 320 px.
- **Accessibilité** : viser WCAG 2.2 AA. HTML sémantique, navigation au clavier, focus visible, contrastes suffisants, champs étiquetés, erreurs explicites, respect de `prefers-reduced-motion`.
- **SEO** : titre et description uniques, un seul `h1`, URL canonique, Open Graph, sitemap, `robots.txt`, données structurées limitées aux faits confirmés.
- **Performance** : viser au moins 95 dans chaque catégorie Lighthouse sur mobile.
- **Données personnelles** : ne collecter que le nécessaire au devis. Pas de traceur sans accord.

## Méthode de travail

- Proposer un plan et attendre la validation avant de coder une évolution importante.
- Travailler sur une branche, puis ouvrir une pull request. Ne jamais pousser directement sur `main`.
- Avant la pull request : vérifier les types, construire le site, contrôler les pages sur mobile et ordinateur.
