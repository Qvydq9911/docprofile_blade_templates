@extends('layouts.app')
@section('title', $company->name . ' — DocProfile')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="text-sm text-gray-500 mb-4 flex items-center gap-2 flex-wrap">
        <a href="{{ url('/') }}" class="hover:text-blue-700">Главная</a><span>/</span>
        <a href="{{ url('/companies') }}" class="hover:text-blue-700">Компании</a><span>/</span>
        <span class="text-gray-800">{{ $company->name }}</span>
    </div>

    <!-- Шапка компании -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 mb-6">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4 min-w-0">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-blue-600 to-indigo-600 text-white font-bold flex items-center justify-center shrink-0">
                    {{ mb_strtoupper(mb_substr($company->name, 0, 2)) }}
                </div>
                <div class="min-w-0">
                    <h1 class="text-2xl font-bold text-gray-900">{{ $company->name }}</h1>
                    <div class="flex flex-wrap gap-2 mt-2 text-xs">
                        <span class="px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 font-semibold">ИНН {{ $company->inn ?? '—' }}</span>
                        <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 font-semibold">{{ $documents->count() }} документов</span>
                        <span class="px-2.5 py-1 rounded-full bg-gray-100 text-gray-600">добавлена {{ $company->created_at?->format('d.m.Y') }}</span>
                        @include('partials.company_rating', ['company' => $company])
                    </div>
                </div>
            </div>
            <div class="flex gap-2 shrink-0">
                @auth
                    @php $isFav = \Illuminate\Support\Facades\DB::table('company_user')->where('user_id', auth()->id())->where('company_id', $company->id)->exists(); @endphp
                    <form method="POST" action="{{ url('/companies/' . $company->id . '/favorite') }}">
                        @csrf
                        <button title="{{ $isFav ? 'Убрать из избранного' : 'В избранное' }}"
                                class="inline-flex h-10 px-4 items-center gap-2 rounded-lg border {{ $isFav ? 'border-amber-400 bg-amber-50 text-amber-700' : 'border-gray-200 text-gray-600 hover:border-amber-400 hover:text-amber-700' }} text-sm font-medium transition">
                            <i data-lucide="{{ $isFav ? 'star' : 'star' }}" class="w-4 h-4"></i>
                            {{ $isFav ? 'В избранном' : 'В избранное' }}
                        </button>
                    </form>
                @endauth
                <a href="{{ url('/companies') }}" class="inline-flex h-10 px-4 items-center gap-2 rounded-lg border border-gray-200 text-gray-600 hover:border-blue-600 hover:text-blue-700 text-sm font-medium transition">
                    Все компании
                </a>
                <a href="{{ url('/search?q=' . urlencode($company->name)) }}" class="inline-flex h-10 px-4 items-center gap-2 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold transition">
                    Искать документы
                </a>
            </div>
        </div>
    </div>

    <!-- Две колонки -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Левая колонка: документы -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <i data-lucide="file-text" class="w-5 h-5 text-blue-700"></i>
                    Документы компании
                </h2>

                @if ($documents->isEmpty())
                    <div class="text-center py-10 text-gray-500">
                        <i data-lucide="file-x" class="w-10 h-10 mx-auto mb-3 opacity-40"></i>
                        <p>У этой компании пока нет документов</p>
                    </div>
                @else
                    <div class="space-y-2">
                        @foreach ($documents as $d)
                            @php $fi = \App\Support\FileFormat::of($d); @endphp
                            <div class="flex items-center gap-3 p-3 rounded-lg border border-gray-100 hover:bg-gray-50 transition">
                                <div class="w-10 h-10 rounded-lg {{ $fi['class'] }} flex items-center justify-center shrink-0 border">
                                    <i data-lucide="{{ $fi['icon'] }}" class="w-5 h-5"></i>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="font-medium text-gray-900 truncate">{{ $d->title }}</div>
                                    <div class="text-xs text-gray-500">№ {{ $d->number ?: 'б/н' }} · {{ $d->created_at?->format('d.m.Y H:i') }}</div>
                                </div>
                                <span class="hidden sm:inline-block px-2 py-0.5 rounded-full bg-gray-100 text-gray-600 text-xs">{{ $fi['label'] }}</span>
                                <span class="text-xs text-gray-500">{{ $d->file_size ? number_format($d->file_size / 1024, 1) . ' КБ' : '—' }}</span>
                                <a href="{{ url('/documents/' . $d->id . '/preview') }}" class="h-8 w-8 rounded-lg border border-gray-200 text-gray-500 hover:text-indigo-700 hover:border-indigo-500 flex items-center justify-center shrink-0">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>
                                <a href="{{ url('/documents/' . $d->id . '/download') }}" class="inline-flex h-8 px-3 items-center gap-1 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-xs font-semibold shrink-0">
                                    <i data-lucide="download" class="w-3.5 h-3.5"></i> Скачать
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Правая колонка: загрузка + критерии -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Форма загрузки -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <i data-lucide="upload" class="w-5 h-5 text-blue-700"></i>
                    Загрузить документ
                </h2>
                <form method="POST" action="{{ url('/companies/' . $company->id . '/documents') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Название <span class="text-red-500">*</span></label>
                        <input type="text" name="title" required placeholder="Например: Договор поставки"
                               class="w-full h-10 px-3 rounded-lg border border-gray-300 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Номер</label>
                        <input type="text" name="number" placeholder="б/н"
                               class="w-full h-10 px-3 rounded-lg border border-gray-300 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Тип</label>
                        <select name="type" class="w-full h-10 px-2 rounded-lg border border-gray-300 text-sm focus:border-blue-500 outline-none">
                            <option value="">Без типа</option>
                            <option value="charter">Уставный</option>
                            <option value="document">Документ</option>
                            <option value="contract">Договор</option>
                            <option value="invoice">Счёт</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Файл <span class="text-red-500">*</span></label>
                        <input type="file" name="file" required accept=".pdf,.doc,.docx,.xls,.xlsx,.txt"
                               class="block w-full text-sm text-gray-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700 file:text-sm file:font-semibold hover:file:bg-blue-100">
                        <p class="text-xs text-gray-400 mt-1">PDF, DOCX, XLSX, TXT — до 10 МБ</p>
                    </div>
                    <button type="submit" class="w-full h-10 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold transition flex items-center justify-center gap-2">
                        <i data-lucide="upload" class="w-4 h-4"></i> Загрузить
                    </button>
                </form>
            </div>

            <!-- Критерии оценки компании -->
            @include('partials.company_criteria', ['company' => $company])
        </div>
    </div>
</div>
@endsection
