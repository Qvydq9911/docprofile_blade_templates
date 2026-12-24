<?php

namespace App\Http\Controllers;

use App\Services\CompanyComparisonService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompanyComparisonController extends Controller
{
    public function __construct(private CompanyComparisonService $service)
    {
    }

    public function index(Request $request): View
    {
        $perPage = $request->input('per_page', 50);
        $companies = $this->service->all($perPage);

        return view('report.comparison_all', [
            'companies' => $companies,
            'total' => $companies->total(),
        ]);
    }
}
