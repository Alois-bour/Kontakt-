// Mise en forme des textes saisis dans l'administration : la ponctuation et la structure du site sont ajoutées ici,
// pour que la personne qui écrit n'ait rien à connaître du code.
const INSECABLE = '\u00a0';

/** Typographie française : apostrophes, guillemets, espaces insécables devant la ponctuation double et dans les nombres. */
export const ponctuer = (t: string) => t
  .replace(/(\p{L})'(?=\p{L})/gu, '$1’')
  .replace(/"([^"]+)"/g, '« $1 »').replace(/“ */g, '« ').replace(/ *”/g, ' »')
  .replace(/ +([:;!?»€])/g, `${INSECABLE}$1`)
  .replace(/« +/g, `«${INSECABLE}`)
  .replace(/(\d) (?=\d{3}(?!\d))/g, `$1${INSECABLE}`);

/** Adresse lisible, sans accent ni ponctuation. Même résultat que adresse() dans public/gestion/contenus.php. */
export const adresse = (t: string) => t.toLowerCase().replace(/œ/g, 'oe').replace(/æ/g, 'ae').normalize('NFD').replace(/[\u0300-\u036f]/g, '')
  .replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');

const sansBalise = (h: string) => h.replace(/<[^>]+>/g, '');

/** Transforme le corps d'un article et en tire le sommaire. */
export function composer(html: string) {
  const parties: [string, string][] = [];
  const corps = html
    // Seul le texte est ponctué, jamais les balises ni leurs adresses.
    .replace(/(^|>)([^<]+)/g, (_, avant: string, texte: string) => avant + ponctuer(texte))
    // Le grand titre de la page vient de la fiche : un « Titre 1 » dans le texte devient une partie.
    .replace(/<h1\b([^>]*)>([\s\S]*?)<\/h1>/g, '<h2$1>$2</h2>')
    .replace(/<h2\b[^>]*>([\s\S]*?)<\/h2>/g, (_, titre: string) => {
      const base = adresse(sansBalise(titre)) || 'partie';
      const memes = parties.filter(([id]) => id === base || id.startsWith(`${base}-`)).length;
      const id = memes ? `${base}-${memes + 1}` : base;
      parties.push([id, sansBalise(titre).trim()]);
      return `<h2 id="${id}">${titre}</h2>`;
    })
    // Une ligne en gras juste avant un tableau devient son titre.
    .replace(/<p><strong>([^<]+)<\/strong><\/p>\s*<table>/g, '<table><caption>$1</caption>')
    .replace(/<thead>[\s\S]*?<\/thead>/g, (tete) => tete.replace(/<th\b/g, '<th scope="col"'))
    // Une première case en gras nomme sa ligne.
    .replace(/<tr>\s*<td([^>]*)><strong>([^<]+)<\/strong><\/td>/g, '<tr><th scope="row"$1>$2</th>')
    // Une citation sert d'encadré, pour les exemples.
    .replace(/<blockquote>/g, '<div class="exemple">').replace(/<\/blockquote>/g, '</div>')
    .replace(new RegExp(`<p>(?=Sources?${INSECABLE}:)`, 'g'), '<p class="source">');
  return { corps, parties };
}
