<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/welcome', function () {
    return "!!!!!!НА!!!!!!";
});
Route::get('/Hi', function () {
    return "Привет, группа 1932с";
});
Route::get('/posts', function () {
    return "Список постов";
});
Route::get('/posts/{id}', function ($id) {
    return "Пост номер " . $id;
}) -> where('page', '[0-9]+');
Route::get('/page/{page?}', function ($page = 1487.99) {
   return"Страница номер " . $page;
}) -> where('page', '[0-9]+');

Route::get('/news/5', function () {
    return redirect()->route('news');
});

Route::get('/news/{id?}', function ($id=1) {
    return "Новость номер ". $id;
})-> name('news');
//-> whereNumber('id') - ограничение по цифрам
//-> whereAlpha('id') - ограничение по буквам
//-> whereAlphaNumeric('id') - ограничение по цифрам и буквам

Route::prefix('blog')->group(function () {
    Route::get('/post/all', function () {
        return 'all';
    });
    Route::get('/post/{id}', function ($id) {
        return $id;
    });
});
