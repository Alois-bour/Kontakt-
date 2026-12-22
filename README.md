# Kontaktcom

Site vitrine construit avec Astro. Les règles du projet sont dans [CLAUDE.md](CLAUDE.md).

## Commandes

| Commande | Rôle |
| --- | --- |
| `npm ci` | Installer les dépendances |
| `npm run dev` | Développer en local |
| `npm run check` | Vérifier les types |
| `npm run build` | Construire le site dans `dist/` |
| `npm run verifier:publication` | Après la construction, signaler tout ce qui empêche la mise en ligne |

## Mise en ligne (o2switch, `https://kontaktcom.fr`)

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

   L'alias `contact@kontaktcom.fr` convient pour les deux lignes. Dans cPanel, vérifier que SPF et DKIM sont valides pour le domaine (« Email Deliverability »), sinon Gmail peut classer les demandes en courrier indésirable.

5. Envoyer une vraie demande de test depuis le site et vérifier sa réception, courrier indésirable compris.

Le formulaire est traité par `public/devis.php` (PHP 8.1 ou plus). Il ne fonctionne pas avec `npm run dev`, qui n'exécute pas PHP.
