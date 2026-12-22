<?php

namespace App;

/** Mensagens guardadas na sessão e exibidas uma única vez. */
class Flash
{
    public function push($chave, $valor)
    {
        $_SESSION['flash'][$chave] = $valor;
    }

    public function get($chave)
    {
        $valor = $_SESSION['flash'][$chave] ?? false;

        unset($_SESSION['flash'][$chave]);

        return $valor;
    }
}
