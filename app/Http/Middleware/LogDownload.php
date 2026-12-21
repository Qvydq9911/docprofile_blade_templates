<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LogDownload
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if ($response->getStatusCode() === 200 && $request->user() && $request->route('document')) {
            DB::table('download_logs')->insert([
                'document_id' => $request->route('document')->id ?? $request->route('document'),
                'user_id'     => $request->user()->id,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }

        return $response;
    }
}
