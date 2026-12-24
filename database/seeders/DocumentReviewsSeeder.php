<?php

namespace Database\Seeders;

use App\Models\Document;
use App\Models\DocumentReview;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DocumentReviewsSeeder extends Seeder
{
    public function run(): void
    {
        $reviewers = ['Аудитор системы', 'Модератор реестра', 'AI-валидатор DocProfile', 'Системный администратор'];
        $created = 0;
        $updated = 0;

        Document::with('company')->chunkById(200, function ($docs) use ($reviewers, &$created, &$updated) {
            foreach ($docs as $d) {
                // 1. Полнота метаданных: number (не б/н) + date + category
                $filled = 0;
                if (!empty($d->number) && $d->number !== 'б/н') $filled++;
                if (!empty($d->document_date)) $filled++;
                if (!empty($d->category)) $filled++;
                $rMeta = max(3, min(5, 2 + $filled));

                // 2. Качество файла: существует ли на диске + корректный размер
                $exists = $d->file_path && Storage::disk('public')->exists($d->file_path);
                $rFile = $exists && $d->file_size > 1000 ? 5 : ($exists ? 4 : 2);

                // 3. Содержимое: есть ли content для предпросмотра
                $rContent = !empty($d->content) && mb_strlen($d->content) > 100 ? 5 : (!empty($d->content) ? 4 : 2);

                // 4. Востребованность: downloads_count
                $dl = (int)($d->downloads_count ?? 0);
                $rPop = $dl >= 3 ? 5 : ($dl >= 1 ? 4 : 3);

                $rows = [
                    ['Полнота метаданных', $rMeta, 'Заполнено полей: ' . $filled . ' из 3 (номер, дата, категория).'],
                    ['Качество файла', $rFile, $exists ? 'Файл ' . ($d->extension ?? '?') . ' на диске, размер ' . round(($d->file_size ?? 0) / 1024, 1) . ' КБ.' : 'Файл отсутствует на диске.'],
                    ['Содержимое', $rContent, !empty($d->content) ? 'Контент для предпросмотра: ' . mb_strlen($d->content) . ' симв.' : 'Контент не заполнен.'],
                    ['Востребованность', $rPop, $dl > 0 ? 'Скачан ' . $dl . ' раз(а).' : 'Ещё не скачивали.'],
                ];

                foreach ($rows as $i => [$crit, $rating, $comment]) {
                    $data = [
                        'document_id' => $d->id,
                        'reviewer' => $reviewers[$i % count($reviewers)],
                        'criteria' => $crit,
                        'rating' => $rating,
                        'comment' => $comment,
                    ];
                    $existing = DocumentReview::where('document_id', $d->id)->where('criteria', $crit)->first();
                    if ($existing) { $existing->update($data); $updated++; }
                    else { DocumentReview::create($data); $created++; }
                }
            }
        });

        $this->command->info("Оценок документов: создано {$created}, обновлено {$updated}. Всего: " . DocumentReview::count());
    }
}
