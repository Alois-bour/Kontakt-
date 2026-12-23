// Aide à la saisie dans l'administration. Tout reste utilisable sans ce script, sauf les boutons de mise en forme.
const $ = <T extends Element>(s: string, dans: ParentNode = document) => dans.querySelector<T>(s);
const form = $<HTMLFormElement>('form[data-article], form[data-fiche], form[enctype]');
const corps = $<HTMLTextAreaElement>('#corps');
let modifie = false;

/* Sauvegarde du texte en cours dans ce navigateur, jusqu'à l'enregistrement. */
const cle = form?.dataset.article ? `kc-gestion-${form.dataset.article}` : '';
const lireChamps = () => JSON.stringify([...new FormData(form!)].filter(([n]) => n !== 'jeton' && n !== 'version'));
const enregistre = $<HTMLElement>('[data-enregistre]')?.dataset.enregistre;
if (enregistre) localStorage.removeItem(`kc-gestion-${enregistre}`);
if (form) {
  const depart = lireChamps();
  const sauve = cle && localStorage.getItem(cle);
  if (sauve && sauve !== depart) {
    const avis = document.createElement('p');
    avis.className = 'avis';
    avis.setAttribute('role', 'status');
    avis.append('Un texte non enregistré a été gardé dans ce navigateur. ');
    for (const [nom, agir] of [['Le reprendre', () => {
      for (const [n, v] of JSON.parse(sauve) as [string, string][]) {
        const c = form.elements.namedItem(n);
        if (c instanceof HTMLInputElement || c instanceof HTMLTextAreaElement || c instanceof HTMLSelectElement) c.value = v;
      }
      modifie = true;
    }], ['L’oublier', () => localStorage.removeItem(cle)]] as const) {
      const b = document.createElement('button');
      b.type = 'button';
      b.className = 'simple';
      b.style.marginRight = '1rem';
      b.textContent = nom;
      b.addEventListener('click', () => { agir(); avis.remove(); });
      avis.append(b);
    }
    form.before(avis);
  }
  form.addEventListener('input', () => {
    modifie = true;
    if (cle) localStorage.setItem(cle, lireChamps());
  });
  if ($('.alerte')) modifie = true;
  addEventListener('beforeunload', (e) => { if (modifie) e.preventDefault(); });
  form.addEventListener('submit', (e) => {
    const b = e.submitter as HTMLButtonElement | null;
    if (b && 'apercu' in b.dataset) return $<HTMLDialogElement>('dialog')!.showModal();
    if (b?.closest('details') && !confirm(`${b.textContent} ?`)) return e.preventDefault();
    modifie = false;
    // Un double clic n'enregistre pas deux fois.
    setTimeout(() => form.querySelectorAll('button').forEach((x) => { x.disabled = true; }));
  });
  addEventListener('pageshow', (e) => { if (e.persisted) form.querySelectorAll('button').forEach((x) => { x.disabled = false; }); });
  // Garde la session ouverte pendant une longue rédaction.
  setInterval(() => { if (modifie) fetch('/gestion/?page=etat').catch(() => {}); }, 15 * 60_000);
}
$('[data-fermer]')?.addEventListener('click', () => $<HTMLDialogElement>('dialog')!.close());

/* L'adresse suit le titre jusqu'à ce qu'on la modifie. */
const titre = $<HTMLInputElement>('#titre');
const nom = $<HTMLInputElement>('#nom');
if (titre && nom && form?.dataset.article === 'nouveau') {
  let suivre = nom.value === '';
  nom.addEventListener('input', () => { suivre = nom.value === ''; });
  titre.addEventListener('input', () => {
    if (suivre) nom.value = titre.value.replace(/œ/gi, 'oe').normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().replace(/[^a-z0-9]+/g, '-').slice(0, 80).replace(/^-|-$/g, '');
  });
}

/* Mise en forme du texte */
if (corps) {
  const barre = $<HTMLElement>('.outils')!;
  barre.hidden = false;
  const inserer = (texte: string, debut: number, fin: number, de = 0, a = texte.length) => {
    corps.focus();
    corps.setSelectionRange(debut, fin);
    // Déconseillée, mais seule façon de garder l'annulation du navigateur (Ctrl + Z). Sinon, on écrit sans elle.
    if (!document.execCommand('insertText', false, texte)) {
      corps.setRangeText(texte, debut, fin, 'end');
      corps.dispatchEvent(new Event('input', { bubbles: true }));
    }
    corps.setSelectionRange(debut + de, debut + a);
  };
  const bloc = (texte: string, choisir: string) => {
    const v = corps.value;
    // Après le paragraphe ou le tableau en cours, jamais au milieu.
    const finDuBloc = (d: number) => { const f = v.indexOf('\n\n', d); return f < 0 ? v.length : f; };
    let ici = finDuBloc(corps.selectionEnd);
    if (v.startsWith('|', ici + 2) && v.slice(v.lastIndexOf('\n', ici - 1) + 1, ici).startsWith('**')) ici = finDuBloc(ici + 2);
    const avant = v.slice(0, ici).trim() ? '\n\n' : '';
    const apres = v.slice(ici).trim() && !v.slice(ici).startsWith('\n\n') ? '\n\n' : '';
    const de = avant.length + texte.indexOf(choisir);
    inserer(avant + texte + apres, ici, ici, de, de + choisir.length);
  };
  const lignes = (prefixe: (i: number) => string) => {
    const v = corps.value;
    const debut = v.lastIndexOf('\n', corps.selectionStart - 1) + 1;
    const f = v.indexOf('\n', corps.selectionEnd);
    const fin = f < 0 ? v.length : f;
    const texte = v.slice(debut, fin).split('\n').filter((l) => l.trim() || debut === fin).map((l, i) => prefixe(i) + l.replace(/^(#+|[-*]|\d+\.) +/, '')).join('\n');
    inserer(texte, debut, fin, texte.length);
  };
  const outils: Record<string, () => void> = {
    titre: () => lignes(() => '## '),
    liste: () => lignes(() => '- '),
    etapes: () => lignes((i) => `${i + 1}. `),
    gras: () => {
      const { selectionStart: d, selectionEnd: f, value } = corps;
      const t = value.slice(d, f) || 'texte';
      inserer(`**${t}**`, d, f, 2, 2 + t.length);
    },
    lien: () => {
      const { selectionStart: d, selectionEnd: f, value } = corps;
      const t = value.slice(d, f) || 'texte du lien';
      inserer(`[${t}](https://)`, d, f, t.length + 3, t.length + 11);
    },
    tableau: () => bloc('**Titre du tableau**\n\n| Question | Réponse |\n| --- | --- |\n| **Première ligne** | Texte |\n| **Deuxième ligne** | Texte |', 'Titre du tableau'),
    exemple: () => bloc('> **Exemple fictif.** Décrivez la situation.\n>\n> Décrivez ce qui change.', 'Décrivez la situation.'),
    source: () => bloc('Source : [Titre de la page](https://), nom du site, page consultée le ', 'Titre de la page'),
  };
  barre.addEventListener('click', (e) => outils[(e.target as HTMLElement).dataset.outil ?? '']?.());
}

/* Images choisies */
document.querySelectorAll<HTMLInputElement>('input[type="file"]').forEach((c) => c.addEventListener('change', () => {
  const f = c.files?.[0];
  if (!f) return;
  const image = c.parentElement!.querySelector<HTMLImageElement>('.actuelle') ?? document.createElement('img');
  image.className = 'actuelle';
  image.alt = 'Image choisie';
  image.src = URL.createObjectURL(f);
  c.before(image);
}));

/* Suivi de la mise en ligne, demandé après l'affichage de la page */
const etat = $<HTMLElement>('[data-etat]');
if (etat) {
  const suivre = async () => {
    const r: { etat: string; html?: string } = await fetch('/gestion/?page=etat').then((x) => x.json()).catch(() => ({ etat: 'encours' }));
    if (r.etat === 'deconnecte') return location.reload();
    if (r.html && r.html !== etat.innerHTML) etat.innerHTML = r.html;
    if (r.etat === 'encours') setTimeout(suivre, 30_000);
  };
  suivre();
}

/* Un envoi peut prendre quelques secondes : le bouton le dit. */
document.addEventListener('submit', (e) => {
  const b = e.submitter as HTMLButtonElement | null;
  if (e.defaultPrevented || !b || b.formTarget || !b.closest('main')) return;
  b.textContent = b.closest('.entree') ? 'Connexion…' : 'Enregistrement, ne fermez pas la page…';
});
