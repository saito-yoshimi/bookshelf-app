<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class IsbnSearchTest extends TestCase
{
    public function test_isbn検索で書籍情報を取得できる(): void
    {
        Http::fake([
            'https://www.googleapis.com/books/v1/volumes*' => Http::response([
                'items' => [
                    [
                        'volumeInfo' => [
                            'title' => 'Laravel入門',
                            'authors' => ['山田太郎'],
                            'publishedDate' => '2024-01-01',
                            'description' => 'Laravel学習本',
                        ],
                    ],
                ],
            ], 200),
        ]);

        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->getJson(
                route('books.isbn', [
                    'isbn' => '9784295011036',
                ])
            );

        $response
            ->assertOk()
            ->assertJson([
                'title' => 'Laravel入門',
                'author' => '山田太郎',
                'isbn' => '9784295011036',
                'published_date' => '2024-01-01',
                'description' => 'Laravel学習本',
            ]);
    }

    public function test_存在しないisbnの場合は404を返す(): void
    {
        Http::fake([
            'https://www.googleapis.com/books/v1/volumes*' => Http::response([
                'items' => [],
            ], 200),
        ]);

        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->getJson(
                route('books.isbn', [
                    'isbn' => '9999999999999',
                ])
            );

        $response
            ->assertStatus(404)
            ->assertJson([
                'error' => '書籍が見つかりません',
            ]);
    }
}
