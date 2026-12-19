<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $query = $request->input('q', '');

        $companies = Company::where('name', 'like', "%{$query}%")->limit(10)->get();
        $documents = Document::where('title', 'like', "%{$query}%")->with('company')->limit(10)->get();

        return view('search', [
            'query' => $query,
            'companies' => $companies,
            'documents' => $documents,
        ]);
    }
}
