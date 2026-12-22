<?php

use App\Models\Livro;

if (! auth()) {
    redirect('/login');
}

view('meus-livros', ['livros' => Livro::meus(auth()->id)]);
