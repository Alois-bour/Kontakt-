// Comportement de l'application d'administration.
import { ouvrirEditeur } from './editeur';

const $ = <T extends Element = HTMLElement>(s: string, dans: ParentNode = document) => dans.querySelector<T>(s);
const $$ = <T extends Element = HTMLElement>(s: string, dans: ParentNode = document) => [...dans.querySelectorAll<T>(s)];

/* Annonces en bas de l'écran */
const annonces = $('.annonces');
const partir = (a: HTMLElement, apres = 6000) => setTimeout(() => {
  if (a.matches(':hover, :focus-within')) return void partir(a, 2000);
  a.classList.add('part');
  setTimeout(() => a.remove(), 300);
}, apres);
/** Avec « rester », l'annonce attend une réponse : elle ne disparaît pas toute seule. */
function annoncer(texte: string, gestes: [string, () => void][] = [], rester = false) {
  const a = document.createElement('p');
  a.className = 'avis';
  a.append(texte);
  for (const geste of gestes) {
    const b = document.createElement('button');
    b.type = 'button';
    b.textContent = geste[0];
    b.addEventListener('click', () => { a.remove(); geste[1](); });
    a.append(b);
  }
  annonces?.replaceChildren(a);
  if (!rester) partir(a, gestes.length ? 9000 : 5000);
  return a;
}
const recu = $('.avis');
if (recu) partir(recu);

/* Recherche instantanée : « / » y mène */
const recherche = $<HTMLInputElement>('#recherche');
const sansAccent = (t: string) => t.normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[\u00a0\u202f]/g, ' ').replace(/’/g, "'").toLowerCase();
/** Surligne les mots trouvés, sans toucher au contenu de la page. */
const surligner = (elements: HTMLElement[], mots: string[]) => {
  if (!('highlights' in CSS)) return;
  CSS.highlights.delete('trouve');
  const zones: Range[] = [];
  for (const e of mots.length ? elements : []) {
    const marche = document.createTreeWalker(e, NodeFilter.SHOW_TEXT);
    for (let n = marche.nextNode(); n; n = marche.nextNode()) {
      // Lettre par lettre : la position reste juste même quand un accent disparaît.
      const lettres = [...n.textContent!].map(sansAccent);
      const place: number[] = [];
      lettres.forEach((l, i) => { for (const _ of l) place.push(i); });
      const texte = lettres.join('');
      for (const m of mots) {
        for (let p = texte.indexOf(m); p >= 0; p = texte.indexOf(m, p + m.length)) {
          const z = new Range();
          z.setStart(n, place[p]);
          z.setEnd(n, place[p + m.length - 1] + 1);
          zones.push(z);
        }
      }
    }
  }
  if (zones.length) CSS.highlights.set('trouve', new Highlight(...zones));
};
const filtrer = () => {
  if (!recherche) return;
  const demande = recherche.value.trim();
  const mots = sansAccent(demande).split(/\s+/).filter(Boolean);
  const tous = $$('[data-texte]');
  for (const e of tous) { const t = sansAccent(e.dataset.texte!); e.hidden = !mots.every((m) => t.includes(m)); }
  const vus = tous.filter((e) => !e.hidden);
  for (const g of $$('.groupe')) g.hidden = !$('li:not([hidden])', g);
  for (const c of $$('.colonne')) {
    const n = $('.n', c)!;
    const v = $$('.carte:not([hidden])', c).length;
    n.textContent = mots.length ? `${v} sur ${n.dataset.n}` : n.dataset.n!;
  }
  $('.tableau')?.classList.toggle('filtre', mots.length > 0);
  $('#resume')!.hidden = mots.length > 0;
  const r = $('#resultat')!;
  r.hidden = !mots.length;
  const phrase = vus.length ? `${vus.length} ${vus.length > 1 ? 'résultats' : 'résultat'} pour « ${demande} ».` : `Aucun résultat pour « ${demande} ».`;
  if (mots.length && r.firstChild?.textContent !== phrase) {
    const b = Object.assign(document.createElement('button'), { type: 'button', className: 'effacer', textContent: 'Effacer la recherche' });
    b.addEventListener('click', () => { recherche.value = ''; filtrer(); recherche.focus(); });
    r.replaceChildren(phrase, ' ', b);
  }
  surligner(vus, mots);
};
recherche?.addEventListener('input', () => {
  filtrer();
  // Sur téléphone, le premier résultat peut se trouver dans une colonne hors de l'écran.
  const t = $('.tableau');
  const c = $('.carte:not([hidden])')?.closest<HTMLElement>('.colonne');
  if (t && c && recherche.value.trim()) t.scrollTo({ left: c.offsetLeft - t.offsetLeft - 16 });
});
recherche?.addEventListener('keydown', (e) => {
  if (e.key === 'Escape' && recherche.value) { e.stopPropagation(); recherche.value = ''; filtrer(); }
  // Un seul résultat : Entrée l'ouvre.
  if (e.key === 'Enter' && recherche.value.trim()) { const v = $$('[data-texte]:not([hidden]) a'); if ($$('[data-texte]:not([hidden])').length === 1) v[0]?.click(); }
});
addEventListener('keydown', (e) => {
  if (e.key === '/' && recherche && !(e.target as Element).matches('input, textarea, select, [contenteditable]')) { e.preventDefault(); recherche.focus(); }
});

/* Copier une adresse ou une commande ; fermer le menu « Répondre » quand on clique ailleurs */
document.addEventListener('click', (e) => {
  const c = (e.target as Element).closest<HTMLElement>('[data-copier]');
  if (c) navigator.clipboard?.writeText(c.dataset.copier!).then(() => annoncer('C’est copié.'), () => annoncer('La copie n’a pas marché. Sélectionnez le texte à la main.'));
  const menu = $('.repondre[open]');
  if (menu && !menu.contains(e.target as Node)) menu.removeAttribute('open');
});

/* Notifications : chaque appareil s'inscrit lui-même dans les réglages */
const idAppareil = async (adresse: string) => [...new Uint8Array(await crypto.subtle.digest('SHA-256', new TextEncoder().encode(adresse)))].map((o) => o.toString(16).padStart(2, '0')).join('').slice(0, 16);
const service = 'serviceWorker' in navigator && 'PushManager' in window && 'Notification' in window ? navigator.serviceWorker.register('/gestion/service.js', { scope: '/gestion/' }).catch(() => null) : null;
// Une notification touchée pendant que l'application est ouverte.
navigator.serviceWorker?.addEventListener('message', (e: MessageEvent<{ ouvrir?: string }>) => { if (e.data.ouvrir) location.assign(e.data.ouvrir); });
// Pastille sur l'icône de l'application : le même nombre que dans le menu.
const attente = $('#attente');
if (attente && 'setAppBadge' in navigator) navigator.setAppBadge(attente.hidden ? 0 : parseInt(attente.textContent!, 10)).catch(() => {});
const inscription = $<HTMLFormElement>('[data-notifications]');
const nomAppareil = () => {
  const a = navigator.userAgent;
  const quoi = /iPhone/.test(a) ? 'iPhone' : /iPad/.test(a) || (/Macintosh/.test(a) && navigator.maxTouchPoints > 1) ? 'iPad' : /Android/.test(a) ? 'Android' : /Mac/.test(a) ? 'Mac' : /Windows/.test(a) ? 'Windows' : 'Ordinateur';
  return `${quoi}, ${/Edg\//.test(a) ? 'Edge' : /Firefox\//.test(a) ? 'Firefox' : /Chrome\//.test(a) ? 'Chrome' : 'Safari'}`;
};
if (inscription) {
  const info = $('[data-info]', inscription)!;
  const b = $<HTMLButtonElement>('button', inscription)!;
  const dire = (t: string, bouton = false) => { info.textContent = t; info.hidden = !t; b.hidden = !bouton; };
  const preparer = async () => {
    const mobileApple = /iPhone|iPad/.test(navigator.userAgent) || (/Macintosh/.test(navigator.userAgent) && navigator.maxTouchPoints > 1);
    const installee = matchMedia('(display-mode: standalone)').matches || (navigator as { standalone?: boolean }).standalone;
    if (mobileApple && !installee) return dire('Sur iPhone et iPad, installez d’abord l’application sur l’écran d’accueil (voir plus bas), ouvrez-la depuis son icône, puis revenez ici.');
    const s = await service;
    if (!s) return dire('Ce navigateur ne propose pas les notifications.');
    if (Notification.permission === 'denied') return dire('Les notifications de Kontaktcom sont bloquées dans les réglages de cet appareil. Autorisez-les, puis rouvrez cette page.');
    const actuelle = await s.pushManager.getSubscription();
    const ligne = actuelle && $(`[data-appareil="${await idAppareil(actuelle.endpoint)}"]`);
    if (ligne) { $('span', ligne)!.append(', cet appareil'); return dire(''); }
    dire('', true);
  };
  preparer();
  b.addEventListener('click', async () => {
    b.disabled = true;
    try {
      // Le navigateur pose la question lui-même.
      if (await Notification.requestPermission() !== 'granted') { b.disabled = false; return void preparer(); }
      const s = (await service)!;
      await navigator.serviceWorker.ready;
      const cle = Uint8Array.from(atob(inscription.dataset.cle!.replace(/-/g, '+').replace(/_/g, '/')), (x) => x.charCodeAt(0));
      const a = await s.pushManager.subscribe({ userVisibleOnly: true, applicationServerKey: cle });
      const { keys } = a.toJSON();
      const mettre = (n: string, v: string) => { (inscription.elements.namedItem(n) as HTMLInputElement).value = v; };
      mettre('adresse', a.endpoint);
      mettre('p256dh', keys!.p256dh);
      mettre('auth', keys!.auth);
      mettre('nom', nomAppareil());
      localStorage.setItem('kc-notifications', await idAppareil(a.endpoint));
      inscription.submit();
    } catch {
      b.disabled = false;
      annoncer('L’activation n’a pas marché. Vérifiez votre connexion, puis réessayez.');
    }
  });
  // Désactiver cet appareil ici l'arrête aussi côté navigateur.
  $$<HTMLFormElement>('.appareils form').forEach((f) => f.addEventListener('submit', () => {
    if ((f.elements.namedItem('id') as HTMLInputElement).value !== localStorage.getItem('kc-notifications')) return;
    localStorage.removeItem('kc-notifications');
    service?.then((s) => s?.pushManager.getSubscription()).then((a) => a?.unsubscribe());
  }));
} else if (service && localStorage.getItem('kc-notifications')) {
  // Un navigateur peut annuler une inscription de lui-même : mieux vaut le dire que de rater une demande.
  service.then(async (s) => {
    const a = await s?.pushManager.getSubscription();
    if (s && (!a || await idAppareil(a.endpoint) !== localStorage.getItem('kc-notifications'))) annoncer('Les notifications ne sont plus actives sur cet appareil.', [['Les réactiver', () => location.assign('/gestion/?page=reglages#notifications')], ['Laisser ainsi', () => localStorage.removeItem('kc-notifications')]], true);
  });
}

/* Visites du site, demandées après l'affichage de l'accueil */
const visites = $('[data-visites]');
if (visites) {
  fetch('/gestion/?page=visites').then((x) => x.json()).then((r: { html: string }) => { visites.innerHTML = r.html; })
    .catch(() => { visites.innerHTML = '<p class="panneau">Les visites ne se chargent pas. Le reste de l’accueil est à jour.</p>'; });
}

/* Demandes : le tableau et la fiche se mettent à jour sans recharger la page */
const tableau = $('.tableau');
const volet = $('.volet');
if (tableau && volet) {
  const calme = matchMedia('(prefers-reduced-motion: reduce)');
  let file: Promise<unknown> = Promise.resolve();
  let enCours = 0;
  let minuterie = 0;
  /** Raison pour laquelle la fiche ouverte n'est pas enregistrée. */
  let souci = '';
  let horsSession = false;
  class Deconnecte extends Error {}
  const lire = async (url: string, corps?: FormData) => {
    const r = await fetch(url, corps ? { method: 'POST', body: corps } : {}).catch(() => { throw new Error('Pas de connexion.'); });
    const page = new DOMParser().parseFromString(await r.text(), 'text/html');
    if ($('.tableau', page)) return page;
    // Ni la page de connexion, ni une page d'erreur ne remplacent ce qui est à l'écran.
    if ($('.entree', page)) throw new Deconnecte('Votre session est terminée.');
    throw new Error($('.alerte', page)?.textContent || 'Le serveur n’a pas répondu comme prévu.');
  };
  const signaler = (x: unknown, reessayer: () => void) => {
    const texte = (x as Error).message;
    if (x instanceof Deconnecte) annoncer(`${texte} Reconnectez-vous pour continuer.`, [['Se reconnecter', () => { souci = ''; location.reload(); }]], true);
    else annoncer(texte, [['Réessayer', reessayer]], true);
  };
  const refDe = (f: HTMLFormElement) => new URL(f.action).searchParams.get('ref')!;
  const valeur = (s: string, dans: ParentNode) => $<HTMLInputElement>(s, dans)!.value;
  /* Notes pas encore enregistrées : gardées dans cet onglet seulement, jusqu'à ce que le serveur les ait reçues. */
  const garder = (f: HTMLFormElement) => sessionStorage.setItem(`kc-notes-${refDe(f)}`, JSON.stringify({ version: valeur('[name=version]', f), notes: valeur('#notes', f) }));
  const oublier = (f: HTMLFormElement) => sessionStorage.removeItem(`kc-notes-${refDe(f)}`);
  /** Reprend le tableau, le résumé et les compteurs d'une page reçue. À attendre : la suite lit les nouvelles versions des cartes. */
  const poser = async (page: Document, animer = true) => {
    const faire = () => {
      const hauts = $$('.colonne ul').map((u) => u.scrollTop);
      tableau.replaceChildren(...$('.tableau', page)!.childNodes);
      $$('.colonne ul').forEach((u, i) => { u.scrollTop = hauts[i] ?? 0; });
      for (const s of ['#resume', '#attente']) { const a = $(s), b = $(s, page); if (a && b) { a.innerHTML = b.innerHTML; a.hidden = b.hidden; } }
      filtrer();
    };
    if (!animer || !document.startViewTransition || calme.matches) return faire();
    const t = document.startViewTransition(faire);
    // Un geste rapide interrompt l'animation du précédent, ce n'est pas une erreur.
    t.ready.catch(() => {});
    t.finished.catch(() => {});
    await t.updateCallbackDone;
  };
  const ouvrir = async (url: string, historique = true, forcer = false): Promise<boolean> => {
    const neuve = $<HTMLFormElement>('[data-nouvelle]');
    if (neuve?.dataset.modifie && !forcer) {
      if (!historique) history.pushState(null, '', neuve.action);
      annoncer('Cette demande n’est pas encore ajoutée.', [['Continuer', () => $('#nom', neuve)?.focus()], ['Abandonner', () => { ouvrir(url, true, true); }]], true);
      return false;
    }
    if (!forcer && !await terminer()) {
      // La fiche reste ouverte tant que son contenu n'est pas à l'abri.
      const f = $<HTMLFormElement>('[data-fiche]')!;
      if (!historique) history.pushState(null, '', f.action);
      // Hors session, l'annonce en place propose déjà de se reconnecter.
      if (!horsSession) annoncer(`${souci} Cette fiche n’est pas enregistrée.`, [['Réessayer', () => { sauver(); }], ['Quitter sans enregistrer', () => { oublier(f); souci = ''; ouvrir(url, true, true); }]], true);
      return false;
    }
    try {
      const page = await lire(url);
      const neuf = $('.volet', page)!;
      await poser(page, false);
      volet.replaceChildren(...neuf.childNodes);
      volet.hidden = neuf.hidden;
      document.title = page.title;
    } catch (x) {
      signaler(x, () => { ouvrir(url, historique, forcer); });
      return false;
    }
    if (historique) history.pushState(null, '', url);
    brancher();
    if (!volet.hidden) $('h2', volet)?.focus({ preventScroll: true });
    return true;
  };
  const fermer = async () => { const ref = $('.carte a[aria-current]')?.getAttribute('href'); if (await ouvrir('/gestion/?page=demandes')) $(`.carte a[href="${ref}"]`)?.focus(); };

  /** Aligne la fiche ouverte sur la réponse du serveur, sans toucher aux notes. « tout » : aussi l'état et la relance. */
  const accorder = (f: HTMLFormElement, page: Document, tout: boolean) => {
    for (const n of ['[name=version]', '#contact', '#montant', ...(tout ? ['#relance'] : [])]) {
      const a = $<HTMLInputElement>(n, f)!;
      if (document.activeElement !== a) a.value = valeur(n, page);
    }
    $('.histoire', f)!.innerHTML = $('.histoire', page)!.innerHTML;
    if (!tout) return;
    const etat = $<HTMLInputElement>('[name=etat]:checked', page)!.value;
    $$<HTMLInputElement>('[name=etat]', f).forEach((c) => { c.checked = c.value === etat; });
    marquer(f);
  };
  const marquer = (f: HTMLFormElement) => {
    const c = $<HTMLInputElement>('#relance', f)!;
    c.setAttribute('value', c.value);
    $$('[data-relance]', f).forEach((b) => b.setAttribute('aria-pressed', String(!!c.value && b.dataset.relance === c.value)));
  };

  /* Un envoi à la fois : chacun part de la version laissée par le précédent. */
  const enfiler = <T>(faire: () => Promise<T>): Promise<T> => {
    enCours++;
    const suite = file.then(faire).finally(() => { enCours--; });
    file = suite.catch(() => {});
    return suite;
  };
  /** Enregistre la fiche ouverte. Rend faux si elle ne l'est pas. */
  const sauver = async (): Promise<boolean> => {
    clearTimeout(minuterie);
    minuterie = 0;
    const f = $<HTMLFormElement>('[data-fiche]');
    const etat = $('.sauvegarde');
    if (!f || !etat) return true;
    etat.textContent = 'Enregistrement…';
    return enfiler(async () => {
      try {
        const page = await lire(f.action, new FormData(f));
        const refus = $('.erreur', page) ?? $('.alerte', page);
        if (refus) throw new Error(refus.textContent!);
        await poser(page);
        accorder(f, page, false);
        souci = '';
        // Du texte a pu être ajouté pendant l'envoi.
        if (minuterie) garder(f);
        // « Enregistré » seulement quand plus aucun envoi n'attend.
        else { oublier(f); if (enCours === 1) etat.textContent = 'Enregistré'; }
        return true;
      } catch (x) {
        souci = (x as Error).message;
        horsSession = x instanceof Deconnecte;
        garder(f);
        etat.textContent = 'Pas encore enregistré.';
        signaler(x, () => { sauver(); });
        return false;
      }
    });
  };
  const terminer = async () => {
    if (minuterie || souci) return sauver();
    await file;
    return !souci;
  };
  const relancer = (f: HTMLFormElement, date: string) => {
    $<HTMLInputElement>('#relance', f)!.value = date;
    marquer(f);
    return sauver();
  };
  const dansUneSemaine = () => {
    const d = new Date(Date.now() + 7 * 864e5);
    return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
  };
  /** Répondre ouvre la messagerie ou le téléphone : l'application ne sait pas si l'échange a eu lieu, elle demande. */
  const proposerDiscussion = (ref: string) => {
    if ($(`.carte[data-ref="${ref}"]`)?.closest<HTMLElement>('.colonne')?.dataset.colonne !== 'a-repondre') return;
    annoncer('Une fois votre réponse partie, passez la demande « En discussion ».', [['C’est fait', () => { deplacer(ref, 'en-discussion'); }]], true);
  };
  /** La relance vise la carte, pas la fiche ouverte : une autre a pu prendre sa place entre-temps. */
  const proposerRelance = (ref: string) => {
    annoncer('Devis envoyé. Voulez-vous une relance dans une semaine ?', [['Oui', () => {
      const etat = $(`.carte[data-ref="${ref}"]`)?.closest<HTMLElement>('.colonne')?.dataset.colonne;
      if (etat) deplacer(ref, etat, { faire: 'relancer', relance: dansUneSemaine() });
    }]]);
  };
  function brancher() {
    const neuve = $<HTMLFormElement>('[data-nouvelle]');
    neuve?.addEventListener('input', () => { neuve.dataset.modifie = '1'; });
    neuve?.addEventListener('submit', () => { delete neuve.dataset.modifie; });
    if (neuve && $('.alerte', volet!)) neuve.dataset.modifie = '1';
    const f = $<HTMLFormElement>('[data-fiche]');
    if (!f) return;
    marquer(f);
    const garde: { version: string; notes: string } | null = JSON.parse(sessionStorage.getItem(`kc-notes-${refDe(f)}`) ?? 'null');
    if (garde && garde.notes !== valeur('#notes', f)) {
      const changee = garde.version !== valeur('[name=version]', f);
      annoncer(changee ? 'Une note n’a pas été enregistrée, et la fiche a changé depuis.' : 'Une note n’a pas été enregistrée.', [
        [changee ? 'L’ajouter à la suite' : 'La reprendre', () => {
          const c = $<HTMLTextAreaElement>('#notes', f)!;
          c.value = changee && c.value ? `${c.value}\n\n${garde.notes}` : garde.notes;
          sauver();
        }],
        ['L’oublier', () => oublier(f)],
      ], true);
    }
    f.addEventListener('input', (e) => {
      const c = e.target as HTMLInputElement;
      if (c.name !== 'notes') return;
      garder(f);
      $('.sauvegarde', f)!.textContent = 'Modification en cours…';
      clearTimeout(minuterie);
      minuterie = window.setTimeout(sauver, 800);
    });
    f.addEventListener('change', (e) => {
      const c = e.target as HTMLInputElement;
      // Une année tapée au clavier passe par 0002, 0020, 0202 : on attend qu'elle soit complète.
      if (c.type === 'date' && c.value && c.value < '2000') return;
      if (c.name === 'relance') { relancer(f, c.value); return; }
      sauver().then((fait) => { if (fait && c.name === 'etat' && c.value === 'devis-envoye' && !valeur('#relance', f)) proposerRelance(refDe(f)); });
    });
    f.addEventListener('submit', async (e) => {
      if ((e.submitter as HTMLButtonElement | null)?.value === 'supprimer') { clearTimeout(minuterie); minuterie = 0; souci = ''; oublier(f); return; }
      e.preventDefault();
      sauver();
    });
    f.addEventListener('click', (e) => { const b = (e.target as Element).closest<HTMLElement>('[data-relance]'); if (b) relancer(f, b.dataset.relance!); });
  }
  brancher();
  document.addEventListener('click', (e) => {
    if (e.ctrlKey || e.metaKey || e.shiftKey || e.button) return;
    const c = (e.target as Element).closest<HTMLElement>('.carte a, [data-ajouter], [data-ouvrir], [data-fermer-volet], [data-repondre]');
    if (!c) return;
    if ('repondre' in c.dataset) { c.closest('details')?.removeAttribute('open'); return proposerDiscussion(refDe($<HTMLFormElement>('[data-fiche]')!)); }
    e.preventDefault();
    if ('fermerVolet' in c.dataset) fermer(); else ouvrir(c.getAttribute('href')!);
  });
  addEventListener('keydown', (e) => {
    if (e.key !== 'Escape' || volet.hidden) return;
    const menu = $('.repondre[open]');
    if (menu) { menu.removeAttribute('open'); $('summary', menu)?.focus(); } else fermer();
  });
  addEventListener('popstate', () => { ouvrir(location.href, false); });
  addEventListener('beforeunload', (e) => { if (minuterie || enCours || souci || $('[data-nouvelle][data-modifie]')) e.preventDefault(); });

  /* Glisser une carte d'une colonne à l'autre. Au clavier et au doigt : les boutons d'état de la fiche. */
  let tenue: HTMLElement | null = null;
  /** Change l'état ou la relance d'une carte. Rend faux, avec un message, si rien n'est enregistré. */
  const deplacer = async (ref: string, etat: string, champs: Record<string, string> = {}): Promise<boolean> => {
    const ouverte = () => { const f = $<HTMLFormElement>('[data-fiche]'); return f && refDe(f) === ref ? f : null; };
    // Le message de la fiche ouverte dit déjà pourquoi.
    if (ouverte() && !await terminer()) return false;
    return enfiler(async () => {
      try {
        const carte = $(`.carte[data-ref="${ref}"]`);
        if (!carte) throw new Error('Cette demande n’est plus dans le tableau.');
        const d = new FormData();
        for (const [n, v] of Object.entries({ jeton: tableau.dataset.jeton!, version: carte.dataset.version!, faire: 'deplacer', etat, ...champs })) d.set(n, v);
        const page = await lire(`/gestion/?page=demande&ref=${ref}`, d);
        const refus = $('.erreur', page) ?? $('.alerte', page);
        await poser(page);
        const f = ouverte();
        const affichee = $<HTMLFormElement>('[data-fiche]');
        if (f && !refus) accorder(f, page, true);
        $$('.carte a').forEach((a) => { if (affichee && a.closest<HTMLElement>('.carte')!.dataset.ref === refDe(affichee)) a.setAttribute('aria-current', 'true'); else a.removeAttribute('aria-current'); });
        if (refus) { annoncer(refus.textContent!, [], true); return false; }
        return true;
      } catch (x) {
        signaler(x, () => { deplacer(ref, etat, champs); });
        return false;
      }
    });
  };
  tableau.addEventListener('dragstart', (e) => {
    tenue = (e.target as Element).closest<HTMLElement>('.carte');
    if (!tenue) return;
    e.dataTransfer!.effectAllowed = 'move';
    e.dataTransfer!.setData('text/plain', tenue.dataset.ref!);
    requestAnimationFrame(() => tenue?.classList.add('tenue'));
  });
  const viser = (c: Element | null) => $$('.colonne').forEach((x) => x.classList.toggle('cible', x === c));
  tableau.addEventListener('dragover', (e) => {
    if (!tenue) return;
    const c = (e.target as Element).closest('.colonne');
    viser(c?.contains(tenue) ? null : c);
    if (c) e.preventDefault();
  });
  tableau.addEventListener('dragend', () => { tenue?.classList.remove('tenue'); tenue = null; viser(null); });
  tableau.addEventListener('drop', async (e) => {
    const colonne = (e.target as Element).closest<HTMLElement>('.colonne');
    if (!tenue || !colonne) return;
    e.preventDefault();
    const { ref } = tenue.dataset as { ref: string };
    const avant = tenue.closest<HTMLElement>('.colonne')!.dataset.colonne!;
    const etat = colonne.dataset.colonne!;
    if (avant === etat) return;
    const nom = $('a', tenue)!.textContent;
    // La carte change de place tout de suite ; la réponse du serveur confirme.
    const carte = tenue;
    const place = document.createComment('');
    carte.classList.remove('tenue');
    carte.replaceWith(place);
    $('ul', colonne)!.prepend(carte);
    const fait = await deplacer(ref, etat);
    // Rien n'est enregistré : elle revient d'où elle vient.
    if (!fait && place.isConnected) place.replaceWith(carte);
    place.remove();
    if (!fait) return;
    if (etat === 'devis-envoye' && !$(`.carte[data-ref="${ref}"] strong`)) proposerRelance(ref);
    else annoncer(`${nom} : ${$('h2', colonne)!.firstChild!.textContent!.trim().toLowerCase()}.`, [['Annuler', () => { deplacer(ref, avant); }]]);
  });
}

/* Écriture d'un article, fiche d'un client */
const form = $<HTMLFormElement>('.redaction');
const corps = $<HTMLTextAreaElement>('#corps');
let modifie = !!form && !!$('.alerte');
if (form) {
  const editeur = corps ? ouvrirEditeur(corps, annoncer) : null;
  /* Sauvegarde du texte en cours dans ce navigateur, jusqu'à l'enregistrement. */
  const cle = form.dataset.article ? `kc-gestion-${form.dataset.article}` : '';
  const lireChamps = () => JSON.stringify([...new FormData(form)].filter(([n]) => n !== 'jeton' && n !== 'version'));
  const depart = lireChamps();
  const version = (form.elements.namedItem('version') as HTMLInputElement).value;
  // Les premières sauvegardes ne disaient pas de quelle version elles partaient.
  const lue: { version?: string; champs: string } | [string, string][] | null = cle ? JSON.parse(localStorage.getItem(cle) ?? 'null') : null;
  const sauve = Array.isArray(lue) ? { champs: JSON.stringify(lue), version: undefined } : lue;
  if (sauve && sauve.champs !== depart && !modifie) {
    const change = sauve.version !== version;
    const a = annoncer(change ? 'Un ancien texte non enregistré est gardé ici, mais l’article a changé depuis. Le reprendre remplacerait la version actuelle.' : 'Vous aviez un texte non enregistré.', [
      [change ? 'Remplacer quand même' : 'Le reprendre', () => {
        for (const [n, v] of JSON.parse(sauve.champs) as [string, string][]) {
          const c = form.elements.namedItem(n);
          if (c instanceof HTMLInputElement || c instanceof HTMLTextAreaElement || c instanceof HTMLSelectElement) c.value = v;
        }
        editeur?.relire();
        changer();
      }],
      ['L’oublier', () => localStorage.removeItem(cle)],
    ], true);
    a.classList.add('reprise');
  }
  const suite: (() => void)[] = [];
  const changer = () => {
    modifie = true;
    $('#modifie')?.removeAttribute('hidden');
    if (cle) localStorage.setItem(cle, JSON.stringify({ version, champs: lireChamps() }));
    suite.forEach((f) => f());
  };
  form.addEventListener('input', changer);
  addEventListener('beforeunload', (e) => { if (modifie) e.preventDefault(); });
  form.addEventListener('submit', (e) => {
    const b = e.submitter as HTMLButtonElement | null;
    if (b && 'apercu' in b.dataset) return $<HTMLDialogElement>('#apercu')!.showModal();
    modifie = false;
    // Un double clic n'enregistre pas deux fois.
    setTimeout(() => $$<HTMLButtonElement>('button', form).forEach((x) => { x.disabled = true; }));
  });
  addEventListener('pageshow', (e) => { if (e.persisted) $$<HTMLButtonElement>('button', form).forEach((x) => { x.disabled = false; }); });
  // Garde la session ouverte pendant une longue rédaction.
  setInterval(() => { if (modifie) fetch('/gestion/?page=etat').catch(() => {}); }, 15 * 60_000);
  addEventListener('keydown', (e) => {
    if (!(e.ctrlKey || e.metaKey) || e.key.toLowerCase() !== 's') return;
    e.preventDefault();
    const brouillon = $<HTMLButtonElement>('.actions [value=brouillon]');
    if (brouillon) brouillon.click(); else annoncer('Cet article est en ligne. Utilisez « Publier les changements ».');
  });
  // Titre et résumé tiennent sur une ligne logique : Entrée passe au champ suivant.
  $$<HTMLTextAreaElement>('.nu').forEach((c, i, tous) => c.addEventListener('keydown', (e) => { if (e.key === 'Enter') { e.preventDefault(); if (tous[i + 1]) tous[i + 1].focus(); else editeur?.focus(); } }));

  const val = (n: string) => (form.elements.namedItem(n) as HTMLInputElement | null)?.value.trim() ?? '';
  if (corps) {
    /* Ce qu'il manque pour publier, avec un accès direct */
    const manque: [string, string][] = [['titre', 'Le titre'], ['resume', 'Le résumé'], ['bref', 'La réponse en bref'], ['corps', 'Le texte'], ['theme', 'Le thème'], ['publie', 'La date de publication'], ['description', 'La description pour Google'], ['appel_titre', 'Le titre de l’invitation'], ['appel_texte', 'Le texte de l’invitation']];
    const ok = '<svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>';
    let dernier = '';
    suite.push(() => {
      const reste = manque.filter(([n]) => !val(n));
      const html = reste.length ? reste.map(([n, l]) => `<li><button type="button" data-aller="${n}">${l}</button></li>`).join('') : `<li>${ok}Tout est prêt</li>`;
      if (html !== dernier) $('#controle')!.innerHTML = dernier = html;
      $('#g-titre')!.textContent = `${val('titreSeo') || val('titre') || 'Titre de l’article'} | Kontaktcom`;
      $('#g-texte')!.textContent = val('description') || 'La description de l’article apparaîtra ici.';
      const n = val('description').length;
      $('.compte')!.textContent = n > 165 ? `${n} caractères : Google risque de couper la fin.` : `${n} caractères sur 160 environ.`;
    });
    $('#controle')!.addEventListener('click', (e) => {
      const n = (e.target as HTMLElement).dataset.aller;
      if (n === 'corps') editeur!.focus(); else if (n) { const c = $(`#${n}`)!; c.closest('details')?.setAttribute('open', ''); c.focus(); }
    });
    /* L'adresse suit le titre jusqu'à ce qu'on la modifie. */
    const nom = $<HTMLInputElement>('#nom');
    if (nom) {
      let libre = nom.value === '';
      nom.addEventListener('input', () => { libre = nom.value === ''; });
      $('#titre')!.addEventListener('input', () => { if (libre) nom.value = sansAccent(val('titre').replace(/œ/gi, 'oe')).replace(/[^a-z0-9]+/g, '-').slice(0, 80).replace(/^-|-$/g, ''); });
    }
    if (!val('titre')) $('#titre')!.focus();
  } else {
    /* Rendu de la réalisation pendant la saisie */
    const rendu = $('#rendu')!;
    suite.push(() => {
      const vide: Record<string, string> = { nom: 'Nom du client', activite: 'Son activité', prestation: 'Le travail réalisé' };
      $$('[data-rendu]', rendu).forEach((e) => {
        const n = e.dataset.rendu!;
        e.textContent = n === 'url' ? `Visiter ${val('url').replace(/^https?:\/\/(www\.)?/, '').replace(/\/.*$/, '') || 'son site'}` : val(n) || vide[n];
      });
      rendu.style.setProperty('--teinte', val('teinte'));
    });
    $$('.depot').forEach((d) => {
      const c = $<HTMLInputElement>('input[type=file]', d)!;
      c.addEventListener('change', () => {
        if (!c.files?.[0]) return;
        const url = URL.createObjectURL(c.files[0]);
        $('.vignette', d)!.innerHTML = `<img src="${url}" alt="">`;
        if (c.name === 'capture') { const i = $<HTMLImageElement>('img', rendu)!; i.src = url; i.hidden = false; }
      });
      d.addEventListener('dragover', (e) => { e.preventDefault(); d.classList.add('cible'); });
      d.addEventListener('dragleave', () => d.classList.remove('cible'));
      d.addEventListener('drop', (e) => {
        e.preventDefault();
        d.classList.remove('cible');
        if (!e.dataTransfer?.files.length) return;
        c.files = e.dataTransfer.files;
        c.dispatchEvent(new Event('change', { bubbles: true }));
        changer();
      });
    });
  }
  suite.forEach((f) => f());
}
const enregistre = $('[data-enregistre]')?.dataset.enregistre;
if (enregistre) localStorage.removeItem(`kc-gestion-${enregistre}`);

/* Aperçu */
const apercu = $<HTMLDialogElement>('#apercu');
$('[data-fermer]')?.addEventListener('click', () => apercu!.close());
$('.largeurs')?.addEventListener('click', (e) => {
  const b = (e.target as Element).closest<HTMLElement>('[data-largeur]');
  if (!b) return;
  $('iframe', apercu!)!.style.width = b.dataset.largeur!;
  $$('[data-largeur]').forEach((x) => x.setAttribute('aria-pressed', String(x === b)));
});

/* Réalisations : glisser pour changer l'ordre */
const galerie = $('.galerie');
if (galerie) {
  let tenue: HTMLElement | null = null;
  galerie.addEventListener('dragstart', (e) => { tenue = (e.target as Element).closest('li'); e.dataTransfer!.effectAllowed = 'move'; requestAnimationFrame(() => tenue?.classList.add('tenue')); });
  galerie.addEventListener('dragover', (e) => {
    const c = (e.target as Element).closest('li');
    if (!tenue || !c) return;
    e.preventDefault();
    $$('li', galerie).forEach((x) => x.classList.toggle('cible', x === c && x !== tenue));
  });
  galerie.addEventListener('dragend', () => { $$('li', galerie).forEach((x) => x.classList.remove('cible', 'tenue')); tenue = null; });
  galerie.addEventListener('drop', (e) => {
    const c = (e.target as Element).closest('li');
    if (!tenue || !c || c === tenue) return;
    e.preventDefault();
    const f = $<HTMLFormElement>('form', tenue)!;
    f.append(Object.assign(document.createElement('input'), { type: 'hidden', name: 'vers', value: c.dataset.n! }));
    if (+tenue.dataset.n! < +c.dataset.n!) c.after(tenue); else c.before(tenue);
    annoncer('Enregistrement du nouvel ordre…');
    f.submit();
  });
}

/* Suivi de la mise en ligne, demandé après l'affichage de la page */
const etat = $('[data-etat]');
if (etat) {
  const suivre = async () => {
    const r: { etat: string; html?: string } = await fetch('/gestion/?page=etat').then((x) => x.json()).catch(() => ({ etat: 'encours' }));
    // Une fiche ou un article ouverts restent à l'écran.
    if (r.etat === 'deconnecte') return modifie || $('.volet:not([hidden])') ? void annoncer('Votre session est terminée. Votre texte est gardé dans ce navigateur.', [['Se reconnecter', () => { modifie = false; location.reload(); }]], true) : location.reload();
    if (r.html && r.html !== etat.innerHTML) etat.innerHTML = r.html;
    if (r.etat === 'encours') setTimeout(suivre, 30_000);
  };
  suivre();
}

/* Un envoi peut prendre quelques secondes : le bouton le dit. */
document.addEventListener('submit', (e) => {
  const b = e.submitter as HTMLButtonElement | null;
  if (e.defaultPrevented || !b || b.formTarget || !b.closest('main') || b.closest('dialog')) return;
  if (b.closest('.entree')) b.textContent = 'Connexion…';
  else { if (b.classList.contains('bouton')) b.textContent = 'Envoi…'; annoncer('Enregistrement, ne fermez pas la page…'); }
});
