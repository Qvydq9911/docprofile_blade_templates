@extends('layouts.app')
@section('title', 'Компании — Админ')
@section('content')
<div class="flex min-h-screen bg-slate-50">
    @include('admin.partials.sidebar')
    <main class="flex-1 p-8 overflow-x-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Компании</h1>
                <p class="text-sm text-slate-500 mt-0.5">Управление реестром компаний</p>
            </div>
            <span class="px-3 py-1 rounded-full bg-slate-200 text-slate-700 text-xs font-semibold">Всего: {{ $companies->total() }}</span>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif

        <form method="GET" class="bg-white rounded-xl border border-slate-200 shadow-sm p-4 mb-4 flex flex-col sm:flex-row gap-3">
            <input type="text" name="q" value="{{ $q }}" placeholder="Название или ИНН..." class="flex-1 h-10 px-3 rounded-lg border border-slate-300 text-sm">
            <select name="sort" class="h-10 px-3 rounded-lg border border-slate-300 text-sm bg-white">
                <option value="new" @selected($sort === 'new')>Сначала новые</option>
                <option value="name" @selected($sort === 'name')>По названию</option>
                <option value="docs" @selected($sort === 'docs')>По числу документов</option>
            </select>
            <button class="h-10 px-5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">Применить</button>
        </form>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm min-w-[700px]">
                    <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
                        <tr>
                            <th class="text-left px-4 py-3">Компания</th>
                            <th class="text-left px-4 py-3">ИНН</th>
                            <th class="text-left px-4 py-3">Документов</th>
                            <th class="text-left px-4 py-3">Создана</th>
                            <th class="text-right px-4 py-3">Действия</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($companies as $c)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 text-white font-bold flex items-center justify-center text-xs shrink-0">
                                            {{ mb_strtoupper(mb_substr($c->name, 0, 2)) }}
                                        </div>
                                        <a href="{{ url('/company/' . $c->id) }}" class="font-medium text-slate-900 hover:text-indigo-700 truncate">{{ $c->name }}</a>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-slate-600">{{ $c->inn ?? '—' }}</td>
                                <td class="px-4 py-3"><span class="px-2 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-semibold">{{ $c->documents_count }}</span></td>
                                <td class="px-4 py-3 text-xs text-slate-500">{{ $c->created_at?->format('d.m.Y') }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ url('/company/' . $c->id) }}" class="h-8 w-8 rounded-lg border border-slate-200 text-slate-500 hover:text-indigo-700 hover:border-indigo-500 flex items-center justify-center">
                                            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                        </a>
                                        <form method="POST" action="{{ url('/admin/companies/' . $c->id) }}" onsubmit="return confirm('Удалить «{{ $c->name }}» и все её документы?');">
                                            @csrf @method('DELETE')
                                            <button class="h-8 w-8 rounded-lg border border-slate-200 text-slate-400 hover:text-red-600 hover:border-red-300 flex items-center justify-center">
                                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-slate-100">{{ $companies->links() }}</div>
        </div>
    </main>
</div>
@endsection
