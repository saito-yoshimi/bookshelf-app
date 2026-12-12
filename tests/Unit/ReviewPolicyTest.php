<?php

namespace Tests\Unit;

use App\Models\Review;
use App\Models\User;
use App\Policies\ReviewPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_所有者は更新できる(): void
    {
        $user = User::factory()->create();

        $review = Review::factory()->create([
            'user_id' => $user->id,
        ]);

        $policy = new ReviewPolicy;

        $this->assertTrue(
            $policy->update($user, $review)
        );
    }

    public function test_他人は更新できない(): void
    {
        $user = User::factory()->create();

        $owner = User::factory()->create();

        $review = Review::factory()->create([
            'user_id' => $owner->id,
        ]);

        $policy = new ReviewPolicy;

        $this->assertFalse(
            $policy->update($user, $review)
        );
    }

    public function test_所有者は削除できる(): void
    {
        $user = User::factory()->create();

        $review = Review::factory()->create([
            'user_id' => $user->id,
        ]);

        $policy = new ReviewPolicy;

        $this->assertTrue(
            $policy->delete($user, $review)
        );
    }

    public function test_他人は削除できない(): void
    {
        $user = User::factory()->create();

        $owner = User::factory()->create();

        $review = Review::factory()->create([
            'user_id' => $owner->id,
        ]);

        $policy = new ReviewPolicy;

        $this->assertFalse(
            $policy->delete($user, $review)
        );
    }
}
