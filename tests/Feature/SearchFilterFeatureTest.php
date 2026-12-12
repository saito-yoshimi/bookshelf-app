<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Genre;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchFilterFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_タイトル検索ができる(): void
    {
        Book::factory()->create([
            'title' => 'Laravel入門',
        ]);

        Book::factory()->create([
            'title' => 'Python入門',
        ]);

        $response = $this->get('/books?keyword=Laravel');

        $response->assertStatus(200);
        $response->assertSee('Laravel入門');
        $response->assertDontSee('Python入門');
    }

    public function test_ジャンル検索ができる(): void
    {
        $genre = Genre::factory()->create();

        $book = Book::factory()->create([
            'title' => 'Laravel実践',
        ]);

        $book->genres()->attach($genre);

        $response = $this->get(
            '/books?genre='.$genre->id
        );

        $response->assertStatus(200);
        $response->assertSee('Laravel実践');
    }

    public function test_検索結果が存在しない場合(): void
    {
        Book::factory()->create([
            'title' => 'Laravel入門',
        ]);

        $response = $this->get('/books?keyword=Java');

        $response->assertStatus(200);
        $response->assertDontSee('Laravel入門');
    }
}
