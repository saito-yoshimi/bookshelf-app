<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Book;
use App\Models\Genre;
use App\Services\GoogleBooksService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * 書籍一覧
     */
    public function index(Request $request)
    {
        $query = Book::query()
            ->with('genres')
            ->withAvg('reviews', 'rating');

        // キーワード検索
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;

            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhere('author', 'like', "%{$keyword}%");
            });
        }

        // ジャンル検索
        if ($request->filled('genre')) {
            $genreId = $request->genre;

            $query->whereHas('genres', function ($q) use ($genreId) {
                $q->where('genres.id', $genreId);
            });
        }

        // 並び順
        switch ($request->sort) {
            case 'oldest':
                $query->oldest();
                break;

            case 'title_asc':
                $query->orderBy('title', 'asc');
                break;

            case 'title_desc':
                $query->orderBy('title', 'desc');
                break;

            case 'rating':
                $query->orderByDesc('reviews_avg_rating');
                break;

            case 'newest':

            default:
                $query->latest();
                break;
        }

        $books = $query
            ->paginate(10)
            ->withQueryString();

        $genres = Genre::orderBy('name')->get();

        return view('books.index', compact(
            'books',
            'genres'
        ));
    }

    /**
     * 書籍詳細
     */
    public function show(string $id)
    {
        $book = Book::with([
            'genres',
            'reviews.user',
            'reviews.likedByUsers',
        ])
            ->withAvg('reviews', 'rating')
            ->findOrFail($id);

        return view('books.show', compact('book'));
    }

    /**
     * 書籍登録画面
     */
    public function create()
    {
        $genres = Genre::orderBy('name')->get();

        return view('books.create', compact('genres'));
    }

    /**
     * 書籍登録処理
     */
    public function store(
        StoreBookRequest $request
    ): RedirectResponse {
        $book = Book::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'author' => $request->author,
            'isbn' => $request->isbn,
            'published_date' => $request->published_date,
            'description' => $request->description,
            'image_url' => $request->image_url,
        ]);

        $book->genres()->sync($request->genres);

        return redirect()
            ->route('books.index')
            ->with(
                'success',
                '書籍を登録しました。'
            );
    }

    /**
     * 編集画面
     */
    public function edit(string $id)
    {
        $book = Book::with('genres')->findOrFail($id);
        $genres = Genre::orderBy('name')->get();

        return view('books.edit', compact('book', 'genres'));
    }

    /**
     * 更新処理
     */
    public function update(UpdateBookRequest $request, string $id)
    {
        $book = Book::findOrFail($id);

        $this->authorize('update', $book);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'published_date' => ['nullable', 'date'],
            'description' => ['nullable', 'string'],
            'image_url' => ['nullable', 'url', 'max:2048'],
            'genres' => ['nullable', 'array'],
            'genres.*' => ['exists:genres,id'],
        ]);

        $genreIds = $validated['genres'] ?? [];
        unset($validated['genres']);

        // 書籍情報を更新
        $book->update($validated);

        // ジャンルを更新
        $book->genres()->sync($genreIds);

        return redirect()
            ->route('books.show', $book)
            ->with('success', '書籍を更新しました。');
    }

    /**
     * 削除
     */
    public function destroy(string $id)
    {
        $book = Book::findOrFail($id);
        $this->authorize('delete', $book);

        // ジャンルとの関連を削除
        $book->genres()->detach();

        $book->delete();

        return redirect()
            ->route('books.index')
            ->with('success', '書籍を削除しました。');
    }

    public function search(
        string $isbn,
        GoogleBooksService $googleBooksService
    ) {
        $book = $googleBooksService->searchByIsbn($isbn);

        if (! $book) {
            return response()->json([
                'error' => '書籍が見つかりません',
            ], 404);
        }

        return response()->json([
            'title' => $book['title'] ?? '',
            'author' => $book['authors'] ?? '',
            'isbn' => $book['isbn'] ?? '',
            'published_date' => $book['published_date'] ?? '',
            'description' => $book['description'] ?? '',
        ]);
    }
}
