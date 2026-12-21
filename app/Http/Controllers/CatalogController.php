<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function companies(Request $request): View
    {
        $q    = trim((string) $request->input('q', ''));
        $sort = (string) $request->input('sort', 'new');

        $companies = Company::query()
            ->select('companies.*')
            ->selectSub(
                Document::selectRaw('count(*)')->whereColumn('documents.company_id', 'companies.id'),
                'documents_count'
            )
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%{$q}%")->orWhere('inn', 'like', "%{$q}%");
                });
            })
            ->when($sort === 'name', fn ($query) => $query->orderBy('name'))
            ->when($sort === 'docs', fn ($query) => $query->orderByDesc('documents_count'))
            ->when(! in_array($sort, ['name', 'docs'], true), fn ($query) => $query->orderByDesc('companies.id'))
            ->paginate(12)
            ->withQueryString();

        return view('companies', [
            'companies' => $companies,
            'q'         => $q,
            'sort'      => $sort,
            'total'     => Company::count(),
        ]);
    }

    public function documents(Request $request): View
    {
        $q    = trim((string) $request->input('q', ''));
        $type = (string) $request->input('type', '');
        $sort = (string) $request->input('sort', 'new');

        $documents = Document::query()->with('company')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('title', 'like', "%{$q}%")
                        ->orWhere('number', 'like', "%{$q}%")
                        ->orWhereHas('company', fn ($c) => $c->where('name', 'like', "%{$q}%")->orWhere('inn', 'like', "%{$q}%"));
                });
            })
            ->when($type !== '', fn ($query) => $query->where('type', $type))
            ->when($sort === 'title', fn ($query) => $query->orderBy('title'))
            ->when($sort === 'old', fn ($query) => $query->orderBy('created_at'))
            ->when(! in_array($sort, ['title', 'old'], true), fn ($query) => $query->latest())
            ->paginate(12)
            ->withQueryString();

        return view('documents', [
            'documents' => $documents,
            'q'         => $q,
            'type'      => $type,
            'sort'      => $sort,
            'total'     => Document::count(),
        ]);
    }
}
