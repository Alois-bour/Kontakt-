# Design system Kontaktcom

[Charte graphique](charte-graphique.md) · [Tokens CSS](../src/styles/tokens.css) · [Styles communs](../src/styles/global.css)

## Répartition des couleurs

Viser environ 95 % de noir, blanc et gris. Réserver les 5 % de corail électrique au K, à une action principale par groupe, aux états actifs et à quelques détails animés. Les deux lignes du titre et le trait d’introduction restent blancs. Le nom de la propriété `accent` indique la coupure du titre.

## Choisir la bonne portée

| Portée | Variables | Application |
| --- | --- | --- |
| `:root` | `--marque`, `--graisse-logo`, `--serre-logo`, `--hauteur-logo` | K et signature de navigation |
| `:root` | `--fond`, `--surface`, `--panneau` | Noir, graphite et champs. Texte blanc avec `--encre` et précisions avec `--texte-2` |
| `:root` | `--kc-action` | Corail électrique #FF5A4E commun à `--marque`, `--signal`, `--kc-focus` et `--menu-actif` |
| `.support-clair` | `--encre`, `--surface`, `--panneau`, `--focus` | Appel final au devis, administration et simulation de documents papier |
| `[data-univers]` | `--accent` | Nuances de gris rue et verre selon [universDe](../src/data/site.ts) |
| `:root` | `--largeur` | Largeur commune, gouttières comprises. En-tête, bandeaux, contenus et pied démarrent sur le même bord gauche à toutes les tailles |
| `:root` | `--kc-*` | Bandeaux, texte, actions, parcours et mouvement |
| `:root` | `--ville-*` | Routes, fenêtres, façades et grille du SVG intégré |

Modifier les valeurs dans tokens.css. Les SVG autonomes du dossier public ne reçoivent pas la feuille de style. En cas de changement du K, synchroniser les deux signatures, le favicon, Logo.astro et l’enseigne de quartier.mjs. Un changement de couleur touche aussi les images `logo.png`, `apple-touch-icon.png`, `og.jpg` et les icônes de `public/gestion/`, son manifeste, les balises `theme-color` et le gabarit des e-mails.

Pour les réalisations, conserver les couleurs originales des captures. Les fonds utilisent la luminosité de la teinte client avec une chromaticité nulle. Dans la ville d’accueil, `--signal` éclaire une fenêtre par bâtiment repère et relie une petite façade à la tour K. Vérifier la pause et la réduction des animations.

## Composants

- [Entête](../src/components/Entete.astro) — le nom en texte donne son nom accessible au lien. Le K est décoratif. La barre montre les deux métiers (Logiciels métier, Sites internet) et le devis, rien de plus. Le bouton « Menu », présent à toutes les largeurs, ouvre toutes les pages, rangées selon `plan` dans `src/data/site.ts`, comme le pied de page.
- [HeroKontakt](../src/components/HeroKontakt.astro) — une seule occurrence par page, un seul h1. Hors variante compacte, la petite ligne `sujet` fait partie du h1 : y nommer le métier et la ville. L'écrire en minuscules, sans espacement de lettres. Titre de graisse 550, interligne 1,04 et approche `--serre`, calculée selon la taille du titre. Les actions utilisent la graisse 600. Aux largeurs ≤ 54 rem, le texte, la ville et les parcours se succèdent. Le seuil reste dans la media query CSS.
- **Actions** — associer `--kc-action` à `--kc-encre` sur le bouton principal, puis `--kc-survol` au survol. Pour les actions secondaires, choisir `.lien` ou `.bouton.discret`. Conserver le focus visible sur les deux types de fond.
- [Quartier](../src/scripts/quartier.mjs) — le SVG est généré à la construction. Garder les coordonnées dans le générateur et les couleurs dans les tokens. Les éléments décoratifs ne portent aucune information indispensable.

- [Pied](../src/components/Pied.astro) — nom de marque en texte simple, liens de 32 px de haut minimum (38 px sur écran tactile), navigation issue de `plan`, panorama WebP chargé à la demande et fenêtres SVG superposées dans le même repère. Conserver le centrage sur la statue à petite largeur. Les quatre baies utilisent `--signal` et s’allument une seule fois à l’entrée dans le champ de vision. Sans JavaScript ou avec réduction des mouvements, elles restent éclairées.

- [AppelDevis](../src/components/AppelDevis.astro) — bandeau final sur fond blanc avec `.support-clair`. Utiliser le focus sombre et conserver le lien contextualisé vers le devis. À partir de 60 rem, aligner le bouton et le texte côte à côte.

- [CadreDevis](../src/components/CadreDevis.astro) — cadre commun au formulaire et à sa confirmation. Une colonne avant 62 rem, puis deux. Le titre, le résumé et le lien de contact restent visibles à toutes les largeurs. Le slot nommé `illustration` reçoit le dessin et le slot principal le formulaire ou le panneau de confirmation.
- [EnvoiDevis](../src/components/EnvoiDevis.astro) — illustration de confirmation sur ordinateur. La lettre, la coche et l’avion s’animent une fois en CSS, sans mouvement si la préférence de réduction est active. Conserver `horsIndex` sur la page de confirmation et son exclusion du sitemap.
- [E-mails de devis](../public/emails-devis.php) — gabarit commun de 600 px maximum avec styles en ligne, version texte et référence identique sur la confirmation et les deux messages. Reporter les changements de couleurs des tokens dans ce gabarit. Réserver la saisie libre du formulaire à la notification interne.
- [Formulaire de devis](../src/components/FormulaireDevis.astro) — trois étapes (projet, besoin, coordonnées). Le fil indique la progression et le rang reste annoncé avec la légende. Les six cartes sont des boutons radio natifs, avec icône, coche et fond `--devis-selection`. Une action pleine par étape, « Retour » en filet. L’aide s’adapte au choix du projet. Sans JavaScript, les trois groupes sont présentés ensemble.
- [Parcours de devis](../src/components/ParcoursDevis.astro) — dès 62 rem, le dessin isométrique accompagne le formulaire sur fond nuit. Chaque étape révèle sa liaison à l’aide de `data-etape` et de CSS. Aucune animation en boucle. Sur petit écran, la présentation courte précède directement les choix.

- [Administration](../src/styles/gestion.css) — navigation noire, panneaux blancs. Le corail indique l’action principale et les demandes à traiter. Les libellés, les icônes et les nuances de gris distinguent les autres états.

### Variantes de page

`HeroKontakt` est commun aux pages du site. L’accueil montre la ville, puis les deux métiers juste en dessous : leurs titres se voient dès le premier écran. Les pages commerciales fournissent le début du titre dans `titre` et la suite du titre dans `accent`. La scène est choisie par `universDe` par défaut. Pour une page métier, `scene="automatisation"` sélectionne le générateur dédié `src/scripts/automatisation.mjs` : formulaire, traitement et devis à valider, liés par des flux animés. Les cinq autres scènes métier sont définies dans [scenes-metiers.mjs](../src/scripts/scenes-metiers.mjs), avec des primitives SVG partagées. Les scènes dédiées utilisent les mêmes tokens et commandes de pause. Le slot principal reçoit les actions et le slot `suite` accueille le sélecteur de services PME.

| Valeur de `scene` | Page | Illustration |
| --- | --- | --- |
| `automatisation` | Automatisation et devis | Demande, traitement, devis à valider |
| `logiciel` | Logiciels métier | Tableau de bord, données et suivi |
| `sites` | Sites internet | Site sur écran et téléphone |
| `commerce` | E-commerce | Boutique, paiement et colis |
| `refonte` | Refonte WordPress | Ancienne et nouvelle interface, transfert |
| `maintenance` | Maintenance | Protection, sauvegardes et suivi |

Les dessins restent décoratifs (`aria-hidden`), sans texte ni données réelles. Les chemins lumineux utilisent `.kc-trace` et les éléments qui apparaissent `.kc-rise`. Aucun JavaScript supplémentaire n'est nécessaire.

Pour les autres pages utilitaires, utiliser `<EntetePage compact ... />` avec un titre court. Cette variante retire le dessin et la commande de pause. Les démonstrations interactives restent dans le contenu et utilisent les mêmes couleurs que le bandeau.

## Mouvement

| Effet | Réglage |
| --- | --- |
| Construction des tours | `--kc-entree` (840 ms), `--kc-courbe`, retard proportionnel à la position via `--kc-decalage` |
| Flux lumineux | `--kc-trajet-min` (4 s) + fraction de `--kc-trajet-variation` (5 s), déphasage maximal de 8 s |
| Parallaxe | `--kc-parallaxe` (650 ms), souris uniquement |
| Arrivée des blocs au défilement | [mouvement.ts](../src/scripts/mouvement.ts) : 600 ms, montée de 1,25 rem et fondu, 60 ms entre deux blocs. Une seule fois, sous l'écran seulement. Exclus : haut de page et corps des articles |
| Survol des actions | `--net` (250 ms) |
| Transitions de page | [mouvement.css](../src/styles/mouvement.css), `--passage` et `--courbe-passage` |

La pause arrête la ville et la parallaxe. Les flux se suspendent hors écran. Avec la réduction des animations, la scène apparaît complète et statique, sans commande de pause.

## Vérification avant publication

1. Exécuter `npm run check`, `npm run build` puis `npm run verifier:publication`.
2. Examiner l’accueil à 320 px, de part et d’autre de 54 rem et sur grand écran. Contrôler les retours à la ligne et le menu.
3. Parcourir les actions au clavier, suspendre puis reprendre la ville. Répéter avec la réduction de mouvement et sans JavaScript.
4. Comparer les pages petites entreprises et PME. Vérifier leurs polices, surfaces, boutons et états de focus.

### Portfolio des réalisations

La page Réalisations utilise `Portfolio.astro` sur fond nuit. Le haut de page est la variante compacte, sans ville : les projets des clients sont la vedette et la première capture doit être visible dès l'arrivée. Le catalogue est construit à partir de `src/data/realisations.ts` ; les fiches continuent d'être administrées dans la gestion.

- Ordinateur : liste à gauche, grande capture à droite, calée en haut et sans bande autour. Pas de miniatures : un seul moyen de choisir. Le survol prévisualise un projet ; un clic ou la validation au clavier sélectionne son ancre.
- Mobile : miniatures défilantes horizontalement et aperçu en dessous. Les boutons de filtre limitent les projets par type, et un sélecteur ordinateur/téléphone apparaît lorsque les deux captures existent.
- Un projet sans capture tient en une ligne, sans cadre vide. Pas de numéro devant les projets.
- Le corail souligne uniquement la sélection active. Les captures restent dans leurs couleurs originales, sans montage ni contenu inventé.
- Sans JavaScript, l'index et toutes les fiches sont accessibles par les ancres existantes. La transition d'opacité respecte la préférence de réduction des animations. Le bandeau de devis blanc et le pied de page commun restent inchangés.
