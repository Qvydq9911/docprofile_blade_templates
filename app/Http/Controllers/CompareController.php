<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompareController extends Controller
{
    public function index(Request $request): View
    {
        // Поддерживаем оба формата: ?ids[]=1&ids[]=2 и ?companies[]=1
        $ids = array_filter(array_map('intval', array_merge(
            (array) $request->input('ids', []),
            (array) $request->input('companies', [])
        )));
        $ids = array_slice(array_unique($ids), 0, 4);

        $comparison = [];
        if (count($ids) >= 2) {
            $companies = Company::whereIn('id', $ids)
                ->withCount('documents')
                ->withSum('documents', 'downloads_count')
                ->get();

            // Сохраняем порядок выбора
            $byId = $companies->keyBy('id');
            foreach ($ids as $id) {
                $c = $byId->get($id);
                if (!$c) continue;
                $cs = $c->criteriaSummary();
                $rs = $c->ratingSummary();
                $comparison[] = [
                    'id'              => $c->id,
                    'name'            => $c->name,
                    'inn'             => $c->inn,
                    'type'            => $this->legalType($c->name),
                    'industry'        => $c->industry ?: '—',
                    'city'            => $c->city ?: '—',
                    'director'        => $c->director ?: '—',
                    'documents_count' => (int) $c->documents_count,
                    'downloads'       => (int) ($c->documents_sum_downloads_count ?? 0),
                    'avg_rating'      => $rs['avg'],
                    'reviews_count'   => $rs['count'],
                    'criteria'        => $cs['criteria'],
                    'total_score'     => $cs['total_score'],
                ];
            }
        }

        // Стартовый список — топ-20 по документам (чтобы не грузить 288)
        $initial = Company::withCount('documents')
            ->orderByDesc('documents_count')
            ->orderBy('name')
            ->limit(20)
            ->get();

        return view('compare.index', [
            'comparison' => $comparison,
            'selectedIds' => $ids,
            'initial' => $initial,
            'initialData' => $initial->map(fn($c) => ['id'=>$c->id,'name'=>$c->name,'inn'=>$c->inn,'city'=>$c->city ?: '—','docs'=>(int)$c->documents_count])->values()->all(),
        ]);
    }

    /**
     * JSON-поиск компаний для фильтрации списка.
     */
    public function search(Request $request): JsonResponse
    {
        $q = trim((string) $request->input('q', ''));

        $query = Company::withCount('documents')->orderByDesc('documents_count');
        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('inn', 'like', "%{$q}%")
                  ->orWhere('city', 'like', "%{$q}%")
                  ->orWhere('industry', 'like', "%{$q}%");
            });
        }

        $companies = $query->limit(30)->get()->map(fn ($c) => [
            'id'       => $c->id,
            'name'     => $c->name,
            'inn'      => $c->inn,
            'city'     => $c->city ?: '—',
            'docs'     => (int) $c->documents_count,
            'type'     => $this->legalType($c->name),
        ]);

        return response()->json($companies);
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
