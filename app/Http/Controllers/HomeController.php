<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class HomeController extends Controller
{
    public function mostrarHome_teste(Request $request){
        $funcionario = $request->funcionario;
        $admin = $request->admin;
        return view('home_teste')->with('funcionario', $funcionario)->with('admin', $admin);
    }

    public function mostrarHome(Request $request)
    {
        $funcionario = $request->funcionario;
        $admin = $request->admin;

        $movimentacoes = DB::table('log_movimentacao as log')
            ->leftJoin('patrimonio as p', 'log.id_patri', '=', 'p.id')
            ->leftJoin('salas as origem', 'log.id_sala_origem', '=', 'origem.id')
            ->leftJoin('salas as destino', 'log.id_sala_destino', '=', 'destino.id')
            ->where('log.id_funcionario', $funcionario->id)
            ->select(
                'log.id',
                'log.data_movimentacao',
                'p.nome_patrimonio',
                'p.n_patrimonio',
                'origem.nome_sala as sala_origem',
                'destino.nome_sala as sala_destino'
            )
            ->orderByDesc('log.data_movimentacao')
            ->limit(4)
            ->get();

        $concluidasHoje = DB::table('log_movimentacao')
            ->where('id_funcionario', $funcionario->id)
            ->whereDate('data_movimentacao', Carbon::today())
            ->count();

        return view('home', compact(
            'funcionario',
            'admin',
            'movimentacoes',
            'concluidasHoje'
        ));
    }
}
