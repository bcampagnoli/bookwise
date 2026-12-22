<?php

namespace App\Models;

class Usuario
{
    public $id;
    public $nome;
    public $email;
    public $senha;

    public static function porEmail($email)
    {
        return db()->query(
            query: 'select * from usuarios where lower(email) = lower(:email)',
            class: self::class,
            params: ['email' => $email]
        )->fetch();
    }
}
