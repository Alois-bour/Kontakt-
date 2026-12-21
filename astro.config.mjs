import { defineConfig } from 'astro/config';
import sitemap from '@astrojs/sitemap';

// Adresse publique du site, à définir chez l'hébergeur (ex. SITE_URL=https://…).
// Sans elle, le site est construit en mode aperçu : non indexable, sans URL canonique ni sitemap.
const site = process.env.SITE_URL || undefined;

export default defineConfig({
  site,
  trailingSlash: 'always',
  integrations: site ? [sitemap()] : [],
});
