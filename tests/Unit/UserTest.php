<?php

namespace Tests\Unit;

use App\Models\Book;
use App\Models\ReadingPlan;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function test_ユーザーは複数の読書計画を持つ(): void
    {
        $user = User::factory()->create();

        ReadingPlan::factory()
            ->count(3)
            ->create([
                'user_id' => $user->id,
            ]);

        $this->assertCount(
            3,
            $user->readingPlans
        );
    }

    /** @test */
    public function test_ユーザーは複数のレビューを持つ(): void
    {
        $user = User::factory()->create();

        $book = Book::factory()->create();

        Review::factory()
            ->count(2)
            ->create([
                'user_id' => $user->id,
                'book_id' => $book->id,
            ]);

        $this->assertCount(
            2,
            $user->fresh()->reviews
        );
    }
}
