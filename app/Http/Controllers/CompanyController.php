<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function show(Company $company): View
    {
        return view('company.show', [
            'company' => $company->load('documents'),
        ]);
    }
}
