<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Favorite;
use App\Models\Review;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RankingFeatureTest extends TestCase
{
    use RefreshDatabase;

    /**
     * ランキング画面が表示できる
     */
    public function test_ランキング画面表示(): void
    {
        $response = $this->get('/ranking');

        $response->assertOk();
    }

    /**
     * お気に入り数順ランキング
     */
    public function test_お気に入り数順ランキング(): void
    {
        $book1 = Book::factory()->create([
            'title' => 'Laravel',
        ]);

        $book2 = Book::factory()->create([
            'title' => 'Python',
        ]);

        Favorite::factory()->count(5)->create([
            'book_id' => $book1->id,
        ]);

        Favorite::factory()->count(2)->create([
            'book_id' => $book2->id,
        ]);

        $response = $this->get('/ranking');

        $response->assertOk();

        $response->assertSeeInOrder([
            'Laravel',
            'Python',
        ]);
    }

    /**
     * 評価順ランキング
     */
    public function test_評価順ランキング(): void
    {
        $highBook = Book::factory()->create([
            'title' => '高評価本',
        ]);

        $lowBook = Book::factory()->create([
            'title' => '低評価本',
        ]);

        Review::factory()->create([
            'book_id' => $highBook->id,
            'rating' => 5,
        ]);

        Review::factory()->create([
            'book_id' => $lowBook->id,
            'rating' => 2,
        ]);

        $response = $this->get('/ranking?type=rating');

        $response->assertOk();

        $response->assertSeeInOrder([
            '高評価本',
            '低評価本',
        ]);
    }
}
