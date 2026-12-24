@extends('layouts.app')
@section('title', 'Отчёт по компаниям — DocProfile')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="text-sm text-gray-500 mb-4 flex items-center gap-2 flex-wrap">
        <a href="{{ url('/') }}" class="hover:text-blue-700">Главная</a><span>/</span>
        <a href="{{ route('report.index') }}" class="hover:text-blue-700">Отчёт по практике</a><span>/</span>
        <span class="text-gray-800">По компаниям</span>
    </div>

    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Отчёт по компаниям реестра</h1>
            <p class="text-gray-500 mt-1">Аналитика {{ $metrics['total'] }} компаний · {{ $metrics['reviews_count'] }} оценок</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('report.companies.download', ['format' => 'pdf']) }}" class="inline-flex h-10 px-4 items-center gap-2 rounded-lg bg-red-600 hover:bg-red-700 text-white text-sm font-semibold transition">
                <i data-lucide="file-text" class="w-4 h-4"></i> PDF
            </a>
            <a href="{{ route('report.companies.download', ['format' => 'docx']) }}" class="inline-flex h-10 px-4 items-center gap-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition">
                <i data-lucide="file-type" class="w-4 h-4"></i> Word
            </a>
        </div>
    </div>

    <!-- Ключевые метрики -->
    <section class="mb-8">
        <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
            <i data-lucide="building-2" class="w-5 h-5 text-blue-700"></i> Статистика компаний
        </h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <div class="text-xs text-gray-500 mb-1">Всего компаний</div>
                <div class="text-3xl font-bold text-blue-700">{{ $metrics['total'] }}</div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <div class="text-xs text-gray-500 mb-1">С полным пакетом (≥5 док.)</div>
                <div class="text-3xl font-bold text-emerald-700">{{ $metrics['full_set_count'] }}</div>
                <div class="text-xs text-emerald-600 mt-1">{{ round($metrics['full_set_count'] / max(1, $metrics['total']) * 100) }}% реестра</div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <div class="text-xs text-gray-500 mb-1">Без документов</div>
                <div class="text-3xl font-bold text-red-600">{{ $metrics['no_docs_count'] }}</div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <div class="text-xs text-gray-500 mb-1">Среднее документов</div>
                <div class="text-3xl font-bold text-indigo-700">{{ $metrics['avg_docs'] }}</div>
                <div class="text-xs text-gray-500 mt-1">на компанию</div>
            </div>
        </div>

        <!-- Качество данных -->
        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm mb-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-gray-900">📊 Качество данных компаний</h3>
                <div class="text-sm">
                    <span class="text-gray-500">Общий балл:</span>
                    <span class="font-bold {{ $metrics['data_quality_score'] >= 80 ? 'text-emerald-700' : ($metrics['data_quality_score'] >= 50 ? 'text-amber-700' : 'text-red-700') }}">
                        {{ $metrics['data_quality_score'] }}%
                    </span>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach ([
                    'ИНН' => $metrics['with_inn_percent'],
                    'Руководитель' => $metrics['with_director_percent'],
                    'Город' => $metrics['with_city_percent'],
                    'Отрасль' => $metrics['with_industry_percent'],
                ] as $label => $percent)
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-700">{{ $label }}</span>
                            <span class="font-semibold">{{ $percent }}%</span>
                        </div>
                        <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full rounded-full {{ $percent >= 80 ? 'bg-emerald-500' : ($percent >= 50 ? 'bg-amber-500' : 'bg-red-500') }}" style="width: {{ $percent }}%;"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Отрасли и города -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <h3 class="font-semibold text-gray-900 mb-3">🏭 Топ отраслей</h3>
                @php $maxI = max(1, ...array_values($metrics['top_industries'])); @endphp
                <div class="space-y-2">
                    @foreach ($metrics['top_industries'] as $ind => $cnt)
                        <div>
                            <div class="flex justify-between text-xs mb-1">
                                <span class="text-gray-700 truncate pr-2">{{ $ind }}</span>
                                <span class="text-gray-500 shrink-0">{{ $cnt }}</span>
                            </div>
                            <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden">
                                <div class="h-full rounded-full bg-blue-500" style="width: {{ round($cnt / $maxI * 100) }}%;"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <h3 class="font-semibold text-gray-900 mb-3">🌍 Топ городов</h3>
                @php $maxC = max(1, ...array_values($metrics['top_cities'])); @endphp
                <div class="space-y-2">
                    @foreach ($metrics['top_cities'] as $city => $cnt)
                        <div>
                            <div class="flex justify-between text-xs mb-1">
                                <span class="text-gray-700">{{ $city }}</span>
                                <span class="text-gray-500">{{ $cnt }}</span>
                            </div>
                            <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden">
                                <div class="h-full rounded-full bg-emerald-500" style="width: {{ round($cnt / $maxC * 100) }}%;"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Типы компаний -->
        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm mt-6">
            <h3 class="font-semibold text-gray-900 mb-3">🏢 Формы собственности</h3>
            <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
                @foreach ($metrics['types'] as $type => $cnt)
                    <div class="text-center p-3 rounded-lg border border-gray-200">
                        <div class="text-2xl font-bold text-indigo-700">{{ $cnt }}</div>
                        <div class="text-xs text-gray-500 mt-1">{{ $type }}</div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Топ компаний -->
        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm mt-6">
            <h3 class="font-semibold text-gray-900 mb-3">🏆 Топ-10 компаний по документам</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="text-xs text-gray-500 uppercase border-b">
                        <tr><th class="text-left py-2">#</th><th class="text-left py-2">Компания</th><th class="text-left py-2">ИНН</th><th class="text-right py-2">Документов</th></tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach ($metrics['top_companies'] as $i => $c)
                            <tr>
                                <td class="py-2 text-gray-400">{{ $i + 1 }}</td>
                                <td class="py-2 font-medium">
                                    <a href="{{ url('/company/' . $c->id) }}" class="hover:text-blue-700">{{ $c->name }}</a>
                                </td>
                                <td class="py-2 text-gray-500">{{ $c->inn }}</td>
                                <td class="py-2 text-right"><span class="px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 text-xs font-semibold">{{ $c->doc_count }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>


    <!-- Сравнение топ-10 компаний -->
    <section class="mb-8">
        <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
            <i data-lucide="git-compare" class="w-5 h-5 text-blue-700"></i> Сравнение топ-10 компаний
        </h2>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
                        <tr>
                            <th class="text-left px-3 py-3">#</th>
                            <th class="text-left px-3 py-3">Компания</th>
                            <th class="text-left px-3 py-3">Тип</th>
                            <th class="text-left px-3 py-3">Отрасль</th>
                            <th class="text-left px-3 py-3">Город</th>
                            <th class="text-center px-3 py-3">Документов</th>
                            <th class="text-center px-3 py-3">Рейтинг</th>
                            <th class="text-center px-3 py-3">Балл</th>
                            <th class="text-center px-3 py-3">ИНН</th>
                            <th class="text-center px-3 py-3">Директор</th>
                            <th class="text-center px-3 py-3">Город</th>
                            <th class="text-center px-3 py-3">Отрасль</th>
                            <th class="text-right px-3 py-3">Скачиваний</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach ($metrics["comparison"] as $i => $row)
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-3 text-gray-400">{{ $i + 1 }}</td>
                                <td class="px-3 py-3">
                                    <a href="{{ url("/company/" . $row["id"]) }}" class="font-medium text-gray-900 hover:text-blue-700 truncate block max-w-xs">
                                        {{ $row["name"] }}
                                    </a>
                                    <div class="text-xs text-gray-500">ИНН {{ $row["inn"] }}</div>
                                </td>
                                <td class="px-3 py-3">
                                    <span class="px-2 py-0.5 rounded-full {{ $row["type"] === "ПАО" ? "bg-purple-50 text-purple-700" : ($row["type"] === "ООО" ? "bg-blue-50 text-blue-700" : "bg-gray-100 text-gray-700") }} text-xs font-semibold">
                                        {{ $row["type"] }}
                                    </span>
                                </td>
                                <td class="px-3 py-3 text-xs text-gray-600 truncate max-w-[120px]">{{ $row["industry"] }}</td>
                                <td class="px-3 py-3 text-xs text-gray-600">{{ $row["city"] }}</td>
                                <td class="px-3 py-3 text-center">
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">{{ $row["documents_count"] }}</span>
                                </td>
                                <td class="px-3 py-3 text-center">
                                    <div class="flex items-center justify-center gap-1">
                                        <span class="text-yellow-500 text-xs">★</span>
                                        <span class="font-semibold text-gray-700">{{ $row["avg_rating"] }}</span>
                                    </div>
                                    <div class="text-[10px] text-gray-400">{{ $row["reviews_count"] }} оц.</div>
                                </td>
                                <td class="px-3 py-3 text-center">
                                    <span class="px-2 py-0.5 rounded-full {{ $row["criteria_score"] >= 80 ? "bg-emerald-50 text-emerald-700" : ($row["criteria_score"] >= 60 ? "bg-amber-50 text-amber-700" : "bg-red-50 text-red-700") }} text-xs font-bold">
                                        {{ $row["criteria_score"] }}
                                    </span>
                                </td>
                                <td class="px-3 py-3 text-center text-lg">{{ $row["has_inn"] }}</td>
                                <td class="px-3 py-3 text-center text-lg">{{ $row["has_director"] }}</td>
                                <td class="px-3 py-3 text-center text-lg">{{ $row["has_city"] }}</td>
                                <td class="px-3 py-3 text-center text-lg">{{ $row["has_industry"] }}</td>
                                <td class="px-3 py-3 text-right">
                                    <span class="font-semibold text-gray-700">{{ $row["downloads"] }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <p class="text-xs text-gray-500 mt-2">
            ✅ — поле заполнено · ❌ — поле отсутствует · Балл — средний по 4 критериям (макс. 100)
        </p>
    </section>

    <!-- Критерии оценки компаний -->
    <section class="mb-8">
        <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
            <i data-lucide="award" class="w-5 h-5 text-blue-700"></i> Критерии оценки компаний (макс. 100 баллов)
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

    <!-- Оценки компаний -->
    <section class="mb-8">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                <i data-lucide="message-square" class="w-5 h-5 text-blue-700"></i> Оценки компаний
            </h2>
            <div class="flex items-center gap-2 text-sm">
                <span class="text-yellow-500">★</span>
                <span class="font-semibold">{{ $metrics['avg_rating'] }}</span>
                <span class="text-gray-500">/ 5 ({{ $metrics['reviews_count'] }} оценок)</span>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach ($reviews as $r)
                <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                    <div class="flex items-start justify-between mb-2 gap-2">
                        <div class="min-w-0 flex-1">
                            <div class="font-semibold text-gray-900 truncate">
                                @if ($r->company)<a href="{{ url('/company/' . $r->company->id) }}" class="hover:text-blue-700">{{ $r->company->name }}</a>@else — @endif
                            </div>
                            <div class="text-xs text-gray-500 mt-0.5">{{ $r->criteria }} · {{ $r->reviewer }}</div>
                        </div>
                        <div class="text-yellow-500 text-sm shrink-0">
                            @for ($i = 0; $i < 5; $i++){{ $i < $r->rating ? '★' : '☆' }}@endfor
                        </div>
                    </div>
                    <p class="text-sm text-gray-700">{{ $r->comment }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Заключение -->
    <section class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-200 p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-3 flex items-center gap-2">
            <i data-lucide="check-circle" class="w-5 h-5 text-blue-700"></i> Выводы
        </h2>
        <p class="text-gray-700 leading-relaxed">
            Реестр содержит <b>{{ $metrics['total'] }} компаний</b> из <b>{{ $metrics['unique_cities'] }} городов</b> и <b>{{ $metrics['unique_industries'] }} отраслей</b>.
            Средний балл качества данных — <b>{{ $metrics['data_quality_score'] }}%</b>,
            средняя оценка компаний — <b>{{ $metrics['avg_rating'] }} из 5</b>.
            {{ $metrics['no_docs_count'] }} компаний пока без документов — их можно добавить через AI-поиск или вручную.
        </p>
    </section>
</div>
@endsection
