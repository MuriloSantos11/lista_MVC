
<?php
declare(strict_types=1);

namespace App\Core;

use RuntimeException;

abstract class Controller
{
    // Renderiza as views com os dados recebidos
    protected function renderizar(string $view, array $dados = []): void
    {
        extract($dados, EXTR_SKIP);

        $arquivoView = dirname(__DIR__) . "/Views/{$view}.php";

        if (!file_exists($arquivoView)) {
            throw new RuntimeException("A view nao foi localizada: {$arquivoView}");
        }

        require_once dirname(__DIR__) . "/Views/layout/header.php";
        require_once $arquivoView;
        require_once dirname(__DIR__) . "/Views/layout/footer.php";
    }

    // Retorna dados no formato JSON
    protected function renderizarJson(array $dados, int $status = 200): void
    {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code($status);

        echo json_encode(
            $dados,
            JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
        );
    }

    // Redireciona para outra rota
    protected function redirecionar(string $rota): void
    {
        header("Location: {$rota}");
        exit;
    }

    // Obtém o token CSRF da sessão
    protected function obterCsrfToken(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return (string) $_SESSION['csrf_token'];
    }

    // Valida o token CSRF recebido
    protected function validarCsrfToken(?string $token): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $sessaoToken = $_SESSION['csrf_token'] ?? '';

        return !empty($token) && hash_equals((string) $sessaoToken, (string) $token);
    }
}
