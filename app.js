'use strict';
/* ===== Normalisation FR + AR ===== */
const norm=s=>s.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'').replace(/[\u064B-\u0652\u0640]/g,'')
 .replace(/[إأآٱ]/g,'ا').replace(/ى/g,'ي').replace(/ة/g,'ه').replace(/[^\p{L}\p{N}\s]/gu,' ');
const STOP=new Set('le la les un une des de du et ou a au aux en est ce ca que qui pour sur dans par je mon ma mes comment ou the is to of in and how do i my من في على الى عن هل كيف اين ما'.split(' '));
const tok=s=>norm(s).split(/\s+/).filter(w=>w.length>1&&!STOP.has(w));
/* ===== BM25 ===== */
class BM25{constructor(docs,k1=1.4,b=.75){this.k1=k1;this.b=b;this.docs=docs.map(tok);this.N=docs.length;
 this.avg=this.docs.reduce((s,d)=>s+d.length,0)/this.N||1;this.df={};this.docs.forEach(d=>new Set(d).forEach(w=>this.df[w]=(this.df[w]||0)+1));}
 score(q){return this.docs.map(d=>{const tf={};d.forEach(w=>tf[w]=(tf[w]||0)+1);let s=0;
  for(const w of q){if(!tf[w])continue;const idf=Math.log(1+(this.N-this.df[w]+.5)/(this.df[w]+.5));
   s+=idf*tf[w]*(this.k1+1)/(tf[w]+this.k1*(1-this.b+this.b*d.length/this.avg));}return s;});}}
/* ===== Textes ===== */
const T={
fr:{brand:'Musée 2006–2046',title:'Musée des réussites de l’Humanité',sub:'Dites-moi ce qui vous attire : je compose une visite à votre mesure.',ph:'Ou écrivez : vaccin, Sahel, 2038…',go:'Envoyer',
 hello:'Bonjour et bienvenue ! Je suis votre guide. Qu’est-ce qui vous attire le plus ?',ask:'Que voulez-vous faire maintenant ?',surprise:'🎲 Surprenez-moi',change:'↩ Changer de sujet',
 intro:r=>`Excellent choix ! Dans « ${r} », voici quelques histoires. Par laquelle voulez-vous commencer ?`,found:q=>`Voilà ce que j’ai trouvé pour « ${q} ».`,notsure:'Je ne suis pas sûr de vous avoir compris. Vouliez-vous dire :',none:'Je n’ai rien trouvé sur ce mot. Choisissez un centre d’intérêt, je vous guide.',
 seem:t=>`Je remarque que vous aimez : ${t}.`,moreRoom:'Encore des pièces de cette salle',other:r=>`Et si on parlait de « ${r} » ?`,future:'🔮 Voir le futur imaginé',futureIntro:'Voici ce que 2046 pourrait nous réserver (fictions).',here:'Voici d’autres histoires.',also:'Cela pourrait aussi vous plaire :',lead:['Je vous raconte.','Voici l’histoire.','Un moment marquant.'],related:'Dans le même esprit :',sim:'Dans le même esprit',
 more:'Voir le détail',less:'Masquer',listen:'Écouter',src:'Source',real:'Réel',fic:'Fiction',on:'En ligne',off:'Hors connexion',priv:'Aucune donnée personnelle ne quitte votre appareil.',clear:'Effacer mes données',
 stats:(n,r)=>`${n} pièces · ${r} salles`,tg:{p:'la planète',v:'la santé',c:'l’univers',t:'la technologie',s:'le savoir',a:'la solidarité et l’Afrique'},
 ty:{decouverte:'Découverte',innovation:'Innovation',invention:'Invention',aventure:'Aventure humaine'},or:{equipe:'Équipe',collectif:'Collectif',savant:'Savant',hasard:'Hasard',inventeur:'Inventeur'},ins:'Insolite'},
en:{brand:'Museum 2006–2046',title:'Museum of Humanity’s Achievements',sub:'Tell me what draws you in: I will build a visit around you.',ph:'Or type: vaccine, Sahel, 2038…',go:'Send',
 hello:'Hello and welcome! I am your guide. What attracts you most?',ask:'What would you like to do now?',surprise:'🎲 Surprise me',change:'↩ Change topic',
 intro:r=>`Great choice! In “${r}”, here are a few stories. Which one shall we start with?`,found:q=>`Here is what I found for “${q}”.`,notsure:'I am not sure I understood. Did you mean:',none:'I found nothing for that word. Pick an interest and I will guide you.',
 seem:t=>`I notice you like: ${t}.`,moreRoom:'More from this room',other:r=>`How about “${r}”?`,future:'🔮 See the imagined future',futureIntro:'Here is what 2046 might hold (fiction).',here:'Here are more stories.',also:'You might also like:',lead:['Let me tell you.','Here is the story.','A landmark moment.'],related:'In the same spirit:',sim:'In the same spirit',
 more:'Show details',less:'Hide',listen:'Listen',src:'Source',real:'Real',fic:'Fiction',on:'Online',off:'Offline',priv:'No personal data leaves your device.',clear:'Clear my data',
 stats:(n,r)=>`${n} exhibits · ${r} rooms`,tg:{p:'the planet',v:'health',c:'the universe',t:'technology',s:'knowledge',a:'solidarity and Africa'},
 ty:{decouverte:'Discovery',innovation:'Innovation',invention:'Invention',aventure:'Human adventure'},or:{equipe:'Team',collectif:'Collective',savant:'Scholar',hasard:'Chance',inventeur:'Inventor'},ins:'Curious'},
ar:{brand:'متحف 2006–2046',title:'متحف إنجازات الإنسانية',sub:'أخبرني بما يشدّك وسأعدّ لك زيارة على مقاسك.',ph:'أو اكتب: لقاح، الساحل، 2038…',go:'إرسال',
 hello:'أهلا بك! أنا مرشدك. ما الذي يشدّك أكثر؟',ask:'ماذا تريد الآن؟',surprise:'🎲 فاجئني',change:'↩ تغيير الموضوع',
 intro:r=>`اختيار رائع! في «${r}» إليك بعض القصص. بأي منها نبدأ؟`,found:q=>`هذا ما وجدته عن «${q}».`,notsure:'لست متأكدا أنني فهمتك. هل تقصد:',none:'لم أجد شيئا لهذه الكلمة. اختر اهتماما وسأرشدك.',
 seem:t=>`ألاحظ أنك تحب: ${t}.`,moreRoom:'المزيد من هذه القاعة',other:r=>`ما رأيك في «${r}»؟`,future:'🔮 شاهد المستقبل المتخيَّل',futureIntro:'هذا ما قد يحمله 2046 (خيال).',here:'إليك قصصا أخرى.',also:'قد يعجبك أيضا:',lead:['سأحكي لك.','إليك القصة.','لحظة بارزة.'],related:'بنفس الروح:',sim:'بنفس الروح',
 more:'عرض التفاصيل',less:'إخفاء',listen:'استمع',src:'المصدر',real:'حقيقي',fic:'خيال',on:'متصل',off:'غير متصل',priv:'لا تغادر أي بيانات شخصية جهازك.',clear:'مسح بياناتي',
 stats:(n,r)=>`${n} معروضات · ${r} قاعات`,tg:{p:'الكوكب',v:'الصحة',c:'الكون',t:'التقنية',s:'المعرفة',a:'التضامن وأفريقيا'},
 ty:{decouverte:'اكتشاف',innovation:'ابتكار',invention:'اختراع',aventure:'مغامرة إنسانية'},or:{equipe:'فريق',collectif:'جماعي',savant:'عالِم',hasard:'صدفة',inventeur:'مخترع'},ins:'طريف'}};
const ICON={'sante':'🩺','climat-et-energie':'🌿','espace':'🌌','numerique-et-ia':'💻','solidarite-et-societe':'🤝','hasards-heureux':'🍀'};
const $=id=>document.getElementById(id),esc=s=>String(s).replace(/[&<>"]/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));
let KB,eng,lang=localStorage.getItem('lang')||'fr',seen=new Set(),prof={},lastSeem='';
const L=()=>T[lang],TH=1.5,LC={fr:'fr-FR',en:'en-US',ar:'ar-SA'};
const L3=v=>Array.isArray(v)?{fr:v[0],en:v[1]||v[0],ar:v[2]||v[0]}:v;
/* ===== Recherche ===== */
function rank(text){const t0=performance.now(),q=tok(text);for(const w of [...q]){const s=KB.synonyms[w];if(s)q.push(...tok(s));}
 const r=eng.score(q).map((s,i)=>[s,i]).filter(x=>x[0]>0).sort((a,b)=>b[0]-a[0]);
 console.log(`[perf] "${text}" ${(performance.now()-t0).toFixed(1)} ms top=${r[0]?r[0][0].toFixed(2):0}`);return r;}
/* ===== Profil d'intérêts ===== */
const score=e=>[...e.tags].reduce((s,c)=>s+(prof[c]||0),0);
const pick=(pred,n)=>KB.entries.filter(e=>pred(e)&&!shown.has(e.id)).sort((a,b)=>score(b)-score(a)||a.year-b.year).slice(0,n);
function bestRoom(k){let best=null,bs=-1;for(const r of Object.keys(KB.rooms)){if(r===k)continue;const u=pick(e=>e.room===r,9);if(!u.length)continue;
 const s=u.reduce((a,e)=>a+score(e),0)/u.length;if(s>bs){bs=s;best=r;}}return best;}
function topTags(){const t=Object.entries(prof).filter(x=>x[1]>=2).sort((a,b)=>b[1]-a[1]).slice(0,2).map(x=>L().tg[x[0]]);return t.join(lang==='ar'?' و ':' / ');}
/* ===== Conversation ===== */
let shown=new Set();
function add(cls,h){const d=document.createElement('div');d.className=cls;d.innerHTML=h;$('chat').append(d);d.scrollIntoView({block:'start',behavior:'smooth'});return d;}
const bot=h=>add('msg bot',h),me=t=>add('msg me',esc(t));
const hook=e=>{const s=e.a[lang];return s.length>95?s.slice(0,s.lastIndexOf(' ',95))+'…':s;};
function list(items){const l=L();items.forEach(e=>shown.add(e.id));
 return '<ul class="topics">'+items.map(e=>`<li><button type="button" class="topic" data-act="open" data-id="${e.id}"><span class="tag y">${e.year}</span><span class="tag ${e.real?'':'f'}">${e.real?l.real:l.fic}</span><b>${esc(e.t[lang])}</b><small>${esc(hook(e))}</small></button></li>`).join('')+'</ul>';}
function btn(t,f){const b=document.createElement('button');b.type='button';b.textContent=t;b.onclick=f;return b;}
function offer(o){$('replies').replaceChildren(...o.map(([t,f])=>btn(t,()=>{me(t);f();})));}
const byY=(a,b)=>a.year-b.year;
function themes(){return [...Object.keys(KB.rooms).map(k=>[`${ICON[k]} ${KB.rooms[k][lang]}`,()=>theme(k)]),[L().surprise,()=>{bot(`<p>${esc(L().here)}</p>${list(pick(()=>true,4).sort(byY))}`);opts(null);}]];}
function start(){$('chat').replaceChildren();bot(`<p>${esc(L().hello)}</p>`);offer(themes());}
function theme(k){const l=L();
 let it=[...pick(e=>e.room===k&&e.real,3),...pick(e=>e.room===k&&!e.real,1)];
 if(!it.length){shown=new Set(seen);it=pick(e=>e.room===k,4);}
 if(!it.length)it=KB.entries.filter(e=>e.room===k).slice(0,4);
 bot(`<p>${esc(l.intro(KB.rooms[k][lang]))}</p>${list(it.sort(byY))}`);opts(k);}
function opts(k){const l=L(),o=[];
 if(k&&pick(e=>e.room===k,1).length)o.push([l.moreRoom,()=>{bot(`<p>${esc(l.here)}</p>${list(pick(e=>e.room===k,4).sort(byY))}`);opts(k);}]);
 const rr=bestRoom(k);if(rr)o.push([l.other(KB.rooms[rr][lang]),()=>theme(rr)]);
 if(pick(e=>!e.real,1).length)o.push([l.future,()=>{bot(`<p>${esc(l.futureIntro)}</p>${list(pick(e=>!e.real,4).sort(byY))}`);opts(k);}]);
 o.push([l.surprise,()=>{bot(`<p>${esc(l.here)}</p>${list(pick(()=>true,4).sort(byY))}`);opts(k);}],[l.change,start]);offer(o);}
function story(e,o={}){const l=L();seen.add(e.id);shown.add(e.id);[...e.tags].forEach(c=>prof[c]=(prof[c]||0)+1);
 let rel=o.rel&&o.rel.length?o.rel:KB.entries.filter(x=>x.id!==e.id&&!seen.has(x.id)).map(x=>[[...x.tags].filter(t=>e.tags.includes(t)).length*2+(x.room===e.room?1:0),x]).sort((a,b)=>b[0]-a[0]).slice(0,3).map(x=>x[1]);
 const tt=topTags(),sm=tt&&tt!==lastSeem&&seen.size>=3?(lastSeem=tt,`<p class="note">${esc(l.seem(tt))}</p>`):'';
 bot(`<div class="tags"><span class="tag y">${e.year}</span><span class="tag ${e.real?'':'f'}">${e.real?l.real:l.fic}</span><span class="tag">${esc(KB.rooms[e.room][lang])}</span><span class="tag ty">${esc(l.ty[e.type]||e.type)}</span><span class="tag org">${esc(l.or[e.origin]||e.origin)}</span>${e.insolite?`<span class="tag ins">✦ ${esc(l.ins)}</span>`:''}</div>
 <h3>${esc(e.t[lang])}</h3><p>${o.lead===false?'':esc(l.lead[e.id%3])+' '}${esc(e.a[lang])}</p><p class="det" hidden>${esc(e.d[lang])}</p>
 <div class="acts"><button type="button" data-act="more" data-id="${e.id}" aria-expanded="false">${l.more}</button><button type="button" data-act="say" data-id="${e.id}" aria-label="${l.listen}">🔊</button></div>
 <span class="src">${l.src} : ${esc(e.src)}</span>${sm}${rel.length?`<p class="also">${esc(l.also)}</p>${list(rel)}`:''}`);
 opts(e.room);}
function search(text){me(text);const r=rank(text),l=L(),good=r.filter(x=>x[0]>=TH).slice(0,4).map(x=>KB.entries[x[1]]);
 if(good.length){bot(`<p>${esc(l.found(text))}</p>`);story(good[0],{lead:false,rel:good.slice(1)});}
 else if(r.length){bot(`<p>${esc(l.notsure)}</p>${list(r.slice(0,3).map(x=>KB.entries[x[1]]))}`);offer(themes());}
 else{bot(`<p>${esc(l.none)}</p>`);offer(themes());}}
/* ===== Voix, langue ===== */
function speak(t){if(!('speechSynthesis' in window))return;const u=new SpeechSynthesisUtterance(t);u.lang=LC[lang];speechSynthesis.cancel();speechSynthesis.speak(u);}
function dictate(){const R=window.SpeechRecognition||window.webkitSpeechRecognition;if(!R)return;const r=new R();r.lang=LC[lang];r.onresult=e=>{$('q').value=e.results[0][0].transcript;$('f').requestSubmit();};r.start();}
function net(){const n=$('net');n.textContent=navigator.onLine?L().on:L().off;n.classList.toggle('off',!navigator.onLine);}
function setLang(x){lang=x;localStorage.setItem('lang',x);const l=L();document.documentElement.lang=x;document.documentElement.dir=x==='ar'?'rtl':'ltr';$('lang').value=x;
 document.querySelectorAll('[data-i]').forEach(el=>el.textContent=l[el.dataset.i]);document.title=l.title;$('q').placeholder=l.ph;$('clear').textContent=l.clear;
 $('stats').textContent=l.stats(KB.entries.length,Object.keys(KB.rooms).length);net();seen.clear();shown.clear();lastSeem='';start();}
async function init(){
 KB=await (await fetch('knowledge.json')).json();
 KB.entries.forEach(e=>{e.t=L3(e.t);e.a=L3(e.a);e.d=L3(e.d);});
 const meta=e=>[T.fr.ty[e.type],T.en.ty[e.type],T.ar.ty[e.type],T.fr.or[e.origin],T.en.or[e.origin],T.ar.or[e.origin],e.insolite?[T.fr.ins,T.en.ins,T.ar.ins].join(' '):''].join(' ');
 eng=new BM25(KB.entries.map(e=>[...Object.values(e.t),...Object.values(e.a),...Object.values(e.d),...Object.values(KB.rooms[e.room]),e.kw,e.year,meta(e)].join(' ')));
 setLang(lang);
 $('f').onsubmit=e=>{e.preventDefault();const v=$('q').value.trim();if(v){search(v);$('q').value='';}};
 $('lang').onchange=e=>setLang(e.target.value);$('mic').onclick=dictate;
 $('clear').onclick=()=>{localStorage.clear();prof={};seen.clear();shown.clear();lastSeem='';start();};
 $('chat').onclick=ev=>{const b=ev.target.closest('button[data-act]');if(!b)return;const e=KB.entries.find(x=>x.id==b.dataset.id);
  if(b.dataset.act==='open'){me(e.t[lang]);story(e);return;}
  if(b.dataset.act==='say')speak(e.t[lang]+'. '+e.a[lang]+' '+e.d[lang]);
  if(b.dataset.act==='more'){const d=b.closest('.msg').querySelector('.det'),o=d.hidden;d.hidden=!o;b.textContent=o?L().less:L().more;b.setAttribute('aria-expanded',o);}};
 addEventListener('online',net);addEventListener('offline',net);
 if('serviceWorker' in navigator)navigator.serviceWorker.register('sw.js');}
init();
