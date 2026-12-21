<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'privacy'  => ['accepted'],
        ], [
            'name.required'      => 'Укажите имя или название организации.',
            'email.required'     => 'Введите электронную почту.',
            'email.email'        => 'Некорректный формат почты — пример: name@example.com.',
            'email.unique'       => 'Эта почта уже зарегистрирована. Войдите или восстановите пароль.',
            'password.required'  => 'Придумайте пароль.',
            'password.min'       => 'Пароль должен быть не короче 8 символов.',
            'password.confirmed' => 'Пароли не совпадают — повторите ещё раз.',
            'privacy.accepted'   => 'Нужно согласие с политикой обработки персональных данных.',
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/')->with('success', 'Аккаунт создан — добро пожаловать в DocProfile!');
    }
}
