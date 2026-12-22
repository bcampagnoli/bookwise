<?php

use App\Validacao;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/login');
}

$validacao = Validacao::validar([
    'nome' => ['required', 'max:255'],
    'email' => ['required', 'email', 'confirmed', 'unique:usuarios'],
    'senha' => ['required', 'min:8', 'max:30', 'strong'],
], $_POST);

if ($validacao->naoPassou('registrar')) {
    redirect('/login');
}

db()->query(
    query: 'insert into usuarios (nome, email, senha) values (:nome, :email, :senha)',
    params: [
        'nome' => texto($_POST, 'nome'),
        'email' => texto($_POST, 'email'),
        'senha' => password_hash(texto($_POST, 'senha'), PASSWORD_DEFAULT),
    ]
);

flash()->push('mensagem', 'Registrado com sucesso!');
redirect('/login');
