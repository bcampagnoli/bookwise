<?php

use App\Database;
use App\Flash;
use App\Models\Usuario;

function base_path($caminho = '')
{
    return __DIR__ . '/' . $caminho;
}

function view($view, $data = [])
{
    foreach ($data as $key => $value) {
        $$key = $value;
    }

    require base_path('views/template/app.php');
}

function abort($code)
{
    http_response_code($code);
    view($code);
    exit();
}

function redirect($caminho)
{
    header("Location: {$caminho}");
    exit();
}

function flash()
{
    return new Flash;
}

function config($chave = null)
{
    $config = require base_path('config.php');

    return $chave === null ? $config : $config[$chave];
}

/** Conexão única, reaproveitada durante toda a requisição. */
function db(): Database
{
    static $database = null;

    return $database ??= new Database(config('database'));
}

function auth(): ?Usuario
{
    return $_SESSION['auth'] ?? null;
}

/** Escapa texto antes de imprimir no HTML (proteção contra XSS). */
function e($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

/** Lê um campo da requisição como texto. Ausente ou array vira string vazia. */
function texto(array $origem, string $chave): string
{
    $valor = $origem[$chave] ?? '';

    return is_string($valor) ? trim($valor) : '';
}

function csrf_token(): string
{
    return $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

function verificar_csrf(): void
{
    if (! hash_equals(csrf_token(), texto($_POST, 'csrf_token'))) {
        abort(419);
    }
}
