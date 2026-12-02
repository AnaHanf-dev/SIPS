
$(document).ready(function(){

    let preview_original = $("#preview-avatar").html();

    let preview_url = null;


    // =====================================
    // PRÉ-VISUALIZAR FOTO
    // =====================================

    $("#foto-perfil").on("change", function(){

        let arquivo = this.files[0];

        if(!arquivo){

            return false;

        }

        let tipos = [
            "image/jpeg",
            "image/png",
            "image/webp"
        ];

        if(!tipos.includes(arquivo.type)){

            Swal.fire({
                icon: 'error',
                title: 'Imagem inválida',
                text: 'Utilize JPG, PNG ou WEBP.'
            });

            cancelar_preview();

            return false;

        }

        if(arquivo.size > 5 * 1024 * 1024){

            Swal.fire({
                icon: 'error',
                title: 'Imagem muito grande',
                text: 'O limite é de 5 MB.'
            });

            cancelar_preview();

            return false;

        }

        if(preview_url){

            URL.revokeObjectURL(preview_url);

        }

        preview_url = URL.createObjectURL(arquivo);

        let avatar = $("#preview-avatar .avatar");

        avatar.find(".avatar-imagem").remove();

        $("<img>", {

            src: preview_url,
            class: "avatar-imagem",
            alt: "Prévia da fotografia"

        }).appendTo(avatar);

        $("#btn-salvar-foto").prop("hidden", false);

        $("#btn-cancelar-foto").prop("hidden", false);

    });


    // =====================================
    // CANCELAR PRÉ-VISUALIZAÇÃO
    // =====================================

    function cancelar_preview(){

        if(preview_url){

            URL.revokeObjectURL(preview_url);

            preview_url = null;

        }

        $("#preview-avatar").html(preview_original);

        $("#foto-perfil").val("");

        $("#btn-salvar-foto").prop("hidden", true);

        $("#btn-cancelar-foto").prop("hidden", true);

    }


    $("#btn-cancelar-foto").on("click", function(){

        cancelar_preview();

    });


    // =====================================
    // SALVAR FOTO
    // =====================================

    $("#btn-salvar-foto").on("click", function(){

        if($("#foto-perfil")[0].files.length == 0){

            Swal.fire({
                icon: 'error',
                title: 'Erro',
                text: 'Selecione uma fotografia.'
            });

            return false;

        }

        let dados = new FormData($("#form-foto")[0]);

        $("#btn-salvar-foto").prop("disabled", true);
        $("#btn-cancelar-foto").prop("disabled", true);
        $("#foto-perfil").prop("disabled", true);
        $("#btn-remover-foto").prop("disabled", true);

        $.ajax({

            url: "/perfil/alterar_foto",

            type: "POST",

            dataType: "json",

            data: dados,

            processData: false,

            contentType: false,

            success: function(response){

                if(response.error == 'n'){

                    Swal.fire({

                        icon: 'success',
                        title: 'Foto atualizada',
                        text: response.mensagem

                    }).then(function(){

                        window.location.reload();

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
                    text: xhr.responseJSON?.errors?.foto?.[0] ||
                          xhr.responseJSON?.mensagem ||
                          xhr.responseJSON?.message ||
                          'Não foi possível atualizar a fotografia.'

                });

            },

            complete: function(){

                $("#btn-salvar-foto").prop("disabled", false);
                $("#btn-cancelar-foto").prop("disabled", false);
                $("#foto-perfil").prop("disabled", false);
                $("#btn-remover-foto").prop("disabled", false);

            }

        });

    });


    // =====================================
    // REMOVER FOTO
    // =====================================

    $("#btn-remover-foto").on("click", function(){

        Swal.fire({

            icon: 'warning',

            title: 'Remover fotografia?',

            text: 'Seu perfil voltará a apresentar suas iniciais.',

            showCancelButton: true,

            confirmButtonText: 'Remover fotografia',

            cancelButtonText: 'Cancelar',

            focusCancel: true

        }).then(function(result){

            if(result.isConfirmed){

                $("#btn-remover-foto").prop("disabled", true);
                $("#btn-salvar-foto").prop("disabled", true);
                $("#foto-perfil").prop("disabled", true);

                $.ajax({

                    url: "/perfil/remover_foto",

                    type: "DELETE",

                    dataType: "json",

                    data: {

                        _token: $("#form-foto input[name='_token']").val()

                    },

                    success: function(response){

                        if(response.error == 'n'){

                            Swal.fire({

                                icon: 'success',
                                title: 'Foto removida',
                                text: response.mensagem

                            }).then(function(){

                                window.location.reload();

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
                                  'Não foi possível remover a fotografia.'

                        });

                    },

                    complete: function(){

                        $("#btn-remover-foto").prop("disabled", false);
                        $("#btn-salvar-foto").prop("disabled", false);
                        $("#foto-perfil").prop("disabled", false);

                    }

                });

            }

        });

    });

});
