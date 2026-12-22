<?php

use App\Models\Livro;
use App\Validacao;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/');
}

if (! auth()) {
    abort(403);
}

$livro = Livro::get(texto($_POST, 'livro_id'));

if (! $livro) {
    abort(404);
}

$validacao = Validacao::validar([
    'avaliacao' => ['required'],
    'nota' => ['required', 'between:1,5'],
], $_POST);

if ($validacao->naoPassou()) {
    redirect("/livro?id={$livro->id}");
}

db()->query(
    query: 'insert into avaliacoes (usuario_id, livro_id, avaliacao, nota)
            values (:usuario_id, :livro_id, :avaliacao, :nota)',
    params: [
        'usuario_id' => auth()->id,
        'livro_id' => $livro->id,
        'avaliacao' => texto($_POST, 'avaliacao'),
        'nota' => (int) texto($_POST, 'nota'),
    ]
);

flash()->push('mensagem', 'Avaliação criada com sucesso!');
redirect("/livro?id={$livro->id}");
