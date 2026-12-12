<?php

namespace Tests\Feature;

use App\Models\Book;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SortFeatureTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 新着順
     */
    public function test_新着順ソート(): void
    {
        $oldBook = Book::factory()->create([
            'title' => '古い本',
            'created_at' => now()->subDays(5),
        ]);

        $newBook = Book::factory()->create([
            'title' => '新しい本',
            'created_at' => now(),
        ]);

        $response = $this->get('/books?sort=newest');

        $response->assertStatus(200);

        $books = $response->viewData('books');

        $this->assertEquals(
            $newBook->id,
            $books->first()->id
        );
    }

    /**
     * 古い順
     */
    public function test_古い順ソート(): void
    {
        $oldBook = Book::factory()->create([
            'created_at' => now()->subDays(10),
        ]);

        $newBook = Book::factory()->create([
            'created_at' => now(),
        ]);

        $response = $this->get('/books?sort=oldest');

        $books = $response->viewData('books');

        $this->assertEquals(
            $oldBook->id,
            $books->first()->id
        );
    }

    /**
     * タイトル昇順
     */
    public function test_タイトル昇順ソート(): void
    {
        $bookB = Book::factory()->create([
            'title' => 'Laravel',
        ]);

        $bookA = Book::factory()->create([
            'title' => 'Docker',
        ]);

        $response = $this->get('/books?sort=title_asc');

        $books = $response->viewData('books');

        $this->assertEquals(
            $bookA->id,
            $books->first()->id
        );
    }

    /**
     * タイトル降順
     */
    public function test_タイトル降順ソート(): void
    {
        Book::factory()->create([
            'title' => 'Docker',
        ]);

        $laravel = Book::factory()->create([
            'title' => 'Laravel',
        ]);

        $response = $this->get('/books?sort=title_desc');

        $books = $response->viewData('books');

        $this->assertEquals(
            $laravel->id,
            $books->first()->id
        );
    }
}
