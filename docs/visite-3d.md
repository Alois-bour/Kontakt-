# La visite en 3D

Page `/visite/` : la ville du site, à parcourir au rythme du défilement. Elle montre le savoir-faire de Kontaktcom. L'accueil y mène par `EntreeVisite.astro`, le menu et le pied de page aussi.

- **Parcours** : arrivée au-dessus de la ville, rue commerçante, tour K (logiciels métier), avenue des réalisations (sites internet), ville éclairée (maintenance), place Stanislas (demande de devis).
- **Sans la 3D** : la même page se lit comme une page ordinaire, avec une vue de la ville. C'est le cas sans JavaScript, sans 3D matérielle, si la 3D ne se charge pas ou avec les animations réduites. Dans ce dernier cas, un bouton propose la visite.
- **Réalisations** : les cinq premières de l'administration, avec leurs captures.
- `/visite/?3d` demande la 3D dans tous les cas ; `/visite/?3d=max` garde en plus toute la qualité, pour les captures.

## Fichiers

- `src/pages/visite.astro` : choix de la 3D avant le premier affichage.
- `src/components/Visite.astro` : textes, liens et mise en page. Un chapitre par étape ; `--duree` règle sa longueur.
- `src/scripts/visite/index.ts` : défilement, pause, clavier, allègement automatique sur une machine lente.
- `src/scripts/visite/ville.ts` : ville, mobilier et parcours de la caméra (`etapes`, numérotées comme les chapitres).
- `src/scripts/visite/nuanceurs.ts` : matières et lumière. `etals.ts` : vitrines et enseignes.
- `src/assets/ville/visite.jpg` (accueil et page sans 3D) et `public/visite.jpg` (image de partage, 1200 × 630) : captures de la visite. Les refaire si la ville change.

## Exceptions aux règles du site

- Three.js, chargé seulement sur cette page et seulement si la visite s'affiche.
- Avec la 3D, la demande de devis se fait sur la place Stanislas : pas de rupture blanche, et le panorama du pied de page est masqué.
