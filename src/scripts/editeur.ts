// Éditeur d'article : on écrit dans la page mise en forme, le champ « corps » garde du Markdown.
// Il ne gère que ce que proposent ses boutons. Un texte qu'il ne saurait pas rendre à l'identique s'ouvre en texte brut.
const h = (t: string) => t.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
// Un retour à la ligne s'écrit avec deux espaces, comme le veut Markdown.
const enLigne = (t: string) => h(t).replace(/ *\n/g, '<br>')
  .replace(/\[([^\]]+)\]\(([^)\s]+)\)/g, '<a href="$2">$1</a>')
  .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
  .replace(/(?<![\w*])\*([^*\n]+)\*(?![\w*])/g, '<em>$1</em>');

export function versHtml(texte: string): string {
  return texte.trim().split(/\n{2,}/).map((bloc) => {
    const l = bloc.split('\n');
    const titre = /^(#{2,3}) +(.+)$/.exec(bloc);
    if (titre) return `<h${titre[1].length}>${enLigne(titre[2])}</h${titre[1].length}>`;
    if (l.every((x) => x.startsWith('>'))) return `<blockquote>${versHtml(l.map((x) => x.replace(/^> ?/, '')).join('\n'))}</blockquote>`;
    if (l.length > 1 && l.every((x) => /^\|.*\|$/.test(x)) && /^[|\s:-]+$/.test(l[1])) {
      const cases = (x: string, c: string) => `<tr>${x.slice(1, -1).split('|').map((v) => `<${c}>${enLigne(v.trim()) || '<br>'}</${c}>`).join('')}</tr>`;
      return `<table><thead>${cases(l[0], 'th')}</thead><tbody>${l.slice(2).map((x) => cases(x, 'td')).join('')}</tbody></table>`;
    }
    for (const [genre, motif] of [['ul', /^- (.*)$/], ['ol', /^\d+\. (.*)$/]] as const) {
      if (l.every((x) => motif.test(x))) return `<${genre}>${l.map((x) => `<li>${enLigne(motif.exec(x)![1])}</li>`).join('')}</${genre}>`;
    }
    return `<p>${enLigne(bloc)}</p>`;
  }).join('');
}

const interieur = (n: Node): string => [...n.childNodes].map((e): string => {
  // Selon le navigateur, Maj + Entrée ajoute un <br> ou un vrai retour à la ligne.
  if (e.nodeType === Node.TEXT_NODE) return e.textContent!.replace(/ *\n/g, '  \n');
  if (!(e instanceof HTMLElement)) return '';
  if (e.tagName === 'BR') return '  \n';
  const t = interieur(e);
  // Les espaces restent hors des signes : « **mot **» ne serait pas compris.
  const entoure = (s: string) => t.trim() ? t.replace(/^(\s*)([\s\S]*?)(\s*)$/, `$1${s}$2${s}$3`) : t;
  if (e.tagName === 'STRONG' || e.tagName === 'B') return entoure('**');
  if (e.tagName === 'EM' || e.tagName === 'I') return entoure('*');
  if (e.tagName === 'A') return t.trim() ? `[${t}](${e.getAttribute('href') ?? ''})` : '';
  return t;
}).join('');
const ligne = (n: Node) => interieur(n).replace(/\s*\n\s*/g, ' ').trim();

export function versTexte(racine: Node): string {
  const blocs: string[] = [];
  let libre = '';
  const propre = (t: string) => t.trim().replace(/(?: *\n)+/g, '  \n');
  const poser = () => { if (libre.trim()) blocs.push(propre(libre)); libre = ''; };
  for (const e of racine.childNodes) {
    const nom = e instanceof HTMLElement ? e.tagName : '';
    if (!/^(H[1-6]|P|DIV|UL|OL|BLOCKQUOTE|TABLE)$/.test(nom)) { libre += interieur({ childNodes: [e] } as unknown as Node); continue; }
    poser();
    const el = e as HTMLElement;
    if (nom[0] === 'H') { if (ligne(el)) blocs.push(`${nom === 'H1' || nom === 'H2' ? '##' : '###'} ${ligne(el)}`); }
    else if (nom === 'UL' || nom === 'OL') {
      const points = [...el.querySelectorAll('li')].map((li) => ligne(li)).filter(Boolean);
      if (points.length) blocs.push(points.map((p, i) => (nom === 'UL' ? '- ' : `${i + 1}. `) + p).join('\n'));
    } else if (nom === 'BLOCKQUOTE') {
      const t = versTexte(el);
      if (t) blocs.push(t.split('\n').map((x) => (x ? `> ${x}` : '>')).join('\n'));
    } else if (nom === 'TABLE') {
      const r = [...(el as HTMLTableElement).rows].map((x) => `| ${[...x.cells].map((c) => ligne(c).replace(/\|/g, '/')).join(' | ')} |`);
      r.splice(1, 0, `| ${[...(el as HTMLTableElement).rows[0].cells].map(() => '---').join(' | ')} |`);
      blocs.push(r.join('\n'));
    } else if (el.querySelector(':scope > :is(p, div, ul, ol, table, blockquote, h2, h3)')) { const t = versTexte(el); if (t) blocs.push(t); }
    else if (interieur(el).trim()) blocs.push(propre(interieur(el)));
  }
  poser();
  return blocs.join('\n\n');
}

export function ouvrirEditeur(champ: HTMLTextAreaElement, annoncer: (t: string) => void) {
  const barre = document.querySelector<HTMLElement>('.outils')!;
  const barreTableau = document.querySelector<HTMLElement>('.outils-tableau')!;
  const brut = barre.querySelector<HTMLButtonElement>('[data-brut]')!;
  const fenetre = document.querySelector<HTMLDialogElement>('#lien')!;
  const zone = document.createElement('div');
  zone.className = 'editeur';
  zone.contentEditable = 'true';
  zone.setAttribute('role', 'textbox');
  zone.setAttribute('aria-multiline', 'true');
  zone.setAttribute('aria-label', 'Texte de l’article');
  zone.lang = 'fr';
  champ.after(zone);
  barre.hidden = false;
  document.execCommand('defaultParagraphSeparator', false, 'p');

  const vierge = () => zone.classList.toggle('vierge', !zone.textContent && !zone.querySelector('table, li, blockquote'));
  const sansFin = (t: string) => t.trim().replace(/ +\n/g, '\n');
  const fidele = (t: string) => { const d = document.createElement('div'); d.innerHTML = versHtml(t); return sansFin(versTexte(d)) === sansFin(t); };
  const montrer = (enBrut: boolean) => {
    if (!enBrut) zone.innerHTML = champ.value.trim() ? versHtml(champ.value) : '<p><br></p>';
    champ.hidden = !enBrut;
    zone.hidden = enBrut;
    brut.setAttribute('aria-pressed', String(enBrut));
    barre.querySelectorAll<HTMLButtonElement>('[data-outil]').forEach((b) => { b.disabled = enBrut; });
    vierge();
  };
  const ecrire = () => {
    champ.value = versTexte(zone);
    vierge();
    champ.dispatchEvent(new Event('input', { bubbles: true }));
  };
  montrer(!fidele(champ.value));
  brut.addEventListener('click', () => {
    if (!zone.hidden) return montrer(true);
    if (!fidele(champ.value)) return annoncer('Ce texte contient une mise en forme que l’éditeur ne sait pas montrer. Il reste en texte brut.');
    montrer(false);
  });
  zone.addEventListener('input', ecrire);

  /* Repères dans le texte */
  const ici = () => { const s = getSelection(); const n = s?.anchorNode; return n && zone.contains(n) ? (n instanceof Element ? n : n.parentElement) : null; };
  const bloc = () => { let e = ici(); while (e && e.parentElement !== zone) e = e.parentElement; return e as HTMLElement | null; };
  const placer = (e: Node, tout = false) => { const r = document.createRange(); r.selectNodeContents(e); if (!tout) r.collapse(false); const s = getSelection()!; s.removeAllRanges(); s.addRange(r); };
  const suivre = () => {
    const e = ici();
    if (!e) return;
    const dans = (s: string) => !!e.closest(s) && zone.contains(e.closest(s));
    for (const [outil, s] of [['titre', 'h2'], ['gras', 'strong, b'], ['liste', 'ul'], ['etapes', 'ol'], ['lien', 'a'], ['exemple', 'blockquote']]) barre.querySelector(`[data-outil="${outil}"]`)!.classList.toggle('actif', dans(s));
    barreTableau.hidden = !dans('table');
  };
  document.addEventListener('selectionchange', suivre);

  const ajouter = (html: string, choisir: string) => {
    const b = bloc();
    const modele = document.createElement('div');
    modele.innerHTML = html;
    const neufs = [...modele.children];
    // Un titre de tableau reste collé à son tableau.
    const ancre = b?.nextElementSibling?.tagName === 'TABLE' && b.textContent && b.querySelector('strong, b') ? b.nextElementSibling : b;
    if (ancre) ancre.after(...neufs); else zone.append(...neufs);
    if (ancre && !ancre.textContent && ancre.tagName === 'P') ancre.remove();
    if (!zone.lastElementChild!.matches('p')) zone.append(Object.assign(document.createElement('p'), { innerHTML: '<br>' }));
    const cible = neufs.flatMap((n) => [n, ...n.querySelectorAll('*')]).find((n) => n.matches(choisir))!;
    zone.focus();
    placer(cible, true);
    titreLien = cible instanceof HTMLAnchorElement ? cible : null;
    (cible as HTMLElement).scrollIntoView({ block: 'nearest' });
    ecrire();
  };

  let gardee: Range | null = null;
  const lien = () => {
    const s = getSelection()!;
    const actuel = ici()?.closest('a');
    if (actuel) placer(actuel, true);
    if (!s.rangeCount || (!actuel && !bloc())) { zone.focus(); placer(zone.lastElementChild ?? zone); }
    gardee = s.getRangeAt(0).cloneRange();
    const url = fenetre.querySelector('input')!;
    url.value = actuel?.getAttribute('href') ?? '';
    fenetre.returnValue = '';
    fenetre.showModal();
    url.focus();
  };
  fenetre.addEventListener('close', () => {
    if (!gardee) return;
    const s = getSelection()!;
    zone.focus();
    s.removeAllRanges();
    s.addRange(gardee);
    gardee = null;
    if (fenetre.returnValue !== 'ok') return;
    let url = fenetre.querySelector('input')!.value.trim().replace(/\s/g, '%20').replace(/\)/g, '%29');
    if (!url) document.execCommand('unlink');
    else {
      if (!/^(https?:\/\/|mailto:|\/|#)/.test(url)) url = url.includes('@') ? `mailto:${url}` : `https://${url}`;
      if (s.isCollapsed) document.execCommand('insertHTML', false, `<a href="${h(url)}">${h(url.replace(/^https?:\/\//, ''))}</a>`);
      else document.execCommand('createLink', false, url);
    }
    ecrire();
  });

  const outils: Record<string, () => void> = {
    titre: () => document.execCommand('formatBlock', false, ici()?.closest('h2') ? 'p' : 'h2'),
    gras: () => document.execCommand('bold'),
    liste: () => document.execCommand('insertUnorderedList'),
    etapes: () => document.execCommand('insertOrderedList'),
    lien,
    tableau: () => ajouter('<p><strong>Titre du tableau</strong></p><table><thead><tr><th>Question</th><th>Réponse</th></tr></thead><tbody><tr><td><strong>Première ligne</strong></td><td>Texte</td></tr><tr><td><strong>Deuxième ligne</strong></td><td>Texte</td></tr></tbody></table>', 'strong'),
    exemple: () => ajouter('<blockquote><p><strong>Exemple fictif.</strong> <span>Décrivez la situation.</span></p><p>Décrivez ce qui change.</p></blockquote>', 'span'),
    source: () => ajouter(`<p>Source : <a href="https://exemple.fr">Titre de la page</a>, nom du site, page consultée le ${new Date().toLocaleDateString('fr-FR', { day: 'numeric', month: 'long', year: 'numeric' })}.</p>`, 'a'),
  };
  // Sans quitter le texte : la sélection reste en place pendant le clic.
  for (const b of [barre, barreTableau]) b.addEventListener('mousedown', (e) => e.preventDefault());
  barre.addEventListener('click', (e) => {
    const o = (e.target as Element).closest<HTMLElement>('[data-outil]')?.dataset.outil;
    if (!o) return;
    if (!ici()) { zone.focus(); if (!ici() || !bloc()) placer(zone.lastElementChild ?? zone); }
    outils[o]();
    suivre();
  });
  barreTableau.addEventListener('click', (e) => {
    const quoi = (e.target as HTMLElement).dataset.case;
    const c = ici()?.closest<HTMLTableCellElement>('td, th');
    const t = c?.closest('table');
    if (!quoi || !c || !t) return;
    const r = c.parentElement as HTMLTableRowElement;
    if (quoi === 'ligne') {
      const n = t.tBodies[0].insertRow(c.tagName === 'TH' ? 0 : r.sectionRowIndex + 1);
      for (const _ of t.rows[0].cells) n.insertCell().innerHTML = '<br>';
      placer(n.cells[0]);
    } else if (quoi === 'colonne') {
      for (const x of t.rows) c.tagName && x.cells[c.cellIndex].after(Object.assign(document.createElement(x.parentElement!.tagName === 'THEAD' ? 'th' : 'td'), { innerHTML: '<br>' }));
    } else {
      const reste = quoi === 'moins' && c.tagName !== 'TH' && t.tBodies[0].rows.length > 1;
      const apres = reste ? r.nextElementSibling ?? r.previousElementSibling! : t.nextElementSibling ?? zone;
      (reste ? r : t).remove();
      placer(reste ? (apres as HTMLTableRowElement).cells[0] : apres);
    }
    ecrire();
  });

  zone.addEventListener('keydown', (e) => {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') { e.preventDefault(); return lien(); }
    if (e.key === 'Tab') {
      const c = ici()?.closest('td, th');
      if (!c) return;
      const cases = [...c.closest('table')!.querySelectorAll('td, th')];
      const vers = cases[cases.indexOf(c) + (e.shiftKey ? -1 : 1)];
      if (vers) { e.preventDefault(); placer(vers, true); }
    }
    if (e.key === 'Enter' && !e.shiftKey) {
      const b = bloc();
      // Dans une case, Entrée passerait à une ligne que le tableau ne sait pas garder.
      if (ici()?.closest('td, th')) return e.preventDefault();
      const p = ici()?.closest('p');
      if (b?.tagName === 'BLOCKQUOTE' && p && !p.textContent) {
        e.preventDefault();
        const n = Object.assign(document.createElement('p'), { innerHTML: '<br>' });
        b.after(n);
        p.remove();
        placer(n);
      }
    }
  });
  // Le navigateur sort du lien dès la première lettre : le titre d'une source ajoutée se tape pourtant dedans.
  let titreLien: HTMLAnchorElement | null = null;
  zone.addEventListener('beforeinput', (e) => {
    if (!titreLien || ici()?.closest('a') !== titreLien) { titreLien = null; return; }
    if (e.inputType !== 'insertText' || !e.data) return;
    e.preventDefault();
    const s = getSelection()!;
    if (!s.isCollapsed) titreLien.textContent = '';
    titreLien.append(e.data);
    titreLien.normalize();
    const t = titreLien.firstChild as Text;
    s.collapse(t, t.length);
    ecrire();
  });
  // Un texte collé arrive sans la mise en forme de son site d'origine.
  zone.addEventListener('paste', (e) => {
    e.preventDefault();
    const t = (e.clipboardData?.getData('text/plain') ?? '').replace(/\r/g, '').trim();
    if (!/\n/.test(t) || ici()?.closest('td, th')) document.execCommand('insertText', false, t.replace(/\s*\n\s*/g, ' '));
    else document.execCommand('insertHTML', false, versHtml(t.replace(/^[•·–] ?/gm, '- ').replace(/([^\n])\n(?=[^\n>|\-\d])/g, '$1\n\n')));
  });
  zone.addEventListener('drop', (e) => e.preventDefault());
  return { relire: () => montrer(!fidele(champ.value)), focus: () => { (zone.hidden ? champ : zone).focus(); } };
}
