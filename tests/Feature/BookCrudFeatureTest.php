<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Genre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookCrudFeatureTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 一覧表示
     */
    public function test_書籍一覧表示(): void
    {
        Book::factory()->count(3)->create();

        $response = $this->get('/books');

        $response->assertOk();
    }

    /**
     * 詳細画面表示
     */
    public function test_書籍詳細表示(): void
    {
        $book = Book::factory()->create();

        $response = $this->get("/books/{$book->id}");

        $response->assertOk();
    }

    /**
     * 登録
     */
    public function test_ユーザーは書籍登録できる(): void
    {
        $user = User::factory()->create();

        $genre = Genre::factory()->create();

        $response = $this
            ->actingAs($user)
            ->post('/books', [
                'title' => 'Laravel入門',
                'author' => '山田太郎',
                'isbn' => '9784297130000',
                'published_date' => '2024-01-01',
                'description' => 'テスト用書籍',
                'image_url' => 'https://example.com/book.jpg',
                'genres' => [$genre->id],
            ]);

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('books', [
            'title' => 'Laravel入門',
        ]);
    }

    /**
     * 未ログイン
     */
    public function test_未ログインユーザーは登録できない(): void
    {
        $response = $this->post('/books', [
            'title' => 'Laravel',
        ]);

        $response->assertRedirect('/login');
    }

    /**
     * 所有者は編集できる
     */
    public function test_所有者は編集できる(): void
    {
        $user = User::factory()->create();

        $genre = Genre::factory()->create();

        $book = Book::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this
            ->actingAs($user)
            ->put(route('books.update', $book), [
                'title' => '更新後タイトル',
                'author' => $book->author,
                'isbn' => $book->isbn,
                'published_date' => '2024-01-01',
                'description' => '更新しました',
                'image_url' => 'https://example.com/test.jpg',
                'genres' => [$genre->id],
            ]);

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => '更新後タイトル',
        ]);
    }

    /**
     * 他人は編集できない
     */
    public function test_他人の書籍は編集できない(): void
    {
        $owner = User::factory()->create();

        $other = User::factory()->create();

        $genre = Genre::factory()->create();

        $book = Book::factory()->create([
            'user_id' => $owner->id,
        ]);

        $response = $this
            ->actingAs($other)
            ->put(route('books.update', $book), [
                'title' => '不正更新',
                'author' => $book->author,
                'isbn' => $book->isbn,
                'published_date' => '2024-01-01',
                'description' => '不正更新',
                'image_url' => 'https://example.com/test.jpg',
                'genres' => [$genre->id],
            ]);

        $response->assertForbidden();
    }

    /**
     * 所有者は削除できる
     */
    public function test_所有者は削除できる(): void
    {
        $user = User::factory()->create();

        $book = Book::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this
            ->actingAs($user)
            ->delete("/books/{$book->id}");

        $response->assertRedirect();

        $this->assertDatabaseMissing('books', [
            'id' => $book->id,
        ]);
    }

    /**
     * 他人は削除できない
     */
    public function test_他人の書籍は削除できない(): void
    {
        $owner = User::factory()->create();

        $other = User::factory()->create();

        $book = Book::factory()->create([
            'user_id' => $owner->id,
        ]);

        $response = $this
            ->actingAs($other)
            ->delete("/books/{$book->id}");

        $response->assertForbidden();
    }
}
