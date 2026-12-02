
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\FunciToken;
use App\Models\Admin;
use Carbon\Carbon;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {

        // Receber o token pelo cabeçalho da requisição

        if ($request->bearerToken()) {

            $request->merge([
                'token' => $request->bearerToken(),
                'id_funcionario' => $request->header('X-Funcionario-Id')
            ]);

        }

        // Verificar se o token foi fornecido

        if($request->filled('token') && $request->filled('id_funcionario')){

            $token = FunciToken::where('id_funcionario', $request->id_funcionario)
                ->where('token', $request->token)
                ->where('valido_ate', '>', Carbon::now())
                ->first();

            if($token){

                $admin = Admin::where('id_funcionario', $request->id_funcionario)->first();

                if($admin){

                    return $next($request);

                }else{

                    return response()->json([
                        'mensagem' => 'Você não possui autorização administrativa.',
                        'error' => 's'
                    ], 403);

                }

            }else{

                return response()->json([
                    'mensagem' => 'Token inválido ou expirado.',
                    'error' => 's'
                ], 401);

            }

        }else{

            return response()->json([
                'mensagem' => 'Token não fornecido.',
                'error' => 's'
            ], 401);

        }
    }
}
