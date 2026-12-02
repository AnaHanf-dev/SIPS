<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Middleware\LogadoWebMiddleware;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\LogadoAdminMiddleware;
use App\Http\Controllers\FuncionarioController;
use App\Http\Controllers\PerfilController;


Route::get('/', function () {
    return view('index');
})->name('inicio');

Route::get('/entrar', function () {
    return view('login');
})->name('entrar');


Route::get('/logint', [LoginController::class, 'mostrarlogin'])->name('log');

Route::get('/home', [HomeController::class, 'mostrarHome'])->middleware(LogadoWebMiddleware::class)->name('home');

Route::get('/painel', [AdminController::class, 'mostrarAdmin'])->middleware(LogadoAdminMiddleware::class)->name('painel');

Route::get('/editar_funcionario/{id}',[FuncionarioController::class, 'editar_funcionario_html'])->middleware(LogadoAdminMiddleware::class)->whereNumber('id')->name('editar_funcionario');


// PERFIL DO FUNCIONÁRIO

Route::get('/perfil',
    [PerfilController::class, 'mostrarPerfil'])
    ->middleware(LogadoWebMiddleware::class)
    ->name('perfil');

Route::post('/perfil/alterar_foto',
    [PerfilController::class, 'alterar_foto'])
    ->middleware(LogadoWebMiddleware::class)
    ->name('perfil.alterar_foto');

Route::delete('/perfil/remover_foto',
    [PerfilController::class, 'remover_foto'])
    ->middleware(LogadoWebMiddleware::class)
    ->name('perfil.remover_foto');

Route::get('/perfil/foto/{id}',
    [PerfilController::class, 'ver_foto'])
    ->middleware(LogadoWebMiddleware::class)
    ->whereNumber('id')
    ->name('perfil.foto');
