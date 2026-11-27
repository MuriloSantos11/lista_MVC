
<?php
declare(strict_types=1);

namespace App\Core;

final class Roteador
{
    private array $rotas = [];

    // Registra uma rota
    public function registrar(string $metodo, string $rota, callable $acao, array $guards = []): void
    {
        $this->rotas[$metodo][$rota] = [
            'acao' => $acao,
            'guards' => $guards
        ];
    }

    // Registra os acessos no arquivo de log
    private function registrarLog(string $metodo, string $uri): void
    {
        $data = date('d/m/Y H:i:s');
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'Desconhecido';
        $pasta = dirname(__DIR__, 2) . '/logs';

        if (!is_dir($pasta)) {
            mkdir($pasta, 0775, true);
        }

        $mensagem = "$data | $ip | $metodo | $uri" . PHP_EOL;
        file_put_contents($pasta . '/acessos.log', $mensagem, FILE_APPEND | LOCK_EX);
    }

    // Despacha as solicitações para o Controller
    public function despachar(string $metodo, string $uri): void
    {
        $this->registrarLog($metodo, $uri);
        $caminho = parse_url($uri, PHP_URL_PATH);

        foreach ($this->rotas[$metodo] ?? [] as $rota => $dados) {
            $padrao = preg_replace('/\{[a-zA-Z_]+\}/', '([0-9]+)', preg_quote($rota, '#'));

            if (preg_match('#^' . $padrao . '$#', $caminho, $parametros)) {
                array_shift($parametros);
                $this->executarGuards($dados['guards']);
                call_user_func_array($dados['acao'], $parametros);
                return;
            }
        }

        $this->responderNaoEncontrado();
    }

    // Executa os guards de proteção
    private function executarGuards(array $guards): void
    {
        foreach ($guards as $guard) {
            [$classeGuard, $argumentos] = $guard;
            $classeGuard::proteger($argumentos ?? []);
        }
    }

    // Responde quando a rota não é encontrada
    private function responderNaoEncontrado(): void
    {
        http_response_code(404);
        echo "<h1>404 - Rota Não Encontrada</h1>";
        echo "<p><a href='/'>Voltar para o Início</a></p>";
    }
}
