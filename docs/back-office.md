# L'administration du site

Adresse : <https://kontaktcom.fr/gestion/>. Elle est installée sur le serveur o2switch et sert à suivre les **demandes de devis** et à gérer les **articles** et les **réalisations**. Les autres pages, le menu, le formulaire et les kits se modifient dans le code.

## S'en servir

**L'accueil.** Il montre ce qu'il faut faire aujourd'hui, puis vos chiffres des douze derniers mois : devis en attente, montant gagné, part de devis gagnés, délai de réponse. Sous dix demandes décidées, l'accueil montre les nombres et non un pourcentage. Le délai est la médiane, entre l'arrivée d'une demande du site et son passage « En discussion ». Une fiche effacée sort des chiffres.

**Les visites.** Une fois Matomo relié, l'accueil montre les totaux des douze derniers mois : visites, ouvertures de la page Devis, demandes envoyées, provenances et pages les plus vues. Ils sont relus chaque heure. Une visite n'est jamais reliée à une demande, comme l'annonce la page Confidentialité.

**Répondre avec un modèle.** « Répondre » propose un message vide et vos modèles. Ils se modifient dans « Réglages », où vous choisissez aussi d'ouvrir les réponses dans Gmail. Relisez avant d'envoyer.

**L'e-mail du matin.** Du lundi au vendredi vers 8 h, la liste des réponses et des relances à faire, seulement s'il y en a. Il s'active avec la commande affichée dans « Réglages ». Pour l'essayer : `php ~/public_html/gestion/matin.php essai`. Pour l'arrêter : `t=$(crontab -l) && echo "$t" | grep -v gestion/matin.php | crontab -`.

**Les notifications.** Dans « Réglages », « Activer sur cet appareil ». Sur iPhone et iPad, installez d'abord l'application sur l'écran d'accueil et ouvrez-la depuis son icône. Une notification arrive à chaque demande envoyée depuis le site, sans le nom du client, et le matin si l'e-mail du matin est actif. Désactivez dans la même liste un appareil perdu ou vendu.

**Ajouter une demande.** « Ajouter » enregistre une demande reçue par téléphone, par recommandation ou lors d'une rencontre.

**Suivre une demande.** Chaque demande envoyée depuis le site arrive par e-mail, comme avant, et apparaît dans le tableau. Passez-la « En discussion » dès que vous avez répondu. Notez le montant du devis, visible par vous seul, et la raison si elle est perdue. Glissez sa carte d'une colonne à l'autre, ou ouvrez-la : la fiche s'affiche à côté et tout s'y enregistre automatiquement. « Relancer » pose une date en un clic ; ce jour-là, la carte passe en tête et compte dans la pastille du menu. « Gmail » cherche la référence de la demande dans votre boîte. La flèche en haut exporte toutes les fiches pour Excel.

**Garder le « Dernier contact » à jour.** Il est dans « Historique et conservation ». La fiche s'efface trois ans après cette date, comme l'annonce la page Confidentialité. Si un client demande l'effacement de ses données, effacez sa fiche et ses e-mails, ainsi que les exports Excel que vous avez gardés.

**Écrire un article.** « Écrire », puis tapez directement dans la page. La barre ajoute les parties, listes, liens, tableaux, exemples et sources ; le sommaire, les espaces et les guillemets français se font tout seuls. À droite, « Avant de publier » liste ce qui manque. « Garder en brouillon » conserve l'article ici, même incomplet. « Publier » le met en ligne en 5 à 10 minutes. L'adresse de la page ne change plus après la création. Les images dans le texte ne sont pas prévues.

**Retirer un article.** En bas des réglages, « Retirer du site » : il redevient un brouillon. Si une autre page du site y mène encore, l'administration refuse et la nomme.

**Ajouter un client.** « Réalisations », puis « Ajouter un client ». Choisissez d'abord le type : il décide où le projet apparaît. Un site internet ou une vente en ligne est présenté en grand. Une application est présentée en grand sur la page Réalisations si elle a une capture, sinon en une ligne ; elle tient en une ligne sur les pages PME et Logiciels métier, avec les images de la première qui en a. Un projet « Autre » tient en une ligne sur la page Réalisations. Changer de type ne supprime rien.

**Masquer un projet ou la page.** Dans une fiche, « Afficher sur le site » met un projet de côté sans l'effacer. En haut de la liste, « Afficher la page Réalisations » retire la page du menu, des liens et de Google ; son adresse fonctionne toujours et les aperçus des autres pages mènent au site de chaque client. Il reste toujours au moins un site affiché.

**Images et ordre.** Le rendu sur le site s'affiche pendant la saisie. Les images font 8 Mo au plus. Glissez une carte ou utilisez les flèches pour changer l'ordre. N'écrivez que des faits confirmés.

**Suivre la mise en ligne.** L'état s'affiche en bas du menu. Si une publication est refusée, le site en ligne ne change pas.

**Raccourcis.** `/` cherche (nom, mot, date, montant, état), `Entrée` ouvre le seul résultat, `Échap` ferme la fiche, `Ctrl + B` met en gras, `Ctrl + K` ajoute un lien, `Ctrl + S` garde le brouillon.

Un article non enregistré est gardé dans le navigateur et proposé à la visite suivante : à éviter sur un ordinateur partagé.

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

### 3. Relier Matomo

Utilisez un compte Matomo qui peut seulement voir les statistiques, jamais le compte administrateur.

1. Dans Matomo : **Administration**, **Système**, **Utilisateurs**. Invitez un utilisateur, par exemple `application`, avec une autre adresse e-mail que la vôtre. Matomo lui donne seulement le droit de lire. Acceptez l'invitation reçue par e-mail.
2. Connectez-vous à Matomo avec ce compte : **Administration**, **Personnel**, **Sécurité**, puis créez un jeton d'authentification.
3. Collez le jeton dans « Réglages » de l'administration, « Relier Matomo ».

### Où sont les secrets

À côté du dossier public, jamais dedans ni dans le dépôt : `~/kontaktcom-gestion.php` (réglages, mot de passe haché) et `~/kontaktcom-gestion/` (fiches des demandes, réglages dont la clé Matomo, sessions, essais de connexion, copies de lecture). Cinq mots de passe faux bloquent l'accès un quart d'heure. Si des essais arrivent de partout, seuls passent encore un appareil déjà connecté ou un code de téléphone juste. La session se ferme après quatre heures sans activité.

**En cas de doute**, supprimez la clé dans GitHub : plus rien ne peut être modifié. `rm ~/kontaktcom-gestion.php` ferme l'administration.

## Pour qui modifie le code

- `public/gestion/` : `acces.php` (connexion), `depot.php` (échanges avec GitHub), `contenus.php` (règles et aperçu), `vues.php` (écrans), `index.php` (pages), `installer.php`.
- `src/styles/gestion.css` (habillage), `src/scripts/gestion.ts` (comportement) et `src/scripts/editeur.ts` (éditeur, qui garde du Markdown). Un article que l'éditeur ne saurait pas rendre à l'identique s'ouvre en texte brut.
- Le tableau des demandes se met à jour en relisant la page rendue par PHP : garder les repères `.tableau`, `.volet`, `[data-fiche]` et `.sauvegarde`.
- `src/pages/gestion/` : cadre et modèle d'aperçu en Astro, transformés en PHP par `scripts/preparer-gestion.mjs`. Garder les repères `KC-…`.
- Contenus : `src/content/conseils/*.md`, `src/content/brouillons/*.md` (hors du site), `src/content/realisations.json` et `src/content/affichage.json` (page Réalisations affichée ou non).
- Demandes : `demandes.php`, appelé aussi par `public/devis.php`. Les calculs de l'accueil sont dans `statistiquesDemandes()`. Une fiche par fichier dans `~/kontaktcom-gestion/demandes/`, jamais dans le dépôt. Une fiche impossible à écrire ne doit jamais empêcher l'e-mail de partir. La durée de conservation est écrite dans `demandes.php`, `src/data/site.ts` et la page Confidentialité.
- `visites.php` interroge l'API de Matomo en une requête, clé dans le corps. `preferences.php` garde les modèles et les réglages. `matin.php` ne se lance qu'en ligne de commande. `emails-devis.php` contient l'envoi d'e-mail, partagé avec `devis.php`.
- `notifications.php` chiffre et envoie les notifications (Web Push) ; `service.js` les affiche. La clé du site et les appareils sont dans `~/kontaktcom-gestion/notifications.json` : sans ce fichier, chaque appareil doit s'inscrire de nouveau. L'envoi se fait après la réponse au client et ne peut pas bloquer une demande.
- Un champ d'article se change dans `contenus.php`, `vues.php` et `src/content.config.ts` ; un champ de réalisation, dans `contenus.php`, `vues.php` et `src/data/realisations.ts`.
- Les règles des liens internes sont les mêmes dans `scripts/verifier-publication.mjs` et `liensAbsents()` : sinon un article accepté ici bloque les publications suivantes.
- La mise en forme de `src/data/texte.ts` est reproduite dans `contenus.php` pour l'aperçu : les modifier ensemble.
- Toute donnée affichée passe par `h()`, tout envoi par `verifierJeton()`. Ne pas utiliser le code 429 : l'hébergeur le retient plus d'une minute.
