<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function show(Company $company): View
    {
        $documents = $company->documents()->latest()->get();
        $criteria = $this->getCompanyCriteria($company);
        $avgRating = $company->ratingSummary();

        return view('company.show', [
            'company' => $company->load('documents'),
            'documents' => $documents,
            'criteria' => $criteria,
            'avgRating' => $avgRating,
        ]);
    }

    private function getCompanyCriteria($company)
    {
        $reviews = $company->reviews()->get();
        $criteriaNames = [
            "Полнота реквизитов",
            "Наличие документов", 
            "Актуальность данных",
            "Качество карточки",
        ];
        
        $result = [];
        foreach ($criteriaNames as $crit) {
            $critReviews = $reviews->where("criteria", $crit);
            if ($critReviews->isEmpty()) continue;
            
            $avgRating = round($critReviews->avg("rating"), 1);
            $percent = round($avgRating / 5 * 100);
            $comments = $critReviews->pluck("comment")->filter()->values()->take(2)->toArray();
            
            $result[] = [
                "name" => $crit,
                "rating" => $avgRating,
                "percent" => $percent,
                "count" => $critReviews->count(),
                "comments" => $comments,
            ];
        }
        
        $totalScore = count($result) > 0 
            ? round(array_sum(array_column($result, "percent")) / count($result))
            : 0;
        
        return [
            "criteria" => $result,
            "total_score" => $totalScore,
            "reviews_count" => $reviews->count(),
        ];
    }

}
