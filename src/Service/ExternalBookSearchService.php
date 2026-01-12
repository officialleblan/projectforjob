<?php

declare(strict_types=1);

namespace App\Service;

final class ExternalBookSearchService
{
    public function searchGoogle(string $query): array
    {
        $url = 'https://www.googleapis.com/books/v1/volumes?q=' . urlencode($query);

        $response = file_get_contents($url);
        if ($response === false) {
            return [];
        }

        $data = json_decode($response, true);

        $result = [];

        foreach ($data['items'] ?? [] as $item) {
            $volume = $item['volumeInfo'] ?? [];

            $result[] = [
                'external_id' => $item['id'] ?? null,
                'title' => $volume['title'] ?? 'Unknown',
                'description' => $volume['description'] ?? null,
            ];
        }

        return $result;
    }

    public function searchMif(string $query): array
    {
        $url = 'https://www.mann-ivanov-ferber.ru/book/search.ajax?q=' . urlencode($query);

        $response = file_get_contents($url);
        if ($response === false) {
            return [];
        }

        $data = json_decode($response, true);

        $result = [];

        foreach ($data ?? [] as $item) {
            $result[] = [
                'title' => $item['title'] ?? 'Unknown',
                'url' => $item['url'] ?? null,
            ];
        }

        return $result;
    }
}
?>