/*
| Steam: a small fluid simulation in WebGL2. The chef condenses out of it on load,
| evaporates on scroll, and every [data-steam] heading lets off a puff as it
| appears. [data-rise] elements fade in when they enter the viewport.
|
| Falls back to a still page when WebGL2 is missing, the device is too slow, or
| the visitor asks for reduced motion.
*/
(()=>{
const root=document.documentElement,$=s=>[...document.querySelectorAll(s)],cv=document.getElementById('steam');
const rtl=root.dir!=='ltr';
// Tells the inline guard in the layout that this file loaded, so it leaves .fx alone.
window.STEAM_READY=true;
const calm=matchMedia('(prefers-reduced-motion: reduce)').matches;
const header=document.querySelector('header');addEventListener('scroll',()=>header.classList.toggle('s',scrollY>40),{passive:true});
let gl=null,hf=null;
if(!calm)try{gl=cv.getContext('webgl2',{alpha:true,premultipliedAlpha:true,antialias:false,powerPreference:'high-performance'});hf=gl&&(gl.getExtension('EXT_color_buffer_float')||gl.getExtension('EXT_color_buffer_half_float'))}catch(e){}
const plain=()=>{root.classList.remove('fx');$('[data-rise]').forEach(e=>e.classList.add('on'));cv.style.display='none'};
if(!hf)return plain();
root.classList.add('fx');

const N=`float dn(float a,float b,float x){return 1.-smoothstep(a,b,x);}
float h(vec2 p){p=fract(p*vec2(123.34,456.21));p+=dot(p,p+45.32);return fract(p.x*p.y);}
float n(vec2 p){vec2 i=floor(p),g=fract(p);g=g*g*g*(g*(g*6.-15.)+10.);return mix(mix(h(i),h(i+vec2(1,0)),g.x),mix(h(i+vec2(0,1)),h(i+vec2(1,1)),g.x),g.y);}
float b(vec2 p){float s=0.,a=.5;for(int i=0;i<4;i++){s+=a*n(p);p=mat2(.8,-.6,.6,.8)*p*2.03+5.;a*=.5;}return s;}`;
// how much of the chef has condensed at a point; .y is the moving front that gives off steam
const GATE=`uniform vec4 box;uniform float prog,evap,T,asp;uniform sampler2D chef;
vec2 gate(vec2 u){float nn=b(vec2(u.x*2.6,u.y*3.4+T*.22));float a=(1.-u.y)*.72+nn*.5-.12;float g=smoothstep(a,a+.24,prog*1.22);
float c=u.y*.62+nn*.5-.1;float e=1.-smoothstep(c,c+.26,evap*1.3);return vec2(g*e,g*(1.-g)*4.+(1.-e)*e*4.*g);}
vec4 ch(vec2 u){return u.x<0.||u.x>1.||u.y<0.||u.y>1.?vec4(0):texture(chef,u)*smoothstep(0.,.02,u.x)*dn(.98,1.,u.x);}`;
const H=`#version 300 es
precision highp float;precision highp sampler2D;in vec2 v;out vec4 o;uniform vec2 px;`;
const VS=`#version 300 es
in vec2 p;out vec2 v;void main(){v=p*.5+.5;gl_Position=vec4(p,0,1);}`;
const FS={
adv:`uniform sampler2D q,vel;uniform float dt,asp,sh;uniform vec4 k;void main(){vec2 c=v-dt*texture(vel,v).xy*vec2(1./asp,1.);float e=min(c.y,0.)*22.;c.y-=sh;e+=min(v.y-sh,0.)*70.+min(1.-v.y+sh,0.)*70.;o=texture(q,c)*k*exp(e);}`,
force:`uniform sampler2D vel,dye,cu;uniform float dt,asp,T;uniform vec4 mo;uniform vec2 mv;${N}
void main(){vec2 w=texture(vel,v).xy;vec4 d=texture(dye,v);
float cl=texture(cu,v-vec2(px.x,0)).x,cr=texture(cu,v+vec2(px.x,0)).x,cb=texture(cu,v-vec2(0,px.y)).x,ct=texture(cu,v+vec2(0,px.y)).x,c=texture(cu,v).x;
vec2 e=vec2(abs(ct)-abs(cb),abs(cl)-abs(cr));e/=length(e)+1e-4;w+=e*c*dt*9.;
w.y+=dt*d.y*1.35;vec2 s=vec2(v.x*asp,v.y);float z=.06;
vec2 g=vec2(n(s*3.4+vec2(0.,-T*.5+z))-n(s*3.4+vec2(0.,-T*.5-z)),n(s*3.4+vec2(z,-T*.5))-n(s*3.4-vec2(z,T*.5)))/z;
w+=dt*vec2(g.x,-g.y)*.55*min(d.x*2.,1.);w.x+=dt*(n(vec2(T*.12,3.))-.5)*.22*min(d.x*2.,1.);
vec2 r=(v-mo.xy)*vec2(asp,1.);w+=mv*exp(-dot(r,r)/.006)*mo.z;
w*=exp(-dt*.75);o=vec4(clamp(w,-3.,3.),0,1);}`,
curl:`uniform sampler2D vel;void main(){o=vec4(.5*(texture(vel,v+vec2(px.x,0)).y-texture(vel,v-vec2(px.x,0)).y-texture(vel,v+vec2(0,px.y)).x+texture(vel,v-vec2(0,px.y)).x),0,0,1);}`,
div:`uniform sampler2D vel;void main(){o=vec4(.5*(texture(vel,v+vec2(px.x,0)).x-texture(vel,v-vec2(px.x,0)).x+texture(vel,v+vec2(0,px.y)).y-texture(vel,v-vec2(0,px.y)).y),0,0,1);}`,
jac:`uniform sampler2D pr,dv;void main(){o=vec4((texture(pr,v+vec2(px.x,0)).x+texture(pr,v-vec2(px.x,0)).x+texture(pr,v+vec2(0,px.y)).x+texture(pr,v-vec2(0,px.y)).x-texture(dv,v).x)*.25,0,0,1);}`,
sub:`uniform sampler2D pr,vel;void main(){o=vec4(texture(vel,v).xy-.5*vec2(texture(pr,v+vec2(px.x,0)).x-texture(pr,v-vec2(px.x,0)).x,texture(pr,v+vec2(0,px.y)).x-texture(pr,v-vec2(0,px.y)).x),0,1);}`,
src:`uniform sampler2D dye,mask;uniform float dt,surge,vis;${N}${GATE}
void main(){vec4 d=texture(dye,v);vec2 s=vec2(v.x*asp,v.y);float nz=smoothstep(.34,.7,b(s*7.+vec2(0.,-T*1.1)));
float m=texture(mask,v).x;float add=m*nz*7.;
if(vis>0.){vec2 u=(vec2(v.x,1.-v.y)-box.xy)/box.zw;vec4 c=ch(u);vec2 g=gate(u);
add+=c.a*g.y*(.5+nz)*4.4*(.4+dot(c.rgb,vec3(.4)));
float rim=c.a-ch(u+vec2(0.,-.03)).a;rim=max(-rim,0.);add+=rim*nz*4.*g.x*smoothstep(.24,.5,u.y);
float bx=exp(-pow((u.x-.5)/.62,4.));add+=bx*dn(0.,.17,v.y)*(.12+nz)*3.6*vis*(1.+1.3*dn(0.,1.3,prog));}
add+=surge*dn(0.,.22,v.y)*(.4+nz)*5.;
add/=1.+d.x*d.x*1.3;d.x+=add*dt;d.y+=add*dt*.9;o=d;}`,
show:`uniform sampler2D dye;uniform float vis,settle,lim;uniform vec2 fd;${N}${GATE}
float S5(vec2 r){return .25*(texture(dye,v+vec2(r.x,r.y*.4)).x+texture(dye,v+vec2(-r.x*.4,r.y)).x+texture(dye,v+vec2(-r.x,-r.y*.4)).x+texture(dye,v+vec2(r.x*.4,-r.y)).x);}
void main(){float D=mix(texture(dye,v).x*.42+S5(px*3.)*.33,S5(px*9.),.28)*1.07;vec2 q=px*3.2;float dx=texture(dye,v+vec2(q.x,0)).x-texture(dye,v-vec2(q.x,0)).x,dy=texture(dye,v+vec2(0,q.y)).x-texture(dye,v-vec2(0,q.y)).x;
vec4 c=vec4(0);float cover=0.;
if(vis>0.){vec2 u=(vec2(v.x,1.-v.y)-box.xy)/box.zw;vec2 g=gate(u);float w=1.-g.x;vec2 s=vec2(b(u*vec2(3.,4.)+vec2(0.,T*.5)),b(u*vec2(3.,4.)+vec2(7.,T*.5)))-.47;
vec2 u2=u+s*vec2(.55,.28)*w*w+vec2(-dx,dy)*.010;c=ch(u2);float a=c.a*g.x;float l=dot(c.rgb,vec3(.3,.59,.11));
vec3 col=mix(vec3(l)*vec3(.93,.97,1.),c.rgb,smoothstep(.55,1.,g.x)*settle);
float fade=dn(fd.x,fd.y,u.y+(b(vec2(u.x*4.,u.y*3.+T*.3))-.5)*.16);
a*=fade;c=vec4(col*a,a);cover=c.a*dn(.42,.86,u.y)*settle;}
float A=(1.-exp(-D*D*.6-D*.95))*lim*(1.-cover*.78);
float lit=smoothstep(0.,1.,.5+(-dx*.9-dy*.6)*.95/(D+.35));float fl=dn(0.,.5,v.y)*vis;
vec3 S=mix(vec3(.66,.70,.74),vec3(1.,.975,.94),lit)*(.80+.2*lit);S=mix(S,S*vec3(.86,.96,1.08),fl*.6);
o=vec4(c.rgb*(1.-A)+S*A,c.a+A-c.a*A);o.rgb+=(h(gl_FragCoord.xy+T)-.5)/255.*step(.002,o.a);}`};
const sh=(t,s)=>{const x=gl.createShader(t);gl.shaderSource(x,s);gl.compileShader(x);if(!gl.getShaderParameter(x,gl.COMPILE_STATUS))console.log(gl.getShaderInfoLog(x));return x};
const vs=sh(gl.VERTEX_SHADER,VS),P={};
for(const k in FS){const p=gl.createProgram();gl.attachShader(p,vs);gl.attachShader(p,sh(gl.FRAGMENT_SHADER,H+FS[k]));gl.bindAttribLocation(p,0,'p');gl.linkProgram(p);
const U={},c=gl.getProgramParameter(p,gl.ACTIVE_UNIFORMS);for(let i=0;i<c;i++){const a=gl.getActiveUniform(p,i);U[a.name]=[gl.getUniformLocation(p,a.name),a.type]}P[k]={p,U}}
const quad=gl.createBuffer();gl.bindBuffer(gl.ARRAY_BUFFER,quad);gl.bufferData(gl.ARRAY_BUFFER,new Float32Array([-1,-1,3,-1,-1,3]),gl.STATIC_DRAW);gl.enableVertexAttribArray(0);gl.vertexAttribPointer(0,2,gl.FLOAT,false,0,0);
const tex=(f)=>{const t=gl.createTexture();gl.bindTexture(gl.TEXTURE_2D,t);for(const[k,x]of[[gl.TEXTURE_MIN_FILTER,f],[gl.TEXTURE_MAG_FILTER,gl.LINEAR],[gl.TEXTURE_WRAP_S,gl.CLAMP_TO_EDGE],[gl.TEXTURE_WRAP_T,gl.CLAMP_TO_EDGE]])gl.texParameteri(gl.TEXTURE_2D,k,x);return t};
const fbo=(w,h)=>{const t=tex(gl.LINEAR);gl.texImage2D(gl.TEXTURE_2D,0,gl.RGBA16F,w,h,0,gl.RGBA,gl.HALF_FLOAT,null);const f=gl.createFramebuffer();gl.bindFramebuffer(gl.FRAMEBUFFER,f);gl.framebufferTexture2D(gl.FRAMEBUFFER,gl.COLOR_ATTACHMENT0,gl.TEXTURE_2D,t,0);gl.clearColor(0,0,0,0);gl.clear(gl.COLOR_BUFFER_BIT);return{t,f,w,h}};
const dbl=(w,h)=>{let a=fbo(w,h),b=fbo(w,h);return{get r(){return a},get w(){return b},flip(){[a,b]=[b,a]},free(){for(const x of[a,b]){gl.deleteTexture(x.t);gl.deleteFramebuffer(x.f)}}}};
const run=(k,dst,u,sz)=>{const{p,U}=P[k];gl.useProgram(p);let s=0;gl.bindFramebuffer(gl.FRAMEBUFFER,dst?dst.f:null);gl.viewport(0,0,dst?dst.w:cv.width,dst?dst.h:cv.height);
for(const n in u){const l=U[n];if(!l)continue;const x=u[n];if(l[1]===gl.SAMPLER_2D){gl.activeTexture(gl.TEXTURE0+s);gl.bindTexture(gl.TEXTURE_2D,x);gl.uniform1i(l[0],s++)}else if(typeof x==='number')gl.uniform1f(l[0],x);else gl['uniform'+x.length+'f'](l[0],...x)}gl.drawArrays(gl.TRIANGLES,0,3)};

let W,Hh,asp,dye,vel,pr,cu,dv,box,q=1,items=[];
const mc=document.createElement('canvas'),mx=mc.getContext('2d'),mt=tex(gl.LINEAR);
const slot=document.getElementById('chef');
const linesOf=e=>{const n=e.firstChild,out=[];if(!n||n.nodeType!==3)return out;const g=document.createRange();
for(const m of n.data.matchAll(/\S+/g)){g.setStart(n,m.index);g.setEnd(n,m.index+m[0].length);const b=g.getBoundingClientRect(),l=out[out.length-1];
if(l&&Math.abs(l.top-b.top)<b.height*.5){l.t+=' '+m[0];l.a=Math.min(l.a,b.left);l.b=Math.max(l.b,b.right)}else out.push({t:m[0],a:b.left,b:b.right,top:b.top,h:b.height})}
return out.map(l=>({t:l.t,x:rtl?l.b:l.a,y:l.top+scrollY+l.h/2}))};
const layout=()=>{const r=slot.getBoundingClientRect();box=[r.left,r.top+scrollY,r.width,r.height];
for(const i of items){const b=i.e.getBoundingClientRect();i.y=b.top+scrollY;i.h=b.height;const s=getComputedStyle(i.e);i.font=s;i.fs=parseFloat(s.fontSize);i.lines=linesOf(i.e)}};
const size=()=>{const w=innerWidth,h=innerHeight;if(w===W&&Math.abs(h-Hh)<130&&dye){layout();return}W=w;Hh=h;asp=W/Hh;const d=Math.min(devicePixelRatio||1,1.75)*(q<1?.75:1);cv.width=W*d;cv.height=Hh*d;cv.style.height=Hh+'px';
const S=Math.round(150*Math.sqrt(q)),D=Math.round((W<800?400:470)*q);[dye,vel,pr].forEach(x=>x&&x.free());vel=dbl(Math.round(S*asp),S);pr=dbl(Math.round(S*asp),S);dye=dbl(Math.round(D*asp),D);cu=fbo(Math.round(S*asp),S);dv=fbo(Math.round(S*asp),S);mc.width=Math.round(300*asp);mc.height=300;layout()};
items=$('[data-steam]').map(e=>({e,t:-9,lines:[]}));
let T=0,last=0,surge=0,formed=0,ly=scrollY,mo=[0,0,0,0],mv=[0,0],ready=false,slow=0,cnt=0;
const io=new IntersectionObserver(es=>es.forEach(x=>{if(!x.isIntersecting)return;io.unobserve(x.target);const go=()=>x.target.classList.add('on');const i=items.find(i=>i.e===x.target);if(i)i.t=T;setTimeout(go,i?260:0)}),{rootMargin:'0px 0px -16% 0px'});
$('[data-rise]').forEach(e=>io.observe(e));
$('header a[href^="#"],.copy a[href^="#"],nav.tabs a').forEach(a=>a.addEventListener('click',()=>surge=1));
addEventListener('pointermove',e=>{const x=e.clientX/W,y=1-e.clientY/Hh;if(mo[3]){mv=[mv[0]+(x-mo[0])*asp*5,mv[1]+(y-mo[1])*5];mo[2]=1}mo[0]=x;mo[1]=y;mo[3]=1},{passive:true});
const img=new Image,ct=tex(gl.LINEAR_MIPMAP_LINEAR);img.onload=()=>{gl.bindTexture(gl.TEXTURE_2D,ct);gl.texImage2D(gl.TEXTURE_2D,0,gl.RGBA,gl.RGBA,gl.UNSIGNED_BYTE,img);gl.generateMipmap(gl.TEXTURE_2D);ready=true};img.onerror=plain;img.src=slot.currentSrc||slot.src;
const paint=()=>{const s=mc.height/Hh;mx.globalAlpha=1;mx.globalCompositeOperation='source-over';mx.fillStyle='#000';mx.fillRect(0,0,mc.width,mc.height);mx.globalCompositeOperation='lighter';
for(const i of items){const y=i.y-scrollY;if(y>Hh||y+i.h<0||i.t<0)continue;const a=T-i.t,b=a<1.5?Math.exp(-a*2.1):0;
if(b>.02){mx.globalAlpha=Math.min(1,b*1.15);mx.fillStyle='#fff';mx.font=`${i.font.fontWeight} ${i.fs*s}px ${i.font.fontFamily}`;mx.direction=rtl?'rtl':'ltr';mx.textAlign=rtl?'right':'left';mx.textBaseline='middle';for(const l of i.lines)mx.fillText(l.t,l.x*s,(l.y-scrollY)*s)}}
gl.pixelStorei(gl.UNPACK_FLIP_Y_WEBGL,true);gl.bindTexture(gl.TEXTURE_2D,mt);gl.texImage2D(gl.TEXTURE_2D,0,gl.RGBA,gl.RGBA,gl.UNSIGNED_BYTE,mc);gl.pixelStorei(gl.UNPACK_FLIP_Y_WEBGL,false)};
const frame=now=>{requestAnimationFrame(frame);if(!ready)return;const raw=(now-last)/1000;last=now;const dt=Math.min(raw,1/36);if(dt<=0)return;T+=dt;
if(!window.STEAM_TEST&&++cnt>20){slow=slow?slow+(raw-slow)*.08:raw;if(cnt>70&&slow>.034&&slow<.4){if(q>.5){q=.45;W=0;cnt=0;slow=0;size()}else if(slow>.06){return plain()}}}
const px=o=>[1/o.w,1/o.h];const sy=scrollY,sd=(sy-ly)/Hh;ly=sy;formed+=Math.min(raw,.35);
const prog=Math.min(1.3,Math.max(0,formed-.25)/3.1),evap=Math.min(1,Math.max(0,(sy-Hh*.10)/(Hh*.62))),vis=sy<Hh*1.02?1-Math.min(1,evap*.9):0,settle=Math.min(1,Math.max(0,(formed-2.6)/1.8));
const C={box:[box[0]/W,(box[1]-sy)/Hh,box[2]/W,box[3]/Hh],prog,evap,T,asp,chef:ct,vis};
paint();
run('curl',cu,{px:px(cu),vel:vel.r.t});
run('force',vel.w,{px:px(vel.r),vel:vel.r.t,dye:dye.r.t,cu:cu.t,dt,asp,T,mo,mv});vel.flip();mo[2]=0;mv=[0,0];
run('div',dv,{px:px(dv),vel:vel.r.t});for(let i=0;i<(q<1?8:14);i++){run('jac',pr.w,{px:px(dv),pr:pr.r.t,dv:dv.t});pr.flip()}
run('sub',vel.w,{px:px(dv),pr:pr.r.t,vel:vel.r.t});vel.flip();
run('adv',vel.w,{q:vel.r.t,vel:vel.r.t,dt,asp,sh:sd*.9,k:[1,1,1,1]});vel.flip();
const f=Math.exp(-dt*.62),h=Math.exp(-dt*1.5);run('adv',dye.w,{q:dye.r.t,vel:vel.r.t,dt,asp,sh:sd*.9,k:[f,h,1,1]});dye.flip();
run('src',dye.w,{...C,dye:dye.r.t,mask:mt,dt,surge});dye.flip();surge=surge>.02?surge*Math.exp(-dt*3.2):0;
run('show',null,{...C,px:px(dye.r),dye:dye.r.t,settle,fd:W<821?[.60,.77]:[.76,1.],lim:.86});window.STEAM_T=T};
addEventListener('resize',size);addEventListener('load',layout);document.fonts&&document.fonts.ready.then(layout);new ResizeObserver(layout).observe(document.body);
size();requestAnimationFrame(t=>{last=t;frame(t)});
})();
