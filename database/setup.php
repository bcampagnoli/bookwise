<?php

/**
 * Cria o banco SQLite com dados fictícios de demonstração.
 * Uso: php database/setup.php
 */

require __DIR__ . '/../vendor/autoload.php';

$arquivo = config('database')['database'];

if (file_exists($arquivo)) {
    fwrite(STDERR, "O banco já existe: {$arquivo}\nApague o arquivo para recriar do zero.\n");
    exit(1);
}

db()->executarScript(file_get_contents(__DIR__ . '/schema.sql'));

$senha = password_hash('Bookwise#123', PASSWORD_DEFAULT);

foreach ([['Ana Demo', 'ana@example.com'], ['Leo Demo', 'leo@example.com']] as [$nome, $email]) {
    db()->query(
        'insert into usuarios (nome, email, senha) values (:nome, :email, :senha)',
        params: compact('nome', 'email', 'senha')
    );
}

$livros = [
    ['Dom Casmurro', 'Machado de Assis', 1899, 'Bentinho relembra a juventude, o amor por Capitu e a dúvida que o acompanhou pela vida toda.', 1],
    ['Memórias Póstumas de Brás Cubas', 'Machado de Assis', 1881, 'Um defunto autor conta, com ironia, a própria vida e os costumes da sua época.', 1],
    ['Vidas Secas', 'Graciliano Ramos', 1938, 'Uma família de retirantes e a cachorra Baleia atravessam o sertão em busca de sobrevivência.', 1],
    ['Capitães da Areia', 'Jorge Amado', 1937, 'Um grupo de meninos abandonados vive nas ruas de Salvador.', 2],
    ['A Hora da Estrela', 'Clarice Lispector', 1977, 'Macabéa, datilógrafa alagoana, tenta encontrar seu lugar no Rio de Janeiro.', 2],
    ['O Cortiço', 'Aluísio Azevedo', 1890, 'O cotidiano e os conflitos dos moradores de um cortiço carioca no século XIX.', 2],
];

foreach ($livros as [$titulo, $autor, $ano, $descricao, $usuario_id]) {
    db()->query(
        'insert into livros (titulo, autor, ano_de_lancamento, descricao, usuario_id)
         values (:titulo, :autor, :ano, :descricao, :usuario_id)',
        params: compact('titulo', 'autor', 'ano', 'descricao', 'usuario_id')
    );
}

$avaliacoes = [
    [2, 1, 'Terminei e fui direto reler o começo. A dúvida é a melhor parte.', 5],
    [1, 1, 'Capítulos curtos e um narrador em quem não dá para confiar.', 4],
    [2, 2, 'Muito mais engraçado do que eu esperava.', 5],
    [2, 3, 'Seco e bonito. O capítulo da Baleia é inesquecível.', 5],
    [1, 4, 'Os personagens ficam com você depois da leitura.', 4],
    [1, 5, 'Curto, estranho e muito humano.', 4],
    [1, 6, 'Bom retrato da época, mas o ritmo cai no meio.', 3],
];

foreach ($avaliacoes as [$usuario_id, $livro_id, $avaliacao, $nota]) {
    db()->query(
        'insert into avaliacoes (usuario_id, livro_id, avaliacao, nota)
         values (:usuario_id, :livro_id, :avaliacao, :nota)',
        params: compact('usuario_id', 'livro_id', 'avaliacao', 'nota')
    );
}

echo "Banco criado em {$arquivo}\nEntre com ana@example.com e a senha Bookwise#123\n";
