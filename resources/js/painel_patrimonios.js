$(document).ready(function(){


    // CADASTRAR PATRIMÔNIO

    $("#btn-salvar-patrimonio").on("click", function(){

        // VERIFICAR CAMPOS OBRIGATÓRIOS

        if($("#novo-nome-patrimonio").val().trim() == "" ||
        $("#novo-numero-patrimonio").val().trim() == "" ||
        !$("#nova-sala").val() ||
        !$("#novo-responsavel").val()){

            Swal.fire({

                icon: 'error',

                title: 'Erro',

                text: 'Por favor, complete todos os campos obrigatórios.'

            });

            return false;

        }


        // VALIDAR FORMULÁRIO

        if(!$("#form-adicionar-patrimonio")[0].reportValidity()){

            return false;

        }


        // COOKIES DO ADMINISTRADOR

        let token = $.cookie("user_token");

        let id_funcionario = $.cookie("id_funcionario");


        if(!token || !id_funcionario){

            Swal.fire({

                icon: 'error',

                title: 'Sessão expirada',

                text: 'Realize o login novamente.'

            });

            return false;

        }


        // DESABILITAR BOTÃO

        $("#btn-salvar-patrimonio")
            .prop("disabled", true);


        // REQUISIÇÃO AJAX

        $.ajax({

            url: "/api/salvar_patrimonio",

            type: "POST",

            dataType: "json",

            data: {

                nome_patrimonio:
                    $("#novo-nome-patrimonio").val().trim(),

                n_patrimonio:
                    $("#novo-numero-patrimonio").val().trim(),

                id_salas:
                    $("#nova-sala").val(),

                id_responsa:
                    $("#novo-responsavel").val(),

                descricao:
                    $("#nova-descricao").val().trim(),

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
                            "/painel?aba=patrimonios";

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
                        'Ocorreu um erro ao cadastrar o patrimônio.'

                });

            },


            complete: function(){

                $("#btn-salvar-patrimonio")
                    .prop("disabled", false);

            }

        });

    });


    // ABRIR MODAL E BUSCAR PATRIMÔNIO

    $(".btn-editar-patrimonio").on("click", function(event){

        event.preventDefault();

        let id = $(this).attr("data-id");

        let token = $.cookie("user_token");

        let id_funcionario = $.cookie("id_funcionario");

        $("#form-editar-patrimonio")[0].reset();

        $("#editar-patrimonio-id").val("");

        $.ajax({

            url: "/api/ver_patrimonio",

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

                    let patrimonio = response.patrimonio;

                    $("#editar-patrimonio-id")
                        .val(patrimonio.id);

                    $("#editar-nome-patrimonio")
                        .val(patrimonio.nome_patrimonio);

                    $("#editar-numero-patrimonio")
                        .val(patrimonio.n_patrimonio);

                    $("#editar-sala")
                        .val(patrimonio.id_salas);

                    $("#editar-responsavel")
                        .val(patrimonio.id_responsa);

                    $("#editar-descricao")
                        .val(patrimonio.descricao || "");

                    window.location.hash =
                        "modal-editar-patrimonio";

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
                          'Não foi possível buscar o patrimônio.'

                });

            }

        });

    });


    // EDITAR PATRIMÔNIO

    $("#btn-editar-patrimonio").on("click", function(){

        if($("#editar-nome-patrimonio").val().trim() == "" ||
           $("#editar-numero-patrimonio").val().trim() == "" ||
           !$("#editar-sala").val() ||
           !$("#editar-responsavel").val()){

            Swal.fire({

                icon: 'error',

                title: 'Erro',

                text: 'Por favor, complete todos os campos obrigatórios.'

            });

            return false;

        }


        // VALIDAR FORMULÁRIO

        if(!$("#form-editar-patrimonio")[0].reportValidity()){

            return false;

        }


        // COOKIES DO ADMINISTRADOR

        let token = $.cookie("user_token");

        let id_funcionario = $.cookie("id_funcionario");


        $("#btn-editar-patrimonio")
            .prop("disabled", true);


        // REQUISIÇÃO AJAX

        $.ajax({

            url: "/api/alterar_patrimonio",

            type: "PUT",

            dataType: "json",

            data: {

                id:
                    $("#editar-patrimonio-id").val(),

                nome_patrimonio:
                    $("#editar-nome-patrimonio").val().trim(),

                n_patrimonio:
                    $("#editar-numero-patrimonio").val().trim(),

                id_salas:
                    $("#editar-sala").val(),

                id_responsa:
                    $("#editar-responsavel").val(),

                descricao:
                    $("#editar-descricao").val().trim(),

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
                            "/painel?aba=patrimonios";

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
                          'Ocorreu um erro ao alterar o patrimônio.'

                });

            },

            complete: function(){

                $("#btn-editar-patrimonio")
                    .prop("disabled", false);

            }

        });

    });

    // EXCLUIR PATRIMÔNIO

    $(".btn-excluir-patrimonio").on("click", function(){

        let id = $(this).attr("data-id");

        let nome = $(this).attr("data-nome");

        let token = $.cookie("user_token");

        let id_funcionario = $.cookie("id_funcionario");

        let botao = $(this);


        // VERIFICAR AUTENTICAÇÃO

        if(!token || !id_funcionario){

            Swal.fire({

                icon: 'error',

                title: 'Sessão expirada',

                text: 'Realize o login novamente.'

            });

            return false;

        }


        // CONFIRMAR EXCLUSÃO

        
        Swal.fire({

            icon: 'warning',

            iconHtml: '<i class="bi bi-trash3"></i>',

            title: 'Excluir patrimônio?',

            html: `
                O patrimônio será removido permanentemente
                do sistema.

                <div class="sips-alert-registro"></div>
            `,

            didOpen: function(){

                $(".sips-alert-registro").text(nome);

            },

            customClass: {

                icon: 'sips-icon'

            },

            showCancelButton: true,

            confirmButtonText: 'Excluir patrimônio',

            cancelButtonText: 'Cancelar',

            reverseButtons: false,

            focusCancel: true

        }).then(function(result){


            if(result.isConfirmed){

                botao.prop("disabled", true);


                // REQUISIÇÃO AJAX

                $.ajax({

                    url: "/api/deletar_patrimonio",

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

                                title: 'Exclusão concluída',

                                text: 'O patrimônio foi removido com sucesso.',

                                confirmButtonText: 'Continuar'

                            }).then(function(){
                                window.location.href = "/painel?aba=patrimonios";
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
                                'Ocorreu um erro ao excluir o patrimônio.'

                        });

                    },


                    complete: function(){

                        botao.prop("disabled", false);

                    }

                });

            }

        });

    });



    // PESQUISAR PATRIMÔNIOS

    $("#pesquisar-patrimonio").on("input", function(){

        filtrar_patrimonios();

    });


    // FILTRAR PATRIMÔNIOS

    $("#filtro-sala").on("change", function(){

        filtrar_patrimonios();

    });

});


// =========================================
// FUNÇÃO PARA PESQUISA E FILTRO
// =========================================

function filtrar_patrimonios(){

    let pesquisa = $("#pesquisar-patrimonio")
        .val().trim().toLowerCase();

    let sala = $("#filtro-sala").val();

    let total = 0;

    $(".linha-patrimonio").each(function(){

        let texto = $(this).text().toLowerCase();

        let sala_patrimonio = $(this).attr("data-sala");

        if(texto.includes(pesquisa) &&
           (sala == "" || sala == sala_patrimonio)){

            $(this).show();

            total++;

        }else{

            $(this).hide();

        }

    });

    $("#total-patrimonios").text(total);

}
