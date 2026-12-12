<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Genre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GenreFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_ジャンル一覧画面を表示できる(): void
    {
        $user = User::factory()->create();

        Genre::factory()->create([
            'name' => 'Laravel',
        ]);

        $response = $this
            ->actingAs($user)
            ->get('/genres');

        $response->assertOk();
        $response->assertSee('Laravel');
    }

    public function test_ジャンル詳細画面を表示できる(): void
    {
        $user = User::factory()->create();

        $genre = Genre::factory()->create([
            'name' => 'PHP',
        ]);

        $response = $this
            ->actingAs($user)
            ->get(route('genres.show', $genre));

        $response->assertOk();
    }

    public function test_ジャンル作成画面を表示できる(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get(route('genres.create'));

        $response->assertOk();
    }

    public function test_ジャンル登録できる(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->post(route('genres.store'), [
                'name' => 'Laravel',
            ]);

        $response->assertRedirect(
            route('genres.index')
        );

        $this->assertDatabaseHas('genres', [
            'name' => 'Laravel',
        ]);
    }

    public function test_ジャンル編集画面を表示できる(): void
    {
        $user = User::factory()->create();

        $genre = Genre::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get(route('genres.edit', $genre));

        $response->assertOk();
    }

    public function test_ジャンル更新できる(): void
    {
        $user = User::factory()->create();

        $genre = Genre::factory()->create([
            'name' => '旧ジャンル',
        ]);

        $response = $this
            ->actingAs($user)
            ->put(
                route('genres.update', $genre),
                [
                    'name' => '新ジャンル',
                ]
            );

        $response->assertRedirect(
            route('genres.index')
        );

        $this->assertDatabaseHas('genres', [
            'id' => $genre->id,
            'name' => '新ジャンル',
        ]);
    }

    public function test_書籍が紐付いていないジャンルは削除できる(): void
    {
        $user = User::factory()->create();

        $genre = Genre::factory()->create();

        $response = $this
            ->actingAs($user)
            ->delete(route('genres.destroy', $genre));

        $response->assertRedirect(
            route('genres.index')
        );

        $this->assertDatabaseMissing('genres', [
            'id' => $genre->id,
        ]);
    }

    public function test_書籍が紐付いているジャンルは削除できない(): void
    {
        $user = User::factory()->create();

        $genre = Genre::factory()->create();

        $book = Book::factory()->create();

        $book->genres()->attach($genre->id);

        $response = $this
            ->actingAs($user)
            ->delete(route('genres.destroy', $genre));

        $response->assertRedirect(
            route('genres.index')
        );

        $this->assertDatabaseHas('genres', [
            'id' => $genre->id,
        ]);
    }
}
