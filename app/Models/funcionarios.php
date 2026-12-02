<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\emprestimo;

class funcionarios extends Model
{
    protected $table = 'funcionarios';

    protected $fillable = [
        'nome_funcionario',
        'foto',
        'email',
        'senha',
        'cargo',
        'NIF',
    ];

    protected $hidden = [
        'senha',
    ];

    public function emprestimos(){
        return $this->hasMany(emprestimo::class, 'id_funcionario');
    }


    public function iniciais(){
        $nome = trim($this->nome_funcionario);

        $partes = preg_split('/\s+/u', $nome, -1, PREG_SPLIT_NO_EMPTY);

        if(empty($partes)){
            return '?';
        }

        $primeiroNome = $partes[0];

        $primeiraLetra = mb_substr($primeiroNome, 0, 1);

        if(count($partes) > 1){

            $ultimoNome = end($partes);

            $ultimaLetra = mb_substr($ultimoNome, 0, 1);

        }else{

            $ultimaLetra = "";

        }

        $iniciais = $primeiraLetra . $ultimaLetra;

        return mb_strtoupper($iniciais);
    }


    public function corAvatar(){
        $cores = [
            '#fce8e9',
            '#dce8fa',
            '#dcefe3',
            '#eee2fa',
            '#f9e9d2',
            '#e5e5e5'
        ];

        $posicao = $this->id % count($cores);

        return $cores[$posicao];
    }


}
