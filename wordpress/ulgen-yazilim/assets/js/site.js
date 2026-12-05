/* Ülgen Yazılım teması — ön yüz.
 * Veriler WordPress panelinden gelir (window.ULGEN_DATA), talepler admin-ajax ile kaydedilir. */
(function(){
"use strict";
const SITE_DATA=window.ULGEN_DATA||{};
const AJAX=window.ULGEN_AJAX||{};
const ICONS={build:'<path d="M3 21h18M5 21V8l7-5 7 5v13M9 21v-6h6v6M9 10h.01M15 10h.01"/>',hotel:'<path d="M3 21V5h12v16M15 9h6v12M7 9h4M7 13h4M7 17h4M3 21h18"/>',cart:'<path d="M3 4h2l2.4 11h10.2L20 7H6.2"/><circle cx="9" cy="19" r="1.5"/><circle cx="17" cy="19" r="1.5"/>',gear:'<circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9l2.1 2.1M17 17l2.1 2.1M4.9 19.1 7 17M17 7l2.1-2.1"/>',loop:'<path d="M17 2l3 3-3 3"/><path d="M4 11V9a4 4 0 0 1 4-4h12M7 22l-3-3 3-3"/><path d="M20 13v2a4 4 0 0 1-4 4H4"/>',flow:'<rect x="3" y="3" width="6" height="6" rx="1"/><rect x="15" y="15" width="6" height="6" rx="1"/><path d="M9 6h5a3 3 0 0 1 3 3v6"/>',mega:'<path d="M3 11v2a1 1 0 0 0 1 1h3l6 4V6L7 10H4a1 1 0 0 0-1 1ZM17 8a5 5 0 0 1 0 8"/>'};

const $=s=>document.querySelector(s);
const esc=v=>String(v).replace(/[&<>"']/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]));
const tl=n=>"₺"+Math.round(n).toLocaleString("tr-TR");
const store={get(k,d){try{return JSON.parse(localStorage.getItem(k))??d}catch(e){return d}},set(k,v){try{localStorage.setItem(k,JSON.stringify(v))}catch(e){}}};
async function copy(text){try{await navigator.clipboard.writeText(text);return true}catch(e){try{const t=document.createElement("textarea");t.value=text;document.body.appendChild(t);t.select();const ok=document.execCommand("copy");t.remove();return ok}catch(_){return false}}}
const wa=msg=>"https://wa.me/"+SITE_DATA.phone+"?text="+encodeURIComponent(msg);
/* talebi WordPress'e gönder (Ülgen Yazılım → Talepler + e-posta/WhatsApp bildirimi) */
function sendLead(type,data){if(!AJAX.ajax)return Promise.resolve(false);const fd=new FormData();fd.append("action","ulgen_submit");fd.append("nonce",AJAX.nonce||"");fd.append("type",type);fd.append("data",JSON.stringify(data));const hp=document.getElementById("fWeb");if(hp&&hp.value)fd.append("website",hp.value);
  return fetch(AJAX.ajax,{method:"POST",body:fd,credentials:"same-origin"}).then(r=>r.json()).then(j=>j&&j.success?true:((j&&j.data&&j.data.message)||false)).catch(()=>false)}
function leadStatus(box,type,data){const host=box.querySelector(".ok")||box;const s=document.createElement("span");s.className="lead-status";s.textContent="Gönderiliyor…";host.insertBefore(s,host.children[1]||null);
  sendLead(type,data).then(res=>{if(res===true){s.textContent="✓ Talebiniz Ülgen Yazılım'a iletildi; en kısa sürede dönüş yapacağız.";s.classList.add("is-ok")}else{s.textContent=(typeof res==="string"?res+" ":"")+"Talep sunucuya ulaşmadı; lütfen WhatsApp ile iletin.";s.classList.add("is-err")}})}
const KV=SITE_DATA.kvkk||{};
function kvkkHtml(id){return KV.required?`<label class="kvkk"><input type="checkbox" id="${id}"><span>${esc(KV.text||"")}${KV.url?` <a href="${esc(KV.url)}" target="_blank" rel="noopener">Aydınlatma metni</a>`:""}</span></label>`:""}
function kvkkOk(id){const c=document.getElementById(id);return !KV.required||(c&&c.checked)}
function downloadIcs(t){const blob=new Blob([ics(t)],{type:"text/calendar;charset=utf-8"});const a=document.createElement("a");a.href=URL.createObjectURL(blob);a.download="ulgen-"+(t.date||"etkinlik")+".ics";document.body.appendChild(a);a.click();setTimeout(()=>{URL.revokeObjectURL(a.href);a.remove()},800)}

/* menü */
$("#burger").addEventListener("click",()=>{const o=$("#menu").classList.toggle("open");$("#burger").setAttribute("aria-expanded",o)});
$("#menu").addEventListener("click",e=>{if(e.target.tagName==="A")$("#menu").classList.remove("open")});
if(!document.getElementById("sols")||!SITE_DATA.saas)return;

/* hero sekmeleri */
document.querySelectorAll(".tabs button").forEach(b=>b.addEventListener("click",()=>{
  document.querySelectorAll(".tabs button").forEach(x=>x.setAttribute("aria-selected",x===b));
  document.querySelectorAll("[data-panel]").forEach(p=>p.hidden=p.dataset.panel!==b.dataset.tab);
}));

/* sayaçlar */
const counters=document.querySelectorAll(".count");
if(!matchMedia("(prefers-reduced-motion: reduce)").matches){counters.forEach(c=>{const to=+c.dataset.to;let i=0;c.textContent="0";const tm=setInterval(()=>{i++;c.textContent=Math.round(to*i/40);if(i>=40)clearInterval(tm)},30)})}

/* tarihçe */
const steps=$("#steps");
steps.innerHTML=SITE_DATA.milestones.map((m,i)=>`<button role="tab" aria-selected="${i===0}" data-i="${i}"><b>${esc(m.y)}</b><span>${esc(m.s)}</span></button>`).join("");
function showM(i){const m=SITE_DATA.milestones[i];steps.querySelectorAll("button").forEach(b=>b.setAttribute("aria-selected",+b.dataset.i===i));
  $("#mdet").innerHTML=`<div><span class="tag">${esc(m.y)} · ${esc(m.s)}</span><h3 style="font-size:clamp(22px,2.6vw,30px);margin:14px 0 12px">${esc(m.t)}</h3><p style="color:var(--ink2)">${esc(m.d)}</p></div><ul>${m.h.map(x=>`<li>${esc(x)}</li>`).join("")}</ul>`}
steps.addEventListener("click",e=>{const b=e.target.closest("button");if(b)showM(+b.dataset.i)});showM(0);

/* çözümler */
let filt="all";
function renderF(){$("#filters").innerHTML=SITE_DATA.categories.map(([k,l])=>`<button aria-pressed="${k===filt}" data-f="${k}">${esc(l)}</button>`).join("")}
function renderS(){const list=SITE_DATA.projects.filter(p=>filt==="all"||p.cat===filt);
  const catName=k=>{const c=SITE_DATA.categories.find(c=>c[0]===k);return c?c[1]:""};
  $("#sols").innerHTML=list.map(p=>`<article class="card sol">${p.image?`<img class="sol-img" src="${esc(p.image)}" alt="${esc(p.title)}" loading="lazy">`:""}<div style="display:flex;justify-content:space-between;align-items:center;gap:8px"><span class="ico"><svg viewBox="0 0 24 24">${ICONS[p.icon]||ICONS.gear}</svg></span><span class="tag">${esc(catName(p.cat))}</span></div><h3>${esc(p.title)}</h3><p>${esc(p.desc)}</p><div class="techs">${p.tech.map(t=>`<span>${esc(t)}</span>`).join("")}</div><button class="more" data-detail="${p.id}">Detayları incele →</button><div class="acts">${p.demoUrl?`<a class="btn" href="${esc(p.demoUrl)}" target="_blank" rel="noopener">Canlı demoyu aç</a>`:`<button class="btn" data-detail="${p.id}">Kapsamı gör</button>`}<a class="btn pri" href="#iletisim" data-demo="${esc(p.form)}">Özel demo talep et</a></div></article>`).join("")}
$("#filters").addEventListener("click",e=>{const b=e.target.closest("button");if(!b)return;filt=b.dataset.f;renderF();renderS()});
renderF();renderS();

/* modal */
const modal=$("#modal");let lastFocus=null;
function openModal(html){lastFocus=document.activeElement;$("#mBody").innerHTML=html;modal.hidden=false;$("#mClose").focus()}
function closeModal(){modal.hidden=true;lastFocus&&lastFocus.focus()}
$("#mClose").addEventListener("click",closeModal);modal.addEventListener("click",e=>{if(e.target===modal)closeModal()});
document.addEventListener("keydown",e=>{if(e.key==="Escape"&&!modal.hidden)closeModal()});
function detail(id){const p=SITE_DATA.projects.find(x=>x.id===id);
  openModal(`<span class="tag">${esc(p.tech.join(" · "))}</span><h3 id="mTitle" style="font-size:26px;margin:12px 0">${esc(p.title)}</h3><p style="color:var(--ink2);margin-bottom:16px">${esc(p.desc)}</p><h4 style="margin-bottom:8px">Kapsam ve kazanımlar</h4><ul>${p.features.map(f=>`<li>${esc(f)}</li>`).join("")}</ul><p style="margin-top:16px;padding:14px;border-radius:12px;background:var(--mint)"><b style="color:var(--em2)">Örnek senaryo: </b>${esc(p.scenario)}</p><div style="display:flex;flex-wrap:wrap;gap:10px;margin-top:20px">${p.demoUrl?`<a class="btn" href="${esc(p.demoUrl)}" target="_blank" rel="noopener">Canlı demoyu aç</a>`:""}<a class="btn pri" href="#iletisim" data-demo="${esc(p.form)}">Bu çözüm için demo / teklif al</a></div>`)}

/* demo ön seçimi (tüm data-demo bağlantıları) */
document.addEventListener("click",e=>{
  const d=e.target.closest("[data-detail]");if(d){detail(d.dataset.detail);return}
  const a=e.target.closest("[data-demo]");if(a){if(!modal.hidden)closeModal();const v=a.dataset.demo;if(v){$("#fSol").value=v;if(!$("#fNote").value)$("#fNote").value=`Merhaba Onur Bey, "${v}" için demo ve teklif talep ediyoruz.`}setTimeout(()=>$("#fName").focus({preventScroll:true}),450)}
});

/* SaaS paketleri */
let seg=SITE_DATA.saas.segments[0].id,bill="m";
const money=n=>"₺"+n.toLocaleString("tr-TR");
function renderSaas(){const S=SITE_DATA.saas.segments.find(x=>x.id===seg);
  $("#segs").innerHTML=SITE_DATA.saas.segments.map(x=>`<button role="tab" aria-pressed="${x.id===seg}" data-seg="${x.id}">${esc(x.name)}</button>`).join("");
  $("#segd").innerHTML=`<div style="display:grid;gap:8px;max-width:76ch"><p><b style="color:var(--ink)">${esc(S.name)}:</b> ${esc(S.desc)}</p>${S.example?`<p class="ex"><b>Örnek proje:</b> ${esc(S.example)}</p>`:""}</div>${S.demoUrl?`<a class="btn" href="${esc(S.demoUrl)}" target="_blank" rel="noopener">${esc(S.name)} demosunu aç ↗</a>`:""}`;
  $("#plans").innerHTML=S.plans.map(pl=>{const mo=bill==="m"?pl.monthly:Math.round(pl.monthly*10/12);const total=pl.monthly*10;
    return `<article class="card plan${pl.top?" top":""}">${pl.top?`<span class="badge">Premium üyelik</span>`:""}<h3>${esc(pl.name)}</h3><p class="note" style="font-size:15px">${esc(pl.who)}</p><div class="price"><b>${money(mo)}</b><span>/ ay</span></div><div class="sub">${bill==="y"?`Yıllık ${money(total)} olarak faturalanır`:`Yıllık ödemede ${money(Math.round(pl.monthly*10/12))} / ay`}</div><ul>${pl.features.map(f=>`<li>${esc(f)}</li>`).join("")}</ul><div class="acts"><button class="btn pri" type="button" data-trial="${esc(S.id)}" data-plan="${esc(pl.name)}">14 gün ücretsiz dene</button><button class="btn" type="button" data-randevu="${esc(S.id)}" data-plan="${esc(pl.name)}">Tanıtım randevusu</button>${S.demoUrl?`<a class="btn" href="${esc(S.demoUrl)}" target="_blank" rel="noopener">Demoyu incele</a>`:""}</div></article>`}).join("")}
$("#segs").addEventListener("click",e=>{const b=e.target.closest("button");if(!b)return;seg=b.dataset.seg;renderSaas()});
$("#bill").addEventListener("click",e=>{const b=e.target.closest("button");if(!b)return;bill=b.dataset.b;$("#bill").querySelectorAll("button").forEach(x=>x.setAttribute("aria-pressed",x===b));renderSaas()});
renderSaas();

/* hizmet & eğitim fiyatları */
let svc=SITE_DATA.services[0].id;
function renderSvc(){const C=SITE_DATA.services.find(x=>x.id===svc);
  $("#svtabs").innerHTML=SITE_DATA.services.map(x=>`<button role="tab" aria-pressed="${x.id===svc}" data-svc="${x.id}">${esc(x.name)}</button>`).join("");
  $("#svgrid").innerHTML=C.items.map(it=>{let cta;
    if(it.cta==="egitim")cta=`<a class="btn pri" href="#egitim">Takvimden kayıt ol</a>`;
    else if(it.cta==="randevu")cta=`<button class="btn pri" type="button" data-randevu="" data-plan="${esc(it.name)}">Görüşme randevusu</button>`;
    else if(it.cta==="trial")cta=`<button class="btn pri" type="button" data-trial="${esc(it.seg)}" data-plan="${esc(it.name)}">14 gün ücretsiz dene</button>`;
    else cta=`<a class="btn pri" href="#iletisim" data-demo="${esc(it.form||"")}">Teklif al</a>`;
    return `<article class="card sv"><h3>${esc(it.name)}</h3><div class="pr"><b>₺${it.price.toLocaleString("tr-TR")}</b><span>/ ${esc(it.unit)}</span></div><ul>${it.features.map(f=>`<li>${esc(f)}</li>`).join("")}</ul><div class="acts">${cta}</div></article>`}).join("");
  $("#svnote").textContent=C.note}
$("#svtabs").addEventListener("click",e=>{const b=e.target.closest("button");if(!b)return;svc=b.dataset.svc;renderSvc()});
renderSvc();

/* 14 günlük ücretsiz deneme */
function openTrial(segId,plan){const S=SITE_DATA.saas.segments.find(x=>x.id===segId);const prod=S?"YAPIOS – "+S.name:(segId==="otel"?"Ülgen Otel & POS":"YAPIOS");
  openModal(`<span class="tag">14 gün ücretsiz · kredi kartı gerekmez</span><h3 id="mTitle" style="font-size:24px;margin:12px 0 6px">${esc(prod)} deneme hesabı</h3><p class="note" style="font-size:15px;margin-bottom:18px">${esc(plan||"")} paketi 14 gün boyunca tüm özellikleriyle açılır. Hesabınızı 1 iş günü içinde kurup bilgilerini iletiyoruz.</p>
  <form id="trF" style="display:grid;gap:16px" novalidate>
   <div class="two"><label class="f">Ad soyad <em>*</em><input id="trN" autocomplete="name"></label><label class="f">Firma <em>*</em><input id="trC" autocomplete="organization"></label></div>
   <div class="two"><label class="f">Telefon <em>*</em><input id="trP" type="tel" autocomplete="tel"></label><label class="f">E-posta <em>*</em><input id="trE" type="email" autocomplete="email"></label></div>
   <label class="f">Ekip büyüklüğü<select id="trS"><option>1–5 kişi</option><option>6–15 kişi</option><option>16–50 kişi</option><option>50+ kişi</option></select></label>
   ${kvkkHtml("trK")}
   <p id="trErr" class="note" hidden style="color:#b42318"></p>
   <button class="btn pri" type="submit">Deneme hesabımı oluştur</button></form><div id="trOk"></div>`);
  $("#trF").addEventListener("submit",se=>{se.preventDefault();const r={prod,plan:plan||"",name:$("#trN").value.trim(),co:$("#trC").value.trim(),tel:$("#trP").value.trim(),mail:$("#trE").value.trim(),size:$("#trS").value,at:new Date().toLocaleString("tr-TR")};
    const miss=[];if(!r.name)miss.push("ad soyad");if(!r.co)miss.push("firma");if(r.tel.replace(/\D/g,"").length<10)miss.push("telefon");if(!/^\S+@\S+\.\S+$/.test(r.mail))miss.push("geçerli e-posta");
    if(!kvkkOk("trK"))miss.push("KVKK onayı");if(miss.length){$("#trErr").textContent="Lütfen doldurun: "+miss.join(", ")+".";$("#trErr").hidden=false;return}
    const l=store.get("ulgen_trial",[]);l.push(r);store.set("ulgen_trial",l);
    const msg=`Merhaba Onur Bey, 14 günlük ücretsiz deneme hesabı talep ediyorum.\nÜrün: ${r.prod}${r.plan?"\nPaket: "+r.plan:""}\nFirma: ${r.co}\nAd: ${r.name}\nTelefon: ${r.tel}\nE-posta: ${r.mail}\nEkip: ${r.size}`;
    $("#trF").remove();$("#trOk").innerHTML=`<div class="ok"><b>Deneme talebiniz alındı, ${esc(r.name)}.</b><span class="note" style="font-size:14px">Hesabınız kurulunca giriş bilgileri ${esc(r.mail)} adresine gönderilecek. Dilerseniz WhatsApp'tan da yazabilirsiniz.</span><div class="acts"><a class="btn" href="${wa(msg)}" target="_blank" rel="noopener">WhatsApp'tan yaz</a><button class="btn" type="button" data-randevu="${esc(segId||"")}" data-plan="${esc(plan||"")}">Kurulum görüşmesi planla</button></div></div>`;
    leadStatus($("#trOk"),"deneme",{name:r.name,co:r.co,tel:r.tel,mail:r.mail,topic:r.prod,plan:r.plan,size:r.size,kvkk:KV.required?1:""})});
  setTimeout(()=>$("#trN").focus(),50)}
document.addEventListener("click",e=>{const b=e.target.closest("[data-trial]");if(b){e.stopPropagation();openTrial(b.dataset.trial,b.dataset.plan)}},true);

/* randevu (tanıtım / demo görüşmesi) */
const GUN=["Paz","Pzt","Sal","Çar","Per","Cum","Cmt"];
function workDays(n){const out=[];const d=new Date();d.setHours(12,0,0,0);while(out.length<n){d.setDate(d.getDate()+1);if(d.getDay()%6)out.push(new Date(d))}return out}
const ymd=d=>`${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,"0")}-${String(d.getDate()).padStart(2,"0")}`;
function openRandevu(segId,plan){const S=SITE_DATA.saas.segments.find(x=>x.id===segId);const days=workDays(10);let day=null,slot=null;
  const opts=[...SITE_DATA.saas.segments.map(x=>"YAPIOS – "+x.name),...SITE_DATA.formOptions];
  const pre=S?("YAPIOS – "+S.name):"";
  openModal(`<span class="tag">Online veya yüz yüze · 45 dk</span><h3 id="mTitle" style="font-size:24px;margin:12px 0 6px">Tanıtım ve demo randevusu</h3><p class="note" style="font-size:15px;margin-bottom:18px">${plan?esc(plan)+" paketi için":"Size uygun gün ve saati seçin;"} Onur Dikmen ile birebir görüşme planlayın.</p>
  <form id="rvF" style="display:grid;gap:16px" novalidate>
   <label class="f">Konu<select id="rvT">${opts.map(o=>`<option${o===pre?" selected":""}>${esc(o)}</option>`).join("")}</select></label>
   <div><div class="f" style="margin-bottom:8px">Gün <em>*</em></div><div class="slots days" id="rvD">${days.map(d=>`<button type="button" data-d="${ymd(d)}">${GUN[d.getDay()]}<small>${d.getDate()} ${AY[d.getMonth()]}</small></button>`).join("")}</div></div>
   <div><div class="f" style="margin-bottom:8px">Saat <em>*</em></div><div class="slots" id="rvS">${SITE_DATA.saas.slots.map(t=>`<button type="button" data-t="${t}">${t}</button>`).join("")}</div></div>
   <div class="two"><label class="f">Görüşme şekli<select id="rvW"><option>Online (Google Meet / Zoom)</option><option>Yüz yüze – Ordu ofis</option><option>Yüz yüze – firmanızda</option></select></label><label class="f">Firma <em>*</em><input id="rvC" autocomplete="organization"></label></div>
   <div class="two"><label class="f">Ad soyad <em>*</em><input id="rvN" autocomplete="name"></label><label class="f">Telefon <em>*</em><input id="rvP" type="tel" autocomplete="tel"></label></div>
   <label class="f">E-posta<input id="rvM" type="email" autocomplete="email"></label>
   ${kvkkHtml("rvK")}
   <p id="rvE" class="note" hidden style="color:#b42318"></p>
   <button class="btn pri" type="submit">Randevuyu oluştur</button></form><div id="rvOk"></div>`);
  const pick=(box,attr,set)=>$(box).addEventListener("click",e=>{const b=e.target.closest("button");if(!b)return;$(box).querySelectorAll("button").forEach(x=>x.setAttribute("aria-pressed",x===b));set(b.dataset[attr])});
  pick("#rvD","d",v=>day=v);pick("#rvS","t",v=>slot=v);
  $("#rvF").addEventListener("submit",se=>{se.preventDefault();const r={topic:$("#rvT").value,day,slot,way:$("#rvW").value,co:$("#rvC").value.trim(),name:$("#rvN").value.trim(),tel:$("#rvP").value.trim(),mail:$("#rvM").value.trim(),plan:plan||"",at:new Date().toLocaleString("tr-TR")};
    const miss=[];if(!day)miss.push("gün");if(!slot)miss.push("saat");if(!r.co)miss.push("firma");if(!r.name)miss.push("ad soyad");if(r.tel.replace(/\D/g,"").length<10)miss.push("telefon");
    if(!kvkkOk("rvK"))miss.push("KVKK onayı");if(miss.length){$("#rvE").textContent="Lütfen seçin / doldurun: "+miss.join(", ")+".";$("#rvE").hidden=false;return}
    const l=store.get("ulgen_randevu",[]);l.push(r);store.set("ulgen_randevu",l);
    const tr=day.split("-").reverse().join(".");const ev={id:"rv"+Date.now(),title:"Ülgen Yazılım tanıtım – "+r.topic,desc:r.topic+(r.plan?" ("+r.plan+")":"")+" · "+r.way,date:day,time:slot,hours:.75,format:r.way};
    const msg=`Merhaba Onur Bey, tanıtım randevusu talep ediyorum.\nKonu: ${r.topic}${r.plan?"\nPaket: "+r.plan:""}\nTarih: ${tr} ${slot}\nŞekil: ${r.way}\nFirma: ${r.co}\nAd: ${r.name}\nTelefon: ${r.tel}`;
    $("#rvF").remove();$("#rvOk").innerHTML=`<div class="ok"><b>${tr} ${esc(slot)} için randevu talebiniz alındı.</b><span class="note" style="font-size:14px">Ülgen Yazılım randevuyu teyit edip görüşme bağlantısını iletecek. Dilerseniz WhatsApp'tan da yazabilirsiniz.</span><div class="acts"><a class="btn" href="${wa(msg)}" target="_blank" rel="noopener">WhatsApp'tan yaz</a><a class="btn" href="${gcal(ev)}" target="_blank" rel="noopener">Google Takvim'e ekle</a><button class="btn" type="button" id="rvIcs">Outlook / Apple takvimine ekle (.ics)</button></div></div>`;
    $("#rvIcs").addEventListener("click",()=>downloadIcs(ev));
    leadStatus($("#rvOk"),"randevu",{name:r.name,co:r.co,tel:r.tel,mail:r.mail,topic:r.topic,plan:r.plan,when:tr+" "+slot,way:r.way,kvkk:KV.required?1:""})});
}
document.addEventListener("click",e=>{const b=e.target.closest("[data-randevu]");if(b){e.stopPropagation();openRandevu(b.dataset.randevu,b.dataset.plan)}},true);
/* demo sitelerinden dönüş: ...#randevu veya #randevu-muteahhit */
function hashRandevu(){const h=location.hash.slice(1);if(h==="randevu"||h.startsWith("randevu-"))setTimeout(()=>openRandevu(h.slice(8),""),0)}
addEventListener("hashchange",hashRandevu);

/* eğitim takvimi */
const AY=["Oca","Şub","Mar","Nis","May","Haz","Tem","Ağu","Eyl","Eki","Kas","Ara"];
const utc=(t,addH=0)=>{const d=new Date(`${t.date}T${t.time}:00+03:00`);d.setTime(d.getTime()+addH*3600e3);return d.toISOString().replace(/[-:]/g,"").replace(/\.\d{3}/,"")};
const gcal=t=>"https://calendar.google.com/calendar/render?action=TEMPLATE&text="+encodeURIComponent(t.title+" | Ülgen Yazılım")+"&dates="+utc(t)+"/"+utc(t,t.hours)+"&details="+encodeURIComponent(t.desc+"\nFormat: "+t.format+"\nİletişim: +"+SITE_DATA.phone)+"&location="+encodeURIComponent(t.format==="Online"?"Online":"Kurum içi");
const ics=t=>["BEGIN:VCALENDAR","VERSION:2.0","PRODID:-//Ulgen Yazilim//TR","BEGIN:VEVENT","UID:"+t.id+"@ulgenyasilim.com.tr","DTSTAMP:"+utc(t),"DTSTART:"+utc(t),"DTEND:"+utc(t,t.hours),"SUMMARY:"+t.title+" - Ülgen Yazılım","DESCRIPTION:"+t.desc+" Format: "+t.format,"LOCATION:"+t.format,"END:VEVENT","END:VCALENDAR"].join("\r\n");
function renderCal(){const regs=store.get("ulgen_regs",[]);
  $("#cal").innerHTML=SITE_DATA.trainings.map(t=>{const [y,m,d]=t.date.split("-");const taken=t.taken||0;const full=t.seats&&taken>=t.seats;const mine=regs.some(r=>r.id===t.id);
    return `<article class="card ev"><div class="date"><b>${+d}</b><span>${AY[+m-1]} ${y}</span></div><div><h3>${esc(t.title)}</h3><p>${esc(t.desc)}</p><div class="meta"><span>${esc(t.time)}</span><span>${esc(t.dur)}</span><span style="font-weight:700;color:var(--em2)">₺${t.price.toLocaleString("tr-TR")} / kişi</span><span class="${t.format==="Online"?"on":"ff"}">${esc(t.format)}</span></div></div><div class="acts"><button class="btn ${mine||full?"":"pri"}" data-reg="${t.id}" ${full&&!mine?"disabled":""}>${mine?"Kaydınız alındı ✓":full?"Kontenjan doldu":"Eğitime kayıt ol"}</button><span class="seats">Kontenjan: ${t.seats} kişi${taken&&!full?` · ${t.seats-taken} yer kaldı`:""}</span></div></article>`}).join("")}
$("#cal").addEventListener("click",e=>{const b=e.target.closest("[data-reg]");if(!b)return;const t=SITE_DATA.trainings.find(x=>x.id===b.dataset.reg);
  openModal(`<span class="tag">${esc(t.format)} · ${esc(t.dur)}</span><h3 id="mTitle" style="font-size:24px;margin:12px 0 6px">${esc(t.title)}</h3><p class="note" style="font-size:15px;margin-bottom:18px">${esc(t.date.split("-").reverse().join("."))} · ${esc(t.time)}</p><form id="regF" style="display:grid;gap:14px" novalidate><label class="f">Ad soyad <em>*</em><input id="rN" required autocomplete="name"></label><label class="f">E-posta <em>*</em><input id="rE" type="email" required autocomplete="email"></label><label class="f">Telefon<input id="rP" type="tel" autocomplete="tel"></label><label class="f">Kurum<input id="rC" autocomplete="organization"></label>${kvkkHtml("rK")}<p id="rErr" class="note" hidden style="color:#b42318"></p><button class="btn pri" type="submit">Kaydı tamamla</button></form><div id="regOk"></div>`);
  $("#regF").addEventListener("submit",ev=>{ev.preventDefault();const n=$("#rN").value.trim(),m=$("#rE").value.trim(),c=$("#rC").value.trim(),ph=$("#rP").value.trim();
    if(!n||!/^\S+@\S+\.\S+$/.test(m)||!kvkkOk("rK")){$("#rErr").textContent=kvkkOk("rK")?"Lütfen ad soyad ve geçerli bir e-posta girin.":"Lütfen KVKK onay kutusunu işaretleyin.";$("#rErr").hidden=false;return}
    const regs=store.get("ulgen_regs",[]);regs.push({id:t.id,n,m,c,at:new Date().toLocaleString("tr-TR")});store.set("ulgen_regs",regs);renderCal();
    const msg=`Merhaba Onur Bey, "${t.title}" (${t.date.split("-").reverse().join(".")} ${t.time}) eğitimine kayıt olmak istiyorum.\nAd: ${n}\nE-posta: ${m}${c?"\nKurum: "+c:""}`;
    $("#regF").remove();$("#regOk").innerHTML=`<div class="ok"><b>Kaydınız alındı, ${esc(n)}.</b><span class="note" style="font-size:14px">Katılım bağlantısı ve ödeme bilgileri e-postanıza gönderilecek. Sorunuz varsa WhatsApp'tan yazabilirsiniz.</span><div class="acts"><a class="btn" href="${wa(msg)}" target="_blank" rel="noopener">WhatsApp'tan yaz</a><a class="btn" href="${gcal(t)}" target="_blank" rel="noopener">Google Takvim'e ekle</a><button class="btn" type="button" id="icsBtn">Outlook / Apple takvimine ekle (.ics)</button></div></div>`;
    $("#icsBtn").addEventListener("click",()=>downloadIcs(t));
    leadStatus($("#regOk"),"egitim",{name:n,mail:m,co:c,tel:ph,egitim_id:t.pid,kvkk:KV.required?1:""})});
  setTimeout(()=>$("#rN").focus(),50)});
renderCal();

/* referanslar */
/* logo dosyası varsa (logos/ klasörü) yazı yerine logoyu göster */
function withLogo(el){const img=el.querySelector("img[data-logo]");if(!img)return;img.addEventListener("load",()=>{const t=img.parentElement.querySelector(".wm");if(t)t.hidden=true;img.hidden=false});img.addEventListener("error",()=>img.remove());img.src=img.dataset.logo}
$("#logos").innerHTML=SITE_DATA.refs.map(r=>`<a href="#referanslar" aria-label="${esc(r.n)}"><img data-logo="${esc(r.logo||"")}" alt="${esc(r.n)} logosu" hidden><span class="wm">${esc(r.n)}</span></a>`).join("");
$("#refs").innerHTML=SITE_DATA.refs.map(r=>`<article class="card ref${r.wide?" wide":""}"><div class="lg">${r.logo?`<img data-logo="${esc(r.logo)}" alt="${esc(r.n)} logosu" hidden>`:""}<span class="wm">${esc(r.n)}</span></div><div class="rb"><div class="h"><b>${r.url?`<a href="${esc(r.url)}" target="_blank" rel="noopener nofollow">${esc(r.n)}</a>`:esc(r.n)}</b><span class="tag">${esc(r.k)}</span></div><p>${esc(r.d)}</p><div class="techs">${r.tags.map(t=>`<span>${esc(t)}</span>`).join("")}</div></div></article>`).join("");
document.querySelectorAll("#logos a,#refs .ref").forEach(el=>{if(el.querySelector("img[data-logo]")?.dataset.logo)withLogo(el)});

/* kartvizit kopyalama */
document.querySelectorAll("[data-copy]").forEach(b=>b.addEventListener("click",async()=>{const ok=await copy(b.dataset.copy);const t=$("#toast");t.textContent=ok?`${b.dataset.label} kopyalandı: ${b.dataset.copy}`:`${b.dataset.label}: ${b.dataset.copy}`;t.hidden=false;clearTimeout(t._h);t._h=setTimeout(()=>t.hidden=true,2600)}));

/* demo talep formu */
if($("#fErr")&&KV.required)$("#fErr").insertAdjacentHTML("beforebegin",kvkkHtml("fK"));
$("#fSol").innerHTML=SITE_DATA.formOptions.map(o=>`<option>${esc(o)}</option>`).join("");
function renderMine(){if(!$("#mine"))return;const l=store.get("ulgen_demo",[]);$("#mine").hidden=!l.length;$("#mineList").innerHTML=l.slice().reverse().map(r=>`<li><b>${esc(r.sol)}</b> — ${esc(r.co)} · ${esc(r.at)}</li>`).join("")}
$("#demoForm").addEventListener("submit",e=>{e.preventDefault();
  const r={name:$("#fName").value.trim(),co:$("#fCo").value.trim(),tel:$("#fTel").value.trim(),mail:$("#fMail").value.trim(),sol:$("#fSol").value,when:$("#fWhen").value,note:$("#fNote").value.trim(),at:new Date().toLocaleString("tr-TR")};
  const miss=[];if(!r.name)miss.push("ad soyad");if(!r.co)miss.push("firma adı");if(r.tel.replace(/\D/g,"").length<10)miss.push("telefon");if(!/^\S+@\S+\.\S+$/.test(r.mail))miss.push("geçerli e-posta");
  if(!kvkkOk("fK"))miss.push("KVKK onayı");if(miss.length){$("#fErr").textContent="Lütfen şunları doldurun: "+miss.join(", ")+".";$("#fErr").hidden=false;return}
  $("#fErr").hidden=true;const l=store.get("ulgen_demo",[]);l.push(r);store.set("ulgen_demo",l);
  const when=r.when?new Date(r.when).toLocaleString("tr-TR",{dateStyle:"medium",timeStyle:"short"}):"esnek";
  const msg=`Merhaba Onur Bey,\nDemo talebi: ${r.sol}\nAd: ${r.name}\nFirma: ${r.co}\nTelefon: ${r.tel}\nE-posta: ${r.mail}\nTercih edilen zaman: ${when}${r.note?"\nNot: "+r.note:""}`;
  $("#fOk").hidden=false;$("#fOk").innerHTML=`<div class="ok"><b>Teşekkürler, Sayın ${esc(r.name)}.</b><span class="note" style="font-size:14px">${esc(r.co)} adına “${esc(r.sol)}” talebiniz alındı. Acil durumlar için WhatsApp'tan da yazabilirsiniz.</span><div class="acts"><a class="btn" href="${wa(msg)}" target="_blank" rel="noopener">WhatsApp'tan yaz</a><button class="btn" type="button" id="cpMsg">Mesajı kopyala</button></div></div>`;
  $("#cpMsg").addEventListener("click",async()=>{const ok=await copy(msg);$("#cpMsg").textContent=ok?"Kopyalandı":"Kopyalanamadı"});
  leadStatus($("#fOk"),"demo",{name:r.name,co:r.co,tel:r.tel,mail:r.mail,topic:r.sol,when:r.when?when:"",note:r.note,kvkk:KV.required?1:""});
  e.target.reset();renderMine()});
if($("#copyCsv"))$("#copyCsv").addEventListener("click",async()=>{const l=store.get("ulgen_demo",[]);const h=["Tarih","Ad","Firma","Telefon","E-posta","Çözüm","Tercih","Not"];const rows=l.map(r=>[r.at,r.name,r.co,r.tel,r.mail,r.sol,r.when,r.note].map(v=>'"'+String(v||"").replace(/"/g,'""')+'"').join(";"));const ok=await copy([h.join(";"),...rows].join("\n"));$("#copyCsv").textContent=ok?"CSV kopyalandı":"Kopyalanamadı"});
renderMine();
hashRandevu();
})();
