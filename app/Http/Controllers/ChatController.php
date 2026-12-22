<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Document;
use App\Services\GigaChatService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * Чат-бот поиска.
 *
 * Ключевое улучшение: передаём модели ПОЛНЫЙ список всех компаний из БД
 * (не только 15, как было раньше). Модель отвечает строго по этому списку,
 * а не по своей "памяти" о Сбербанке/Газпроме.
 */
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

        // Полный контекст реестра — ВСЕ компании и документы
        $context = $this->registryContext();

        try {
            $ai = $this->giga->assistantReply($history, $message, $context);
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

            // Карточку запрашиваем ТОЛЬКО если компании нет в БД
            if ($companies->isEmpty()) {
                $card = $this->card($search, $message);
            }
        }

        // Формируем ответ
        if (! $hasIntent) {
            $reply = trim((string) ($ai['answer'] ?? '')) ?: 'Я помогу найти компании и документы в реестре.';
        } elseif ($companies->isNotEmpty() || $documents->isNotEmpty()) {
            $reply = 'Нашёл в реестре: компаний — ' . $companies->count() . ', документов — ' . $documents->count() . '.';
        } elseif ($card) {
            $reply = 'Компании «' . ($card['name'] ?? $message) . '» пока нет в реестре. GigaChat подготовил карточку — можно добавить в один клик.';
        } else {
            $reply = 'По запросу «' . $message . '» ничего не нашлось. Уточните название или ИНН.';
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

    /**
     * Полный срез реестра для GigaChat.
     *
     * Формат компактный, чтобы уместить сотни компаний:
     * "Компания (ИНН): док1, док2, ..."
     *
     * Кэш 5 минут — импорт добавляет компании, модель должна видеть свежие данные.
     */
    private function registryContext(): string
    {
        return Cache::remember('ai:registry-context', now()->addMinutes(5), function () {
            $companies = Company::orderBy('name')->get();
            $docsByCompany = Document::with('company')->get()->groupBy('company_id');

            if ($companies->isEmpty()) {
                return 'Реестр пуст: компаний и документов пока нет.';
            }

            $lines = [];
            foreach ($companies as $c) {
                $docs = ($docsByCompany[$c->id] ?? collect())->pluck('title')->implode(', ');
                $line = '- ' . $c->name . ' (ИНН ' . ($c->inn ?? '?') . ')';
                if ($docs !== '') {
                    $line .= ' — документы: ' . $docs;
                }
                $lines[] = $line;
            }

            return 'В реестре ' . $companies->count() . ' компаний и ' . Document::count() . " документов:\n" . implode("\n", $lines);
        });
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

    /**
     * Поиск в БД по намерению из ответа модели.
     *
     * Ищем по:
     *  - точному совпадению имени компании (после нормализации)
     *  - подстроке имени и ИНН
     *  - ключевым словам в названии документа
     *  - номеру документа
     */
    private function find(array $s, string $fallback): array
    {
        $companyWords = $this->words($s['company'] ?? null);
        $kw           = array_values(array_filter((array) ($s['keywords'] ?? []), 'is_string'));
        $titleWords   = $this->words(implode(' ', $kw));
        $inn          = isset($s['inn']) ? preg_replace('/\D/', '', (string) $s['inn']) : '';
        $inn          = in_array(strlen($inn), [10, 12], true) ? $inn : null;
        if (! $inn && preg_match('/\b(\d{10}|\d{12})\b/', $fallback, $m)) $inn = $m[1];
        $num = $s['doc_number'] ?? null;

        // Компании: точное совпадение нормализованного имени ИЛИ подстрока
        $companies = Company::query()
            ->where(function ($w) use ($companyWords, $inn, $fallback) {
                $normFallback = $this->normalize($fallback);
                foreach ($companyWords as $word) {
                    $w->orWhere('name', 'like', "%{$word}%");
                }
                if ($normFallback !== '') {
                    $w->orWhereRaw('LOWER(name) LIKE ?', ['%' . $normFallback . '%']);
                }
                if ($inn) $w->orWhere('inn', 'like', "%{$inn}%");
                if (! $companyWords && ! $inn) {
                    $w->orWhereRaw('LOWER(name) LIKE ?', ['%' . $normFallback . '%']);
                }
            })
            ->orderBy('name')->limit(10)->get();

        // Документы: по ключевым словам, номеру, привязке к компании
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
            ->latest()->limit(10)->get();

        return [$companies, $documents];
    }

    /**
     * Карточка компании от GigaChat — только если компании нет в БД.
     * Передаём список существующих компаний, чтобы модель НЕ выдумывала дубли.
     */
    private function card(array $s, string $message): ?array
    {
        $query = ($s['company'] ?? null) ?: $message;
        $existing = Company::pluck('name', 'inn')->map(fn ($n, $i) => $n . ' (ИНН ' . $i . ')')->implode('; ');

        try {
            $card = Cache::remember('ai:card:' . md5($this->normalize($query)), now()->addHour(), function () use ($query, $existing) {
                return $this->giga->companyCardWithContext($query, $existing);
            });
        } catch (\Throwable $e) {
            report($e);
            return null;
        }

        return (! empty($card['found']) && ! empty($card['name'])) ? $card : null;
    }
}
