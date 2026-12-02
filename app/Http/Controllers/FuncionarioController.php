<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\funcionarios;
use App\Models\FunciToken;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;


class FuncionarioController extends Controller
{

    // public function cadastro_html(Request $request){
    //     return view('cadastro_funcionarios');
    // }

    
    public function salvar_funcionario(Request $request){
        $request->validate([

            'nome_funcionario' => 'required|string|max:150',

            'foto' => 'nullable|image|max:1000000000',

            'email' => 'required|string|email|max:150|unique:funcionarios,email',

            'senha' => 'required|string|min:8|confirmed',

            'cargo' => 'required|string|max:100',

            'NIF' => [
                'required',
                'string',
                'unique:funcionarios,NIF',
                'regex:/^(SS|SN)[0-9]{7}$/'
            ],

        ], [

            'email.unique' => 'Este e-mail já está cadastrado.',

            'NIF.unique' => 'Este NIF já está cadastrado.',

            'NIF.regex' => 'O NIF deve começar com SS ou SN e possuir 7 números.',

            'senha.min' => 'A senha deve possuir pelo menos 8 caracteres.',

            'senha.confirmed' => 'As senhas não coincidem.',

        ]);

        try {

            $funcionarios = new funcionarios();

            if ($request->hasFile('foto')) {
                $foto = $request->file('foto');
                $caminho = $foto->store('fotos', 'public');
                $funcionarios->foto = $caminho;
            }

            $funcionarios->nome_funcionario = $request->nome_funcionario;

            $funcionarios->email = $request->email;

            $funcionarios->senha = Hash::make($request->senha);

            $funcionarios->cargo = $request->cargo;

            $funcionarios->NIF = $request->NIF;

            $funcionarios->save();

            return response()->json([
                'mensagem' => 'Funcionário cadastrado com sucesso!',
                'error' => 'n'
            ], 200);

        } catch (\Throwable $th) {

            report($th);

            return response()->json([
                'mensagem' => 'Erro ao cadastrar funcionário.',
                'error' => 's'
            ], 200);

        }
    }

    public function ver_funcionario(Request $request){
        $request->validate([
            'id' => 'required|integer',
        ]);
        $funcionarios = funcionarios::find($request->id);
        if($funcionarios){
            return response()->json(['funcionarios' => $funcionarios, 'error' => 'n'], 200);
        }else{
            return response()->json(['mensagem' => 'Funcionário não encontrado', 'error' => 's'], 200);
        }
    }

    public function listar_funcionarios(Request $request){
        $funcionarios = funcionarios::all();
        return response()->json(['funcionarios' => $funcionarios], 200);
    }

    public function listar_funci_simples(Request $request){
        $funcionarios = funcionarios::select(
            'id',
            'nome_funcionario',
            'email',
            'NIF',
            'cargo'
        )->get();

        return response()->json([
            'funcionarios' => $funcionarios
        ], 200);
    }
 
    public function alterar_funcionario(Request $request){
        $request->validate([
            'id' => 'required|integer|exists:funcionarios,id',
            'nome_funcionario' => 'required|string|max:150',
            'email' => 'required|string|email|max:150',
            'cargo' => 'required|string|max:100',
            'NIF' => ['required', 'string', 'regex:/^(SS|SN)[0-9]{7}$/'],
            'foto' => 'nullable|image|max:1000000000'
        ]);

        try {

            $funcionarios = funcionarios::find($request->id);

            if ($request->hasFile('foto')) {
                $imagem = $request->file('foto');
                $caminho = $imagem->store('fotos', 'public');
                $funcionarios->imagem = $caminho;
            }

            if (!$funcionarios) {
                return response()->json([
                    'mensagem' => 'Funcionário não encontrado',
                    'error' => 's'
                ], 200);
            }

            // Verificar se o NIF já está cadastrado

            if ($funcionarios->NIF != $request->NIF) {

                $funci_nif_igual = funcionarios::where(
                    'NIF', $request->NIF
                )->first();

                if ($funci_nif_igual) {
                    return response()->json([
                        'mensagem' => 'NIF já cadastrado para outro funcionário',
                        'error' => 's'
                    ], 200);
                }
            }

            // Verificar se o e-mail já está cadastrado

            if ($funcionarios->email != $request->email) {

                $funci_email_igual = funcionarios::where(
                    'email', $request->email
                )->first();

                if ($funci_email_igual) {
                    return response()->json([
                        'mensagem' => 'E-mail já cadastrado para outro funcionário',
                        'error' => 's'
                    ], 200);
                }
            }

            // Atualizar os dados

            $funcionarios->nome_funcionario = $request->nome_funcionario;
            $funcionarios->email = $request->email;
            $funcionarios->cargo = $request->cargo;
            $funcionarios->NIF = $request->NIF;

            $funcionarios->save();

            return response()->json([
                'mensagem' => 'Funcionário alterado com sucesso!',
                'error' => 'n'
            ], 200);

        } catch (\Throwable $th) {

            report($th);

            return response()->json([
                'mensagem' => 'Erro ao alterar funcionário',
                'error' => 's'
            ], 200);
        }
    }
   
    public function deletar_funcionario(Request $request){
        $request->validate([
            'id' => 'required|integer|exists:funcionarios,id'
        ]);

        try {

            $funcionarios = funcionarios::find($request->id);

            if ($request->hasFile('foto')) {
                $foto = $request->file('foto');
                $caminho = $foto->store('fotos', 'public');
                $funcionarios->foto = $caminho;
            }

            // Impedir a exclusão da própria conta

            if($funcionarios->id == $request->id_funcionario){

                return response()->json([
                    'mensagem' => 'Você não pode excluir sua própria conta.',
                    'error' => 's'
                ], 200);

            }

            // Verificar se o funcionário é administrador

            $admin = Admin::where(
                'id_funcionario',
                $funcionarios->id
            )->first();

            if($admin){

                return response()->json([
                    'mensagem' => 'Não é possível excluir uma conta administrativa.',
                    'error' => 's'
                ], 200);

            }

            // Verificar patrimônios vinculados

            $patrimonios = DB::table('patrimonio')
                ->where('id_responsa', $funcionarios->id)
                ->exists();

            if($patrimonios){

                return response()->json([
                    'mensagem' => 'Este funcionário possui patrimônios sob sua responsabilidade.',
                    'error' => 's'
                ], 200);

            }

            // Verificar empréstimos vinculados

            if($funcionarios->emprestimos()->exists()){

                return response()->json([
                    'mensagem' => 'Este funcionário possui registros de empréstimos.',
                    'error' => 's'
                ], 200);

            }

            // Verificar histórico de movimentações

            $movimentacoes = DB::table('log_movimentacao')
                ->where('id_funcionario', $funcionarios->id)
                ->exists();

            if($movimentacoes){

                return response()->json([
                    'mensagem' => 'Este funcionário possui registros no histórico de movimentações.',
                    'error' => 's'
                ], 200);

            }

            // Excluir os tokens e o funcionário

            DB::transaction(function() use ($funcionarios){

                FunciToken::where(
                    'id_funcionario',
                    $funcionarios->id
                )->delete();

                $funcionarios->delete();

            });

            return response()->json([
                'mensagem' => 'Funcionário excluído com sucesso!',
                'error' => 'n'
            ], 200);

        }catch(QueryException $e){

            report($e);

            return response()->json([
                'mensagem' => 'Não foi possível excluir o funcionário. Verifique se existem registros vinculados.',
                'error' => 's'
            ], 200);

        }catch(\Throwable $th){

            report($th);

            return response()->json([
                'mensagem' => 'Erro ao excluir funcionário.',
                'error' => 's'
            ], 200);

        }
    }

    public function editar_funcionario_html(Request $request, $id){
        $funcionario = funcionarios::find($id);

        if ($funcionario) {
            return view('editar_funcionario')
                ->with('funcionario', $funcionario);
        }

        return redirect()->route('painel', ['aba' => 'funcionarios']);
    }

    public function login(Request $request){
        $request->validate([
            'email' => 'required',
            'senha' => 'required',
        ]);


        $funcionario = funcionarios::where('email','=', $request->email)->first();
        if($funcionario){
            if(Hash::check($request->senha, $funcionario->senha)){
                $user_token = new FunciToken();
                $user_token->id_funcionario = $funcionario->id;
                $user_token->token = Hash::make($funcionario->id . $funcionario->email . now());
                $user_token->valido_ate = now()->addDays(7);
                $user_token->save();

                return response()->json(['message' => 'Login realizado com sucesso' , 'erro' => 'n', 'token' => $user_token->token,"funcionario_id" => $funcionario->id],200 );

            }else{
            return response()->json(['message' => 'funcionarios ou senha não encontrado', 'erro' => 's'],200);
        }

        }else{
            return response()->json(['message' => 'Email não encontrado', 'erro' => 's'],200);
        }
    }

    public function logout(Request $request){
        $request->validate([
            'token' => 'required|string',
            'id_funcionario' => 'required|integer',
        ]);

        $token = FunciToken::where('id_funcionario', $request->id_funcionario)
        ->where('token', $request->token)
        ->first();

        if($token){
            $token->delete();
            return response()->json(['message' => 'Logout realizado com sucesso', 'erro' => 'n'], 200);
        }else{
            return response()->json(['message' => 'Token inválido ou não encontrado', 'erro' => 's'], 200);
        }
    }

}
        
