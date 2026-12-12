<?php

namespace Tests\Unit;

use App\Models\Book;
use App\Models\Genre;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GenreTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function test_ジャンルは複数の書籍を持つ(): void
    {
        $genre = Genre::factory()->create();
        $books = Book::factory()
            ->count(3)
            ->create();

        $genre->books()->attach(
            $books->pluck('id')
        );

        $this->assertCount(
            3,
            $genre->books
        );
    }
}
