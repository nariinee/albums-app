<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Albums App')</title>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    
    <!-- Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @stack('styles')
</head>
<body>
    <!-- Навбар Bootstrap -->
    <nav class="navbar navbar-expand-lg custom-navbar">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
                <img src="{{ asset('storage/images/vinyl.png') }}" 
                     alt="logo" 
                     width="30" 
                     height="30" 
                     class="me-2 rounded"
                     onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzAiIGhlaWdodD0iMzAiIHZpZXdCb3g9IjAgMCAzMCAzMCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMzAiIGhlaWdodD0iMzAiIGZpbGw9IiMyNjQ2NTMiLz48Y2lyY2xlIGN4PSIxNSIgY3k9IjE1IiByPSIxMCIgZmlsbD0iI2U5YzQ2YSIvPjxjaXJjbGUgY3g9IjE1IiBjeT0iMTUiIHI9IjMiIGZpbGw9IiNmOGY5ZmEiLz48L3N2Zz4='">
                <span class="fw-bold">Музыкальные альбомы</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('albums.index') }}">Альбомы</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('albums.create') }}">Добавить альбом</a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="nav-link btn btn-link">Выйти</button>
                            </form>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="container my-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        
        @yield('content')
    </main>

    <!-- Футер -->
    <footer class="footer-custom py-4 mt-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <span class="text-muted">{{ config('app.name', 'Albums App') }} &copy; {{ date('Y') }}</span>
                <div>
                    <span class="text-muted me-3">Арутюнян Н.П.</span>
                    <a href="https://vk.com/enirrans" class="me-3 social-icon">
                        <img src="https://cdn-icons-png.freepik.com/256/733/733639.png" 
                             alt="VK" 
                             width="30" 
                             height="30">
                    </a>
                    <a href="https://t.me/enirran" target="_blank" class="social-icon">
                        <img src="https://cdn-icons-png.freepik.com/512/6422/6422206.png" 
                             alt="Telegram" 
                             width="30" 
                             height="30">
                    </a>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>