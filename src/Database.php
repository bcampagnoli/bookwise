<?php

namespace App;

use PDO;
use PDOStatement;

class Database
{
    private PDO $db;

    public function __construct(array $config)
    {
        $this->db = new PDO($config['driver'] . ':' . $config['database']);

        // No SQLite as chaves estrangeiras vêm desligadas por padrão
        $this->db->exec('PRAGMA foreign_keys = ON');
    }

    public function query(string $query, ?string $class = null, array $params = []): PDOStatement
    {
        $prepare = $this->db->prepare($query);

        if ($class) {
            $prepare->setFetchMode(PDO::FETCH_CLASS, $class);
        }

        $prepare->execute($params);

        return $prepare;
    }

    /** Executa um script SQL com vários comandos. */
    public function executarScript(string $sql): void
    {
        $this->db->exec($sql);
    }
}
