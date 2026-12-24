@extends('layouts.app')
@section('title', 'Личный кабинет — DocProfile')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="text-sm text-gray-500 mb-4 flex items-center gap-2">
        <a href="{{ url('/') }}" class="hover:text-blue-700">Главная</a><span>/</span><span class="text-gray-800">Личный кабинет</span>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <aside class="lg:col-span-1">@include('cabinet.partials.sidebar')</aside>

        <div class="lg:col-span-3 space-y-6">
            <!-- Личные KPI -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="cab-card bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">Загружено файлов</span>
                        <span class="w-9 h-9 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center"><i data-lucide="file-up" class="w-4 h-4"></i></span>
                    </div>
                    <div class="text-3xl font-bold text-gray-900 mt-2">{{ $uploaded }}</div>
                </div>
                <div class="cab-card bg-white rounded-xl border border-gray-200 shadow-sm p-5" style="animation-delay:.08s">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">Избранные компании</span>
                        <span class="w-9 h-9 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center"><i data-lucide="bookmark" class="w-4 h-4"></i></span>
                    </div>
                    <div class="text-3xl font-bold text-gray-900 mt-2">{{ $favorites }}</div>
                </div>
                <div class="cab-card bg-white rounded-xl border border-gray-200 shadow-sm p-5" style="animation-delay:.16s">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">Скачиваний за месяц</span>
                        <span class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center"><i data-lucide="download" class="w-4 h-4"></i></span>
                    </div>
                    <div class="text-3xl font-bold text-gray-900 mt-2">{{ $downloads }}</div>
                </div>
            </div>

            <!-- Статистика системы (только для администратора) -->
            @if ($systemStats)
                <div class="cab-card bg-gradient-to-r from-indigo-50 to-purple-50 rounded-xl border border-indigo-200 p-6" style="animation-delay:.2s">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="font-bold text-gray-900 text-lg flex items-center gap-2">
                            <i data-lucide="shield" class="w-5 h-5 text-indigo-600"></i> Статистика системы
                        </h2>
                        <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-indigo-700 hover:underline">Админ-панель &rarr;</a>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="bg-white rounded-lg p-4 border border-indigo-100">
                            <div class="text-xs text-gray-500 mb-1">Аккаунты</div>
                            <div class="text-2xl font-bold text-indigo-600">{{ $systemStats['users'] }}</div>
                            <div class="text-xs text-emerald-600 mt-1">+{{ $systemStats['users_today'] }} сегодня</div>
                        </div>
                        <div class="bg-white rounded-lg p-4 border border-indigo-100">
                            <div class="text-xs text-gray-500 mb-1">Компании</div>
                            <div class="text-2xl font-bold text-indigo-600">{{ $systemStats['companies'] }}</div>
                            <div class="text-xs text-emerald-600 mt-1">+{{ $systemStats['companies_today'] }} сегодня</div>
                        </div>
                        <div class="bg-white rounded-lg p-4 border border-indigo-100">
                            <div class="text-xs text-gray-500 mb-1">Документы</div>
                            <div class="text-2xl font-bold text-indigo-600">{{ $systemStats['documents'] }}</div>
                            <div class="text-xs text-emerald-600 mt-1">+{{ $systemStats['documents_today'] }} сегодня</div>
                        </div>
                        <div class="bg-white rounded-lg p-4 border border-indigo-100">
                            <div class="text-xs text-gray-500 mb-1">Скачивания</div>
                            <div class="text-2xl font-bold text-indigo-600">{{ $systemStats['downloads'] }}</div>
                            <div class="text-xs text-emerald-600 mt-1">+{{ $systemStats['downloads_today'] }} сегодня</div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- График -->
            <div class="cab-card bg-white rounded-xl border border-gray-200 shadow-sm p-5" style="animation-delay:.24s">
                <div class="font-semibold text-gray-900 mb-4 flex items-center gap-2">
                    <i data-lucide="bar-chart-3" class="w-5 h-5 text-blue-700"></i> Загрузки за последние 7 дней
                </div>
                @php $max = max(1, $chart->max('count')); @endphp
                <div class="flex items-end gap-3 h-36">
                    @foreach ($chart as $day)
                        <div class="flex-1 flex flex-col items-center justify-end h-full gap-1">
                            <span class="text-xs font-semibold text-gray-700">{{ $day['count'] }}</span>
                            <div class="w-full rounded-t-lg bg-gradient-to-t from-blue-700 to-indigo-400 transition-all duration-500"
                                 style="height: {{ max(4, round($day['count'] / $max * 100)) }}%"></div>
                            <span class="text-[10px] text-gray-400">{{ $day['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Последние загрузки -->
            <div class="cab-card bg-white rounded-xl border border-gray-200 shadow-sm" style="animation-delay:.28s">
                <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                    <span class="font-semibold text-gray-900">Последние загрузки</span>
                    <a href="{{ route('profile.files') }}" class="text-sm font-medium text-blue-700 hover:underline">Все файлы &rarr;</a>
                </div>
                @if ($recent->isNotEmpty())
                    <ul class="divide-y divide-gray-100">
                        @foreach ($recent as $d)
                            <li class="px-5 py-3 flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="font-medium text-gray-900 truncate">{{ $d->title }}</div>
                                    <div class="text-xs text-gray-500">{{ $d->company?->name }} · {{ $d->created_at?->format('d.m.Y H:i') }}</div>
                                </div>
                                <a href="{{ url('/documents/' . $d->id . '/download') }}" class="h-8 w-8 rounded-lg border border-gray-200 text-gray-500 hover:text-blue-700 hover:border-blue-600 flex items-center justify-center transition shrink-0">
                                    <i data-lucide="download" class="w-4 h-4"></i>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="p-8 text-center text-sm text-gray-500">Вы ещё не загружали файлы.</div>
                @endif
            </div>

            
    <section class="mt-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2"><i data-lucide="git-compare" class="w-5 h-5 text-blue-700"></i> Сравнение компаний реестра</h2>
        @include('partials.comparison_table', ['compact' => true])
    </section>
<div class="flex flex-wrap gap-3">
                <a href="{{ route('profile.files', ['upload' => 1]) }}" class="h-10 px-5 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold inline-flex items-center gap-2 transition"><i data-lucide="upload" class="w-4 h-4"></i> Загрузить файл</a>
                <a href="{{ route('profile.favorites') }}" class="h-10 px-5 rounded-lg border border-gray-200 text-gray-700 hover:border-amber-400 hover:text-amber-600 text-sm font-semibold inline-flex items-center gap-2 transition"><i data-lucide="bookmark" class="w-4 h-4"></i> Избранное</a>
                <a href="{{ route('profile.settings') }}" class="h-10 px-5 rounded-lg border border-gray-200 text-gray-700 hover:border-blue-600 hover:text-blue-700 text-sm font-semibold inline-flex items-center gap-2 transition"><i data-lucide="settings" class="w-4 h-4"></i> Настройки</a>
            </div>
        </div>
    </div>
</div>
<style>
    @keyframes cab-in { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: none; } }
    .cab-card { animation: cab-in .5s ease both; }
</style>
    <section class="mt-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2"><i data-lucide="git-compare" class="w-5 h-5 text-blue-700"></i> Сравнение компаний реестра</h2>
    </section>
@endsection
