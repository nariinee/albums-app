<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlbumController;

// Главная страница теперь ведет на альбомы
Route::get('/', function () {
    return redirect()->route('albums.index');
});

// Ресурсные маршруты для альбомов
Route::resource('albums', AlbumController::class);

// Дополнительные маршруты для мягкого удаления
Route::get('/albums/trashed', [AlbumController::class, 'trashed'])->name('albums.trashed');
Route::patch('/albums/{id}/restore', [AlbumController::class, 'restore'])->name('albums.restore');
Route::delete('/albums/{id}/force-delete', [AlbumController::class, 'forceDelete'])->name('albums.force-delete');


Route::get('/test', function () {
    // Проверка БД
    $hasTable = \Illuminate\Support\Facades\Schema::hasTable('albums');
    
    // Проверка модели
    $count = \App\Models\Album::count();
    
    // Проверка стилей
    $cssExists = file_exists(public_path('build/manifest.json'));
    
    dd('Шаблон test.blade.php должен быть в resources/views/');
});

Route::get('/test-albums', function () {
    $albums = \App\Models\Album::all();
    return view('albums.test', compact('albums'));
});