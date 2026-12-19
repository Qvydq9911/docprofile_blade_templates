<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home', [
            'companiesCount' => Company::count(),
            'documentsCount' => Document::count(),
            'todayCount' => Document::whereDate('created_at', today())->count(),
            'latestDocuments' => Document::with('company')->latest()->limit(10)->get(),
        ]);
    }
}
