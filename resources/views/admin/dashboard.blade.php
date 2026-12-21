@extends('layouts.app')
@section('title', 'Админ-панель — DocProfile')
@section('content')
<div class="flex min-h-screen bg-slate-50">
    @include('admin.partials.sidebar')
    <main class="flex-1 p-8 overflow-x-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Обзор системы</h1>
                <p class="text-sm text-slate-500 mt-0.5">Статистика DocProfile за последние 7 дней</p>
            </div>
            <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-semibold">
                Онлайн: {{ \App\Models\User::where('updated_at', '>=', now()->subMinutes(15))->count() }}
            </span>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif

        <!-- KPI -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
            @php
                $kpis = [
                    ['label' => 'Пользователи',   'val' => $stats['users'],      'sub' => '+' . $stats['users_week'] . ' за 7 дн.',  'icon' => 'users',       'color' => 'blue'],
                    ['label' => 'Компании',       'val' => $stats['companies'],  'sub' => '+' . $stats['companies_week'] . ' за 7 дн.', 'icon' => 'building-2', 'color' => 'indigo'],
                    ['label' => 'Документы',      'val' => $stats['documents'],  'sub' => '+' . $stats['documents_week'] . ' за 7 дн.', 'icon' => 'file-text',  'color' => 'emerald'],
                    ['label' => 'Скачивания',     'val' => $stats['downloads'],  'sub' => '+' . $stats['downloads_week'] . ' за 7 дн.', 'icon' => 'download',   'color' => 'amber'],
                ];
            @endphp
            @foreach ($kpis as $k)
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 hover:shadow-md transition">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-sm text-slate-500">{{ $k['label'] }}</span>
                        <span class="w-9 h-9 rounded-lg bg-{{ $k['color'] }}-50 text-{{ $k['color'] }}-600 flex items-center justify-center">
                            <i data-lucide="{{ $k['icon'] }}" class="w-4 h-4"></i>
                        </span>
                    </div>
                    <div class="text-3xl font-bold text-slate-900">{{ $k['val'] }}</div>
                    <div class="text-xs text-slate-500 mt-1">{{ $k['sub'] }}</div>
                </div>
            @endforeach
        </div>

        <!-- Доп. метрики -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <div class="text-xs text-slate-500">Администраторов</div>
                <div class="text-xl font-bold text-indigo-600">{{ $stats['admins'] }}</div>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <div class="text-xs text-slate-500">Заблокировано</div>
                <div class="text-xl font-bold text-red-600">{{ $stats['users_blocked'] }}</div>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <div class="text-xs text-slate-500">Сегодня: документы</div>
                <div class="text-xl font-bold text-emerald-600">{{ $stats['documents_today'] }}</div>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <div class="text-xs text-slate-500">Сегодня: скачивания</div>
                <div class="text-xl font-bold text-amber-600">{{ $stats['downloads_today'] }}</div>
            </div>
        </div>

        <!-- График -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 mb-6">
            <h2 class="font-bold text-slate-900 mb-4 flex items-center gap-2">
                <i data-lucide="bar-chart-3" class="w-5 h-5 text-indigo-600"></i> Активность за 7 дней
            </h2>
            @php $max = max(1, $chart->max('users'), $chart->max('documents'), $chart->max('downloads')); @endphp
            <div class="space-y-3">
                @foreach (['users' => ['Пользователи', 'bg-blue-500'], 'documents' => ['Документы', 'bg-emerald-500'], 'downloads' => ['Скачивания', 'bg-amber-500']] as $key => $meta)
                    <div>
                        <div class="text-xs text-slate-500 mb-1">{{ $meta[0] }}</div>
                        <div class="flex items-end gap-2 h-10">
                            @foreach ($chart as $day)
                                <div class="flex-1 flex flex-col items-center justify-end h-full">
                                    <div class="w-full rounded-t {{ $meta[1] }}" style="height: {{ max(2, round($day[$key] / $max * 100)) }}%"></div>
                                </div>
                            @endforeach
                        </div>
                        <div class="flex gap-2 mt-1">
                            @foreach ($chart as $day)
                                <div class="flex-1 text-center text-[10px] text-slate-400">{{ $day['label'] }}</div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Три колонки: последние -->
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-4">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
                <div class="px-5 py-3 border-b border-slate-100 flex items-center justify-between">
                    <span class="font-semibold text-slate-900 text-sm">Новые пользователи</span>
                    <a href="{{ route('admin.users') }}" class="text-xs text-indigo-600 hover:underline">Все &rarr;</a>
                </div>
                <ul class="divide-y divide-slate-100">
                    @forelse ($recentUsers as $u)
                        <li class="px-5 py-2.5 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="text-sm font-medium text-slate-900 truncate">{{ $u->name }}</div>
                                <div class="text-xs text-slate-500 truncate">{{ $u->email }}</div>
                            </div>
                            <span class="text-xs text-slate-400 shrink-0">{{ $u->created_at?->format('d.m H:i') }}</span>
                        </li>
                    @empty
                        <li class="p-5 text-sm text-slate-500 text-center">Нет данных</li>
                    @endforelse
                </ul>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
                <div class="px-5 py-3 border-b border-slate-100 flex items-center justify-between">
                    <span class="font-semibold text-slate-900 text-sm">Последние документы</span>
                    <a href="{{ route('admin.documents') }}" class="text-xs text-indigo-600 hover:underline">Все &rarr;</a>
                </div>
                <ul class="divide-y divide-slate-100">
                    @forelse ($recentDocs as $d)
                        <li class="px-5 py-2.5">
                            <div class="text-sm font-medium text-slate-900 truncate">{{ $d->title }}</div>
                            <div class="text-xs text-slate-500 truncate">{{ $d->company?->name }} · {{ $d->created_at?->format('d.m H:i') }}</div>
                        </li>
                    @empty
                        <li class="p-5 text-sm text-slate-500 text-center">Нет данных</li>
                    @endforelse
                </ul>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
                <div class="px-5 py-3 border-b border-slate-100 flex items-center justify-between">
                    <span class="font-semibold text-slate-900 text-sm">Действия админов</span>
                    <a href="{{ route('admin.logs') }}" class="text-xs text-indigo-600 hover:underline">Все &rarr;</a>
                </div>
                <ul class="divide-y divide-slate-100">
                    @forelse ($recentLogs as $l)
                        <li class="px-5 py-2.5">
                            <div class="flex items-center gap-2">
                                <span class="px-1.5 py-0.5 rounded bg-slate-100 text-[10px] font-semibold text-slate-600 uppercase">{{ $l->action }}</span>
                                <span class="text-xs text-slate-500">{{ $l->admin_name }}</span>
                            </div>
                            <div class="text-xs text-slate-500 truncate mt-0.5">{{ $l->details }}</div>
                            <div class="text-[10px] text-slate-400">{{ \Carbon\Carbon::parse($l->created_at)->format('d.m.Y H:i') }}</div>
                        </li>
                    @empty
                        <li class="p-5 text-sm text-slate-500 text-center">Журнал пуст</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </main>
</div>
@endsection
