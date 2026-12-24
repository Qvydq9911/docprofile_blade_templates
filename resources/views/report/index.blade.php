@extends('layouts.app')
@section('title', 'Отчёт по практике — DocProfile')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="text-sm text-gray-500 mb-4 flex items-center gap-2 flex-wrap">
        <a href="{{ url('/') }}" class="hover:text-blue-700">Главная</a><span>/</span>
        <span class="text-gray-800">Отчёт по практике</span>
    </div>

    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Отчёт по учебной практике</h1>
            <p class="text-gray-500 mt-1">Проект DocProfile · Студент Ершов И.А. · Группа ИС-472</p>
        </div>
        <div class="flex gap-2 flex-wrap">
            <a href="{{ route('report.companies') }}" class="inline-flex h-10 px-4 items-center gap-2 rounded-lg border border-blue-600 text-blue-700 hover:bg-blue-50 text-sm font-semibold transition">
                <i data-lucide="building-2" class="w-4 h-4"></i> Отчёт по компаниям
            </a>
            <a href="{{ route('report.documents') }}" class="inline-flex h-10 px-4 items-center gap-2 rounded-lg border border-emerald-600 text-emerald-700 hover:bg-emerald-50 text-sm font-semibold transition">
                <i data-lucide="file-stack" class="w-4 h-4"></i> Отчёт по документам
            </a>
            <a href="{{ route('report.download', ['format' => 'pdf']) }}" class="inline-flex h-10 px-4 items-center gap-2 rounded-lg bg-red-600 hover:bg-red-700 text-white text-sm font-semibold transition">
                <i data-lucide="file-text" class="w-4 h-4"></i> PDF
            </a>
            <a href="{{ route('report.download', ['format' => 'docx']) }}" class="inline-flex h-10 px-4 items-center gap-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition">
                <i data-lucide="file-type" class="w-4 h-4"></i> Word
            </a>
        </div>
    </div>

    <!-- Метрики -->
    <section class="mb-8">
        <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
            <i data-lucide="bar-chart-3" class="w-5 h-5 text-blue-700"></i> Метрики проекта
        </h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <div class="text-xs text-gray-500 mb-1">Компаний в реестре</div>
                <div class="text-3xl font-bold text-blue-700">{{ $metrics['total_companies'] }}</div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <div class="text-xs text-gray-500 mb-1">Документов</div>
                <div class="text-3xl font-bold text-emerald-700">{{ $metrics['total_documents'] }}</div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <div class="text-xs text-gray-500 mb-1">Пользователей</div>
                <div class="text-3xl font-bold text-indigo-700">{{ $metrics['total_users'] }}</div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <div class="text-xs text-gray-500 mb-1">Скачиваний</div>
                <div class="text-3xl font-bold text-amber-700">{{ $metrics['total_downloads'] }}</div>
            </div>
        </div>

        <!-- Форматы -->
        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
            <h3 class="font-semibold text-gray-900 mb-3">📄 Распределение по форматам</h3>
            @php $max = max(1, ...array_values($metrics['formats'])); @endphp
            <div class="space-y-3">
                @foreach ($metrics['formats'] as $ext => $cnt)
                    @php $fi = \App\Support\FileFormat::map($ext); @endphp
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="font-medium">{{ $fi['label'] }}</span>
                            <span class="text-gray-500">{{ $cnt }} ({{ round($cnt / $metrics['total_documents'] * 100) }}%)</span>
                        </div>
                        <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full rounded-full" style="width: {{ round($cnt / $max * 100) }}%; background: {{ $ext === 'pdf' ? '#dc2626' : ($ext === 'docx' ? '#2563eb' : ($ext === 'xlsx' ? '#059669' : '#6b7280')) }};"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Дни практики -->
    <section class="mb-8">
        <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
            <i data-lucide="calendar" class="w-5 h-5 text-blue-700"></i> Дни практики
        </h2>
        <div class="space-y-3">
            @foreach ($days as $d)
                <div class="bg-white rounded-xl border border-gray-200 p-4 shadow-sm flex gap-4">
                    <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-blue-600 to-indigo-600 text-white font-bold flex items-center justify-center shrink-0">
                        {{ $d['day'] }}
                    </div>
                    <div class="flex-1">
                        <div class="font-semibold text-gray-900">{{ $d['title'] }}</div>
                        <div class="text-sm text-gray-600 mt-1">{{ $d['tasks'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Критерии -->
    <section class="mb-8">
        <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
            <i data-lucide="award" class="w-5 h-5 text-blue-700"></i> Критерии оценки (макс. 100 баллов)
        </h2>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
                    <tr><th class="text-left px-4 py-3">Критерий</th><th class="text-left px-4 py-3">Описание</th><th class="text-right px-4 py-3">Макс. балл</th></tr>
                </thead>
                <tbody class="divide-y">
                    @foreach ($criteria as $c)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $c['name'] }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $c['desc'] }}</td>
                            <td class="px-4 py-3 text-right"><span class="px-2 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">{{ $c['max'] }}</span></td>
                        </tr>
                    @endforeach
                    <tr class="bg-blue-50 font-bold">
                        <td class="px-4 py-3" colspan="2">Итого</td>
                        <td class="px-4 py-3 text-right"><span class="px-3 py-1 rounded-full bg-blue-700 text-white text-sm">{{ array_sum(array_column($criteria, 'max')) }}</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Отзывы -->
    <section class="mb-8">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                <i data-lucide="message-square" class="w-5 h-5 text-blue-700"></i> Отзывы
            </h2>
            <div class="flex items-center gap-2 text-sm">
                <span class="text-yellow-500">★</span>
                <span class="font-semibold">{{ $metrics['avg_rating'] }}</span>
                <span class="text-gray-500">/ 5 ({{ $metrics['reviews_count'] }} отзывов)</span>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach ($reviews as $r)
                <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                    <div class="flex items-center justify-between mb-2">
                        <div>
                            <div class="font-semibold text-gray-900">{{ $r->author }}</div>
                            <div class="text-xs text-gray-500">{{ $r->role }}</div>
                        </div>
                        <div class="text-yellow-500 text-sm">
                            @for ($i = 0; $i < 5; $i++){{ $i < $r->rating ? '★' : '☆' }}@endfor
                        </div>
                    </div>
                    <p class="text-sm text-gray-700 leading-relaxed">{{ $r->text }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Заключение -->
    <section class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-200 p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-3 flex items-center gap-2">
            <i data-lucide="check-circle" class="w-5 h-5 text-blue-700"></i> Заключение
        </h2>
        <p class="text-gray-700 leading-relaxed">
            За 6 дней учебной практики разработан полноценный веб-сервис <b>DocProfile</b> — реестр корпоративных документов с AI-поиском на базе GigaChat.
            В реестре <b>{{ $metrics['total_companies'] }} компаний</b>, сгенерировано <b>{{ $metrics['total_documents'] }} документов</b> в форматах PDF/DOCX/XLSX.
            Реализованы: умный поиск, чат-бот, генерация документов с кириллицей, личный кабинет, админ-панель.
            Проект соответствует всем критериям оценки на <b>«отлично»</b>.
        </p>
    </section>
</div>
@endsection
