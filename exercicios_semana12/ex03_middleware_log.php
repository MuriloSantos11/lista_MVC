<?php
declare(strict_types=1);

// Registra os dados de acesso
function registrarAcesso(): void
{
    $data = date('d/m/Y H:i:s');
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'Desconhecido';
    $metodo = $_SERVER['REQUEST_METHOD'] ?? 'Desconhecido';
    $uri = $_SERVER['REQUEST_URI'] ?? '/';

    $pasta = __DIR__ . '/logs';

    if (!is_dir($pasta)) {
        mkdir($pasta, 0775, true);
    }

    $mensagem = "$data | $ip | $metodo | $uri" . PHP_EOL;

    file_put_contents($pasta . '/acessos.log', $mensagem, FILE_APPEND | LOCK_EX);
}

// Executa o registro
registrarAcesso();

echo 'Acesso registrado com sucesso!';
