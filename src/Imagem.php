<?php

namespace App;

use finfo;

/** Valida e guarda a capa enviada no cadastro de livros. */
class Imagem
{
    private const TAMANHO_MAXIMO = 2 * 1024 * 1024;

    private const EXTENSOES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];

    /** Devolve a mensagem de erro, ou null se o arquivo puder ser salvo. */
    public static function erro(array $arquivo): ?string
    {
        if (in_array($arquivo['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)
            || $arquivo['size'] > self::TAMANHO_MAXIMO) {
            return 'A imagem precisa ter no máximo 2 MB.';
        }

        if ($arquivo['error'] !== UPLOAD_ERR_OK) {
            return 'Não foi possível enviar a imagem.';
        }

        if (! self::extensao($arquivo['tmp_name'])) {
            return 'A imagem precisa ser JPG, PNG, WEBP ou GIF.';
        }

        return null;
    }

    public static function salvar(array $arquivo): string
    {
        $caminho = 'images/' . bin2hex(random_bytes(16)) . '.' . self::extensao($arquivo['tmp_name']);

        if (! move_uploaded_file($arquivo['tmp_name'], base_path("public/{$caminho}"))) {
            throw new \RuntimeException('Falha ao salvar a imagem enviada.');
        }

        return $caminho;
    }

    /** A extensão vem do conteúdo do arquivo, nunca do nome enviado pelo usuário. */
    public static function extensao(string $arquivo): ?string
    {
        return self::EXTENSOES[(new finfo(FILEINFO_MIME_TYPE))->file($arquivo)] ?? null;
    }
}
