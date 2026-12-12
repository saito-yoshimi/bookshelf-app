<?php

namespace Tests\Unit;

use App\Models\Book;
use App\Models\ReadingPlan;
use App\Models\Review;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function test_書籍は複数のレビューを持つ(): void
    {
        $book = Book::factory()->create();

        Review::factory()
            ->count(3)
            ->create([
                'book_id' => $book->id,
            ]);

        $this->assertCount(3, $book->reviews);
    }

    /** @test */
    public function test_書籍は複数の読書計画を持つ(): void
    {
        $book = Book::factory()->create();

        ReadingPlan::factory()
            ->count(2)
            ->create([
                'book_id' => $book->id,
            ]);

        $this->assertCount(2, $book->readingPlans);
    }
}
