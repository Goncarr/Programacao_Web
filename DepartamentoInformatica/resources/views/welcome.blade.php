@extends('layout.main')

@section('title', 'Início')

@section('content')
    <h1>Partilha de Equipamentos</h1>
    <p class="texto">
        Reserva portáteis, câmaras, projetores e muito mais do Departamento de Informática.
    </p>

    {{-- Sem sessão: apresentação da plataforma e regras --}}
    @guest
        <div class="card">
            <div class="card-body">
                <h2 class="card-title">Sobre a plataforma</h2>
                <p>
                    Esta plataforma é usada só no âmbito da universidade. Serve para alunos e docentes de
                    <strong>qualquer departamento</strong> consultarem e reservarem equipamentos, como portáteis,
                    câmaras e projetores, para atividades académicas.
                </p>

                <h2 class="card-title">Regras de utilização</h2>
                <ul>
                    <li><strong>É preciso iniciar sessão</strong> para ver os equipamentos, pesquisar e fazer reservas.</li>
                    <li>Os equipamentos destinam-se <strong>apenas a uso académico</strong> dentro da universidade.</li>
                    <li>Podes <strong>pesquisar</strong> pelo nome, código ou localização, e <strong>filtrar</strong> por categoria ou estado.</li>
                    <li>Cada reserva fica associada à tua conta. Podes <strong>criar e alterar</strong> as tuas reservas; para <strong>cancelar</strong> uma reserva fala com um gestor.</li>
                    <li>Os equipamentos devem ser <strong>devolvidos no estado em que foram levantados</strong>, dentro do prazo combinado.</li>
                    <li>Os <strong>empréstimos</strong> (levantamento e devolução) são registados por um <strong>gestor</strong>.</li>
                    <li>A <strong>gestão de equipamentos, categorias e reservas</strong> (criar, editar e eliminar) é feita por <strong>gestores e administradores</strong>.</li>
                </ul>

                <p class="text-muted">
                    Não tens conta ou tens dúvidas? Fala com os responsáveis do Departamento de Informática.
                </p>
            </div>
        </div>
    @endguest

    {{-- Com sessão: só a descrição do que o utilizador pode fazer, conforme a sua role --}}
    @auth
        <div class="card funcoes-card">
            <div class="card-body">
                @if (auth()->user()->role === 'Administrador')
                    <h2 class="card-title">O que podes fazer como Administrador</h2>
                    <ul>
                        <li><strong>Equipamentos:</strong> consultar, pesquisar, adicionar, editar e eliminar equipamentos.</li>
                        <li><strong>Categorias:</strong> consultar, criar, editar e eliminar categorias.</li>
                        <li><strong>Reservas:</strong> ver as reservas de todos os utilizadores, criar, alterar e cancelar qualquer reserva.</li>
                        <li><strong>Empréstimos:</strong> registar o levantamento e a devolução de equipamentos, e consultar, editar e eliminar empréstimos.</li>
                        <li><strong>Utilizadores:</strong> criar, consultar, editar e eliminar contas, e atribuir a role de cada utilizador (Utilizador, Gestor ou Administrador).</li>
                    </ul>
                @elseif (auth()->user()->role === 'Gestor')
                    <h2 class="card-title">O que podes fazer como Gestor</h2>
                    <ul>
                        <li><strong>Equipamentos:</strong> consultar, pesquisar, adicionar, editar e eliminar equipamentos.</li>
                        <li><strong>Categorias:</strong> consultar, criar, editar e eliminar categorias.</li>
                        <li><strong>Reservas:</strong> ver as reservas de todos os utilizadores, criar, alterar e cancelar qualquer reserva.</li>
                        <li><strong>Empréstimos:</strong> registar o levantamento e a devolução de equipamentos, e consultar, editar e eliminar empréstimos.</li>
                    </ul>
                @else
                    <h2 class="card-title">O que podes fazer como Utilizador</h2>
                    <ul>
                        <li><strong>Equipamentos:</strong> consultar a lista e os detalhes, pesquisar pelo nome, código ou localização e filtrar por categoria ou estado.</li>
                        <li><strong>Categorias:</strong> consultar as categorias de equipamentos.</li>
                        <li><strong>Reservas:</strong> ver as tuas reservas, criar novas e alterar as tuas. Para cancelar uma reserva fala com um gestor.</li>
                    </ul>
                @endif
            </div>
        </div>
    @endauth
@endsection
