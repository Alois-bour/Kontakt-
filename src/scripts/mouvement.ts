// À leur arrivée à l'écran, les images se dévoilent et les blocs de texte montent de quelques pixels. Une seule fois.
// Le HTML reste visible par défaut : seuls les éléments encore sous l'écran sont préparés ici.
const IMAGE: Keyframe[] = [{ clipPath: 'inset(100% 0 0 0)' }, { clipPath: 'inset(0)' }];
const BLOC: Keyframe[] = [{ opacity: 0, transform: 'translateY(1.25rem)' }, { opacity: 1, transform: 'none' }];

/** Découpe une section en blocs : le titre, le texte, puis chaque élément d'une liste. */
const decouper = (e: Element): Element[] => {
  if (e.matches('ul, ol') || e.querySelector(':scope > :is(h2, ul, ol)')) return [...e.children].flatMap(e.matches('ul, ol') ? (x) => [x] : decouper);
  return [e];
};

if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
  const attente = new Map<Element, Animation>();
  const obs = new IntersectionObserver((vues) => {
    // Les blocs arrivés ensemble se suivent ; au-delà de six, les derniers partent en même temps.
    let rang = 0;
    for (const { isIntersecting, target } of vues) {
      if (!isIntersecting) continue;
      const anim = attente.get(target);
      if (!target.hasAttribute('data-devoiler')) anim?.effect?.updateTiming({ delay: Math.min(rang++, 5) * 60 });
      anim?.play();
      attente.delete(target);
      obs.unobserve(target);
    }
  }, { rootMargin: '0px 0px -8% 0px' });

  const preparer = (elements: Element[], image: Keyframe[], delai: (e: Element) => number) => {
    for (const e of elements.filter((x) => x.getBoundingClientRect().top > innerHeight)) {
      const anim = e.animate(image, { duration: 600, delay: delai(e), easing: 'cubic-bezier(0.2, 0.75, 0.2, 1)', fill: 'backwards' });
      anim.pause();
      attente.set(e, anim);
      obs.observe(e);
    }
  };
  preparer([...document.querySelectorAll('[data-devoiler]')], IMAGE, (e) => Number((e as HTMLElement).dataset.devoiler) * 60);
  // Ni le haut de page, ni le corps des articles, qui se lit d'une traite, ni les blocs dont l'image se dévoile déjà.
  preparer(
    [...document.querySelectorAll('main :is(section, aside) .cadre')]
      .filter((c) => !c.closest('.kc'))
      .flatMap((c) => [...c.children].flatMap(decouper))
      .filter((e) => !e.matches(':has([data-devoiler]), script, style, input')),
    BLOC,
    () => 0,
  );
  addEventListener('beforeprint', () => attente.forEach((a) => a.finish()));
}
