<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GoogleBooksService
{
    public function searchByIsbn(string $isbn): ?array
    {

        $response = Http::timeout(10)
            ->get(
                'https://www.googleapis.com/books/v1/volumes',
                [
                    'q' => 'isbn:'.$isbn,
                    'key' => config('services.google_books.api_key'),
                ]
            );

        if ($response->failed()) {

            $body = $response->json();

            throw new \Exception(
                $body['error']['message']
                ?? 'Google Books APIエラー'
            );
        }
        $data = $response->json();
        if (empty($data['items'])) {
            return null;
        }

        $volumeInfo = $data['items'][0]['volumeInfo'];

        return [
            'title' => $volumeInfo['title'] ?? '',
            'authors' => implode(', ', $volumeInfo['authors'] ?? []),
            'isbn' => $isbn,
            'published_date' => $volumeInfo['publishedDate'] ?? '',
            'description' => $volumeInfo['description'] ?? '',
        ];
    }
}
