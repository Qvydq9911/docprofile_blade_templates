<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Document;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DocumentsSeeder extends Seeder
{
    public function run(): void
    {
        $companies = Company::all();
        $this->command->info("Компаний: " . $companies->count());

        $total = 0;
        $errors = 0;

        foreach ($companies as $company) {
            $docsToCreate = $this->getDocumentsForCompany($company);

            foreach ($docsToCreate as $docData) {
                $exists = Document::where('company_id', $company->id)
                    ->where('title', $docData['title'])->exists();

                if ($exists) {
                    continue;
                }

                $text = $this->generateText($company, $docData);
                $ext = $docData['format'] ?? 'txt';
                $path = 'documents/ai/' . Str::uuid() . '.' . $ext;

                try {
                    Storage::disk('public')->put($path, $text);

                    $mime = match ($ext) {
                        'pdf' => 'application/pdf',
                        'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                        'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                        default => 'text/plain; charset=UTF-8',
                    };

                    Document::create([
                        'company_id'    => $company->id,
                        'title'         => $docData['title'],
                        'number'        => $docData['number'],
                        'type'          => $docData['type'],
                        'category'      => $docData['category'] ?? null,
                        'document_date' => $docData['date'],
                        'file_path'     => $path,
                        'original_name' => $docData['title'] . '.' . $ext,
                        'extension'     => $ext,
                        'file_size'     => strlen($text),
                        'downloads_count' => 0,
                        'content'       => $text,
                        'user_id'       => null,
                    ]);

                    $total++;
                } catch (\Throwable $e) {
                    $errors++;
                }
            }
        }

        $this->command->info("Создано: {$total}, Ошибок: {$errors}. Всего в БД: " . Document::count());
    }

    private function getDocumentsForCompany(Company $company): array
    {
        $inn = $company->inn;
        $date = now()->format('Y-m-d');

        return [
            [
                'title' => 'Устав',
                'number' => 'б/н',
                'date' => $date,
                'type' => 'charter',
                'category' => 'Уставные документы',
                'format' => 'pdf',
            ],
            [
                'title' => 'Свидетельство о государственной регистрации юридического лица',
                'number' => $inn . substr(md5($inn), 0, 6),
                'date' => $date,
                'type' => 'document',
                'category' => 'Регистрационные документы',
                'format' => 'pdf',
            ],
            [
                'title' => 'Лист записи из ЕГРЮЛ',
                'number' => $inn . substr(md5($inn . 'egrul'), 0, 6),
                'date' => $date,
                'type' => 'document',
                'category' => 'Регистрационные документы',
                'format' => 'pdf',
            ],
            [
                'title' => 'Приказ о назначении генерального директора',
                'number' => '1',
                'date' => $date,
                'type' => 'document',
                'category' => 'Внутренние документы',
                'format' => 'docx',
            ],
            [
                'title' => 'Договор об учреждении',
                'number' => 'б/н',
                'date' => $date,
                'type' => 'contract',
                'category' => 'Договоры',
                'format' => 'docx',
            ],
            [
                'title' => 'Счёт на оплату',
                'number' => rand(1000, 9999),
                'date' => $date,
                'type' => 'invoice',
                'category' => 'Финансовые документы',
                'format' => 'xlsx',
            ],
        ];
    }

    private function generateText(Company $company, array $doc): string
    {
        $name = $company->name;
        $inn = $company->inn;
        $city = $company->city ?: 'г. Москва';
        $director = $company->director ?: 'Генеральный директор';
        $industry = $company->industry ?: 'деятельность в соответствии с ОКВЭД';
        $title = $doc['title'];
        $number = $doc['number'];
        $date = $doc['date'];

        return "ДОКУМЕНТ: {$title}\nНомер: {$number}\nДата: {$date}\n\nОрганизация: {$name}\nИНН: {$inn}\nГород: {$city}\nРуководитель: {$director}\nОтрасль: {$industry}\n\n---\n\nЭто учебный образец документа, сформированный автоматически системой DocProfile.\nДанный документ не является юридически значимым и создан исключительно в демонстрационных целях.\n\nПодпись руководителя: _______________ / {$director}\nМ.П.";
    }
}
