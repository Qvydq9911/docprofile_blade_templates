@extends('layouts.app')
@section('title', 'Пользователи — Админ')
@section('content')
<div class="flex min-h-screen bg-slate-50">
    @include('admin.partials.sidebar')
    <main class="flex-1 p-8 overflow-x-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Пользователи</h1>
                <p class="text-sm text-slate-500 mt-0.5">Управление аккаунтами и правами</p>
            </div>
            <span class="px-3 py-1 rounded-full bg-slate-200 text-slate-700 text-xs font-semibold">Всего: {{ $users->total() }}</span>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
        @endif

        <form method="GET" class="bg-white rounded-xl border border-slate-200 shadow-sm p-4 mb-4 flex flex-col sm:flex-row gap-3">
            <input type="text" name="q" value="{{ $q }}" placeholder="Имя или email..." class="flex-1 h-10 px-3 rounded-lg border border-slate-300 text-sm">
            <select name="role" class="h-10 px-3 rounded-lg border border-slate-300 text-sm bg-white">
                <option value="">Все роли</option>
                <option value="admin" @selected($role === 'admin')>Администраторы</option>
                <option value="user" @selected($role === 'user')>Пользователи</option>
            </select>
            <select name="sort" class="h-10 px-3 rounded-lg border border-slate-300 text-sm bg-white">
                <option value="new" @selected($sort === 'new')>Сначала новые</option>
                <option value="name" @selected($sort === 'name')>По имени</option>
                <option value="docs" @selected($sort === 'docs')>По числу документов</option>
            </select>
            <button class="h-10 px-5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">Применить</button>
        </form>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm min-w-[900px]">
                    <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
                        <tr>
                            <th class="text-left px-4 py-3">Пользователь</th>
                            <th class="text-left px-4 py-3">Роль</th>
                            <th class="text-left px-4 py-3">Статус</th>
                            <th class="text-left px-4 py-3">Документов</th>
                            <th class="text-left px-4 py-3">Регистрация</th>
                            <th class="text-right px-4 py-3">Действия</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($users as $u)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 text-white font-bold flex items-center justify-center text-sm shrink-0">
                                            {{ mb_strtoupper(mb_substr($u->name, 0, 1)) }}
                                        </div>
                                        <div class="min-w-0">
                                            <div class="font-medium text-slate-900 truncate">{{ $u->name }}</div>
                                            <div class="text-xs text-slate-500 truncate">{{ $u->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $u->role === 'admin' ? 'bg-indigo-100 text-indigo-700' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $u->role === 'admin' ? 'Админ' : 'Пользователь' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    @if ($u->is_blocked)
                                        <span class="px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700" title="{{ $u->blocked_reason ?? '' }}">Заблокирован</span>
                                    @else
                                        <span class="px-2 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">Активен</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-slate-600">{{ \App\Models\Document::where('user_id', $u->id)->count() }}</td>
                                <td class="px-4 py-3 text-xs text-slate-500">{{ $u->created_at?->format('d.m.Y H:i') }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <button data-edit data-id="{{ $u->id }}" data-name="{{ $u->name }}" data-role="{{ $u->role }}" data-blocked="{{ $u->is_blocked ? 1 : 0 }}" data-reason="{{ $u->blocked_reason ?? '' }}"
                                                class="h-8 w-8 rounded-lg border border-slate-200 text-slate-500 hover:text-indigo-700 hover:border-indigo-500 flex items-center justify-center">
                                            <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                        </button>
                                        <form method="POST" action="{{ url('/admin/users/' . $u->id . '/reset-password') }}" onsubmit="return confirm('Сбросить пароль для «{{ $u->name }}»?');">
                                            @csrf
                                            <button title="Сбросить пароль" class="h-8 w-8 rounded-lg border border-slate-200 text-slate-500 hover:text-amber-700 hover:border-amber-500 flex items-center justify-center">
                                                <i data-lucide="key-round" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </form>
                                        @if ($u->id !== auth()->id())
                                            <form method="POST" action="{{ url('/admin/users/' . $u->id) }}" onsubmit="return confirm('Удалить пользователя «{{ $u->name }}»?');">
                                                @csrf @method('DELETE')
                                                <button title="Удалить" class="h-8 w-8 rounded-lg border border-slate-200 text-slate-400 hover:text-red-600 hover:border-red-300 flex items-center justify-center">
                                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-slate-100">{{ $users->links() }}</div>
        </div>
    </main>
</div>

<!-- Модалка редактирования -->
<div id="modal-edit" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" data-close></div>
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-slate-900 text-lg">Редактировать пользователя</h3>
            <button data-close class="text-slate-400 hover:text-slate-700"><i data-lucide="x" class="w-5 h-5"></i></button>
        </div>
        <form id="edit-form" method="POST" action="" class="space-y-4 text-sm">
            @csrf @method('PUT')
            <div>
                <label class="font-medium text-slate-700 block mb-1.5">Имя</label>
                <input id="e-name" type="text" disabled class="w-full h-10 px-3 rounded-lg border border-slate-200 bg-slate-50 text-slate-500">
            </div>
            <div>
                <label class="font-medium text-slate-700 block mb-1.5">Роль <span class="text-red-500">*</span></label>
                <select id="e-role" name="role" class="w-full h-10 px-3 rounded-lg border border-slate-300 bg-white">
                    <option value="user">Пользователь</option>
                    <option value="admin">Администратор</option>
                </select>
            </div>
            <label class="flex items-center gap-2 cursor-pointer">
                <input id="e-blocked" type="checkbox" name="is_blocked" value="1" class="rounded text-indigo-600">
                <span class="font-medium text-slate-700">Заблокировать аккаунт</span>
            </label>
            <div>
                <label class="font-medium text-slate-700 block mb-1.5">Причина блокировки</label>
                <textarea id="e-reason" name="blocked_reason" rows="2" class="w-full px-3 py-2 rounded-lg border border-slate-300" placeholder="Необязательно"></textarea>
            </div>
            <button class="w-full h-10 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">Сохранить</button>
        </form>
    </div>
</div>
<script>
    (function () {
        const m = document.getElementById('modal-edit');
        document.querySelectorAll('[data-edit]').forEach(b => b.addEventListener('click', () => {
            document.getElementById('edit-form').action = '/admin/users/' + b.dataset.id;
            document.getElementById('e-name').value = b.dataset.name;
            document.getElementById('e-role').value = b.dataset.role;
            document.getElementById('e-blocked').checked = b.dataset.blocked === '1';
            document.getElementById('e-reason').value = b.dataset.reason || '';
            m.classList.remove('hidden');
        }));
        m.querySelectorAll('[data-close]').forEach(x => x.addEventListener('click', () => m.classList.add('hidden')));
        document.addEventListener('keydown', e => { if (e.key === 'Escape') m.classList.add('hidden'); });
    })();
</script>
@endsection
