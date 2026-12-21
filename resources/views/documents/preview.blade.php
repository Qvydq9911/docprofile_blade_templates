@extends('layouts.app')
@section('title', $document->title . ' — DocProfile')

@section('content')
@php
    $fmt = [
        'pdf'  => ['PDF', 'bg-red-50 text-red-700 border-red-200', 'file-text'],
        'docx' => ['Word', 'bg-blue-50 text-blue-700 border-blue-200', 'file-type'],
        'doc'  => ['Word', 'bg-blue-50 text-blue-700 border-blue-200', 'file-type'],
        'xlsx' => ['Excel', 'bg-emerald-50 text-emerald-700 border-emerald-200', 'table'],
        'xls'  => ['Excel', 'bg-emerald-50 text-emerald-700 border-emerald-200', 'table'],
        'txt'  => ['Текст', 'bg-gray-100 text-gray-600 border-gray-200', 'file-text'],
    ][$ext] ?? [strtoupper($ext ?: 'FILE'), 'bg-gray-100 text-gray-600 border-gray-200', 'file'];
    $size = $document->file_size ?? $document->size;
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="text-sm text-gray-500 mb-4 flex items-center gap-2 flex-wrap">
        <a href="{{ url('/') }}" class="hover:text-blue-700">Главная</a><span>/</span>
        <a href="{{ url('/documents') }}" class="hover:text-blue-700">Документы</a><span>/</span>
        <span class="text-gray-800 truncate">{{ $document->title }}</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2 font-semibold text-gray-900 min-w-0">
                        <i data-lucide="eye" class="w-5 h-5 text-indigo-600 shrink-0"></i>
                        <span class="truncate">Просмотр документа</span>
                    </div>
                    <span class="px-2.5 py-1 rounded-full border text-xs font-semibold {{ $fmt[1] }}">{{ $fmt[0] }}</span>
                </div>

                @if ($ext === 'pdf' && $fileUrl)
                    <iframe src="{{ $fileUrl }}" title="Просмотр PDF" class="w-full border-0 bg-gray-100" style="height: 72vh;"></iframe>
                @elseif ($content)
                    <div class="p-6 sm:p-8">
                        <div class="border-b-2 border-blue-700 pb-3 mb-5">
                            <div class="text-lg font-bold text-blue-700">{{ $document->company?->name }}</div>
                            <div class="text-xs text-gray-500">Реестр корпоративных документов DocProfile · ИНН {{ $document->company?->inn ?? '—' }}</div>
                        </div>
                        <h1 class="text-xl font-bold text-gray-900 text-center">{{ $document->title }}</h1>
                        <div class="text-sm text-gray-500 text-center mt-1 mb-6">№ {{ $document->number ?: 'б/н' }} · {{ $document->created_at?->format('d.m.Y') }}</div>
                        <div class="space-y-4 text-[15px] leading-7 text-gray-800 text-justify">
                            @foreach (preg_split('/\n{2,}/u', trim($content)) ?: [] as $p)
                                @if (trim($p))<p>{{ trim($p) }}</p>@endif
                            @endforeach
                        </div>
                        <div class="mt-8 border border-dashed border-gray-300 rounded-lg px-4 py-3 text-xs text-gray-500">
                            УЧЕБНЫЙ ОБРАЗЕЦ. Сформировано автоматически (GigaChat + DocProfile). Не является юридически значимым документом.
                        </div>
                    </div>
                @else
                    <div class="p-12 text-center">
                        <div class="w-14 h-14 rounded-xl bg-gray-100 text-gray-400 flex items-center justify-center mx-auto mb-4">
                            <i data-lucide="{{ $fmt[2] }}" class="w-7 h-7"></i>
                        </div>
                        <h2 class="text-lg font-bold text-gray-900">Предпросмотр недоступен для этого файла</h2>
                        <p class="text-sm text-gray-500 mt-1 mb-5 max-w-md mx-auto">Формат {{ $fmt[0] }} открывается в соответствующем приложении. Скачайте файл, чтобы查看 его содержимое.</p>
                        <a href="{{ url('/documents/' . $document->id . '/download') }}" class="inline-flex h-10 px-5 items-center gap-2 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold transition">
                            <i data-lucide="download" class="w-4 h-4"></i> Скачать файл
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <aside class="lg:col-span-1 space-y-4">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                <h2 class="font-bold text-gray-900 mb-4">Карточка документа</h2>
                <dl class="space-y-3 text-sm">
                    <div class="flex justify-between gap-3"><dt class="text-gray-500">Компания</dt><dd class="font-medium text-right">@if ($document->company)<a href="{{ url('/company/' . $document->company->id) }}" class="text-blue-700 hover:underline">{{ $document->company->name }}</a>@else — @endif</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-gray-500">Номер</dt><dd class="font-medium">{{ $document->number ?: 'б/н' }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-gray-500">Формат</dt><dd><span class="px-2 py-0.5 rounded-full border text-xs font-semibold {{ $fmt[1] }}">{{ $fmt[0] }}</span></dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-gray-500">Размер</dt><dd class="font-medium">@if ($size){{ $size >= 1024 ? number_format($size / 1024, 1, ',', ' ') . ' КБ' : $size . ' Б' }}@else — @endif</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-gray-500">Добавлен</dt><dd class="font-medium">{{ $document->created_at?->format('d.m.Y H:i') }}</dd></div>
                </dl>
                <a href="{{ url('/documents/' . $document->id . '/download') }}" class="mt-5 w-full h-10 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold transition flex items-center justify-center gap-2">
                    <i data-lucide="download" class="w-4 h-4"></i> Скачать {{ $fmt[0] }}
                </a>
                @if ($document->company)
                    <a href="{{ url('/company/' . $document->company->id) }}" class="mt-2 w-full h-10 rounded-lg border border-gray-200 text-gray-700 hover:border-blue-600 hover:text-blue-700 text-sm font-semibold transition flex items-center justify-center gap-2">
                        <i data-lucide="building-2" class="w-4 h-4"></i> Все документы компании
                    </a>
                @endif
            </div>
        </aside>
    </div>
</div>
@endsection
