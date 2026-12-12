<?php

namespace Tests\Unit;

use App\Http\Resources\ReviewResource;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_レビューリソースを変換できる(): void
    {
        $user = User::factory()->create();

        $review = Review::factory()->create([
            'user_id' => $user->id,
            'rating' => 5,
            'comment' => 'テストレビュー',
        ]);

        $resource = (new ReviewResource($review))
            ->toArray(request());

        $this->assertEquals(
            5,
            $resource['rating']
        );

        $this->assertEquals(
            'テストレビュー',
            $resource['comment']
        );
    }
}
