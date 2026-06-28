<?php

namespace App\Services;

class GeocodingService
{
    private const API_URL = 'https://suggestions.dadata.ru/suggestions/api/4_1/rs/suggest/address';
    private const RESULTS_COUNT = 5;
    private const METRO_LIMIT = 3;

    private string $token;

    public function __construct()
    {
        $this->token = config('dadata.token', '');
    }

    public function geocode(string $query): array
    {
        if (empty($this->token)) {
            return [['error' => 'DaData API token не настроен']];
        }

        $raw = $this->post($this->buildPayload($query));

        if ($raw === null) {
            return [['error' => 'Ошибка соединения с DaData API.']];
        }

        return $this->parseSuggestions($raw);
    }

    private function buildPayload(string $query): string
    {
        return json_encode([
            'query'     => $query,
            'count'     => self::RESULTS_COUNT,
            'locations' => [['city' => 'Москва']],
        ], JSON_UNESCAPED_UNICODE);
    }

    private function parseSuggestions(string $raw): array
    {
        $data = json_decode($raw, true);

        if (!isset($data['suggestions'])) {
            return [['error' => substr($raw, 0, 200)]];
        }

        return array_map([$this, 'formatSuggestion'], $data['suggestions']);
    }

    private function post(string $payload): ?string
    {
        $context = stream_context_create([
            'http' => [
                'method'        => 'POST',
                'header'        => $this->buildHeaders(),
                'content'       => $payload,
                'timeout'       => 10,
                'ignore_errors' => true,
            ],
        ]);

        $body = @file_get_contents(self::API_URL, false, $context);

        if ($body === false) {
            return null;
        }

        preg_match('/HTTP\/\S+\s+(\d+)/', $http_response_header[0] ?? '', $m);

        return ((int) ($m[1] ?? 0)) === 200 ? $body : null;
    }

    private function buildHeaders(): string
    {
        return implode("\r\n", [
            'Content-Type: application/json',
            'Accept: application/json',
            'Authorization: Token ' . $this->token,
        ]);
    }

    private function formatSuggestion(array $suggestion): array
    {
        $d = $suggestion['data'] ?? [];

        return [
            'full_address' => $suggestion['value']          ?? '—',
            'district'     => $d['city_district_with_type'] ?? ($d['city_area'] ?? '—'),
            'street'       => $d['street_with_type']        ?? '—',
            'house'        => $d['house']                   ?? '—',
            'metro'        => $this->formatMetro($d['metro'] ?? []),
            'postal_code'  => $d['postal_code']             ?? '—',
            'city'         => $d['city']                    ?? '—',
        ];
    }

    private function formatMetro(array $metro): array
    {
        $lines = array_map(
            fn(array $m) => sprintf(
                '%s (линия: %s, %s м)',
                $m['name']     ?? '—',
                $m['line']     ?? '—',
                number_format((float) ($m['distance'] ?? 0), 0, '.', ' ')
            ),
            array_slice($metro, 0, self::METRO_LIMIT)
        );

        return $lines ?: ['нет данных'];
    }
}
