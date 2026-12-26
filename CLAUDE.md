# Kontaktcom : site vitrine

Site de Kontaktcom, agence digitale à Nancy, qui crée des sites internet et des logiciels métier. Dire « agence digitale », sans laisser croire à une grande équipe et sans parler d’interlocuteur unique (demande de Kontaktcom).

- **Objectif principal** : obtenir des demandes de devis.
- **Offres** : sites internet et sites de vente en ligne (logo, textes, devis en ligne, configurateur, refonte WordPress, multilingue, formation à la mise à jour), logiciels métier (dont automatisation), et maintenance mensuelle des deux (mises à jour, sauvegardes, sécurité, petites modifications, et hébergement si le client en a besoin).
- **Contact** : formulaire de devis et adresse e-mail. Ne pas afficher le téléphone, sauf dans les mentions légales, où la loi le demande.
- **Clients visés** : artisans, commerçants, PME, grandes entreprises, associations et collectivités.
- **Classement** : par besoin (logiciels métier d’abord, puis sites internet), jamais par taille d’entreprise dans le menu, l’accueil et le pied de page. Kontaktcom veut attirer davantage de PME : ce sont les exemples qui leur parlent. Les pages `/petites-entreprises/` et `/pme/` restent en ligne.
- **Langue** : français uniquement (`lang="fr"`), vouvoiement.
- **Ton** : direct et concret. Partir du problème du client, montrer le bénéfice, amener au devis. « Nous » pour Kontaktcom, phrases courtes, pas de jargon ni de promesse de résultat.
- **Références** — [Charte graphique](docs/charte-graphique.md) et [design system](docs/design-system.md). Les variables de `src/styles/tokens.css` sont importées par `global.css`. Vérifier les deux univers avant de modifier un token global.
- **Marque** — Noir #060606, blanc #FFFFFF et environ 5 % de corail électrique #FF5A4E. Réserver le corail au K, aux actions principales avec texte noir, aux états et aux petits signaux des illustrations. Titres intégralement blancs sur le site. K en trois pièces et signature Instrument Sans 700.
- **Accueil** — HeroKontakt.astro présente les deux métiers à côté de la ville isométrique SVG de `src/scripts/quartier.mjs`. Corail électrique d’action, parcours rue et verre en gris, contenu sur fond graphite. Les variables `--kc-*` et `--ville-*` sont partagées dans `:root`.
- **Pages intérieures** — Réutiliser HeroKontakt avec une scène isométrique choisie par `universDe` (boutiques ou tours) ou par la prop `scene` pour les six pages de service (voir design system). Le devis et sa confirmation utilisent CadreDevis sur fond nuit, avec ParcoursDevis ou EnvoiDevis. Utiliser la variante compacte sans animation pour les pages légales et la 404. Instrument Sans partout, Bricolage Grotesque réservé aux enseignes. Fonds graphite pour les contenus et actions principales corail sur toutes les pages.
- **Appel au devis** — conserver la rupture blanche de `AppelDevis` entre les sections sombres et le pied de page, avec le bouton corail.

- **Finesse** — Traits fins, fonds neutres, une action principale pleine par groupe. Utiliser `.bouton` et `.bouton.discret` dans le contenu. Aucun texte sur les dessins, aucune pastille décorative. Pas de numéro décoratif (« 01 », « 02 ») devant un titre, un lien ou une section : numéroter seulement de vraies étapes ou une liste ordonnée.
- **Visite en 3D** — page `/visite/` ([mode d'emploi](docs/visite-3d.md)). Seule exception admise pour une bibliothèque : Three.js, chargé uniquement sur cette page. Elle doit rester lisible sans la 3D.
- **Animations** — CSS natif et TypeScript sans bibliothèque. Garder le texte et les liens accessibles sans JavaScript, respecter `prefers-reduced-motion` et la pause de la ville. La levée des tours utilise `--kc-courbe`.
- **Skills d'Emil Kowalski** (`.claude/skills/`, source : github.com/emilkowalski/skills) : à suivre pour créer ou relire une animation. Les règles de ce fichier passent avant : pas de bibliothèque d'animation, courbe commune `--souple` pour les interactions courantes.
- **Skill Impeccable** (`.claude/skills/impeccable/`, version 4.13.20, source : github.com/pbakaus/impeccable) : consignes seules. Son programme (`scripts/`) et ses hooks ne sont volontairement pas installés : ne pas les télécharger sans accord, suivre le cas « Launcher unavailable » et contrôler avec Playwright et Lighthouse. Ce fichier tient lieu de PRODUCT.md et passe avant ses avis de style.
- **Taste Skill** (`.claude/skills/design-taste-frontend/` et `taste-copywriting/`, version 2.6, source : github.com/Leonxlnx/taste-skill) : copie réduite, sans hook, scripts ni modèles. Sert à relire la composition, les dessins et les textes ; ce fichier passe avant.
- **Kits** : contenus dans `src/data/site.ts`. **Aucun tarif sur le site**, ni dans le code : les prix se donnent dans le devis. Les montants saisis dans l'administration restent sur le serveur, jamais dans le dépôt. Seuls restent les prix fictifs de la boutique d'essai (`Panier.astro`), signalés comme tels. Le Kit Lancement ne comprend pas de textes.
- **Administration** : `/gestion/`, en PHP sur le serveur (`public/gestion/`, mode d'emploi dans `docs/back-office.md`). Kontaktcom y suit les demandes de devis (fiches gardées sur le serveur, jamais dans le dépôt), y lit les totaux de Matomo et y modifie les articles et les réalisations ; ses enregistrements arrivent directement sur `main` : récupérer `main` avant de travailler et ne pas écraser ces contenus. Les secrets restent sur le serveur, hors du dossier public. Un champ se change à la fois dans l'administration et dans son schéma.
- **Conseils** : un fichier Markdown par article dans `src/content/conseils/`, mis en page par `src/layouts/Article.astro`. Répondre dès les premières lignes. Exemples inventés signalés « Exemple fictif ». La date de publication n'est pas affichée ; elle reste exacte dans les données pour les moteurs. Une vraie mise à jour s'affiche avec `relu`. Les seuls montants admis sont ceux d'une source officielle lue directement, citée avec sa date, en précisant que ce ne sont pas les tarifs de Kontaktcom.
- **Territoire** : agence à Nancy, clients en Lorraine. Pas de page par ville sans contenu propre à cette ville ; ne pas écrire que Kontaktcom se déplace tant que ce n'est pas confirmé.

## Règle absolue : ne rien inventer

- Aucun avis client, chiffre, référence, logo, label, prix ou délai qui n'a pas été fourni par Kontaktcom.
- Seules réalisations autorisées : Optimise Patrimoine, Le Bouillon Rousselet, Ouvran (ouvran.fr) pour les sites ; Maison Anamé (espace traiteur et espace de gestion) et The Sweet Romance (acomptes et cautions) pour les logiciels et l’automatisation. Simple référence : une ligne par client, sans détail sur l’outil, et deux captures au plus, avec des données fictives signalées. Chaque fiche a un type (`site`, `vente`, `logiciel`, `autre`) qui décide où elle apparaît ; tout se modifie dans l’administration, rien en dur dans les pages.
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
| Dernières réalisations (masquable dans l'administration : `pageRealisations` à vérifier avant tout nouveau lien vers elle) | `/realisations/` |
| Visite en 3D | `/visite/` |
| Conseils (liste des articles) | `/conseils/` |
| Articles : remplacer Excel, automatiser les devis, coût d'un site, pourquoi et coût du sur-mesure | `/conseils/…/` |
| Devis | `/devis/` |
| Confirmation de devis (hors index) | `/devis/confirmation/` |
| Mentions légales | `/mentions-legales/` |
| Confidentialité | `/confidentialite/` |
| Administration (hors index, accès protégé) | `/gestion/` |
| Page introuvable (hors index) | `/404.html` |

Ne pas ajouter de page sans accord. Le lien « Demander un devis » est présent dans l'en-tête de toutes les pages et à la fin de chaque page commerciale.

## Technique

- Astro en génération statique, TypeScript strict, CSS natif avec variables.
- JavaScript côté client seulement si nécessaire. Pas de framework d'interface ni de nouvelle dépendance sans justification.
- Polices hébergées localement, images optimisées avec `astro:assets`.
- Hébergement o2switch, domaine `https://kontaktcom.fr`. Le formulaire de devis passe par `public/devis.php` ; ses adresses e-mail sont réglées sur le serveur (voir README).
- `npm run build` transforme la confirmation Astro en page PHP à usage unique. Conserver le repère `KC-REFERENCE`, le contrôle du reçu et l’absence de version HTML statique en production. Les deux e-mails de `public/emails-devis.php` partagent cette référence.
- Tout ce qui arrive sur `main` est publié automatiquement (voir README) ; tout ce qui arrive sur `dev` s'installe sur `https://dev.kontaktcom.fr`, protégé par mot de passe ([mode d'emploi](docs/site-de-dev.md)). Les branches `production` et `production-dev` sont générées : ne pas les modifier.
- Le dépôt est privé ; n'y mettre aucun secret pour autant.

## Qualité attendue

- **Responsive** : conception mobile d'abord, aucun défilement horizontal dès 320 px.
- **Accessibilité** : viser WCAG 2.2 AA. HTML sémantique, navigation au clavier, focus visible, contrastes suffisants, champs étiquetés, erreurs explicites, respect de `prefers-reduced-motion`.
- **SEO** : titre et description uniques, un seul `h1`, URL canonique, Open Graph, sitemap, `robots.txt`, données structurées limitées aux faits confirmés.
- **Performance** : viser au moins 95 dans chaque catégorie Lighthouse sur mobile.
- **Données personnelles** : ne collecter que le nécessaire au devis. Pas de traceur sans accord.

## Méthode de travail

- Proposer un plan et attendre la validation avant de coder une évolution importante.
- Partir de `dev`, après y avoir récupéré `main`, travailler sur une branche, puis ouvrir une pull request vers `dev`. Kontaktcom valide sur le site de dev, puis une pull request de `dev` vers `main` met en ligne : la fusionner sans « squash », et seulement avec son accord. Ne jamais pousser directement sur `main` ; seuls les enregistrements de l'administration y vont sans pull request.
- Avant la pull request : vérifier les types, construire le site, lancer `npm test`, contrôler les pages sur mobile et ordinateur. Un changement du formulaire ou de l'administration s'accompagne de son essai dans `tests/`.
