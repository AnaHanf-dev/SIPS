<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\funcionarios;
use App\Models\patrimonio;
use App\Models\salas;

class AdminController extends Controller
{
    public function mostrarAdmin(Request $request)
    {

        // FUNCIONÁRIOS

        $funcionarios = funcionarios::select(
            'id',
            'nome_funcionario',
            'foto',
            'email',
            'NIF',
            'cargo'
        )->orderBy('nome_funcionario')->get();


        // PATRIMÔNIOS

        $patrimonios = patrimonio::with([
            'funcionarios',
            'sala.bloco'
        ])->orderBy('nome_patrimonio')->get();


        // SALAS

        $salas = salas::with('bloco')
            ->orderBy('nome_sala')
            ->get();


        // RETORNAR O PAINEL

        return view('Painel')
            ->with('funcionarios', $funcionarios)
            ->with('patrimonios', $patrimonios)
            ->with('salas', $salas);

    }
}
