// Illustrations décoratives des services, construites à la compilation.
// Même palette, même perspective et mêmes classes d'animation que la ville.
const C = {
  nuit: 'var(--kc-nuit)', corail: 'var(--kc-action)', glace: 'var(--ville-glace)',
  trait: 'var(--ville-contour)', toit: 'var(--ville-toit)', ombre: 'var(--ville-ombre)',
  facade: 'var(--ville-ouest-haut)', grille: 'var(--ville-grille)', ligne: 'var(--ville-ligne)',
};
const { nuit, corail, glace, trait, toit, ombre, facade, grille, ligne } = C;
const path = (d, fill = 'none', stroke = trait, extra = '') => `<path d="${d}" fill="${fill}" stroke="${stroke}" ${extra}/>`;
const rect = (x,y,w,h,fill=nuit,stroke=trait,r=3,extra='') => `<rect x="${x}" y="${y}" width="${w}" height="${h}" rx="${r}" fill="${fill}" stroke="${stroke}" ${extra}/>`;
const circle = (x,y,r,fill=corail,extra='') => `<circle cx="${x}" cy="${y}" r="${r}" fill="${fill}" ${extra}/>`;
const line = (x,y,w,color=ligne) => path(`M${x} ${y}h${w}`,'none',color,'stroke-width="2" stroke-linecap="round"');
const group = (x,y,inside,delay=0) => `<g transform="translate(${x} ${y})"><g class="kc-rise" style="animation-delay:${delay}ms">${inside}</g></g>`;
const flow = (d,delay=0) => path(d,'none',trait,'stroke-width="1.5"')+
  path(d,'none',corail,`class="kc-trace" pathLength="100" stroke-width="3" style="animation-delay:${delay}s"`);
const grid = Array.from({length:20},(_,i) => {
  const x = -650+i*80;
  return `M${x} 560l1200 -432 M${x} 128l1200 432`;
}).join('');
const platform = (x,y,w,d) => `<g transform="translate(${x} ${y})">${path(`M0 0l${w} -${w*.30} ${d} ${d*.38} -${w} ${w*.30}z`,toit)}
  ${path(`M0 0l${d} ${d*.38} ${w} -${w*.30}v13l-${w} ${w*.30} -${d} -${d*.38}z`,ombre)}
  ${path(`M${d} ${d*.38}v13`,'none',trait)}</g>`;
const frame = (w,h,body,highlight=glace) => [
  path(`M0 0l15 -10h${w}v${h}l-15 10z`,toit),
  path(`M${w} 0l15 -10v${h}l-15 10z`,ombre),
  rect(0,0,w,h,facade,highlight,4),
  rect(8,8,w-16,h-16,nuit,trait,2),
  body,
].join('');
const screen = (x,y,w,h,body,delay=0,highlight=glace) => group(x,y,`<g transform="skewY(-12)">${frame(w,h,body,highlight)}</g>`,delay);
const browserTop = w => line(10,30,w-20,trait)+circle(18,19,2.4,glace)+circle(27,19,2.4,glace)+circle(36,19,2.4,corail);
const check = (x,y,s=1) => `<g transform="translate(${x} ${y}) scale(${s})">${path('M0 8l7 7 15-16','none',corail,'stroke-width="4" stroke-linejoin="round" stroke-linecap="round"')}</g>`;
const barChart = (x,y) => [23,45,35,63,51,78].map((h,i)=>rect(x+i*15,y-h,9,h,i===5?corail:trait,'none',1)).join('');
const stack = (x,y,w,layers=3) => group(x,y,Array.from({length:layers},(_,i)=>{
  const yy=(layers-i-1)*32;
  return `<g transform="translate(0 ${yy})">${path(`M0 21l${w/2} -21 ${w/2} 21 -${w/2} 21z`,toit,glace)}
  ${path(`M0 21l${w/2} 21 ${w/2} -21v24l-${w/2} 21 -${w/2} -21z`,ombre)}
  ${path(`M${w/2} 42v24 M10 35l${w/2-20} 17`,'none',trait)}${circle(w-17,39,2.5,corail)}</g>`;
}).join(''),180);
const box = (x,y,w,h,delay=0) => group(x,y,`<g>${path(`M0 0l${w/2} -${w*.22} ${w/2} ${w*.22} -${w/2} ${w*.22}z`,toit,glace)}
  ${path(`M0 0l${w/2} ${w*.22}v${h}l-${w/2} -${w*.22}z`,facade)}
  ${path(`M${w/2} ${w*.22}l${w/2} -${w*.22}v${h}l-${w/2} ${w*.22}z`,ombre)}
  ${path(`M${w*.25} -${w*.11}l${w*.5} ${w*.22}v${h*.32}`,'none',corail,'stroke-width="3"') }</g>`,delay);
function logiciel() {
  const dashboard = browserTop(285)+rect(18,42,45,145,facade,trait)+
    [55,79,103,127,151].map((y,i)=>circle(30,y,3,i===0?corail:glace)+line(40,y,12)).join('')+
    rect(76,42,190,84,facade,trait)+barChart(92,115)+path('M185 102l19-14 16 6 25-29','none',corail,'stroke-width="2"')+
    rect(76,138,88,49,facade,trait)+rect(178,138,88,49,facade,trait)+
    [150,163,176].map(y=>line(86,y,59)).join('')+check(205,152,.9);
  return platform(205,402,245,140)+platform(35,418,100,80)+platform(515,423,110,75)+
    flow('M120 405v56l105 40 136-48v-52',-1)+flow('M361 453l124 48 109-40v-43',-3)+
    stack(61,282,110,3)+screen(220,210,285,204,dashboard,70)+
    screen(553,285,95,115,rect(17,18,61,24,facade,trait)+[55,72,89].map(y=>circle(24,y,3,corail)+line(36,y,35)).join(''),360)+
    circle(225,501,3)+circle(485,501,3);
}
function sites() {
  const web = browserTop(320)+rect(18,41,284,82,facade,trait)+rect(183,49,109,66,toit,trait)+
    path('M190 105l27-29 17 17 25-32 26 44z',ombre,glace)+circle(265,62,7,corail)+
    line(30,60,114,glace)+line(30,75,90)+rect(30,88,71,16,corail,'none')+
    [20,115,210].map(x=>rect(x,137,90,64,facade,trait)+line(x+10,178,65)+line(x+10,189,48)+rect(x+10,147,29,20,toit,trait)).join('');
  const phone=rect(21,15,51,6,trait,'none',3)+rect(15,35,63,60,facade,trait)+path('M21 85l15-18 10 10 14-22 12 30z',toit,glace)+
    line(17,108,58,glace)+line(17,122,47)+rect(17,135,55,14,corail,'none')+rect(17,160,55,25,facade,trait);
  return platform(120,392,300,150)+platform(500,429,95,85)+
    flow('M164 408v55l153 58 200-71 46 17v-44',-2)+
    screen(147,171,320,220,web,0)+screen(533,230,93,198,phone,230)+circle(317,521,3)+circle(517,450,3);
}
function commerce() {
  const shop = browserTop(272)+rect(17,42,238,140,facade,trait)+
    rect(26,79,89,87,nuit,glace)+rect(127,79,115,87,nuit,glace)+
    path('M72 79v87M184 79v87','none',trait)+rect(142,104,23,41,facade,trait)+rect(194,104,32,41,facade,trait)+
    Array.from({length:8},(_,i)=>path(`M${17+i*29.75} 44h29.75l-5 32h-29.75z`,i%2===0?corail:toit,trait)).join('')+
    rect(36,139,27,17,corail,'none',2);
  const payment=rect(13,20,104,65,toit,glace,7)+rect(13,34,104,12,ombre,'none',0)+rect(23,58,20,14,corail,'none',2)+check(80,60,.75);
  return platform(142,398,260,150)+platform(480,401,128,100)+
    flow('M276 427v40l112 43 159-48v-43',-1)+
    screen(187,218,272,195,shop,30)+screen(509,278,130,100,payment,240)+
    box(512,394,72,56,350)+box(590,410,62,43,430)+circle(388,510,3);
}
function refonte() {
  const old = browserTop(190)+rect(20,42,150,50,toit,trait)+[107,121,135,149,163].map(y=>line(22,y,142-(y%4)*16)).join('')+
    path('M22 54l30 25 21-14 20 17 28-23 42 21','none',ligne);
  const fresh = browserTop(266)+rect(18,42,230,70,facade,glace)+rect(158,49,81,56,toit,trait)+
    path('M164 98l20-24 13 14 15-25 20 35z',ombre,glace)+line(29,60,101,glace)+line(29,72,77)+rect(30,85,57,14,corail,'none')+
    [20,97,174].map(x=>rect(x,125,72,49,facade,trait)+line(x+9,155,48)+line(x+9,164,37)).join('');
  return platform(54,408,170,100)+platform(321,390,230,130)+
    flow('M172 417v49l100 40 203-70v-51',-1)+
    screen(72,235,190,181,old,0,trait)+screen(365,202,266,188,fresh,250)+
    path('M269 282l69-23m-18-9 18 9-12 17','none',corail,'stroke-width="3" stroke-linejoin="round" stroke-linecap="round"')+
    circle(272,506,3);
}
function maintenance() {
  const shield = path('M105 0l91 38v70c0 60-38 105-91 132C52 213 14 168 14 108V38z',ombre,trait,'transform="translate(13 -9)"')+
    path('M105 0l91 38v70c0 60-38 105-91 132C52 213 14 168 14 108V38z',facade,glace,'stroke-width="2"')+
    path('M105 20l72 30v58c0 45-27 82-72 111-45-29-72-66-72-111V50z',toit,trait)+
    path('M76 109l23 24 48-54','none',corail,'stroke-width="7" stroke-linecap="round" stroke-linejoin="round"');
  const monitor=browserTop(152)+rect(15,40,122,57,facade,trait)+path('M20 72h18l10-17 11 33 11-25 12 9h15l14-17 13 17h8','none',corail,'stroke-width="2" stroke-linejoin="round"')+
    line(18,112,83)+circle(127,112,3,glace);
  return platform(49,412,115,98)+platform(230,393,205,127)+platform(496,412,120,105)+
    flow('M124 415v48l117 44 117-43v-58',-1)+flow('M358 464l135 43 102-40v-62',-4)+
    stack(71,286,125,3)+group(278,147,shield,130)+screen(508,283,152,130,monitor,320)+circle(241,507,3)+circle(493,507,3);
}
const scenes = { logiciel, sites, commerce, refonte, maintenance };
export function sceneMetier(scene) {
  return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 760 570" aria-hidden="true" focusable="false" data-scene="${scene}">${path(grid,'none',grille,'stroke-width=".65" opacity=".8"')}${scenes[scene]()}</svg>`;
}
