# Kontaktcom

Site vitrine construit avec Astro. Les règles du projet sont dans [CLAUDE.md](CLAUDE.md).

## Identité visuelle

- [Charte graphique](docs/charte-graphique.md) pour le logo, les couleurs et les univers.
- [Design system](docs/design-system.md) pour les composants, les animations et les contrôles.
- [Variables CSS](src/styles/tokens.css) pour les valeurs appliquées au site.

## Commandes

| Commande | Rôle |
| --- | --- |
| `npm ci` | Installer les dépendances |
| `npm run dev` | Développer en local |
| `npm run check` | Vérifier les types |
| `npm run build` | Construire le site dans `dist/` |
| `npm run verifier:publication` | Après la construction, signaler tout ce qui empêche la mise en ligne |

## Mise en ligne automatique

Tout ce qui arrive sur `main` est publié sur `https://kontaktcom.fr` :

1. GitHub contrôle les types, construit le site et vérifie qu'aucune information ne manque (`.github/workflows/publier.yml`). En cas d'échec, le site en ligne ne change pas.
2. Le site construit est déposé dans la branche `production`. Ne pas la modifier à la main.
3. Toutes les 5 minutes, l'hébergement o2switch installe la nouvelle version avec sa copie de `scripts/deployer.sh`.

GitHub n'a aucun accès au serveur. Les modifications passent d'abord par la branche `dev` et `https://dev.kontaktcom.fr` : [fonctionnement et installation du site de dev](docs/site-de-dev.md).

Dans le terminal du serveur :

```bash
~/kontaktcom-deploiement/deployer.sh          # installer tout de suite la dernière version
~/kontaktcom-deploiement/deployer.sh retour   # remettre la version précédente
tail ~/kontaktcom-deploiement/journal.txt     # voir les dernières installations
```

Après un `retour`, la version écartée n'est pas réinstallée. La prochaine publication reprend normalement. Si `scripts/deployer.sh` change dans le dépôt, il faut recopier le fichier sur le serveur :

```bash
cd ~/kontaktcom-deploiement && rm -rf copie && git clone -q --depth 1 github-kontaktcom:Alois-bour/Kontakt-.git copie && install -m 700 copie/scripts/deployer.sh deployer.sh; rm -rf copie
```

Le journal signale une connexion à GitHub qui échoue ou une installation bloquée. Pour voir ce qui la bloque : `ps -ef | grep -v grep | grep -E 'deployer|kontaktcom'`.

### Première installation sur le serveur

Le dépôt est privé : le serveur le lit avec une clé en lecture seule.

1. Créer la clé, dans le terminal du serveur :

   ```bash
   mkdir -p ~/kontaktcom-deploiement ~/.ssh && chmod 700 ~/.ssh && cd ~/kontaktcom-deploiement
   ssh-keygen -t ed25519 -N '' -C 'o2switch kontaktcom' -f cle_github
   cat >> ~/.ssh/config <<'FIN'

   Host github-kontaktcom
     HostName github.com
     User git
     IdentityFile ~/kontaktcom-deploiement/cle_github
     IdentitiesOnly yes
     StrictHostKeyChecking accept-new
   FIN
   chmod 600 ~/.ssh/config && cat cle_github.pub
   ```

2. Dans GitHub, **Settings > Deploy keys**, ajouter la ligne affichée, sans « Allow write access ». Le fichier `cle_github` reste sur le serveur.
3. Installer le script et le lancer toutes les 5 minutes :

   ```bash
   cd ~/kontaktcom-deploiement
   git clone -q --depth 1 github-kontaktcom:Alois-bour/Kontakt-.git copie
   cp copie/scripts/deployer.sh . && rm -rf copie
   chmod 700 deployer.sh && ./deployer.sh
   t=$(crontab -l) && { echo "$t" | grep -v kontaktcom-deploiement; echo '*/5 * * * * $HOME/kontaktcom-deploiement/deployer.sh >> $HOME/kontaktcom-deploiement/journal.txt 2>&1'; } | crontab -
   crontab -l
   ```

   La dernière commande doit afficher la ligne de `deployer.sh` et les tâches déjà présentes. Si le crontab ne peut pas être lu, rien n'est modifié. Seulement si le message est `no crontab for …` (aucune tâche sur ce compte), lancer `crontab /dev/null`, puis reprendre les deux dernières lignes.

## Mise en ligne à la main et réglage du formulaire

1. Compléter les informations légales dans `src/data/site.ts`.
2. Lancer `npm run build`, puis `npm run verifier:publication` : aucune erreur ne doit rester.
3. Sauvegarder le site actuel, s'il existe, puis envoyer le contenu de `dist/` dans le dossier public du domaine, fichier caché `.htaccess` compris.
4. Créer le fichier de réglages `kontaktcom-devis.php` **à côté** du dossier public, pas dedans (par exemple `/home/compte/kontaktcom-devis.php` si le site est dans `/home/compte/public_html`) :

   ```php
   <?php
   return [
       'destinataire' => 'adresse qui reçoit les demandes',
       'expediteur' => 'adresse existante en @kontaktcom.fr',
   ];
   ```

   L'alias `contact@kontaktcom.fr` convient pour les deux lignes. Dans cPanel, vérifier que SPF et DKIM sont valides pour le domaine (« Email Deliverability »), sinon Gmail peut classer les demandes en courrier indésirable. Les e-mails partent par les relais d'o2switch : le SPF du domaine doit contenir `include:spf.jabatus.fr`.

5. Envoyer une vraie demande de test depuis le site et vérifier sa réception, courrier indésirable compris.

Le formulaire se remplit en trois étapes (projet, besoin, coordonnées), ou en une seule page sans JavaScript. Son script est placé dans la page et ne dépend d'aucun autre fichier. Les champs envoyés sont les mêmes dans les deux cas.

Si l'administration est installée, chaque demande acceptée crée aussi une fiche de suivi sur le serveur, hors du dossier public ([détails](docs/back-office.md)).

Contre les robots, sans captcha : champ piège, refus des envois venus d'un autre site ou partis en moins de 3 secondes, et une limite par heure : 5 demandes et 3 accusés de réception par visiteur, 60 et 30 en tout. Le visiteur est reconnu par une empreinte de son adresse IP, dont la clé change chaque heure (page Confidentialité à garder d'accord avec `devis.php`). Une demande envoyée sans JavaScript arrive avec la ligne « À vérifier ».

Le formulaire est traité par `public/devis.php` (PHP 8.1 ou plus). Il ne fonctionne pas avec `npm run dev`, qui n'exécute pas PHP.

Après acceptation du premier e-mail par le serveur de messagerie, le client reçoit un lien de redirection à usage unique, valable cinq minutes. Le dossier temporaire PHP contient uniquement la référence de la demande, supprimée à la lecture ou nettoyée lors d’un prochain envoi après expiration. En cas d’indisponibilité de ce dossier, le formulaire confirme directement l’envoi. Les deux modèles de `public/emails-devis.php` reprennent la référence dans leur objet et leurs versions texte et HTML. L’accusé client reste soumis à la limite horaire.

La compilation remplace la maquette Astro de confirmation par `devis/confirmation/index.php`. En installation manuelle, supprimer l’ancien `devis/confirmation/index.html`. Pour tester la redirection, servir `dist/` avec PHP et une messagerie de test. L’accès direct, un rechargement ou un reçu expiré doivent ramener à `/devis/`.

## Tests automatiques

`npm run build`, puis `npm test` (une vingtaine de secondes). Il faut PHP et Chrome ; `CHROME=/chemin/chrome npm test` en choisit un autre. Les essais travaillent sur une copie du site construit, avec un faux envoi d'e-mails et un faux GitHub : rien n'est envoyé ni enregistré.

- `tests/devis.test.mjs` : envoi, e-mails, refus des robots, limites par heure ;
- `tests/gestion.test.mjs` : connexion, articles, réalisations, demandes ;
- `tests/affichage.test.mjs` : site construit avec la page Réalisations masquée ;
- `tests/deploiement.test.mjs` : installation du site en ligne et du site de dev, protection par mot de passe ;
- `tests/parcours.test.mjs` : devis de bout en bout et chaque page, de 320 à 1440 px.

Ils tournent sur chaque pull request et à chaque fusion. Un échec bloque la publication : le site en ligne ne change pas. Ils ne tournent pas pour un enregistrement de l'administration, qui ne change qu'un contenu. Un essai ne doit jamais dépendre d'un article ou d'un client précis.

`playwright-core` pilote Chrome pour ces essais. C'est une dépendance de développement : rien n'arrive sur le site.

## Articles et réalisations

Ils se modifient dans l'administration du site, `https://kontaktcom.fr/gestion/`, sans toucher au code : [mode d'emploi et installation](docs/back-office.md). Chaque enregistrement arrive sur `main` et suit la publication automatique décrite plus haut.

## Mesure des visites (Matomo)

Matomo est installé sur l'hébergement, dans le dossier `matomo` du domaine : `https://kontaktcom.fr/matomo/`. La publication du site ne touche pas à ce dossier. `src/components/Mesure.astro` envoie les pages vues au site numéro 1 ; le refus se trouve sur la page Confidentialité.

La mesure se passe du consentement des visiteurs seulement si Matomo suit les règles de la CNIL :

1. Dans Matomo, ouvrir **Administration > Vie privée > Conformité**, choisir **Tous les sites web**, cliquer sur **Enforce All Settings**, puis enregistrer.
2. Ne pas activer les cartes de chaleur, l'enregistrement des sessions, le suivi des publicités, ni un autre outil de mesure.
3. Garder Matomo à jour.

Toute modification de ces réglages doit être reportée sur la page Confidentialité. Les demandes de devis se lisent dans les pages vues : `/devis/confirmation/` s'affiche après chaque envoi réussi.
