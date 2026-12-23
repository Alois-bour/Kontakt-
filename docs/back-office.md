# L'administration du site

Adresse : <https://kontaktcom.fr/gestion/>. Elle est installée sur le serveur o2switch et sert à suivre les **demandes de devis** et à gérer les **articles** et les **réalisations**. Les autres pages, le menu, le formulaire et les kits se modifient dans le code.

## S'en servir

**Suivre une demande.** Chaque demande envoyée depuis le site arrive par e-mail, comme avant, et crée une fiche. Choisissez son état (à répondre, devis envoyé, gagnée, perdue), notez vos échanges et une date de relance : ce jour-là, la demande passe dans « À relancer ». « Répondre » ouvre votre messagerie. « Voir les e-mails dans Gmail » cherche la référence de la demande dans votre boîte. « Exporter pour Excel » donne toutes les fiches.

**Garder le « Dernier contact » à jour.** La fiche s'efface trois ans après cette date, comme l'annonce la page Confidentialité. Si un client demande l'effacement de ses données, effacez sa fiche et ses e-mails, ainsi que les exports Excel que vous avez gardés.

**Écrire un article.** « Nouvel article », puis remplissez les champs. « Enregistrer le brouillon » le garde ici, invisible sur le site, même incomplet. « Aperçu » montre la vraie page. « Publier » le met en ligne en 5 à 10 minutes. L'adresse de la page ne change plus après la création.

**Mettre en forme.** Les boutons au-dessus du texte ajoutent les titres, listes, tableaux, exemples et sources. Le sommaire, les espaces et les guillemets français se font tout seuls. Les images dans le texte ne sont pas prévues.

**Retirer un article.** En bas de sa fiche, « Retirer du site » : il redevient un brouillon. Si une autre page du site y mène encore, l'administration refuse et la nomme.

**Ajouter un client.** « Réalisations », puis « Ajouter un client ». Les images font 8 Mo au plus. « Monter » et « Descendre » changent l'ordre sur le site. N'écrivez que des faits confirmés.

**Suivre la mise en ligne.** L'état s'affiche en haut des listes. Si une publication est refusée, le site en ligne ne change pas.

Un texte non enregistré est gardé dans le navigateur et proposé à la visite suivante : à éviter sur un ordinateur partagé.

## L'installer

### 1. Créer la clé GitHub

GitHub fabrique et contrôle le site : l'administration a besoin d'une clé pour y enregistrer vos changements.

Dans GitHub : votre photo, **Settings**, **Developer settings**, **Personal access tokens**, **Fine-grained tokens**, **Generate new token**.

- **Expiration** : un an au plus. L'administration prévient trois semaines avant la fin.
- **Repository access** : **Only select repositories**, puis **Kontakt-**.
- **Permissions** : **Contents** en **Read and write**, **Actions** en **Read-only**. Rien d'autre.

Copiez la clé : GitHub ne l'affiche qu'une fois. Ne l'envoyez à personne.

### 2. Lancer l'installation

Dans le terminal du serveur :

```bash
php ~/public_html/gestion/installer.php
```

Le programme demande un mot de passe, la clé GitHub et, si vous le voulez, un code à usage unique sur votre téléphone (conseillé). Relancez-le pour changer l'un des trois.

### Où sont les secrets

À côté du dossier public, jamais dedans ni dans le dépôt : `~/kontaktcom-gestion.php` (réglages, mot de passe haché) et `~/kontaktcom-gestion/` (fiches des demandes, sessions, essais de connexion, copies de lecture). Cinq mots de passe faux bloquent l'accès un quart d'heure. La session se ferme après quatre heures sans activité.

**En cas de doute**, supprimez la clé dans GitHub : plus rien ne peut être modifié. `rm ~/kontaktcom-gestion.php` ferme l'administration.

## Pour qui modifie le code

- `public/gestion/` : `acces.php` (connexion), `depot.php` (échanges avec GitHub), `contenus.php` (règles et aperçu), `vues.php` (écrans), `index.php` (pages), `installer.php`.
- `src/pages/gestion/` : cadre et modèle d'aperçu en Astro, transformés en PHP par `scripts/preparer-gestion.mjs`. Garder les repères `KC-…`.
- Contenus : `src/content/conseils/*.md`, `src/content/brouillons/*.md` (hors du site) et `src/content/realisations.json`.
- Demandes : `demandes.php`, appelé aussi par `public/devis.php`. Une fiche par fichier dans `~/kontaktcom-gestion/demandes/`, jamais dans le dépôt. Une fiche impossible à écrire ne doit jamais empêcher l'e-mail de partir. La durée de conservation est écrite dans `demandes.php`, `src/data/site.ts` et la page Confidentialité.
- Un champ d'article se change dans `contenus.php`, `vues.php` et `src/content.config.ts` ; un champ de réalisation, dans `contenus.php`, `vues.php` et `src/data/realisations.ts`.
- La mise en forme de `src/data/texte.ts` est reproduite dans `contenus.php` pour l'aperçu : les modifier ensemble.
- Toute donnée affichée passe par `h()`, tout envoi par `verifierJeton()`. Ne pas utiliser le code 429 : l'hébergeur le retient plus d'une minute.
