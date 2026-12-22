<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Document;
use App\Services\DocumentGenerator;
use Illuminate\Database\Seeder;

class DocumentsSeeder extends Seeder
{
    public function run(): void
    {
        $companies = Company::all();
        $generator = app(DocumentGenerator::class);
        $this->command->info("Компаний: " . $companies->count());

        $total = 0;
        $errors = 0;
        $byFormat = [];

        foreach ($companies as $company) {
            foreach ($this->getDocumentsForCompany($company) as $docData) {
                if (Document::where('company_id', $company->id)
                    ->where('title', $docData['title'])->exists()) {
                    continue;
                }

                $text = $this->generateText($company, $docData);

                try {
                    $generated = $generator->generate(
                        [
                            'name'     => $company->name,
                            'inn'      => $company->inn,
                            'director' => $company->director ?? '—',
                        ],
                        [
                            'title'  => $docData['title'],
                            'number' => $docData['number'],
                            'date'   => $docData['date'],
                            'type'   => $docData['type'],
                        ],
                        $text,
                        $docData['format']
                    );

                    Document::create([
                        'company_id'      => $company->id,
                        'title'           => $docData['title'],
                        'number'          => $docData['number'],
                        'type'            => $docData['type'],
                        'category'        => $docData['category'] ?? null,
                        'document_date'   => $docData['date'],
                        'file_path'       => $generated['path'],
                        'original_name'   => $docData['title'] . '.' . $generated['ext'],
                        'extension'       => $generated['ext'],
                        'file_size'       => $generated['size'],
                        'downloads_count' => 0,
                        'content'         => $text,
                        'user_id'         => null,
                    ]);

                    $total++;
                    $byFormat[$generated['ext']] = ($byFormat[$generated['ext']] ?? 0) + 1;
                } catch (\Throwable $e) {
                    $errors++;
                    if ($errors === 1) {
                        $this->command->error("Первая ошибка: " . $e->getMessage());
                    }
                }
            }
        }

        $this->command->info("Создано: {$total}, Ошибок: {$errors}. Всего в БД: " . Document::count());
        foreach ($byFormat as $ext => $cnt) {
            $this->command->line("  {$ext}: {$cnt}");
        }
    }

    private function getDocumentsForCompany(Company $company): array
    {
        $inn = $company->inn;
        $date = now()->format('Y-m-d');

        return [
            [
                'title'   => 'Устав',
                'number'  => 'б/н',
                'date'    => $date,
                'type'    => 'charter',
                'category'=> 'Уставные документы',
                'format'  => 'pdf',
            ],
            [
                'title'   => 'Свидетельство о государственной регистрации',
                'number'  => $inn . substr(md5($inn), 0, 6),
                'date'    => $date,
                'type'    => 'document',
                'category'=> 'Регистрационные документы',
                'format'  => 'pdf',
            ],
            [
                'title'   => 'Лист записи из ЕГРЮЛ',
                'number'  => $inn . substr(md5($inn . 'egrul'), 0, 6),
                'date'    => $date,
                'type'    => 'document',
                'category'=> 'Регистрационные документы',
                'format'  => 'pdf',
            ],
            [
                'title'   => 'Приказ о назначении генерального директора',
                'number'  => '1',
                'date'    => $date,
                'type'    => 'document',
                'category'=> 'Внутренние документы',
                'format'  => 'docx',
            ],
            [
                'title'   => 'Договор об учреждении',
                'number'  => 'б/н',
                'date'    => $date,
                'type'    => 'contract',
                'category'=> 'Договоры',
                'format'  => 'docx',
            ],
            [
                'title'   => 'Счёт на оплату',
                'number'  => (string) rand(10000, 99999),
                'date'    => $date,
                'type'    => 'invoice',
                'category'=> 'Финансовые документы',
                'format'  => 'xlsx',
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
