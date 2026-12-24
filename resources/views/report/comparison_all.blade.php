@extends('layouts.app')
@section('title', 'Сравнение всех компаний — DocProfile')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="text-sm text-gray-500 mb-4 flex items-center gap-2 flex-wrap">
        <a href="{{ url('/') }}" class="hover:text-blue-700">Главная</a><span>/</span>
        <a href="{{ route('report.index') }}" class="hover:text-blue-700">Отчёт по практике</a><span>/</span>
        <a href="{{ route('report.companies') }}" class="hover:text-blue-700">Отчёт по компаниям</a><span>/</span>
        <span class="text-gray-800">Все компании</span>
    </div>

    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 flex items-center gap-2">
                <i data-lucide="git-compare" class="w-8 h-8 text-blue-700"></i>
                Сравнение всех компаний реестра
            </h1>
            <p class="text-gray-500 mt-1">{{ $total }} компаний · отсортировано по числу документов</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('report.companies') }}" class="inline-flex h-10 px-4 items-center gap-2 rounded-lg border border-blue-600 text-blue-700 hover:bg-blue-50 text-sm font-semibold transition">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> К отчёту
            </a>
        </div>
    </div>

    <!-- Статистика -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
            <div class="text-xs text-gray-500 mb-1">Всего компаний</div>
            <div class="text-3xl font-bold text-blue-700">{{ $total }}</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
            <div class="text-xs text-gray-500 mb-1">ПАО</div>
            <div class="text-3xl font-bold text-purple-700">{{ $companies->getCollection()->filter(fn($c) => $c['type'] === 'ПАО')->count() }}</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
            <div class="text-xs text-gray-500 mb-1">ООО</div>
            <div class="text-3xl font-bold text-blue-700">{{ $companies->getCollection()->filter(fn($c) => $c['type'] === 'ООО')->count() }}</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
            <div class="text-xs text-gray-500 mb-1">АО / Другие</div>
            <div class="text-3xl font-bold text-gray-700">{{ $companies->getCollection()->filter(fn($c) => in_array($c['type'], ['АО', 'ЗАО', 'Другое']))->count() }}</div>
        </div>
    </div>

    <!-- Таблица -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden mb-6">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
                    <tr>
                        <th class="text-left px-3 py-3">#</th>
                        <th class="text-left px-3 py-3">Компания</th>
                        <th class="text-left px-3 py-3">Тип</th>
                        <th class="text-left px-3 py-3">Отрасль</th>
                        <th class="text-left px-3 py-3">Город</th>
                        <th class="text-center px-3 py-3">Док.</th>
                        <th class="text-center px-3 py-3">Рейтинг</th>
                        <th class="text-center px-3 py-3">Балл</th>
                        <th class="text-center px-3 py-3">ИНН</th>
                        <th class="text-center px-3 py-3">Дир.</th>
                        <th class="text-center px-3 py-3">Гор.</th>
                        <th class="text-center px-3 py-3">Отр.</th>
                        <th class="text-right px-3 py-3">Скач.</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach ($companies as $i => $r)
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-3 text-gray-400">{{ ($companies->currentPage() - 1) * $companies->perPage() + $i + 1 }}</td>
                            <td class="px-3 py-3">
                                <a href="{{ url('/company/' . $r['id']) }}" class="font-medium text-gray-900 hover:text-blue-700 truncate block max-w-[200px]">{{ $r['name'] }}</a>
                                <div class="text-xs text-gray-500">ИНН {{ $r['inn'] }}</div>
                            </td>
                            <td class="px-3 py-3">
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $r['type']==='ПАО' ? 'bg-purple-50 text-purple-700' : ($r['type']==='ООО' ? 'bg-blue-50 text-blue-700' : 'bg-gray-100 text-gray-700') }}">{{ $r['type'] }}</span>
                            </td>
                            <td class="px-3 py-3 text-xs text-gray-600 truncate max-w-[120px]">{{ $r['industry'] }}</td>
                            <td class="px-3 py-3 text-xs text-gray-600">{{ $r['city'] }}</td>
                            <td class="px-3 py-3 text-center"><span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">{{ $r['documents_count'] }}</span></td>
                            <td class="px-3 py-3 text-center">
                                <div class="flex items-center justify-center gap-0.5 text-yellow-500 text-xs">
                                    @for ($s = 0; $s < 5; $s++)
                                        @if ($s < round($r['avg_rating']))★@else☆@endif
                                    @endfor
                                </div>
                                <div class="text-xs font-semibold text-gray-700">{{ $r['avg_rating'] }}</div>
                                <div class="text-[10px] text-gray-400">{{ $r['reviews_count'] }} оц.</div>
                            </td>
                            <td class="px-3 py-3 text-center">
                                <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $r['criteria_score']>=80 ? 'bg-emerald-50 text-emerald-700' : ($r['criteria_score']>=60 ? 'bg-amber-50 text-amber-700' : 'bg-red-50 text-red-700') }}">{{ $r['criteria_score'] }}</span>
                            </td>
                            <td class="px-3 py-3 text-center">{{ $r['has_inn'] ? '✅' : '❌' }}</td>
                            <td class="px-3 py-3 text-center">{{ $r['has_director'] ? '✅' : '❌' }}</td>
                            <td class="px-3 py-3 text-center">{{ $r['has_city'] ? '✅' : '❌' }}</td>
                            <td class="px-3 py-3 text-center">{{ $r['has_industry'] ? '✅' : '❌' }}</td>
                            <td class="px-3 py-3 text-right font-semibold text-gray-700">{{ $r['downloads'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="text-xs text-gray-500 px-3 py-2 border-t border-gray-100">✅ — поле заполнено · ❌ — отсутствует · Балл — средний по 4 критериям (макс. 100)</p>
    </div>

    <!-- Пагинация -->
    <div class="flex justify-center">
        {{ $companies->links() }}
    </div>
</div>
@endsection
