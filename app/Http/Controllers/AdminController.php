<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\funcionarios;

class AdminController extends Controller
{
    public function mostrarAdmin(Request $request)
    {
        $funcionarios = funcionarios::select(
            'id',
            'nome_funcionario',
            'email',
            'NIF',
            'cargo'
        )->orderBy('nome_funcionario')->get();

        return view('Painel')
            ->with('funcionarios', $funcionarios);
    }
}
