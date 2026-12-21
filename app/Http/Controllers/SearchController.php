<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Document;
use App\Services\GigaChatService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function __construct(private GigaChatService $giga, private \App\Services\DocumentGenerator $generator)
    {
    }

    public function index(Request $request): View
    {
        $query = trim((string) $request->input('q', ''));

        $companies = collect();
        $documents = collect();
        $parsed    = null;
        $aiCard    = null;
        $aiError   = null;

        if ($query !== '') {
            // 1) GigaChat разбирает запрос
            try {
                $parsed = Cache::remember(
                    'ai:parse:' . md5($query),
                    now()->addHour(),
                    fn () => $this->giga->parseQuery($query)
                );
            } catch (\Throwable $e) {
                report($e);
                $aiError = 'GigaChat недоступен — выполнен обычный поиск.';
                $parsed = [
                    'inn'        => preg_match('/\b(\d{10}|\d{12})\b/', $query, $m) ? $m[1] : null,
                    'company'    => $query,
                    'doc_number' => null,
                    'keywords'   => [],
                ];
            }

            $in  = (array) $request->input('in', []);
            $all = $in === [];

            // 2) Компании
            if ($all || in_array('company', $in) || in_array('inn', $in)) {
                $companies = Company::query()
                    ->where(function ($w) use ($query, $parsed, $in, $all) {
                        if ($all || in_array('company', $in)) {
                            $w->orWhere('name', 'like', "%{$query}%");
                            if ($parsed['company']) {
                                $w->orWhere('name', 'like', '%' . $parsed['company'] . '%');
                            }
                            foreach ($parsed['keywords'] as $kw) {
                                $w->orWhere('name', 'like', "%{$kw}%");
                            }
                        }
                        if (($all || in_array('inn', $in)) && $parsed['inn']) {
                            $w->orWhere('inn', 'like', '%' . $parsed['inn'] . '%');
                        }
                    })
                    ->orderBy('name')
                    ->limit(10)
                    ->get();
            }

            // 3) Документы + фильтры типа и формата
            $fileCol = $this->fileColumn();

            $documents = Document::query()->with('company')
                ->where(function ($w) use ($query, $parsed, $in, $all) {
                    $w->orWhere('title', 'like', "%{$query}%");

                    if ($all || in_array('number', $in)) {
                        $w->orWhere('number', 'like', "%{$query}%");
                        if ($parsed['doc_number']) {
                            $w->orWhere('number', 'like', '%' . $parsed['doc_number'] . '%');
                        }
                    }
                    if (($all || in_array('company', $in)) && $parsed['company']) {
                        $w->orWhereHas('company', fn ($c) => $c->where('name', 'like', '%' . $parsed['company'] . '%'));
                    }
                    if (($all || in_array('inn', $in)) && $parsed['inn']) {
                        $w->orWhereHas('company', fn ($c) => $c->where('inn', 'like', '%' . $parsed['inn'] . '%'));
                    }
                })
                ->when($request->filled('type'), fn ($q) => $q->where('type', $request->input('type')))
                ->when($request->input('ext'), function ($q, $exts) use ($fileCol) {
                    $q->where(function ($w) use ($exts, $fileCol) {
                        foreach ((array) $exts as $ext) {
                            $w->orWhere($fileCol, 'like', '%.' . $ext);
                        }
                    });
                })
                ->latest()
                ->limit(10)
                ->get();

            // 4) В базе пусто — карточка компании от GigaChat
            if ($companies->isEmpty() && $documents->isEmpty()) {
                try {
                    $card = Cache::remember(
                        'ai:card:' . md5($query),
                        now()->addHour(),
                        fn () => $this->giga->companyCard($query)
                    );
                    if (! empty($card['found']) && ! empty($card['name'])) {
                        $aiCard = $card;
                    }
                } catch (\Throwable $e) {
                    report($e);
                    $aiError = $aiError ?? 'GigaChat сейчас недоступен.';
                }
            }
        }

        return view('search', [
            'query'     => $query,
            'companies' => $companies,
            'documents' => $documents,
            'parsed'    => $parsed,
            'aiCard'    => $aiCard,
            'aiError'   => $aiError,
        ]);
    }

    /** Добавление компании и документов из карточки GigaChat */
    public function import(Request $request)
    {
        $request->merge([
            'inn' => preg_replace('/\D/', '', (string) $request->input('inn')),
        ]);

        $data = $request->validate([
            'name'                    => ['required', 'string', 'max:255'],
            'inn'                     => ['required', 'digits_between:10,12'],
            'documents'               => ['required', 'array', 'min:1', 'max:10'],
            'documents.*.title'       => ['required', 'string', 'max:255'],
            'documents.*.number'      => ['nullable', 'string', 'max:100'],
            'documents.*.date'        => ['nullable', 'string', 'max:20'],
            'documents.*.description' => ['nullable', 'string', 'max:2000'],
        ]);

        $company = Company::where('inn', $data['inn'])->first();
        if (! $company) {
            $company = new Company();
            $company->name = $data['name'];
            $company->inn  = $data['inn'];
            $company->save();
        }

        try {
            $texts = $this->giga->documentTexts(
                ['name' => $company->name, 'inn' => $company->inn],
                $data['documents']
            );
        } catch (\Throwable $e) {
            report($e);
            $texts = [];
        }

        $fileCol = $this->fileColumn();
        $columns = Schema::getColumnListing('documents');
        $created = 0;

        foreach ($data['documents'] as $i => $doc) {
            $body = $texts[$i] ?? ($doc['description'] ?? 'Документ добавлен через GigaChat.');
            $header = "УЧЕБНЫЙ ОБРАЗЕЦ (сгенерировано GigaChat, не является юридически значимым документом)\n"
                . "Компания: {$company->name}, ИНН {$company->inn}\n"
                . 'Документ: ' . $doc['title'] . ', № ' . (($doc['number'] ?? '') ?: 'б/н') . "\n"
                . str_repeat('-', 60) . "\n\n";

            $generated = $this->generator->generate(
                ['name' => $company->name, 'inn' => $company->inn, 'director' => $data['director'] ?? ''],
                $doc,
                $body,
                (string) $request->input('format', 'auto')
            );
            $path = $generated['path'];

            $document = new Document();
            $document->company_id = $company->id;
            $document->title      = $doc['title'];
            $document->number     = ($doc['number'] ?? '') ?: 'б/н';
            $document->type       = $this->guessType($doc['title']);
            $document->{$fileCol} = $path;

            // заполняем частые дополнительные колонки, если они есть в твоей схеме
            $extra = [
                'original_name' => $doc['title'] . '.' . $generated['ext'],
                'file_name'     => basename($path),
                'mime_type'     => $generated['mime'],
                'mime'          => $generated['mime'],
                'size'          => $generated['size'],
                'file_size'     => $generated['size'],
                'extension'     => $generated['ext'],
                'ext'           => $generated['ext'],
                'disk'          => 'public',
                'content'       => $generated['content'],
            ];
            foreach ($extra as $col => $value) {
                if (in_array($col, $columns, true)) {
                    $document->{$col} = $value;
                }
            }
            if (in_array('user_id', $columns, true)) {
                $document->user_id = $request->user()->id;
            }

            $document->save();
            $created++;
        }

        return redirect('/search?q=' . $company->inn)
            ->with('success', "Добавлено: «{$company->name}», документов — {$created}.");
    }

    /** Какая колонка хранит путь к файлу */
    private function fileColumn(): string
    {
        $columns = Schema::getColumnListing('documents');
        foreach (['file_path', 'path', 'file'] as $col) {
            if (in_array($col, $columns, true)) {
                return $col;
            }
        }
        return 'file_path';
    }

    private function guessType(string $title): ?string
    {
        $t = mb_strtolower($title);

        return match (true) {
            str_contains($t, 'договор') => 'contract',
            str_contains($t, 'акт')     => 'act',
            str_contains($t, 'счет'), str_contains($t, 'счёт') => 'invoice',
            str_contains($t, 'устав')   => 'charter',
            default => null,
        };
    }
}
