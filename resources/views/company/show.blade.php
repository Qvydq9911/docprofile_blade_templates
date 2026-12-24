@extends('layouts.app')

@section('title', $company->name . ' — DocProfile')

@section('content')
    @php
        $typeLabels = ['contract' => 'Договор', 'act' => 'Акт', 'invoice' => 'Счёт', 'charter' => 'Уставный'];
        $typeColors = [
            'contract' => 'bg-blue-50 text-blue-700',
            'act' => 'bg-emerald-50 text-emerald-700',
            'invoice' => 'bg-amber-50 text-amber-700',
            'charter' => 'bg-violet-50 text-violet-700',
        ];
        $docs = $company->documents->sortByDesc('created_at');
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="text-sm text-gray-500 mb-4 flex items-center gap-2 flex-wrap">
            <a href="{{ url('/') }}" class="hover:text-blue-700">Главная</a>
            <span>/</span>
            <a href="{{ url('/companies') }}" class="hover:text-blue-700">Компании</a>
            <span>/</span>
            <span class="text-gray-800">{{ $company->name }}</span>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
        @endif

        <!-- Карточка компании -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 mb-6">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div class="flex items-start gap-4 min-w-0">
                    <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-blue-600 to-indigo-600 text-white text-lg font-bold flex items-center justify-center shrink-0">
                        {{ mb_strtoupper(mb_substr($company->name, 0, 2)) }}
                    </div>
                    <div class="min-w-0">
                        <h1 class="text-2xl font-bold text-gray-900">{{ $company->name }}</h1>
                        <div class="flex flex-wrap gap-2 mt-2 text-xs">
                            <span class="px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 font-semibold">ИНН {{ $company->inn ?? '—' }}</span>
                            <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 font-semibold">{{ $docs->count() }} документов</span>
        @include('partials.company_criteria', ['company' => $company])
                            <span class="px-2.5 py-1 rounded-full bg-gray-100 text-gray-600">добавлена {{ $company->created_at?->format('d.m.Y') }}</span>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200 text-xs font-semibold text-amber-700">@include('partials.company_rating', ['company' => $company])</span>
        @include('partials.company_criteria', ['company' => $company])
                        </div>
                    </div>
                </div>
                <div class="flex gap-2 shrink-0">
                @auth
                    @php $isFav = \Illuminate\Support\Facades\DB::table('company_user')->where('user_id', auth()->id())->where('company_id', $company->id)->exists(); @endphp
                    <form method="POST" action="{{ url('/companies/' . $company->id . '/favorite') }}">
                        @csrf
                        <button title="{{ $isFav ? 'Убрать из избранного' : 'В избранное' }}"
                                class="h-10 px-4 rounded-lg border flex items-center gap-2 text-sm font-semibold transition {{ $isFav ? 'bg-amber-50 border-amber-300 text-amber-600' : 'border-gray-200 text-gray-500 hover:text-amber-600 hover:border-amber-300' }}">
                            <i data-lucide="star" class="w-4 h-4 {{ $isFav ? 'fill-current' : '' }}"></i>
                            {{ $isFav ? 'В избранном' : 'В избранное' }}
                        </button>
                    </form>
                @endauth
                    <a href="{{ url('/companies') }}" class="h-10 px-4 rounded-lg border border-gray-200 text-sm text-gray-600 hover:text-blue-700 hover:border-blue-600 flex items-center transition">Все компании</a>
                    <a href="{{ url('/search?q=' . urlencode($company->name)) }}" class="h-10 px-4 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold flex items-center transition">Искать документы</a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Документы компании -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
                    <div class="px-5 py-4 border-b border-gray-100 font-semibold text-gray-900 flex items-center gap-2">
                        <i data-lucide="file-text" class="w-5 h-5 text-emerald-700"></i> Документы компании
                    </div>

                    @if ($docs->isNotEmpty())
                        <div class="divide-y divide-gray-100">
                            @foreach ($docs as $d)
                                @php
                                    $size = $d->file_size ?? $d->size;
                                    $fi = \App\Support\FileFormat::of($d);
                                @endphp
                                <div class="p-4 flex flex-wrap items-center gap-3 hover:bg-gray-50 transition">
                                    <span class="w-12 h-10 rounded-lg bg-gray-100 text-gray-600 text-[10px] font-bold flex items-center justify-center shrink-0">{{ $fi['label'] }}</span>
                                    <div class="min-w-0 flex-1">
                                        <div class="font-semibold text-gray-900 truncate">{{ $d->title }}</div>
                                        <div class="text-xs text-gray-500">№ {{ $d->number ?: 'б/н' }} · {{ $d->created_at?->format('d.m.Y H:i') }}</div>
                                    </div>
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $typeColors[$d->type] ?? 'bg-gray-100 text-gray-600' }}">{{ $typeLabels[$d->type] ?? 'Документ' }}</span>
                                    <span class="text-xs text-gray-400 w-20 text-right">
                                        @if ($size){{ $size >= 1024 ? number_format($size / 1024, 1, ',', ' ') . ' КБ' : $size . ' Б' }}@endif
                                    </span>
                                    <a href="{{ url('/documents/' . $d->id . '/preview') }}" title="Просмотр" class="inline-flex items-center justify-center h-9 w-9 rounded-lg border border-gray-200 text-gray-500 hover:text-indigo-700 hover:border-indigo-500 transition shrink-0"><i data-lucide="eye" class="w-4 h-4"></i></a>
                                    <a href="{{ url('/documents/' . $d->id . '/download') }}"
                                       class="h-9 px-3 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-xs font-semibold inline-flex items-center gap-1.5 transition">
                                        <i data-lucide="download" class="w-4 h-4"></i> Скачать
                                    </a>
                                    @auth
                                        <form method="POST" action="{{ url('/documents/' . $d->id) }}" onsubmit="return confirm('Удалить этот документ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button title="Удалить" class="h-9 w-9 rounded-lg border border-gray-200 text-gray-400 hover:text-red-600 hover:border-red-300 flex items-center justify-center transition">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    @endauth
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="p-10 text-center">
                            <div class="w-12 h-12 rounded-xl bg-gray-100 text-gray-400 flex items-center justify-center mx-auto mb-3">
                                <i data-lucide="folder-open" class="w-6 h-6"></i>
                            </div>
                            <div class="text-base font-semibold text-gray-800">У компании пока нет документов</div>
                            <p class="text-sm text-gray-500 mt-1 max-w-md mx-auto">Загрузите файл справа или добавьте типовые документы через умный поиск.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Загрузка документа -->
            <aside class="lg:col-span-1">
                @auth
                    <form method="POST" action="{{ url('/company/' . $company->id . '/documents') }}" enctype="multipart/form-data"
                          class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 sticky top-24">
                        @csrf
                        <div class="font-semibold text-gray-900 mb-4 flex items-center gap-2">
                            <i data-lucide="upload" class="w-5 h-5 text-blue-700"></i> Загрузить документ
                        </div>

                        <div class="space-y-4 text-sm">
                            <div>
                                <label class="font-medium text-gray-700 block mb-1.5">Название <span class="text-red-500">*</span></label>
                                <input type="text" name="title" value="{{ old('title') }}" required maxlength="255"
                                       class="w-full h-10 px-3 rounded-lg border border-gray-300 focus:border-blue-600 focus:outline-none"
                                       placeholder="Например: Договор поставки">
                            </div>
                            <div>
                                <label class="font-medium text-gray-700 block mb-1.5">Номер</label>
                                <input type="text" name="number" value="{{ old('number') }}" maxlength="100"
                                       class="w-full h-10 px-3 rounded-lg border border-gray-300 focus:border-blue-600 focus:outline-none"
                                       placeholder="б/н">
                            </div>
                            <div>
                                <label class="font-medium text-gray-700 block mb-1.5">Тип</label>
                                <select name="type" class="w-full h-10 px-3 rounded-lg border border-gray-300 bg-gray-50">
                                    <option value="">Без типа</option>
                                    <option value="contract" @selected(old('type') === 'contract')>Договор</option>
                                    <option value="act" @selected(old('type') === 'act')>Акт</option>
                                    <option value="invoice" @selected(old('type') === 'invoice')>Счёт</option>
                                    <option value="charter" @selected(old('type') === 'charter')>Уставный документ</option>
                                </select>
                            </div>
                            <div>
                                <label class="font-medium text-gray-700 block mb-1.5">Файл <span class="text-red-500">*</span></label>
                                <input type="file" name="file" required accept=".pdf,.doc,.docx,.xls,.xlsx,.txt"
                                       class="w-full text-sm text-gray-600 file:mr-3 file:h-9 file:px-3 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700 file:text-xs file:font-semibold hover:file:bg-blue-100 file:cursor-pointer">
                                <p class="text-xs text-gray-400 mt-1.5">PDF, DOCX, XLSX, TXT — до 10 МБ</p>
                            </div>
                            <button type="submit" class="w-full h-10 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold transition flex items-center justify-center gap-2">
                                <i data-lucide="upload" class="w-4 h-4"></i> Загрузить
                            </button>
                        </div>
                    </form>
                @else
                    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 text-center sticky top-24">
                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center mx-auto mb-3">
                            <i data-lucide="upload" class="w-6 h-6"></i>
                        </div>
                        <div class="font-semibold text-gray-900">Загрузка документов</div>
                        <p class="text-sm text-gray-500 mt-1 mb-4">Войдите, чтобы загружать и удалять файлы компании.</p>
                        <a href="{{ route('login') }}" class="inline-flex h-10 px-5 items-center rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold transition">Войти</a>
                    </div>
                @endauth
            </aside>
        </div>
    </div>
@endsection
