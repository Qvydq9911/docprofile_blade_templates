<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'DocProfile — Реестр корпоративных документов')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Шапка -->
    <header class="bg-white border-b border-gray-200 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Логотип -->
                <a href="{{ url('/') }}" class="flex items-center gap-2.5 shrink-0">
                    <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-blue-600 to-indigo-600 text-white font-bold flex items-center justify-center text-sm">
                        DP
                    </div>
                    <div>
                        <div class="font-bold text-gray-900 text-sm leading-tight">DocProfile</div>
                        <div class="text-[11px] text-gray-500 leading-tight">Реестр файлов и компаний</div>
                    </div>
                </a>

                <!-- Поиск в шапке (скрыт на главной) -->
                @if (empty($hideHeaderSearch))
                    <div class="flex-1 max-w-2xl mx-8 hidden lg:block">
                        <form action="{{ url('/search') }}" method="GET" class="relative">
                            <input type="text" name="q" placeholder="Название компании, ИНН или номер документа..."
                                   class="w-full h-10 pl-10 pr-4 rounded-lg border border-gray-300 text-sm focus:border-blue-600 focus:outline-none">
                            <i data-lucide="search" class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                        </form>
                    </div>
                @endif

                <!-- Навигация -->
                <nav class="flex items-center gap-1">
                    <a href="{{ route('companies.index') }}"
                       class="px-3 py-2 rounded-lg text-sm font-medium transition
                              {{ request()->routeIs('companies.*') ? 'text-blue-700 bg-blue-50 font-semibold' : 'text-gray-600 hover:text-blue-700 hover:bg-gray-50' }}">
                        Компании
                    </a>
                    <a href="{{ route('documents.index') }}"
                       class="px-3 py-2 rounded-lg text-sm font-medium transition
                              {{ request()->routeIs('documents.*') ? 'text-blue-700 bg-blue-50 font-semibold' : 'text-gray-600 hover:text-blue-700 hover:bg-gray-50' }}">
                        Документы
                    </a>
                    <a href="{{ route('report.index') }}"
                       class="px-3 py-2 rounded-lg text-sm font-medium transition
                              {{ request()->routeIs('report.*') ? 'text-blue-700 bg-blue-50 font-semibold' : 'text-gray-600 hover:text-blue-700 hover:bg-gray-50' }}">
                        Отчёт
                    </a>
                    <a href="{{ url('/compare') }}" class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->is('compare') ? 'text-blue-700 bg-blue-50 font-semibold' : 'text-gray-600 hover:text-blue-700 hover:bg-gray-50' }}">Сравнить</a>
                    @auth
                        <div class="w-px h-6 bg-gray-200 mx-1"></div>
                        <a href="{{ route('profile') }}"
                           class="px-3 py-2 rounded-lg text-sm font-medium transition
                                  {{ request()->routeIs('profile*') ? 'text-blue-700 bg-blue-50 font-semibold' : 'text-gray-600 hover:text-blue-700 hover:bg-gray-50' }}">
                            <span class="hidden sm:inline">Кабинет</span>
                        </a>
                        @if (auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}"
                               class="px-3 py-2 rounded-lg text-sm font-medium transition
                                      {{ request()->routeIs('admin.*') ? 'text-indigo-700 bg-indigo-50 font-semibold' : 'text-gray-600 hover:text-indigo-700 hover:bg-gray-50' }}">
                                <span class="hidden sm:inline">Админ</span>
                            </a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button class="px-3 py-2 rounded-lg text-sm font-medium text-gray-600 hover:text-red-700 hover:bg-red-50 transition">
                                Выйти
                            </button>
                        </form>
                    @else
                        <div class="w-px h-6 bg-gray-200 mx-1"></div>
                        <a href="{{ route('login') }}"
                           class="px-3 py-2 rounded-lg text-sm font-medium text-gray-600 hover:text-blue-700 hover:bg-gray-50 transition">
                            Войти
                        </a>
                        <a href="{{ route('register') }}"
                           class="px-3 py-2 rounded-lg text-sm font-semibold text-white bg-blue-700 hover:bg-blue-800 transition">
                            Регистрация
                        </a>
                    @endauth
                </nav>
            </div>
        </div>
    </header>

    <!-- Основной контент -->
    <main>
        @yield('content')
    </main>

    <!-- Подвал -->
    <footer class="bg-white border-t border-gray-200 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-gray-500">
                <div>© 2026 DocProfile — Реестр корпоративных документов</div>
                <div class="flex gap-4">
                    <a href="{{ route('privacy') }}" class="hover:text-blue-700">Политика конфиденциальности</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) window.lucide.createIcons();
        });
    </script>
    @stack('scripts')
</body>
</html>
