@extends('layouts.app')
@section('title', 'Журнал действий — Админ')
@section('content')
<div class="flex min-h-screen bg-slate-50">
    @include('admin.partials.sidebar')
    <main class="flex-1 p-8 overflow-x-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Журнал действий администраторов</h1>
                <p class="text-sm text-slate-500 mt-0.5">Аудит всех операций в админ-панели</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm min-w-[900px]">
                    <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
                        <tr>
                            <th class="text-left px-4 py-3">Время</th>
                            <th class="text-left px-4 py-3">Админ</th>
                            <th class="text-left px-4 py-3">Действие</th>
                            <th class="text-left px-4 py-3">Объект</th>
                            <th class="text-left px-4 py-3">Детали</th>
                            <th class="text-left px-4 py-3">IP</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($logs as $l)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3 text-xs text-slate-500">{{ \Carbon\Carbon::parse($l->created_at)->format('d.m.Y H:i') }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-slate-900">{{ $l->admin_name }}</div>
                                    <div class="text-xs text-slate-500">{{ $l->admin_email }}</div>
                                </td>
                                <td class="px-4 py-3"><span class="px-2 py-1 rounded bg-slate-100 text-xs font-semibold text-slate-700 uppercase">{{ $l->action }}</span></td>
                                <td class="px-4 py-3 text-xs text-slate-600">{{ $l->target_type }} #{{ $l->target_id }}</td>
                                <td class="px-4 py-3 text-xs text-slate-600 max-w-[300px] truncate" title="{{ $l->details }}">{{ $l->details }}</td>
                                <td class="px-4 py-3 text-xs text-slate-500 font-mono">{{ $l->ip }}</td>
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
