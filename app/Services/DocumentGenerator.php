<?php

namespace App\Services;

use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory as SheetIO;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpWord\IOFactory as WordIO;
use PhpOffice\PhpWord\PhpWord;
use RuntimeException;

class DocumentGenerator
{
    public const MIME = [
        'pdf'  => 'application/pdf',
        'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'txt'  => 'text/plain; charset=UTF-8',
    ];

    public function generate(array $company, array $doc, string $body, string $format = 'auto'): array
    {
        $format = $this->resolveFormat($format, $doc);
        $chain  = array_values(array_unique([$format, 'docx', 'txt']));

        foreach ($chain as $fmt) {
            try {
                $binary = match ($fmt) {
                    'pdf'  => $this->pdf($company, $doc, $body),
                    'docx' => $this->docx($company, $doc, $body),
                    'xlsx' => $this->xlsx($company, $doc, $body),
                    default => $this->txt($company, $doc, $body),
                };

                $path = 'documents/ai/' . Str::uuid() . '.' . $fmt;
                Storage::disk('public')->put($path, $binary);

                return [
                    'path'    => $path,
                    'ext'     => $fmt,
                    'mime'    => self::MIME[$fmt],
                    'size'    => strlen($binary),
                    'content' => $body,
                ];
            } catch (\Throwable $e) {
                report($e);
                continue;
            }
        }

        throw new RuntimeException('Не удалось сформировать файл документа.');
    }

    private function resolveFormat(string $format, array $doc): string
    {
        if (in_array($format, ['pdf', 'docx', 'xlsx', 'txt'], true)) return $format;

        $t = mb_strtolower(($doc['title'] ?? '') . ' ' . ($doc['type'] ?? ''));
        if (str_contains($t, 'счет') || str_contains($t, 'счёт') || str_contains($t, 'смет') || str_contains($t, 'реестр') || str_contains($t, 'invoice')) return 'xlsx';
        if (str_contains($t, 'договор') || str_contains($t, 'акт') || str_contains($t, 'contract')) return 'docx';
        return 'pdf';
    }

    private function paragraphs(string $body): array
    {
        $parts = preg_split('/\n{2,}/u', trim($body)) ?: [];
        if (count($parts) < 2) $parts = preg_split('/\n/u', trim($body)) ?: [];
        return array_values(array_filter(array_map('trim', $parts)));
    }

    private function meta(array $company, array $doc): array
    {
        return [
            'Организация'   => $company['name'] ?? '—',
            'ИНН'           => $company['inn'] ?? '—',
            'Документ'      => $doc['title'] ?? 'Документ',
            'Номер'         => ($doc['number'] ?? '') ?: 'б/н',
            'Дата'          => ($doc['date'] ?? '') ?: now()->format('Y-m-d'),
        ];
    }

    private function pdf(array $company, array $doc, string $body): string
    {
        $e = fn ($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
        $rows = '';
        foreach ($this->meta($company, $doc) as $k => $v) {
            $rows .= '<tr><td class="k">' . $e($k) . '</td><td>' . $e($v) . '</td></tr>';
        }
        $paras = '';
        foreach ($this->paragraphs($body) as $p) {
            $paras .= '<p>' . nl2br($e($p)) . '</p>';
        }

        $html = '<html><head><meta charset="utf-8"><style>
            body { font-family: "DejaVu Sans", sans-serif; font-size: 11px; color: #111827; }
            .head { border-bottom: 2px solid #1d4ed8; padding-bottom: 8px; margin-bottom: 14px; }
            .org { font-size: 14px; font-weight: bold; color: #1d4ed8; }
            .sub { font-size: 9px; color: #64748b; }
            table.meta { width: 100%; border-collapse: collapse; margin: 10px 0 16px; }
            table.meta td { border: 1px solid #cbd5e1; padding: 5px 8px; font-size: 10px; }
            table.meta td.k { background: #eff6ff; color: #1e3a8a; width: 32%; font-weight: bold; }
            h1 { font-size: 15px; text-align: center; margin: 12px 0 4px; }
            .num { text-align: center; color: #475569; font-size: 10px; margin-bottom: 14px; }
            p { margin: 0 0 8px; line-height: 1.55; text-align: justify; }
            .stamp { margin-top: 24px; border: 1px dashed #94a3b8; padding: 8px; font-size: 9px; color: #64748b; }
            .sign { margin-top: 28px; font-size: 10px; }
        </style></head><body>'
            . '<div class="head"><div class="org">' . $e($company['name'] ?? '') . '</div>'
            . '<div class="sub">Реестр корпоративных документов DocProfile · ИНН ' . $e($company['inn'] ?? '') . '</div></div>'
            . '<h1>' . $e($doc['title'] ?? 'Документ') . '</h1>'
            . '<div class="num">№ ' . $e(($doc['number'] ?? '') ?: 'б/н') . ' от ' . $e(($doc['date'] ?? '') ?: now()->format('d.m.Y')) . '</div>'
            . '<table class="meta">' . $rows . '</table>'
            . $paras
            . '<div class="sign">Руководитель ______________ / ' . $e($company['director'] ?? '') . ' &nbsp;&nbsp;&nbsp; М.П.</div>'
            . '<div class="stamp">УЧЕБНЫЙ ОБРАЗЕЦ. Сформировано автоматически (GigaChat + DocProfile). Не является юридически значимым документом.</div>'
            . '</body></html>';

        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');
        $options->set('isRemoteEnabled', false);
        $options->set('isHtml5ParserEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $dompdf->output();
    }

    private function docx(array $company, array $doc, string $body): string
    {
        $word = new PhpWord();
        $word->setDefaultFontName('Arial');
        $word->setDefaultFontSize(11);

        $section = $word->addSection(['marginTop' => 600, 'marginBottom' => 600, 'marginLeft' => 800, 'marginRight' => 600]);
        $section->addText($company['name'] ?? '', ['bold' => true, 'size' => 14, 'color' => '1D4ED8']);
        $section->addText('Реестр корпоративных документов DocProfile · ИНН ' . ($company['inn'] ?? '—'), ['size' => 9, 'color' => '64748B']);
        $section->addTextBreak(1);
        $section->addText($doc['title'] ?? 'Документ', ['bold' => true, 'size' => 14], ['alignment' => 'center']);
        $section->addText('№ ' . (($doc['number'] ?? '') ?: 'б/н') . ' от ' . (($doc['date'] ?? '') ?: now()->format('d.m.Y')), ['size' => 10, 'color' => '475569'], ['alignment' => 'center']);
        $section->addTextBreak(1);

        $table = $section->addTable(['borderSize' => 4, 'borderColor' => 'CBD5E1', 'cellMargin' => 60]);
        foreach ($this->meta($company, $doc) as $k => $v) {
            $table->addRow();
            $table->addCell(3000, ['bgColor' => 'EFF6FF'])->addText($k, ['bold' => true, 'size' => 10, 'color' => '1E3A8A']);
            $table->addCell(6000)->addText((string) $v, ['size' => 10]);
        }
        $section->addTextBreak(1);

        foreach ($this->paragraphs($body) as $p) {
            $section->addText($p, ['size' => 11], ['alignment' => 'both', 'spaceAfter' => 120]);
        }

        $section->addTextBreak(2);
        $section->addText('Руководитель ______________ / ' . ($company['director'] ?? '') . '   М.П.', ['size' => 10]);
        $section->addTextBreak(1);
        $section->addText('УЧЕБНЫЙ ОБРАЗЕЦ. Сформировано автоматически (GigaChat + DocProfile). Не является юридически значимым документом.', ['size' => 8, 'color' => '64748B']);

        $tmp = tempnam(sys_get_temp_dir(), 'docx');
        WordIO::createWriter($word, 'Word2007')->save($tmp);
        $data = file_get_contents($tmp);
        @unlink($tmp);

        return $data;
    }

    private function xlsx(array $company, array $doc, string $body): string
    {
        $sheet = (new Spreadsheet())->getActiveSheet();
        $sheet->setTitle('Документ');

        $sheet->mergeCells('A1:E1')->setCellValue('A1', $company['name'] ?? '');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14)->getColor()->setRGB('1D4ED8');
        $sheet->mergeCells('A2:E2')->setCellValue('A2', ($doc['title'] ?? 'Документ') . ' · № ' . (($doc['number'] ?? '') ?: 'б/н') . ' от ' . (($doc['date'] ?? '') ?: now()->format('d.m.Y')));
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(12);
        $sheet->mergeCells('A3:E3')->setCellValue('A3', 'ИНН ' . ($company['inn'] ?? '—') . ' · DocProfile');
        $sheet->getStyle('A3')->getFont()->setSize(9)->getColor()->setRGB('64748B');

        $isInvoice = $this->resolveFormat('auto', $doc) === 'xlsx';
        $row = 5;

        if ($isInvoice) {
            $headers = ['№', 'Наименование', 'Кол-во', 'Цена, руб.', 'Сумма, руб.'];
            foreach ($headers as $i => $h) {
                $sheet->setCellValueByColumnAndRow($i + 1, $row, $h);
            }
            $sheet->getStyle('A5:E5')->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
            $sheet->getStyle('A5:E5')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('1D4ED8');

            $seed  = crc32($doc['title'] ?? 'doc');
            $names = ['Консультационные услуги', 'Техническая поддержка', 'Лицензионное ПО', 'Аудит документации', 'Обучение персонала', 'Сопровождение договора'];
            $count = 3 + ($seed % 3);
            $first = $row + 1;

            for ($i = 0; $i < $count; $i++) {
                $r    = $row + 1 + $i;
                $qty  = 1 + (($seed >> (3 + $i)) % 5);
                $price = 1500 + (($seed >> (5 + $i)) % 9000);
                $sheet->setCellValueByColumnAndRow(1, $r, $i + 1);
                $sheet->setCellValueByColumnAndRow(2, $r, $names[($seed + $i) % count($names)]);
                $sheet->setCellValueByColumnAndRow(3, $r, $qty);
                $sheet->setCellValueByColumnAndRow(4, $r, $price);
                $sheet->setCellValueByColumnAndRow(5, $r, '=C' . $r . '*D' . $r);
            }
            $last = $row + $count;

            $sheet->setCellValue('D' . ($last + 1), 'Итого:');
            $sheet->setCellValue('E' . ($last + 1), '=SUM(E' . $first . ':E' . $last . ')');
            $sheet->setCellValue('D' . ($last + 2), 'НДС 20%:');
            $sheet->setCellValue('E' . ($last + 2), '=ROUND(E' . ($last + 1) . '*0.2,2)');
            $sheet->setCellValue('D' . ($last + 3), 'К оплате:');
            $sheet->setCellValue('E' . ($last + 3), '=E' . ($last + 1) . '+E' . ($last + 2));
            $sheet->getStyle('D' . ($last + 1) . ':E' . ($last + 3))->getFont()->setBold(true);
            $sheet->getStyle('E' . $first . ':E' . ($last + 3))->getNumberFormat()->setFormatCode('#,##0.00');
            $sheet->getStyle('A5:E' . ($last + 3))->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB('CBD5E1');

            $sheet->getColumnDimension('A')->setWidth(6);
            $sheet->getColumnDimension('B')->setWidth(42);
            $sheet->getColumnDimension('C')->setWidth(10);
            $sheet->getColumnDimension('D')->setWidth(14);
            $sheet->getColumnDimension('E')->setWidth(16);
            $row = $last + 5;
        } else {
            $sheet->getColumnDimension('A')->setWidth(110);
            foreach ($this->paragraphs($body) as $p) {
                $sheet->mergeCells('A' . $row . ':E' . $row);
                $sheet->setCellValue('A' . $row, $p);
                $sheet->getStyle('A' . $row)->getAlignment()->setWrapText(true)->setVertical(Alignment::VERTICAL_TOP);
                $sheet->getRowDimension($row)->setRowHeight(max(30, 15 * ceil(mb_strlen($p) / 95)));
                $row++;
            }
        }

        $sheet->mergeCells('A' . $row . ':E' . $row);
        $sheet->setCellValue('A' . $row, 'УЧЕБНЫЙ ОБРАЗЕЦ. Сформировано автоматически (GigaChat + DocProfile).');
        $sheet->getStyle('A' . $row)->getFont()->setSize(8)->getColor()->setRGB('64748B');
        $sheet->setFreezePane('A5');

        $tmp = tempnam(sys_get_temp_dir(), 'xlsx');
        SheetIO::createWriter($sheet->getParent(), 'Xlsx')->save($tmp);
        $data = file_get_contents($tmp);
        @unlink($tmp);

        return $data;
    }

    private function txt(array $company, array $doc, string $body): string
    {
        $head = "УЧЕБНЫЙ ОБРАЗЕЦ (сгенерировано GigaChat, не является юридически значимым документом)\n"
            . 'Компания: ' . ($company['name'] ?? '') . ', ИНН ' . ($company['inn'] ?? '') . "\n"
            . 'Документ: ' . ($doc['title'] ?? '') . ', № ' . (($doc['number'] ?? '') ?: 'б/н') . "\n"
            . str_repeat('-', 60) . "\n\n";

        return "\xEF\xBB\xBF" . $head . $body;
    }
}
