
@extends('layouts.app')

@section('titulo', 'Meu perfil - SIPS')

@push('styles')
    @vite('resources/css/perfil.css')
@endpush

@push('scripts')
    @vite('resources/js/perfil.js')
@endpush

@section('conteudo')

<main class="perfil-page">

    <header class="perfil-header">

        <a href="{{ route('home') }}" class="perfil-logo">
            SIPS
        </a>

        <i class="bi bi-person-circle"></i>

    </header>


    <div class="perfil-container">

        <a href="{{ route('home') }}"
           class="perfil-voltar">

            <i class="bi bi-arrow-left"></i>
            Voltar ao início

        </a>


        <section class="perfil-titulo">

            <h1>Meu perfil</h1>

            <p>Gerencie suas informações pessoais.</p>

        </section>


        <!-- FOTO DE PERFIL -->

        <section class="perfil-card perfil-identificacao">

            <div class="perfil-avatar-container">

                <div id="preview-avatar">

                    <x-avatar
                        :funcionario="$funcionario"
                        tamanho="grande"
                    />

                </div>

                <label for="foto-perfil"
                       class="perfil-camera"
                       title="Alterar fotografia">

                    <i class="bi bi-camera"></i>

                </label>

            </div>


            <h2>{{ $funcionario->nome_funcionario }}</h2>

            <p>{{ $funcionario->cargo }}</p>


            <form id="form-foto"
                  enctype="multipart/form-data">

                @csrf

                <input
                    type="file"
                    id="foto-perfil"
                    name="foto"
                    accept="image/jpeg,image/png,image/webp"
                    hidden
                >

                <label for="foto-perfil"
                       class="perfil-alterar-foto">

                    Alterar foto de perfil

                </label>


                <button
                    type="button"
                    id="btn-salvar-foto"
                    class="perfil-btn-principal"
                    hidden
                >

                    Salvar fotografia

                </button>

                <button
                    type="button"
                    id="btn-cancelar-foto"
                    class="perfil-btn-texto"
                    hidden
                >

                    Cancelar

                </button>

            </form>


            @if($funcionario->foto_perfil)

                <button
                    type="button"
                    id="btn-remover-foto"
                    class="perfil-btn-texto"
                >

                    Remover fotografia

                </button>

            @endif

            <small class="perfil-instrucao">

                JPG, PNG ou WEBP. Até 5 MB.

            </small>

        </section>


        <!-- INFORMAÇÕES PESSOAIS -->

        <section class="perfil-card">

            <h2>Informações pessoais</h2>

            <div class="perfil-grid">

                <div class="perfil-campo">

                    <label>Nome completo</label>

                    <input type="text"
                           value="{{ $funcionario->nome_funcionario }}"
                           readonly>

                </div>


                <div class="perfil-campo">

                    <label>E-mail institucional</label>

                    <input type="email"
                           value="{{ $funcionario->email }}"
                           readonly>

                </div>


                <div class="perfil-campo">

                    <label>NIF</label>

                    <input type="text"
                           value="{{ $funcionario->NIF }}"
                           readonly>

                </div>


                <div class="perfil-campo">

                    <label>Cargo</label>

                    <input type="text"
                           value="{{ $funcionario->cargo }}"
                           readonly>

                </div>

            </div>


            <p class="perfil-observacao">

                <i class="bi bi-info-circle"></i>

                Seus dados institucionais são gerenciados
                pelo administrador.

            </p>

        </section>

    </div>

</main>

@endsection
