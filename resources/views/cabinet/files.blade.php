@extends('layouts.app')
@section('title', 'Мои файлы — DocProfile')

@section('content')
@php
    $typeLabels = ['contract' => 'Договор', 'act' => 'Акт', 'invoice' => 'Счёт', 'charter' => 'Уставный'];
    $typeColors = ['contract' => 'bg-blue-50 text-blue-700', 'act' => 'bg-emerald-50 text-emerald-700', 'invoice' => 'bg-amber-50 text-amber-700', 'charter' => 'bg-violet-50 text-violet-700'];
@endphp
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="text-sm text-gray-500 mb-4 flex items-center gap-2">
        <a href="{{ url('/') }}" class="hover:text-blue-700">Главная</a><span>/</span>
        <a href="{{ route('profile') }}" class="hover:text-blue-700">Кабинет</a><span>/</span><span class="text-gray-800">Мои файлы</span>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <aside class="lg:col-span-1">@include('cabinet.partials.sidebar')</aside>

        <div class="lg:col-span-3 space-y-4">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 flex flex-col xl:flex-row gap-3">
                <form method="GET" action="{{ route('profile.files') }}" class="flex flex-col sm:flex-row gap-3 flex-1">
                    <input type="text" name="q" value="{{ $q }}" placeholder="Название или номер..."
                           class="flex-1 h-10 px-3 rounded-lg border border-gray-300 text-sm focus:border-blue-600 focus:outline-none">
                    <select name="type" class="h-10 px-3 rounded-lg border border-gray-300 text-sm bg-gray-50">
                        <option value="">Все типы</option>
                        <option value="contract" @selected($type === 'contract')>Договоры</option>
                        <option value="act" @selected($type === 'act')>Акты</option>
                        <option value="invoice" @selected($type === 'invoice')>Счета</option>
                        <option value="charter" @selected($type === 'charter')>Уставные</option>
                    </select>
                    <select name="sort" class="h-10 px-3 rounded-lg border border-gray-300 text-sm bg-gray-50">
                        <option value="new" @selected($sort === 'new')>Сначала новые</option>
                        <option value="old" @selected($sort === 'old')>Сначала старые</option>
                        <option value="title" @selected($sort === 'title')>По названию</option>
                    </select>
                    <button class="h-10 px-4 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold transition">Фильтр</button>
                </form>
                <button data-open-upload class="h-10 px-5 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold inline-flex items-center gap-2 transition shrink-0">
                    <i data-lucide="upload" class="w-4 h-4"></i> Загрузить файл
                </button>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                @if ($documents->isNotEmpty())
                    <div class="overflow-x-auto cab-scroll">
                        <table class="w-full text-sm min-w-[720px]">
                            <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
                                <tr>
                                    <th class="text-left px-4 py-3 font-semibold">Документ</th>
                                    <th class="text-left px-4 py-3 font-semibold">Компания</th>
                                    <th class="text-left px-4 py-3 font-semibold">Тип</th>
                                    <th class="text-right px-4 py-3 font-semibold">Размер</th>
                                    <th class="text-right px-4 py-3 font-semibold">Дата</th>
                                    <th class="text-right px-4 py-3 font-semibold">Действия</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($documents as $d)
                                    @php
                                        $size = $d->file_size ?? $d->size;
                                        $ext = strtoupper($d->extension ?? pathinfo((string) ($d->file_path ?? $d->path ?? ''), PATHINFO_EXTENSION));
                                    @endphp
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-4 py-3">
                                            <div class="flex items-center gap-3">
                                                <span class="w-10 h-9 rounded-lg bg-gray-100 text-gray-600 text-[10px] font-bold flex items-center justify-center shrink-0">{{ $ext ?: 'FILE' }}</span>
                                                <div class="min-w-0">
                                                    <div class="font-semibold text-gray-900 truncate max-w-[220px]">{{ $d->title }}</div>
                                                    <div class="text-xs text-gray-500">№ {{ $d->number ?: 'б/н' }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 text-gray-600">{{ $d->company?->name ?? '—' }}</td>
                                        <td class="px-4 py-3"><span class="px-2 py-1 rounded-full text-xs font-semibold {{ $typeColors[$d->type] ?? 'bg-gray-100 text-gray-600' }}">{{ $typeLabels[$d->type] ?? 'Документ' }}</span></td>
                                        <td class="px-4 py-3 text-right text-xs text-gray-500">@if ($size){{ $size >= 1024 ? number_format($size / 1024, 1, ',', ' ') . ' КБ' : $size . ' Б' }}@endif</td>
                                        <td class="px-4 py-3 text-right text-xs text-gray-500">{{ $d->created_at?->format('d.m.Y') }}</td>
                                        <td class="px-4 py-3">
                                            <div class="flex items-center justify-end gap-1.5">
                                                <button data-edit data-id="{{ $d->id }}" data-title="{{ $d->title }}" data-number="{{ $d->number }}" data-type="{{ $d->type }}"
                                                        title="Редактировать" class="h-8 w-8 rounded-lg border border-gray-200 text-gray-500 hover:text-blue-700 hover:border-blue-600 flex items-center justify-center transition">
                                                    <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                                </button>
                                                <a href="{{ url('/documents/' . $d->id . '/preview') }}" title="Просмотр" class="inline-flex items-center justify-center h-9 w-9 rounded-lg border border-gray-200 text-gray-500 hover:text-indigo-700 hover:border-indigo-500 transition shrink-0"><i data-lucide="eye" class="w-4 h-4"></i></a>
                                    <a href="{{ url('/documents/' . $d->id . '/download') }}" title="Скачать"
                                                   class="h-8 w-8 rounded-lg border border-gray-200 text-gray-500 hover:text-emerald-700 hover:border-emerald-500 flex items-center justify-center transition">
                                                    <i data-lucide="download" class="w-3.5 h-3.5"></i>
                                                </a>
                                                <form method="POST" action="{{ url('/profile/documents/' . $d->id) }}" onsubmit="return confirm('Удалить документ «{{ $d->title }}»?');">
                                                    @csrf @method('DELETE')
                                                    <button title="Удалить" class="h-8 w-8 rounded-lg border border-gray-200 text-gray-400 hover:text-red-600 hover:border-red-300 flex items-center justify-center transition">
                                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="px-4 py-3 border-t border-gray-100">{{ $documents->links() }}</div>
                @else
                    <div class="p-12 text-center">
                        <div class="w-14 h-14 rounded-xl bg-gray-100 text-gray-400 flex items-center justify-center mx-auto mb-4"><i data-lucide="file-up" class="w-7 h-7"></i></div>
                        <h2 class="text-lg font-bold text-gray-900">Файлов пока нет</h2>
                        <p class="text-sm text-gray-500 mt-1 mb-4">Загрузите первый документ — он появится здесь и в общем реестре.</p>
                        <button data-open-upload class="h-10 px-5 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold transition">Загрузить файл</button>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Модалка загрузки -->
<div id="modal-upload" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-gray-900/50 backdrop-blur-sm" data-close></div>
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md p-6 cab-modal">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-gray-900 text-lg">Загрузить документ</h3>
            <button data-close class="text-gray-400 hover:text-gray-700"><i data-lucide="x" class="w-5 h-5"></i></button>
        </div>
        <form method="POST" action="{{ route('profile.documents.store') }}" enctype="multipart/form-data" class="space-y-4 text-sm">
            @csrf
            <div>
                <label class="font-medium text-gray-700 block mb-1.5">Компания <span class="text-red-500">*</span></label>
                <select name="company_id" required class="w-full h-10 px-3 rounded-lg border border-gray-300 bg-gray-50">
                    <option value="">Выберите компанию…</option>
                    @foreach ($companies as $c)
                        <option value="{{ $c->id }}" @selected(old('company_id') == $c->id)>{{ $c->name }} (ИНН {{ $c->inn ?? '—' }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="font-medium text-gray-700 block mb-1.5">Название <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title') }}" required maxlength="255" class="w-full h-10 px-3 rounded-lg border border-gray-300 focus:border-blue-600 focus:outline-none" placeholder="Договор поставки">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="font-medium text-gray-700 block mb-1.5">Номер</label>
                    <input type="text" name="number" value="{{ old('number') }}" maxlength="100" class="w-full h-10 px-3 rounded-lg border border-gray-300 focus:border-blue-600 focus:outline-none" placeholder="б/н">
                </div>
                <div>
                    <label class="font-medium text-gray-700 block mb-1.5">Тип</label>
                    <select name="type" class="w-full h-10 px-3 rounded-lg border border-gray-300 bg-gray-50">
                        <option value="">Без типа</option>
                        <option value="contract">Договор</option>
                        <option value="act">Акт</option>
                        <option value="invoice">Счёт</option>
                        <option value="charter">Уставный</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="font-medium text-gray-700 block mb-1.5">Файл <span class="text-red-500">*</span></label>
                <input type="file" name="file" required accept=".pdf,.doc,.docx,.xls,.xlsx,.txt"
                       class="w-full text-sm text-gray-600 file:mr-3 file:h-9 file:px-3 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700 file:text-xs file:font-semibold hover:file:bg-blue-100 file:cursor-pointer">
                <p class="text-xs text-gray-400 mt-1">PDF, DOCX, XLSX, TXT — до 10 МБ</p>
            </div>
            <button class="w-full h-10 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold transition">Загрузить</button>
        </form>
    </div>
</div>

<!-- Модалка редактирования -->
<div id="modal-edit" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-gray-900/50 backdrop-blur-sm" data-close></div>
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md p-6 cab-modal">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-gray-900 text-lg">Редактировать документ</h3>
            <button data-close class="text-gray-400 hover:text-gray-700"><i data-lucide="x" class="w-5 h-5"></i></button>
        </div>
        <form id="edit-form" method="POST" action="" class="space-y-4 text-sm">
            @csrf @method('PUT')
            <div>
                <label class="font-medium text-gray-700 block mb-1.5">Название <span class="text-red-500">*</span></label>
                <input id="e-title" type="text" name="title" required maxlength="255" class="w-full h-10 px-3 rounded-lg border border-gray-300 focus:border-blue-600 focus:outline-none">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="font-medium text-gray-700 block mb-1.5">Номер</label>
                    <input id="e-number" type="text" name="number" maxlength="100" class="w-full h-10 px-3 rounded-lg border border-gray-300 focus:border-blue-600 focus:outline-none">
                </div>
                <div>
                    <label class="font-medium text-gray-700 block mb-1.5">Тип</label>
                    <select id="e-type" name="type" class="w-full h-10 px-3 rounded-lg border border-gray-300 bg-gray-50">
                        <option value="">Без типа</option>
                        <option value="contract">Договор</option>
                        <option value="act">Акт</option>
                        <option value="invoice">Счёт</option>
                        <option value="charter">Уставный</option>
                    </select>
                </div>
            </div>
            <button class="w-full h-10 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold transition">Сохранить</button>
        </form>
    </div>
</div>

<style>
    @keyframes cab-in { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: none; } }
    .cab-modal { animation: cab-in .25s ease both; }
    .cab-scroll::-webkit-scrollbar { height: 8px; }
    .cab-scroll::-webkit-scrollbar-track { background: #eef2ff; }
    .cab-scroll::-webkit-scrollbar-thumb { background: #93c5fd; border-radius: 8px; }
    .cab-scroll::-webkit-scrollbar-thumb:hover { background: #2563eb; }
</style>
<script>
    (function () {
        const up = document.getElementById('modal-upload');
        const ed = document.getElementById('modal-edit');
        const open = m => m.classList.remove('hidden');
        const close = m => m.classList.add('hidden');

        document.querySelectorAll('[data-open-upload]').forEach(b => b.addEventListener('click', () => open(up)));
        document.querySelectorAll('[data-edit]').forEach(b => b.addEventListener('click', () => {
            document.getElementById('edit-form').action = '/profile/documents/' + b.dataset.id;
            document.getElementById('e-title').value = b.dataset.title || '';
            document.getElementById('e-number').value = b.dataset.number || '';
            document.getElementById('e-type').value = b.dataset.type || '';
            open(ed);
        }));
        [up, ed].forEach(m => m.querySelectorAll('[data-close]').forEach(x => x.addEventListener('click', () => close(m))));
        document.addEventListener('keydown', e => { if (e.key === 'Escape') { close(up); close(ed); } });

        if (new URLSearchParams(location.search).get('upload') === '1') open(up);
        @if ($errors->any()) open(up); @endif
    })();
</script>
@endsection
