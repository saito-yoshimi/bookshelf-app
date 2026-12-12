<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\RankingController;
use App\Http\Controllers\ReadingPlanController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// ログイン実行
Route::post('/login', [LoginController::class, 'login']);

// 会員登録実行
Route::post('/register', [LoginController::class, 'store'])
    ->name('register');

// 書籍一覧
Route::get('/books', [BookController::class, 'index'])
    ->name('books.index');

// 書籍詳細
Route::get('/books/{book}', [BookController::class, 'show'])
    ->whereNumber('book')
    ->name('books.show');

// ランキング
Route::get('/ranking', [RankingController::class, 'index'])
    ->name('ranking.index');

Route::middleware(['auth'])->group(function () {

    // ISBN検索
    Route::get(
        '/books/isbn/{isbn}',
        [BookController::class, 'search']
    )->name('books.isbn');

    // 書籍登録
    Route::get('/books/create', [BookController::class, 'create'])
        ->name('books.create');

    Route::post('/books', [BookController::class, 'store'])
        ->name('books.store');

    // 編集
    Route::get('/books/{book}/edit', [BookController::class, 'edit'])
        ->whereNumber('book')
        ->name('books.edit');

    Route::put('/books/{book}', [BookController::class, 'update'])
        ->whereNumber('book')
        ->name('books.update');

    Route::delete('/books/{book}', [BookController::class, 'destroy'])
        ->whereNumber('book')
        ->name('books.destroy');

    // お気に入り
    Route::get('/favorites', [FavoriteController::class, 'index'])
        ->name('favorites.index');

    Route::post(
        '/favorites/{book}/toggle',
        [FavoriteController::class, 'toggle']
    )->name('favorites.toggle');

    // ジャンル管理
    Route::resource('genres', GenreController::class);

    // レビュー
    Route::post(
        '/reviews/{review}/like',
        [ReviewController::class, 'like']
    )->name('reviews.like');

    Route::post(
        '/books/{book}/reviews',
        [ReviewController::class, 'store']
    )->name('reviews.store');

    Route::resource('reviews', ReviewController::class)
        ->except(['store']);

    // マイレポート
    Route::get(
        '/reports',
        [ReportController::class, 'index']
    )->name('reports.index');

    // 読書計画
    Route::resource('reading-plans', ReadingPlanController::class)
        ->except(['show']);

    Route::post(
        'reading-plans/{readingPlan}/complete',
        [ReadingPlanController::class, 'complete']
    )->name('reading-plans.complete');

    // 通知一覧
    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    // ブラウザ通知用（未読通知取得）
    Route::get('/notifications/unread', [NotificationController::class, 'unread'])
        ->name('notifications.unread');

    // 個別既読
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])
        ->name('notifications.read');

    // 一括既読
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.readAll');

});
