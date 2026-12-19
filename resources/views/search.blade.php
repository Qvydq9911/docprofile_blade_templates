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
            Результаты поиска
            @if(request('q'))
                <span class="text-gray-500 font-normal text-lg ml-1">по запросу «{{ request('q') }}»</span>
            @endif
        </h1>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
            <!-- Левая колонка: Фильтры -->
            <aside class="lg:col-span-1">
                <form action="{{ url('/search') }}" method="GET" class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm sticky top-24">
                    <input type="hidden" name="q" value="{{ request('q') }}">
                    <div class="font-semibold text-gray-900 mb-4 flex items-center justify-between">
                        <span>Фильтры</span>
                        <a href="{{ url('/search') }}" class="text-xs font-normal text-blue-700 hover:underline">Сбросить</a>
                    </div>

                    <div class="space-y-5 text-sm">
                        <div>
                            <div class="font-medium text-gray-700 mb-2">Искать в</div>
                            <label class="flex items-center gap-2 mb-1.5 cursor-pointer">
                                <input type="checkbox" name="in[]" value="company" class="rounded text-blue-700 focus:ring-blue-600">
                                <span>Названиях компаний</span>
                            </label>
                            <label class="flex items-center gap-2 mb-1.5 cursor-pointer">
                                <input type="checkbox" name="in[]" value="number" class="rounded text-blue-700 focus:ring-blue-600">
                                <span>Номерах документов</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="in[]" value="inn" class="rounded text-blue-700 focus:ring-blue-600">
                                <span>ИНН / ОГРН</span>
                            </label>
                        </div>

                        <hr class="border-gray-100">

                        <div>
                            <div class="font-medium text-gray-700 mb-2">Тип файла</div>
                            <select name="type" class="w-full rounded-lg border-gray-300 border p-2 text-sm bg-gray-50 focus:bg-white focus:border-blue-600 outline-none">
                                <option value="">Все типы</option>
                                <option value="contract">Договоры</option>
                                <option value="act">Акты</option>
                                <option value="invoice">Счета</option>
                                <option value="charter">Уставные документы</option>
                            </select>
                        </div>

                        <div>
                            <div class="font-medium text-gray-700 mb-2">Формат</div>
                            <div class="flex flex-wrap gap-2">
                                <label class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-gray-50 text-gray-700 border border-gray-200 text-xs font-medium cursor-pointer">
                                    <input type="checkbox" name="ext[]" value="pdf" class="rounded text-blue-700"> PDF
                                </label>
                                <label class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-gray-50 text-gray-700 border border-gray-200 text-xs font-medium cursor-pointer">
                                    <input type="checkbox" name="ext[]" value="docx" class="rounded text-blue-700"> DOCX
                                </label>
                                <label class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-gray-50 text-gray-700 border border-gray-200 text-xs font-medium cursor-pointer">
                                    <input type="checkbox" name="ext[]" value="xlsx" class="rounded text-blue-700"> XLSX
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="w-full h-9 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-xs font-semibold transition">
                            Применить
                        </button>
                    </div>
                </form>
            </aside>

            <!-- Правая колонка: Пустое состояние до подключения БД -->
            <div class="lg:col-span-3">
                <div class="bg-white rounded-xl border border-gray-200 p-12 shadow-sm text-center">
                    <div class="w-14 h-14 rounded-xl bg-gray-100 text-gray-400 flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="search-x" class="w-7 h-7"></i>
                    </div>
                    <h2 class="text-lg font-bold text-gray-900">Совпадений пока нет</h2>
                    <p class="text-sm text-gray-500 mt-1.5 max-w-md mx-auto">
                        База компаний и документов ещё не подключена. После настройки миграций здесь будут отображаться найденные карточки и файлы.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
