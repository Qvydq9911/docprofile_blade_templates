@extends('layouts.app')
@section('title', 'Избранные компании — DocProfile')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="text-sm text-gray-500 mb-4 flex items-center gap-2">
        <a href="{{ url('/') }}" class="hover:text-blue-700">Главная</a><span>/</span>
        <a href="{{ route('profile') }}" class="hover:text-blue-700">Кабинет</a><span>/</span><span class="text-gray-800">Избранное</span>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <aside class="lg:col-span-1">@include('cabinet.partials.sidebar')</aside>

        <div class="lg:col-span-3 space-y-4">
            <form method="POST" action="{{ url('/companies/favorite-toggle') }}" id="fav-add" class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 flex flex-col sm:flex-row gap-3">
                @csrf
                <input type="hidden" name="company_id" id="fav-company-id" value="">
                <select id="fav-select" class="flex-1 h-10 px-3 rounded-lg border border-gray-300 text-sm bg-gray-50">
                    <option value="">Добавить компанию в избранное…</option>
                    @foreach ($allCompanies as $c)
                        <option value="{{ $c->id }}">{{ $c->name }} (ИНН {{ $c->inn ?? '—' }})</option>
                    @endforeach
                </select>
                <button class="h-10 px-5 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold inline-flex items-center gap-2 transition">
                    <i data-lucide="star" class="w-4 h-4"></i> Добавить
                </button>
            </form>

            @if ($companies->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach ($companies as $c)
                        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md hover:border-amber-200 transition">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-start gap-3 min-w-0">
                                    <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-amber-400 to-orange-500 text-white font-bold flex items-center justify-center shrink-0">
                                        {{ mb_strtoupper(mb_substr($c->name, 0, 2)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <a href="{{ url('/company/' . $c->id) }}" class="font-semibold text-gray-900 hover:text-blue-700 block truncate">{{ $c->name }}</a>
                                        <div class="text-xs text-gray-500 mt-0.5">ИНН {{ $c->inn ?? '—' }} · {{ $c->documents_count }} док.</div>
                                    </div>
                                </div>
                                <form method="POST" action="{{ url('/companies/' . $c->id . '/favorite') }}">
                                    @csrf
                                    <button title="Убрать из избранного" class="h-9 w-9 rounded-lg bg-amber-50 border border-amber-200 text-amber-500 hover:text-red-600 hover:border-red-300 flex items-center justify-center transition">
                                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                                    </button>
                                </form>
                            </div>
                            <a href="{{ url('/company/' . $c->id) }}" class="mt-4 inline-flex items-center gap-1 text-sm font-medium text-blue-700 hover:underline">
                                Открыть карточку <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </a>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-12 text-center">
                    <div class="w-14 h-14 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center mx-auto mb-4"><i data-lucide="bookmark" class="w-7 h-7"></i></div>
                    <h2 class="text-lg font-bold text-gray-900">Избранного пока нет</h2>
                    <p class="text-sm text-gray-500 mt-1">Добавьте компании через список выше или звездой на карточке компании.</p>
                </div>
            @endif
        </div>
    </div>
</div>
<script>
    (function () {
        const form = document.getElementById('fav-add');
        const sel = document.getElementById('fav-select');
        form.addEventListener('submit', e => {
            if (!sel.value) { e.preventDefault(); sel.focus(); return; }
            form.action = '/companies/' + sel.value + '/favorite';
        });
    })();
</script>
@endsection
