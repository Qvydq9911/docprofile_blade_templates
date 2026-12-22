<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Document;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $companies = Company::query()
            ->select('companies.*')
            ->selectSub(
                Document::selectRaw('count(*)')->whereColumn('documents.company_id', 'companies.id'),
                'documents_count'
            )
            ->with(['documents' => function ($q) {
                $q->latest()->limit(3);
            }])
            ->orderByDesc('documents_count')
            ->orderBy('name')
            ->get();

        // Статистика системы (только для админов)
        $adminStats = null;
        if (auth()->check() && auth()->user()->role === 'admin') {
            $adminStats = [
                'users' => User::count(),
                'users_today' => User::whereDate('created_at', today())->count(),
                'companies' => Company::count(),
                'companies_today' => Company::whereDate('created_at', today())->count(),
                'documents' => Document::count(),
                'documents_today' => Document::whereDate('created_at', today())->count(),
                'downloads' => DB::table('download_logs')->count(),
                'downloads_today' => DB::table('download_logs')->whereDate('created_at', today())->count(),
            ];
        }

        return view('home', [
            'companiesCount' => Company::count(),
            'documentsCount' => Document::count(),
            'todayCount'     => Document::whereDate('created_at', today())->count(),
            'recentDocuments' => Document::with('company')->latest()->limit(6)->get(),
            'companies'      => $companies,
            'adminStats'     => $adminStats,
        ]);
    }
}
