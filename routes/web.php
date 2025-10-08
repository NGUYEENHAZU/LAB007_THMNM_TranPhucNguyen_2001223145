<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;
use App\Models\Article;

// 1. Route có tham số động 
Route::get('/articles/page/{page}', function ($page) { 
    return "Trang bài viết số: " . (int)$page; 
})->whereNumber('page')->name('articles.page'); 
 
// 2. Tham số tuỳ chọn + regex slug 
Route::get('/articles/slug/{slug?}', function ($slug = 'khong-co-slug') { 
    return "Slug: " . $slug; 
})->where('slug', '[a-z0-9-]+'); 
 
// 3. Route group với prefix 
Route::prefix('admin')->group(function () { 
    Route::get('/articles', fn() => 'Quản trị bài viết') 
         ->name('admin.articles.index'); 
});

Route::resource('articles', ArticleController::class);

Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create');

Route::get('/articles/show/{id}', function ($id) {
    $article = Article::findOrFail($id);
    return "Bài viết: {$article->id} - {$article->title}";
});