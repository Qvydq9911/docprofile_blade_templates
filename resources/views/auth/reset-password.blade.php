@extends('layouts.app')
@section('title', 'Новый пароль — DocProfile')
@section('hide_header_search', true)
@section('content')
<div class="max-w-md mx-auto px-4 py-12 sm:py-16">
  <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 sm:p-8">
    <div class="text-center mb-6">
      <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center mx-auto mb-3">
        <i data-lucide="shield-check" class="w-6 h-6"></i>
      </div>
      <h1 class="text-2xl font-bold text-gray-900">Новый пароль</h1>
      <p class="text-sm text-gray-500 mt-1">Придумайте новый пароль для аккаунта</p>
    </div>

    <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
      @csrf
      <input type="hidden" name="token" value="{{ $token }}">
      <div>
        <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">Электронная почта</label>
        <div class="relative">
          <i data-lucide="mail" class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
          <input type="email" id="email" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email"
            class="w-full h-11 pl-10 pr-4 rounded-lg border border-gray-300 bg-gray-50 text-sm focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition">
        </div>
        @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
      </div>
      <div>
        <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5">Новый пароль</label>
        <div class="relative">
          <i data-lucide="lock" class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
          <input type="password" id="password" name="password" required autocomplete="new-password" placeholder="Минимум 8 символов"
            class="w-full h-11 pl-10 pr-4 rounded-lg border border-gray-300 bg-gray-50 text-sm focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition">
        </div>
        @error('password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
      </div>
      <div>
        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1.5">Подтверждение пароля</label>
        <div class="relative">
          <i data-lucide="shield-check" class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
          <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password" placeholder="Повторите пароль"
            class="w-full h-11 pl-10 pr-4 rounded-lg border border-gray-300 bg-gray-50 text-sm focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition">
        </div>
      </div>
      <button type="submit" class="w-full h-11 bg-blue-700 hover:bg-blue-800 text-white font-semibold rounded-lg shadow-sm transition">
        Сохранить пароль
      </button>
    </form>
  </div>
</div>
@endsection
