@extends('layouts.app')
@section('title', 'Отчёт по документам — DocProfile')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="text-sm text-gray-500 mb-4 flex items-center gap-2 flex-wrap">
        <a href="{{ url('/') }}" class="hover:text-blue-700">Главная</a><span>/</span>
        <a href="{{ route('report.index') }}" class="hover:text-blue-700">Отчёт по практике</a><span>/</span>
        <span class="text-gray-800">По документам</span>
    </div>

    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Отчёт по документам реестра</h1>
            <p class="text-gray-500 mt-1">Аналитика {{ $metrics['total'] }} документов · {{ $metrics['total_size_mb'] }} МБ</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('report.documents.download', ['format' => 'pdf']) }}" class="inline-flex h-10 px-4 items-center gap-2 rounded-lg bg-red-600 hover:bg-red-700 text-white text-sm font-semibold transition">
                <i data-lucide="file-text" class="w-4 h-4"></i> PDF
            </a>
            <a href="{{ route('report.documents.download', ['format' => 'docx']) }}" class="inline-flex h-10 px-4 items-center gap-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition">
                <i data-lucide="file-type" class="w-4 h-4"></i> Word
            </a>
        </div>
    </div>

    <!-- Ключевые метрики -->
    <section class="mb-8">
        <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
            <i data-lucide="file-stack" class="w-5 h-5 text-blue-700"></i> Статистика документов
        </h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <div class="text-xs text-gray-500 mb-1">Всего документов</div>
                <div class="text-3xl font-bold text-blue-700">{{ $metrics['total'] }}</div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <div class="text-xs text-gray-500 mb-1">Уникальных заголовков</div>
                <div class="text-3xl font-bold text-emerald-700">{{ $metrics['unique_titles'] }}</div>
                <div class="text-xs text-gray-500 mt-1">{{ $metrics['duplicate_titles'] }} дублей</div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <div class="text-xs text-gray-500 mb-1">Всего скачиваний</div>
                <div class="text-3xl font-bold text-amber-700">{{ $metrics['total_downloads'] }}</div>
                <div class="text-xs text-gray-500 mt-1">ср. {{ $metrics['avg_downloads'] }}/док.</div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <div class="text-xs text-gray-500 mb-1">Общий объём</div>
                <div class="text-3xl font-bold text-indigo-700">{{ $metrics['total_size_mb'] }} МБ</div>
                <div class="text-xs text-gray-500 mt-1">ср. {{ $metrics['avg_size_kb'] }} КБ</div>
            </div>
        </div>

        <!-- Качество -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-semibold text-gray-900">💾 Качество файлов</h3>
                    <span class="font-bold {{ $metrics['file_quality_percent'] >= 80 ? 'text-emerald-700' : 'text-amber-700' }}">{{ $metrics['file_quality_percent'] }}%</span>
                </div>
                <div class="h-2 bg-gray-100 rounded-full overflow-hidden mb-2">
                    <div class="h-full rounded-full {{ $metrics['file_quality_percent'] >= 80 ? 'bg-emerald-500' : 'bg-amber-500' }}" style="width: {{ $metrics['file_quality_percent'] }}%;"></div>
                </div>
                <div class="text-xs text-gray-500">{{ $metrics['files_exist'] }} из {{ $metrics['total'] }} файлов существуют на диске</div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-semibold text-gray-900">📋 Полнота метаданных</h3>
                    <span class="font-bold {{ $metrics['completeness_percent'] >= 80 ? 'text-emerald-700' : 'text-amber-700' }}">{{ $metrics['completeness_percent'] }}%</span>
                </div>
                <div class="grid grid-cols-2 gap-2 text-xs">
                    <div class="flex justify-between"><span class="text-gray-500">Контент</span><span class="font-semibold">{{ round($metrics['with_content'] / max(1,$metrics['total']) * 100) }}%</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Номер</span><span class="font-semibold">{{ round($metrics['with_number'] / max(1,$metrics['total']) * 100) }}%</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Дата</span><span class="font-semibold">{{ round($metrics['with_date'] / max(1,$metrics['total']) * 100) }}%</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Категория</span><span class="font-semibold">{{ round($metrics['with_category'] / max(1,$metrics['total']) * 100) }}%</span></div>
                </div>
            </div>
        </div>

        <!-- Форматы -->
        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm mb-6">
            <h3 class="font-semibold text-gray-900 mb-3">📄 Распределение по форматам</h3>
            @php $maxF = max(1, ...array_values($metrics['by_format'])); @endphp
            <div class="space-y-3">
                @foreach ($metrics['by_format'] as $ext => $cnt)
                    @php $fi = \App\Support\FileFormat::map($ext); @endphp
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="font-medium">{{ $fi['label'] }}</span>
                            <span class="text-gray-500">{{ $cnt }} ({{ round($cnt / $metrics['total'] * 100) }}%)</span>
                        </div>
                        <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full rounded-full" style="width: {{ round($cnt / $maxF * 100) }}%; background: {{ $ext === 'pdf' ? '#dc2626' : ($ext === 'docx' ? '#2563eb' : ($ext === 'xlsx' ? '#059669' : '#6b7280')) }};"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Категории и типы -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <h3 class="font-semibold text-gray-900 mb-3">🗂️ Категории документов</h3>
                @php $maxC = max(1, ...array_values($metrics['by_category'])); @endphp
                <div class="space-y-2">
                    @foreach ($metrics['by_category'] as $cat => $cnt)
                        <div>
                            <div class="flex justify-between text-xs mb-1">
                                <span class="text-gray-700 truncate pr-2">{{ $cat }}</span>
                                <span class="text-gray-500 shrink-0">{{ $cnt }}</span>
                            </div>
                            <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden">
                                <div class="h-full rounded-full bg-purple-500" style="width: {{ round($cnt / $maxC * 100) }}%;"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <h3 class="font-semibold text-gray-900 mb-3">🏷️ Типы документов</h3>
                @php $maxT = max(1, ...array_values($metrics['by_type'])); @endphp
                <div class="space-y-2">
                    @foreach ($metrics['by_type'] as $type => $cnt)
                        <div>
                            <div class="flex justify-between text-xs mb-1">
                                <span class="text-gray-700 capitalize">{{ $type }}</span>
                                <span class="text-gray-500">{{ $cnt }}</span>
                            </div>
                            <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden">
                                <div class="h-full rounded-full bg-indigo-500" style="width: {{ round($cnt / $maxT * 100) }}%;"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Покрытие и скачивания -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl border border-blue-200 p-5">
                <div class="text-xs text-blue-700 font-semibold mb-1">🏢 Покрытие компаний</div>
                <div class="text-2xl font-bold text-blue-900">{{ $metrics['coverage_percent'] }}%</div>
                <div class="text-xs text-blue-700 mt-1">{{ $metrics['companies_with_docs'] }} из {{ $metrics['total_companies'] }} компаний имеют документы</div>
            </div>
            <div class="bg-gradient-to-br from-emerald-50 to-teal-50 rounded-xl border border-emerald-200 p-5">
                <div class="text-xs text-emerald-700 font-semibold mb-1">⬇️ Востребованность</div>
                <div class="text-2xl font-bold text-emerald-900">{{ $metrics['downloaded_percent'] }}%</div>
                <div class="text-xs text-emerald-700 mt-1">{{ $metrics['downloaded_count'] }} документов скачивали</div>
            </div>
            <div class="bg-gradient-to-br from-amber-50 to-orange-50 rounded-xl border border-amber-200 p-5">
                <div class="text-xs text-amber-700 font-semibold mb-1">🕐 Средний возраст</div>
                <div class="text-2xl font-bold text-amber-900">{{ $metrics['avg_age_days'] }} дн.</div>
                <div class="text-xs text-amber-700 mt-1">от создания до сегодня</div>
            </div>
        </div>

        <!-- Топ скачиваемых -->
        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm mb-6">
            <h3 class="font-semibold text-gray-900 mb-3">🔥 Топ-10 скачиваемых документов</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="text-xs text-gray-500 uppercase border-b">
                        <tr><th class="text-left py-2">#</th><th class="text-left py-2">Документ</th><th class="text-left py-2">Компания</th><th class="text-left py-2">Формат</th><th class="text-right py-2">Скачиваний</th></tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach ($metrics['top_downloaded'] as $i => $d)
                            @php $fi = \App\Support\FileFormat::of($d); @endphp
                            <tr>
                                <td class="py-2 text-gray-400">{{ $i + 1 }}</td>
                                <td class="py-2 font-medium truncate max-w-xs">{{ $d->title }}</td>
                                <td class="py-2 text-gray-500 truncate max-w-xs">{{ $d->company?->name ?? '—' }}</td>
                                <td class="py-2"><span class="px-2 py-0.5 rounded-full {{ $fi['class'] }} text-xs font-semibold">{{ $fi['label'] }}</span></td>
                                <td class="py-2 text-right"><span class="px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 text-xs font-semibold">{{ $d->downloads_count }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Топ по размеру -->
        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
            <h3 class="font-semibold text-gray-900 mb-3">💾 Топ-5 самых объёмных документов</h3>
            <div class="space-y-2">
                @foreach ($metrics['biggest'] as $d)
                    @php $fi = \App\Support\FileFormat::of($d); @endphp
                    <div class="flex items-center justify-between py-1.5 border-b border-gray-100 last:border-0">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="px-2 py-0.5 rounded-full {{ $fi['class'] }} text-xs font-semibold shrink-0">{{ $fi['label'] }}</span>
                            <span class="text-sm text-gray-700 truncate">{{ $d->title }}</span>
                        </div>
                        <span class="text-sm font-semibold text-gray-900 shrink-0 ml-2">{{ number_format($d->file_size / 1024, 1) }} КБ</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Критерии -->
    <section class="mb-8">
        <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
            <i data-lucide="award" class="w-5 h-5 text-blue-700"></i> Критерии оценки документов (макс. 100 баллов)
        </h2>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
                    <tr><th class="text-left px-4 py-3">Критерий</th><th class="text-left px-4 py-3">Описание</th><th class="text-right px-4 py-3">Балл</th></tr>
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

    <!-- Выводы -->
    <section class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-200 p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-3 flex items-center gap-2">
            <i data-lucide="check-circle" class="w-5 h-5 text-blue-700"></i> Выводы
        </h2>
        <p class="text-gray-700 leading-relaxed">
            В реестре <b>{{ $metrics['total'] }} документов</b> общим объёмом <b>{{ $metrics['total_size_mb'] }} МБ</b>.
            Уникальных заголовков — <b>{{ $metrics['unique_titles'] }}</b> (дубликатов: {{ $metrics['duplicate_titles'] }}).
            Качество файлов — <b>{{ $metrics['file_quality_percent'] }}%</b>, полнота метаданных — <b>{{ $metrics['completeness_percent'] }}%</b>.
            Документы скачаны <b>{{ $metrics['total_downloads'] }}</b> раз, покрытие компаний — <b>{{ $metrics['coverage_percent'] }}%</b>.
            {{ $metrics['companies_no_docs'] }} компаний пока без документов.
        </p>
    </section>
</div>
@endsection
