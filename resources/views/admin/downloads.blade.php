@extends('layouts.app')
@section('title', 'Скачивания — Админ')
@section('content')
<div class="flex min-h-screen bg-slate-50">
    @include('admin.partials.sidebar')
    <main class="flex-1 p-8 overflow-x-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Журнал скачиваний</h1>
                <p class="text-sm text-slate-500 mt-0.5">Кто и что скачивал</p>
            </div>
        </div>

        <form method="GET" class="bg-white rounded-xl border border-slate-200 shadow-sm p-4 mb-4 flex flex-wrap gap-3 items-end">
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">С даты</label>
                <input type="date" name="from" value="{{ $from }}" class="h-10 px-3 rounded-lg border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">По дату</label>
                <input type="date" name="to" value="{{ $to }}" class="h-10 px-3 rounded-lg border border-slate-300 text-sm">
            </div>
            <button class="h-10 px-5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">Показать</button>
        </form>

        @php $total = $totals->sum('cnt'); @endphp
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 mb-4">
            <div class="text-sm text-slate-500">Всего скачиваний за период</div>
            <div class="text-3xl font-bold text-slate-900">{{ $total }}</div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm min-w-[800px]">
                    <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
                        <tr>
                            <th class="text-left px-4 py-3">Дата</th>
                            <th class="text-left px-4 py-3">Документ</th>
                            <th class="text-left px-4 py-3">Компания</th>
                            <th class="text-left px-4 py-3">Пользователь</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($logs as $l)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3 text-xs text-slate-500">{{ \Carbon\Carbon::parse($l->created_at)->format('d.m.Y H:i') }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-slate-900 truncate max-w-[240px]">{{ $l->doc_title }}</div>
                                    <div class="text-xs text-slate-500">№ {{ $l->doc_number ?: 'б/н' }}</div>
                                </td>
                                <td class="px-4 py-3 text-slate-600">{{ $l->company_name ?? '—' }}</td>
                                <td class="px-4 py-3">
                                    <div class="text-slate-900">{{ $l->user_name ?? 'Гость' }}</div>
                                    <div class="text-xs text-slate-500">{{ $l->user_email ?? '—' }}</div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-slate-100">{{ $logs->links() }}</div>
        </div>
    </main>
</div>
@endsection
