<?php

use App\Models\Livro;

$pesquisar = texto($_GET, 'pesquisar');

view('index', [
    'livros' => Livro::all($pesquisar),
    'pesquisar' => $pesquisar,
]);
