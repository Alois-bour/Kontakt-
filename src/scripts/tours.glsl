// Quartier de verre : chaque pixel lance un rayon vers 15 tours, puis un second pour les reflets.
precision highp float;uniform vec2 C;uniform float S,T,Z,Q;uniform vec3 O,F,U,V;uniform vec4 A[15],B[15];
 float h2(vec2 p){p=fract(p*vec2(123.34,456.21));p+=dot(p,p+45.32);return fract(p.x*p.y);}
 vec3 ciel(vec3 d){float y=max(d.y,0.);vec3 c=mix(vec3(.36,.27,.50),vec3(.13,.17,.40),smoothstep(0.,.28,y));c=mix(c,vec3(.045,.065,.18),smoothstep(.2,.85,y));c+=vec3(.55,.32,.30)*exp(-y*13.)*.55;return c;}
 float tour(vec4 a,vec4 b,vec3 o,vec3 d,out vec3 n,out vec3 l){float c=cos(b.y),s=sin(b.y);o.xz-=a.xy;o=vec3(c*o.x-s*o.z,o.y,s*o.x+c*o.z);d=vec3(c*d.x-s*d.z,d.y,s*d.x+c*d.z);
  vec3 e=1./d,m=vec3(-a.z,-.01,-a.w),M=vec3(a.z,b.x+abs(b.z)*a.z,a.w),t0=(m-o)*e,t1=(M-o)*e,lo=min(t0,t1),hi=max(t0,t1);float tn=max(max(lo.x,lo.y),lo.z),tf=min(min(hi.x,hi.y),hi.z);
  n=tn==lo.x?vec3(-sign(d.x),0.,0.):tn==lo.y?vec3(0.,-sign(d.y),0.):vec3(0.,0.,-sign(d.z));
  vec3 k=normalize(vec3(b.z,1.,0.));float w=k.y*b.x,dn=dot(k,d),t=(w-dot(k,o))/dn;if(dn<0.){if(t>tn){tn=t;n=k;}}else tf=min(tf,t);
  if(tn>tf||tn<.001)return 1e5;l=o+d*tn;return tn;}
 float ville(vec3 o,vec3 d,out vec3 n,out vec3 l,out int id){float t=1e5;id=-1;for(int i=0;i<15;i++){vec3 a,b;float q=tour(A[i],B[i],o,d,a,b);if(q<t){t=q;n=a;l=b;id=i;}}return t;}
 vec3 monde(int id,vec3 n){float y=0.;for(int i=0;i<15;i++)if(i==id)y=B[i].y;float c=cos(y),s=sin(y);return vec3(c*n.x+s*n.z,n.y,-s*n.x+c*n.z);}
 /* façade : trame de vitres, bureaux allumés, arêtes, ascenseurs */
 vec3 facade(int id,vec3 n,vec3 l,vec3 d,float t,vec3 refl){vec4 a,b;for(int i=0;i<15;i++)if(i==id){a=A[i];b=B[i];}
  if(n.y>.5)return mix(vec3(.05,.07,.15),refl,.35);
  bool X=abs(n.x)>.5;float u0=X?l.z:l.x,w=X?a.w:a.z;vec2 g=vec2((u0+w)/(2.*w)*floor(w*15.),l.y*8.),c=floor(g),f=fract(g);float px=t*.0105/S*600.;
  float jx=smoothstep(.06,.06+px*2.,f.x)*smoothstep(.06,.06+px*2.,1.-f.x),jy=smoothstep(.16,.16+px*2.,f.y)*smoothstep(.04,.04+px*2.,1.-f.y);
  float r=h2(c+b.w*7.1+(X?31.:0.)),sel=1.-smoothstep(0.,.5,abs(float(id)-Q));float on=step(mix(.66,.25,sel),r)*step(.04,fract(r*17.+T*.012));
  vec3 lum=mix(vec3(1.,.80,.46),vec3(.62,.82,1.),step(.8,fract(r*9.7)))*(.55+.6*fract(r*5.3));
  float fr=.22+.78*pow(1.-abs(dot(d,monde(id,n))),3.);vec3 v=mix(vec3(.045,.075,.17),refl*1.25,fr)+.07*(.5+.5*cos(6.283*(fr*1.3+l.y*.12+vec3(0.,.33,.67))));
  v=mix(v,lum,on*.86);vec3 col=mix(vec3(.10,.14,.27)*(1.+sel),v,jx*jy);
  float bord=min(w-abs(u0),(b.x-l.y-b.z*(X?l.x:u0))*.8);col+=vec3(.45,.68,1.)*(.55+1.1*sel)*smoothstep(.022+px*.05,.004,bord);
  float as=smoothstep(.055,.03,abs(u0-w*.62*(h2(vec2(b.w,2.))-.5)*2.))*smoothstep(.2,.0,abs(l.y-(.5+.5*sin(T*(.25+.2*h2(vec2(b.w,5.)))+b.w*2.))*b.x*.9))*step(.45,h2(vec2(b.w,9.)));col+=vec3(.8,.92,1.)*as*1.3;
  col+=vec3(1.,.72,.4)*.35*exp(-l.y*5.);return col;}
 void main(){vec2 q=(gl_FragCoord.xy-C)/S;vec3 d=normalize(F*1.8+U*q.x+V*q.y),n,l,o=O;int id;float t=ville(o,d,n,l,id),s=-o.y/d.y;vec3 col;
  if(id>=0&&(s<0.||t<s)){vec3 w=monde(id,n),r=reflect(d,w),p=o+d*t+w*.004,n2,l2;int j;float t2=ville(p,r,n2,l2,j);vec3 re=ciel(r);if(j>=0)re=mix(facade(j,n2,l2,r,t+t2,ciel(vec3(0.,.3,1.)))*.8,re,smoothstep(2.,9.,t2));if(r.y<0.&&j<0)re=vec3(.12,.12,.26);col=facade(id,n,l,d,t,re);col=mix(col,ciel(vec3(0.,.09,1.)),smoothstep(8.,17.,t)*.62);}
  else if(s>0.){vec3 p=o+d*s;vec3 r=vec3(d.x,-d.y,d.z),n2,l2;r.x+=(h2(floor(p.xz*90.))-.5)*.007;int j;float t2=ville(p,r,n2,l2,j);col=vec3(.115,.13,.27);
   if(j>=0)col+=facade(j,n2,l2,r,s+t2,vec3(.1))*.42*exp(-t2*.35);else col+=ciel(r)*.22;vec2 g=abs(fract(p.xz*.5)-.5);col+=vec3(.3,.45,.8)*.18*smoothstep(.02,.0,min(g.x,g.y))*exp(-s*.09);col=mix(col,ciel(vec3(0.,.02,1.)),smoothstep(8.,19.,s));}
  else{col=ciel(d);vec2 g=floor(q*110.);float e=h2(g);col+=step(.9965,e)*smoothstep(.12,.5,d.y)*(.5+.5*sin(T+e*900.))*smoothstep(.4,.1,length(fract(q*110.)-.5));}
  col=1.-exp(-col*1.55);gl_FragColor=vec4(pow(col,vec3(.93)),1.);}
