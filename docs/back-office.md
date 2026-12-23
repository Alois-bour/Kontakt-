# Gérer les articles et les réalisations

Le back-office s'appelle Pages CMS. Il ouvre des formulaires dans votre navigateur et enregistre vos textes dans le dépôt GitHub du site. Rien n'est installé sur o2switch, et le site ne change pas de fonctionnement.

## Première connexion

1. Ouvrez <https://app.pagescms.org> et choisissez la connexion avec GitHub.
2. Quand GitHub demande où installer Pages CMS, choisissez **Only select repositories**, puis **Kontakt-** seulement.
3. Ouvrez le dépôt, branche **main**. Deux rubriques apparaissent : **Articles** et **Réalisations**.

Protégez votre compte GitHub par la double authentification : il donne accès au site. Pour retirer l'accès à Pages CMS : GitHub, **Settings**, **Applications**, **Installed GitHub Apps**.

## Écrire un article

1. **Articles**, puis nouvelle entrée. Le nom du fichier devient l'adresse de la page : court, sans accent, avec des tirets. Il ne se change plus ensuite.
2. Remplissez les champs. **Brouillon** est coché : l'article reste invisible sur le site.
3. Dans le texte, utilisez **Titre 2** pour les parties. Le sommaire se crée tout seul.
4. Tapez `/` pour insérer un exemple fictif, un tableau avec un titre ou une source.
5. Décochez **Brouillon** et enregistrez : l'article arrive en ligne en 5 à 10 minutes.

Le site ajoute lui-même les espaces insécables, les apostrophes et les guillemets français. Les images dans le texte ne sont pas prévues.

## Ajouter une réalisation

Ouvrez **Réalisations** et ajoutez un élément. L'ordre de la liste est celui du site. La capture se fait sur ordinateur, haut de la page, au moins 1 900 pixels de large. N'écrivez que des faits confirmés par le client.

## Si rien ne change en ligne

Chaque enregistrement publie le site, après les mêmes contrôles qu'avant. Si un contrôle échoue, **le site en ligne ne bouge pas** et GitHub signale l'échec. Le détail se lit dans l'onglet **Actions** du dépôt. Causes les plus courantes :

- un champ obligatoire est vide : « Champ à remplir » ;
- un article supprimé ou remis en brouillon est encore cité par une autre page : « mène à une page absente » ;
- le texte contient encore `[À COMPLÉTER]`.

Les autres pages, le menu, le formulaire et les kits ne se modifient pas ici.

## Pour qui modifie le code

- Configuration : `.pages.yml`. Contenus : `src/content/conseils/*.md` et `src/content/realisations.json`.
- Un champ ajouté doit l'être à deux endroits : `.pages.yml`, et `src/content.config.ts` (articles) ou `src/data/realisations.ts` (réalisations). Pages CMS efface les champs qu'il ne connaît pas.
- `src/data/texte.ts` met le texte en forme : ponctuation, ancres, sommaire, titres de tableaux, encadrés d'exemple, sources.
