@extends('layouts.app')

@section('titulo', 'Home - SIPS')

@push('styles')
    @vite('resources/css/home.css')
@endpush

@section('conteudo')

<main class="home-page">
    <div class="home-container">

        <!-- CABEÇALHO -->
        <header class="home-header">
            <a href="{{ route('home') }}" class="home-logo">
                SIPS
            </a>

            <span class="home-notification" aria-label="Notificações">
                <i class="bi bi-bell"></i>
                <span class="notification-dot"></span>
            </span>
        </header>

        <!-- CONTEÚDO -->
        <div class="home-content">

            <!-- SAUDAÇÃO -->
            <section class="welcome-card">
                <div class="welcome-avatar" style="background-color: {{ $funcionario->corAvatar() }};">
                    {{ $funcionario->iniciais() }}
                </div>

                <div class="welcome-text">
                    <h1>
                        Olá, {{ explode(' ', trim($funcionario->nome_funcionario))[0] }}!
                    </h1>
                    <p>Bem-vindo(a) ao SIPS.</p>
                </div>
            </section>

            <!-- RESUMO DO DIA -->
            <section class="summary-card">

                <div class="summary-heading">
                    <h2>RESUMO DO DIA</h2>
                    <span>
                        {{ now()->locale('pt_BR')->translatedFormat('d \d\e F \d\e Y') }}
                    </span>
                </div>

                <div class="summary-stats">

                    <div class="summary-item">
                        <span class="status-circle green"></span>
                        <strong>{{ $concluidasHoje }}</strong>
                        <span>Concluídas</span>
                    </div>

                    <div class="summary-item">
                        <span class="status-circle orange"></span>
                        <strong>—</strong>
                        <span>Pendentes</span>
                    </div>

                    <div class="summary-item">
                        <span class="status-circle blue"></span>
                        <strong>—</strong>
                        <span>Em uso</span>
                    </div>

                </div>
            </section>

            <!-- ÚLTIMAS MOVIMENTAÇÕES -->
            <section class="movements-section">

                <div class="section-heading">
                    <h2>Últimas movimentações</h2>
                    <span class="see-all">Ver todas</span>
                </div>

                <div class="movements-list">

                    @forelse($movimentacoes as $movimentacao)

                        <article class="movement-card">

                            <div class="movement-icon">
                                <i class="bi bi-box-seam"></i>
                            </div>

                            <div class="movement-details">

                                <h3>
                                    {{ $movimentacao->nome_patrimonio ?? 'Patrimônio' }}
                                </h3>

                                <p>
                                    {{ $movimentacao->sala_origem ?? 'Origem' }}
                                    <i class="bi bi-arrow-right"></i>
                                    {{ $movimentacao->sala_destino ?? 'Destino' }}
                                </p>

                                <small>
                                    {{ \Carbon\Carbon::parse($movimentacao->data_movimentacao)->format('d/m/Y H:i') }}
                                </small>

                            </div>

                            <span class="movement-check">
                                <i class="bi bi-check-circle"></i>
                            </span>

                        </article>

                    @empty

                        <div class="empty-movements">
                            <i class="bi bi-clock-history"></i>
                            <p>Nenhuma movimentação registrada.</p>
                        </div>

                    @endforelse

                </div>
            </section>

            <!-- ACESSO ADMINISTRATIVO -->
            @if($admin == 'S')
                <a href="{{ route('painel') }}" class="admin-link">
                    <i class="bi bi-shield-lock"></i>
                    Acessar painel administrativo
                    <i class="bi bi-chevron-right"></i>
                </a>
            @endif

        </div>

        <!-- ONDA VERMELHA -->
        <div class="home-wave" aria-hidden="true">
            <svg viewBox="0 0 400 170"
                 preserveAspectRatio="none">
                <path
                    d="M0 20 C90 85 160 110 230 65
                       C300 20 355 5 400 0
                       L400 170 L0 170 Z"
                    fill="#e30513"/>
            </svg>
        </div>

        <!-- NAVEGAÇÃO INFERIOR -->
        <nav class="bottom-nav" aria-label="Navegação principal">

            <a href="{{ route('home') }}"
               class="nav-item active"
               aria-label="Início"
               aria-current="page">
                <i class="bi bi-house-door"></i>
            </a>

            <span class="nav-item"
                  aria-label="Mapa em desenvolvimento"
                  title="Mapa em desenvolvimento">
                <i class="bi bi-map"></i>
            </span>

            <span class="nav-item"
                  aria-label="Movimentar em desenvolvimento"
                  title="Movimentar em desenvolvimento">
                <i class="bi bi-camera"></i>
            </span>

            <span class="nav-item"
                  aria-label="Alertas em desenvolvimento"
                  title="Alertas em desenvolvimento">
                <i class="bi bi-exclamation-triangle"></i>
            </span>

            <span class="nav-item"
                  aria-label="Mais opções em desenvolvimento"
                  title="Mais opções em desenvolvimento">
                <i class="bi bi-three-dots"></i>
            </span>

        </nav>

    </div>
</main>

@endsection
