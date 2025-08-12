<!-- Botón flotante -->
<button id="chatbotToggleBtn" class="btn btn-primary rounded-circle position-fixed"
        style="bottom:30px; right:30px; z-index:1050; width:60px; height:60px;"
        title="Chatbot">
    💬
</button>

<!-- Popup -->
<div id="chatbotPopup"
     class="card position-fixed"
     style="bottom:100px; right:30px; max-width:400px; min-width:320px; width:380px;
            height:520px; z-index:1060; display:none; box-shadow:0 0 20px rgba(0,0,0,0.2);">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center cursor-move" id="chatbotDragHandle" style="user-select:none;">
        <h6 class="mb-0">Chatbot Transporte</h6>
        <div class="d-flex align-items-center gap-2">
            <button id="chatbotDarkToggle" class="btn btn-sm btn-outline-light" title="Modo claro/oscuro">🌓</button>
            <button id="chatbotCloseBtn" class="btn btn-sm btn-light" title="Cerrar">&times;</button>
        </div>
    </div>
    <div class="card-body d-flex flex-column p-2" id="chatbotBody" style="height:450px;">
        <div id="chatQuickActions" class="mb-2 d-flex flex-wrap gap-2">
            <button class="btn btn-sm btn-outline-secondary qa-btn" data-msg="crear viaje">Crear viaje</button>
            <button class="btn btn-sm btn-outline-secondary qa-btn" data-msg="ver reportes">Reportes</button>
            <button class="btn btn-sm btn-outline-secondary qa-btn" data-msg="nuevo vehículo">Nuevo vehículo</button>
            <button class="btn btn-sm btn-outline-secondary qa-btn" data-msg="/help">/help</button>
        </div>
        <div id="chatHistory"
             class="flex-grow-1 mb-2 overflow-auto border rounded p-2 bg-light small"
             style="font-size:.85rem;">
        </div>
        <div id="chatTyping" class="text-muted small mb-1" style="display:none;">Bot escribiendo...</div>
        <form id="chatForm" class="d-flex flex-column gap-1">
            <textarea id="chatInput" class="form-control" rows="2" placeholder="Escribe un mensaje (Enter envia, Shift+Enter nueva línea)" autocomplete="off"></textarea>
            <div class="d-flex justify-content-between">
                <div class="small text-muted">
                    Comandos: /help /viaje /reporte /clear
                </div>
                <button type="submit" class="btn btn-sm btn-primary px-3">Enviar</button>
            </div>
        </form>
    </div>
</div>

<script>
(function(){
// Esperar DOM por seguridad
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initChatbot);
} else {
    initChatbot();
}

function initChatbot(){
// ---- Utilidades ----
const el = id => document.getElementById(id);
const historyEl = el('chatHistory');
const typingEl  = el('chatTyping');
const popupEl   = el('chatbotPopup');
const toggleBtn = el('chatbotToggleBtn');
const closeBtn  = el('chatbotCloseBtn');
const formEl    = el('chatForm');
const inputEl   = el('chatInput');
const darkToggle= el('chatbotDarkToggle');

const STORAGE_KEY = 'chatbot_history_v1';
const STORAGE_STATE= 'chatbot_state_v1';
const STORAGE_THEME= 'chatbot_theme_v1';

function sanitize(str){
    return str.replace(/[&<>"]/g, c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));
}

function loadHistory(){
    const raw = localStorage.getItem(STORAGE_KEY);
    if(!raw){
        pushSystem("Bienvenido. Usa /help para ver opciones.");
        return;
    }
    try {
        const arr = JSON.parse(raw);
        arr.forEach(msg => appendMessage(msg.role, msg.content, false));
    } catch(e){
        pushSystem("Historial corrupto, reiniciado.");
        localStorage.removeItem(STORAGE_KEY);
    }
}

function saveHistory(){
    const msgs = [...historyEl.querySelectorAll('.chat-msg')].map(node=>({
        role: node.dataset.role,
        content: node.dataset.raw
    }));
    if(msgs.length>200) msgs.splice(0, msgs.length-200);
    localStorage.setItem(STORAGE_KEY, JSON.stringify(msgs));
}

function appendMessage(role, content, save=true){
    const wrapper = document.createElement('div');
    wrapper.className = 'chat-msg mb-2';
    wrapper.dataset.role = role;
    wrapper.dataset.raw = content;
    const align = role === 'user' ? 'text-end' : (role==='system' ? 'text-center text-secondary' : '');
    const badgeClass = role === 'user' ? 'bg-primary' : (role==='bot' ? 'bg-secondary' : 'bg-light text-muted');
    let inner;
    if (role === 'system') {
        inner = `<div class='${align}' style="font-size:.75rem;">${sanitize(content)}</div>`;
    } else if (role === 'bot') {
        // Permitir HTML controlado en respuestas del bot (para links internos y botones)
        inner = `<div class='${align}' style="white-space:pre-wrap;">${content}</div>`;
    } else {
        // Usuario: mantener sanitizado
        inner = `<div class='${align}'><span class='badge ${badgeClass}' style="white-space:pre-wrap;">${sanitize(content)}</span></div>`;
    }
    wrapper.innerHTML = inner;
    // Endurecer enlaces del bot para seguridad básica
    if (role === 'bot') {
        wrapper.querySelectorAll('a').forEach(a => {
            try {
                const href = a.getAttribute('href') || '';
                const allowed = href.startsWith('index.php') || href.startsWith('?') || href.startsWith('#');
                if (!allowed) {
                    a.setAttribute('href', '#');
                }
                a.setAttribute('rel','noopener');
                a.setAttribute('target','_self');
            } catch(_) {}
        });
    }
    historyEl.appendChild(wrapper);
    historyEl.scrollTop = historyEl.scrollHeight;
    if(save) saveHistory();
}

function pushUser(msg){ appendMessage('user', msg); }
function pushBot(msg){ appendMessage('bot', msg); }
function pushSystem(msg){ appendMessage('system', msg); }

// ---- Estado popup ----
function openChat(){
    popupEl.style.display='block';
    localStorage.setItem(STORAGE_STATE,'open');
    setTimeout(()=>inputEl.focus(),150);
}
function closeChat(){
    popupEl.style.display='none';
    localStorage.setItem(STORAGE_STATE,'closed');
}
toggleBtn.addEventListener('click', ()=>{
    if(popupEl.style.display==='none' || !popupEl.style.display) openChat(); else closeChat();
});
closeBtn.addEventListener('click', closeChat);

// Restaurar estado
if(localStorage.getItem(STORAGE_STATE)==='open') {
    popupEl.style.display='block';
}
loadHistory();

// ---- Tema oscuro/claro ----
function applyTheme(){
    const theme = localStorage.getItem(STORAGE_THEME) || 'light';
    if(theme==='dark'){
        popupEl.classList.add('bg-dark','text-light');
        historyEl.classList.remove('bg-light');
        historyEl.classList.add('bg-dark','text-light','border-light');
    } else {
        popupEl.classList.remove('bg-dark','text-light');
        historyEl.classList.add('bg-light');
        historyEl.classList.remove('bg-dark','text-light','border-light');
    }
}
darkToggle.addEventListener('click', ()=>{
    const current = localStorage.getItem(STORAGE_THEME) || 'light';
    localStorage.setItem(STORAGE_THEME, current==='light'?'dark':'light'); // fix: sin comilla extra
    applyTheme();
});
applyTheme();

// ---- Acciones rápidas ----
document.querySelectorAll('.qa-btn').forEach(btn=>{
    btn.addEventListener('click', ()=>{
        handleUserInput(btn.dataset.msg);
    });
});

// ---- Comandos ----
function handleCommand(cmd){
    switch(cmd){
        case '/help':
            pushBot("Comandos disponibles:\n/help\n/viaje (ir a crear viaje)\n/reporte (ver reportes)\n/clear (limpia historial)");
            break;
        case '/viaje':
            pushBot('Abriendo formulario de viaje...');
            window.location.href='index.php?view=viajes_form';
            break;
        case '/reporte':
            pushBot('Mostrando reportes...');
            window.location.href='index.php?view=reportes';
            break;
        case '/clear':
            localStorage.removeItem(STORAGE_KEY);
            historyEl.innerHTML='';
            pushSystem("Historial limpiado.");
            saveHistory();
            break;
        default:
            pushBot('Comando no reconocido. Usa /help.');
    }
}

function localBotLogic(msgLower){
    if(msgLower.includes('crear viaje')) {
        return 'Haz clic aquí: <a href="index.php?view=viajes_form" class="btn btn-sm btn-success mt-1">Nuevo viaje</a>';
    }
    if(msgLower.includes('hola') || msgLower.includes('buenas')){
        return 'Hola. ¿Necesitas crear un viaje, ver reportes o listar vehículos?';
    }
    if(msgLower.includes('reporte')){
        return 'Accede a reportes: <a href="index.php?view=reportes" class="btn btn-sm btn-info mt-1">Reportes</a>';
    }
    if(msgLower.includes('vehículo') || msgLower.includes('vehiculo')){
        return 'Lista de vehículos: <a href="index.php?view=vehiculos_list" class="btn btn-sm btn-secondary mt-1">Vehículos</a>';
    }
    return null; // para que intente backend
}

// ---- Backend fallback ----
async function fetchBackend(msg){
    try {
        const res = await fetch('api/chatbot.php',{
            method:'POST',
            headers:{'Content-Type':'application/json'},
            body: JSON.stringify({message: msg})
        });
        if(!res.ok) return null;
        const data = await res.json();
        return data.reply || null;
    } catch(e){
        return null;
    }
}

// ---- Tipado / indicator ----
function showTyping(on){
    typingEl.style.display = on ? 'block' : 'none';
}

// ---- Entrada usuario ----
formEl.addEventListener('submit', e=>{
    e.preventDefault();
    const text = inputEl.value.trim();
    if(!text) return;
    handleUserInput(text);
});

inputEl.addEventListener('keydown', e=>{
    if(e.key==='Enter' && !e.shiftKey){
        e.preventDefault();
        formEl.dispatchEvent(new Event('submit'));
    }
});

async function handleUserInput(text){
    inputEl.value='';
    pushUser(text);
    if(text.startsWith('/')){
        handleCommand(text.split(' ')[0]);
        return;
    }
    showTyping(true);
    // Lógica local
    const local = localBotLogic(text.toLowerCase());
    let reply = local;
    // Si no hay lógica local, intentar backend
    if(!reply){
        reply = await fetchBackend(text);
    }
    // Fallback final
    if(!reply){
        reply = 'No tengo una respuesta para eso. Prueba con "crear viaje" o /help.';
    }
    // Simular retraso leve
    setTimeout(()=>{
        showTyping(false);
        pushBot(reply);
    }, 400 + Math.random()*400);
}

// ---- Arrastrar popup ----
(function enableDrag(){
    const handle = document.getElementById('chatbotDragHandle');
    let dragging=false, startX=0, startY=0, origX=0, origY=0;
    handle.addEventListener('mousedown', e=>{
        dragging=true;
        startX=e.clientX; startY=e.clientY;
        const rect = popupEl.getBoundingClientRect();
        origX=rect.left; origY=rect.top;
        document.body.style.userSelect='none';
    });
    window.addEventListener('mousemove', e=>{
        if(!dragging) return;
        const dx=e.clientX-startX;
        const dy=e.clientY-startY;
        popupEl.style.left = (origX+dx)+'px';
        popupEl.style.top  = (origY+dy)+'px';
        popupEl.style.right = 'auto';
        popupEl.style.bottom= 'auto';
    });
    window.addEventListener('mouseup', ()=>{
        dragging=false;
        document.body.style.userSelect='';
    });
})();
// Fin enableDrag

// Exponer para depuración opcional
window.__chatbot = {openChat,closeChat};
} // fin initChatbot
})();
</script>
