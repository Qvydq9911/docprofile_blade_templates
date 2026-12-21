<div id="ai-chat" data-csrf="{{ csrf_token() }}" data-url="{{ url('/search/chat') }}"
     class="bg-white rounded-xl border border-gray-200 shadow-sm sticky top-24 flex flex-col overflow-hidden" style="height: 600px;">
    <div class="px-4 py-3 bg-gradient-to-r from-blue-700 to-indigo-600 text-white flex items-center justify-between">
        <div class="flex items-center gap-2">
            <i data-lucide="sparkles" class="w-4 h-4"></i>
            <span class="font-semibold text-sm">AI-помощник</span>
        </div>
        <button id="chat-clear" type="button" title="Очистить диалог" class="text-white/80 hover:text-white transition">
            <i data-lucide="trash-2" class="w-4 h-4"></i>
        </button>
    </div>

    <div id="chat-messages" class="chat-scroll flex-1 overflow-y-auto px-3 py-3 space-y-3 bg-gray-50"></div>

    <div class="px-3 pt-2 pb-1 flex flex-wrap gap-1.5 bg-gray-50">
        <button type="button" class="chat-chip px-2.5 py-1 rounded-full bg-white border border-gray-200 text-xs text-gray-600 hover:border-blue-600 hover:text-blue-700 transition" data-q="Найди устав Сбербанка">устав Сбербанка</button>
        <button type="button" class="chat-chip px-2.5 py-1 rounded-full bg-white border border-gray-200 text-xs text-gray-600 hover:border-blue-600 hover:text-blue-700 transition" data-q="Какие документы есть у Газпрома?">документы Газпрома</button>
        <button type="button" class="chat-chip px-2.5 py-1 rounded-full bg-white border border-gray-200 text-xs text-gray-600 hover:border-blue-600 hover:text-blue-700 transition" data-q="Что ты умеешь?">что ты умеешь?</button>
    </div>

    <form id="chat-form" class="p-3 border-t border-gray-100 flex gap-2 bg-white">
        <input id="chat-input" type="text" maxlength="500" autocomplete="off"
               placeholder="Спросите про компанию или документ..."
               class="flex-1 h-10 px-3 rounded-lg border border-gray-300 text-sm focus:border-blue-600 focus:outline-none">
        <button id="chat-send" type="submit" title="Отправить"
                class="h-10 w-10 rounded-lg bg-blue-700 hover:bg-blue-800 text-white flex items-center justify-center transition disabled:opacity-50">
            <i data-lucide="send" class="w-4 h-4"></i>
        </button>
    </form>
</div>

<style>
    .chat-scroll::-webkit-scrollbar { width: 8px; }
    .chat-scroll::-webkit-scrollbar-track { background: #eef2ff; border-radius: 8px; }
    .chat-scroll::-webkit-scrollbar-thumb { background: #93c5fd; border-radius: 8px; }
    .chat-scroll::-webkit-scrollbar-thumb:hover { background: #2563eb; }
    .chat-scroll { scrollbar-width: thin; scrollbar-color: #93c5fd #eef2ff; }
    @keyframes chat-in { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: none; } }
    .chat-msg { animation: chat-in .25s ease; }
    @keyframes chat-dot { 0%, 80%, 100% { transform: scale(.6); opacity: .4; } 40% { transform: scale(1); opacity: 1; } }
    .chat-dot { width: 6px; height: 6px; border-radius: 9999px; background: #2563eb; display: inline-block; animation: chat-dot 1.2s infinite; }
    .chat-dot:nth-child(2) { animation-delay: .15s; }
    .chat-dot:nth-child(3) { animation-delay: .3s; }
</style>

<script>
    (function () {
        const box = document.getElementById('ai-chat');
        if (!box || box.dataset.ready) return;
        box.dataset.ready = '1';
        const url = box.dataset.url, csrf = box.dataset.csrf;
        const list = document.getElementById('chat-messages');
        const form = document.getElementById('chat-form');
        const input = document.getElementById('chat-input');
        const send = document.getElementById('chat-send');
        const KEY = 'docprofile-chat-v1';
        let history = [];
        let busy = false;
        let lastUser = '';

        const save = () => { try { sessionStorage.setItem(KEY, JSON.stringify(history)); } catch (e) {} };
        const load = () => { try { return JSON.parse(sessionStorage.getItem(KEY) || '[]'); } catch (e) { return []; } };
        const el = (tag, cls, text) => { const n = document.createElement(tag); if (cls) n.className = cls; if (text !== undefined) n.textContent = text; return n; };
        const scroll = () => { list.scrollTop = list.scrollHeight; };
        const emit = (query, data) => setTimeout(() => window.dispatchEvent(new CustomEvent('ai-results', { detail: { query: query, data: data } })), 0);

        function bubble(role) {
            const wrap = el('div', 'chat-msg flex ' + (role === 'user' ? 'justify-end' : 'justify-start'));
            const b = el('div', role === 'user'
                ? 'max-w-[85%] rounded-2xl rounded-br-sm bg-blue-700 text-white px-3 py-2 text-sm whitespace-pre-wrap'
                : 'max-w-[90%] rounded-2xl rounded-bl-sm bg-white border border-gray-200 px-3 py-2 text-sm text-gray-800 shadow-sm whitespace-pre-wrap');
            wrap.appendChild(b);
            list.appendChild(wrap);
            scroll();
            return b;
        }

        function results(b, data) {
            const items = [];
            (data.companies || []).forEach(c => items.push({ label: '🏢 ' + c.name + (c.inn ? ' · ИНН ' + c.inn : ''), href: c.url }));
            (data.documents || []).forEach(d => items.push({ label: '📄 ' + d.title + ' № ' + (d.number || 'б/н') + (d.company ? ' · ' + d.company : ''), href: d.url }));
            if (data.card) items.push({ label: '✨ Карточка GigaChat: ' + data.card.name + ' — добавить в реестр', href: '#ai-live-results' });
            if (!items.length) return;
            const wrap = el('div', 'mt-2 space-y-1.5');
            items.forEach(it => {
                const a = el('a', 'block rounded-lg border border-blue-100 bg-blue-50 px-2.5 py-1.5 text-xs font-medium text-blue-800 hover:bg-blue-100 transition', it.label);
                a.href = it.href;
                wrap.appendChild(a);
            });
            b.appendChild(wrap);
            scroll();
        }

        function typing() {
            const wrap = el('div', 'chat-msg flex justify-start');
            const b = el('div', 'rounded-2xl rounded-bl-sm bg-white border border-gray-200 px-3 py-2.5 shadow-sm flex gap-1');
            b.appendChild(el('span', 'chat-dot'));
            b.appendChild(el('span', 'chat-dot'));
            b.appendChild(el('span', 'chat-dot'));
            wrap.appendChild(b);
            list.appendChild(wrap);
            scroll();
            return wrap;
        }

        function push(role, text, data) {
            if (role === 'user') lastUser = text;
            history.push({ role, text, data: data || null });
            const b = bubble(role);
            b.appendChild(document.createTextNode(text));
            if (data) results(b, data);
            save();
            if (role === 'assistant') emit(lastUser, data || { companies: [], documents: [], card: null });
        }

        async function ask(text) {
            text = (text || '').trim();
            if (busy || !text) return;
            busy = true; send.disabled = true; input.value = '';
            push('user', text);
            const t = typing();
            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                    body: JSON.stringify({
                        message: text,
                        history: history.slice(0, -1).slice(-8).map(m => ({ role: m.role, content: m.text })),
                    }),
                });
                const data = await res.json();
                t.remove();
                if (!res.ok) throw new Error(data.message || 'HTTP ' + res.status);
                push('assistant', data.reply || 'Готово.', data);
            } catch (e) {
                t.remove();
                push('assistant', 'Не удалось получить ответ: ' + e.message + '. Попробуйте ещё раз.');
            } finally {
                busy = false; send.disabled = false; input.focus();
            }
        }

        form.addEventListener('submit', e => { e.preventDefault(); ask(input.value); });
        box.querySelectorAll('.chat-chip').forEach(ch => ch.addEventListener('click', () => ask(ch.dataset.q)));
        document.getElementById('chat-clear').addEventListener('click', () => {
            history = [];
            lastUser = '';
            try { sessionStorage.removeItem(KEY); } catch (e) {}
            list.innerHTML = '';
            emit('', { companies: [], documents: [], card: null });
            greet();
        });

        function greet() {
            push('assistant', 'Привет! Я AI-помощник реестра. Спросите, например: «Найди устав Сбербанка» или «Какие документы есть у Газпрома?» — результаты появятся в основной области поиска.');
        }

        const saved = load();
        if (saved.length) {
            saved.forEach(m => {
                if (m.role === 'user') lastUser = m.text;
                const b = bubble(m.role);
                b.appendChild(document.createTextNode(m.text));
                if (m.data) results(b, m.data);
            });
            history = saved;
            const last = [...saved].reverse().find(m => m.role === 'assistant' && m.data);
            if (last) emit(lastUser, last.data);
        } else {
            greet();
        }
    })();
</script>
