<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\funcionarios;

class PerfilController extends Controller
{

    // MOSTRAR PÁGINA DE PERFIL

    public function mostrarPerfil(Request $request)
    {
        $funcionario = $request->funcionario;

        return view('perfil')
            ->with('funcionario', $funcionario);
    }


    // ALTERAR FOTO DE PERFIL

    public function alterar_foto(Request $request)
    {

        $request->validate([

            'foto' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
                'dimensions:max_width=4096,max_height=4096'
            ],

        ], [

            'foto.required' => 'Selecione uma fotografia.',
            'foto.image' => 'Selecione uma imagem válida.',
            'foto.mimes' => 'Utilize JPG, PNG ou WEBP.',
            'foto.max' => 'A imagem deve possuir até 5 MB.',
            'foto.dimensions' => 'A imagem deve possuir até 4096 pixels de largura e altura.',

        ]);

        $novo_caminho = null;

        try {

            $funcionario = $request->funcionario;

            $foto_antiga = $funcionario->foto_perfil;

            // Armazenar nova fotografia

            $novo_caminho = $request->file('foto')
                ->store('perfis', 'local');

            if(!$novo_caminho){
                throw new \RuntimeException(
                    'Falha ao armazenar a fotografia.'
                );
            }

            // Salvar caminho no banco

            $funcionario->foto_perfil = $novo_caminho;

            $funcionario->save();

        }catch(\Throwable $th){

            if($novo_caminho){
                Storage::disk('local')->delete($novo_caminho);
            }

            report($th);

            return response()->json([
                'mensagem' => 'Erro ao atualizar a fotografia.',
                'error' => 's'
            ], 500);

        }

        // Excluir fotografia antiga após salvar a nova

        if($foto_antiga){

            try {

                Storage::disk('local')->delete($foto_antiga);

            }catch(\Throwable $th){

                report($th);

            }

        }

        return response()->json([
            'mensagem' => 'Foto de perfil atualizada!',
            'error' => 'n'
        ], 200);

    }


    // REMOVER FOTO DE PERFIL

    public function remover_foto(Request $request)
    {

        try {

            $funcionario = $request->funcionario;

            $foto_antiga = $funcionario->foto_perfil;

            $funcionario->foto_perfil = null;

            $funcionario->save();

        }catch(\Throwable $th){

            report($th);

            return response()->json([
                'mensagem' => 'Erro ao remover a fotografia.',
                'error' => 's'
            ], 500);

        }

        if($foto_antiga){

            try {

                Storage::disk('local')->delete($foto_antiga);

            }catch(\Throwable $th){

                report($th);

            }

        }

        return response()->json([
            'mensagem' => 'Foto de perfil removida!',
            'error' => 'n'
        ], 200);

    }


    // EXIBIR FOTO DE PERFIL

    public function ver_foto(Request $request, $id)
    {

        $funcionario = funcionarios::findOrFail($id);

        if(!$funcionario->foto_perfil){

            abort(404);

        }

        if(!Storage::disk('local')->exists(
            $funcionario->foto_perfil
        )){

            abort(404);

        }

        return Storage::disk('local')->response(
            $funcionario->foto_perfil,
            null,
            [
                'Cache-Control' => 'private, no-store',
                'X-Content-Type-Options' => 'nosniff'
            ]
        );

    }

}
