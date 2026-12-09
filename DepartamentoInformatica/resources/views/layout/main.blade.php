<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Partilha de Equipamentos</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>

<header class="site-header">
    <nav class="navbar container">
        <a class="navbar-brand" href="/">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="logo-img">
        </a>

        <button class="navbar-toggler" type="button" aria-controls="menu" aria-expanded="false" aria-label="Abrir menu">
            &#9776;
        </button>

        <div class="navbar-menu" id="menu">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="/">Início</a></li>
                <li class="nav-item"><a class="nav-link" href="/equipamentos">Equipamentos</a></li>
                <li class="nav-item"><a class="nav-link" href="/reservas">Reservas</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('categorias.index') }}">Categorias</a></li>
                @can('administrar')
                    <li class="nav-item"><a class="nav-link" href="{{ route('utilizadores.index') }}">Utilizadores</a></li>
                @endcan
                @can('gerir-equipamentos')
                    <li class="nav-item"><a class="nav-link" href="/reservas">gerir</a></li>
                @endcan
                <li class="nav-item">
                    <a class="nav-link" href="/login">Login</a>
                    <span class="nav-separator">|</span>
                    <a class="nav-link" href="/register">Registar</a>
                </li>
            </ul>
        </div>
    </nav>
</header>

<main class="container">
    @yield('content')
</main>

<footer class="site-footer">
    &copy; {{ date('Y') }} Partilha de Equipamentos
</footer>

<script>
    // Mobile menu toggle (replaces Bootstrap JS)
    const toggler = document.querySelector('.navbar-toggler');
    const menu = document.getElementById('menu');
    toggler.addEventListener('click', () => {
        const open = menu.classList.toggle('open');
        toggler.setAttribute('aria-expanded', open);
    });
</script>
</body>
</html>
