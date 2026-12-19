@extends('layouts.app')

@section('title', 'Личный кабинет — DocProfile')

@section('content')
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
                        АИ
                    </div>
                    <h2 class="font-bold text-gray-900 text-lg">Алексей Иванов</h2>
                    <p class="text-xs text-gray-500 mt-0.5">ivanov@company.ru</p>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 mt-3">
                        Подтверждён
                    </span>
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
                    <div class="border-t border-gray-100"></div>
                    <a href="{{ url('/') }}" class="flex items-center gap-3 px-4 py-3 text-red-600 hover:bg-red-50 border-l-4 border-transparent transition">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                        Выйти
                    </a>
                </nav>
            </aside>

            <!-- Правая колонка: Основной контент -->
            <div class="lg:col-span-3 space-y-6">
                <!-- Мини-статистика -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                        <div class="text-xs text-gray-500 mb-1">Загружено файлов</div>
                        <div class="text-2xl font-bold text-gray-900">14</div>
                    </div>
                    <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                        <div class="text-xs text-gray-500 mb-1">Избранные компании</div>
                        <div class="text-2xl font-bold text-gray-900">6</div>
                    </div>
                    <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                        <div class="text-xs text-gray-500 mb-1">Скачиваний за месяц</div>
                        <div class="text-2xl font-bold text-gray-900">39</div>
                    </div>
                </div>

                <!-- Мои последние загруженные файлы -->
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                        <h3 class="font-bold text-gray-900">Мои последние документы</h3>
                        <a href="#" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-xs font-medium transition">
                            <i data-lucide="upload" class="w-3.5 h-3.5"></i> Загрузить новый
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-200 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                    <th class="py-3 px-6">Номер</th>
                                    <th class="py-3 px-6">Документ / Компания</th>
                                    <th class="py-3 px-6">Дата</th>
                                    <th class="py-3 px-6 text-right">Действие</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 text-sm">
                                <tr class="hover:bg-blue-50/40 transition">
                                    <td class="py-3.5 px-6 font-semibold text-gray-900 whitespace-nowrap">ДГ-2026/14</td>
                                    <td class="py-3.5 px-6">
                                        <div class="font-medium text-gray-900">Договор поставки оборудования</div>
                                        <div class="text-xs text-gray-500">ООО «Вектор Технологии» &bull; PDF, 2.4 МБ</div>
                                    </td>
                                    <td class="py-3.5 px-6 text-gray-600 whitespace-nowrap">18.12.2026</td>
                                    <td class="py-3.5 px-6 text-right whitespace-nowrap">
                                        <a href="{{ url('/company/1') }}" class="text-blue-700 hover:underline text-xs font-medium mr-3">Открыть</a>
                                        <button class="text-red-600 hover:underline text-xs font-medium">Удалить</button>
                                    </td>
                                </tr>
                                <tr class="hover:bg-blue-50/40 transition">
                                    <td class="py-3.5 px-6 font-semibold text-gray-900 whitespace-nowrap">СЧ-4021</td>
                                    <td class="py-3.5 px-6">
                                        <div class="font-medium text-gray-900">Счёт на оплату услуг хостинга</div>
                                        <div class="text-xs text-gray-500">ИП Морозов А.В. &bull; PDF, 320 КБ</div>
                                    </td>
                                    <td class="py-3.5 px-6 text-gray-600 whitespace-nowrap">16.12.2026</td>
                                    <td class="py-3.5 px-6 text-right whitespace-nowrap">
                                        <a href="{{ url('/company/1') }}" class="text-blue-700 hover:underline text-xs font-medium mr-3">Открыть</a>
                                        <button class="text-red-600 hover:underline text-xs font-medium">Удалить</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Форма настроек профиля -->
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <h3 class="font-bold text-gray-900 mb-4">Личные данные</h3>
                    <form action="#" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">ФИО</label>
                            <input type="text" value="Алексей Иванов" class="w-full h-10 px-3 rounded-lg border border-gray-300 bg-gray-50 text-sm focus:bg-white focus:border-blue-600 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" value="ivanov@company.ru" class="w-full h-10 px-3 rounded-lg border border-gray-300 bg-gray-50 text-sm focus:bg-white focus:border-blue-600 outline-none">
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
