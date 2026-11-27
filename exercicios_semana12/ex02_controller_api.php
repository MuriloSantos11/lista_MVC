<?php
declare(strict_types=1);

// Retorna os dados em formato JSON
function renderizarJson(array $dados, int $status = 200): void
{
    header('Content-Type: application/json; charset=utf-8');
    http_response_code($status);
    echo json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}

// Simula o catálogo de produtos
$produtos = [
    ['id' => 1, 'nome' => 'Broca HSS', 'categoria' => 'Usinagem'],
    ['id' => 2, 'nome' => 'Paquímetro', 'categoria' => 'Metrologia']
];

// Retorna os produtos em JSON
renderizarJson($produtos);
