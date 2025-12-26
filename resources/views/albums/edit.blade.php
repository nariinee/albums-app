@extends('layouts.app')

@section('title', isset($album) ? 'Редактирование альбома' : 'Добавление альбома')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">{{ isset($album) ? 'Редактирование альбома' : 'Добавление нового альбома' }}</h4>
            </div>
            <div class="card-body">
                <form action="{{ isset($album) ? route('albums.update', $album) : route('albums.store') }}" 
                      method="POST" 
                      enctype="multipart/form-data">
                    @csrf
                    @if(isset($album))
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <label for="title" class="form-label">Название альбома *</label>
                        <input type="text" 
                               class="form-control @error('title') is-invalid @enderror" 
                               id="title" 
                               name="title" 
                               value="{{ old('title', $album->title ?? '') }}"
                               required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="artist" class="form-label">Исполнитель (англ.) *</label>
                            <input type="text" 
                                   class="form-control @error('artist') is-invalid @enderror" 
                                   id="artist" 
                                   name="artist" 
                                   value="{{ old('artist', $album->artist ?? '') }}"
                                   required>
                            @error('artist')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="artist_russian" class="form-label">Исполнитель (рус.)</label>
                            <input type="text" 
                                   class="form-control @error('artist_russian') is-invalid @enderror" 
                                   id="artist_russian" 
                                   name="artist_russian" 
                                   value="{{ old('artist_russian', $album->artist_russian ?? '') }}">
                            @error('artist_russian')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="release_date" class="form-label">Дата выпуска *</label>
                            <input type="text" 
                                   class="form-control @error('release_date') is-invalid @enderror" 
                                   id="release_date" 
                                   name="release_date" 
                                   placeholder="дд.мм.гггг"
                                   value="{{ old('release_date', isset($album) && $album->release_date ? \Carbon\Carbon::parse($album->release_date)->format('d.m.Y') : '') }}"
                                   required>
                            @error('release_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="duration" class="form-label">Длительность *</label>
                            <input type="text" 
                                   class="form-control @error('duration') is-invalid @enderror" 
                                   id="duration" 
                                   name="duration" 
                                   placeholder="45 мин 31 сек"
                                   value="{{ old('duration', $album->duration ?? '') }}"
                                   required>
                            @error('duration')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="genre" class="form-label">Жанр *</label>
                        <input type="text" 
                               class="form-control @error('genre') is-invalid @enderror" 
                               id="genre" 
                               name="genre" 
                               value="{{ old('genre', $album->genre ?? '') }}"
                               required>
                        @error('genre')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="cover_image" class="form-label">Обложка альбома</label>
                        <input type="file" 
                               class="form-control @error('cover_image') is-invalid @enderror" 
                               id="cover_image" 
                               name="cover_image" 
                               accept="image/*">
                        @error('cover_image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        
                        @if(isset($album) && $album->cover_image)
                        <div class="mt-2">
                            <p>Текущее изображение:</p>
                            <img src="{{ Storage::url($album->cover_image) }}" 
                                 alt="Обложка" 
                                 class="img-thumbnail" 
                                 style="max-height: 150px;">
                        </div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Описание *</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" 
                                  name="description" 
                                  rows="5"
                                  required>{{ old('description', $album->description ?? '') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('albums.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Назад
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> 
                            {{ isset($album) ? 'Обновить' : 'Создать' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection