<?php

use App\Models\Avaliacao;
use App\Models\Livro;

$livro = Livro::get(texto($_GET, 'id'));

if (! $livro) {
    abort(404);
}

view('livro', [
    'livro' => $livro,
    'avaliacoes' => Avaliacao::doLivro($livro->id),
]);
