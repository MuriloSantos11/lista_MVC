
<?php
declare(strict_types=1);

use PDO;

// Busca os produtos pela categoria
function buscarPorCategoria(PDO $pdo, string $categoria): array
{
    $sql = "SELECT * FROM produtos WHERE categoria = :categoria ORDER BY nome ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':categoria', $categoria);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Recebe a categoria selecionada
$categoria = trim($_GET['categoria'] ?? '');

?>

<form method="GET">
    <label for="categoria">Categoria:</label>

    <select name="categoria" id="categoria">
        <option value="Usinagem">Usinagem</option>
        <option value="Furação">Furação</option>
        <option value="Metrologia">Metrologia</option>
        <option value="Lubrificação">Lubrificação</option>
        <option value="Fixação">Fixação</option>
    </select>

    <button type="submit">Filtrar</button>
</form>

<?php
echo 'Categoria selecionada: ' . htmlspecialchars($categoria);
?>
