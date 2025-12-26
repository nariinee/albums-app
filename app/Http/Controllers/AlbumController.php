<?php

namespace App\Http\Controllers;

use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlbumController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $albums = Album::latest()->get();
        return view('albums.index', compact('albums'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('albums.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'artist' => 'required|string|max:255',
            'artist_russian' => 'nullable|string|max:255',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'duration' => 'required|string|max:50',
            'release_date' => 'required|date_format:d.m.Y',
            'description' => 'required|string',
            'genre' => 'required|string|max:100'
        ]);

        // Обработка загрузки изображения
        if ($request->hasFile('cover_image')) {
            $path = $request->file('cover_image')->store('albums', 'public');
            $validated['cover_image'] = $path;
        }

        Album::create($validated);

        return redirect()->route('albums.index')
            ->with('success', 'Альбом успешно создан!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Album $album)
    {
        return view('albums.show', compact('album'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Album $album)
    {
        return view('albums.edit', compact('album'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Album $album)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'artist' => 'required|string|max:255',
            'artist_russian' => 'nullable|string|max:255',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'duration' => 'required|string|max:50',
            'release_date' => 'required|date_format:d.m.Y',
            'description' => 'required|string',
            'genre' => 'required|string|max:100'
        ]);

        // Обработка загрузки изображения
        if ($request->hasFile('cover_image')) {
            // Удаляем старое изображение
            if ($album->cover_image) {
                Storage::disk('public')->delete($album->cover_image);
            }
            
            $path = $request->file('cover_image')->store('albums', 'public');
            $validated['cover_image'] = $path;
        }

        $album->update($validated);

        return redirect()->route('albums.index')
            ->with('success', 'Альбом успешно обновлен!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Album $album)
    {
        $album->delete();

        return redirect()->route('albums.index')
            ->with('success', 'Альбом успешно удален!');
    }

    /**
     * Force delete (для мягкого удаления)
     */
    public function forceDelete($id)
    {
        $album = Album::withTrashed()->findOrFail($id);
        $album->forceDelete();

        return redirect()->route('albums.index')
            ->with('success', 'Альбом окончательно удален!');
    }

    /**
     * Restore (восстановление после мягкого удаления)
     */
    public function restore($id)
    {
        $album = Album::withTrashed()->findOrFail($id);
        $album->restore();

        return redirect()->route('albums.index')
            ->with('success', 'Альбом восстановлен!');
    }
}