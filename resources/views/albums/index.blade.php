@extends('layouts.app')

@section('title', 'Музыкальные альбомы')

@section('content')
<div class="text-center mb-5">
    <h1 class="display-4 text-primary mb-3">Музыкальные альбомы</h1>
    <p class="lead text-muted">Коллекция лучших музыкальных альбомов</p>
    <a href="{{ route('albums.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Добавить альбом
    </a>
</div>

<!-- Сетка Bootstrap -->
<div class="row g-4">
    @forelse($albums as $album)
    <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-3">
        <div class="card album-card h-100">
            <div class="card-header">
                <h5 class="card-title mb-0">{{ $album->title }}</h5>
            </div>
            
            @if($album->cover_image)
            <img src="{{ Storage::url($album->cover_image) }}" 
                 class="card-img-top" 
                 alt="{{ $album->title }}"
                 style="height: 300px; object-fit: cover;"
                 onerror="this.src='https://via.placeholder.com/300x300/264653/e9c46a?text=No+Image'">
            @else
            <div class="card-img-top d-flex align-items-center justify-content-center bg-light" 
                 style="height: 300px;">
                <span class="text-muted">Нет изображения</span>
            </div>
            @endif
            
            <div class="card-body d-flex flex-column">
                <h6 class="card-subtitle mb-2">
                    {{ $album->artist }}
                    @if($album->artist_russian)
                    <small class="text-muted">({{ $album->artist_russian }})</small>
                    @endif
                </h6>
                
                @if($album->duration)
                <p class="card-text text-muted"><small>{{ $album->duration }}</small></p>
                @endif
                
                <p class="card-text flex-grow-1">
                    {{ $album->short_description ?? substr($album->description, 0, 100) . '...' }}
                </p>
                
                <div class="d-flex justify-content-between mt-auto">
                    <a href="{{ route('albums.show', $album) }}" 
                       class="btn btn-outline-primary">
                        <i class="bi bi-eye"></i> Подробнее
                    </a>
                    
                    <div class="btn-group">
                        <a href="{{ route('albums.edit', $album) }}" 
                           class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        
                        <form action="{{ route('albums.destroy', $album) }}" 
                              method="POST" 
                              class="d-inline"
                              onsubmit="return confirm('Удалить альбом?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-info text-center">
            <h4>Альбомов пока нет</h4>
            <p>Добавьте первый альбом!</p>
            <a href="{{ route('albums.create') }}" class="btn btn-primary">Добавить альбом</a>
        </div>
    </div>
    @endforelse
</div>

<!-- Toast уведомление -->
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="loadToast" class="toast" role="alert">
        <div class="toast-header">
            <div class="loading-spinner spinner-small me-2"></div>
            <strong class="me-auto">Загрузка</strong>
            <small class="text-muted">только что</small>
            <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
        </div>
        <div class="toast-body">
            <div class="d-flex align-items-center">
                <div class="loading-spinner spinner-large me-3"></div>
                <div>
                    <strong>Функционал временно недоступен</strong>
                    <div class="text-muted small">Пожалуйста, попробуйте позже</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Автоматическое скрытие алертов через 5 секунд
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            setTimeout(() => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }, 5000);
        });
    });
</script>
@endpush