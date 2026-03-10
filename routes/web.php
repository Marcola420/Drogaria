<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\PerfilController;

// Página de login (exibe o formulário)
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Recebe o POST do formulário de login
Route::post('/login', function (\Illuminate\Http\Request $request) {
    $credenciais = $request->only('email', 'password');

    if (Auth::attempt($credenciais)) {
        return redirect()->intended('/'); // Redireciona para dashboard ou página desejada
    }

    // Volta para login com erro e mantém email preenchido
    return redirect()->back()->withErrors(['email' => 'Credenciais inválidas'])->withInput();
});

// Logout via POST (protege o sistema)
Route::post('/logout', function () {
    Auth::logout();
    return redirect()->route('login');
})->name('logout');

// Página pública inicial da farmácia (lista de produtos)
Route::get('/loja', [ProdutoController::class, 'site'])->name('site.home');

// Rota de busca pública
Route::get('/loja/buscar', [ProdutoController::class, 'buscar'])->name('site.buscar');

// Site público — lista de produtos
Route::get('/loja', [ProdutoController::class, 'site'])->name('site.home');

// Pesquisa de produtos
Route::get('/loja/buscar', [ProdutoController::class, 'buscar'])->name('site.buscar');


// Rotas protegidas por autenticação
Route::middleware('auth')->group(function () {

    Route::get('/', function () {
        return view('dashboard');
    })->name('home');

    Route::resource('clientes', ClienteController::class);
    Route::resource('produtos', ProdutoController::class);

    Route::get('/perfil', [PerfilController::class, 'index'])->name('perfil.index');
    Route::get('/perfil/editar', [PerfilController::class, 'edit'])->name('perfil.edit');
    Route::put('/perfil', [PerfilController::class, 'update'])->name('perfil.update');
});