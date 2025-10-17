<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Grupos Econômicos</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body>
    <!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">
            🏢 Gestão Grupos Econômicos
        </a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="{{ route('grupo-economico.index') }}">Grupos</a>
            <a class="nav-link" href="{{ route('bandeira.index') }}">Bandeiras</a>
            <a class="nav-link" href="{{ route('unidade.index') }}">Unidades</a>
            <a class="nav-link" href="{{ route('colaborador.index') }}">Colaboradores</a>
            <a class="nav-link" href="{{ route('relatorio.colaboradores') }}">📊 Relatórios</a>
        </div>
    </div>
</nav>

    <!-- Page Content -->
    <main class="container py-4">
        {{ $slot }}
    </main>

    @livewireScripts
</body>
</html>
