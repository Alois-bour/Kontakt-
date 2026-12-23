# Kontaktcom : site vitrine

Site de Kontaktcom, agence digitale à Nancy, qui crée des sites internet et des logiciels métier. Dire « agence digitale » en rappelant « un seul interlocuteur » : ne pas laisser croire à une grande équipe.

- **Objectif principal** : obtenir des demandes de devis.
- **Offres** : sites internet et sites de vente en ligne (logo, textes, devis en ligne, configurateur, refonte WordPress, multilingue, formation à la mise à jour), logiciels métier (dont automatisation), et maintenance mensuelle des deux (mises à jour, sauvegardes, sécurité, petites modifications).
- **Contact** : formulaire de devis et adresse e-mail. Ne pas afficher le téléphone, sauf dans les mentions légales, où la loi le demande.
- **Clients visés** : artisans, commerçants, PME, grandes entreprises, associations et collectivités.
- **Langue** : français uniquement (`lang="fr"`), vouvoiement.
- **Ton** : direct et concret. Partir du problème du client, montrer le bénéfice, amener au devis. « Nous » pour Kontaktcom, phrases courtes, pas de jargon ni de promesse de résultat.
- **Style** : une seule ville, la nuit, sur toutes les pages. Fond sombre (`#10132A`), très grands titres fins en Instrument Sans, beaucoup d'espace, une seule couleur d'accent. Deux univers : **la rue** (petites entreprises), boutiques illustrées, ambre, angles doux ; **le quartier de verre** (PME, grandes entreprises, collectivités), tours en 3D et dessins d'architecte (coupe, chantier), bleu glacé, angles nets. L'accueil et les pages communes montrent les deux d'un seul trait (`src/scripts/horizon.ts`) : jamais de texte sur le dessin, ni ciel violet, ni points lumineux. Bricolage Grotesque ne sert qu'aux enseignes peintes. Logo : un K orange `#FF6A3D`. L'univers d'une page est fixé par `universDe` dans `src/data/site.ts`, ses couleurs dans `src/styles/global.css`. Sections communes : `Propos` (phrase forte), `.grandes` (grandes lignes à ouvrir), `.colonnes`, `Kit`, `Projets`, `AppelDevis`.
- **Finesse** : tailles, graisses, arrondis et durées viennent des variables de `src/styles/global.css` ; ne pas en ajouter au cas par cas. Traits de 1 px, panneaux à peine plus clairs que le fond, pas d'aplat vif ni de cadre épais. Boutons : `.bouton` plein pour l'action principale seulement, `.bouton.discret` (filet) pour les autres. Jamais de pastille ni de point lumineux décoratif sur les kits, fiches ou titres. Les illustrations au fil des pages sont dessinées au trait, et seule la lumière est remplie.
- **Animations** : CSS natif, WebGL et TypeScript sans bibliothèque (`src/scripts/`). Le contenu reste dans le HTML et visible sans elles ; `prefers-reduced-motion` les coupe. La 3D s'efface devant une image fixe sans carte graphique ou si la machine est trop lente. Les images de `src/assets/ville/` reprennent ces scènes.
- **Skills d'Emil Kowalski** (`.claude/skills/`, source : github.com/emilkowalski/skills) : à suivre pour créer ou relire une animation. Les règles de ce fichier passent avant : pas de bibliothèque d'animation, courbe commune `--souple`.
- **Skill Impeccable** (`.claude/skills/impeccable/`, version 4.13.20, source : github.com/pbakaus/impeccable) : consignes seules. Son programme (`scripts/`) et ses hooks ne sont volontairement pas installés : ne pas les télécharger sans accord, suivre le cas « Launcher unavailable » et contrôler avec Playwright et Lighthouse. Ce fichier tient lieu de PRODUCT.md et passe avant ses avis de style.
- **Taste Skill** (`.claude/skills/design-taste-frontend/` et `taste-copywriting/`, version 2.6, source : github.com/Leonxlnx/taste-skill) : copie réduite, sans hook, scripts ni modèles. Sert à relire la composition, les dessins et les textes ; ce fichier passe avant.
- **Kits** : contenus dans `src/data/site.ts`. **Aucun tarif sur le site**, ni dans le code, qui est public : les prix se donnent dans le devis. Seuls restent les prix fictifs de la boutique d'essai (`Panier.astro`), signalés comme tels. Le Kit Lancement ne comprend pas de textes.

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
| Accueil (choix de l'univers) | `/` |
| Petites entreprises | `/petites-entreprises/` |
| PME et organisations | `/pme/` |
| Sites internet | `/sites-internet/` |
| Site e-commerce | `/site-e-commerce/` |
| Logiciels métier | `/logiciels-metier/` |
| Automatisation et devis en ligne | `/automatisation-devis-en-ligne/` |
| Refonte WordPress | `/refonte-site-wordpress/` |
| Maintenance | `/maintenance-site-internet/` |
| Dernières réalisations | `/realisations/` |
| Devis | `/devis/` |
| Confirmation de devis (hors index) | `/devis/confirmation/` |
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
