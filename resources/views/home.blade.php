@extends('layouts.app')

@section('title', 'DocProfile — Поиск файлов по компании и номеру документа')
@section('hide_header_search', true)

@section('content')
    <!-- Главный блок поиска -->
    <section class="bg-gradient-to-b from-white to-gray-100 border-b border-gray-200 py-16 sm:py-24">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h1 class="text-3xl sm:text-5xl font-bold text-gray-900 tracking-tight mb-4">
                Поиск документов и файлов
            </h1>
            <p class="text-base sm:text-lg text-gray-600 mb-8 max-w-2xl mx-auto">
                Мгновенный доступ к договорам, актам, счетам и уставам. Введите название компании, ИНН или номер нужного документа.
            </p>

            <!-- Большая поисковая строка -->
            <form action="{{ url('/search') }}" method="GET" class="bg-white p-2 rounded-xl shadow-lg border border-gray-200 flex flex-col sm:flex-row gap-2 max-w-3xl mx-auto">
                <div class="relative flex-1">
                    <i data-lucide="search" class="w-5 h-5 text-gray-400 absolute left-4 top-1/2 -translate-y-1/2"></i>
                    <input
                        type="text"
                        name="q"
                        placeholder="Например: ООО «Вектор», 7707083893 или № ДГ-2026/14"
                        class="w-full h-12 sm:h-14 pl-12 pr-4 text-base text-gray-900 placeholder-gray-400 rounded-lg focus:outline-none"
                    >
                </div>
                <button
                    type="submit"
                    class="h-12 sm:h-14 px-8 bg-blue-700 hover:bg-blue-800 text-white font-semibold rounded-lg shadow-sm transition flex items-center justify-center gap-2 shrink-0"
                >
                    Найти
                </button>
            </form>

            <!-- Быстрые примеры поиска -->
            <div class="mt-4 text-sm text-gray-500 flex flex-wrap justify-center gap-2">
                <span>Попробуйте:</span>
                <a href="{{ url('/search?q=Вектор') }}" class="text-blue-700 hover:underline border-b border-dashed border-blue-300">ООО «Вектор»</a>
                <a href="{{ url('/search?q=ДГ-2026/14') }}" class="text-blue-700 hover:underline border-b border-dashed border-blue-300">Договор № ДГ-2026/14</a>
                <a href="{{ url('/search?q=7707083893') }}" class="text-blue-700 hover:underline border-b border-dashed border-blue-300">ИНН 7707083893</a>
            </div>
        </div>
    </section>

    <!-- Статистика базы -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center shrink-0">
                    <i data-lucide="building-2" class="w-6 h-6"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900">12 480</div>
                    <div class="text-sm text-gray-500">Компаний в реестре</div>
                </div>
            </div>

            <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                    <i data-lucide="file-check-2" class="w-6 h-6"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900">84 912</div>
                    <div class="text-sm text-gray-500">Оцифрованных документов</div>
                </div>
            </div>

            <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center shrink-0">
                    <i data-lucide="clock" class="w-6 h-6"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900">142</div>
                    <div class="text-sm text-gray-500">Загружено за сегодня</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Недавно добавленные документы -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12">
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-xl font-bold text-gray-900">Последние добавленные файлы</h2>
            <a href="{{ url('/search') }}" class="text-sm font-medium text-blue-700 hover:underline">Смотреть все &rarr;</a>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            <th class="py-3.5 px-5">Номер / Документ</th>
                            <th class="py-3.5 px-5">Компания</th>
                            <th class="py-3.5 px-5">Тип</th>
                            <th class="py-3.5 px-5">Дата</th>
                            <th class="py-3.5 px-5 text-right">Файл</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        <tr class="hover:bg-blue-50/40 transition">
                            <td class="py-4 px-5">
                                <a href="{{ url('/company/1') }}" class="font-semibold text-blue-700 hover:underline">№ ДГ-2026/14</a>
                                <div class="text-xs text-gray-500 mt-0.5">Договор поставки оборудования</div>
                            </td>
                            <td class="py-4 px-5">
                                <div class="font-medium text-gray-900">ООО «Вектор Технологии»</div>
                                <div class="text-xs text-gray-500">ИНН 7704123456</div>
                            </td>
                            <td class="py-4 px-5">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Договор</span>
                            </td>
                            <td class="py-4 px-5 text-gray-600">18.12.2026</td>
                            <td class="py-4 px-5 text-right">
                                <a href="#" class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-700 hover:text-blue-700">
                                    <i data-lucide="file-text" class="w-4 h-4 text-red-500"></i> PDF (2.4 МБ)
                                </a>
                            </td>
                        </tr>
                        <tr class="hover:bg-blue-50/40 transition">
                            <td class="py-4 px-5">
                                <a href="{{ url('/company/1') }}" class="font-semibold text-blue-700 hover:underline">№ АК-889/04</a>
                                <div class="text-xs text-gray-500 mt-0.5">Акт выполненных работ (этап 2)</div>
                            </td>
                            <td class="py-4 px-5">
                                <div class="font-medium text-gray-900">АО «СеверСтройИнвест»</div>
                                <div class="text-xs text-gray-500">ИНН 7810987654</div>
                            </td>
                            <td class="py-4 px-5">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">Акт</span>
                            </td>
                            <td class="py-4 px-5 text-gray-600">17.12.2026</td>
                            <td class="py-4 px-5 text-right">
                                <a href="#" class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-700 hover:text-blue-700">
                                    <i data-lucide="file-spreadsheet" class="w-4 h-4 text-emerald-600"></i> XLSX (410 КБ)
                                </a>
                            </td>
                        </tr>
                        <tr class="hover:bg-blue-50/40 transition">
                            <td class="py-4 px-5">
                                <a href="{{ url('/company/1') }}" class="font-semibold text-blue-700 hover:underline">№ СЧ-4021</a>
                                <div class="text-xs text-gray-500 mt-0.5">Счёт на оплату услуг хостинга</div>
                            </td>
                            <td class="py-4 px-5">
                                <div class="font-medium text-gray-900">ИП Морозов А.В.</div>
                                <div class="text-xs text-gray-500">ИНН 500112233445</div>
                            </td>
                            <td class="py-4 px-5">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">Счёт</span>
                            </td>
                            <td class="py-4 px-5 text-gray-600">16.12.2026</td>
                            <td class="py-4 px-5 text-right">
                                <a href="#" class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-700 hover:text-blue-700">
                                    <i data-lucide="file-text" class="w-4 h-4 text-red-500"></i> PDF (320 КБ)
                                </a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
