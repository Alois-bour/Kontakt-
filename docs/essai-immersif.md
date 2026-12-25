# Essai : l'accueil immersif

Branche `essai-immersif`, à ne pas fusionner sans accord. Seul l'accueil change : la ville du dessin devient une visite en trois dimensions, au rythme du défilement.

- **Parcours** : arrivée, rue commerçante (sites internet), tour K (logiciels métier), avenue des réalisations, ville éclairée (maintenance), place Stanislas (demande de devis).
- **Version simple** : l'accueil habituel reste dans la page. Il s'affiche sans JavaScript, sans 3D matérielle, avec les animations réduites, ou à l'adresse `/?simple`.
- **Réalisations** : les cinq premières de l'administration, avec leurs captures.
- `/?visite` ouvre la 3D même avec les animations réduites ; `/?visite=max` garde en plus toute la qualité, pour les captures.

## Fichiers

- `src/components/Visite.astro` : textes, liens et mise en page.
- `src/scripts/visite/index.ts` : défilement, pause, allègement automatique sur une machine lente.
- `src/scripts/visite/ville.ts` : ville, mobilier et parcours de la caméra (`etapes`).
- `src/scripts/visite/nuanceurs.ts` : matières et lumière. `etals.ts` : vitrines et enseignes.

## Écarts avec les règles du site

- Three.js, chargé seulement sur l'accueil et seulement si la visite s'affiche.
- La rupture blanche de l'appel au devis et le panorama du pied de page laissent place au final sur la place Stanislas.

À décider avant toute mise en ligne : ces écarts, et la fluidité sur de vrais téléphones.
