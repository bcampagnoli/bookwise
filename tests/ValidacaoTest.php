<?php

namespace Tests;

use App\Validacao;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ValidacaoTest extends TestCase
{
    protected function setUp(): void
    {
        $_SESSION = [];
    }

    #[DataProvider('casos')]
    public function test_regras(string $regra, string $valor, bool $passa): void
    {
        $validacao = Validacao::validar(['campo' => [$regra]], ['campo' => $valor]);

        $this->assertSame($passa, $validacao->validacoes === []);
    }

    public static function casos(): array
    {
        return [
            'required aceita um caractere' => ['required', '5', true],
            'required recusa espaços' => ['required', '   ', false],
            'min aceita o limite exato' => ['min:3', 'abc', true],
            'min recusa abaixo do limite' => ['min:3', 'ab', false],
            'max conta acentos como um caractere' => ['max:3', 'ção', true],
            'max recusa acima do limite' => ['max:3', 'abcd', false],
            'email válido' => ['email', 'ana@example.com', true],
            'email inválido' => ['email', 'ana@', false],
            'between dentro' => ['between:1,5', '5', true],
            'between fora' => ['between:1,5', '6', false],
            'between recusa texto' => ['between:1,5', 'abc', false],
            'strong com especial' => ['strong', 'abc#', true],
            'strong sem especial' => ['strong', 'abc', false],
        ];
    }

    public function test_campo_ausente_ou_array_conta_como_vazio(): void
    {
        $validacao = Validacao::validar(
            ['nome' => ['required'], 'email' => ['required']],
            ['email' => ['x']]
        );

        $this->assertCount(2, $validacao->validacoes);
    }

    public function test_confirmed_compara_com_o_campo_de_confirmacao(): void
    {
        $regras = ['email' => ['confirmed']];

        $this->assertSame([], Validacao::validar($regras, ['email' => 'a', 'email_confirmacao' => 'a'])->validacoes);
        $this->assertCount(1, Validacao::validar($regras, ['email' => 'a', 'email_confirmacao' => 'b'])->validacoes);
    }

    public function test_erros_ficam_separados_por_formulario(): void
    {
        $this->assertTrue(Validacao::validar(['nome' => ['required']], [])->naoPassou('registrar'));

        $this->assertFalse(flash()->get('validacoes_login'));
        $this->assertCount(1, flash()->get('validacoes_registrar'));
        $this->assertFalse(flash()->get('validacoes_registrar'), 'a mensagem só aparece uma vez');
    }
}
