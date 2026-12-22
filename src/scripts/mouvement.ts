// Les images se dévoilent une fois, à leur arrivée à l'écran. Titres et textes restent toujours lisibles.
// Le HTML reste visible par défaut : seuls les éléments encore sous l'écran sont préparés ici.
const IMAGE: Keyframe[] = [{ clipPath: 'inset(100% 0 0 0)' }, { clipPath: 'inset(0)' }];

if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
  const attente = new Map<Element, Animation>();
  const obs = new IntersectionObserver((vues) => {
    for (const { isIntersecting, target } of vues) {
      if (!isIntersecting) continue;
      attente.get(target)?.play();
      attente.delete(target);
      obs.unobserve(target);
    }
  }, { rootMargin: '0px 0px -8% 0px' });

  const elements = [...document.querySelectorAll<HTMLElement>('[data-devoiler]')]
    .filter((e) => e.getBoundingClientRect().top > innerHeight);
  for (const e of elements) {
    const anim = e.animate(IMAGE, {
      duration: 600,
      delay: Number(e.dataset.devoiler) * 60,
      easing: 'cubic-bezier(0.2, 0.75, 0.2, 1)',
      fill: 'backwards',
    });
    anim.pause();
    attente.set(e, anim);
    obs.observe(e);
  }
  addEventListener('beforeprint', () => attente.forEach((a) => a.finish()));
}
