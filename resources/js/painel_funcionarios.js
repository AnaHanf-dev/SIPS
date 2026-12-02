$(document).ready(function(){

    // CADASTRAR FUNCIONÁRIO

    $("#btn-salvar-funcionario").click(function(){

        console.log("Botão de cadastro acionado!");

        if($("#novo-nome-funcionario").val().trim() == "" ||
           $("#novo-email").val().trim() == "" ||
           $("#novo-nif").val().trim() == "" ||
           $("#novo-cargo").val().trim() == "" ||
           $("#nova-senha").val() == "" ||
           $("#confirmar-senha").val() == ""){

            Swal.fire({
                icon: 'error',
                title: 'Erro',
                text: 'Por favor, complete todos os campos.'
            });

            return false;
        }

        // Verificar NIF

        let nif = $("#novo-nif").val().trim().toUpperCase();

        $("#novo-nif").val(nif);

        if(!/^(SS|SN)[0-9]{7}$/.test(nif)){

            Swal.fire({
                icon: 'error',
                title: 'NIF inválido',
                text: 'O NIF deve começar com SS ou SN e possuir 7 números.'
            });

            return false;
        }

        // Verificar tamanho da senha

        let letras = $("#nova-senha").val().length;

        if(letras < 8){

            Swal.fire({
                icon: 'error',
                title: 'Erro',
                text: 'A senha deve possuir pelo menos 8 caracteres.'
            });

            return false;
        }

        // Verificar confirmação de senha

        if($("#nova-senha").val() != $("#confirmar-senha").val()){

            Swal.fire({
                icon: 'error',
                title: 'Erro',
                text: 'As senhas não coincidem.'
            });

            return false;
        }

        // Validar os campos do formulário

        if(!$("#form-adicionar-funcionario")[0].reportValidity()){
            return false;
        }

        // Cookies do administrador

        let id_funcionario = $.cookie('id_funcionario');
        let token = $.cookie('user_token');

        $("#btn-salvar-funcionario").prop("disabled", true);

        $.ajax({

            type: "POST",

            url: "/api/salvar_funcionario",

            dataType: "json",

            data: {

                nome_funcionario:
                    $("#novo-nome-funcionario").val().trim(),

                email:
                    $("#novo-email").val().trim(),

                NIF:
                    $("#novo-nif").val(),

                cargo:
                    $("#novo-cargo").val().trim(),

                senha:
                    $("#nova-senha").val(),

                senha_confirmation:
                    $("#confirmar-senha").val(),

                id_funcionario: id_funcionario,

                token: token

            },

            success: function(response){

                if(response.error == 'n'){

                    Swal.fire({

                        icon: 'success',
                        title: 'Sucesso',
                        text: response.mensagem

                    }).then(function(){

                        window.location.href =
                            "/painel?aba=funcionarios";

                    });

                }else{

                    Swal.fire({

                        icon: 'error',
                        title: 'Erro',
                        text: response.mensagem ||
                              'Erro ao cadastrar funcionário.'

                    });

                }

            },

            error: function(xhr){

                Swal.fire({

                    icon: 'error',
                    title: 'Erro',
                    text: xhr.responseJSON?.mensagem ||
                          xhr.responseJSON?.message ||
                          'Ocorreu um erro ao cadastrar o funcionário.'

                });

            },

            complete: function(){

                $("#btn-salvar-funcionario")
                    .prop("disabled", false);

            }

        });

    });


    // ABRIR MODAL E BUSCAR FUNCIONÁRIO

    $(".btn-abrir-edicao").click(function(event){

        event.preventDefault();

        let id = $(this).attr("data-id");

        let token = $.cookie("user_token");
        let id_funcionario = $.cookie("id_funcionario");

        $("#form-editar-funcionario")[0].reset();
        $("#editar-funcionario-id").val("");

        $.ajax({

            url: "/api/ver_funcionario",

            type: "GET",

            dataType: "json",

            data: {

                id: id

            },

            headers: {

                "Authorization": "Bearer " + token,
                "X-Funcionario-Id": id_funcionario

            },

            success: function(response){

                if(response.error == 'n'){

                    let funcionario = response.funcionarios;

                    $("#editar-funcionario-id")
                        .val(funcionario.id);

                    $("#editar-nome-funcionario")
                        .val(funcionario.nome_funcionario);

                    $("#editar-email")
                        .val(funcionario.email);

                    $("#editar-nif")
                        .val(funcionario.NIF);

                    $("#editar-cargo")
                        .val(funcionario.cargo);

                    window.location.hash =
                        "modal-editar-funcionario";

                }else{

                    Swal.fire({

                        icon: 'error',
                        title: 'Erro',
                        text: response.mensagem

                    });

                }

            },

            error: function(xhr){

                Swal.fire({

                    icon: 'error',
                    title: 'Erro',
                    text: xhr.responseJSON?.mensagem ||
                          'Não foi possível buscar o funcionário.'

                });

            }

        });

    });


    // EDITAR FUNCIONÁRIO

    $("#btn-editar-funcionario").click(function(){

        if($("#editar-nome-funcionario").val().trim() == "" ||
           $("#editar-email").val().trim() == "" ||
           $("#editar-nif").val().trim() == "" ||
           $("#editar-cargo").val().trim() == ""){

            Swal.fire({

                icon: 'error',
                title: 'Erro',
                text: 'Por favor, complete todos os campos.'

            });

            return false;
        }

        let nif = $("#editar-nif").val().trim().toUpperCase();

        $("#editar-nif").val(nif);

        if(!/^(SS|SN)[0-9]{7}$/.test(nif)){

            Swal.fire({

                icon: 'error',
                title: 'NIF inválido',
                text: 'O NIF deve começar com SS ou SN e possuir 7 números.'

            });

            return false;
        }

        if(!$("#form-editar-funcionario")[0].reportValidity()){
            return false;
        }

        let token = $.cookie("user_token");
        let id_funcionario = $.cookie("id_funcionario");

        $("#btn-editar-funcionario").prop("disabled", true);

        $.ajax({

            url: "/api/alterar_funcionario",

            type: "PUT",

            dataType: "json",

            data: {

                id: $("#editar-funcionario-id").val(),

                nome_funcionario:
                    $("#editar-nome-funcionario").val().trim(),

                email:
                    $("#editar-email").val().trim(),

                NIF:
                    $("#editar-nif").val(),

                cargo:
                    $("#editar-cargo").val().trim(),

                token: token,

                id_funcionario: id_funcionario

            },

            success: function(response){

                if(response.error == 'n'){

                    Swal.fire({

                        icon: 'success',
                        title: 'Sucesso',
                        text: response.mensagem

                    }).then(function(){

                        window.location.href =
                            "/painel?aba=funcionarios";

                    });

                }else{

                    Swal.fire({

                        icon: 'error',
                        title: 'Erro',
                        text: response.mensagem

                    });

                }

            },

            error: function(xhr){

                Swal.fire({

                    icon: 'error',
                    title: 'Erro',
                    text: xhr.responseJSON?.mensagem ||
                          xhr.responseJSON?.message ||
                          'Ocorreu um erro ao alterar o funcionário.'

                });

            },

            complete: function(){

                $("#btn-editar-funcionario")
                    .prop("disabled", false);

            }

        });

    });


    // EXCLUIR FUNCIONÁRIO

    $(".btn-excluir-funcionario").on("click", function(){

        let id = $(this).attr("data-id");
        let nome = $(this).attr("data-nome");

        let token = $.cookie("user_token");
        let id_funcionario = $.cookie("id_funcionario");

        let botao = $(this);

        if(!token || !id_funcionario){

            Swal.fire({
                icon: 'error',
                title: 'Sessão expirada',
                text: 'Realize o login novamente.'
            });

            return false;
        }

        if(id == id_funcionario){

            Swal.fire({
                icon: 'warning',
                title: 'Ação não permitida',
                text: 'Você não pode excluir sua própria conta.'
            });

            return false;
        }

        Swal.fire({

            icon: 'warning',
            title: 'Excluir funcionário?',
            text: 'Tem certeza de que deseja excluir ' + nome + '?',
            showCancelButton: true,
            confirmButtonColor: '#e30513',
            cancelButtonColor: '#777777',
            confirmButtonText: 'Sim, excluir!',
            cancelButtonText: 'Cancelar',
            reverseButtons: true

        }).then(function(result){

            if(result.isConfirmed){

                botao.prop("disabled", true);

                $.ajax({

                    url: "/api/deletar_funcionario",
                    type: "DELETE",
                    dataType: "json",

                    data: {

                        id: id,
                        token: token,
                        id_funcionario: id_funcionario

                    },

                    success: function(response){

                        if(response.error == 'n'){

                            Swal.fire({
                                icon: 'success',
                                title: 'Sucesso',
                                text: response.mensagem,
                                confirmButtonColor: '#e30513'
                            }).then(function(){

                                window.location.href =
                                    "/painel?aba=funcionarios";

                            });

                        }else{

                            Swal.fire({
                                icon: 'error',
                                title: 'Erro',
                                text: response.mensagem
                            });

                        }

                    },

                    error: function(xhr){

                        Swal.fire({
                            icon: 'error',
                            title: 'Erro',
                            text: xhr.responseJSON?.mensagem ||
                                xhr.responseJSON?.message ||
                                'Ocorreu um erro ao excluir o funcionário.'
                        });

                    },

                    complete: function(){

                        botao.prop("disabled", false);

                    }

                });

            }

        });

    });



    // PESQUISAR FUNCIONÁRIOS

    $("#pesquisar-funcionario").on("input", function(){

        filtrar_funcionarios();

    });


    // FILTRAR FUNCIONÁRIOS

    $("#filtro-cargo").change(function(){

        filtrar_funcionarios();

    });

});

// FUNÇÃO PARA PESQUISA E FILTRO

function filtrar_funcionarios(){

    let pesquisa = $("#pesquisar-funcionario")
        .val().trim().toLowerCase();

    let cargo = $("#filtro-cargo").val();

    let total = 0;

    $(".linha-funcionario").each(function(){

        let texto = $(this).text().toLowerCase();

        let cargo_funcionario = $(this).attr("data-cargo");

        if(texto.includes(pesquisa) &&
           (cargo == "" || cargo == cargo_funcionario)){

            $(this).show();

            total++;

        }else{

            $(this).hide();

        }

    });

    $("#total-funcionarios").text(total);

}
