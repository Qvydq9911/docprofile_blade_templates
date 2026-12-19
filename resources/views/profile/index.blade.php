@extends('layouts.app')

@section('title', 'Личный кабинет — DocProfile')

@section('content')
    @php($user = auth()->user())

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Хлебные крошки -->
        <div class="text-sm text-gray-500 mb-4 flex items-center gap-2">
            <a href="{{ url('/') }}" class="hover:text-blue-700">Главная</a>
            <span>/</span>
            <span class="text-gray-800">Личный кабинет</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
            <!-- Левая колонка: Профиль и меню -->
            <aside class="lg:col-span-1 space-y-4">
                <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm text-center">
                    <div class="w-16 h-16 rounded-full bg-blue-100 text-blue-700 font-bold text-xl flex items-center justify-center mx-auto mb-3">
                        <i data-lucide="user" class="w-7 h-7"></i>
                    </div>
                    <h2 class="font-bold text-gray-900 text-lg">{{ $user?->name ?? 'Гость' }}</h2>
                    <p class="text-xs text-gray-500 mt-0.5">{{ $user?->email ?? 'Вы не авторизованы' }}</p>
                    @if($user)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 mt-3">
                            Аккаунт активен
                        </span>
                    @else
                        <a href="{{ url('/login') }}" class="inline-flex items-center justify-center mt-3 px-3 py-1.5 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-xs font-medium transition">
                            Войти в аккаунт
                        </a>
                    @endif
                </div>

                <nav class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden text-sm font-medium">
                    <a href="{{ url('/profile') }}" class="flex items-center gap-3 px-4 py-3 bg-blue-50 text-blue-700 border-l-4 border-blue-700">
                        <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                        Обзор кабинета
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 border-l-4 border-transparent transition">
                        <i data-lucide="file-up" class="w-4 h-4"></i>
                        Мои загруженные файлы
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 border-l-4 border-transparent transition">
                        <i data-lucide="bookmark" class="w-4 h-4"></i>
                        Избранные компании
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 border-l-4 border-transparent transition">
                        <i data-lucide="settings" class="w-4 h-4"></i>
                        Настройки профиля
                    </a>
                    @if($user)
                        <div class="border-t border-gray-100"></div>
                        <form action="{{ url('/logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-red-600 hover:bg-red-50 border-l-4 border-transparent transition text-left">
                                <i data-lucide="log-out" class="w-4 h-4"></i>
                                Выйти
                            </button>
                        </form>
                    @endif
                </nav>
            </aside>

            <!-- Правая колонка: Основной контент -->
            <div class="lg:col-span-3 space-y-6">
                <!-- Мини-статистика -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                        <div class="text-xs text-gray-500 mb-1">Загружено файлов</div>
                        <div class="text-2xl font-bold text-gray-900">{{ $uploadedCount ?? '0' }}</div>
                    </div>
                    <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                        <div class="text-xs text-gray-500 mb-1">Избранные компании</div>
                        <div class="text-2xl font-bold text-gray-900">{{ $favoritesCount ?? '0' }}</div>
                    </div>
                    <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                        <div class="text-xs text-gray-500 mb-1">Скачиваний за месяц</div>
                        <div class="text-2xl font-bold text-gray-900">{{ $downloadsCount ?? '0' }}</div>
                    </div>
                </div>

                <!-- Мои последние загруженные файлы (пусто) -->
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                        <h3 class="font-bold text-gray-900">Мои документы</h3>
                        <button type="button" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-xs font-medium transition">
                            <i data-lucide="upload" class="w-3.5 h-3.5"></i> Загрузить файл
                        </button>
                    </div>

                    <div class="p-10 text-center">
                        <div class="w-12 h-12 rounded-xl bg-gray-100 text-gray-400 flex items-center justify-center mx-auto mb-3">
                            <i data-lucide="file-plus" class="w-6 h-6"></i>
                        </div>
                        <div class="text-base font-semibold text-gray-800">Документов пока нет</div>
                        <p class="text-sm text-gray-500 mt-1">
                            Загруженные вами файлы появятся здесь после подключения хранения и БД.
                        </p>
                    </div>
                </div>

                <!-- Форма настроек профиля -->
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <h3 class="font-bold text-gray-900 mb-4">Личные данные</h3>
                    <form action="{{ url('/profile') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Имя или название организации</label>
                            <input type="text" name="name" value="{{ old('name', $user?->name ?? '') }}" placeholder="Не указано" class="w-full h-10 px-3 rounded-lg border border-gray-300 bg-gray-50 text-sm focus:bg-white focus:border-blue-600 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" name="email" value="{{ old('email', $user?->email ?? '') }}" placeholder="Не указан" class="w-full h-10 px-3 rounded-lg border border-gray-300 bg-gray-50 text-sm focus:bg-white focus:border-blue-600 outline-none">
                        </div>
                        <div class="sm:col-span-2 flex justify-end pt-2">
                            <button type="submit" class="px-5 py-2 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium transition">
                                Сохранить изменения
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
