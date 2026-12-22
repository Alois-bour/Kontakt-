import { defineConfig } from 'astro/config';
import sitemap from '@astrojs/sitemap';

export default defineConfig({
  site: 'https://kontaktcom.fr',
  trailingSlash: 'always',
  integrations: [sitemap()],
});
