<?php

use App\Imagem;
use App\Validacao;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/meus-livros');
}

if (! auth()) {
    abort(403);
}

$validacao = Validacao::validar([
    'titulo' => ['required', 'min:3', 'max:255'],
    'autor' => ['required', 'max:255'],
    'descricao' => ['required'],
    'ano_de_lancamento' => ['required', 'between:1000,' . date('Y')],
], $_POST);

// A capa é opcional
$arquivo = $_FILES['imagem'] ?? null;
$enviouImagem = $arquivo && $arquivo['error'] !== UPLOAD_ERR_NO_FILE;

if ($enviouImagem && $erro = Imagem::erro($arquivo)) {
    $validacao->validacoes[] = $erro;
}

if ($validacao->naoPassou()) {
    redirect('/meus-livros');
}

db()->query(
    query: 'insert into livros (titulo, autor, descricao, ano_de_lancamento, usuario_id, imagem)
            values (:titulo, :autor, :descricao, :ano_de_lancamento, :usuario_id, :imagem)',
    params: [
        'titulo' => texto($_POST, 'titulo'),
        'autor' => texto($_POST, 'autor'),
        'descricao' => texto($_POST, 'descricao'),
        'ano_de_lancamento' => (int) texto($_POST, 'ano_de_lancamento'),
        'usuario_id' => auth()->id,
        'imagem' => $enviouImagem ? Imagem::salvar($arquivo) : null,
    ]
);

flash()->push('mensagem', 'Livro cadastrado com sucesso!');
redirect('/meus-livros');
