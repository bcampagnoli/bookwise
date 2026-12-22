<?php

namespace App\Models;

class Avaliacao
{
    public $id;
    public $usuario_id;
    public $livro_id;
    public $avaliacao;
    public $nota;

    public static function doLivro($livro_id)
    {
        return db()->query(
            query: 'select * from avaliacoes where livro_id = :livro_id order by id desc',
            class: self::class,
            params: ['livro_id' => $livro_id]
        )->fetchAll();
    }
}
