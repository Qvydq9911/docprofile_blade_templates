@extends('layouts.app')

@section('title', 'Регистрация — DocProfile')
@section('hide_header_search', true)

@section('content')
    <div class="max-w-md mx-auto px-4 py-12 sm:py-16">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 sm:p-8">
            <div class="text-center mb-6">
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center mx-auto mb-3">
                    <i data-lucide="user-plus" class="w-6 h-6"></i>
                </div>
                <h1 class="text-2xl font-bold text-gray-900">Создание аккаунта</h1>
                <p class="text-sm text-gray-500 mt-1">Заполните данные для регистрации в системе</p>
            </div>

            <form action="{{ url('/register') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">Имя или название организации</label>
                    <div class="relative">
                        <i data-lucide="user" class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            autocomplete="name"
                            placeholder="Ваше имя"
                            class="w-full h-11 pl-10 pr-4 rounded-lg border border-gray-300 bg-gray-50 text-sm focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition"
                        >
                    </div>
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">Электронная почта</label>
                    <div class="relative">
                        <i data-lucide="mail" class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autocomplete="email"
                            placeholder="name@example.com"
                            class="w-full h-11 pl-10 pr-4 rounded-lg border border-gray-300 bg-gray-50 text-sm focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition"
                        >
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5">Пароль</label>
                    <div class="relative">
                        <i data-lucide="lock" class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            autocomplete="new-password"
                            placeholder="Минимум 8 символов"
                            class="w-full h-11 pl-10 pr-4 rounded-lg border border-gray-300 bg-gray-50 text-sm focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition"
                        >
                    </div>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1.5">Подтверждение пароля</label>
                    <div class="relative">
                        <i data-lucide="shield-check" class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            required
                            autocomplete="new-password"
                            placeholder="Повторите пароль"
                            class="w-full h-11 pl-10 pr-4 rounded-lg border border-gray-300 bg-gray-50 text-sm focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition"
                        >
                    </div>
                </div>

                <label class="flex items-start gap-2 text-xs text-gray-600 cursor-pointer pt-1">
                    <input type="checkbox" required class="rounded border-gray-300 text-blue-700 focus:ring-blue-600 mt-0.5">
                    <span>Согласен с <a href="#" class="text-blue-700 hover:underline">условиями использования</a> и политикой обработки данных</span>
                </label>

                <button
                    type="submit"
                    class="w-full h-11 bg-blue-700 hover:bg-blue-800 text-white font-semibold rounded-lg shadow-sm transition flex items-center justify-center gap-2 mt-2"
                >
                    Зарегистрироваться
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-gray-100 text-center text-sm text-gray-500">
                Уже есть аккаунт?
                <a href="{{ url('/login') }}" class="font-semibold text-blue-700 hover:underline">Войти</a>
            </div>
        </div>
    </div>
@endsection
