@extends('layouts.app')

@section('title', 'Регистрация — DocProfile')

@section('content')
    <div class="relative min-h-[80vh] flex items-center justify-center px-4 py-12 overflow-hidden">
        <div class="auth-blob auth-blob-1"></div>
        <div class="auth-blob auth-blob-2"></div>

        <div class="auth-card relative w-full max-w-md bg-white rounded-2xl border border-gray-200 shadow-xl p-8">
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center mx-auto mb-4">
                <i data-lucide="user-plus" class="w-6 h-6"></i>
            </div>
            <h1 class="text-2xl font-bold text-gray-900 text-center">Создание аккаунта</h1>
            <p class="text-sm text-gray-500 text-center mt-1 mb-6">Заполните данные для регистрации в системе</p>

            @if ($errors->any())
                <div class="auth-shake mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3">
                    <div class="flex items-center gap-2 text-sm font-semibold text-red-700 mb-1">
                        <i data-lucide="alert-circle" class="w-4 h-4"></i> Проверьте форму
                    </div>
                    <ul class="text-xs text-red-600 space-y-0.5 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="register-form" method="POST" action="{{ url('/register') }}" novalidate>
                @csrf

                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">Имя или название организации</label>
                    <div class="relative">
                        <i data-lucide="user" class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" autocomplete="name" placeholder="Ваше имя"
                               class="w-full h-11 pl-10 pr-3 rounded-lg border text-sm focus:outline-none transition
                                      @error('name') border-red-400 bg-red-50 @else border-gray-300 focus:border-blue-600 @enderror">
                    </div>
                    <p id="err-name" class="field-error">@error('name'){{ $message }}@enderror</p>
                </div>

                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">Электронная почта</label>
                    <div class="relative">
                        <i data-lucide="mail" class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" placeholder="name@example.com"
                               class="w-full h-11 pl-10 pr-3 rounded-lg border text-sm focus:outline-none transition
                                      @error('email') border-red-400 bg-red-50 @else border-gray-300 focus:border-blue-600 @enderror">
                    </div>
                    <p id="err-email" class="field-error">@error('email'){{ $message }}@enderror</p>
                </div>

                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5">Пароль</label>
                    <div class="relative">
                        <i data-lucide="lock" class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input id="password" type="password" name="password" autocomplete="new-password" placeholder="Минимум 8 символов"
                               class="w-full h-11 pl-10 pr-11 rounded-lg border text-sm focus:outline-none transition
                                      @error('password') border-red-400 bg-red-50 @else border-gray-300 focus:border-blue-600 @enderror">
                        <button type="button" class="pw-toggle absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-blue-700 transition" data-target="password" title="Показать пароль">
                            <i data-lucide="eye" class="w-4 h-4 pw-eye"></i>
                            <i data-lucide="eye-off" class="w-4 h-4 pw-eye-off hidden"></i>
                        </button>
                    </div>
                    <div class="mt-2 h-1.5 rounded-full bg-gray-100 overflow-hidden">
                        <div id="pw-bar" class="h-full w-0 rounded-full transition-all duration-300 bg-red-500"></div>
                    </div>
                    <p id="pw-label" class="text-xs text-gray-400 mt-1">Надёжность пароля</p>
                    <p id="err-password" class="field-error">@error('password'){{ $message }}@enderror</p>
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1.5">Подтверждение пароля</label>
                    <div class="relative">
                        <i data-lucide="shield-check" class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" placeholder="Повторите пароль"
                               class="w-full h-11 pl-10 pr-3 rounded-lg border text-sm focus:outline-none transition border-gray-300 focus:border-blue-600">
                    </div>
                    <p id="match-hint" class="text-xs mt-1.5 hidden"></p>
                    <p id="err-confirm" class="field-error"></p>
                </div>

                <label class="flex items-start gap-2 text-sm text-gray-600 mb-5 cursor-pointer">
                    <input id="privacy" type="checkbox" name="privacy" value="1" @checked(old('privacy')) class="mt-0.5 rounded text-blue-700 focus:ring-blue-600">
                    <span>Я согласен с <a href="{{ route('privacy') }}" class="text-blue-700 hover:underline">политикой обработки персональных данных</a></span>
                </label>
                <p id="err-privacy" class="field-error -mt-3 mb-4">@error('privacy'){{ $message }}@enderror</p>

                <button id="register-submit" type="submit"
                        class="w-full h-11 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold transition flex items-center justify-center gap-2 disabled:opacity-60">
                    <span class="btn-spinner hidden"></span>
                    <span class="btn-label">Зарегистрироваться</span>
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-gray-100 text-center text-sm text-gray-500">
                Уже есть аккаунт? <a href="{{ route('login') }}" class="font-semibold text-blue-700 hover:underline">Войти</a>
            </div>
        </div>
    </div>

    <style>
        .auth-blob { position: absolute; border-radius: 9999px; filter: blur(80px); opacity: .18; pointer-events: none; }
        .auth-blob-1 { width: 380px; height: 380px; right: -100px; top: -60px; background: radial-gradient(circle, #7c3aed, #2563eb); animation: blob-float 16s ease-in-out infinite alternate; }
        .auth-blob-2 { width: 320px; height: 320px; left: -80px; bottom: -80px; background: radial-gradient(circle, #06b6d4, #2563eb); animation: blob-float 20s ease-in-out infinite alternate-reverse; }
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
            const form = document.getElementById('register-form');
            const name = document.getElementById('name');
            const email = document.getElementById('email');
            const password = document.getElementById('password');
            const confirm = document.getElementById('password_confirmation');
            const privacy = document.getElementById('privacy');
            const submit = document.getElementById('register-submit');
            const bar = document.getElementById('pw-bar');
            const label = document.getElementById('pw-label');
            const match = document.getElementById('match-hint');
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

            function setErr(input, id, msg) {
                document.getElementById(id).textContent = msg || '';
                if (input) {
                    input.classList.toggle('border-red-400', !!msg);
                    input.classList.toggle('bg-red-50', !!msg);
                }
            }

            function strength() {
                const v = password.value;
                let score = 0;
                if (v.length >= 8) score++;
                if (v.length >= 12) score++;
                if (/[a-zа-яё]/.test(v) && /[A-ZА-ЯЁ]/.test(v)) score++;
                if (/\d/.test(v)) score++;
                if (/[^a-zA-Zа-яА-ЯёЁ0-9]/.test(v)) score++;
                const pct = v ? Math.max(12, score * 20) : 0;
                bar.style.width = pct + '%';
                bar.className = 'h-full rounded-full transition-all duration-300 ' +
                    (score <= 2 ? 'bg-red-500' : score <= 3 ? 'bg-amber-500' : 'bg-emerald-500');
                label.textContent = !v ? 'Надёжность пароля'
                    : score <= 2 ? 'Слабый пароль — добавьте цифры, регистр или символы'
                    : score <= 3 ? 'Средний пароль'
                    : 'Надёжный пароль';
                label.className = 'text-xs mt-1 ' + (!v ? 'text-gray-400' : score <= 2 ? 'text-red-600' : score <= 3 ? 'text-amber-600' : 'text-emerald-600');
            }

            function checkMatch() {
                const v = confirm.value;
                match.classList.toggle('hidden', !v);
                if (!v) return;
                const ok = v === password.value;
                match.textContent = ok ? '✓ Пароли совпадают' : '✗ Пароли не совпадают';
                match.className = 'text-xs mt-1.5 ' + (ok ? 'text-emerald-600' : 'text-red-600');
            }

            password.addEventListener('input', () => { strength(); checkMatch(); setErr(password, 'err-password', ''); });
            confirm.addEventListener('input', () => { checkMatch(); setErr(confirm, 'err-confirm', ''); });
            name.addEventListener('input', () => setErr(name, 'err-name', ''));
            email.addEventListener('input', () => setErr(email, 'err-email', ''));
            privacy.addEventListener('change', () => setErr(null, 'err-privacy', ''));

            form.addEventListener('submit', e => {
                let ok = true;
                if (!name.value.trim()) { setErr(name, 'err-name', 'Укажите имя или название организации.'); ok = false; }
                if (!email.value.trim()) { setErr(email, 'err-email', 'Введите электронную почту.'); ok = false; }
                else if (!emailRe.test(email.value.trim())) { setErr(email, 'err-email', 'Некорректный формат почты — пример: name@example.com.'); ok = false; }
                if (!password.value) { setErr(password, 'err-password', 'Придумайте пароль.'); ok = false; }
                else if (password.value.length < 8) { setErr(password, 'err-password', 'Пароль должен быть не короче 8 символов.'); ok = false; }
                if (confirm.value !== password.value || !confirm.value) { setErr(confirm, 'err-confirm', 'Пароли не совпадают — повторите ещё раз.'); ok = false; }
                if (!privacy.checked) { setErr(null, 'err-privacy', 'Нужно согласие с политикой обработки персональных данных.'); ok = false; }
                if (!ok) { e.preventDefault(); return; }
                submit.disabled = true;
                submit.querySelector('.btn-spinner').classList.remove('hidden');
                submit.querySelector('.btn-label').textContent = 'Создаём аккаунт…';
            });

            strength();
        })();
    </script>
@endsection
