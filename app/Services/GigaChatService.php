<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class GigaChatService
{
    private const OAUTH_URL = 'https://ngw.devices.sberbank.ru:9443/api/v2/oauth';
    private const API_URL   = 'https://gigachat.devices.sberbank.ru/api/v1';
    private const TOKEN_KEY = 'gigachat_access_token';

    private function http()
    {
        return Http::withOptions([
            'verify'  => config('services.gigachat.verify'),
            'timeout' => 120,
        ])->acceptJson();
    }

    public function accessToken(): string
    {
        return Cache::remember(self::TOKEN_KEY, now()->addMinutes(25), function () {
            $authKey = base64_encode(
                config('services.gigachat.client_id') . ':' . config('services.gigachat.client_secret')
            );

            $response = $this->http()
                ->withHeaders([
                    'Authorization' => 'Basic ' . $authKey,
                    'RqUID'         => (string) Str::uuid(),
                ])
                ->asForm()
                ->post(self::OAUTH_URL, ['scope' => config('services.gigachat.scope')]);

            if ($response->failed() || ! $response->json('access_token')) {
                throw new RuntimeException('GigaChat OAuth: HTTP ' . $response->status() . ' ' . $response->body());
            }

            return $response->json('access_token');
        });
    }

    public function complete(array $messages, float $temperature = 0.1, int $maxTokens = 1500): string
    {
        $payload = [
            'model'       => config('services.gigachat.model'),
            'messages'    => array_values($messages),
            'temperature' => $temperature,
            'max_tokens'  => $maxTokens,
            'stream'      => false,
        ];

        for ($attempt = 1; $attempt <= 2; $attempt++) {
            $response = $this->http()
                ->withToken($this->accessToken())
                ->post(self::API_URL . '/chat/completions', $payload);

            if ($response->status() === 401 && $attempt === 1) {
                Cache::forget(self::TOKEN_KEY);
                continue;
            }

            if ($response->failed()) {
                throw new RuntimeException('GigaChat API: HTTP ' . $response->status() . ' ' . $response->body());
            }

            return (string) $response->json('choices.0.message.content', '');
        }

        throw new RuntimeException('GigaChat: нет ответа после повторной авторизации.');
    }

    public function chat(string $user, ?string $system = null, float $temperature = 0.1, int $maxTokens = 1500): string
    {
        $messages = [];
        if ($system !== null) {
            $messages[] = ['role' => 'system', 'content' => $system];
        }
        $messages[] = ['role' => 'user', 'content' => $user];

        return $this->complete($messages, $temperature, $maxTokens);
    }

    public function askJson(string $user, ?string $system = null, int $maxTokens = 1500): array
    {
        $system = trim(($system ?? '') . "\nОтвечай ТОЛЬКО валидным JSON, без markdown и пояснений.");
        return $this->extractJson($this->chat($user, $system, 0.1, $maxTokens));
    }

    /** Диалог с помощником: ответ + намерение поиска */
    public function assistantReply(array $history, string $message, string $context): array
    {
        $system = "Ты — AI-помощник реестра DocProfile: помогаешь искать компании и документы.\n"
            . "Текущее содержимое реестра:\n{$context}\n\n"
            . "Отвечай ТОЛЬКО валидным JSON без markdown:\n"
            . '{"answer": "краткий дружелюбный ответ на русском, 1-3 предложения", '
            . '"search": {"company": "название компании или null", "inn": "10-12 цифр или null", '
            . '"doc_number": "номер документа или null", "keywords": ["ключевые слова"]}}' . "\n"
            . "Если пользователь здоровается, благодарит или спрашивает о возможностях — все поля search = null.\n"
            . "Опирайся на список компаний реестра: «сбер» → Сбербанк и т.п.\n"
            . "Не выдумывай найденные документы — сервер сам подставит реальные результаты поиска.";

        $messages = [['role' => 'system', 'content' => $system]];
        foreach (array_slice($history, -8) as $m) {
            if (in_array($m['role'] ?? '', ['user', 'assistant'], true)) {
                $messages[] = ['role' => $m['role'], 'content' => (string) ($m['content'] ?? '')];
            }
        }
        $messages[] = ['role' => 'user', 'content' => $message];

        return $this->extractJson($this->complete($messages, 0.3, 900));
    }

    public function parseQuery(string $query): array
    {
        $data = $this->askJson(
            "Разбери поисковый запрос пользователя в реестре компаний и документов: «{$query}».\n" .
            'Верни JSON: {"inn": "10 или 12 цифр либо null", "company": "название компании либо null", ' .
            '"doc_number": "номер документа либо null", "keywords": ["ключевые слова"]}'
        );

        $inn = isset($data['inn']) ? preg_replace('/\D/', '', (string) $data['inn']) : '';

        return [
            'inn'        => in_array(strlen($inn), [10, 12], true) ? $inn : null,
            'company'    => $data['company'] ?? null,
            'doc_number' => $data['doc_number'] ?? null,
            'keywords'   => array_values(array_filter((array) ($data['keywords'] ?? []), 'is_string')),
        ];
    }

    public function companyCard(string $query): array
    {
        return $this->askJson(
            "Пользователь ищет компанию в реестре корпоративных документов. Запрос: «{$query}».\n" .
            "Если это реальная российская компания, которая тебе известна, верни JSON:\n" .
            '{"found": true, "name": "официальное наименование", "inn": "ИНН", "kpp": "КПП", "ogrn": "ОГРН", ' .
            '"address": "юридический адрес", "director": "ФИО руководителя", ' .
            '"documents": [{"title": "название", "number": "номер или б/н", "date": "YYYY-MM-DD", "description": "1-2 предложения"}]}' . "\n" .
            "В documents положи 3–5 типовых документов (устав, свидетельство ИНН, лист записи ЕГРЮЛ, приказ о назначении директора и т.п.).\n" .
            'Если компания неизвестна или запрос не о компании — верни {"found": false}. Не выдумывай реквизиты.',
            'Ты — помощник реестра корпоративных документов.'
        );
    }

    public function documentTexts(array $company, array $docs): array
    {
        $list = '';
        foreach ($docs as $i => $d) {
            $list .= ($i + 1) . '. ' . $d['title'] . ' (№ ' . (($d['number'] ?? '') ?: 'б/н') . ', дата ' . ($d['date'] ?? '—') . ")\n";
        }

        $data = $this->askJson(
            "Компания: {$company['name']}, ИНН {$company['inn']}.\n" .
            "Составь тексты учебных образцов документов:\n" . $list .
            'Верни JSON {"texts": ["текст 1", "текст 2", ...]} строго в том же порядке. ' .
            'Каждый текст 120–200 слов, деловой стиль, без markdown.',
            'Ты готовишь демонстрационные, не юридически значимые документы для учебного реестра.',
            3000
        );

        return array_values(array_filter((array) ($data['texts'] ?? []), 'is_string'));
    }

    private function extractJson(string $content): array
    {
        $content = trim(preg_replace('/```(?:json)?/i', '', $content));
        $start = strpos($content, '{');
        $end   = strrpos($content, '}');

        if ($start === false || $end === false || $end <= $start) {
            throw new RuntimeException('GigaChat вернул не JSON: ' . mb_substr($content, 0, 300));
        }

        $data = json_decode(substr($content, $start, $end - $start + 1), true);

        if (! is_array($data)) {
            throw new RuntimeException('Ошибка JSON GigaChat: ' . json_last_error_msg());
        }

        return $data;
    }
}
