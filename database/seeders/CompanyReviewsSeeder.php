<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\CompanyReview;
use Illuminate\Database\Seeder;

class CompanyReviewsSeeder extends Seeder
{
    public function run(): void
    {
        $criteriaList = [
            'Полнота реквизитов',
            'Наличие документов',
            'Актуальность данных',
            'Качество карточки',
        ];

        $reviewers = [
            'Модератор реестра',
            'Аудитор данных',
            'Системный администратор',
            'AI-валидатор GigaChat',
        ];

        // ВСЕ компании, не 30 случайных
        $companies = Company::all();
        $created = 0;
        $updated = 0;

        foreach ($companies as $company) {
            $docCount = $company->documents()->count();

            foreach ($criteriaList as $i => $crit) {
                // Детерминированная оценка 3–5 звёзд на основе ИНН + критерий
                $seed = crc32($company->inn . $crit);
                $rating = 3 + ($seed % 3);

                $comments = [
                    'Полнота реквизитов' => 'ИНН ' . $company->inn . ' корректен, ' . ($company->director && $company->director !== '—' ? 'руководитель указан' : 'нет данных о руководителе') . '.',
                    'Наличие документов' => 'В реестре ' . $docCount . ' документов' . ($docCount >= 5 ? ' — полный пакет' : ' — требуется дополнить') . '.',
                    'Актуальность данных' => 'Данные обновлены ' . $company->updated_at->format('d.m.Y') . '.',
                    'Качество карточки' => 'Отрасль: ' . ($company->industry ?: 'не указана') . ', город: ' . ($company->city ?: 'не указан') . '.',
                ];

                $existing = CompanyReview::where('company_id', $company->id)
                    ->where('criteria', $crit)->first();

                if ($existing) {
                    $existing->update([
                        'reviewer' => $reviewers[$i % count($reviewers)],
                        'rating' => $rating,
                        'comment' => $comments[$crit],
                    ]);
                    $updated++;
                } else {
                    CompanyReview::create([
                        'company_id' => $company->id,
                        'reviewer' => $reviewers[$i % count($reviewers)],
                        'criteria' => $crit,
                        'rating' => $rating,
                        'comment' => $comments[$crit],
                    ]);
                    $created++;
                }
            }
        }

        $this->command->info("Компаний: " . $companies->count() . ". Оценок создано: {$created}, обновлено: {$updated}. Всего: " . CompanyReview::count());
    }
}
