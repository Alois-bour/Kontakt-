// Projection axonométrique. Génération au build, sans bibliothèque côté client.
export function quartier(univers = 'commun') {
  let seed=217
  const rand=()=> (seed=seed*16807%2147483647)/2147483647
  const project=(x,y,z=0)=>[420+x-y,334+(x+y)*.46-z].map(Math.round).join(' ')
  const line=(d,c,w=1,extra='')=>`<path d="${d}" stroke="${c}" stroke-width="${w}" fill="none" ${extra}/>`
  const signal='var(--signal)', ice='var(--ville-glace)'
  let grid='',blocks='',lights=''
  for(let n=-600;n<=600;n+=25){
    grid+='M'+project(-650,n)+'L'+project(650,n)+'M'+project(n,-650)+'L'+project(n,650)
  }
  for(const n of [-202,0,202]) for(const dir of [1,-1]){
    const path=(j)=>'M'+project(-510*dir,n+j)+'L'+project(510*dir,n+j)
    const cross=(j)=>'M'+project(n+j,510*dir)+'L'+project(n+j,-510*dir)
    for(const road of [path,cross]){
      let d=road(6*dir)
      lights+=line(road(14*dir),'var(--ville-route)',.75)+line(d,'var(--ville-voie)',.9)
      lights+=line(d,dir>0&&n===0?signal:ice,2.1,`class="kc-trace" pathLength="100" style="animation-delay:calc(var(--kc-dephasage) * -${rand()});animation-duration:calc(var(--kc-trajet-min) + var(--kc-trajet-variation) * ${rand()})"`)
    }
  }
  const relais = []
  function tower(x,y,b,h,mode,service) {
    // Une seule fenêtre orange sur la façade ouest des bâtiments repères.
    const roof=`M0 0L${-b} ${-.46*b}v${-h}l${b} ${-.46*b} ${b} ${.46*b}v${h}Z`
    let s=`<path d="${roof}" fill="var(--ville-ombre)" stroke="var(--ville-contour)"/>`
    for(const sign of [-1,1]){
      const rows=Math.floor(h/(mode===2?16:12)), cols=Math.floor(b/10)
      let lines='',lit='',dim='',accent=''
      for(let j=0;j<cols;j++){
        let dx=b/cols
        lines+='M'+Math.round(j*dx)+' 0V'+h
        for(let i=0;i<rows;i++){
          let dy=h/rows
          if(mode===2&&i<5)continue
          let d='M'+Math.round(j*dx+2)+' '+Math.round(i*dy+2)+'h'+Math.floor(dx-4)+'v'+Math.floor(dy-5)+'h-'+Math.floor(dx-4)+'Z'
          if(rand()<.15){
            if(sign===-1 && !accent && (mode===1 || mode===2 || h>150)){
              accent=d
              // Garder le fil entre les centres des fenêtres, même si la trame change.
              if(univers==='commun' && (mode===2 || x===-126)){
                const u=Math.round(j*dx+2)+Math.floor(dx-4)/2
                const v=Math.round(i*dy+2)+Math.floor(dy-5)/2
                relais.push(project(x-u,y,h-v))
              }
            }
            else lit+=d
          }
          else if(rand()<.38)dim+=d
        }
      }
      for(let i=0;i<rows;i++)lines+='M0 '+Math.round(i*h/rows)+'h'+b
      s+=`<g transform="translate(0 ${-h}) matrix(${sign} -.46 0 1 0 0)">
        <rect width="${b}" height="${h}" fill="url(#kc${sign})"/>
        <path d="${dim}" fill="var(--ville-fenetre)" opacity=".27"/>
        <path class="vitres" d="${lit}" fill="${ice}" opacity="${sign===1?.67:.93}"/>
        ${accent ? `<path d="${accent}" fill="${signal}"/>` : ''}
        ${line(lines,'var(--ville-trame)',.55,'opacity=".65"')}
        ${mode===3 ? boutique(b,h) : ''}
        ${mode===2&&sign===-1?'<path transform="translate(65 18) scale(-.45 .45)" fill="var(--marque)" d="M0 0H34V100H0ZM40 35L68 0H108L68 46H40ZM40 54H68L108 100H68L40 65Z"/>':''}
        ${line('M0 0H'+b+'V'+h,'var(--ville-arete)',1.25)}
      </g>`
    }
    s+=`<path d="M0 ${-h}l${-b} ${-.46*b} ${b} ${-.46*b} ${b} ${.46*b}Z" fill="var(--ville-toit)" stroke="${ice}"/>`
    for(let i=1;i<=3;i++)s+=line('M'+(-b*i/4)+' '+(-h-.46*b*i/4)+'l'+b+' '+(-.46*b),'var(--ville-ligne)',.65)
    if(h>145)s+=line('M0 '+(-h-b*.46)+'v-38m-5 38v-21','var(--ville-antenne)',1)+line('M0 '+(-h-b*.46-38)+'v-5',ice,2)
    return `<g transform="translate(${project(x,y)})"><g class="kc-rise${service ? ` tour-${service}` : ''}" style="animation-delay:calc(var(--kc-decalage) * ${x+y+380})">${s}</g></g>`
  }
  // Façade dans le repère local de chaque face du bâtiment.
  function boutique(b,h) {
    const largeur = b / 8
    let store = ''
    for (let i=0; i<8; i++) {
      store += `<path d="M${i*largeur} 0h${largeur}l4 10v4h-${largeur}v-4Z" fill="${i%2 ? 'var(--kc-nuit)' : ice}" stroke="${ice}" stroke-width=".7"/>`
    }
    return `<g transform="translate(0 ${h-56})">
      <rect width="${b}" height="56" fill="var(--kc-horizon)" stroke="${ice}"/>
      <rect x="4" y="16" width="${b-8}" height="36" fill="var(--kc-rue)" opacity=".8"/>
      ${line('M'+b*.36+' 15v38M'+b*.68+' 15v38M2 25h'+(b-4),'var(--kc-nuit)',3)}
      ${store}
    </g>`
  }
  const rue = [
    [-140,-132,54,104],[-51,-134,40,125],[-132,-46,45,91],
    [-44,-44,74,130,2],[92,-91,72,98,3],[-100,96,79,85,3],
    [76,75,60,74,3],[155,80,30,40,1],[74,158,30,41,1]]
  const tours = [
    [-145,-148,40,132],[-51,-145,41,176,0,'planning'],
    [-140,-46,41,160,0,'commercial'],[-50,-50,78,243,2,'direction'],
    [90,-110,67,189,0,'administratif'],[-110,85,60,134,0,'stock'],
    [60,60,40,89],[145,55,38,64],[56,145,38,46,1]]
  const ville=[
    [-210,-230,43,78],[-275,-130,45,95],[-110,-282,55,120],
    [-149,-155,34,156],[-52,-140,40,204],[-130,-53,43,135],
    [64,-265,43,135],[55,-138,45,164],[144,-145,41,98],
    [-270,67,47,75],[-144,53,43,73,1],[-51,-49,78,243,2],
    [-46,54,32,63,1],[144,-48,42,128],[55,-48,37,93],
    [-126,140,51,60,1],[-39,142,31,44,1],[67,66,46,74,1],
    [147,57,32,55],[56,148,34,35,1],[147,147,32,34,1]]
  const buildings = univers==='petites' ? rue : univers==='pme' ? tours : ville
  buildings.sort((a,b)=>a[0]+a[1]-b[0]-b[1])
  for(const [x,y,b,h,m,service] of buildings)blocks+=tower(x,y,b,h,m,service)
  const liaison = relais.length===2 ? line('M'+relais.join('L'),signal,1.8,'class="kc-fil" pathLength="1"') : ''
  return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="${univers==='petites' ? '110 23 620 488' : univers==='pme' ? '60 -78 720 565' : '0 -105 840 660'}" aria-hidden="true">
  <defs>
    <linearGradient id="kc-1" x2="0" y2="1"><stop stop-color="var(--ville-ouest-haut)"/><stop offset="1" stop-color="var(--ville-ouest-bas)"/></linearGradient>
    <linearGradient id="kc1" x2="0" y2="1"><stop stop-color="var(--ville-est-haut)"/><stop offset="1" stop-color="var(--ville-est-bas)"/></linearGradient>
  </defs>
  ${line(grid,'var(--ville-grille)',.6)}
  ${lights}${blocks}${liaison}</svg>`
}
