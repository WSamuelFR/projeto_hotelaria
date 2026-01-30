<div class="sidebar d-flex flex-column p-3 bg-dark shadow-lg">
    <div class="logo text-center mb-4">
        <h3 class="text-warning fw-bold">Hotel da Serra</h3>
    </div>
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="{{ route('lobby') }}" class="nav-link text-white {{ Request::is('lobby*') ? 'active bg-warning text-dark' : '' }}">
                <i class="fas fa-hotel me-2"></i> Lobby
            </a>
        </li>
        <li>
            <a href="{{ route('reservas.index') }}" class="nav-link text-white {{ Request::is('reservas*') ? 'active bg-warning text-dark' : '' }}">
                <i class="fas fa-calendar-alt me-2"></i> Reservas
            </a>
        </li>
        <li>
            <a href="{{ route('hospedagens.index') }}" class="nav-link text-white {{ Request::is('hospedagens*') ? 'active bg-warning text-dark' : '' }}">
                <i class="fas fa-concierge-bell me-2"></i> Hospedagem
            </a>
        </li>
        <li>
            <a href="{{ route('quartos.index') }}" class="nav-link text-white {{ Request::is('quartos*') ? 'active bg-warning text-dark' : '' }}">
                <i class="fas fa-door-open me-2"></i> Quartos
            </a>
        </li>
        <li>
            <a href="{{ route('produtos.index') }}" class="nav-link text-white {{ Request::is('produtos*') ? 'active bg-warning text-dark' : '' }}">
                <i class="fas fa-box me-2"></i> Produtos
            </a>
        </li>
        <li>
            <a href="{{ route('zeladoria.index') }}" class="nav-link text-white {{ Request::is('zeladoria*') ? 'active bg-warning text-dark' : '' }}">
                <i class="fas fa-broom me-2"></i> Zeladoria
            </a>
        </li>
        <li>
            <a href="{{ route('relatorios.index') }}" class="nav-link text-white {{ Request::is('relatorios*') ? 'active bg-warning text-dark' : '' }}">
                <i class="fas fa-chart-line me-2"></i> Relatórios
            </a>
        </li>
    </ul>
    <hr>
    <div class="logout">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-danger w-100">
                <i class="fas fa-sign-out-alt me-2"></i> Sair
            </button>
        </form>
    </div>
</div>