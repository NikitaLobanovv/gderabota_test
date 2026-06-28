<?php

namespace App\Services;

class GeocodingService
{
    private const API_URL = 'https://suggestions.dadata.ru/suggestions/api/4_1/rs/suggest/address';

    private string $token;

    public function __construct()
    {
        $this->token = config('dadata.token', '');
    }

    public function geocode(string $query): array
    {
        if (empty($this->token)) {
            return [[
                'error' => 'DaData API token не настроен',
            ]];
        }

        $payload = json_encode([
            'query'     => $query,
            'count'     => 5,
            'locations' => [['city' => 'Москва']],
        ], JSON_UNESCAPED_UNICODE);

        $raw = $this->post(self::API_URL, $payload);

        if ($raw === null) {
            return [['error' => 'Ошибка соединения с DaData API.']];
        }

        $data = json_decode($raw, true);

        if (!isset($data['suggestions'])) {
            return [['error' => 'Некорректный ответ от DaData API: ' . substr($raw, 0, 200)]];
        }

        if (empty($data['suggestions'])) {
            return [];
        }

        return array_map([$this, 'formatSuggestion'], $data['suggestions']);
    }

    private function post(string $url, string $payload): ?string
    {
        $context = stream_context_create([
            'http' => [
                'method'  => 'POST',
                'header'  => implode("\r\n", [
                    'Content-Type: application/json',
                    'Accept: application/json',
                    'Authorization: Token ' . $this->token,
                ]),
                'content'       => $payload,
                'timeout'       => 10,
                'ignore_errors' => true,
            ],
        ]);

        $body = @file_get_contents($url, false, $context);

        if ($body === false) {
            return null;
        }

        preg_match('/HTTP\/\S+\s+(\d+)/', $http_response_header[0] ?? '', $m);
        $status = (int) ($m[1] ?? 0);

        return $status === 200 ? $body : null;
    }

    private function formatSuggestion(array $suggestion): array
    {
        $d = $suggestion['data'] ?? [];

        $metro = [];
        foreach (array_slice($d['metro'] ?? [], 0, 3) as $m) {
            $metro[] = sprintf(
                '%s (линия: %s, %s м)',
                $m['name']     ?? '—',
                $m['line']     ?? '—',
                number_format((float) ($m['distance'] ?? 0), 0, '.', ' ')
            );
        }

        return [
            'full_address' => $suggestion['value']             ?? '—',
            'district'     => $d['city_district_with_type']    ?? ($d['city_area'] ?? '—'),
            'street'       => $d['street_with_type']           ?? '—',
            'house'        => $d['house']                      ?? '—',
            'metro'        => $metro ?: ['нет данных'],
            'postal_code'  => $d['postal_code']                ?? '—',
            'city'         => $d['city']                       ?? '—',
        ];
    }
}
