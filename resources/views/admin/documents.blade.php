@extends('layouts.app')
@section('title', 'Документы — Админ')
@section('content')
<div class="flex min-h-screen bg-slate-50">
    @include('admin.partials.sidebar')
    <main class="flex-1 p-8 overflow-x-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Документы</h1>
                <p class="text-sm text-slate-500 mt-0.5">Модерация и управление файлами</p>
            </div>
            <span class="px-3 py-1 rounded-full bg-slate-200 text-slate-700 text-xs font-semibold">Всего: {{ $documents->total() }}</span>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif

        <form method="GET" class="bg-white rounded-xl border border-slate-200 shadow-sm p-4 mb-4 flex flex-col lg:flex-row gap-3">
            <input type="text" name="q" value="{{ $q }}" placeholder="Название, номер, компания..." class="flex-1 h-10 px-3 rounded-lg border border-slate-300 text-sm">
            <select name="type" class="h-10 px-3 rounded-lg border border-slate-300 text-sm bg-white">
                <option value="">Все типы</option>
                <option value="contract" @selected($type === 'contract')>Договоры</option>
                <option value="act" @selected($type === 'act')>Акты</option>
                <option value="invoice" @selected($type === 'invoice')>Счета</option>
                <option value="charter" @selected($type === 'charter')>Уставные</option>
            </select>
            <select name="ext" class="h-10 px-3 rounded-lg border border-slate-300 text-sm bg-white">
                <option value="">Все форматы</option>
                <option value="pdf" @selected($ext === 'pdf')>PDF</option>
                <option value="docx" @selected($ext === 'docx')>DOCX</option>
                <option value="xlsx" @selected($ext === 'xlsx')>XLSX</option>
                <option value="txt" @selected($ext === 'txt')>TXT</option>
            </select>
            <select name="sort" class="h-10 px-3 rounded-lg border border-slate-300 text-sm bg-white">
                <option value="new" @selected($sort === 'new')>Сначала новые</option>
                <option value="title" @selected($sort === 'title')>По названию</option>
                <option value="size" @selected($sort === 'size')>По размеру</option>
            </select>
            <button class="h-10 px-5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">Применить</button>
        </form>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm min-w-[900px]">
                    <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
                        <tr>
                            <th class="text-left px-4 py-3">Документ</th>
                            <th class="text-left px-4 py-3">Компания</th>
                            <th class="text-left px-4 py-3">Тип</th>
                            <th class="text-left px-4 py-3">Формат</th>
                            <th class="text-left px-4 py-3">Загрузил</th>
                            <th class="text-right px-4 py-3">Действия</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @php $typeLabels = ['contract' => 'Договор', 'act' => 'Акт', 'invoice' => 'Счёт', 'charter' => 'Уставный']; @endphp
                        @foreach ($documents as $d)
                            @php $ext = strtoupper($d->extension ?? pathinfo((string) ($d->file_path ?? $d->path ?? ''), PATHINFO_EXTENSION)); @endphp
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3">
                                    <div class="font-medium text-slate-900 truncate max-w-[240px]">{{ $d->title }}</div>
                                    <div class="text-xs text-slate-500">№ {{ $d->number ?: 'б/н' }} · {{ $d->created_at?->format('d.m.Y') }}</div>
                                </td>
                                <td class="px-4 py-3 text-slate-600">{{ $d->company?->name ?? '—' }}</td>
                                <td class="px-4 py-3"><span class="px-2 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-semibold">{{ $typeLabels[$d->type] ?? '—' }}</span></td>
                                <td class="px-4 py-3"><span class="px-2 py-1 rounded-full bg-indigo-50 text-indigo-700 text-xs font-semibold">{{ $ext }}</span></td>
                                <td class="px-4 py-3 text-xs text-slate-500">{{ $d->user?->name ?? 'GigaChat' }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ url('/documents/' . $d->id . '/preview') }}" class="h-8 w-8 rounded-lg border border-slate-200 text-slate-500 hover:text-indigo-700 hover:border-indigo-500 flex items-center justify-center">
                                            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                        </a>
                                        <form method="POST" action="{{ url('/admin/documents/' . $d->id) }}" onsubmit="return confirm('Удалить «{{ $d->title }}»?');">
                                            @csrf @method('DELETE')
                                            <button class="h-8 w-8 rounded-lg border border-slate-200 text-slate-400 hover:text-red-600 hover:border-red-300 flex items-center justify-center">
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
            <div class="px-4 py-3 border-t border-slate-100">{{ $documents->links() }}</div>
        </div>
    </main>
</div>
@endsection
