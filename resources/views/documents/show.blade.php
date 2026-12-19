@extends('layouts.app')

@section('title', 'ООО «Вектор Технологии» — Документы и файлы')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Хлебные крошки -->
        <div class="text-sm text-gray-500 mb-4 flex items-center gap-2">
            <a href="{{ url('/') }}" class="hover:text-blue-700">Главная</a>
            <span>/</span>
            <a href="{{ url('/search') }}" class="hover:text-blue-700">Компании</a>
            <span>/</span>
            <span class="text-gray-800">ООО «Вектор Технологии»</span>
        </div>

        <!-- Шапка компании -->
        <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm mb-6">
            <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2.5 mb-2">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Действующая организация</span>
                        <span class="text-xs text-gray-500">Обновлено сегодня</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">
                        ООО «Вектор Технологии»
                    </h1>
                    <p class="text-sm text-gray-600 mt-2">
                        Общество с ограниченной ответственностью «Вектор Технологии»
                    </p>
                </div>
                <div class="flex gap-2 shrink-0">
                    <button class="px-4 py-2 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium flex items-center gap-2 transition">
                        <i data-lucide="upload" class="w-4 h-4"></i> Добавить файл
                    </button>
                </div>
            </div>

            <!-- Реквизиты в сетке -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-6 pt-6 border-t border-gray-100 text-sm">
                <div>
                    <div class="text-gray-500 text-xs mb-1">ИНН</div>
                    <div class="font-semibold text-gray-900 select-all">7704123456</div>
                </div>
                <div>
                    <div class="text-gray-500 text-xs mb-1">КПП</div>
                    <div class="font-semibold text-gray-900 select-all">770401001</div>
                </div>
                <div>
                    <div class="text-gray-500 text-xs mb-1">ОГРН</div>
                    <div class="font-semibold text-gray-900 select-all">1157746001234</div>
                </div>
                <div>
                    <div class="text-gray-500 text-xs mb-1">Всего файлов</div>
                    <div class="font-semibold text-gray-900">18 документов</div>
                </div>
            </div>
        </div>

        <!-- Вкладки категорий документов -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="border-b border-gray-200 px-6 flex gap-6 overflow-x-auto text-sm font-medium">
                <button class="py-4 border-b-2 border-blue-700 text-blue-700 whitespace-nowrap">Все документы (18)</button>
                <button class="py-4 border-b-2 border-transparent text-gray-500 hover:text-gray-800 whitespace-nowrap">Договоры (6)</button>
                <button class="py-4 border-b-2 border-transparent text-gray-500 hover:text-gray-800 whitespace-nowrap">Акты и накладные (8)</button>
                <button class="py-4 border-b-2 border-transparent text-gray-500 hover:text-gray-800 whitespace-nowrap">Счета (3)</button>
                <button class="py-4 border-b-2 border-transparent text-gray-500 hover:text-gray-800 whitespace-nowrap">Устав (1)</button>
            </div>

            <!-- Поиск внутри компании -->
            <div class="p-4 bg-gray-50 border-b border-gray-200">
                <div class="relative max-w-md">
                    <i data-lucide="search" class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                    <input
                        type="text"
                        placeholder="Фильтр по номеру или названию файла..."
                        class="w-full h-9 pl-10 pr-4 rounded-lg border border-gray-300 bg-white text-sm focus:border-blue-600 outline-none"
                    >
                </div>
            </div>

            <!-- Таблица файлов -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-white border-b border-gray-200 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            <th class="py-3.5 px-6">Номер</th>
                            <th class="py-3.5 px-6">Наименование документа</th>
                            <th class="py-3.5 px-6">Категория</th>
                            <th class="py-3.5 px-6">Дата</th>
                            <th class="py-3.5 px-6 text-right">Действие</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        <tr class="hover:bg-blue-50/40 transition">
                            <td class="py-4 px-6 font-semibold text-gray-900 whitespace-nowrap">ДГ-2026/14</td>
                            <td class="py-4 px-6">
                                <div class="font-medium text-gray-900">Договор поставки серверного оборудования</div>
                                <div class="text-xs text-gray-500">dogovor_dg_2026_14.pdf &bull; 2.4 МБ</div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Договор</span>
                            </td>
                            <td class="py-4 px-6 text-gray-600 whitespace-nowrap">18.12.2026</td>
                            <td class="py-4 px-6 text-right whitespace-nowrap">
                                <a href="#" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-gray-100 hover:bg-blue-700 hover:text-white text-gray-700 text-xs font-medium transition">
                                    <i data-lucide="download" class="w-3.5 h-3.5"></i> Скачать
                                </a>
                            </td>
                        </tr>
                        <tr class="hover:bg-blue-50/40 transition">
                            <td class="py-4 px-6 font-semibold text-gray-900 whitespace-nowrap">УСТ-01</td>
                            <td class="py-4 px-6">
                                <div class="font-medium text-gray-900">Устав организации (редакция 2025 г.)</div>
                                <div class="text-xs text-gray-500">ustav_vector_2025.pdf &bull; 5.1 МБ</div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">Устав</span>
                            </td>
                            <td class="py-4 px-6 text-gray-600 whitespace-nowrap">12.03.2025</td>
                            <td class="py-4 px-6 text-right whitespace-nowrap">
                                <a href="#" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-gray-100 hover:bg-blue-700 hover:text-white text-gray-700 text-xs font-medium transition">
                                    <i data-lucide="download" class="w-3.5 h-3.5"></i> Скачать
                                </a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
