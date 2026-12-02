
@props(['funcionario', 'tamanho' => 'medio'])

<div class="avatar avatar-{{ $tamanho }}"
     style="background-color: {{ $funcionario->corAvatar() }};">

    <span class="avatar-iniciais">

        {{ $funcionario->iniciais() }}

    </span>

    @if($funcionario->foto_perfil)

        <img
            src="{{ route('perfil.foto', $funcionario->id) }}"
            alt="Foto de perfil"
            class="avatar-imagem"
            onerror="this.remove()"
        >

    @endif

</div>
