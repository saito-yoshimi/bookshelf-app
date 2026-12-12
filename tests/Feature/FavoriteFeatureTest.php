<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FavoriteFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_お気に入り登録できる()
    {
        $user = User::factory()->create();

        $book = Book::factory()->create();

        $response = $this
            ->actingAs($user)
            ->post("/favorites/{$book->id}/toggle");

        $response->assertRedirect();

        $this->assertDatabaseHas('favorites', [
            'user_id' => $user->id,
            'book_id' => $book->id,
        ]);
    }

    public function test_お気に入り解除できる()
    {
        $user = User::factory()->create();

        $book = Book::factory()->create();

        // 事前にお気に入り登録
        $this->actingAs($user)
            ->post("/favorites/{$book->id}/toggle");

        $this->assertDatabaseHas('favorites', [
            'user_id' => $user->id,
            'book_id' => $book->id,
        ]);

        // 再度 toggle して解除
        $response = $this
            ->actingAs($user)
            ->post("/favorites/{$book->id}/toggle");

        $response->assertRedirect();

        $this->assertDatabaseMissing('favorites', [
            'user_id' => $user->id,
            'book_id' => $book->id,
        ]);
    }
}
