@extends('layouts.app')
@section('title', 'Настройки профиля — DocProfile')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="text-sm text-gray-500 mb-4 flex items-center gap-2">
        <a href="{{ url('/') }}" class="hover:text-blue-700">Главная</a><span>/</span>
        <a href="{{ route('profile') }}" class="hover:text-blue-700">Кабинет</a><span>/</span><span class="text-gray-800">Настройки</span>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <aside class="lg:col-span-1">@include('cabinet.partials.sidebar')</aside>

        <div class="lg:col-span-3 space-y-6">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h2 class="font-bold text-gray-900 text-lg mb-4 flex items-center gap-2"><i data-lucide="user" class="w-5 h-5 text-blue-700"></i> Личные данные</h2>
                <form method="POST" action="{{ route('profile.update') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    @csrf
                    <div>
                        <label class="font-medium text-gray-700 block mb-1.5">Имя или название организации</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                               class="w-full h-10 px-3 rounded-lg border focus:outline-none transition @error('name') border-red-400 bg-red-50 @else border-gray-300 focus:border-blue-600 @enderror">
                        @error('name')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="font-medium text-gray-700 block mb-1.5">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                               class="w-full h-10 px-3 rounded-lg border focus:outline-none transition @error('email') border-red-400 bg-red-50 @else border-gray-300 focus:border-blue-600 @enderror">
                        @error('email')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="md:col-span-2 flex justify-end">
                        <button class="h-10 px-5 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold transition">Сохранить изменения</button>
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h2 class="font-bold text-gray-900 text-lg mb-4 flex items-center gap-2"><i data-lucide="key-round" class="w-5 h-5 text-amber-600"></i> Смена пароля</h2>
                <form method="POST" action="{{ route('profile.password') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                    @csrf
                    <div>
                        <label class="font-medium text-gray-700 block mb-1.5">Текущий пароль</label>
                        <input type="password" name="current_password" required autocomplete="current-password"
                               class="w-full h-10 px-3 rounded-lg border focus:outline-none transition @error('current_password') border-red-400 bg-red-50 @else border-gray-300 focus:border-blue-600 @enderror">
                        @error('current_password')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="font-medium text-gray-700 block mb-1.5">Новый пароль</label>
                        <input type="password" name="password" required minlength="8" autocomplete="new-password"
                               class="w-full h-10 px-3 rounded-lg border focus:outline-none transition @error('password') border-red-400 bg-red-50 @else border-gray-300 focus:border-blue-600 @enderror">
                        @error('password')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="font-medium text-gray-700 block mb-1.5">Повторите новый</label>
                        <input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password"
                               class="w-full h-10 px-3 rounded-lg border border-gray-300 focus:border-blue-600 focus:outline-none">
                    </div>
                    <div class="md:col-span-3 flex justify-end">
                        <button class="h-10 px-5 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold transition">Изменить пароль</button>
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 text-sm">
                <h2 class="font-bold text-gray-900 text-lg mb-4 flex items-center gap-2"><i data-lucide="info" class="w-5 h-5 text-gray-500"></i> Об аккаунте</h2>
                <dl class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div><dt class="text-gray-500 text-xs">ID аккаунта</dt><dd class="font-semibold text-gray-900 mt-0.5">#{{ $user->id }}</dd></div>
                    <div><dt class="text-gray-500 text-xs">Дата регистрации</dt><dd class="font-semibold text-gray-900 mt-0.5">{{ $user->created_at?->format('d.m.Y') }}</dd></div>
                    <div><dt class="text-gray-500 text-xs">Статус</dt><dd class="mt-0.5"><span class="px-2 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">Активен</span></dd></div>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
