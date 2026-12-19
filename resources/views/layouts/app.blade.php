<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'DocProfile — Поиск документов и контрагентов')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f6f8;
            color: #1a202c;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <!-- Шапка сайта -->
    <header class="bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-6">
            <!-- Логотип -->
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 shrink-0 group">
                <div class="w-9 h-9 rounded-lg bg-blue-700 text-white flex items-center justify-center font-bold text-lg shadow-sm group-hover:bg-blue-800 transition">
                    DP
                </div>
                <div class="flex flex-col leading-none">
                    <span class="font-bold text-gray-900 text-lg tracking-tight">DocProfile</span>
                    <span class="text-[11px] text-gray-500 font-medium">Реестр файлов и компаний</span>
                </div>
            </a>

            <!-- Компактный поиск в шапке -->
            @hasSection('hide_header_search')
            @else
                <form action="{{ url('/search') }}" method="GET" class="hidden md:flex flex-1 max-w-xl">
                    <div class="relative w-full">
                        <input
                            type="text"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Название компании, ИНН или номер документа..."
                            class="w-full h-10 pl-4 pr-12 rounded-lg border border-gray-300 bg-gray-50 text-sm focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition"
                        >
                        <button type="submit" class="absolute right-1.5 top-1.5 h-7 w-8 bg-blue-700 hover:bg-blue-800 text-white rounded-md flex items-center justify-center transition">
                            <i data-lucide="search" class="w-4 h-4"></i>
                        </button>
                    </div>
                </form>
            @endif

            <!-- Навигация -->
            <nav class="flex items-center gap-4 text-sm font-medium text-gray-600 shrink-0">
                <a href="{{ url('/search') }}" class="hover:text-blue-700 transition">Компании</a>
                <a href="{{ url('/search') }}" class="hover:text-blue-700 transition">Документы</a>

                <div class="h-5 w-px bg-gray-200 hidden sm:block"></div>

                @auth
                    <a href="{{ url('/profile') }}" class="hidden sm:inline-flex items-center gap-1.5 text-gray-700 hover:text-blue-700 transition">
                        <i data-lucide="user" class="w-4 h-4"></i>
                        Кабинет
                    </a>
                    <form action="{{ url('/logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-3.5 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition">
                            Выйти
                        </button>
                    </form>
                @else
                    <a href="{{ url('/login') }}" class="px-3.5 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition">
                        Войти
                    </a>
                    <a href="{{ url('/register') }}" class="hidden md:inline-flex items-center px-3.5 py-2 rounded-lg bg-blue-700 hover:bg-blue-800 text-white transition shadow-sm">
                        Регистрация
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <!-- Контент -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Подвал -->
    <footer class="bg-white border-t border-gray-200 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col sm:flex-row justify-between items-center gap-4 text-sm text-gray-500">
            <div>
                &copy; {{ date('Y') }} <span class="font-semibold text-gray-700">DocProfile</span> — Система поиска корпоративных документов.
            </div>
            <div class="flex gap-6">
                <a href="#" class="hover:text-gray-800 transition">О сервисе</a>
                <a href="#" class="hover:text-gray-800 transition">Регламент хранения</a>
                <a href="#" class="hover:text-gray-800 transition">Поддержка</a>
            </div>
        </div>
    </footer>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
