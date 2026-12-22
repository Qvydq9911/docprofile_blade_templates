@extends('layouts.app')

@section('title', 'DocProfile — Реестр корпоративных документов')
@section('hide_header_search', true)

@section('content')
    @php
        $recent = ($recentDocuments ?? collect())->isNotEmpty() ? $recentDocuments : \App\Models\Document::with('company')->latest()->limit(6)->get();
        $companies = ($companies ?? collect());
    @endphp

    @if (session('success'))
        <div class="max-w-7xl mx-auto px-4 pt-4">
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
        </div>
    @endif

    <!-- Главный блок поиска -->
    <section class="relative overflow-hidden bg-gradient-to-b from-white to-gray-100 border-b border-gray-200 py-16 sm:py-24">
        <div class="hero-blob hero-blob-1"></div>
        <div class="hero-blob hero-blob-2"></div>

        <div class="relative max-w-4xl mx-auto px-4 text-center">
            <span class="reveal inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-50 border border-blue-100 text-blue-700 text-xs font-semibold mb-5">
                <i data-lucide="sparkles" class="w-3.5 h-3.5"></i> Умный поиск на базе GigaChat
            </span>
            <h1 class="reveal text-3xl sm:text-5xl font-bold text-gray-900 tracking-tight mb-4" style="animation-delay:.08s">
                Поиск документов и файлов
            </h1>
            <p class="reveal text-base sm:text-lg text-gray-600 mb-8 max-w-2xl mx-auto" style="animation-delay:.16s">
                Введите название компании, ИНН или номер документа — или спросите AI-помощника ниже.
            </p>

            <form action="{{ url('/search') }}" method="GET"
                  class="reveal bg-white p-2 rounded-xl shadow-lg border border-gray-200 flex flex-col sm:flex-row gap-2 max-w-3xl mx-auto" style="animation-delay:.24s">
                <div class="relative flex-1">
                    <i data-lucide="search" class="w-5 h-5 text-gray-400 absolute left-4 top-1/2 -translate-y-1/2"></i>
                    <input type="text" name="q" value="{{ request('q') }}"
                           placeholder="Название компании, ИНН или номер документа..."
                           class="w-full h-12 sm:h-14 pl-12 pr-4 text-base text-gray-900 placeholder-gray-400 rounded-lg focus:outline-none">
                </div>
                <button type="submit"
                        class="h-12 sm:h-14 px-8 bg-blue-700 hover:bg-blue-800 text-white font-semibold rounded-lg shadow-sm transition flex items-center justify-center gap-2 shrink-0">
                    Найти
                </button>
            </form>

            <div class="reveal mt-4 flex flex-wrap items-center justify-center gap-2 text-xs text-gray-500" style="animation-delay:.32s">
                <span class="inline-flex items-center gap-1">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5 text-blue-700"></i> Поиск понимает GigaChat:
                </span>
                <a href="{{ url('/search?q=' . urlencode('Сбербанк')) }}" class="px-2.5 py-1 rounded-full bg-white border border-gray-200 hover:border-blue-600 hover:text-blue-700 transition">Сбербанк</a>
                <a href="{{ url('/search?q=7707083893') }}" class="px-2.5 py-1 rounded-full bg-white border border-gray-200 hover:border-blue-600 hover:text-blue-700 transition">7707083893</a>
                <a href="{{ url('/search?q=' . urlencode('устав Газпрома')) }}" class="px-2.5 py-1 rounded-full bg-white border border-gray-200 hover:border-blue-600 hover:text-blue-700 transition">устав Газпрома</a>
            </div>
        </div>
    </section>

    <!-- Статистика -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="reveal bg-white rounded-xl p-6 border border-gray-200 shadow-sm flex items-center gap-4 hover:shadow-md hover:border-blue-200 transition" style="animation-delay:.1s">
                <div class="w-12 h-12 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center shrink-0">
                    <i data-lucide="building-2" class="w-6 h-6"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900">{{ $companiesCount ?? '—' }}</div>
                    <div class="text-sm text-gray-500">Компаний в реестре</div>
                </div>
            </div>
            <div class="reveal bg-white rounded-xl p-6 border border-gray-200 shadow-sm flex items-center gap-4 hover:shadow-md hover:border-emerald-200 transition" style="animation-delay:.18s">
                <div class="w-12 h-12 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                    <i data-lucide="file-check-2" class="w-6 h-6"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900">{{ $documentsCount ?? '—' }}</div>
                    <div class="text-sm text-gray-500">Документов в базе</div>
                </div>
            </div>
            <div class="reveal bg-white rounded-xl p-6 border border-gray-200 shadow-sm flex items-center gap-4 hover:shadow-md hover:border-amber-200 transition" style="animation-delay:.26s">
                <div class="w-12 h-12 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center shrink-0">
                    <i data-lucide="clock" class="w-6 h-6"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900">{{ $todayCount ?? '—' }}</div>
                    <div class="text-sm text-gray-500">Добавлено за сегодня</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Статистика системы для администраторов -->
    @if ($adminStats)
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12">
        <div class="bg-gradient-to-r from-indigo-50 to-purple-50 rounded-xl border border-indigo-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <i data-lucide="shield" class="w-5 h-5 text-indigo-600"></i>
                    Статистика системы
                </h2>
                <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-indigo-700 hover:underline">Админ-панель &rarr;</a>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white rounded-lg p-4 border border-indigo-100">
                    <div class="text-xs text-gray-500 mb-1">Пользователи</div>
                    <div class="text-2xl font-bold text-indigo-600">{{ $adminStats['users'] }}</div>
                    <div class="text-xs text-emerald-600 mt-1">+{{ $adminStats['users_today'] }} сегодня</div>
                </div>
                <div class="bg-white rounded-lg p-4 border border-indigo-100">
                    <div class="text-xs text-gray-500 mb-1">Компании</div>
                    <div class="text-2xl font-bold text-indigo-600">{{ $adminStats['companies'] }}</div>
                    <div class="text-xs text-emerald-600 mt-1">+{{ $adminStats['companies_today'] }} сегодня</div>
                </div>
                <div class="bg-white rounded-lg p-4 border border-indigo-100">
                    <div class="text-xs text-gray-500 mb-1">Документы</div>
                    <div class="text-2xl font-bold text-indigo-600">{{ $adminStats['documents'] }}</div>
                    <div class="text-xs text-emerald-600 mt-1">+{{ $adminStats['documents_today'] }} сегодня</div>
                </div>
                <div class="bg-white rounded-lg p-4 border border-indigo-100">
                    <div class="text-xs text-gray-500 mb-1">Скачивания</div>
                    <div class="text-2xl font-bold text-indigo-600">{{ $adminStats['downloads'] }}</div>
                    <div class="text-xs text-emerald-600 mt-1">+{{ $adminStats['downloads_today'] }} сегодня</div>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- Все компании с документами -->
    @if ($companies->isNotEmpty())
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12">
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-xl font-bold text-gray-900">Компании в реестре</h2>
            <a href="{{ url('/companies') }}" class="text-sm font-medium text-blue-700 hover:underline">Все компании &rarr;</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            @foreach ($companies as $c)
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden hover:shadow-lg hover:border-blue-200 transition group">
                    <!-- Шапка компании -->
                    <div class="p-5 border-b border-gray-100">
                        <div class="flex items-start gap-3">
                            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-600 to-indigo-600 text-white font-bold flex items-center justify-center shrink-0 text-sm">
                                {{ mb_strtoupper(mb_substr($c->name, 0, 2)) }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <a href="{{ url('/company/' . $c->id) }}" class="font-bold text-gray-900 hover:text-blue-700 block truncate text-base">{{ $c->name }}</a>
                                <div class="flex flex-wrap gap-1.5 mt-1.5">
                                    <span class="px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 text-xs font-semibold">ИНН {{ $c->inn ?? '—' }}</span>
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">{{ $c->documents_count }} док.</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Документы компании -->
                    @if ($c->documents->isNotEmpty())
                        <div class="p-4 space-y-2 bg-gray-50">
                            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Последние документы</div>
                            @foreach ($c->documents as $d)
                                @php
                                    $fi = \App\Support\FileFormat::of($d);
                                @endphp
                                <div class="flex items-center gap-2 p-2 rounded-lg bg-white border border-gray-100 hover:border-blue-200 transition">
                                    <span class="w-8 h-8 rounded-lg {{ $fi['class'] }} text-[9px] font-bold flex items-center justify-center shrink-0 border">{{ $fi['label'] }}</span>
                                    <div class="min-w-0 flex-1">
                                        <div class="text-sm font-medium text-gray-900 truncate">{{ $d->title }}</div>
                                        <div class="text-xs text-gray-500">№ {{ $d->number ?: 'б/н' }} · {{ $d->created_at?->format('d.m.Y') }}</div>
                                    </div>
                                    <div class="flex gap-1 shrink-0">
                                        <a href="{{ url('/documents/' . $d->id . '/preview') }}" title="Просмотр"
                                           class="w-7 h-7 rounded-lg border border-gray-200 text-gray-400 hover:text-indigo-700 hover:border-indigo-500 flex items-center justify-center transition">
                                            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                        </a>
                                        <a href="{{ url('/documents/' . $d->id . '/download') }}" title="Скачать"
                                           class="w-7 h-7 rounded-lg border border-gray-200 text-gray-400 hover:text-blue-700 hover:border-blue-600 flex items-center justify-center transition">
                                            <i data-lucide="download" class="w-3.5 h-3.5"></i>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                            @if ($c->documents_count > 3)
                                <a href="{{ url('/company/' . $c->id) }}" class="block text-center text-xs font-medium text-blue-700 hover:underline pt-1">
                                    Ещё {{ $c->documents_count - 3 }} документов &rarr;
                                </a>
                            @endif
                        </div>
                    @else
                        <div class="p-4 text-center text-sm text-gray-500 bg-gray-50">
                            Документов пока нет
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </section>
    @endif

    <!-- Последние добавленные файлы -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12 pb-4">
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-xl font-bold text-gray-900">Последние добавленные файлы</h2>
            <a href="{{ url('/documents') }}" class="text-sm font-medium text-blue-700 hover:underline">Все документы &rarr;</a>
        </div>

        @if ($recent->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                @foreach ($recent as $d)
                    @php $fi = \App\Support\FileFormat::of($d); @endphp
                    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 flex items-start gap-3 hover:shadow-md hover:border-blue-200 transition">
                        <div class="w-10 h-10 rounded-lg {{ $fi['class'] }} flex items-center justify-center shrink-0 border">
                            <i data-lucide="{{ $fi['icon'] }}" class="w-5 h-5"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="font-semibold text-gray-900 truncate">{{ $d->title }}</div>
                            <div class="text-xs text-gray-500 mt-0.5 truncate">
                                № {{ $d->number ?: 'б/н' }}
                                @if ($d->company) · {{ $d->company->name }} @endif
                            </div>
                            <div class="text-xs text-gray-400 mt-1">{{ $d->created_at?->format('d.m.Y H:i') }}</div>
                        </div>
                        <a href="{{ url('/documents/' . $d->id . '/download') }}" title="Скачать"
                           class="h-9 w-9 rounded-lg border border-gray-200 text-gray-500 hover:text-blue-700 hover:border-blue-600 flex items-center justify-center transition shrink-0">
                            <i data-lucide="download" class="w-4 h-4"></i>
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-10 text-center">
                <div class="w-12 h-12 rounded-xl bg-gray-100 text-gray-400 flex items-center justify-center mx-auto mb-3">
                    <i data-lucide="folder-open" class="w-6 h-6"></i>
                </div>
                <div class="text-base font-semibold text-gray-800">Документов пока нет</div>
                <p class="text-sm text-gray-500 mt-1 max-w-md mx-auto">
                    Найдите компанию через умный поиск и добавьте её документы — они появятся здесь.
                </p>
            </div>
        @endif
    </section>

    <style>
        .hero-blob { position: absolute; border-radius: 9999px; filter: blur(70px); opacity: .22; pointer-events: none; }
        .hero-blob-1 { width: 420px; height: 420px; left: -120px; top: -80px; background: radial-gradient(circle, #2563eb, #7c3aed); animation: blob-float 14s ease-in-out infinite alternate; }
        .hero-blob-2 { width: 360px; height: 360px; right: -100px; bottom: -120px; background: radial-gradient(circle, #06b6d4, #2563eb); animation: blob-float 18s ease-in-out infinite alternate-reverse; }
        @keyframes blob-float { from { transform: translate(0, 0) scale(1); } to { transform: translate(40px, 30px) scale(1.15); } }
        @keyframes rise { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }
        .reveal { animation: rise .6s ease both; }
    </style>
@endsection
