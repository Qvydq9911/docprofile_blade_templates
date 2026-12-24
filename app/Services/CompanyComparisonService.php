<?php

namespace App\Services;

use App\Models\Company;
use App\Models\CompanyReview;
use App\Models\Document;
use Illuminate\Pagination\LengthAwarePaginator;

class CompanyComparisonService
{
    /**
     * Топ компаний по числу документов (для главной/кабинета/отчёта).
     */
    public function top(int $limit = 10): array
    {
        $companies = Company::withCount('documents')
            ->orderByDesc('documents_count')
            ->orderBy('name')
            ->limit($limit)
            ->get();

        return $this->buildRows($companies);
    }

    /**
     * Все компании с пагинацией (для отдельной страницы).
     */
    public function all(int $perPage = 50): LengthAwarePaginator
    {
        $companies = Company::withCount('documents')
            ->orderByDesc('documents_count')
            ->orderBy('name')
            ->paginate($perPage);

        // Для каждой страницы считаем метрики
        $companies->getCollection()->transform(function ($c) {
            $cs = $c->criteriaSummary();
            return [
                'id'              => $c->id,
                'name'            => $c->name,
                'inn'             => $c->inn,
                'industry'        => $c->industry ?: '—',
                'city'            => $c->city ?: '—',
                'type'            => $this->legalType($c->name),
                'documents_count' => (int) $c->documents_count,
                'avg_rating'      => round((float) ($c->reviews()->avg('rating') ?? 0), 1),
                'reviews_count'   => (int) $c->reviews()->count(),
                'criteria_score'  => $cs['total_score'],
                'has_inn'         => !empty($c->inn) && $c->inn !== '—',
                'has_director'    => !empty($c->director) && $c->director !== '—',
                'has_city'        => !empty($c->city),
                'has_industry'    => !empty($c->industry),
                'downloads'       => (int) $c->documents()->sum('downloads_count'),
            ];
        });

        return $companies;
    }

    private function buildRows($companies): array
    {
        $ids = $companies->pluck('id')->all();

        $rating = CompanyReview::query()
            ->selectRaw('company_id, avg(rating) as avg_rating, count(*) as cnt')
            ->whereIn('company_id', $ids)
            ->groupBy('company_id')
            ->get()
            ->keyBy('company_id');

        $downloads = Document::query()
            ->selectRaw('company_id, sum(downloads_count) as dl')
            ->whereIn('company_id', $ids)
            ->groupBy('company_id')
            ->pluck('dl', 'company_id');

        $result = [];
        foreach ($companies as $c) {
            $cs = $c->criteriaSummary();
            $rv = $rating->get($c->id);

            $result[] = [
                'id'              => $c->id,
                'name'            => $c->name,
                'inn'             => $c->inn,
                'industry'        => $c->industry ?: '—',
                'city'            => $c->city ?: '—',
                'type'            => $this->legalType($c->name),
                'documents_count' => (int) $c->documents_count,
                'avg_rating'      => $rv ? round((float) $rv->avg_rating, 1) : 0,
                'reviews_count'   => $rv ? (int) $rv->cnt : 0,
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
