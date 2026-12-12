<?php

namespace Tests\Feature\Api;

use App\Enums\ReadingPlanStatus;
use App\Models\Book;
use App\Models\Genre;
use App\Models\ReadingPlan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BookApiSanctumFeatureTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 未認証では登録できない
     */
    public function test_未認証では書籍登録できない(): void
    {
        $response = $this->postJson('/api/v1/books', [
            'title' => 'Laravel入門',
        ]);

        $response->assertStatus(401);
    }

    /**
     * 認証済みユーザーは登録できる
     */
    public function test_認証済みユーザーは書籍登録できる()
    {
        Sanctum::actingAs(
            User::factory()->create()
        );

        $genre = Genre::factory()->create();

        $response = $this->postJson('/api/v1/books', [
            'title' => 'Laravel入門',
            'author' => '山田太郎',
            'isbn' => '9781234567890',
            'published_date' => '2024-01-01',
            'description' => 'テスト書籍',
            'genres' => [$genre->id],
        ]);

        $response->assertCreated();

        $this->assertDatabaseHas('books', [
            'title' => 'Laravel入門',
        ]);
    }

    /**
     * 所有者は更新できる
     */
    public function test_所有者は更新できる()
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $genre = Genre::factory()->create();

        $book = Book::factory()->create([
            'user_id' => $user->id,
            'isbn' => '9781111111111',
        ]);

        $response = $this->putJson(
            "/api/v1/books/{$book->id}",
            [
                'title' => '変更後タイトル',
                'author' => $book->author,
                'isbn' => $book->isbn,
                'published_date' => $book->published_date,
                'description' => $book->description,
                'genres' => [$genre->id],
            ]
        );

        $response->assertOk();

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => '変更後タイトル',
        ]);
    }

    /**
     * 他人の書籍は更新できない
     */
    public function test_他人の書籍は更新できない()
    {
        $owner = User::factory()->create();

        $otherUser = User::factory()->create();

        Sanctum::actingAs($otherUser);

        $genre = Genre::factory()->create();

        $book = Book::factory()->create([
            'user_id' => $owner->id,
            'isbn' => '9782222222222',
        ]);

        $response = $this->putJson(
            "/api/v1/books/{$book->id}",
            [
                'title' => '不正更新',
                'author' => $book->author,
                'isbn' => $book->isbn,
                'published_date' => $book->published_date,
                'description' => $book->description,
                'genres' => [$genre->id],
            ]
        );

        $response->assertForbidden();
    }

    /**
     * 所有者は削除できる
     */
    public function test_所有者は削除できる()
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $book = Book::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this->deleteJson(
            "/api/v1/books/{$book->id}"
        );

        $response->assertNoContent();

        $this->assertDatabaseMissing('books', [
            'id' => $book->id,
        ]);
    }

    /**
     * 他人の書籍は削除できない
     */
    public function test_他人の書籍は削除できない(): void
    {
        $owner = User::factory()->create();

        $other = User::factory()->create();

        Sanctum::actingAs($other);

        $book = Book::factory()->create([
            'user_id' => $owner->id,
        ]);

        $response = $this->deleteJson(
            "/api/v1/books/{$book->id}"
        );

        $response->assertStatus(403);
    }

    public function test_過去日は期限変更できない(): void
    {
        $user = User::factory()->create();

        $plan = ReadingPlan::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)
            ->from('/reading-plans')
            ->put("/reading-plans/{$plan->id}", [
                'target_date' => now()->subDay()->format('Y-m-d'),
            ]);

        $response->assertSessionHasErrors([
            'target_date',
        ]);
    }

    public function test_期限未入力はエラー(): void
    {
        $user = User::factory()->create();

        $plan = ReadingPlan::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)
            ->put("/reading-plans/{$plan->id}", [
                'target_date' => '',
            ]);

        $response->assertSessionHasErrors([
            'target_date',
        ]);
    }

    public function test_他人の読書計画は期限変更できない(): void
    {
        $owner = User::factory()->create();

        $otherUser = User::factory()->create();

        $plan = ReadingPlan::factory()->create([
            'user_id' => $owner->id,
        ]);

        $this->actingAs($otherUser)
            ->put("/reading-plans/{$plan->id}", [
                'target_date' => '2027-05-01',
            ])
            ->assertForbidden();
    }

    public function test_読書計画を完了にできる(): void
    {
        $user = User::factory()->create();

        $plan = ReadingPlan::factory()->create([
            'user_id' => $user->id,
            'status' => ReadingPlanStatus::Planned,
        ]);

        $this->actingAs($user)
            ->post("/reading-plans/{$plan->id}/complete")
            ->assertRedirect();

        $this->assertDatabaseHas('reading_plans', [
            'id' => $plan->id,
            'status' => ReadingPlanStatus::Completed->value,
        ]);
    }
}
