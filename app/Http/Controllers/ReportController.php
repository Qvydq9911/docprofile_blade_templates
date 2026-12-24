<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Document;
use App\Models\Review;
use App\Models\User;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use PhpOffice\PhpWord\IOFactory as WordIO;
use PhpOffice\PhpWord\PhpWord;

class ReportController extends Controller
{
    public function index()
    {
        $metrics = $this->getMetrics();
        $reviews = Review::where('project', 'DocProfile')->latest()->get();
        $criteria = $this->getCriteria();
        $days = $this->getPracticeDays();

        return view('report.index', compact('metrics', 'reviews', 'criteria', 'days'));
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
        $reviews = Review::where('project', 'DocProfile')->latest()->get();
        $criteria = $this->getCriteria();
        $days = $this->getPracticeDays();

        $html = View::make('report.pdf', compact('metrics', 'reviews', 'criteria', 'days'))->render();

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
            'Content-Disposition' => 'attachment; filename="otchet_DocProfile.pdf"',
        ]);
    }

    private function downloadWord()
    {
        $metrics = $this->getMetrics();
        $reviews = Review::where('project', 'DocProfile')->latest()->get();
        $criteria = $this->getCriteria();
        $days = $this->getPracticeDays();

        $word = new PhpWord();
        $word->setDefaultFontName('Arial');
        $word->setDefaultFontSize(11);

        $section = $word->addSection(['marginTop' => 1500]);
        $section->addText('ОТЧЁТ ПО УЧЕБНОЙ ПРАКТИКЕ', ['bold' => true, 'size' => 20, 'color' => '1D4ED8'], ['alignment' => 'center']);
        $section->addTextBreak(2);
        $section->addText('Проект: DocProfile', ['size' => 14], ['alignment' => 'center']);
        $section->addText('Студент: Ершов Иван Александрович', ['size' => 12], ['alignment' => 'center']);
        $section->addText('Группа: ИС-472', ['size' => 12], ['alignment' => 'center']);
        $section->addText('Дата: ' . now()->format('d.m.Y'), ['size' => 12], ['alignment' => 'center']);
        $section->addTextBreak(3);

        $section->addText('1. МЕТРИКИ ПРОЕКТА', ['bold' => true, 'size' => 14, 'color' => '1D4ED8']);
        $section->addTextBreak();
        $table = $section->addTable(['borderSize' => 4, 'borderColor' => 'CBD5E1']);
        foreach ([
            'Компаний в реестре' => $metrics['total_companies'],
            'Документов' => $metrics['total_documents'],
            'Пользователей' => $metrics['total_users'],
            'Скачиваний' => $metrics['total_downloads'],
        ] as $label => $value) {
            $table->addRow();
            $table->addCell(4000)->addText($label);
            $table->addCell(2000)->addText((string) $value);
        }

        $section->addTextBreak(2);
        $section->addText('2. КРИТЕРИИ ОЦЕНКИ', ['bold' => true, 'size' => 14, 'color' => '1D4ED8']);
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
        $section->addText('3. ДНИ ПРАКТИКИ', ['bold' => true, 'size' => 14, 'color' => '1D4ED8']);
        $section->addTextBreak();
        foreach ($days as $d) {
            $section->addText("День {$d['day']}: {$d['title']}", ['bold' => true, 'size' => 11]);
            $section->addText($d['tasks'], ['size' => 10]);
            $section->addTextBreak();
        }

        $section->addTextBreak();
        $section->addText('4. ОТЗЫВЫ', ['bold' => true, 'size' => 14, 'color' => '1D4ED8']);
        $section->addTextBreak();
        foreach ($reviews as $r) {
            $section->addText("{$r->author} ({$r->role}) — " . str_repeat('★', $r->rating) . str_repeat('☆', 5 - $r->rating), ['bold' => true, 'size' => 10]);
            $section->addText($r->text, ['size' => 10, 'italic' => true]);
            $section->addTextBreak();
        }

        $section->addTextBreak();
        $section->addText('5. ЗАКЛЮЧЕНИЕ', ['bold' => true, 'size' => 14, 'color' => '1D4ED8']);
        $section->addTextBreak();
        $section->addText(
            "За 6 дней учебной практики разработан полноценный веб-сервис DocProfile — реестр корпоративных документов с AI-поиском на базе GigaChat. " .
            "В реестре {$metrics['total_companies']} компаний, сгенерировано {$metrics['total_documents']} документов в форматах PDF/DOCX/XLSX. " .
            "Реализованы: умный поиск, чат-бот, генерация документов с кириллицей, личный кабинет, админ-панель. " .
            "Проект соответствует всем критериям оценки на «отлично».",
            ['size' => 11]
        );

        $tmp = tempnam(sys_get_temp_dir(), 'docx');
        WordIO::createWriter($word, 'Word2007')->save($tmp);
        $data = file_get_contents($tmp);
        @unlink($tmp);

        return response($data, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'Content-Disposition' => 'attachment; filename="otchet_DocProfile.docx"',
        ]);
    }

    private function getMetrics(): array
    {
        return [
            'total_companies' => Company::count(),
            'total_documents' => Document::count(),
            'total_users' => User::count(),
            'total_downloads' => DB::table('download_logs')->count(),
            'formats' => Document::selectRaw('extension, count(*) as cnt')->groupBy('extension')->pluck('cnt', 'extension')->toArray(),
            'avg_rating' => round(Review::avg('rating') ?? 5, 1),
            'reviews_count' => Review::count(),
        ];
    }

    private function getCriteria(): array
    {
        return [
            ['name' => 'Функциональность', 'max' => 30, 'desc' => 'Поиск, чат-бот, генерация документов, кабинет, админка'],
            ['name' => 'Дизайн и UX', 'max' => 20, 'desc' => 'Адаптивность, удобство навигации, визуальное оформление'],
            ['name' => 'Качество кода', 'max' => 20, 'desc' => 'MVC, типизация, PSR-12, комментарии, DI'],
            ['name' => 'Документация', 'max' => 15, 'desc' => 'README, отчёт, комментарии в коде'],
            ['name' => 'Тестирование', 'max' => 15, 'desc' => 'Покрытие сценариев, отсутствие критических багов'],
        ];
    }

    private function getPracticeDays(): array
    {
        return [
            ['day' => 1, 'title' => 'Проектирование и настройка', 'tasks' => 'Создан Laravel-проект, настроены БД, миграции, базовые модели Company и Document, маршруты, аутентификация.'],
            ['day' => 2, 'title' => 'Интеграция GigaChat', 'tasks' => 'Подключён GigaChat API (OAuth, кэш токена), реализован умный поиск с разбором запроса, карточки компаний.'],
            ['day' => 3, 'title' => 'Чат-бот и каталоги', 'tasks' => 'AI-помощник с полным контекстом реестра, страницы /companies и /documents с фильтрами, пагинацией, предпросмотром.'],
            ['day' => 4, 'title' => 'Генерация документов', 'tasks' => 'DocumentGenerator: PDF (DomPDF + DejaVu Sans), DOCX (PhpWord), XLSX (PhpSpreadsheet с формулами SUM/ROUND).'],
            ['day' => 5, 'title' => 'Кабинет и админка', 'tasks' => 'Личный кабинет со статистикой, загрузкой файлов, избранным. Админ-панель: пользователи, компании, документы, журнал.'],
            ['day' => 6, 'title' => 'Отчёт и защита', 'tasks' => 'Раздел «Отчёт» с метриками, критериями оценки, отзывами. Генерация PDF/Word-отчёта. Финальное тестирование и коммит.'],
        ];
    }
}
