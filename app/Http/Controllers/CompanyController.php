<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function show(Company $company): View
    {
        $company->loadCount('documents');
        $documents = $company->documents()->latest()->paginate(20);

        return view('documents.show', [
            'company' => $company,
            'documents' => $documents,
            'documentsCount' => $company->documents_count,
        ]);
    }
}
