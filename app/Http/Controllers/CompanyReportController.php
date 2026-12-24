<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\CompanyReview;
use App\Models\Document;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use PhpOffice\PhpWord\IOFactory as WordIO;
use PhpOffice\PhpWord\PhpWord;

class CompanyReportController extends Controller
{
    public function index()
    {
        $metrics = $this->getMetrics();
        $criteria = $this->getCriteria();
        $reviews = CompanyReview::with('company')->latest()->limit(12)->get();

        return view('report.companies', compact('metrics', 'criteria', 'reviews'));
    }

    public function download(Request $request)
    {
        return $request->input('format') === 'docx'
            ? $this->downloadWord()
            : $this->downloadPdf();
    }

    private function downloadPdf()
    {
        $metrics = $this->getMetrics();
        $criteria = $this->getCriteria();
        $reviews = CompanyReview::with('company')->latest()->limit(12)->get();

        $html = View::make('report.companies_pdf', compact('metrics', 'criteria', 'reviews'))->render();

        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');
        $options->set('isRemoteEnabled', false);
        $options->set('isHtml5ParserEnabled', true);
        $options->set('fontDir', base_path('vendor/dompdf/dompdf/lib/fonts'));
        $options->set('fontCache', storage_path('framework/cache/dompdf'));

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="otchet_po_kompaniyam.pdf"',
        ]);
    }

    private function downloadWord()
    {
        $metrics = $this->getMetrics();
        $criteria = $this->getCriteria();
        $reviews = CompanyReview::with('company')->latest()->limit(12)->get();

        $word = new PhpWord();
        $word->setDefaultFontName('Arial');
        $word->setDefaultFontSize(11);

        // Титульная
        $section = $word->addSection(['marginTop' => 1500]);
        $section->addText('ОТЧЁТ ПО КОМПАНИЯМ РЕЕСТРА', ['bold' => true, 'size' => 20, 'color' => '1D4ED8'], ['alignment' => 'center']);
        $section->addTextBreak(2);
        $section->addText('Система: DocProfile', ['size' => 14], ['alignment' => 'center']);
        $section->addText('Дата формирования: ' . now()->format('d.m.Y H:i'), ['size' => 11, 'color' => '64748B'], ['alignment' => 'center']);
        $section->addTextBreak(2);

        // Метрики
        $section->addText('1. СТАТИСТИКА КОМПАНИЙ', ['bold' => true, 'size' => 14, 'color' => '1D4ED8']);
        $section->addTextBreak();
        $table = $section->addTable(['borderSize' => 4, 'borderColor' => 'CBD5E1']);
        foreach ([
            'Всего компаний' => $metrics['total'],
            'С полным пакетом документов (≥5)' => $metrics['full_set_count'],
            'Без документов' => $metrics['no_docs_count'],
            'Среднее документов на компанию' => $metrics['avg_docs'],
            'Уникальных отраслей' => $metrics['unique_industries'],
            'Уникальных городов' => $metrics['unique_cities'],
            'Компаний с руководителем' => $metrics['with_director_percent'] . '%',
            'Компаний с ИНН' => $metrics['with_inn_percent'] . '%',
        ] as $label => $value) {
            $table->addRow();
            $table->addCell(5000)->addText($label);
            $table->addCell(2500)->addText((string) $value);
        }

        // Топ отраслей
        $section->addTextBreak(2);
        $section->addText('2. ТОП ОТРАСЛЕЙ', ['bold' => true, 'size' => 14, 'color' => '1D4ED8']);
        $section->addTextBreak();
        $table = $section->addTable(['borderSize' => 4, 'borderColor' => 'CBD5E1']);
        $table->addRow();
        $table->addCell(6000)->addText('Отрасль', ['bold' => true]);
        $table->addCell(2500)->addText('Компаний', ['bold' => true]);
        foreach ($metrics['top_industries'] as $ind => $cnt) {
            $table->addRow();
            $table->addCell(6000)->addText($ind);
            $table->addCell(2500)->addText((string) $cnt);
        }

        // Критерии оценки компаний
        $section->addTextBreak(2);
        $section->addText('3. КРИТЕРИИ ОЦЕНКИ КОМПАНИЙ', ['bold' => true, 'size' => 14, 'color' => '1D4ED8']);
        $section->addTextBreak();
        $table = $section->addTable(['borderSize' => 4, 'borderColor' => 'CBD5E1']);
        $table->addRow();
        $table->addCell(3000)->addText('Критерий', ['bold' => true]);
        $table->addCell(5000)->addText('Описание', ['bold' => true]);
        $table->addCell(1500)->addText('Балл', ['bold' => true]);
        foreach ($criteria as $c) {
            $table->addRow();
            $table->addCell(3000)->addText($c['name']);
            $table->addCell(5000)->addText($c['desc']);
            $table->addCell(1500)->addText((string) $c['max']);
        }
        $table->addRow();
        $table->addCell(8000)->addText('ИТОГО', ['bold' => true]);
        $table->addCell(1500)->addText((string) array_sum(array_column($criteria, 'max')), ['bold' => true]);

        // Отзывы
        $section->addTextBreak(2);
        $section->addText('4. ОЦЕНКИ КОМПАНИЙ', ['bold' => true, 'size' => 14, 'color' => '1D4ED8']);
        $section->addTextBreak();
        foreach ($reviews->take(10) as $r) {
            $section->addText(
                ($r->company?->name ?? '—') . ' — ' . $r->criteria . ' (' . str_repeat('★', $r->rating) . str_repeat('☆', 5 - $r->rating) . ')',
                ['bold' => true, 'size' => 10]
            );
            $section->addText($r->comment ?? '', ['size' => 10, 'italic' => true]);
            $section->addTextBreak();
        }

        $tmp = tempnam(sys_get_temp_dir(), 'docx');
        WordIO::createWriter($word, 'Word2007')->save($tmp);
        $data = file_get_contents($tmp);
        @unlink($tmp);

        return response($data, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'Content-Disposition' => 'attachment; filename="otchet_po_kompaniyam.docx"',
        ]);
    }

    private function getMetrics(): array
    {
        $total = Company::count();
        $totalDocs = Document::count();

        $fullSetCount = Company::whereHas('documents', fn ($q) => $q->select(DB::raw(1))->groupBy('company_id')->havingRaw('count(*) >= 5'))->count();
        $noDocsCount = Company::doesntHave('documents')->count();

        $withInn = Company::whereNotNull('inn')->where('inn', '!=', '')->count();
        $withDirector = Company::whereNotNull('director')->where('director', '!=', '')->where('director', '!=', '—')->count();
        $withCity = Company::whereNotNull('city')->where('city', '!=', '')->count();
        $withIndustry = Company::whereNotNull('industry')->where('industry', '!=', '')->count();

        $uniqueIndustries = Company::whereNotNull('industry')->where('industry', '!=', '')->distinct()->count('industry');
        $uniqueCities = Company::whereNotNull('city')->where('city', '!=', '')->distinct()->count('city');

        $topIndustries = Company::whereNotNull('industry')->where('industry', '!=', '')
            ->selectRaw('industry, count(*) as cnt')->groupBy('industry')->orderByDesc('cnt')->limit(8)->pluck('cnt', 'industry')->toArray();
        $topCities = Company::whereNotNull('city')->where('city', '!=', '')
            ->selectRaw('city, count(*) as cnt')->groupBy('city')->orderByDesc('cnt')->limit(8)->pluck('cnt', 'city')->toArray();

        $topCompanies = Company::select('companies.name', 'companies.inn', DB::raw('count(documents.id) as doc_count'))
            ->leftJoin('documents', 'companies.id', '=', 'documents.company_id')
            ->groupBy('companies.id', 'companies.name', 'companies.inn')
            ->orderByDesc('doc_count')->limit(10)->get();

        $types = [];
        foreach (Company::pluck('name') as $name) {
            if (preg_match('/ПАО/i', $name)) $types['ПАО'] = ($types['ПАО'] ?? 0) + 1;
            elseif (preg_match('/ООО/i', $name)) $types['ООО'] = ($types['ООО'] ?? 0) + 1;
            elseif (preg_match('/ЗАО/i', $name)) $types['ЗАО'] = ($types['ЗАО'] ?? 0) + 1;
            elseif (preg_match('/АО/i', $name)) $types['АО'] = ($types['АО'] ?? 0) + 1;
            else $types['Другие'] = ($types['Другие'] ?? 0) + 1;
        }

        $avgRating = round(CompanyReview::avg('rating') ?? 0, 2);
        $reviewsCount = CompanyReview::count();

        return [
            'total' => $total,
            'total_docs' => $totalDocs,
            'full_set_count' => $fullSetCount,
            'no_docs_count' => $noDocsCount,
            'avg_docs' => $total > 0 ? round($totalDocs / $total, 1) : 0,
            'with_inn_percent' => $total > 0 ? round($withInn / $total * 100) : 0,
            'with_director_percent' => $total > 0 ? round($withDirector / $total * 100) : 0,
            'with_city_percent' => $total > 0 ? round($withCity / $total * 100) : 0,
            'with_industry_percent' => $total > 0 ? round($withIndustry / $total * 100) : 0,
            'unique_industries' => $uniqueIndustries,
            'unique_cities' => $uniqueCities,
            'top_industries' => $topIndustries,
            'top_cities' => $topCities,
            'top_companies' => $topCompanies,
            'types' => $types,
            'avg_rating' => $avgRating,
            'reviews_count' => $reviewsCount,
            'comparison' => $this->getComparison(),
            'data_quality_score' => round(($withInn + $withDirector + $withCity + $withIndustry) / max(1, $total * 4) * 100),
        ];
    }

    private function getCriteria(): array
    {
        return [
            ['name' => 'Полнота реквизитов', 'max' => 25, 'desc' => 'ИНН, КПП, ОГРН, адрес указаны корректно'],
            ['name' => 'Наличие документов', 'max' => 30, 'desc' => 'В реестре есть устав, свидетельства, приказы'],
            ['name' => 'Актуальность данных', 'max' => 20, 'desc' => 'Данные обновлены в течение последнего месяца'],
            ['name' => 'Качество карточки', 'max' => 15, 'desc' => 'Заполнены город, отрасль, руководитель'],
            ['name' => 'Уникальность', 'max' => 10, 'desc' => 'Нет дубликатов по ИНН и названию'],
        ];
    }

    private function getComparison(): array
    {
        $companies = Company::withCount("documents")
            ->with(["reviews" => function($q) {
                $q->selectRaw("company_id, avg(rating) as avg_rating, count(*) as cnt")
                  ->groupBy("company_id");
            }])
            ->orderByDesc("documents_count")
            ->limit(10)
            ->get();
        
        $result = [];
        foreach ($companies as $c) {
            $cs = $c->criteriaSummary();
            $rs = $c->ratingSummary();
            
            $result[] = [
                "id" => $c->id,
                "name" => $c->name,
                "inn" => $c->inn,
                "industry" => $c->industry ?: "—",
                "city" => $c->city ?: "—",
                "type" => preg_match("/ПАО/i", $c->name) ? "ПАО" : (preg_match("/ООО/i", $c->name) ? "ООО" : (preg_match("/АО/i", $c->name) ? "АО" : "Другое")),
                "documents_count" => $c->documents_count,
                "avg_rating" => $rs["avg"],
                "reviews_count" => $rs["count"],
                "criteria_score" => $cs["total_score"],
                "has_inn" => !empty($c->inn) && $c->inn !== "—" ? "✅" : "❌",
                "has_director" => !empty($c->director) && $c->director !== "—" ? "✅" : "❌",
                "has_city" => !empty($c->city) ? "✅" : "❌",
                "has_industry" => !empty($c->industry) ? "✅" : "❌",
                "downloads" => (int) $c->documents()->sum("downloads_count"),
            ];
        }
        
        return $result;
    }

}
