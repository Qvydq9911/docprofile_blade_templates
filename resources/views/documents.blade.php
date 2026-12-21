@extends('layouts.app')

@section('title', 'Документы — DocProfile')

@section('content')
    @php
        $typeLabels = ['contract' => 'Договор', 'act' => 'Акт', 'invoice' => 'Счёт', 'charter' => 'Уставный'];
        $typeColors = [
            'contract' => 'bg-blue-50 text-blue-700',
            'act' => 'bg-emerald-50 text-emerald-700',
            'invoice' => 'bg-amber-50 text-amber-700',
            'charter' => 'bg-violet-50 text-violet-700',
        ];
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="text-sm text-gray-500 mb-4 flex items-center gap-2">
            <a href="{{ url('/') }}" class="hover:text-blue-700">Главная</a>
            <span>/</span>
            <span class="text-gray-800">Документы</span>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Документы в базе</h1>
            <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-sm font-semibold">{{ $total }}</span>
        </div>

        <form method="GET" action="{{ url('/documents') }}" class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 mb-6 flex flex-col lg:flex-row gap-3">
            <input type="text" name="q" value="{{ $q }}" placeholder="Название, номер, компания или ИНН..."
                   class="flex-1 h-10 px-3 rounded-lg border border-gray-300 text-sm focus:border-blue-600 focus:outline-none">
            <select name="type" class="h-10 px-3 rounded-lg border border-gray-300 text-sm bg-gray-50">
                <option value="">Все типы</option>
                <option value="contract" @selected($type === 'contract')>Договоры</option>
                <option value="act" @selected($type === 'act')>Акты</option>
                <option value="invoice" @selected($type === 'invoice')>Счета</option>
                <option value="charter" @selected($type === 'charter')>Уставные документы</option>
            </select>
            <select name="sort" class="h-10 px-3 rounded-lg border border-gray-300 text-sm bg-gray-50">
                <option value="new" @selected($sort === 'new')>Сначала новые</option>
                <option value="old" @selected($sort === 'old')>Сначала старые</option>
                <option value="title" @selected($sort === 'title')>По названию</option>
            </select>
            <button class="h-10 px-5 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold transition">Применить</button>
            @if ($q !== '' || $type !== '' || $sort !== 'new')
                <a href="{{ url('/documents') }}" class="h-10 px-4 rounded-lg border border-gray-200 text-sm text-gray-600 hover:text-blue-700 flex items-center transition">Сбросить</a>
            @endif
        </form>

        @if ($documents->isNotEmpty())
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm divide-y divide-gray-100">
                @foreach ($documents as $d)
                    @php
                        $size = $d->file_size ?? $d->size;
                        $ext = strtoupper($d->extension ?? pathinfo((string) ($d->file_path ?? $d->path ?? ''), PATHINFO_EXTENSION));
                    @endphp
                    <div class="p-4 flex flex-wrap items-center gap-3 hover:bg-gray-50 transition">
                        <span class="w-12 h-10 rounded-lg bg-gray-100 text-gray-600 text-[10px] font-bold flex items-center justify-center shrink-0">{{ $ext ?: 'FILE' }}</span>
                        <div class="min-w-0 flex-1">
                            <div class="font-semibold text-gray-900 truncate">{{ $d->title }}</div>
                            <div class="text-xs text-gray-500 truncate">
                                № {{ $d->number ?: 'б/н' }}
                                @if ($d->company)
                                    · <a href="{{ url('/company/' . $d->company->id) }}" class="hover:text-blue-700">{{ $d->company->name }}</a>
                                @endif
                            </div>
                        </div>
                        <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $typeColors[$d->type] ?? 'bg-gray-100 text-gray-600' }}">{{ $typeLabels[$d->type] ?? 'Документ' }}</span>
                        <span class="text-xs text-gray-400 w-20 text-right">
                            @if ($size){{ $size >= 1024 ? number_format($size / 1024, 1, ',', ' ') . ' КБ' : $size . ' Б' }}@endif
                        </span>
                        <span class="text-xs text-gray-400 w-24 text-right">{{ $d->created_at?->format('d.m.Y') }}</span>
                        <a href="{{ url('/documents/' . $d->id . '/preview') }}" title="Просмотр" class="inline-flex items-center justify-center h-9 w-9 rounded-lg border border-gray-200 text-gray-500 hover:text-indigo-700 hover:border-indigo-500 transition shrink-0"><i data-lucide="eye" class="w-4 h-4"></i></a>
                                    <a href="{{ url('/documents/' . $d->id . '/download') }}"
                           class="h-9 px-3 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-xs font-semibold inline-flex items-center gap-1.5 transition">
                            <i data-lucide="download" class="w-4 h-4"></i> Скачать
                        </a>
                        @auth
                            <form method="POST" action="{{ url('/documents/' . $d->id) }}" onsubmit="return confirm('Удалить этот документ?');">
                                @csrf
                                @method('DELETE')
                                <button title="Удалить" class="h-9 w-9 rounded-lg border border-gray-200 text-gray-400 hover:text-red-600 hover:border-red-300 flex items-center justify-center transition">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        @endauth
                    </div>
                @endforeach
            </div>
            <div class="mt-6">{{ $documents->links() }}</div>
        @else
            <div class="bg-white rounded-xl border border-gray-200 p-12 shadow-sm text-center">
                <div class="w-14 h-14 rounded-xl bg-gray-100 text-gray-400 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="folder-open" class="w-7 h-7"></i>
                </div>
                <h2 class="text-lg font-bold text-gray-900">Документов пока нет</h2>
                <p class="text-sm text-gray-500 mt-1.5 max-w-md mx-auto">
                    Найдите компанию через умный поиск и добавьте её типовые документы — они появятся здесь.
                </p>
                <a href="{{ url('/search') }}" class="mt-4 inline-flex h-10 px-5 items-center rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold transition">Перейти к поиску</a>
            </div>
        @endif
    </div>
@endsection
