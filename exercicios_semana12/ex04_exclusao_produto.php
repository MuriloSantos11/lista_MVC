
<?php
declare(strict_types=1);

// Exclui um produto pelo ID
function excluirProduto(PDO $pdo, int $id): bool
{
    $sql = "DELETE FROM produtos WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);

    return $stmt->execute();
}

// Exemplo de formulário para exclusão
?>
<form method="POST" action="">
    <input type="number" name="id" min="1" required placeholder="ID do produto">
    <button type="submit" onclick="return confirm('Deseja excluir este produto?')">
        Excluir
    </button>
</form>

<?php
// Processa a exclusão quando receber o formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo 'ID recebido: ' . (int) ($_POST['id'] ?? 0);
}
?>
