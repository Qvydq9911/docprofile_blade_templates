@extends('layouts.app')

@section('title', 'Результаты поиска — DocProfile')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="text-sm text-gray-500 mb-4 flex items-center gap-2">
            <a href="{{ url('/') }}" class="hover:text-blue-700">Главная</a>
            <span>/</span>
            <span class="text-gray-800">Поиск по реестру</span>
        </div>

        <h1 class="text-2xl font-bold text-gray-900 mb-6">
            Результаты поиска
            @if($query !== '')
                <span class="text-gray-500 font-normal text-lg ml-1">по запросу «{{ $query }}»</span>
            @endif
        </h1>

        @if (session('success'))
            <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
        @endif
        @if ($aiError)
            <div class="mb-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">{{ $aiError }}</div>
        @endif

        @if ($parsed && ($parsed['inn'] || $parsed['company'] || $parsed['doc_number']))
            <div class="flex flex-wrap items-center gap-2 mb-5 text-sm text-gray-500">
                <span class="inline-flex items-center gap-1.5">
                    <i data-lucide="sparkles" class="w-4 h-4 text-blue-700"></i> GigaChat понял запрос:
                </span>
                @if ($parsed['inn'])
                    <span class="px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 font-medium text-xs">ИНН: {{ $parsed['inn'] }}</span>
                @endif
                @if ($parsed['company'])
                    <span class="px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 font-medium text-xs">Компания: {{ $parsed['company'] }}</span>
                @endif
                @if ($parsed['doc_number'])
                    <span class="px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 font-medium text-xs">№: {{ $parsed['doc_number'] }}</span>
                @endif
            </div>
        @endif

        <script>
            window.__aiLive = {
                serverHas: {{ ($companies->isNotEmpty() || $documents->isNotEmpty() || $aiCard) ? 'true' : 'false' }},
                auth: {{ auth()->check() ? 'true' : 'false' }},
                loginUrl: "{{ route('login') }}",
                importUrl: "{{ url('/search/import') }}",
                csrf: "{{ csrf_token() }}"
            };
            (function () {
                const mk = (tag, cls, text) => { const n = document.createElement(tag); if (cls) n.className = cls; if (text !== undefined) n.textContent = text; return n; };
                const icon = (name, cls) => { const i = mk('i', cls); i.setAttribute('data-lucide', name); return i; };

                function listCard(title, iconName, iconCls, rows) {
                    const box = mk('div', 'bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden');
                    const head = mk('div', 'px-5 py-4 border-b border-gray-100 font-semibold text-gray-900 flex items-center gap-2');
                    head.appendChild(icon(iconName, iconCls));
                    head.appendChild(document.createTextNode(title));
                    box.appendChild(head);
                    const ul = mk('ul', 'divide-y divide-gray-100');
                    rows.forEach(r => ul.appendChild(r));
                    box.appendChild(ul);
                    return box;
                }

                function companyRow(c) {
                    const li = mk('li', 'px-5 py-3.5 flex items-center justify-between gap-3');
                    const a = mk('a', 'font-medium text-gray-900 hover:text-blue-700', c.name);
                    a.href = c.url;
                    li.appendChild(a);
                    li.appendChild(mk('span', 'text-sm text-gray-500 shrink-0', 'ИНН ' + (c.inn || '—')));
                    return li;
                }

                function docRow(d) {
                    const li = mk('li', 'px-5 py-3.5 flex items-center justify-between gap-3');
                    const info = mk('div', 'min-w-0');
                    info.appendChild(mk('div', 'font-medium text-gray-900 truncate', d.title));
                    info.appendChild(mk('div', 'text-xs text-gray-500 mt-0.5 truncate', '№ ' + (d.number || 'б/н') + (d.company ? ' · ' + d.company : '')));
                    li.appendChild(info);
                    const pv = mk('a', 'inline-flex items-center justify-center h-8 w-8 rounded-lg border border-gray-200 text-gray-500 hover:text-indigo-700 hover:border-indigo-500 transition shrink-0');
                    pv.href = d.url; pv.title = 'Просмотр';
                    pv.appendChild(icon('eye', 'w-4 h-4'));
                    li.appendChild(pv);
                    const a = mk('a', 'inline-flex items-center gap-1.5 px-3 h-8 rounded-lg border border-gray-200 text-xs font-semibold text-gray-700 hover:border-blue-600 hover:text-blue-700 transition shrink-0', 'Скачать');
                    a.href = d.download || d.url;
                    a.prepend(icon('download', 'w-4 h-4'));
                    li.appendChild(a);
                    return li;
                }

                function cardBlock(card) {
                    const box = mk('div', 'bg-white rounded-xl border border-indigo-200 shadow-sm p-5');
                    const head = mk('div', 'flex items-center justify-between gap-3 mb-3');
                    head.appendChild(mk('h2', 'text-lg font-bold text-gray-900', card.name));
                    const badge = mk('span', 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-700 text-xs font-semibold shrink-0', 'Карточка GigaChat');
                    badge.prepend(icon('sparkles', 'w-3.5 h-3.5'));
                    head.appendChild(badge);
                    box.appendChild(head);

                    box.appendChild(mk('p', 'text-xs text-amber-800 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2 mb-4',
                        '⚠ Реквизиты сгенерированы нейросетью и могут быть неточными. Проверьте по ЕГРЮЛ (egrul.nalog.ru).'));

                    const dl = mk('dl', 'grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2 text-sm mb-4');
                    [['ИНН', card.inn], ['КПП', card.kpp], ['ОГРН', card.ogrn], ['Руководитель', card.director], ['Адрес', card.address]].forEach(pair => {
                        const row = mk('div', 'flex gap-2' + (pair[0] === 'Адрес' ? ' sm:col-span-2' : ''));
                        row.appendChild(mk('dt', 'text-gray-500 w-28 shrink-0', pair[0]));
                        row.appendChild(mk('dd', 'text-gray-900 font-medium', pair[1] || '—'));
                        dl.appendChild(row);
                    });
                    box.appendChild(dl);

                    const docs = card.documents || [];
                    if (docs.length) {
                        box.appendChild(mk('div', 'font-semibold text-gray-900 text-sm mb-2', 'Типовые документы'));
                        const ul = mk('ul', 'space-y-2 mb-4');
                        docs.forEach(d => {
                            const li = mk('li', 'rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-sm');
                            li.appendChild(mk('b', '', d.title || 'Документ'));
                            li.appendChild(mk('span', 'text-gray-500', ' № ' + (d.number || 'б/н') + ' от ' + (d.date || '—')));
                            if (d.description) li.appendChild(mk('div', 'text-xs text-gray-500 mt-0.5', d.description));
                            ul.appendChild(li);
                        });
                        box.appendChild(ul);

                        if (window.__aiLive.auth) {
                            const form = mk('form', '');
                            form.method = 'POST';
                            form.action = window.__aiLive.importUrl;
                            const hidden = (name, value) => { const i = mk('input'); i.type = 'hidden'; i.name = name; i.value = value == null ? '' : value; form.appendChild(i); };
                            hidden('_token', window.__aiLive.csrf);
                            hidden('name', card.name);
                            hidden('inn', card.inn);
                            const fmtWrap = mk('div', 'mb-3');
                            fmtWrap.appendChild(mk('label', 'block text-xs font-medium text-gray-600 mb-1', 'Формат файлов'));
                            const sel = mk('select', 'w-full h-9 px-2 rounded-lg border border-gray-300 text-sm bg-gray-50');
                            sel.name = 'format';
                            [['auto','Авто (PDF / Word / Excel)'],['pdf','PDF'],['docx','Word (DOCX)'],['xlsx','Excel (XLSX)'],['txt','Текст (TXT)']].forEach(o => { const op = mk('option', '', o[1]); op.value = o[0]; sel.appendChild(op); });
                            fmtWrap.appendChild(sel);
                            form.appendChild(fmtWrap);
                            docs.forEach((d, i) => {
                                hidden('documents[' + i + '][title]', d.title || 'Документ');
                                hidden('documents[' + i + '][number]', d.number);
                                hidden('documents[' + i + '][date]', d.date);
                                hidden('documents[' + i + '][description]', d.description);
                            });
                            const btn = mk('button', 'h-10 px-5 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold transition inline-flex items-center gap-2', 'Добавить компанию и документы в реестр');
                            btn.type = 'submit';
                            btn.prepend(icon('file-plus-2', 'w-4 h-4'));
                            form.appendChild(btn);
                            box.appendChild(form);
                        } else {
                            const p = mk('p', 'text-sm text-gray-500');
                            const a = mk('a', 'text-blue-700 font-medium hover:underline', 'Войдите');
                            a.href = window.__aiLive.loginUrl;
                            p.appendChild(a);
                            p.appendChild(document.createTextNode(', чтобы добавить компанию и документы в реестр.'));
                            box.appendChild(p);
                        }
                    }
                    return box;
                }

                window.__renderAiLive = function (detail) {
                    const live = document.getElementById('ai-live-results');
                    const empty = document.getElementById('search-empty');
                    if (!live || window.__aiLive.serverHas) return;
                    const data = (detail && detail.data) || {};
                    const comps = data.companies || [];
                    const docs = data.documents || [];
                    const card = data.card || null;
                    live.innerHTML = '';
                    if (!comps.length && !docs.length && !card) { if (empty) empty.classList.remove('hidden'); return; }
                    if (empty) empty.classList.add('hidden');

                    const banner = mk('div', 'rounded-xl border border-indigo-200 bg-gradient-to-r from-indigo-50 to-blue-50 px-4 py-3 flex flex-wrap items-center justify-between gap-3');
                    const left = mk('div', 'flex items-center gap-2 text-sm text-indigo-900');
                    left.appendChild(icon('sparkles', 'w-4 h-4 text-indigo-600'));
                    left.appendChild(mk('span', '', card
                        ? 'Карточка GigaChat для добавления: ' + card.name
                        : 'AI-помощник нашёл: ' + comps.length + ' комп., ' + docs.length + ' док.' + (detail.query ? ' по запросу «' + detail.query + '»' : '')));
                    banner.appendChild(left);
                    const actions = mk('div', 'flex gap-2');
                    if (!card) {
                        const open = mk('button', 'h-8 px-3 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-xs font-semibold transition', 'Открыть в поиске');
                        open.type = 'button';
                        open.addEventListener('click', () => {
                            const f = document.querySelector('aside form[method="GET"]');
                            if (f) { f.querySelector('input[name="q"]').value = detail.query || ''; f.submit(); }
                        });
                        actions.appendChild(open);
                    }
                    const clr = mk('button', 'h-8 px-3 rounded-lg border border-indigo-200 text-indigo-700 hover:bg-white text-xs font-semibold transition', 'Скрыть');
                    clr.type = 'button';
                    clr.addEventListener('click', () => { live.innerHTML = ''; if (empty) empty.classList.remove('hidden'); });
                    actions.appendChild(clr);
                    banner.appendChild(actions);
                    live.appendChild(banner);

                    if (comps.length) live.appendChild(listCard('Компании в реестре', 'building-2', 'w-5 h-5 text-blue-700', comps.map(companyRow)));
                    if (docs.length) live.appendChild(listCard('Документы в базе', 'file-text', 'w-5 h-5 text-emerald-700', docs.map(docRow)));
                    if (card) live.appendChild(cardBlock(card));

                    if (window.lucide) window.lucide.createIcons();
                };

                window.addEventListener('ai-results', e => window.__renderAiLive(e.detail));
                document.addEventListener('DOMContentLoaded', () => {
                    try {
                        const saved = JSON.parse(sessionStorage.getItem('docprofile-chat-v1') || '[]');
                        const last = [...saved].reverse().find(m => m.role === 'assistant' && m.data);
                        if (last) window.__renderAiLive({ query: '', data: last.data });
                    } catch (e) {}
                });
            })();
        </script>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Фильтры -->
            <aside class="lg:col-span-3">
                <form action="{{ url('/search') }}" method="GET" class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm sticky top-24">
                    <input type="hidden" name="q" value="{{ $query }}">
                    <div class="font-semibold text-gray-900 mb-4 flex items-center justify-between">
                        <span>Фильтры</span>
                        <a href="{{ url('/search?q=' . urlencode($query)) }}" class="text-xs font-normal text-blue-700 hover:underline">Сбросить</a>
                    </div>

                    <div class="space-y-5 text-sm">
                        <div>
                            <div class="font-medium text-gray-700 mb-2">Искать в</div>
                            <label class="flex items-center gap-2 mb-1.5 cursor-pointer">
                                <input type="checkbox" name="in[]" value="company" @checked(in_array('company', (array) request('in', []))) class="rounded text-blue-700 focus:ring-blue-600">
                                <span>Названиях компаний</span>
                            </label>
                            <label class="flex items-center gap-2 mb-1.5 cursor-pointer">
                                <input type="checkbox" name="in[]" value="number" @checked(in_array('number', (array) request('in', []))) class="rounded text-blue-700 focus:ring-blue-600">
                                <span>Номерах документов</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="in[]" value="inn" @checked(in_array('inn', (array) request('in', []))) class="rounded text-blue-700 focus:ring-blue-600">
                                <span>ИНН / ОГРН</span>
                            </label>
                        </div>

                        <hr class="border-gray-100">

                        <div>
                            <div class="font-medium text-gray-700 mb-2">Тип файла</div>
                            <select name="type" class="w-full rounded-lg border-gray-300 border p-2 text-sm bg-gray-50 focus:bg-white focus:border-blue-600 outline-none">
                                <option value="">Все типы</option>
                                <option value="contract" @selected(request('type') === 'contract')>Договоры</option>
                                <option value="act" @selected(request('type') === 'act')>Акты</option>
                                <option value="invoice" @selected(request('type') === 'invoice')>Счета</option>
                                <option value="charter" @selected(request('type') === 'charter')>Уставные документы</option>
                            </select>
                        </div>

                        <div>
                            <div class="font-medium text-gray-700 mb-2">Формат</div>
                            <div class="flex flex-wrap gap-2">
                                <label class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-gray-50 text-gray-700 border border-gray-200 text-xs font-medium cursor-pointer">
                                    <input type="checkbox" name="ext[]" value="pdf" @checked(in_array('pdf', (array) request('ext', []))) class="rounded text-blue-700"> PDF
                                </label>
                                <label class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-gray-50 text-gray-700 border border-gray-200 text-xs font-medium cursor-pointer">
                                    <input type="checkbox" name="ext[]" value="docx" @checked(in_array('docx', (array) request('ext', []))) class="rounded text-blue-700"> DOCX
                                </label>
                                <label class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-gray-50 text-gray-700 border border-gray-200 text-xs font-medium cursor-pointer">
                                    <input type="checkbox" name="ext[]" value="xlsx" @checked(in_array('xlsx', (array) request('ext', []))) class="rounded text-blue-700"> XLSX
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="w-full h-9 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-xs font-semibold transition">Применить</button>
                    </div>
                </form>
            </aside>

            <!-- Результаты -->
            <div class="lg:col-span-6 space-y-6">
                <div id="ai-live-results" class="space-y-6"></div>

                @if ($companies->isNotEmpty())
                    <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
                        <div class="px-5 py-4 border-b border-gray-100 font-semibold text-gray-900 flex items-center gap-2">
                            <i data-lucide="building-2" class="w-5 h-5 text-blue-700"></i> Компании в реестре
                        </div>
                        <ul class="divide-y divide-gray-100">
                            @foreach ($companies as $c)
                                <li class="px-5 py-3.5 flex items-center justify-between gap-3">
                                    <a href="{{ url('/company/' . $c->id) }}" class="font-medium text-gray-900 hover:text-blue-700">{{ $c->name }}</a>
                                    <span class="text-sm text-gray-500 shrink-0">ИНН {{ $c->inn ?? '—' }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($documents->isNotEmpty())
                    <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
                        <div class="px-5 py-4 border-b border-gray-100 font-semibold text-gray-900 flex items-center gap-2">
                            <i data-lucide="file-text" class="w-5 h-5 text-emerald-700"></i> Документы в базе
                        </div>
                        <ul class="divide-y divide-gray-100">
                            @foreach ($documents as $d)
                                <li class="px-5 py-3.5 flex items-center justify-between gap-3">
                                    <div>
                                        <div class="font-medium text-gray-900">{{ $d->title }}</div>
                                        <div class="text-xs text-gray-500 mt-0.5">
                                            № {{ $d->number ?: 'б/н' }}
                                            @if ($d->company)
                                                · <a href="{{ url('/company/' . $d->company->id) }}" class="hover:text-blue-700">{{ $d->company->name }}</a>
                                            @endif
                                        </div>
                                    </div>
                                    <a href="{{ url('/documents/' . $d->id . '/preview') }}" title="Просмотр" class="inline-flex items-center justify-center h-9 w-9 rounded-lg border border-gray-200 text-gray-500 hover:text-indigo-700 hover:border-indigo-500 transition shrink-0"><i data-lucide="eye" class="w-4 h-4"></i></a>
                                    <a href="{{ url('/documents/' . $d->id . '/download') }}"
                                       class="inline-flex items-center gap-1.5 px-3 h-8 rounded-lg border border-gray-200 text-xs font-semibold text-gray-700 hover:border-blue-600 hover:text-blue-700 transition shrink-0">
                                        <i data-lucide="download" class="w-4 h-4"></i> Скачать
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($aiCard)
                    <div class="bg-white rounded-xl border border-blue-200 shadow-sm p-5">
                        <div class="flex items-center justify-between gap-3 mb-3">
                            <h2 class="text-lg font-bold text-gray-900">{{ $aiCard['name'] }}</h2>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-semibold shrink-0">
                                <i data-lucide="sparkles" class="w-3.5 h-3.5"></i> Ответ GigaChat
                            </span>
                        </div>

                        <p class="text-xs text-amber-800 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2 mb-4">
                            ⚠ Реквизиты сгенерированы нейросетью и могут быть неточными. Проверьте по
                            <a href="https://egrul.nalog.ru/?query={{ $aiCard['inn'] ?? '' }}" target="_blank" class="underline">ЕГРЮЛ (ФНС)</a>.
                        </p>

                        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2 text-sm mb-4">
                            <div class="flex gap-2"><dt class="text-gray-500 w-28 shrink-0">ИНН</dt><dd class="text-gray-900 font-medium">{{ $aiCard['inn'] ?? '—' }}</dd></div>
                            <div class="flex gap-2"><dt class="text-gray-500 w-28 shrink-0">КПП</dt><dd class="text-gray-900 font-medium">{{ $aiCard['kpp'] ?? '—' }}</dd></div>
                            <div class="flex gap-2"><dt class="text-gray-500 w-28 shrink-0">ОГРН</dt><dd class="text-gray-900 font-medium">{{ $aiCard['ogrn'] ?? '—' }}</dd></div>
                            <div class="flex gap-2"><dt class="text-gray-500 w-28 shrink-0">Руководитель</dt><dd class="text-gray-900 font-medium">{{ $aiCard['director'] ?? '—' }}</dd></div>
                            <div class="flex gap-2 sm:col-span-2"><dt class="text-gray-500 w-28 shrink-0">Адрес</dt><dd class="text-gray-900">{{ $aiCard['address'] ?? '—' }}</dd></div>
                        </dl>

                        @if (!empty($aiCard['documents']))
                            <div class="font-semibold text-gray-900 text-sm mb-2">Типовые документы</div>
                            <ul class="space-y-2 mb-4">
                                @foreach ($aiCard['documents'] as $doc)
                                    <li class="rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-sm">
                                        <b>{{ $doc['title'] ?? 'Документ' }}</b>
                                        <span class="text-gray-500">№ {{ $doc['number'] ?? 'б/н' }} от {{ $doc['date'] ?? '—' }}</span>
                                        @if (!empty($doc['description']))
                                            <div class="text-xs text-gray-500 mt-0.5">{{ $doc['description'] }}</div>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>

                            @auth
                                <form method="POST" action="{{ route('search.import') }}">
                                    @csrf
                                    <input type="hidden" name="name" value="{{ $aiCard['name'] }}">
                                    <input type="hidden" name="inn" value="{{ $aiCard['inn'] ?? '' }}">
                                    @foreach ($aiCard['documents'] as $i => $doc)
                                        <input type="hidden" name="documents[{{ $i }}][title]" value="{{ $doc['title'] ?? 'Документ' }}">
                                        <input type="hidden" name="documents[{{ $i }}][number]" value="{{ $doc['number'] ?? '' }}">
                                        <input type="hidden" name="documents[{{ $i }}][date]" value="{{ $doc['date'] ?? '' }}">
                                        <input type="hidden" name="documents[{{ $i }}][description]" value="{{ $doc['description'] ?? '' }}">
                                    @endforeach
                                    <div class="mb-3">
                                        <label class="block text-xs font-medium text-gray-600 mb-1">Формат файлов</label>
                                        <select name="format" class="w-full h-9 px-2 rounded-lg border border-gray-300 text-sm bg-gray-50">
                                            <option value="auto">Авто (PDF / Word / Excel)</option>
                                            <option value="pdf">PDF</option>
                                            <option value="docx">Word (DOCX)</option>
                                            <option value="xlsx">Excel (XLSX)</option>
                                            <option value="txt">Текст (TXT)</option>
                                        </select>
                                    </div>
                                    <button type="submit" class="h-10 px-5 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold transition inline-flex items-center gap-2">
                                        <i data-lucide="file-plus-2" class="w-4 h-4"></i>
                                        Добавить компанию и документы в реестр
                                    </button>
                                </form>
                            @else
                                <p class="text-sm text-gray-500">
                                    <a href="{{ route('login') }}" class="text-blue-700 font-medium hover:underline">Войдите</a>,
                                    чтобы добавить компанию и документы в реестр.
                                </p>
                            @endauth
                        @endif
                    </div>
                @endif

                <div id="search-empty" class="bg-white rounded-xl border border-gray-200 p-12 shadow-sm text-center {{ ($companies->isNotEmpty() || $documents->isNotEmpty() || $aiCard) ? 'hidden' : '' }}">
                    <div class="w-14 h-14 rounded-xl bg-gray-100 text-gray-400 flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="search-x" class="w-7 h-7"></i>
                    </div>
                    <h2 class="text-lg font-bold text-gray-900">{{ $query === '' ? 'Введите запрос' : 'Совпадений не найдено' }}</h2>
                    <p class="text-sm text-gray-500 mt-1.5 max-w-md mx-auto">
                        @if ($query === '')
                            Укажите название компании, ИНН или номер документа — или спросите AI-помощника справа: найденное появится здесь.
                        @else
                            Ни в реестре, ни у GigaChat ничего не нашлось. Попробуйте изменить запрос или спросить помощника.
                        @endif
                    </p>
                </div>
            </div>

            <!-- Чат-бот -->
            <aside class="lg:col-span-3">
                @include('partials.ai-chat')
            </aside>
        </div>
    </div>
@endsection
