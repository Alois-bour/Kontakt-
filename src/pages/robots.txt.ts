import type { APIRoute } from 'astro';

// Sans SITE_URL, les pages portent déjà « noindex » ; elles doivent rester lisibles pour que la consigne soit vue.
export const GET: APIRoute = ({ site }) =>
  new Response(
    ['User-agent: *', 'Allow: /', ...(site ? ['', `Sitemap: ${new URL('/sitemap-index.xml', site).href}`] : []), ''].join('\n'),
    { headers: { 'Content-Type': 'text/plain; charset=utf-8' } },
  );
