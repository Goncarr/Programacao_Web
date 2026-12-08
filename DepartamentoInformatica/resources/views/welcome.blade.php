@extends('layout.main')

@section('title', 'Início')

@section('content')
    <h1>Partilha de Equipamentos</h1>
    <p class="texto">
        Reserva portáteis, câmaras, projetores e muito mais do Departamento de Informática.
    </p>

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
                <li>Cada reserva fica associada à tua conta. <strong>Confirma as datas</strong> antes de reservar.</li>
                <li>Os equipamentos devem ser <strong>devolvidos no estado em que foram levantados</strong>, dentro do prazo combinado.</li>
                <li>Os <strong>empréstimos</strong> (levantamento e devolução) são registados por um <strong>gestor</strong>.</li>
                <li>A <strong>gestão de equipamentos e categorias</strong> (criar, editar e eliminar) é feita apenas por <strong>gestores e administradores</strong>.</li>
            </ul>

            <p class="text-muted">
                Não tens conta ou tens dúvidas? Fala com os responsáveis do Departamento de Informática.
            </p>
        </div>
    </div>
@endsection
