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
        $q = trim((string) $request->input('q', ''));
        $searchIn = (array) $request->input('in', ['company', 'number', 'inn']);
        $category = $request->input('type');
        $extensions = array_filter((array) $request->input('ext', []));

        $companiesQuery = Company::query()->withCount('documents');

        if ($q !== '') {
            $companiesQuery->where(function ($query) use ($q, $searchIn) {
                if (in_array('company', $searchIn, true)) {
                    $query->orWhere('name', 'like', "%{$q}%")
                        ->orWhere('full_name', 'like', "%{$q}%");
                }
                if (in_array('inn', $searchIn, true)) {
                    $query->orWhere('inn', 'like', "%{$q}%")
                        ->orWhere('ogrn', 'like', "%{$q}%");
                }
                if (in_array('number', $searchIn, true)) {
                    $query->orWhereHas('documents', function ($docQ) use ($q) {
                        $docQ->where('number', 'like', "%{$q}%")
                            ->orWhere('title', 'like', "%{$q}%");
                    });
                }
            });
        }

        $documentsQuery = Document::query()->with('company');

        if ($q !== '') {
            $documentsQuery->where(function ($query) use ($q, $searchIn) {
                if (in_array('number', $searchIn, true)) {
                    $query->orWhere('number', 'like', "%{$q}%")
                        ->orWhere('title', 'like', "%{$q}%");
                }
                if (in_array('company', $searchIn, true) || in_array('inn', $searchIn, true)) {
                    $query->orWhereHas('company', function ($compQ) use ($q, $searchIn) {
                        if (in_array('company', $searchIn, true)) {
                            $compQ->where('name', 'like', "%{$q}%");
                        }
                        if (in_array('inn', $searchIn, true)) {
                            $compQ->orWhere('inn', 'like', "%{$q}%")
                                ->orWhere('ogrn', 'like', "%{$q}%");
                        }
                    });
                }
            });
        }

        if (!empty($category)) {
            $documentsQuery->where('category', $category);
        }

        if (!empty($extensions)) {
            $documentsQuery->whereIn('extension', array_map('strtolower', $extensions));
        }

        return view('search', [
            'companies' => $companiesQuery->latest()->paginate(10)->withQueryString(),
            'documents' => $documentsQuery->latest()->paginate(15)->withQueryString(),
        ]);
    }
}
