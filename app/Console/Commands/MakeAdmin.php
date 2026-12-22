<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class MakeAdmin extends Command
{
    protected $signature = 'make:admin {email?} {--name=Администратор} {--password=} {--show}';
    protected $description = 'Создать пользователя с ролью администратора';

    public function handle(): int
    {
        $email = $this->argument('email') ?? $this->ask('Email администратора');
        $name  = $this->option('name') ?: $this->ask('Имя', 'Администратор');
        $pass  = $this->option('password') ?: $this->secret('Пароль (минимум 8 символов)');

        if (strlen($pass) < 8) {
            $this->error('Пароль должен быть не короче 8 символов.');
            return 1;
        }

        $user = User::where('email', $email)->first();

        if ($user) {
            $this->warn('Пользователь уже существует — назначаем роль admin.');
            $user->update(['role' => 'admin', 'is_blocked' => false]);
        } else {
            $user = User::create([
                'name'     => $name,
                'email'    => $email,
                'password' => Hash::make($pass),
                'role'     => 'admin',
            ]);
            $this->info('Создан новый администратор.');
        }

        $this->info("Email: {$user->email}");
        $this->info("Имя:   {$user->name}");
        if ($this->option('show')) {
            $this->warn("Пароль: {$pass}");
        }

        return 0;
    }
}
