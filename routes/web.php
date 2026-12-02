<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Middleware\LogadoWebMiddleware;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\LogadoAdminMiddleware;
use App\Http\Controllers\FuncionarioController;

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