<?php

namespace Tests\Unit;

use App\Services\GoogleBooksService;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\TestCase;

class GoogleBooksServiceTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    public function test_google_apiエラー時は例外()
    {
        Http::fake([
            '*' => Http::response([
                'error' => [
                    'message' => 'API Error',
                ],
            ], 500),
        ]);

        $this->expectException(\Exception::class);

        app(GoogleBooksService::class)
            ->searchByIsbn('9781234567890');
    }
}
