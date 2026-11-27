
<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\ConexaoBanco;
use PDO;

final class Produto
{
    // Método de conexão com PDO
    private static function pdo(): PDO
    {
        $cfg = dirname(__DIR__, 2) . '/config/database.ini';
        return ConexaoBanco::obterConexao($cfg);
    }

    // Retorna a lista de produtos
    public static function listarTodos(): array
    {
        $sql = "SELECT id, nome, categoria, preco, estoque, cadastrado_em
                FROM produtos ORDER BY nome ASC";

        return self::pdo()->query($sql)->fetchAll();
    }

    // Localiza um produto pelo ID
    public static function buscarPorId(int $id): ?array
    {
        $sql = "SELECT id, nome, categoria, preco, estoque
                FROM produtos WHERE id = :id LIMIT 1";

        $stmt = self::pdo()->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch() ?: null;
    }

    // Cadastra um novo produto
    public static function salvar(string $nome, string $cat, float $preco, int $est): bool
    {
        $sql = "INSERT INTO produtos (nome, categoria, preco, estoque)
                VALUES (:nome, :cat, :preco, :est)";

        $stmt = self::pdo()->prepare($sql);

        return $stmt->execute([
            ':nome' => trim($nome),
            ':cat' => trim($cat),
            ':preco' => $preco,
            ':est' => $est
        ]);
    }

    // Retorna o total em estoque
    public static function totalEstoque(): int
    {
        $sql = "SELECT COALESCE(SUM(estoque), 0) FROM produtos";

        return (int) self::pdo()->query($sql)->fetchColumn();
    }

    // Retorna a quantidade de produtos
    public static function totalInsumos(): int
    {
        $sql = "SELECT COUNT(id) FROM produtos";

        return (int) self::pdo()->query($sql)->fetchColumn();
    }

    // Exclui um produto pelo ID
    public static function excluir(int $id): bool
    {
        $sql = "DELETE FROM produtos WHERE id = :id";
        $stmt = self::pdo()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    // Busca produtos pela categoria
    public static function buscarPorCategoria(string $categoria): array
    {
        $sql = "SELECT * FROM produtos WHERE categoria = :categoria ORDER BY nome ASC";
        $stmt = self::pdo()->prepare($sql);
        $stmt->bindValue(':categoria', $categoria);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
