// Chrome, déjà présent sur les machines de GitHub et sur la plupart des ordinateurs. CHROME permet d'en choisir un autre.
import { chromium } from 'playwright-core';

export const ouvrirNavigateur = (options = {}) => chromium.launch({ ...options, ...(process.env.CHROME ? { executablePath: process.env.CHROME } : { channel: 'chrome' }) });

/** Page qui relève les erreurs de JavaScript. Une erreur attendue du serveur (4xx, 502) n'en est pas une. */
export async function nouvellePage(contexte, erreurs) {
  const page = await contexte.newPage();
  page.on('pageerror', (e) => erreurs.push(`${page.url()} : ${e.message}`));
  page.on('console', (m) => { if (m.type() === 'error' && !/Failed to load resource/.test(m.text())) erreurs.push(`${page.url()} : ${m.text()}`); });
  return page;
}

export const deborde = (page) => page.evaluate(() => document.documentElement.scrollWidth - innerWidth);
