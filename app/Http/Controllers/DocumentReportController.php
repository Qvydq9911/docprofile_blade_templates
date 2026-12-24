<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Document;
use App\Support\FileFormat;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use PhpOffice\PhpWord\IOFactory as WordIO;
use PhpOffice\PhpWord\PhpWord;

class DocumentReportController extends Controller
{
    public function index()
    {
        return view('report.documents', [
            'metrics' => $this->getMetrics(),
            'criteria' => $this->getCriteria(),
        ]);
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

        $html = View::make('report.documents_pdf', compact('metrics', 'criteria'))->render();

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
            'Content-Disposition' => 'attachment; filename="otchet_po_dokumentam.pdf"',
        ]);
    }

    private function downloadWord()
    {
        $m = $this->getMetrics();
        $criteria = $this->getCriteria();

        $word = new PhpWord();
        $word->setDefaultFontName('Arial');
        $word->setDefaultFontSize(11);

        $section = $word->addSection(['marginTop' => 1500]);
        $section->addText('ОТЧЁТ ПО ДОКУМЕНТАМ РЕЕСТРА', ['bold' => true, 'size' => 20, 'color' => '1D4ED8'], ['alignment' => 'center']);
        $section->addTextBreak(2);
        $section->addText('Система: DocProfile', ['size' => 14], ['alignment' => 'center']);
        $section->addText('Дата: ' . now()->format('d.m.Y H:i'), ['size' => 11, 'color' => '64748B'], ['alignment' => 'center']);
        $section->addTextBreak(2);

        $section->addText('1. СТАТИСТИКА ДОКУМЕНТОВ', ['bold' => true, 'size' => 14, 'color' => '1D4ED8']);
        $section->addTextBreak();
        $table = $section->addTable(['borderSize' => 4, 'borderColor' => 'CBD5E1']);
        foreach ([
            'Всего документов' => $m['total'],
            'Уникальных заголовков' => $m['unique_titles'],
            'Дубликатов заголовков' => $m['duplicate_titles'],
            'Средний размер' => $m['avg_size_kb'] . ' КБ',
            'Всего скачиваний' => $m['total_downloads'],
            'Документов со скачиваниями' => $m['downloaded_count'],
            'Покрытие компаний' => $m['coverage_percent'] . '%',
            'Качество файлов' => $m['file_quality_percent'] . '%',
        ] as $label => $value) {
            $table->addRow();
            $table->addCell(5500)->addText($label);
            $table->addCell(3000)->addText((string) $value);
        }

        $section->addTextBreak(2);
        $section->addText('2. РАСПРЕДЕЛЕНИЕ ПО ФОРМАТАМ', ['bold' => true, 'size' => 14, 'color' => '1D4ED8']);
        $section->addTextBreak();
        $table = $section->addTable(['borderSize' => 4, 'borderColor' => 'CBD5E1']);
        $table->addRow();
        $table->addCell(3000)->addText('Формат', ['bold' => true]);
        $table->addCell(2500)->addText('Кол-во', ['bold' => true]);
        $table->addCell(2500)->addText('Доля', ['bold' => true]);
        foreach ($m['by_format'] as $ext => $cnt) {
            $table->addRow();
            $table->addCell(3000)->addText(FileFormat::map($ext)['label']);
            $table->addCell(2500)->addText((string) $cnt);
            $table->addCell(2500)->addText(round($cnt / max(1, $m['total']) * 100) . '%');
        }

        $section->addTextBreak(2);
        $section->addText('3. КРИТЕРИИ ОЦЕНКИ ДОКУМЕНТОВ', ['bold' => true, 'size' => 14, 'color' => '1D4ED8']);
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

        $section->addTextBreak(2);
        $section->addText('4. ТОП-10 СКАЧИВАЕМЫХ', ['bold' => true, 'size' => 14, 'color' => '1D4ED8']);
        $section->addTextBreak();
        $table = $section->addTable(['borderSize' => 4, 'borderColor' => 'CBD5E1']);
        $table->addRow();
        $table->addCell(5000)->addText('Документ', ['bold' => true]);
        $table->addCell(2500)->addText('Компания', ['bold' => true]);
        $table->addCell(2000)->addText('Скачиваний', ['bold' => true]);
        foreach ($m['top_downloaded'] as $d) {
            $table->addRow();
            $table->addCell(5000)->addText($d->title);
            $table->addCell(2500)->addText($d->company?->name ?? '—');
            $table->addCell(2000)->addText((string) $d->downloads_count);
        }

        $section->addTextBreak(2);
        $section->addText('5. ВЫВОДЫ', ['bold' => true, 'size' => 14, 'color' => '1D4ED8']);
        $section->addTextBreak();
        $section->addText(
            "В реестре {$m['total']} документов, из них {$m['unique_titles']} уникальных по заголовку. " .
            "Суммарный объём {$m['total_size_mb']} МБ, средний файл {$m['avg_size_kb']} КБ. " .
            "Документы скачаны {$m['total_downloads']} раз, {$m['downloaded_count']} документов имели хотя бы одно скачивание. " .
            "Покрытие компаний документами — {$m['coverage_percent']}%.",
            ['size' => 11]
        );

        $tmp = tempnam(sys_get_temp_dir(), 'docx');
        WordIO::createWriter($word, 'Word2007')->save($tmp);
        $data = file_get_contents($tmp);
        @unlink($tmp);

        return response($data, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'Content-Disposition' => 'attachment; filename="otchet_po_dokumentam.docx"',
        ]);
    }

    private function getMetrics(): array
    {
        $total = Document::count();

        // Форматы
        $byFormat = Document::selectRaw('extension, count(*) as cnt')
            ->groupBy('extension')->orderByDesc('cnt')->pluck('cnt', 'extension')->toArray();

        // Категории и типы
        $byCategory = Document::whereNotNull('category')->where('category', '!=', '')
            ->selectRaw('category, count(*) as cnt')->groupBy('category')->orderByDesc('cnt')->pluck('cnt', 'category')->toArray();
        $byType = Document::whereNotNull('type')->where('type', '!=', '')
            ->selectRaw('type, count(*) as cnt')->groupBy('type')->orderByDesc('cnt')->pluck('cnt', 'type')->toArray();

        // Размеры
        $avgSizeKb = $total > 0 ? round((Document::avg('file_size') ?? 0) / 1024, 1) : 0;
        $maxSizeKb = $total > 0 ? round((Document::max('file_size') ?? 0) / 1024, 1) : 0;
        $minSizeKb = $total > 0 ? round((Document::min('file_size') ?? 0) / 1024, 1) : 0;
        $totalSizeMb = $total > 0 ? round((Document::sum('file_size') ?? 0) / 1024 / 1024, 2) : 0;

        // Уникальность заголовков
        $uniqueTitles = Document::distinct()->count('title');
        $duplicateTitles = $total - $uniqueTitles;
        $dupGroups = Document::selectRaw('title, count(*) as cnt')->groupBy('title')->havingRaw('count(*) > 1')->count();

        // Скачивания (из колонки downloads_count — надёжнее чем download_logs)
        $totalDownloads = (int) Document::sum('downloads_count');
        $downloadedCount = Document::where('downloads_count', '>', 0)->count();
        $avgDownloads = $total > 0 ? round($totalDownloads / $total, 2) : 0;
        $downloadedPercent = $total > 0 ? round($downloadedCount / $total * 100) : 0;

        // Топ скачиваемых
        $topDownloaded = Document::with('company')->where('downloads_count', '>', 0)
            ->orderByDesc('downloads_count')->limit(10)->get();
        // Если скачиваний нет — заполним нулями чтобы таблица не была пустой
        if ($topDownloaded->isEmpty()) {
            $topDownloaded = Document::with('company')->latest()->limit(10)->get();
        }

        // Топ по размеру
        $biggest = Document::orderByDesc('file_size')->limit(5)->get();

        // Покрытие компаний
        $companiesWithDocs = Document::distinct()->count('company_id');
        $totalCompanies = Company::count();
        $coveragePercent = $totalCompanies > 0 ? round($companiesWithDocs / $totalCompanies * 100) : 0;
        $companiesNoDocs = $totalCompanies - $companiesWithDocs;

        // Качество файлов (существование на диске)
        $filesExist = 0;
        foreach (Document::select('id', 'file_path')->cursor() as $d) {
            if ($d->file_path && Storage::disk('public')->exists($d->file_path)) $filesExist++;
        }
        $fileQualityPercent = $total > 0 ? round($filesExist / $total * 100) : 0;

        // Полнота контента
        $withContent = Document::whereNotNull('content')->where('content', '!=', '')->count();
        $withNumber = Document::whereNotNull('number')->where('number', '!=', '')->where('number', '!=', 'б/н')->count();
        $withDate = Document::whereNotNull('document_date')->count();
        $withCategory = Document::whereNotNull('category')->where('category', '!=', '')->count();
        $completenessPercent = $total > 0 ? round(($withContent + $withNumber + $withDate + $withCategory) / ($total * 4) * 100) : 0;

        // Свежесть по месяцам
        $byMonth = Document::selectRaw('strftime("%Y-%m", created_at) as m, count(*) as cnt')
            ->groupBy('m')->orderByDesc('m')->limit(6)->pluck('cnt', 'm')->toArray();

        // Средний возраст
        $avgAgeDays = $total > 0 ? round(now()->diffInDays(\Carbon\Carbon::parse(Document::avg('created_at')), false)) : 0;

        return [
            'total' => $total,
            'by_format' => $byFormat,
            'by_category' => $byCategory,
            'by_type' => $byType,
            'avg_size_kb' => $avgSizeKb,
            'max_size_kb' => $maxSizeKb,
            'min_size_kb' => $minSizeKb,
            'total_size_mb' => $totalSizeMb,
            'unique_titles' => $uniqueTitles,
            'duplicate_titles' => $duplicateTitles,
            'dup_groups' => $dupGroups,
            'total_downloads' => $totalDownloads,
            'downloaded_count' => $downloadedCount,
            'avg_downloads' => $avgDownloads,
            'downloaded_percent' => $downloadedPercent,
            'top_downloaded' => $topDownloaded,
            'biggest' => $biggest,
            'companies_with_docs' => $companiesWithDocs,
            'total_companies' => $totalCompanies,
            'coverage_percent' => $coveragePercent,
            'companies_no_docs' => $companiesNoDocs,
            'files_exist' => $filesExist,
            'file_quality_percent' => $fileQualityPercent,
            'with_content' => $withContent,
            'with_number' => $withNumber,
            'with_date' => $withDate,
            'with_category' => $withCategory,
            'completeness_percent' => $completenessPercent,
            'by_month' => $byMonth,
            'avg_age_days' => $avgAgeDays,
        ];
    }

    private function getCriteria(): array
    {
        return [
            ['name' => 'Формат файла', 'max' => 20, 'desc' => 'Файл в корректном формате (PDF/DOCX/XLSX)'],
            ['name' => 'Метаданные', 'max' => 20, 'desc' => 'Заполнены номер, дата, категория'],
            ['name' => 'Контент', 'max' => 20, 'desc' => 'Есть текстовое содержимое для предпросмотра'],
            ['name' => 'Связь с компанией', 'max' => 20, 'desc' => 'Документ привязан к существующей компании'],
            ['name' => 'Востребованность', 'max' => 20, 'desc' => 'Документ скачивали хотя бы раз'],
        ];
    }
}
