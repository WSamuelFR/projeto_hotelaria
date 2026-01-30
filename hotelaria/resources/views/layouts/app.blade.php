<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel da Serra - @yield('title')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        /* Cole aqui o CSS customizado que você tinha no header.php original */
        body { background-color: #1a1a1a; color: #fff; }
        .sidebar { min-height: 100vh; width: 250px; }
        .main-content { flex-grow: 1; background: #212529; }
    </style>
    @stack('styles')
</head>
<body>
    <div class="d-flex">
        @include('layouts.partials.sidebar')

        <div class="main-content">
            <nav class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom border-secondary p-3">
                <span class="navbar-brand mb-0 h1">Painel Administrativo</span>
            </nav>

            <div class="p-4">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>