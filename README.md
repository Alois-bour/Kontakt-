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

## Avant la mise en ligne

1. Compléter `src/data/site.ts` : informations légales et réalisations.
2. Définir `SITE_URL` dans l'environnement de construction. Sans elle, les pages sont en `noindex`, sans URL canonique ni sitemap.
3. Définir `PUBLIC_DEVIS_ENDPOINT` : une adresse HTTPS qui accepte un `POST` de formulaire, répond par un code 2xx en cas de succès et autorise le domaine du site (CORS). Elle doit aussi gérer la protection contre le spam. Sans elle, l'envoi est désactivé.
4. Lancer `npm run build`, puis `npm run verifier:publication`.
