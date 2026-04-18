<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::livewire('/articles', 'pages::articles.index')->name('articles.index');
Route::livewire('/articles/create', 'pages::articles.create')->name('articles.create');
Route::livewire('/articles/update/{articleId}', 'pages::articles.update')->name('articles.update');