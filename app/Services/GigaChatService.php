<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Обёртка над REST API GigaChat.
 *
 * Ключевое: передаём модели ПОЛНЫЙ список компаний из БД в контексте,
 * чтобы она отвечала по фактам, а не по "памяти" о крупных компаниях.
 */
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

    /**
     * Ответ чат-бота с ПОЛНЫМ контекстом реестра.
     *
     * Жёстко запрещаем модели выдумывать компании, которых нет в списке.
     * Модель должна опираться ТОЛЬКО на переданный контекст.
     */
    public function assistantReply(array $history, string $message, string $context): array
    {
        $system = "Ты — AI-помощник реестра DocProfile.\n\n"
            . "СОДЕРЖИМОЕ РЕЕСТРА (опирайся ТОЛЬКО на этот список):\n"
            . "{$context}\n\n"
            . "Отвечай ТОЛЬКО валидным JSON без markdown:\n"
            . '{"answer": "краткий ответ на русском, 1-3 предложения", '
            . '"search": {"company": "точное название из списка или null", '
            . '"inn": "ИНН из списка или null", '
            . '"doc_number": "номер документа или null", '
            . '"keywords": ["ключевые слова"]}}' . "\n\n"
            . "КРИТИЧЕСКИ ВАЖНО:\n"
            . "1. Если компания ЕСТЬ в списке выше — верни её ТОЧНОЕ название.\n"
            . "2. Если компании НЕТ в списке — в answer упомяни, что её нет в реестре, "
            . "но в search.company верни название для поиска.\n"
            . "3. НЕ выдумывай компании, которых нет в списке (Сбербанк, Газпром и т.д. — только если они есть в списке).\n"
            . "4. На приветствия — все поля search = null.";

        $messages = [['role' => 'system', 'content' => $system]];
        foreach (array_slice($history, -8) as $m) {
            if (in_array($m['role'] ?? '', ['user', 'assistant'], true)) {
                $messages[] = ['role' => $m['role'], 'content' => (string) ($m['content'] ?? '')];
            }
        }
        $messages[] = ['role' => 'user', 'content' => $message];

        return $this->extractJson($this->complete($messages, 0.3, 900));
    }

    /**
     * Карточка компании (когда её нет в БД).
     *
     * @param string $query    запрос пользователя
     * @param string $existing список существующих компаний — чтобы не создавать дубли
     */
    public function companyCardWithContext(string $query, string $existing): array
    {
        return $this->askJson(
            "Пользователь ищет компанию: «{$query}».\n\n"
            . "УЖЕ СУЩЕСТВУЮЩИЕ КОМПАНИИ (не создавай дубли):\n{$existing}\n\n"
            . "Если это реальная компания, которой НЕТ в списке, верни JSON:\n"
            . '{"found": true, "name": "официальное наименование", "inn": "ИНН", "kpp": "КПП", "ogrn": "ОГРН", '
            . '"address": "адрес", "director": "ФИО", '
            . '"documents": [{"title": "название", "number": "номер", "date": "YYYY-MM-DD", "description": "описание"}]}' . "\n\n"
            . "ПРАВИЛА:\n"
            . "1. Если компания УЖЕ ЕСТЬ в списке — верни {\"found\": false}.\n"
            . "2. Если не уверен в реквизитах — верни {\"found\": false}.\n"
            . "3. Не выдумывай данные.",
            'Ты — помощник реестра корпоративных документов.'
        );
    }

    public function companyCard(string $query): array
    {
        return $this->companyCardWithContext($query, '');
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
            'Ты готовишь демонстрационные документы для учебного реестра.',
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
