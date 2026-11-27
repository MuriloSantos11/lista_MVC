<?php
declare(strict_types=1);

// Simula a busca de um produto pelo ID
function buscarProduto(int $id): ?array
{
    $produtos = [
        1 => ['id' => 1, 'nome' => 'Broca HSS'],
        2 => ['id' => 2, 'nome' => 'Paquímetro']
    ];

    return $produtos[$id] ?? null;
}

// Recebe o ID da URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$produto = buscarProduto($id);

// Exibe o resultado da busca
if (!$produto) {
    http_response_code(404);
    exit('Produto não encontrado!');
}

echo 'Produto: ' . htmlspecialchars($produto['nome']);
