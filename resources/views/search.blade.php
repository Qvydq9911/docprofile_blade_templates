@extends('layouts.app')

@section('title', 'Результаты поиска — DocProfile')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Хлебные крошки -->
        <div class="text-sm text-gray-500 mb-4 flex items-center gap-2">
            <a href="{{ url('/') }}" class="hover:text-blue-700">Главная</a>
            <span>/</span>
            <span class="text-gray-800">Поиск по реестру</span>
        </div>

        <h1 class="text-2xl font-bold text-gray-900 mb-6">
            Результаты поиска <span class="text-gray-400 font-normal text-lg ml-1">(найдено 3 совпадения)</span>
        </h1>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
            <!-- Левая колонка: Фильтры -->
            <aside class="lg:col-span-1">
                <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm sticky top-24">
                    <div class="font-semibold text-gray-900 mb-4 flex items-center justify-between">
                        <span>Фильтры</span>
                        <a href="{{ url('/search') }}" class="text-xs font-normal text-blue-700 hover:underline">Сбросить</a>
                    </div>

                    <div class="space-y-5 text-sm">
                        <div>
                            <div class="font-medium text-gray-700 mb-2">Искать в</div>
                            <label class="flex items-center gap-2 mb-1.5 cursor-pointer">
                                <input type="checkbox" checked class="rounded text-blue-700 focus:ring-blue-600">
                                <span>Названиях компаний</span>
                            </label>
                            <label class="flex items-center gap-2 mb-1.5 cursor-pointer">
                                <input type="checkbox" checked class="rounded text-blue-700 focus:ring-blue-600">
                                <span>Номерах документов</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" class="rounded text-blue-700 focus:ring-blue-600">
                                <span>ИНН / ОГРН</span>
                            </label>
                        </div>

                        <hr class="border-gray-100">

                        <div>
                            <div class="font-medium text-gray-700 mb-2">Тип файла</div>
                            <select class="w-full rounded-lg border-gray-300 border p-2 text-sm bg-gray-50 focus:bg-white focus:border-blue-600 outline-none">
                                <option>Все типы</option>
                                <option>Договоры</option>
                                <option>Акты</option>
                                <option>Счета</option>
                                <option>Уставные документы</option>
                            </select>
                        </div>

                        <div>
                            <div class="font-medium text-gray-700 mb-2">Формат</div>
                            <div class="flex flex-wrap gap-2">
                                <span class="px-2.5 py-1 rounded bg-blue-50 text-blue-700 border border-blue-200 text-xs font-medium cursor-pointer">PDF</span>
                                <span class="px-2.5 py-1 rounded bg-gray-50 text-gray-600 border border-gray-200 text-xs font-medium cursor-pointer">DOCX</span>
                                <span class="px-2.5 py-1 rounded bg-gray-50 text-gray-600 border border-gray-200 text-xs font-medium cursor-pointer">XLSX</span>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>

            <!-- Правая колонка: Список найденного -->
            <div class="lg:col-span-3 space-y-4">
                <!-- Карточка 1 -->
                <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm hover:border-blue-300 transition">
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-100 text-emerald-800 uppercase">Действующая</span>
                                <span class="text-xs text-gray-500">ИНН 7704123456 &bull; ОГРН 1157746001234</span>
                            </div>
                            <a href="{{ url('/company/1') }}" class="text-xl font-bold text-blue-700 hover:underline">
                                ООО «Вектор Технологии»
                            </a>
                            <p class="text-sm text-gray-600 mt-1">
                                123112, г. Москва, Пресненская наб., д. 12 &bull; Генеральный директор: Соколов Д.А.
                            </p>
                        </div>
                        <a href="{{ url('/company/1') }}" class="shrink-0 inline-flex items-center justify-center px-4 py-2 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 font-medium text-sm transition">
                            Все файлы (18)
                        </a>
                    </div>

                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Совпавшие документы</div>
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 bg-gray-50 rounded-lg p-3 border border-gray-100">
                            <div class="flex items-center gap-3">
                                <i data-lucide="file-text" class="w-5 h-5 text-red-500 shrink-0"></i>
                                <div>
                                    <div class="text-sm font-semibold text-gray-900">Договор поставки № ДГ-2026/14</div>
                                    <div class="text-xs text-gray-500">Загружен 18.12.2026 &bull; PDF, 2.4 МБ</div>
                                </div>
                            </div>
                            <a href="#" class="text-sm font-medium text-blue-700 hover:underline flex items-center gap-1">
                                <i data-lucide="download" class="w-4 h-4"></i> Скачать
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Карточка 2 -->
                <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm hover:border-blue-300 transition">
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-100 text-emerald-800 uppercase">Действующая</span>
                                <span class="text-xs text-gray-500">ИНН 7810987654 &bull; ОГРН 1087847005678</span>
                            </div>
                            <a href="{{ url('/company/1') }}" class="text-xl font-bold text-blue-700 hover:underline">
                                АО «СеверСтройИнвест»
                            </a>
                            <p class="text-sm text-gray-600 mt-1">
                                190000, г. Санкт-Петербург, Невский пр., д. 44 &bull; Генеральный директор: Волкова Е.С.
                            </p>
                        </div>
                        <a href="{{ url('/company/1') }}" class="shrink-0 inline-flex items-center justify-center px-4 py-2 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 font-medium text-sm transition">
                            Все файлы (42)
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
