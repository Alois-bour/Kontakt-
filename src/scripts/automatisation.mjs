// Scène dédiée aux demandes en ligne : une demande, un traitement et un devis à valider.
export function automatisation() {
  const glace = 'var(--ville-glace)', corail = 'var(--kc-action)', nuit = 'var(--kc-nuit)', trait = 'var(--ville-contour)';
  const flux = (d, retard) => `<path d="${d}" stroke="${trait}" stroke-width="1.5" fill="none"/><path d="${d}" class="kc-trace" pathLength="100" stroke="${corail}" stroke-width="3" fill="none" style="animation-delay:${retard}s"/>`;
  const grille = Array.from({length: 19}, (_, i) => {
    const n = -450 + i * 50;
    return `M${360+n-450} ${355+(n+450)*.36}l900 -324M${360+n-450} ${355-(n-450)*.36}l900 324`;
  }).join('');
  const socle = (x,y,w) => `<g transform="translate(${x} ${y})"><path d="M0 0l${w} -${w*.36} ${w*.6} ${w*.36} -${w} ${w*.36}z" fill="var(--ville-toit)" stroke="${trait}"/><path d="M0 0l${w*.6} ${w*.36} ${w} -${w*.36}v14l-${w} ${w*.36} -${w*.6} -${w*.36}z" fill="var(--ville-ombre)" stroke="${trait}"/></g>`;
  const ligne = (x,y,w) => `<path d="M${x} ${y}h${w}" stroke="${glace}" stroke-width="2" opacity=".65"/>`;
  return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 760 570" aria-hidden="true">
  <path d="${grille}" fill="none" stroke="var(--ville-grille)" stroke-width=".65"/>
  ${socle(62,397,145)}${socle(250,322,175)}${socle(478,397,145)}
  ${flux('M144 397L144 454 280 503 379 464 379 383',-1)}
  ${flux('M379 383V464L481 503 620 454 620 397',-4)}
  <g transform="translate(88 169)">
    <g class="kc-rise">
      <path d="M0 22L112 0 145 22v160l-112 22L0 182z" fill="var(--ville-ombre)" stroke="${trait}"/>
      <path d="M0 22l33 22 112 -22M33 44v160" fill="none" stroke="${trait}"/>
      <path d="M33 44l112 -22v160l-112 22z" fill="var(--ville-ouest-haut)" stroke="${glace}"/>
      <g transform="translate(48 67) skewY(-11)"><path d="M0 0h78v101H0z" fill="${nuit}" stroke="${glace}"/>${ligne(10,16,52)}${ligne(10,30,40)}${ligne(10,48,55)}${ligne(10,60,55)}<rect x="10" y="75" width="56" height="14" rx="3" fill="${corail}"/></g>
    </g>
    
  </g>
  <g transform="translate(294 99)">
    <g class="kc-rise" style="animation-delay:200ms">
      ${[118,82,46,10].map((y,i)=>`<g transform="translate(0 ${y})"><path d="M0 28L94 0l94 28-94 28z" fill="var(--ville-toit)" stroke="${glace}"/><path d="M0 28l94 28 94-28v25l-94 28-94-28z" fill="var(--ville-ombre)" stroke="${trait}"/><path d="M94 56v25M108 60l60-18" fill="none" stroke="${i===3?corail:glace}" stroke-width="2"/><path d="M16 43l29 9m8 2 28 8" stroke="${corail}" stroke-width="2"/></g>`).join('')}
      <path d="M94 26l33 10-33 10-33-10z" fill="${corail}" opacity=".95" stroke="${corail}"/>
      <path d="M80 36l10 3 19-6" fill="none" stroke="${nuit}" stroke-width="2.5"/>
      <path d="M94 225V196M30 225v-20m128 20v-20" stroke="${corail}" stroke-width="2"/>
    </g>
    
  </g>
  <g transform="translate(531 172)">
    <g class="kc-rise" style="animation-delay:400ms">
      <path d="M0 17l112 -17 24 22v169l-112 17L0 186z" fill="var(--ville-ombre)" stroke="${trait}"/>
      <path d="M24 39l112-17v169l-112 17z" fill="var(--ville-ouest-haut)" stroke="${glace}"/>
      <g transform="translate(36 57) skewY(-9)"><rect width="87" height="126" fill="${nuit}" stroke="${glace}"/><path d="M12 12h38v9H12z" fill="${glace}" opacity=".8"/>${ligne(12,33,61)}${ligne(12,48,61)}${ligne(12,62,47)}${ligne(12,76,61)}<rect x="12" y="89" width="62" height="25" rx="3" fill="${corail}"/><path d="M35 102l6 5 11-13" fill="none" stroke="${nuit}" stroke-width="3"/></g>
    </g>
    
  </g>
  <g fill="${corail}"><circle cx="144" cy="454" r="3"/><circle cx="379" cy="464" r="3"/><circle cx="620" cy="454" r="3"/></g>
  </svg>`;
}
