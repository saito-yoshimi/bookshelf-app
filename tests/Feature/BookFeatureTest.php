<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Genre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_書籍登録できる()
    {
        $user = User::factory()->create();
        $genre = Genre::factory()->create();

        $response = $this
            ->actingAs($user)
            ->post('/books', [
                'title' => 'Laravel入門',
                'author' => '山田太郎',
                'isbn' => '9781234567890',
                'published_date' => now()->toDateString(),
                'genres' => [$genre->id],
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('books', [
            'title' => 'Laravel入門',
        ]);
    }

    public function test_自分の書籍を更新できる()
    {
        $user = User::factory()->create();
        $genre = Genre::factory()->create();

        $book = Book::factory()->create([
            'user_id' => $user->id,
            'isbn' => '9781234567890',
        ]);

        $response = $this
            ->actingAs($user)
            ->put("/books/{$book->id}", [
                'title' => '更新後タイトル',
                'author' => '更新後著者',
                'isbn' => '9781234567890',
                'published_date' => now()->toDateString(),
                'genres' => [$genre->id],
            ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect();

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => '更新後タイトル',
        ]);
    }

    public function test_自分の書籍を削除できる()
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

    public function test_他人の書籍は編集できない()
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $genre = Genre::factory()->create();

        $book = Book::factory()->create([
            'user_id' => $owner->id,
            'isbn' => '9781234567890',
        ]);

        $response = $this
            ->actingAs($other)
            ->put("/books/{$book->id}", [
                'title' => '不正更新',
                'author' => '著者',
                'isbn' => '9781234567890',
                'published_date' => now()->toDateString(),
                'genres' => [$genre->id],
            ]);

        $response->assertForbidden();
    }
}
