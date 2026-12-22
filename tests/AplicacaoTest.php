<?php

namespace Tests;

use CURLFile;
use PDO;
use PHPUnit\Framework\TestCase;

/** Sobe o servidor embutido do PHP com um banco temporário e navega pelo app. */
class AplicacaoTest extends TestCase
{
    private const SENHA = 'Bookwise#123';

    private static $servidor;
    private static string $url;
    private static string $banco;
    private static string $log;

    private $curl;
    private array $temporarios = [];

    public static function setUpBeforeClass(): void
    {
        self::$banco = sys_get_temp_dir() . '/bookwise-' . bin2hex(random_bytes(6)) . '.sqlite';
        self::$log = self::$banco . '.log';

        $socket = stream_socket_server('tcp://127.0.0.1:0');
        $endereco = stream_socket_get_name($socket, false);
        fclose($socket);
        self::$url = "http://{$endereco}";

        $ambiente = ['DB_DATABASE' => self::$banco] + getenv();
        $raiz = dirname(__DIR__);
        $saida = [1 => ['file', self::$log, 'a'], 2 => ['file', self::$log, 'a']];

        $setup = proc_open([PHP_BINARY, 'database/setup.php'], $saida, $pipes, $raiz, $ambiente);
        self::assertSame(0, proc_close($setup), 'o setup do banco falhou');

        self::$servidor = proc_open(
            [PHP_BINARY, '-d', 'display_errors=1', '-d', 'error_reporting=-1', '-S', $endereco, '-t', 'public'],
            $saida,
            $pipes,
            $raiz,
            $ambiente
        );

        for ($i = 0; $i < 100; $i++) {
            if ($conexao = @stream_socket_client("tcp://{$endereco}", timeout: 1)) {
                fclose($conexao);

                return;
            }
            usleep(50_000);
        }

        self::fail('o servidor de teste não subiu');
    }

    public static function tearDownAfterClass(): void
    {
        proc_terminate(self::$servidor);
        proc_close(self::$servidor);
        @unlink(self::$banco);
        @unlink(self::$log);
    }

    protected function setUp(): void
    {
        $this->curl = curl_init();
        curl_setopt_array($this->curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_COOKIEFILE => '',
            CURLOPT_TIMEOUT => 10,
        ]);
    }

    protected function tearDown(): void
    {
        array_map('unlink', array_filter($this->temporarios, 'file_exists'));
    }

    public function test_paginas_publicas_abrem(): void
    {
        $this->assertStringContainsString('Dom Casmurro', $this->get('/'));
        $this->assertStringNotContainsString('Vidas Secas', $this->get('/?pesquisar=Casmurro'));
        $this->assertStringContainsString('reler o começo', $this->get('/livro?id=1'));
        $this->assertStringContainsString('Registro', $this->get('/login'));
    }

    public function test_enderecos_inexistentes_retornam_404(): void
    {
        foreach (['/nao-existe', '/livro?id=999', '/livro', '/..%2fconfig', '/database.sqlite'] as $caminho) {
            $this->get($caminho, 404);
        }
    }

    public function test_media_das_notas(): void
    {
        // Vidas Secas tem uma única avaliação, com nota 5
        $this->assertStringContainsString('⭐⭐⭐⭐⭐&nbsp;(1 Avaliações)', $this->get('/?pesquisar=Vidas'));
    }

    public function test_cadastro_e_login(): void
    {
        $html = $this->post('/registrar', '/login', [
            'nome' => 'Nova Pessoa',
            'email' => 'nova@example.com',
            'email_confirmacao' => 'nova@example.com',
            'senha' => self::SENHA,
        ]);
        $this->assertStringContainsString('Registrado com sucesso!', $html);

        $this->assertStringContainsString('Seja bem-vindo, Nova Pessoa!', $this->login('nova@example.com'));
        $this->assertStringContainsString('Meus livros', $this->get('/meus-livros'));

        $this->assertStringContainsString('Fazer Login', $this->post('/logout', '/', []));
    }

    public function test_cadastro_recusa_email_repetido(): void
    {
        $html = $this->post('/registrar', '/login', [
            'nome' => 'Outra Ana',
            'email' => 'ANA@example.com',
            'email_confirmacao' => 'ANA@example.com',
            'senha' => self::SENHA,
        ]);

        $this->assertStringContainsString('já está sendo usado', $html);
    }

    public function test_login_invalido_mostra_a_mesma_mensagem(): void
    {
        $mensagem = 'Usuário ou senha estão incorretos!';

        $this->assertStringContainsString($mensagem, $this->login('ana@example.com', 'errada'));
        $this->assertStringContainsString($mensagem, $this->login('ninguem@example.com', 'errada'));
        $this->assertStringContainsString('O campo senha é obrigatório.', $this->login('ana@example.com', ''));
    }

    public function test_login_troca_o_id_da_sessao(): void
    {
        $this->get('/login');
        $antes = curl_getinfo($this->curl, CURLINFO_COOKIELIST);

        $this->login();

        $this->assertNotEmpty($antes);
        $this->assertNotSame($antes, curl_getinfo($this->curl, CURLINFO_COOKIELIST));
    }

    public function test_avaliacao_e_salva_e_escapada(): void
    {
        $this->login();

        $html = $this->post('/avaliacao-criar', '/livro?id=2', [
            'livro_id' => 2,
            'avaliacao' => '<script>alert(1)</script>',
            'nota' => 5,
        ]);

        $this->assertStringContainsString('Avaliação criada com sucesso!', $html);
        $this->assertStringContainsString('&lt;script&gt;alert(1)', $html);
        $this->assertStringNotContainsString('<script>alert(1)', $html);
    }

    public function test_avaliacao_recusa_nota_fora_do_intervalo(): void
    {
        $this->login();

        $html = $this->post('/avaliacao-criar', '/livro?id=2', ['livro_id' => 2, 'avaliacao' => 'ok', 'nota' => 99]);

        $this->assertStringContainsString('precisa ser um número entre 1 e 5', $html);
    }

    public function test_avaliar_sem_login_retorna_403(): void
    {
        $this->post('/avaliacao-criar', '/login', ['livro_id' => 1, 'avaliacao' => 'ok', 'nota' => 5], 403);
    }

    public function test_post_sem_token_csrf_e_recusado(): void
    {
        $this->requisicao('/registrar', 419, ['nome' => 'x']);
    }

    public function test_cadastro_de_livro_com_capa(): void
    {
        $this->login();
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');

        $html = $this->cadastrarLivro('Livro Com Capa', $png);
        $this->assertStringContainsString('Livro cadastrado com sucesso!', $html);

        $imagem = $this->imagemDoLivro('Livro Com Capa');
        $this->temporarios[] = dirname(__DIR__) . "/public/{$imagem}";

        // O arquivo foi enviado como capa.php, mas a extensão vem do conteúdo
        $this->assertStringEndsWith('.png', $imagem);
        $this->assertSame($png, $this->get("/{$imagem}"));
    }

    public function test_upload_de_php_e_recusado(): void
    {
        $this->login();

        $html = $this->cadastrarLivro('Livro Malicioso', '<?php echo "executou";');

        $this->assertStringContainsString('A imagem precisa ser JPG, PNG, WEBP ou GIF.', $html);
        $this->assertFalse($this->imagemDoLivro('Livro Malicioso'));
    }

    private function cadastrarLivro(string $titulo, string $conteudoDaCapa): string
    {
        $arquivo = tempnam(sys_get_temp_dir(), 'capa');
        file_put_contents($arquivo, $conteudoDaCapa);
        $this->temporarios[] = $arquivo;

        return $this->post('/livro-criar', '/meus-livros', [
            'titulo' => $titulo,
            'autor' => 'Autor',
            'descricao' => 'Descrição',
            'ano_de_lancamento' => 2000,
            'imagem' => new CURLFile($arquivo, 'image/png', 'capa.php'),
        ]);
    }

    private function imagemDoLivro(string $titulo): string|false
    {
        $consulta = (new PDO('sqlite:' . self::$banco))->prepare('select imagem from livros where titulo = ?');
        $consulta->execute([$titulo]);

        return $consulta->fetchColumn();
    }

    private function login(string $email = 'ana@example.com', string $senha = self::SENHA): string
    {
        return $this->post('/login', '/login', compact('email', 'senha'));
    }

    private function get(string $caminho, int $status = 200): string
    {
        return $this->requisicao($caminho, $status);
    }

    /** Abre a página do formulário, pega o token CSRF e envia os dados. */
    private function post(string $caminho, string $pagina, array $dados, int $status = 200): string
    {
        preg_match('/name="csrf_token" value="(\w+)"/', $this->get($pagina), $token);

        return $this->requisicao($caminho, $status, $dados + ['csrf_token' => $token[1]]);
    }

    private function requisicao(string $caminho, int $status, ?array $dados = null): string
    {
        curl_setopt($this->curl, CURLOPT_URL, self::$url . $caminho);
        $dados === null
            ? curl_setopt($this->curl, CURLOPT_HTTPGET, true)
            : curl_setopt($this->curl, CURLOPT_POSTFIELDS, $dados);

        $html = curl_exec($this->curl);

        $this->assertIsString($html, curl_error($this->curl));
        $this->assertSame($status, curl_getinfo($this->curl, CURLINFO_RESPONSE_CODE), "{$caminho}\n{$html}");
        $this->assertDoesNotMatchRegularExpression('/<b>(Warning|Notice|Deprecated|Fatal error)<\/b>/', $html);

        return $html;
    }
}
