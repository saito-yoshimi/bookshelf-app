<?php

namespace Tests\Feature\Api;

use App\Models\Book;
use App\Models\Genre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BookApiFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_書籍一覧_ap_i取得()
    {
        Book::factory()->count(3)->create();

        $response = $this->getJson('/api/v1/books');

        $response
            ->assertOk()
            ->assertJsonCount(3);
    }

    public function test_書籍詳細_ap_i取得()
    {
        $book = Book::factory()->create([
            'title' => 'Laravel実践',
        ]);

        $response = $this->getJson(
            "/api/v1/books/{$book->id}"
        );

        $response
            ->assertOk()
            ->assertJsonFragment([
                'title' => 'Laravel実践',
            ]);
    }

    public function test_存在しない書籍は404()
    {
        $this->getJson('/api/v1/books/999')
            ->assertNotFound();
    }

    public function test_認証済みユーザーは書籍登録できる()
    {
        Sanctum::actingAs(
            User::factory()->create()
        );

        $genre = Genre::factory()->create();

        $response = $this->postJson('/api/v1/books', [
            'title' => 'Laravel入門',
            'author' => '山田太郎',
            'isbn' => '9784295011036',
            'published_date' => '2024-01-01',
            'description' => 'テスト書籍',
            'genres' => [$genre->id],
        ]);

        $response->assertCreated();

        $this->assertDatabaseHas('books', [
            'title' => 'Laravel入門',
        ]);
    }

    public function test_未認証ユーザーは書籍登録できない()
    {
        $response = $this->postJson('/api/v1/books', [
            'title' => 'Laravel入門',
        ]);

        $response->assertUnauthorized();
    }

    public function test_認証済みユーザーは書籍更新できる()
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $genre = Genre::factory()->create();

        $book = Book::factory()->create([
            'user_id' => $user->id,
            'isbn' => '9784295011036',
        ]);

        $response = $this->putJson(
            "/api/v1/books/{$book->id}",
            [
                'title' => '更新後タイトル',
                'author' => $book->author,
                'isbn' => $book->isbn,
                'published_date' => $book->published_date,
                'description' => $book->description,
                'genres' => [$genre->id],
            ]
        );

        $response->assertOk();

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => '更新後タイトル',
        ]);
    }

    public function test_認証済みユーザーは書籍削除できる()
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $book = Book::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this->deleteJson(
            "/api/v1/books/{$book->id}"
        );

        $response->assertNoContent();

        $this->assertDatabaseMissing('books', [
            'id' => $book->id,
        ]);
    }

    public function test_バリデーションエラーを返す()
    {
        Sanctum::actingAs(
            User::factory()->create()
        );

        $response = $this->postJson(
            '/api/v1/books',
            []
        );

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors([
                'title',
                'author',
                'isbn',
                'published_date',
                'genres',
            ]);
    }
}
