@php
    $u = auth()->user();
    $items = [
        ['route' => 'admin.dashboard',  'icon' => 'layout-dashboard', 'label' => 'Обзор'],
        ['route' => 'admin.users',      'icon' => 'users',            'label' => 'Пользователи'],
        ['route' => 'admin.companies',  'icon' => 'building-2',       'label' => 'Компании'],
        ['route' => 'admin.documents',  'icon' => 'file-text',        'label' => 'Документы'],
        ['route' => 'admin.downloads',  'icon' => 'download',         'label' => 'Скачивания'],
        ['route' => 'admin.logs',       'icon' => 'scroll-text',      'label' => 'Журнал действий'],
    ];
@endphp
<aside class="w-64 shrink-0 bg-slate-900 text-slate-200 min-h-screen flex flex-col">
    <div class="px-5 py-4 border-b border-slate-700/50 flex items-center gap-2.5">
        <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 text-white font-bold flex items-center justify-center">
            A
        </div>
        <div>
            <div class="font-bold text-white text-sm">Админ-панель</div>
            <div class="text-[11px] text-slate-400">DocProfile</div>
        </div>
    </div>

    <nav class="flex-1 px-3 py-4 space-y-1">
        @foreach ($items as $it)
            <a href="{{ route($it['route']) }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition
                      {{ request()->routeIs($it['route'])
                          ? 'bg-indigo-600 text-white font-semibold shadow-lg shadow-indigo-900/50'
                          : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i data-lucide="{{ $it['icon'] }}" class="w-4 h-4"></i>
                {{ $it['label'] }}
            </a>
        @endforeach
    </nav>

    <div class="px-3 py-4 border-t border-slate-700/50 space-y-2">
        <div class="px-3 py-2 rounded-lg bg-slate-800/50">
            <div class="text-xs text-slate-400">Администратор</div>
            <div class="text-sm font-semibold text-white truncate">{{ $u->name }}</div>
            <div class="text-xs text-slate-400 truncate">{{ $u->email }}</div>
        </div>
        <a href="{{ url('/') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm text-slate-300 hover:bg-slate-800 transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> На сайт
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="w-full flex items-center gap-2 px-3 py-2 rounded-lg text-sm text-red-400 hover:bg-red-900/30 transition">
                <i data-lucide="log-out" class="w-4 h-4"></i> Выйти
            </button>
        </form>
    </div>
</aside>
