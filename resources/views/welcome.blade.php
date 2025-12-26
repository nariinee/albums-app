<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Albums App</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h2 class="h4 mb-0">🎵 Welcome to Albums App</h2>
                    </div>
                    <div class="card-body">
                        <p class="lead">This is a Laravel application with Vite and Bootstrap 5.</p>
                        
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="card custom-card mb-3">
                                    <div class="card-body">
                                        <h5 class="card-title">SCSS Styling</h5>
                                        <p class="card-text">Custom SCSS styles with Bootstrap 5 variables.</p>
                                        <button class="btn btn-primary" data-bs-toggle="tooltip" title="SCSS is awesome!">
                                            Test Tooltip
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card custom-card mb-3">
                                    <div class="card-body">
                                        <h5 class="card-title">JavaScript</h5>
                                        <p class="card-text">ES6 modules with Bootstrap JavaScript components.</p>
                                        <button class="btn btn-success" id="test-js">
                                            Test JavaScript
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="alert alert-info mt-4">
                            <h6>Build Information:</h6>
                            <ul class="mb-0">
                                <li>Laravel: {{ app()->version() }}</li>
                                <li>PHP: {{ PHP_VERSION }}</li>
                                <li>Environment: {{ app()->environment() }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            // Дополнительный JavaScript для страницы
            document.getElementById('test-js').addEventListener('click', function() {
                alert('JavaScript is working!');
            });
        </script>
    </div>
</body>
</html>