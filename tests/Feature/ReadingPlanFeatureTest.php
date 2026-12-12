<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\ReadingPlan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReadingPlanFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_読書計画一覧画面表示(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/reading-plans')
            ->assertOk();
    }

    public function test_読書計画作成(): void
    {
        $user = User::factory()->create();

        $book = Book::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)
            ->post('/reading-plans', [
                'book_id' => $book->id,
                'target_date' => '2027-01-31',
            ]);

        $this->assertDatabaseCount('reading_plans', 1);

        $plan = ReadingPlan::first();

        $this->assertEquals($book->id, $plan->book_id);
        $this->assertEquals($user->id, $plan->user_id);
        $this->assertEquals(
            '2027-01-31',
            $plan->target_date->format('Y-m-d')
        );
    }

    public function test_読書計画更新(): void
    {
        $user = User::factory()->create();

        $plan = ReadingPlan::factory()->create([
            'user_id' => $user->id,
            'target_date' => '2027-01-31',
        ]);

        $this->actingAs($user)
            ->put("/reading-plans/{$plan->id}", [
                'target_date' => '2027-02-28',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('reading_plans', [
            'id' => $plan->id,
            'target_date' => '2027-02-28 00:00:00',
        ]);
    }

    public function test_読書計画削除(): void
    {
        $user = User::factory()->create();

        $plan = ReadingPlan::factory()->create([
            'user_id' => $user->id,
        ]);

        $this->actingAs($user)
            ->delete("/reading-plans/{$plan->id}")
            ->assertRedirect();

        $this->assertDatabaseMissing('reading_plans', [
            'id' => $plan->id,
        ]);
    }

    public function test_期限変更できる(): void
    {
        $user = User::factory()->create();

        $plan = ReadingPlan::factory()->create([
            'user_id' => $user->id,
            'target_date' => '2027-01-31',
        ]);

        $this->actingAs($user)
            ->put("/reading-plans/{$plan->id}", [
                'target_date' => '2027-03-31',
            ])
            ->assertRedirect();

        $plan->refresh();

        $this->assertEquals(
            '2027-03-31',
            $plan->target_date->format('Y-m-d')
        );
    }
}
