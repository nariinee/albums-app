@extends('layouts.app')

@section('title', $album->title)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card">
            <div class="card-header bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="mb-0">{{ $album->title }}</h2>
                    <div class="btn-group">
                        <a href="{{ route('albums.edit', $album) }}" 
                           class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-pencil"></i> Редактировать
                        </a>
                        <form action="{{ route('albums.destroy', $album) }}" 
                              method="POST" 
                              class="d-inline"
                              onsubmit="return confirm('Удалить альбом?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-trash"></i> Удалить
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        @if($album->cover_image)
                        <img src="{{ Storage::url($album->cover_image) }}" 
                             class="img-fluid rounded mb-4" 
                             alt="{{ $album->title }}"
                             style="max-height: 400px; object-fit: cover;">
                        @else
                        <div class="bg-light d-flex align-items-center justify-content-center rounded mb-4" 
                             style="height: 400px;">
                            <span class="text-muted">Нет изображения</span>
                        </div>
                        @endif
                    </div>
                    
                    <div class="col-md-6">
                        <h4>Информация об альбоме</h4>
                        
                        <dl class="row">
                            <dt class="col-sm-4">Исполнитель:</dt>
                            <dd class="col-sm-8">
                                {{ $album->artist }}
                                @if($album->artist_russian)
                                <br><small class="text-muted">({{ $album->artist_russian }})</small>
                                @endif
                            </dd>
                            
                            <dt class="col-sm-4">Дата выпуска:</dt>
                            <dd class="col-sm-8">
                                {{ $album->release_date }}
                                <span class="popover-trigger ms-1" 
                                      data-bs-toggle="popover" 
                                      data-bs-title="Исторический контекст" 
                                      data-bs-content="Дата первого релиза альбома">
                                    <i class="bi bi-info-circle"></i>
                                </span>
                            </dd>
                            
                            <dt class="col-sm-4">Длительность:</dt>
                            <dd class="col-sm-8">{{ $album->duration }}</dd>
                            
                            <dt class="col-sm-4">Жанр:</dt>
                            <dd class="col-sm-8">
                                {{ $album->genre }}
                                <span class="popover-trigger ms-1" 
                                      data-bs-toggle="popover" 
                                      data-bs-title="Музыкальные стили" 
                                      data-bs-content="Основной музыкальный жанр альбома">
                                    <i class="bi bi-info-circle"></i>
                                </span>
                            </dd>
                        </dl>
                    </div>
                </div>
                
                <div class="mt-4">
                    <h5>Описание</h5>
                    <p class="lead">{{ $album->description }}</p>
                </div>
                
                <div class="mt-4">
                    <button type="button" 
                            class="btn btn-info" 
                            data-bs-toggle="popover" 
                            data-bs-title="Интересный факт" 
                            data-bs-content="Этот альбом является одним из самых популярных в своей категории!">
                        <i class="bi bi-lightbulb"></i> Интересный факт
                    </button>
                    
                    <a href="{{ route('albums.index') }}" class="btn btn-outline-primary ms-2">
                        <i class="bi bi-arrow-left"></i> Назад к списку
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection