<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_レビュー投稿できる()
    {
        $user = User::factory()->create();
        $book = Book::factory()->create();

        $response = $this
            ->actingAs($user)
            ->post("/books/{$book->id}/reviews", [
                'rating' => 5,
                'comment' => '面白かった',
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('reviews', [
            'book_id' => $book->id,
            'user_id' => $user->id,
            'rating' => 5,
            'comment' => '面白かった',
        ]);
    }

    public function test_レビュー一覧表示できる()
    {
        $book = Book::factory()->create();

        Review::factory()->create([
            'book_id' => $book->id,
            'comment' => 'レビュー１',
        ]);

        $response = $this->get("/books/{$book->id}");

        $response->assertOk();
        $response->assertSee('レビュー１');
    }

    public function test_レビュー更新できる()
    {
        $user = User::factory()->create();

        $review = Review::factory()->create([
            'user_id' => $user->id,
            'rating' => 3,
            'comment' => '更新前',
        ]);

        $response = $this
            ->actingAs($user)
            ->put("/reviews/{$review->id}", [
                'rating' => 5,
                'comment' => '更新後',
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('reviews', [
            'id' => $review->id,
            'rating' => 5,
            'comment' => '更新後',
        ]);
    }

    public function test_レビュー削除できる()
    {
        $user = User::factory()->create();

        $review = Review::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this
            ->actingAs($user)
            ->delete("/reviews/{$review->id}");

        $response->assertRedirect();

        $this->assertDatabaseMissing('reviews', [
            'id' => $review->id,
        ]);
    }

    public function test_他人のレビューは編集できない()
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $review = Review::factory()->create([
            'user_id' => $owner->id,
        ]);

        $response = $this
            ->actingAs($other)
            ->put("/reviews/{$review->id}", [
                'rating' => 1,
                'comment' => '不正更新',
            ]);

        $response->assertForbidden();

        $this->assertDatabaseMissing('reviews', [
            'id' => $review->id,
            'rating' => 1,
            'comment' => '不正更新',
        ]);
    }

    public function test_他人のレビューは削除できない()
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $review = Review::factory()->create([
            'user_id' => $owner->id,
        ]);

        $response = $this
            ->actingAs($other)
            ->delete("/reviews/{$review->id}");

        $response->assertForbidden();

        $this->assertDatabaseHas('reviews', [
            'id' => $review->id,
        ]);
    }
}
