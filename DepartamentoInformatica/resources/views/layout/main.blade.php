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
        {{-- Logotipo da Universidade dos Açores (volta à página inicial) --}}
        <a class="navbar-brand" href="{{ route('inicio') }}">
            <img src="{{ asset('images/logo.png') }}" alt="Universidade dos Açores" class="logo-img">
        </a>

        {{-- Sem sessão: só o logotipo e Login | Registar --}}
        @guest
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('login') }}">Login</a>
                    <span class="nav-separator">|</span>
                    <a class="nav-link" href="{{ route('register') }}">Registar</a>
                </li>
            </ul>
        @endguest

        {{-- Com sessão (Utilizador, Gestor ou Administrador): menu completo --}}
        @auth
            <button class="navbar-toggler" type="button" aria-controls="menu" aria-expanded="false" aria-label="Abrir menu">
                &#9776;
            </button>

            <div class="navbar-menu" id="menu">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="{{ route('inicio') }}">Início</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('equipamentos.index') }}">Equipamentos</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('reservas.index') }}">Reservas</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('categorias.index') }}">Categorias</a></li>
                    @can('administrar')
                        <li class="nav-item"><a class="nav-link" href="{{ route('dashboard.index') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('utilizadores.index') }}">Utilizadores</a></li>
                    @endcan
                    @can('gerir-equipamentos')
                        <li class="nav-item"><a class="nav-link" href="{{ route('emprestimos.index') }}">Empréstimos</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('indisponibilidades.index') }}">Indisponibilidades</a></li>
                    @endcan

                    {{-- Nome do utilizador + Sair (rota POST "logout" do Fortify) --}}
                    <li class="nav-item">
                        <span class="nav-utilizador">{{ auth()->user()->name }}</span>
                        <span class="nav-separator">|</span>
                        <form method="POST" action="{{ route('logout') }}" class="nav-logout">
                            @csrf
                            <button type="submit" class="nav-link">Sair</button>
                        </form>
                    </li>
                </ul>
            </div>
        @endauth
    </nav>
</header>

<main class="container">
    @yield('content')
</main>

<footer class="site-footer">
    &copy; {{ date('Y') }} Partilha de Equipamentos
</footer>

@auth
    <script>
        // Abrir/fechar o menu em ecrãs pequenos
        const toggler = document.querySelector('.navbar-toggler');
        const menu = document.getElementById('menu');
        toggler.addEventListener('click', () => {
            const open = menu.classList.toggle('open');
            toggler.setAttribute('aria-expanded', open);
        });
    </script>
@endauth
</body>
</html>
