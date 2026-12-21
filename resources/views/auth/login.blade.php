@extends('layouts.app')

@section('title', 'Вход — DocProfile')

@section('content')
    <div class="relative min-h-[80vh] flex items-center justify-center px-4 py-12 overflow-hidden">
        <div class="auth-blob auth-blob-1"></div>
        <div class="auth-blob auth-blob-2"></div>

        <div class="auth-card relative w-full max-w-md bg-white rounded-2xl border border-gray-200 shadow-xl p-8">
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center mx-auto mb-4">
                <i data-lucide="log-in" class="w-6 h-6"></i>
            </div>
            <h1 class="text-2xl font-bold text-gray-900 text-center">Вход в аккаунт</h1>
            <p class="text-sm text-gray-500 text-center mt-1 mb-6">Введите email и пароль для доступа к кабинету</p>

            @if ($errors->any())
                <div class="auth-shake mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3">
                    <div class="flex items-center gap-2 text-sm font-semibold text-red-700 mb-1">
                        <i data-lucide="alert-circle" class="w-4 h-4"></i> Не удалось войти
                    </div>
                    <ul class="text-xs text-red-600 space-y-0.5 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="login-form" method="POST" action="{{ url('/login') }}" novalidate>
                @csrf

                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">Электронная почта</label>
                    <div class="relative">
                        <i data-lucide="mail" class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email"
                               placeholder="name@example.com"
                               class="w-full h-11 pl-10 pr-3 rounded-lg border text-sm focus:outline-none transition
                                      @error('email') border-red-400 bg-red-50 focus:border-red-500 @else border-gray-300 focus:border-blue-600 @enderror">
                    </div>
                    <p id="err-email" class="field-error">@error('email'){{ $message }}@enderror</p>
                </div>

                <div class="mb-2">
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-sm font-medium text-gray-700">Пароль</label>
                        <a href="{{ route('password.request') }}" class="text-xs font-medium text-blue-700 hover:underline">Забыли пароль?</a>
                    </div>
                    <div class="relative">
                        <i data-lucide="lock" class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input id="password" type="password" name="password" autocomplete="current-password"
                               placeholder="Введите пароль"
                               class="w-full h-11 pl-10 pr-11 rounded-lg border text-sm focus:outline-none transition
                                      @error('password') border-red-400 bg-red-50 focus:border-red-500 @else border-gray-300 focus:border-blue-600 @enderror">
                        <button type="button" class="pw-toggle absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-blue-700 transition" data-target="password" title="Показать пароль">
                            <i data-lucide="eye" class="w-4 h-4 pw-eye"></i>
                            <i data-lucide="eye-off" class="w-4 h-4 pw-eye-off hidden"></i>
                        </button>
                    </div>
                    <p id="err-password" class="field-error">@error('password'){{ $message }}@enderror</p>
                    <p id="caps-hint" class="hidden text-xs text-amber-700 bg-amber-50 border border-amber-200 rounded-lg px-2.5 py-1.5 mt-1.5">
                        ⚠ Включён Caps Lock — пароль может вводиться в другом регистре.
                    </p>
                </div>

                <label class="flex items-center gap-2 text-sm text-gray-600 mb-5 cursor-pointer">
                    <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="rounded text-blue-700 focus:ring-blue-600">
                    Запомнить меня
                </label>

                <button id="login-submit" type="submit"
                        class="w-full h-11 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold transition flex items-center justify-center gap-2 disabled:opacity-60">
                    <span class="btn-spinner hidden"></span>
                    <span class="btn-label">Войти</span>
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-gray-100 text-center text-sm text-gray-500">
                Нет аккаунта? <a href="{{ route('register') }}" class="font-semibold text-blue-700 hover:underline">Зарегистрироваться</a>
            </div>
        </div>
    </div>

    <style>
        .auth-blob { position: absolute; border-radius: 9999px; filter: blur(80px); opacity: .18; pointer-events: none; }
        .auth-blob-1 { width: 380px; height: 380px; left: -100px; top: -60px; background: radial-gradient(circle, #2563eb, #7c3aed); animation: blob-float 16s ease-in-out infinite alternate; }
        .auth-blob-2 { width: 320px; height: 320px; right: -80px; bottom: -80px; background: radial-gradient(circle, #06b6d4, #2563eb); animation: blob-float 20s ease-in-out infinite alternate-reverse; }
        @keyframes blob-float { from { transform: translate(0,0) scale(1); } to { transform: translate(35px,25px) scale(1.12); } }
        @keyframes auth-in { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: none; } }
        .auth-card { animation: auth-in .5s ease both; }
        @keyframes auth-shake { 0%,100% { transform: translateX(0); } 20%,60% { transform: translateX(-6px); } 40%,80% { transform: translateX(6px); } }
        .auth-shake { animation: auth-shake .4s ease; }
        .field-error { display: block; font-size: 12px; color: #dc2626; margin-top: 6px; }
        .field-error:empty { display: none; }
        .btn-spinner { width: 14px; height: 14px; border: 2px solid rgba(255,255,255,.4); border-top-color: #fff; border-radius: 9999px; animation: spin .7s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }
    </style>

    <script>
        (function () {
            const form = document.getElementById('login-form');
            const email = document.getElementById('email');
            const password = document.getElementById('password');
            const caps = document.getElementById('caps-hint');
            const submit = document.getElementById('login-submit');
            const emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            document.querySelectorAll('.pw-toggle').forEach(btn => {
                btn.addEventListener('click', () => {
                    const input = document.getElementById(btn.dataset.target);
                    const show = input.type === 'password';
                    input.type = show ? 'text' : 'password';
                    btn.querySelector('.pw-eye').classList.toggle('hidden', show);
                    btn.querySelector('.pw-eye-off').classList.toggle('hidden', !show);
                });
            });

            ['keydown', 'keyup'].forEach(ev => password.addEventListener(ev, e => {
                caps.classList.toggle('hidden', !(e.getModifierState && e.getModifierState('CapsLock')));
            }));
            password.addEventListener('blur', () => caps.classList.add('hidden'));

            function setErr(input, id, msg) {
                document.getElementById(id).textContent = msg || '';
                input.classList.toggle('border-red-400', !!msg);
                input.classList.toggle('bg-red-50', !!msg);
            }
            email.addEventListener('input', () => setErr(email, 'err-email', ''));
            password.addEventListener('input', () => setErr(password, 'err-password', ''));

            form.addEventListener('submit', e => {
                let ok = true;
                if (!email.value.trim()) { setErr(email, 'err-email', 'Введите электронную почту.'); ok = false; }
                else if (!emailRe.test(email.value.trim())) { setErr(email, 'err-email', 'Некорректный формат почты — пример: name@example.com.'); ok = false; }
                if (!password.value) { setErr(password, 'err-password', 'Введите пароль.'); ok = false; }
                if (!ok) { e.preventDefault(); return; }
                submit.disabled = true;
                submit.querySelector('.btn-spinner').classList.remove('hidden');
                submit.querySelector('.btn-label').textContent = 'Входим…';
            });
        })();
    </script>
@endsection
