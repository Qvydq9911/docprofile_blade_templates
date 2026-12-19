@extends('layouts.app')
@section('title', 'Восстановление пароля — DocProfile')
@section('hide_header_search', true)
@section('content')
<div class="max-w-md mx-auto px-4 py-12 sm:py-16">
  <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 sm:p-8">
    <div class="text-center mb-6">
      <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center mx-auto mb-3">
        <i data-lucide="key-round" class="w-6 h-6"></i>
      </div>
      <h1 class="text-2xl font-bold text-gray-900">Восстановление пароля</h1>
      <p class="text-sm text-gray-500 mt-1">Укажите email — пришлём ссылку для сброса</p>
    </div>

    @if (session('status'))
      <div class="mb-4 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700">
        {{ session('status') }}
      </div>
    @endif

    <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
      @csrf
      <div>
        <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">Электронная почта</label>
        <div class="relative">
          <i data-lucide="mail" class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
          <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="name@example.com"
            class="w-full h-11 pl-10 pr-4 rounded-lg border border-gray-300 bg-gray-50 text-sm focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition">
        </div>
        @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
      </div>
      <button type="submit" class="w-full h-11 bg-blue-700 hover:bg-blue-800 text-white font-semibold rounded-lg shadow-sm transition">
        Отправить ссылку
      </button>
    </form>

    <div class="mt-6 pt-5 border-t border-gray-100 text-center text-sm text-gray-500">
      <a href="{{ url('/login') }}" class="font-semibold text-blue-700 hover:underline">Вернуться ко входу</a>
    </div>
  </div>
</div>
@endsection
