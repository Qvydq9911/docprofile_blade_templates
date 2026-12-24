@extends('layouts.app')
@section('title', 'Сравнение компаний — DocProfile')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="text-sm text-gray-500 mb-4 flex items-center gap-2">
        <a href="{{ url('/') }}" class="hover:text-blue-700">Главная</a><span>/</span>
        <span class="text-gray-800">Сравнение компаний</span>
    </div>

    <h1 class="text-3xl font-bold text-gray-900 mb-6 flex items-center gap-2">
        <i data-lucide="git-compare" class="w-8 h-8 text-blue-700"></i>
        Сравнение компаний по критериям
    </h1>

    @php
    $initialData = $initial->map(function($c) {
        return [
            'id' => $c->id,
            'name' => $c->name,
            'inn' => $c->inn,
            'city' => $c->city ?: '—',
            'docs' => (int) $c->documents_count,
        ];
    })->values()->all();
@endphp

<form method="GET" action="{{ route('compare.index') }}" id="compare-form" data-initial='@json($initialData)' data-search-url="{{ route('compare.search') }}">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">1. Найдите и отметьте компании</h2>
                <input type="text" id="search-input" placeholder="Название, ИНН, город или отрасль..."
                       class="w-full h-11 px-4 rounded-lg border border-gray-300 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none mb-3">
                <div id="search-results" class="max-h-96 overflow-y-auto border border-gray-100 rounded-lg divide-y">
                    @foreach ($initial as $c)
                        <label class="flex items-center gap-3 p-3 hover:bg-gray-50 cursor-pointer transition">
                            <input type="checkbox" class="company-check w-4 h-4 text-blue-600 rounded border-gray-300"
                                   value="{{ $c->id }}" data-name="{{ $c->name }}" data-inn="{{ $c->inn }}"
                                   {{ in_array($c->id, $selectedIds) ? 'checked' : '' }}>
                            <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-blue-600 to-indigo-600 text-white text-xs font-bold flex items-center justify-center shrink-0">
                                {{ mb_strtoupper(mb_substr($c->name, 0, 2)) }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="text-sm font-medium text-gray-900 truncate">{{ $c->name }}</div>
                                <div class="text-xs text-gray-500">ИНН {{ $c->inn }} · {{ $c->city ?: '—' }} · {{ $c->documents_count }} док.</div>
                            </div>
                        </label>
                    @endforeach
                </div>
                <p class="text-xs text-gray-400 mt-2">Максимум 4 компании. Начальный список — топ-20 по документам.</p>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">2. Выбрано для сравнения</h2>
                <div id="selected-slots" class="space-y-3 mb-4">
                    @for ($i = 0; $i < 4; $i++)
                        <div class="slot flex items-center gap-3 p-3 rounded-lg border-2 border-dashed border-gray-200 text-gray-400 text-sm" data-slot="{{ $i }}">
                            <span class="w-7 h-7 rounded-full bg-gray-100 flex items-center justify-center text-xs font-bold">{{ $i + 1 }}</span>
                            <span class="slot-text">— компания не выбрана —</span>
                        </div>
                    @endfor
                </div>
                <button type="submit" id="compare-btn" disabled
                        class="w-full h-11 rounded-lg font-semibold text-sm transition flex items-center justify-center gap-2 bg-gray-200 text-gray-400 cursor-not-allowed">
                    <i data-lucide="git-compare" class="w-4 h-4"></i>
                    Сравнить (выберите минимум 2)
                </button>
            </div>
        </div>
    </form>

    @if (count($comparison) >= 2)
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden mb-6">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <i data-lucide="table" class="w-5 h-5 text-blue-700"></i> Сводное сравнение
                </h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
                        <tr>
                            <th class="text-left px-4 py-3">Критерий</th>
                            @foreach ($comparison as $i => $c)
                                <th class="text-center px-4 py-3 min-w-[160px]">
                                    <span class="inline-flex w-6 h-6 rounded-full bg-blue-700 text-white text-xs font-bold items-center justify-center mb-1">{{ $i + 1 }}</span>
                                    <a href="{{ url('/company/' . $c['id']) }}" class="font-semibold text-gray-900 hover:text-blue-700 block">{{ $c['name'] }}</a>
                                    <div class="text-xs text-gray-500 font-normal">{{ $c['type'] }} · {{ $c['city'] }}</div>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <tr>
                            <td class="px-4 py-3 font-medium text-gray-900">Тип</td>
                            @foreach ($comparison as $c)
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $c['type']==='ПАО' ? 'bg-purple-50 text-purple-700' : ($c['type']==='ООО' ? 'bg-blue-50 text-blue-700' : 'bg-gray-100 text-gray-700') }}">{{ $c['type'] }}</span>
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="px-4 py-3 font-medium text-gray-900">Отрасль</td>
                            @foreach ($comparison as $c)
                                <td class="px-4 py-3 text-center text-xs text-gray-600">{{ $c['industry'] }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="px-4 py-3 font-medium text-gray-900">Город</td>
                            @foreach ($comparison as $c)
                                <td class="px-4 py-3 text-center text-xs text-gray-600">{{ $c['city'] }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="px-4 py-3 font-medium text-gray-900">Руководитель</td>
                            @foreach ($comparison as $c)
                                <td class="px-4 py-3 text-center text-xs text-gray-600">{{ $c['director'] }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="px-4 py-3 font-medium text-gray-900">Документов</td>
                            @foreach ($comparison as $c)
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">{{ $c['documents_count'] }}</span>
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="px-4 py-3 font-medium text-gray-900">Скачиваний</td>
                            @foreach ($comparison as $c)
                                <td class="px-4 py-3 text-center font-semibold text-gray-700">{{ $c['downloads'] }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="px-4 py-3 font-medium text-gray-900">Рейтинг</td>
                            @foreach ($comparison as $c)
                                <td class="px-4 py-3 text-center">
                                    <div class="flex items-center justify-center gap-0.5 text-yellow-500 text-xs">
                                        @for ($s = 0; $s < 5; $s++)
                                            @if ($s < round($c['avg_rating']))
                                                ★
                                            @else
                                                ☆
                                            @endif
                                        @endfor
                                    </div>
                                    <div class="text-xs font-semibold text-gray-700">{{ $c['avg_rating'] }} <span class="text-gray-400 font-normal">({{ $c['reviews_count'] }})</span></div>
                                </td>
                            @endforeach
                        </tr>
                        <tr class="bg-blue-50">
                            <td class="px-4 py-3 font-bold text-gray-900">Общий балл</td>
                            @foreach ($comparison as $c)
                                <td class="px-4 py-3 text-center">
                                    <span class="px-3 py-1 rounded-full text-sm font-bold {{ $c['total_score']>=80 ? 'bg-emerald-500 text-white' : ($c['total_score']>=60 ? 'bg-amber-500 text-white' : 'bg-red-500 text-white') }}">{{ $c['total_score'] }}/100</span>
                                </td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 mb-6">
            <h3 class="text-lg font-bold text-gray-900 mb-5 flex items-center gap-2">
                <i data-lucide="target" class="w-5 h-5 text-blue-700"></i> Детализация по 4 критериям
            </h3>
            @foreach (['Полнота реквизитов', 'Наличие документов', 'Актуальность данных', 'Качество карточки'] as $critName)
                <div class="mb-5 last:mb-0">
                    <h4 class="font-semibold text-gray-900 mb-3 text-sm">{{ $critName }}</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3">
                        @foreach ($comparison as $i => $c)
                            @php
                                $cd = collect($c['criteria'])->firstWhere('name', $critName);
                                $rating = $cd['rating'] ?? 0;
                                $percent = $cd['percent'] ?? 0;
                                $comment = $cd['comments'][0] ?? '';
                            @endphp
                            <div class="border rounded-lg p-3 {{ $percent >= 80 ? 'border-emerald-200 bg-emerald-50/40' : ($percent >= 60 ? 'border-amber-200 bg-amber-50/40' : 'border-red-200 bg-red-50/40') }}">
                                <div class="flex items-center justify-between mb-1.5">
                                    <span class="inline-flex w-5 h-5 rounded-full bg-blue-700 text-white text-[10px] font-bold items-center justify-center">{{ $i + 1 }}</span>
                                    <span class="text-yellow-500 text-xs">
                                        @for ($s = 0; $s < 5; $s++)
                                            @if ($s < round($rating))★@else☆@endif
                                        @endfor
                                    </span>
                                </div>
                                <div class="text-xs text-gray-700 truncate mb-1.5">{{ $c['name'] }}</div>
                                <div class="h-1.5 bg-white rounded-full overflow-hidden mb-1.5">
                                    <div class="h-full rounded-full" style="width: {{ $percent }}%; background: {{ $percent >= 80 ? '#10b981' : ($percent >= 60 ? '#f59e0b' : '#ef4444') }};"></div>
                                </div>
                                <div class="text-[11px] text-gray-500">{{ $rating }}/5 · {{ $percent }}%</div>
                                @if ($comment)
                                    <div class="text-[11px] text-gray-500 italic mt-1.5 leading-snug">{{ $comment }}</div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        @php $best = collect($comparison)->sortByDesc('total_score')->first(); @endphp
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-200 p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-3 flex items-center gap-2">
                <i data-lucide="trophy" class="w-5 h-5 text-amber-600"></i> Вывод
            </h3>
            <p class="text-gray-700 leading-relaxed">
                Лидер сравнения — <b>{{ $best['name'] }}</b> с баллом <b>{{ $best['total_score'] }}/100</b>
                и рейтингом <b>{{ $best['avg_rating'] }}/5</b> ({{ $best['reviews_count'] }} оценок).
                У компании <b>{{ $best['documents_count'] }} документов</b> и <b>{{ $best['downloads'] }}</b> скачиваний.
                Отрасль: {{ $best['industry'] }}, город: {{ $best['city'] }}.
            </p>
        </div>
    @elseif (count($selectedIds) === 1)
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-6 text-center">
            <p class="text-amber-900 font-semibold">Отметьте ещё хотя бы одну компанию — сравнение требует минимум 2.</p>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
(function () {
    var form = document.getElementById('compare-form');
    if (!form) return;
    var initial = [];
    try { initial = JSON.parse(form.dataset.initial || '[]'); } catch (e) { initial = []; }
    var searchUrl = form.dataset.searchUrl;
    var MAX = 4;
    var input = document.getElementById('search-input');
    var resultsBox = document.getElementById('search-results');
    var slots = document.querySelectorAll('.slot');
    var btn = document.getElementById('compare-btn');

    function selectedIds() {
        return Array.from(document.querySelectorAll('.company-check:checked')).map(function (i) { return parseInt(i.value); });
    }

    function refreshSlots() {
        var ids = selectedIds();
        slots.forEach(function (slot, idx) {
            var cb = document.querySelector('.company-check[value="' + ids[idx] + '"]');
            var textEl = slot.querySelector('.slot-text');
            var numEl = slot.querySelector('span');
            if (cb) {
                slot.classList.remove('border-dashed', 'border-gray-200', 'text-gray-400');
                slot.classList.add('border-blue-500', 'bg-blue-50', 'text-gray-900');
                textEl.textContent = cb.dataset.name + ' · ИНН ' + cb.dataset.inn;
                numEl.classList.remove('bg-gray-100');
                numEl.classList.add('bg-blue-700', 'text-white');
            } else {
                slot.classList.add('border-dashed', 'border-gray-200', 'text-gray-400');
                slot.classList.remove('border-blue-500', 'bg-blue-50', 'text-gray-900');
                textEl.textContent = '— компания не выбрана —';
                numEl.classList.add('bg-gray-100');
                numEl.classList.remove('bg-blue-700', 'text-white');
            }
        });
        var n = ids.length;
        btn.disabled = n < 2;
        if (n < 2) {
            btn.className = 'w-full h-11 rounded-lg font-semibold text-sm transition flex items-center justify-center gap-2 bg-gray-200 text-gray-400 cursor-not-allowed';
            btn.textContent = 'Сравнить (выберите минимум 2)';
        } else {
            btn.className = 'w-full h-11 rounded-lg font-semibold text-sm transition flex items-center justify-center gap-2 bg-blue-700 hover:bg-blue-800 text-white';
            btn.textContent = 'Сравнить ' + n + ' компани' + (n === 1 ? 'я' : 'и');
        }
    }

    function esc(s) {
        return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    function renderList(items) {
        if (!items.length) {
            resultsBox.innerHTML = '<div class="p-6 text-center text-sm text-gray-400">Ничего не найдено</div>';
            return;
        }
        var sel = new Set(selectedIds());
        resultsBox.innerHTML = items.map(function (c) {
            return '<label class="flex items-center gap-3 p-3 hover:bg-gray-50 cursor-pointer transition">' +
                '<input type="checkbox" class="company-check w-4 h-4 text-blue-600 rounded border-gray-300" value="' + c.id + '" data-name="' + esc(c.name) + '" data-inn="' + esc(c.inn) + '" ' + (sel.has(c.id) ? 'checked' : '') + '>' +
                '<div class="w-9 h-9 rounded-lg bg-gradient-to-br from-blue-600 to-indigo-600 text-white text-xs font-bold flex items-center justify-center shrink-0">' + esc(c.name.slice(0, 2).toUpperCase()) + '</div>' +
                '<div class="min-w-0 flex-1"><div class="text-sm font-medium text-gray-900 truncate">' + esc(c.name) + '</div>' +
                '<div class="text-xs text-gray-500">ИНН ' + esc(c.inn) + ' · ' + esc(c.city) + ' · ' + c.docs + ' док.</div></div></label>';
        }).join('');
        bindChecks();
    }

    function bindChecks() {
        document.querySelectorAll('.company-check').forEach(function (cb) {
            cb.onchange = function () {
                if (cb.checked && selectedIds().length > MAX) { cb.checked = false; return; }
                refreshSlots();
            };
        });
    }

    var timer;
    if (input) {
        input.addEventListener('input', function () {
            clearTimeout(timer);
            timer = setTimeout(function () {
                var q = input.value.trim();
                if (q.length < 1) { renderList(initial); return; }
                fetch(searchUrl + '?q=' + encodeURIComponent(q))
                    .then(function (r) { return r.json(); })
                    .then(renderList);
            }, 250);
        });
    }

    form.addEventListener('submit', function () {
        form.querySelectorAll('input[name="ids[]"]').forEach(function (i) { i.remove(); });
        selectedIds().forEach(function (id) {
            var h = document.createElement('input');
            h.type = 'hidden'; h.name = 'ids[]'; h.value = id;
            form.appendChild(h);
        });
    });

    bindChecks();
    refreshSlots();
})();
</script>
@endpush
