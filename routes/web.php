<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlbumController;

// Главная страница
Route::get('/', function () {
    return view('welcome');
});

// Ресурсные маршруты для альбомов
Route::resource('albums', AlbumController::class);

// Дополнительные маршруты для мягкого удаления
Route::get('/albums/trashed', [AlbumController::class, 'trashed'])->name('albums.trashed');
Route::patch('/albums/{id}/restore', [AlbumController::class, 'restore'])->name('albums.restore');
Route::delete('/albums/{id}/force-delete', [AlbumController::class, 'forceDelete'])->name('albums.force-delete');