const config = window.NCIS_CONFIG;
let currentAgent = config.selected;
const $ = (s, root=document) => root.querySelector(s);
const $$ = (s, root=document) => [...root.querySelectorAll(s)];

function showView(name) {
  $$('.view').forEach(v => v.classList.toggle('active', v.id === `view-${name}`));
  $$('.nav-item[data-view]').forEach(b => b.classList.toggle('active', b.dataset.view === name));
  const labels = {dashboard:'TABLEAU DE BORD',messages:'MESSAGERIE',relationships:'RELATIONS',investigations:'ENQUÊTES',phone:'TÉLÉPHONE'};
  $('#breadcrumb-current').textContent = labels[name] || name.toUpperCase();
}
$$('[data-view]').forEach(b => b.addEventListener('click', () => showView(b.dataset.view)));
function openAgent(id) {
  if (!config.characters[id]) return;
  currentAgent = id;
  const a = config.characters[id];
  $('#chat-name').textContent = a.name; $('#chat-role').textContent = `${a.role} · En ligne`;
  $('#chat-avatar').textContent = a.initials; $('#chat-avatar').className = `agent-avatar small-avatar ${a.tone}`;
  $$('.chat-person').forEach(p => p.classList.toggle('selected', p.dataset.agent === id));
  $('#messages').innerHTML = `<div class="message received"><div class="message-bubble">Salut ! Alors, comment se passe ton intégration au NCIS ?</div><small>${a.name} · Maintenant</small></div>`;
  showView('messages');
}
$$('[data-agent]').forEach(b => b.addEventListener('click', () => openAgent(b.dataset.agent)));
$$('[data-open-case]').forEach(b => b.addEventListener('click', () => showView('investigations')));
function addMessage(text, side, author) {
  const wrap = document.createElement('div'); wrap.className = `message ${side}`;
  const bubble = document.createElement('div'); bubble.className = 'message-bubble'; bubble.textContent = text;
  const meta = document.createElement('small'); meta.textContent = `${author} · ${new Date().toLocaleTimeString('fr-FR',{hour:'2-digit',minute:'2-digit'})}`;
  wrap.append(bubble, meta); $('#messages').append(wrap); $('#messages').scrollTop = $('#messages').scrollHeight;
}
async function post(url, data) {
  const res = await fetch(url,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(data)});
  const json = await res.json(); if (!res.ok) throw new Error(json.error || 'Une erreur est survenue.'); return json;
}
$('#chat-form').addEventListener('submit', async e => {
  e.preventDefault(); const input=$('#chat-input'), message=input.value.trim(); if(!message)return;
  addMessage(message,'sent', 'Toi'); input.value=''; input.disabled=true;
  try { const result=await post('api/chat.php',{agent:currentAgent,message}); addMessage(result.reply,'received',config.characters[currentAgent].name); config.relationships[currentAgent]=result.affinity; updateRelationships(); }
  catch(err){addMessage(err.message,'received','Système');} finally {input.disabled=false;input.focus();}
});
$$('.suggestion').forEach(b=>b.addEventListener('click',()=>{$('#chat-input').value=b.textContent;$('#chat-form').requestSubmit();}));
function updateRelationships(){
  const cards=$$('#relationship-grid .relationship-card');
  cards.forEach((card,i)=>{const id=Object.keys(config.characters)[i], val=config.relationships[id]||0;const b=card.querySelector('.affinity-line b'); if(b)b.textContent=`${val}%`; const bar=card.querySelector('.progress-track span');if(bar)bar.style.width=`${val}%`;});
}
$$('[data-clue]').forEach(b=>b.addEventListener('click',async()=>{
  try {const r=await post('api/action.php',{action:'clue',clue:b.dataset.clue}); $('#clue-detail').innerHTML=`<b>${escapeHtml(r.title)}</b><p>${escapeHtml(r.detail)}</p>`; b.classList.add('examined'); b.querySelector('i').textContent='✓'; $('#clue-count').textContent=`${r.count} / 3`;}
  catch(e){$('#clue-detail').textContent=e.message;}
}));
let chosenTheory='';
$$('[data-theory]').forEach(b=>b.addEventListener('click',()=>{chosenTheory=b.dataset.theory;$$('[data-theory]').forEach(x=>x.classList.toggle('chosen',x===b));}));
$('#submit-theory').addEventListener('click',async()=>{if(!chosenTheory){$('#theory-feedback').textContent='Choisis une hypothèse avant de la soumettre.';return;}try{const r=await post('api/action.php',{action:'theory',theory:chosenTheory});$('#theory-feedback').textContent=r.message;$('#theory-feedback').classList.toggle('success',r.correct);}catch(e){$('#theory-feedback').textContent=e.message;}});
const modal=$('#profile-modal');
$('#profile-button').addEventListener('click',()=>modal.classList.add('open'));
$$('[data-close]').forEach(b=>b.addEventListener('click',()=>modal.classList.remove('open')));
modal.addEventListener('click',e=>{if(e.target===modal)modal.classList.remove('open')});
$('#save-profile').addEventListener('click',async()=>{try{const r=await post('api/action.php',{action:'profile',name:$('#player-name').value.trim()});$('.profile-mini strong').textContent=r.name;$('.player-avatar').textContent=r.name[0].toUpperCase();$('.tiny.avatar').textContent=r.name[0].toUpperCase();modal.classList.remove('open');}catch(e){alert(e.message)}});
function escapeHtml(s){return s.replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));}
function tick(){const d=new Date();$('#clock').textContent=d.toLocaleTimeString('fr-FR',{hour:'2-digit',minute:'2-digit'});}
tick();setInterval(tick,30000);