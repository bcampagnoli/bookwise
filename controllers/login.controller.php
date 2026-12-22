<?php

use App\Models\Usuario;
use App\Validacao;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $validacao = Validacao::validar([
        'email' => ['required', 'email'],
        'senha' => ['required'],
    ], $_POST);

    if ($validacao->naoPassou('login')) {
        redirect('/login');
    }

    $usuario = Usuario::porEmail(texto($_POST, 'email'));

    // Mesma mensagem nos dois casos, para não revelar quais e-mails existem
    if (! $usuario || ! password_verify(texto($_POST, 'senha'), $usuario->senha)) {
        flash()->push('validacoes_login', ['Usuário ou senha estão incorretos!']);
        redirect('/login');
    }

    // Novo id de sessão após o login, contra session fixation
    session_regenerate_id(true);

    $usuario->senha = null;
    $_SESSION['auth'] = $usuario;

    flash()->push('mensagem', "Seja bem-vindo, {$usuario->nome}!");
    redirect('/');
}

view('login');
