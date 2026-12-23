import { defineConfig } from 'astro/config';
import sitemap from '@astrojs/sitemap';

export default defineConfig({
  site: 'https://kontaktcom.fr',
  trailingSlash: 'always',
  // Les styles voyagent avec la page : une requête bloquante de moins à la première visite.
  build: { inlineStylesheets: 'always' },
  integrations: [sitemap({ filter: (page) => !page.endsWith('/devis/confirmation/') && !page.includes('/gestion/') })],
  // La compression du CSS replie « animation-timeline » dans « animation », ce que les navigateurs refusent :
  // les animations au défilement disparaîtraient. Le serveur compresse déjà les fichiers.
  // Les petits scripts sans dépendance sont placés dans la page : le formulaire de devis ne dépend d'aucun autre fichier.
  vite: { build: { cssMinify: false, assetsInlineLimit: 8192 } },
});
