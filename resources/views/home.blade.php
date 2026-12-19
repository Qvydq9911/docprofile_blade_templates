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
                Введите название компании, ИНН или номер документа, чтобы найти нужный файл в реестре.
            </p>

            <!-- Большая поисковая строка -->
            <form action="{{ url('/search') }}" method="GET" class="bg-white p-2 rounded-xl shadow-lg border border-gray-200 flex flex-col sm:flex-row gap-2 max-w-3xl mx-auto">
                <div class="relative flex-1">
                    <i data-lucide="search" class="w-5 h-5 text-gray-400 absolute left-4 top-1/2 -translate-y-1/2"></i>
                    <input
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Название компании, ИНН или номер документа..."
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
        </div>
    </section>

    <!-- Статистика базы (пустые слоты до подключения БД) -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center shrink-0">
                    <i data-lucide="building-2" class="w-6 h-6"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900">{{ $companiesCount ?? '—' }}</div>
                    <div class="text-sm text-gray-500">Компаний в реестре</div>
                </div>
            </div>

            <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                    <i data-lucide="file-check-2" class="w-6 h-6"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900">{{ $documentsCount ?? '—' }}</div>
                    <div class="text-sm text-gray-500">Документов в базе</div>
                </div>
            </div>

            <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center shrink-0">
                    <i data-lucide="clock" class="w-6 h-6"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900">{{ $todayCount ?? '—' }}</div>
                    <div class="text-sm text-gray-500">Добавлено за сегодня</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Пустой блок последних документов -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12">
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-xl font-bold text-gray-900">Последние добавленные файлы</h2>
            <a href="{{ url('/search') }}" class="text-sm font-medium text-blue-700 hover:underline">Перейти к поиску &rarr;</a>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-10 text-center">
            <div class="w-12 h-12 rounded-xl bg-gray-100 text-gray-400 flex items-center justify-center mx-auto mb-3">
                <i data-lucide="folder-open" class="w-6 h-6"></i>
            </div>
            <div class="text-base font-semibold text-gray-800">Документов пока нет</div>
            <p class="text-sm text-gray-500 mt-1 max-w-md mx-auto">
                После подключения миграций и загрузки файлов здесь появятся последние записи из реестра.
            </p>
        </div>
    </section>
@endsection
