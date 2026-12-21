@php $u = auth()->user(); @endphp
<div class="space-y-4">
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 text-center">
        <div class="w-16 h-16 rounded-full bg-gradient-to-br from-blue-600 to-indigo-600 text-white text-xl font-bold flex items-center justify-center mx-auto mb-3">
            {{ mb_strtoupper(mb_substr($u->name, 0, 1)) }}
        </div>
        <div class="font-bold text-gray-900">{{ $u->name }}</div>
        <div class="text-xs text-gray-500 mt-0.5 break-all">{{ $u->email }}</div>
        <span class="inline-block mt-3 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">Аккаунт активен</span>
    </div>

    <nav class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <a href="{{ route('profile') }}" class="flex items-center gap-3 px-5 py-3.5 text-sm border-l-2 transition {{ request()->routeIs('profile') ? 'border-blue-700 bg-blue-50 text-blue-700 font-semibold' : 'border-transparent text-gray-600 hover:bg-gray-50' }}">
            <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Обзор кабинета
        </a>
        <a href="{{ route('profile.files') }}" class="flex items-center gap-3 px-5 py-3.5 text-sm border-l-2 transition {{ request()->routeIs('profile.files') ? 'border-blue-700 bg-blue-50 text-blue-700 font-semibold' : 'border-transparent text-gray-600 hover:bg-gray-50' }}">
            <i data-lucide="file-up" class="w-4 h-4"></i> Мои загруженные файлы
        </a>
        <a href="{{ route('profile.favorites') }}" class="flex items-center gap-3 px-5 py-3.5 text-sm border-l-2 transition {{ request()->routeIs('profile.favorites') ? 'border-blue-700 bg-blue-50 text-blue-700 font-semibold' : 'border-transparent text-gray-600 hover:bg-gray-50' }}">
            <i data-lucide="bookmark" class="w-4 h-4"></i> Избранные компании
        </a>
        <a href="{{ route('profile.settings') }}" class="flex items-center gap-3 px-5 py-3.5 text-sm border-l-2 transition {{ request()->routeIs('profile.settings') ? 'border-blue-700 bg-blue-50 text-blue-700 font-semibold' : 'border-transparent text-gray-600 hover:bg-gray-50' }}">
            <i data-lucide="settings" class="w-4 h-4"></i> Настройки профиля
        </a>
        <form method="POST" action="{{ route('logout') }}" class="border-t border-gray-100">
            @csrf
            <button class="w-full flex items-center gap-3 px-5 py-3.5 text-sm text-red-600 hover:bg-red-50 transition">
                <i data-lucide="log-out" class="w-4 h-4"></i> Выйти
            </button>
        </form>
    </nav>
</div>
