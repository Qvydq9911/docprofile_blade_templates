<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Document;
use App\Services\GigaChatService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ChatController extends Controller
{
    public function __construct(private GigaChatService $giga)
    {
    }

    public function __invoke(Request $request)
    {
        $data = $request->validate([
            'message'           => ['required', 'string', 'max:500'],
            'history'           => ['array', 'max:12'],
            'history.*.role'    => ['required', 'in:user,assistant'],
            'history.*.content' => ['required', 'string', 'max:1000'],
        ]);

        $message = trim($data['message']);
        $history = $data['history'] ?? [];

        try {
            $ai = $this->giga->assistantReply($history, $message, $this->registryContext());
        } catch (\Throwable $e) {
            report($e);
            $ai = ['answer' => '', 'search' => ['company' => $message, 'inn' => null, 'doc_number' => null, 'keywords' => []]];
        }

        $search    = (array) ($ai['search'] ?? []);
        $hasIntent = ($search['company'] ?? null) || ($search['inn'] ?? null)
            || ($search['doc_number'] ?? null) || ! empty($search['keywords']);

        $companies = collect();
        $documents = collect();
        $card      = null;

        if ($hasIntent) {
            [$companies, $documents] = $this->find($search, $message);

            if ($companies->isEmpty() && $documents->isEmpty()) {
                $card = $this->card($search, $message);
            }
        }

        if (! $hasIntent) {
            $reply = trim((string) ($ai['answer'] ?? '')) ?: 'Я помогу найти компании и документы в реестре — спросите, например: «Найди устав Сбербанка».';
        } elseif ($companies->isNotEmpty() || $documents->isNotEmpty()) {
            $reply = 'Готово! В реестре нашлось: компаний — ' . $companies->count() . ', документов — ' . $documents->count() . '. Результаты показаны в основной области поиска и ссылками ниже.';
        } elseif ($card) {
            $reply = 'В реестре компании «' . ($card['name'] ?? $message) . '» пока нет. GigaChat подготовил карточку компании с типовыми документами — она показана в основной области, можно добавить в один клик.';
        } else {
            $reply = 'По запросу «' . $message . '» в реестре и у GigaChat ничего не нашлось. Уточните название компании или ИНН.';
        }

        return response()->json([
            'reply'     => $reply,
            'companies' => $companies->map(fn ($c) => [
                'id' => $c->id, 'name' => $c->name, 'inn' => $c->inn,
                'url' => url('/company/' . $c->id),
            ])->values(),
            'documents' => $documents->map(fn ($d) => [
                'id' => $d->id, 'title' => $d->title, 'number' => $d->number,
                'company' => $d->company?->name,
                'url' => url('/documents/' . $d->id . '/download'),
            ])->values(),
            'card'      => $card,
        ]);
    }

    private function registryContext(): string
    {
        $companies = Company::orderBy('name')->limit(15)->pluck('name')->implode(', ');
        $docs      = Document::latest()->limit(10)->pluck('title')->implode('; ');

        return 'Компаний: ' . Company::count() . ', документов: ' . Document::count() . ".\n"
            . 'Компании в реестре: ' . ($companies ?: 'пока нет') . "\n"
            . 'Последние документы: ' . ($docs ?: 'пока нет');
    }

    private function normalize(string $s): string
    {
        $s = mb_strtolower(str_replace(['«', '»', '„', '“', '”', '"', "'"], ' ', $s));
        return trim(preg_replace('/\s+/u', ' ', $s));
    }

    private function words(?string $s): array
    {
        if (! $s) return [];
        return array_values(array_filter(preg_split('/\s+/u', $this->normalize($s)), fn ($w) => mb_strlen($w) >= 4));
    }

    private function find(array $s, string $fallback): array
    {
        $companyWords = $this->words($s['company'] ?? null);
        $kw           = array_values(array_filter((array) ($s['keywords'] ?? []), 'is_string'));
        $titleWords   = $this->words(implode(' ', $kw));
        $inn          = isset($s['inn']) ? preg_replace('/\D/', '', (string) $s['inn']) : '';
        $inn          = in_array(strlen($inn), [10, 12], true) ? $inn : null;
        if (! $inn && preg_match('/\b(\d{10}|\d{12})\b/', $fallback, $m)) $inn = $m[1];
        $num = $s['doc_number'] ?? null;

        $companies = Company::query()
            ->where(function ($w) use ($companyWords, $inn, $fallback) {
                foreach ($companyWords as $word) $w->orWhere('name', 'like', "%{$word}%");
                if ($inn) $w->orWhere('inn', 'like', "%{$inn}%");
                if (! $companyWords && ! $inn) $w->orWhere('name', 'like', '%' . $this->normalize($fallback) . '%');
            })
            ->orderBy('name')->limit(6)->get();

        $documents = Document::query()->with('company')
            ->where(function ($w) use ($companyWords, $titleWords, $inn, $num, $kw, $fallback) {
                foreach ($titleWords as $word) $w->orWhere('title', 'like', "%{$word}%");
                foreach ($kw as $word) $w->orWhere('title', 'like', "%{$word}%");
                if ($num) $w->orWhere('number', 'like', "%{$num}%");
                if ($inn) $w->orWhereHas('company', fn ($c) => $c->where('inn', 'like', "%{$inn}%"));
                foreach ($companyWords as $word) {
                    $w->orWhereHas('company', fn ($c) => $c->where('name', 'like', "%{$word}%"));
                }
                if (! $companyWords && ! $titleWords && ! $inn && ! $num) {
                    $w->orWhere('title', 'like', '%' . $this->normalize($fallback) . '%');
                }
            })
            ->latest()->limit(8)->get();

        return [$companies, $documents];
    }

    private function card(array $s, string $message): ?array
    {
        $query = ($s['company'] ?? null) ?: $message;

        try {
            $card = Cache::remember('ai:card:' . md5($this->normalize($query)), now()->addHour(), fn () => $this->giga->companyCard($query));
        } catch (\Throwable $e) {
            report($e);
            return null;
        }

        return (! empty($card['found']) && ! empty($card['name'])) ? $card : null;
    }
}
