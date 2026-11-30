const API='/Pigbusiness/api/v1/index.php';
let sid='chat-'+Math.random().toString(36).slice(2);
function addMsg(t,who){const d=document.createElement('div');d.className='msg '+who;d.textContent=t;document.getElementById('chatMsgs').appendChild(d);document.getElementById('chatMsgs').scrollTop=99999;}
function addQA(actions){const w=document.createElement('div');w.className='qa';actions.forEach(a=>{const b=document.createElement('button');b.textContent=a.label;b.onclick=()=>send(a.value);w.appendChild(b);});document.getElementById('chatMsgs').appendChild(w);}
async function send(m){addMsg(m,'user');const r=await fetch(API+'?endpoint=chat',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({message:m,session_id:sid,sender:'user'})});const j=await r.json();addMsg(j.reply,'bot');if(j.quick_actions)addQA(j.quick_actions);}
window.addEventListener('DOMContentLoaded',()=>{
 const btn=document.createElement('button');btn.id='chatBtn';btn.textContent='💬';btn.onclick=()=>document.getElementById('chatDrawer').classList.toggle('open');document.body.appendChild(btn);
 const dr=document.createElement('div');dr.id='chatDrawer';dr.innerHTML='<div id="chatMsgs"></div><div id="chatInputRow"><input id="chatInput" placeholder="Ask..."><button id="chatSend">Send</button></div>';document.body.appendChild(dr);
 document.getElementById('chatSend').onclick=()=>{const v=document.getElementById('chatInput').value.trim();if(v){document.getElementById('chatInput').value='';send(v);}};
 addMsg('Hi! I am CABICO LIVE ANIMAL Stock assistant.','bot');
});
