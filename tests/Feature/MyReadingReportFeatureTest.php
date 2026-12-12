<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Genre;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MyReadingMyReadingReportFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_マイ読書レポート画面を表示できる(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->get('/reports');

        $response->assertOk();
    }

    public function test_サマリー情報が表示される(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->get('/reports');

        $response->assertOk();

        $response->assertSee('総レビュー数');
        $response->assertSee('読了冊数');
        $response->assertSee('平均評価');
    }

    public function test_読了冊数が集計される(): void
    {
        $user = User::factory()->create();

        Book::factory()->count(3)->create([
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)
            ->get('/reports');

        $response->assertSee('3');
    }

    public function test_レビュー数が集計される(): void
    {
        $user = User::factory()->create();

        $book = Book::factory()->create([
            'user_id' => $user->id,
        ]);

        Review::factory()->count(5)->create([
            'user_id' => $user->id,
            'book_id' => $book->id,
        ]);

        $response = $this->actingAs($user)
            ->get('/reports');

        $response->assertSee('5');
    }

    public function test_平均評価が集計される(): void
    {
        $user = User::factory()->create();

        $book = Book::factory()->create([
            'user_id' => $user->id,
        ]);

        Review::factory()->create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'rating' => 5,
        ]);

        Review::factory()->create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'rating' => 3,
        ]);

        $response = $this->actingAs($user)
            ->get('/reports');

        $response->assertOk();

        $response->assertSee('4');
    }

    public function test_高評価書籍が集計される(): void
    {
        $user = User::factory()->create();

        $genre = Genre::factory()->create([
            'name' => 'Laravel',
        ]);

        $book = Book::factory()->create([
            'user_id' => $user->id,
            'title' => 'Laravel入門',
        ]);

        $book->genres()->attach($genre->id);

        Review::factory()->create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'rating' => 5,
        ]);

        $response = $this
            ->actingAs($user)
            ->get('/reports');

        $response->assertOk();

        $response->assertSee('Laravel入門');
    }
}
