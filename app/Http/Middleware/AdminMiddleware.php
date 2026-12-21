<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            return redirect()->route('login')->with('error', 'Войдите в систему.');
        }

        if ($request->user()->role !== 'admin') {
            abort(403, 'Доступ запрещён. Требуются права администратора.');
        }

        if (! empty($request->user()->is_blocked)) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')->with('error', 'Аккаунт заблокирован.');
        }

        return $next($request);
    }
}
