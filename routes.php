<?php

$caminho = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$controller = trim($caminho, '/') ?: 'index';

// Só letras minúsculas e hífen: impede que a URL aponte para fora de controllers/
if (! preg_match('/^[a-z-]+$/', $controller)) {
    abort(404);
}

$arquivo = base_path("controllers/{$controller}.controller.php");

if (! file_exists($arquivo)) {
    abort(404);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificar_csrf();
}

require $arquivo;
