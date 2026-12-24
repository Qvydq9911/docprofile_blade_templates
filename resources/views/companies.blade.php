@extends('layouts.app')

@section('title', 'Компании — DocProfile')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="text-sm text-gray-500 mb-4 flex items-center gap-2">
            <a href="{{ url('/') }}" class="hover:text-blue-700">Главная</a>
            <span>/</span>
            <span class="text-gray-800">Компании</span>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Компании в реестре</h1>
            <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-sm font-semibold">{{ $total }}</span>
        </div>

        <form method="GET" action="{{ url('/companies') }}" class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 mb-6 flex flex-col sm:flex-row gap-3">
            <input type="text" name="q" value="{{ $q }}" placeholder="Название или ИНН..."
                   class="flex-1 h-10 px-3 rounded-lg border border-gray-300 text-sm focus:border-blue-600 focus:outline-none">
            <select name="sort" class="h-10 px-3 rounded-lg border border-gray-300 text-sm bg-gray-50">
                <option value="new" @selected($sort === 'new')>Сначала новые</option>
                <option value="name" @selected($sort === 'name')>По названию</option>
                <option value="docs" @selected($sort === 'docs')>По числу документов</option>
            </select>
            <button class="h-10 px-5 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold transition">Применить</button>
            @if ($q !== '' || $sort !== 'new')
                <a href="{{ url('/companies') }}" class="h-10 px-4 rounded-lg border border-gray-200 text-sm text-gray-600 hover:text-blue-700 flex items-center transition">Сбросить</a>
            @endif
        </form>

        @if ($companies->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                @foreach ($companies as $c)
                    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md hover:border-blue-200 transition">
                        <div class="flex items-start gap-3">
                            <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-blue-600 to-indigo-600 text-white font-bold flex items-center justify-center shrink-0">
                                {{ mb_strtoupper(mb_substr($c->name, 0, 2)) }}
                            </div>
                            <div class="min-w-0">
                                <a href="{{ url('/company/' . $c->id) }}" class="font-semibold text-gray-900 hover:text-blue-700 block truncate">{{ $c->name }}</a> <a href="{{ url('/compare?ids=' . $c->id) }}" title="Сравнить" class="ml-2 inline-flex items-center gap-1 text-xs text-blue-600 hover:text-blue-800"><i data-lucide="git-compare" class="w-3.5 h-3.5"></i>Сравнить</a>
                                <div class="text-xs text-gray-500 mt-0.5">ИНН {{ $c->inn ?? '—' }}</div>
                            </div>
                        </div>
                        <div class="flex items-center justify-between mt-4 pt-3 border-t border-gray-100 text-xs">
                            <span class="px-2 py-1 rounded-full bg-emerald-50 text-emerald-700 font-semibold">{{ $c->documents_count }} док.</span>
                            <span class="text-gray-400">{{ $c->created_at?->format('d.m.Y') }}</span>
                        </div>
                        <a href="{{ url('/company/' . $c->id) }}" class="mt-3 inline-flex items-center gap-1 text-sm font-medium text-blue-700 hover:underline">
                            Карточка компании <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                @endforeach
            </div>
            <div class="mt-6">{{ $companies->links() }}</div>
        @else
            <div class="bg-white rounded-xl border border-gray-200 p-12 shadow-sm text-center">
                <div class="w-14 h-14 rounded-xl bg-gray-100 text-gray-400 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="building-2" class="w-7 h-7"></i>
                </div>
                <h2 class="text-lg font-bold text-gray-900">Компаний пока нет</h2>
                <p class="text-sm text-gray-500 mt-1.5 max-w-md mx-auto">
                    Добавьте первую компанию через умный поиск — GigaChat подготовит карточку и типовые документы.
                </p>
                <a href="{{ url('/search') }}" class="mt-4 inline-flex h-10 px-5 items-center rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold transition">Перейти к поиску</a>
            </div>
        @endif
    </div>
@endsection
