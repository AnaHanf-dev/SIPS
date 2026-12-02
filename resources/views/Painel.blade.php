@extends('layouts.app')

@section('titulo', 'Painel Administrativo - SIPS')

@push('styles')
    @vite('resources/css/painel.css')
@endpush

@push('scripts')

    @vite([
        'resources/js/painel_funcionarios.js',
        'resources/js/painel_patrimonios.js'
    ])

@endpush

@section('conteudo')

<main class="painel-page">

    <!-- =====================================
         CABEÇALHO
    ====================================== -->

    <header class="painel-header">

        <a href="{{ route('home') }}" class="painel-logo">
            SIPS
        </a>

        <div class="header-admin">
            <i class="bi bi-shield-check"></i>
            <span>Administrador</span>
        </div>

    </header>

    <!-- =====================================
         CONTEÚDO PRINCIPAL
    ====================================== -->

    <div class="painel-content">

        <a href="{{ route('home') }}" class="voltar-home">
            <i class="bi bi-arrow-left"></i>
            Voltar ao início
        </a>

        <section class="painel-titulo">

            <h1>Painel administrativo</h1>

            <p>
                Gerencie os patrimônios e funcionários
                da instituição.
            </p>

        </section>

        <!-- =================================
             INDICADORES
        ================================== -->

        <section class="painel-resumo">

            <article class="resumo-card">

                <div class="resumo-icon">
                    <i class="bi bi-box-seam"></i>
                </div>

                <div class="resumo-info">
                    <span>Patrimônios</span>
                    <strong>{{ $patrimonios->count() }}</strong>
                    <small>Patrimônios cadastrados</small>
                </div>

            </article>

            <article class="resumo-card">

                <div class="resumo-icon">
                    <i class="bi bi-people"></i>
                </div>

                <div class="resumo-info">
                    <span>Funcionários</span>
                    <strong>{{ $funcionarios->count() }}</strong>
                    <small>Funcionários cadastrados</small>
                </div>

            </article>

        </section>

        <!-- =================================
             ABAS DE GERENCIAMENTO
        ================================== -->

        <section class="gerenciamento" id="gerenciamento">

            <input
                type="radio"
                name="aba-painel"
                id="aba-patrimonios"
                class="aba-radio"
                @checked(request('aba') != 'funcionarios')
            >

            <input
                type="radio"
                name="aba-painel"
                id="aba-funcionarios"
                class="aba-radio"
                @checked(request('aba') == 'funcionarios')
            >

            <div class="painel-abas">

                <label for="aba-patrimonios">
                    <i class="bi bi-box-seam"></i>
                    Patrimônios
                </label>

                <label for="aba-funcionarios">
                    <i class="bi bi-people"></i>
                    Funcionários
                </label>

            </div>

            <!-- =============================
                 GERENCIAR PATRIMÔNIOS
            ============================== -->

            <div class="aba-conteudo conteudo-patrimonios">

                <div class="gerenciamento-header">

                    <div>

                        <h2>Controle de patrimônios</h2>

                        <p>
                            Consulte, cadastre e atualize os patrimônios.
                        </p>

                    </div>

                    <a href="#modal-adicionar-patrimonio"
                    class="btn-principal">

                        <i class="bi bi-plus-lg"></i>
                        Novo patrimônio

                    </a>

                </div>


                <!-- PESQUISA E FILTROS -->

                <div class="filtros">

                    <div class="campo-pesquisa">

                        <i class="bi bi-search"></i>

                        <input
                            type="search"
                            id="pesquisar-patrimonio"
                            placeholder="Pesquisar nome ou número de patrimônio..."
                            aria-label="Pesquisar patrimônio"
                        >

                    </div>

                    
                    <select id="filtro-sala"
                            aria-label="Filtrar por localização">

                        <option value="">
                            Todas as localizações
                        </option>

                        @foreach($salas as $s)

                            <option value="{{ $s->id }}">

                                {{ $s->bloco->nome_bloco ?? '' }}
                                -
                                {{ $s->nome_sala }}

                            </option>

                        @endforeach

                    </select>


                </div>

                <!-- TABELA DE PATRIMÔNIOS -->

                <div class="tabela-container">

                    <table class="painel-tabela">

                        <thead>

                            <tr>
                                <th>Patrimônio</th>
                                <th>Número</th>
                                <th>Localização</th>
                                <th>Responsável</th>
                                <th>Ações</th>
                            </tr>

                        </thead>

                        
                        <tbody>

                            @forelse($patrimonios as $p)

                                <tr class="linha-patrimonio"
                                    data-sala="{{ $p->id_salas }}">

                                    <!-- PATRIMÔNIO -->

                                    <td data-label="Patrimônio">

                                        <div class="item-identificacao">

                                            <div class="item-icon">

                                                <i class="bi bi-box-seam"></i>

                                            </div>

                                            <div>

                                                <strong>
                                                    {{ $p->nome_patrimonio }}
                                                </strong>

                                                <small>
                                                    {{ $p->descricao ?? 'Sem descrição' }}
                                                </small>

                                            </div>

                                        </div>

                                    </td>


                                    <!-- NÚMERO -->

                                    <td data-label="Número">

                                        {{ $p->n_patrimonio }}

                                    </td>


                                    <!-- LOCALIZAÇÃO -->

                                    <td data-label="Localização">

                                        {{ $p->sala->bloco->nome_bloco ?? '' }}

                                        -

                                        {{ $p->sala->nome_sala ?? 'Não informado' }}

                                    </td>


                                    <!-- RESPONSÁVEL -->

                                    <td data-label="Responsável">

                                        {{ $p->funcionarios->nome_funcionario
                                            ?? 'Não informado' }}

                                    </td>


                                    <!-- AÇÕES -->

                                    <td data-label="Ações">

                                        <div class="acoes">

                                            <a href="#modal-editar-patrimonio"
                                            class="btn-acao editar btn-editar-patrimonio"
                                            data-id="{{ $p->id }}"
                                            title="Editar patrimônio">

                                                <i class="bi bi-pencil-square"></i>

                                            </a>

                                            
                                            <button type="button"
                                                    class="btn-acao excluir btn-excluir-patrimonio"
                                                    data-id="{{ $p->id }}"
                                                    data-nome="{{ $p->nome_patrimonio }}"
                                                    title="Excluir patrimônio">

                                                <i class="bi bi-trash3"></i>

                                            </button>


                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="5">

                                        Nenhum patrimônio cadastrado.

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>


                    </table>

                </div>

                <div class="tabela-rodape">

                    <span>

                        Exibindo

                        <strong id="total-patrimonios">
                            {{ $patrimonios->count() }}
                        </strong>

                        patrimônio(s)

                    </span>

                </div>

            </div>

            <!-- =============================
                 GERENCIAR FUNCIONÁRIOS
            ============================== -->

            
            <div class="aba-conteudo conteudo-funcionarios">

                
                <div class="gerenciamento-header">

                    <div>
                        <h2>Controle de funcionários</h2>

                        <p>
                            Consulte, cadastre e atualize os dados dos usuários.
                        </p>
                    </div>

                    <a href="#modal-adicionar-funcionario"
                    class="btn-principal">

                        <i class="bi bi-plus-lg"></i>
                        Novo funcionário

                    </a>

                </div>


                <!-- PESQUISA E FILTROS -->

                <div class="filtros">

                    <div class="campo-pesquisa">

                        <i class="bi bi-search"></i>

                        <input
                            type="search"
                            id="pesquisar-funcionario"
                            placeholder="Pesquisar nome, e-mail ou NIF..."
                            aria-label="Pesquisar funcionário"
                        >

                    </div>

                    <select id="filtro-cargo"
                            aria-label="Filtrar por cargo">

                        <option value="">Todos os cargos</option>

                        @foreach($funcionarios->pluck('cargo')->unique()->sort() as $cargo)

                            <option value="{{ $cargo }}">
                                {{ $cargo }}
                            </option>

                        @endforeach

                    </select>

                </div>

                <!-- TABELA DE FUNCIONÁRIOS -->

                <div class="tabela-container">

                    <table class="painel-tabela"
                        id="tabela-funcionarios">

                        <thead>

                            <tr>
                                <th>Funcionário</th>
                                <th>NIF</th>
                                <th>E-mail</th>
                                <th>Cargo</th>
                                <th>Ações</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse($funcionarios as $f)

                                <tr class="linha-funcionario"
                                    data-cargo="{{ $f->cargo }}">

                                    <td data-label="Funcionário">

                                        <div class="item-identificacao">

                                            <div class="avatar"  style="background-color: {{ $f->corAvatar() }}; color: #333333;">
                                                {{ $f->iniciais() }}
                                            </div>

                                            <div>
                                                <strong>
                                                    {{ $f->nome_funcionario }}
                                                </strong>

                                                <small>
                                                    Funcionário cadastrado
                                                </small>
                                            </div>

                                        </div>

                                    </td>

                                    <td data-label="NIF">
                                        {{ $f->NIF }}
                                    </td>

                                    <td data-label="E-mail">
                                        {{ $f->email }}
                                    </td>

                                    <td data-label="Cargo">

                                        <span class="cargo-tag">
                                            {{ $f->cargo }}
                                        </span>

                                    </td>

                                    <td data-label="Ações">

                                        <div class="acoes">

                                            <a href="#modal-editar-funcionario"
                                                class="btn-acao editar btn-abrir-edicao"
                                                data-id="{{ $f->id }}"
                                                title="Editar funcionário">

                                                <i class="bi bi-pencil-square"></i>

                                            </a>

                                             <button type="button"
                                                    class="btn-acao excluir btn-excluir-funcionario"
                                                    data-id="{{ $f->id }}"
                                                    data-nome="{{ $f->nome_funcionario }}"
                                                    title="Excluir funcionário">

                                                <i class="bi bi-trash"></i>

                                            </button>
                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5">
                                        Nenhum funcionário cadastrado.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="tabela-rodape">

                    <span>
                        Exibindo
                        <strong id="total-funcionarios">
                            {{ $funcionarios->count() }}
                        </strong>
                        funcionário(s)
                    </span>

                </div>

            </div>


        </section>

    </div>

    <!-- =====================================
         ONDA VERMELHA
    ====================================== -->

    <div class="painel-wave" aria-hidden="true">

        <svg viewBox="0 0 1000 250"
             preserveAspectRatio="none">

            <path
                d="M0 70
                   C180 190, 300 190, 500 130
                   C700 70, 850 10, 1000 0
                   L1000 250 L0 250 Z"
                fill="#e30513"
            />

        </svg>

    </div>

    <!-- =====================================
        MODAL - EDITAR PATRIMÔNIO
    ====================================== -->

    <section class="painel-modal" id="modal-editar-patrimonio">

        <a href="#gerenciamento"
        class="modal-fundo"
        aria-label="Fechar formulário"></a>

        <div class="modal-card">

            <div class="modal-header-sips">

                <div>

                    <h2>Editar patrimônio</h2>

                    <p>Atualize os dados do patrimônio.</p>

                </div>

                <a href="#gerenciamento"
                class="modal-fechar"
                aria-label="Fechar">

                    <i class="bi bi-x-lg"></i>

                </a>

            </div>

            <form id="form-editar-patrimonio">

                <input type="hidden"
                    name="id"
                    id="editar-patrimonio-id">

                <div class="form-grid">

                    <!-- NOME -->

                    <div class="form-campo campo-completo">

                        <label for="editar-nome-patrimonio">
                            Nome do patrimônio
                        </label>

                        <input type="text"
                            id="editar-nome-patrimonio"
                            name="nome_patrimonio"
                            maxlength="150"
                            required>

                    </div>


                    <!-- NÚMERO -->

                    <div class="form-campo campo-completo">

                        <label for="editar-numero-patrimonio">
                            Número do patrimônio
                        </label>

                        <input type="text"
                            id="editar-numero-patrimonio"
                            name="n_patrimonio"
                            maxlength="20"
                            required>

                    </div>


                    <!-- LOCALIZAÇÃO -->

                    <div class="form-campo">

                        <label for="editar-sala">
                            Localização
                        </label>

                        <select id="editar-sala"
                                name="id_salas"
                                required>

                            <option value="">
                                Selecione uma sala
                            </option>

                            @foreach($salas as $s)

                                <option value="{{ $s->id }}">

                                    {{ $s->bloco->nome_bloco ?? '' }}
                                    -
                                    {{ $s->nome_sala }}

                                </option>

                            @endforeach

                        </select>

                    </div>


                    <!-- RESPONSÁVEL -->

                    <div class="form-campo">

                        <label for="editar-responsavel">
                            Responsável
                        </label>

                        <select id="editar-responsavel"
                                name="id_responsa"
                                required>

                            <option value="">
                                Selecione um funcionário
                            </option>

                            @foreach($funcionarios as $f)

                                <option value="{{ $f->id }}">

                                    {{ $f->nome_funcionario }}

                                </option>

                            @endforeach

                        </select>

                    </div>


                    <!-- DESCRIÇÃO -->

                    <div class="form-campo campo-completo">

                        <label for="editar-descricao">
                            Descrição
                        </label>

                        <textarea id="editar-descricao"
                                name="descricao"
                                rows="4"></textarea>

                    </div>

                </div>


                <!-- BOTÕES -->

                <div class="modal-acoes">

                    <a href="#gerenciamento"
                    class="btn-secundario">

                        Cancelar

                    </a>

                    <button type="button"
                            id="btn-editar-patrimonio"
                            class="btn-principal">

                        <i class="bi bi-check-lg"></i>
                        Salvar alterações

                    </button>

                </div>

            </form>

        </div>

    </section>

    <!-- =====================================
        MODAL - EDITAR FUNCIONÁRIO
    ====================================== -->

    <section class="painel-modal" id="modal-editar-funcionario">

        <a href="#gerenciamento"
        class="modal-fundo"
        aria-label="Fechar formulário"></a>

        <div class="modal-card">

            <div class="modal-header-sips">

                <div>
                    <h2>Editar funcionário</h2>
                    <p>Atualize os dados do usuário.</p>
                </div>

                <a href="#gerenciamento"
                class="modal-fechar"
                aria-label="Fechar">

                    <i class="bi bi-x-lg"></i>

                </a>

            </div>

            <form id="form-editar-funcionario">

                <input type="hidden"
                    name="id"
                    id="editar-funcionario-id">

                <div class="form-grid">

                    <div class="form-campo campo-completo">

                        <label for="editar-nome-funcionario">
                            Nome completo
                        </label>

                        <input
                            type="text"
                            name="nome_funcionario"
                            id="editar-nome-funcionario"
                            maxlength="150"
                            required
                        >

                    </div>

                    <div class="form-campo campo-completo">

                        <label for="editar-email">
                            E-mail
                        </label>

                        <input
                            type="email"
                            name="email"
                            id="editar-email"
                            maxlength="150"
                            required
                        >

                    </div>

                    <div class="form-campo">

                        <label for="editar-nif">
                            NIF
                        </label>

                        <input
                            type="text"
                            name="NIF"
                            id="editar-nif"
                            maxlength="9"
                            pattern="(SS|SN)[0-9]{7}"
                            required
                        >

                    </div>

                    <div class="form-campo">

                        <label for="editar-cargo">
                            Cargo
                        </label>

                        <input
                            type="text"
                            name="cargo"
                            id="editar-cargo"
                            maxlength="100"
                            required
                        >

                    </div>

                </div>

                <div class="modal-acoes">

                    <a href="#gerenciamento"
                    class="btn-secundario">

                        Cancelar

                    </a>

                    <button type="button"
                            id="btn-editar-funcionario"
                            class="btn-principal">

                        <i class="bi bi-check-lg"></i>
                        Salvar alterações

                    </button>

                </div>

            </form>

        </div>

    </section>


    <!-- =====================================
        MODAL - ADICIONAR FUNCIONÁRIO
    ====================================== -->

    <section class="painel-modal" id="modal-adicionar-funcionario">

        <a href="#gerenciamento"
        class="modal-fundo"
        aria-label="Fechar formulário"></a>

        <div class="modal-card">

            <div class="modal-header-sips">

                <div>

                    <h2>Novo funcionário</h2>

                    <p>
                        Preencha as informações do novo usuário.
                    </p>

                </div>

                <a href="#gerenciamento"
                class="modal-fechar"
                aria-label="Fechar">

                    <i class="bi bi-x-lg"></i>

                </a>

            </div>

            <form id="form-adicionar-funcionario">

                <div class="form-grid">

                    <!-- NOME -->

                    <div class="form-campo campo-completo">

                        <label for="novo-nome-funcionario">
                            Nome completo
                        </label>

                        <input
                            type="text"
                            id="novo-nome-funcionario"
                            name="nome_funcionario"
                            placeholder="Digite o nome completo"
                            maxlength="150"
                            required
                        >

                    </div>

                    <!-- EMAIL -->

                    <div class="form-campo campo-completo">

                        <label for="novo-email">
                            E-mail
                        </label>

                        <input
                            type="email"
                            id="novo-email"
                            name="email"
                            placeholder="Digite o e-mail"
                            maxlength="150"
                            required
                        >

                    </div>

                    <!-- NIF -->

                    <div class="form-campo">

                        <label for="novo-nif">
                            NIF
                        </label>

                        <input
                            type="text"
                            id="novo-nif"
                            name="NIF"
                            placeholder="Ex.: SS1234567"
                            maxlength="9"
                            pattern="(SS|SN)[0-9]{7}"
                            required
                        >

                    </div>

                    <!-- CARGO -->

                    <div class="form-campo">

                        <label for="novo-cargo">
                            Cargo
                        </label>

                        <input
                            type="text"
                            id="novo-cargo"
                            name="cargo"
                            placeholder="Ex.: Professor"
                            maxlength="100"
                            required
                        >

                    </div>

                    <!-- SENHA -->

                    <div class="form-campo">

                        <label for="nova-senha">
                            Senha
                        </label>

                        <input
                            type="password"
                            id="nova-senha"
                            name="senha"
                            placeholder="Mínimo de 8 caracteres"
                            minlength="8"
                            autocomplete="new-password"
                            required
                        >

                    </div>

                    <!-- CONFIRMAR SENHA -->

                    <div class="form-campo">

                        <label for="confirmar-senha">
                            Confirmar senha
                        </label>

                        <input
                            type="password"
                            id="confirmar-senha"
                            name="senha_confirmation"
                            placeholder="Repita a senha"
                            minlength="8"
                            autocomplete="new-password"
                            required
                        >

                    </div>

                </div>

                <!-- BOTÕES -->

                <div class="modal-acoes">

                    <a href="#gerenciamento"
                    class="btn-secundario">

                        Cancelar

                    </a>

                    <button
                        type="button"
                        id="btn-salvar-funcionario"
                        class="btn-principal">

                        <i class="bi bi-check-lg"></i>
                        Cadastrar funcionário

                    </button>

                </div>

            </form>

        </div>

    </section>


    <!-- =====================================
        MODAL - ADICIONAR PATRIMÔNIO
    ====================================== -->

    <section class="painel-modal" id="modal-adicionar-patrimonio">

        <a href="#gerenciamento"
        class="modal-fundo"
        aria-label="Fechar formulário"></a>

        <div class="modal-card">

            <div class="modal-header-sips">

                <div>

                    <h2>Novo patrimônio</h2>

                    <p>
                        Preencha as informações do novo patrimônio.
                    </p>

                </div>

                <a href="#gerenciamento"
                class="modal-fechar"
                aria-label="Fechar">

                    <i class="bi bi-x-lg"></i>

                </a>

            </div>

            <form id="form-adicionar-patrimonio">

                <div class="form-grid">

                    <!-- NOME -->

                    <div class="form-campo campo-completo">

                        <label for="novo-nome-patrimonio">
                            Nome do patrimônio
                        </label>

                        <input
                            type="text"
                            id="novo-nome-patrimonio"
                            name="nome_patrimonio"
                            placeholder="Ex.: Notebook Dell"
                            maxlength="150"
                            required
                        >

                    </div>


                    <!-- NÚMERO -->

                    <div class="form-campo campo-completo">

                        <label for="novo-numero-patrimonio">
                            Número do patrimônio
                        </label>

                        <input
                            type="text"
                            id="novo-numero-patrimonio"
                            name="n_patrimonio"
                            placeholder="Digite o número do patrimônio"
                            maxlength="20"
                            required
                        >

                    </div>


                    <!-- LOCALIZAÇÃO -->

                    <div class="form-campo">

                        <label for="nova-sala">
                            Localização
                        </label>

                        <select
                            id="nova-sala"
                            name="id_salas"
                            required
                        >

                            <option value="">
                                Selecione uma sala
                            </option>

                            @foreach($salas as $s)

                                <option value="{{ $s->id }}">

                                    {{ $s->bloco->nome_bloco ?? '' }}
                                    -
                                    {{ $s->nome_sala }}

                                </option>

                            @endforeach

                        </select>

                    </div>


                    <!-- RESPONSÁVEL -->

                    <div class="form-campo">

                        <label for="novo-responsavel">
                            Responsável
                        </label>

                        <select
                            id="novo-responsavel"
                            name="id_responsa"
                            required
                        >

                            <option value="">
                                Selecione um funcionário
                            </option>

                            @foreach($funcionarios as $f)

                                <option value="{{ $f->id }}">

                                    {{ $f->nome_funcionario }}

                                </option>

                            @endforeach

                        </select>

                    </div>


                    <!-- DESCRIÇÃO -->

                    <div class="form-campo campo-completo">

                        <label for="nova-descricao">
                            Descrição (opcional)
                        </label>

                        <textarea
                            id="nova-descricao"
                            name="descricao"
                            rows="4"
                            placeholder="Informações adicionais sobre o patrimônio..."
                        ></textarea>

                    </div>

                </div>


                <!-- BOTÕES -->

                <div class="modal-acoes">

                    <a href="#gerenciamento"
                    class="btn-secundario">

                        Cancelar

                    </a>

                    <button
                        type="button"
                        id="btn-salvar-patrimonio"
                        class="btn-principal">

                        <i class="bi bi-check-lg"></i>
                        Cadastrar patrimônio

                    </button>

                </div>

            </form>

        </div>

    </section>




</main>

@endsection
