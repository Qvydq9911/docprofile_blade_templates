<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Document;
use App\Models\CompanyReview;
use Illuminate\Support\Facades\DB;

class CompanyComparisonService
{
    /**
     * Топ компаний по числу документов с метриками сравнения.
     *
     * @return array<int, array<string, mixed>>
     */
    public function top(int $limit = 10): array
    {
        $companies = Company::withCount('documents')
            ->leftJoinSub(
                CompanyReview::query()
                    ->selectRaw('company_id, avg(rating) as avg_rating, count(*) as reviews_count')
                    ->groupBy('company_id'),
                'rv',
                'companies.id',
                '=',
                'rv.company_id'
            )
            ->orderByDesc('documents_count')
            ->orderBy('companies.name')
            ->limit($limit)
            ->get([
                'companies.*',
                'documents_count',
                'rv.avg_rating',
                'rv.reviews_count',
            ]);

        // Сумма скачиваний одним запросом (без N+1)
        $ids = $companies->pluck('id')->all();
        $downloads = Document::query()
            ->selectRaw('company_id, sum(downloads_count) as dl')
            ->whereIn('company_id', $ids)
            ->groupBy('company_id')
            ->pluck('dl', 'company_id');

        $result = [];
        foreach ($companies as $c) {
            $cs = $c->criteriaSummary();
            $result[] = [
                'id'              => $c->id,
                'name'            => $c->name,
                'inn'             => $c->inn,
                'industry'        => $c->industry ?: '—',
                'city'            => $c->city ?: '—',
                'type'            => $this->legalType($c->name),
                'documents_count' => (int) $c->documents_count,
                'avg_rating'      => round((float) ($c->avg_rating ?? 0), 1),
                'reviews_count'   => (int) ($c->reviews_count ?? 0),
                'criteria_score'  => $cs['total_score'],
                'has_inn'         => !empty($c->inn) && $c->inn !== '—',
                'has_director'    => !empty($c->director) && $c->director !== '—',
                'has_city'        => !empty($c->city),
                'has_industry'    => !empty($c->industry),
                'downloads'       => (int) ($downloads[$c->id] ?? 0),
            ];
        }

        return $result;
    }

    private function legalType(string $name): string
    {
        if (preg_match('/ПАО/i', $name)) return 'ПАО';
        if (preg_match('/ЗАО/i', $name)) return 'ЗАО';
        if (preg_match('/ООО/i', $name)) return 'ООО';
        if (preg_match('/АО/i',   $name)) return 'АО';
        return 'Другое';
    }
}
