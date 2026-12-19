@extends('layouts.app')

@section('title', 'Карточка компании — DocProfile')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Хлебные крошки -->
        <div class="text-sm text-gray-500 mb-4 flex items-center gap-2">
            <a href="{{ url('/') }}" class="hover:text-blue-700">Главная</a>
            <span>/</span>
            <a href="{{ url('/search') }}" class="hover:text-blue-700">Компании</a>
            <span>/</span>
            <span class="text-gray-800">Карточка компании</span>
        </div>

        <!-- Шапка компании (пустые слоты) -->
        <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm mb-6">
            <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">
                        {{ $company->name ?? 'Компания не выбрана' }}
                    </h1>
                    <p class="text-sm text-gray-500 mt-2">
                        {{ $company->full_name ?? 'Данные организации появятся после подключения базы данных.' }}
                    </p>
                </div>
                <div class="flex gap-2 shrink-0">
                    @auth
                        <button type="button" class="px-4 py-2 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium flex items-center gap-2 transition">
                            <i data-lucide="upload" class="w-4 h-4"></i> Добавить файл
                        </button>
                    @else
                        <a href="{{ url('/login') }}" class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 text-sm font-medium flex items-center gap-2 transition">
                            <i data-lucide="log-in" class="w-4 h-4"></i> Войти для загрузки
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Реквизиты -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-6 pt-6 border-t border-gray-100 text-sm">
                <div>
                    <div class="text-gray-500 text-xs mb-1">ИНН</div>
                    <div class="font-semibold text-gray-900">{{ $company->inn ?? '—' }}</div>
                </div>
                <div>
                    <div class="text-gray-500 text-xs mb-1">КПП</div>
                    <div class="font-semibold text-gray-900">{{ $company->kpp ?? '—' }}</div>
                </div>
                <div>
                    <div class="text-gray-500 text-xs mb-1">ОГРН</div>
                    <div class="font-semibold text-gray-900">{{ $company->ogrn ?? '—' }}</div>
                </div>
                <div>
                    <div class="text-gray-500 text-xs mb-1">Всего файлов</div>
                    <div class="font-semibold text-gray-900">{{ $documentsCount ?? '0' }}</div>
                </div>
            </div>
        </div>

        <!-- Вкладки категорий документов -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="border-b border-gray-200 px-6 flex gap-6 overflow-x-auto text-sm font-medium">
                <button type="button" class="py-4 border-b-2 border-blue-700 text-blue-700 whitespace-nowrap">Все документы</button>
                <button type="button" class="py-4 border-b-2 border-transparent text-gray-500 hover:text-gray-800 whitespace-nowrap">Договоры</button>
                <button type="button" class="py-4 border-b-2 border-transparent text-gray-500 hover:text-gray-800 whitespace-nowrap">Акты и накладные</button>
                <button type="button" class="py-4 border-b-2 border-transparent text-gray-500 hover:text-gray-800 whitespace-nowrap">Счета</button>
                <button type="button" class="py-4 border-b-2 border-transparent text-gray-500 hover:text-gray-800 whitespace-nowrap">Устав</button>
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

            <!-- Пустой список файлов -->
            <div class="p-12 text-center">
                <div class="w-12 h-12 rounded-xl bg-gray-100 text-gray-400 flex items-center justify-center mx-auto mb-3">
                    <i data-lucide="file-x" class="w-6 h-6"></i>
                </div>
                <div class="text-base font-semibold text-gray-800">Файлы не найдены</div>
                <p class="text-sm text-gray-500 mt-1">
                    Для этой компании пока не загружено ни одного документа.
                </p>
            </div>
        </div>
    </div>
@endsection
