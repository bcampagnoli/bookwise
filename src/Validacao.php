<?php

namespace App;

class Validacao
{
    public $validacoes = [];

    public static function validar($regras, $dados)
    {
        $validacao = new self;

        foreach ($regras as $campo => $regrasDoCampo) {
            $valor = texto($dados, $campo);

            foreach ($regrasDoCampo as $regra) {
                if ($regra === 'confirmed') {
                    $validacao->confirmed($campo, $valor, texto($dados, "{$campo}_confirmacao"));
                } elseif (str_contains($regra, ':')) {
                    [$regra, $argumento] = explode(':', $regra, 2);
                    $validacao->$regra($argumento, $campo, $valor);
                } else {
                    $validacao->$regra($campo, $valor);
                }
            }
        }

        return $validacao;
    }

    /**
     * Guarda os erros na sessão quando houver algum.
     * O nome do formulário separa os erros de telas com mais de um form.
     */
    public function naoPassou($formulario = null)
    {
        if (! $this->validacoes) {
            return false;
        }

        flash()->push($formulario ? "validacoes_{$formulario}" : 'validacoes', $this->validacoes);

        return true;
    }

    private function erro($campo, $mensagem)
    {
        $nome = str_replace('_', ' ', $campo);

        $this->validacoes[] = "O campo {$nome} {$mensagem}";
    }

    private function required($campo, $valor)
    {
        if ($valor === '') {
            $this->erro($campo, 'é obrigatório.');
        }
    }

    // As regras abaixo ignoram valores vazios: quem cuida disso é o required

    private function email($campo, $valor)
    {
        if ($valor !== '' && ! filter_var($valor, FILTER_VALIDATE_EMAIL)) {
            $this->erro($campo, 'é inválido.');
        }
    }

    private function unique($tabela, $campo, $valor)
    {
        if ($valor === '') {
            return;
        }

        $resultado = db()->query(
            query: "select 1 from {$tabela} where lower({$campo}) = lower(:valor)",
            params: ['valor' => $valor]
        )->fetch();

        if ($resultado) {
            $this->erro($campo, 'já está sendo usado.');
        }
    }

    private function confirmed($campo, $valor, $valorDeConfirmacao)
    {
        if ($valor !== $valorDeConfirmacao) {
            $this->erro($campo, 'está diferente da confirmação.');
        }
    }

    private function min($min, $campo, $valor)
    {
        if ($valor !== '' && mb_strlen($valor) < $min) {
            $this->erro($campo, "precisa ter no mínimo {$min} caracteres.");
        }
    }

    private function max($max, $campo, $valor)
    {
        if (mb_strlen($valor) > $max) {
            $this->erro($campo, "precisa ter no máximo {$max} caracteres.");
        }
    }

    private function between($limites, $campo, $valor)
    {
        if ($valor === '') {
            return;
        }

        [$min, $max] = explode(',', $limites);

        $opcoes = ['options' => ['min_range' => (int) $min, 'max_range' => (int) $max]];

        if (filter_var($valor, FILTER_VALIDATE_INT, $opcoes) === false) {
            $this->erro($campo, "precisa ser um número entre {$min} e {$max}.");
        }
    }

    private function strong($campo, $valor)
    {
        if ($valor !== '' && ! strpbrk($valor, '*/-()[]{}%$&#@!?.,;:_+=')) {
            $this->erro($campo, 'precisa ter um caractere especial.');
        }
    }
}
