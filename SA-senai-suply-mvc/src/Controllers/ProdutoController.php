
<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Logger;
use App\Models\Produto;

final class ProdutoController extends Controller
{
    // Lista os produtos
    public function listar(): void
    {
        $categoria = trim($_GET['categoria'] ?? '');

        $produtos = $categoria === ''
            ? Produto::listarTodos()
            : Produto::buscarPorCategoria($categoria);

        $this->renderizar('produtos/listar', [
            'titulo' => 'Catálogo Geral de Insumos',
            'produtos' => $produtos,
            'categoria' => $categoria,
            'csrfToken' => $this->obterCsrfToken()
        ]);
    }

    // Retorna os produtos em JSON
    public function listarJson(): void
    {
        $produtos = Produto::listarTodos();
        $this->renderizarJson($produtos);
    }

    // Exibe os detalhes de um produto
    public function detalhar(int $id): void
    {
        $produto = Produto::buscarPorId($id);

        if (!$produto) {
            http_response_code(404);
            echo 'Produto não encontrado!';
            return;
        }

        $this->renderizar('produtos/detalhe', [
            'titulo' => 'Detalhes do Produto',
            'produto' => $produto
        ]);
    }

    // Renderiza o formulário de cadastro
    public function formulario(): void
    {
        $this->renderizar('produtos/criar', [
            'titulo' => 'Cadastro de Novo Insumo',
            'csrfToken' => $this->obterCsrfToken()
        ]);
    }

    // Cadastra um produto
    public function salvar(): void
    {
        if (!$this->validarCsrfToken($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            exit('Falha CSRF.');
        }

        $nome = trim($_POST['nome'] ?? '');
        $cat = trim($_POST['categoria'] ?? '');
        $preco = (float) ($_POST['preco'] ?? 0);
        $est = (int) ($_POST['estoque'] ?? 0);

        if ($nome !== '' && $cat !== '' && $preco > 0 && $est >= 0) {
            Produto::salvar($nome, $cat, $preco, $est);

            Logger::info("Novo insumo cadastrado", [
                'nome' => $nome,
                'categoria' => $cat
            ]);

            $this->redirecionar('/produtos');
        }

        $this->renderizar('produtos/criar', [
            'titulo' => 'Novo Insumo',
            'erro' => 'Preencha todos os campos corretamente.',
            'csrfToken' => $this->obterCsrfToken()
        ]);
    }

    // Exclui um produto
    public function excluir(): void
    {
        if (!$this->validarCsrfToken($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            exit('Falha CSRF.');
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            http_response_code(400);
            exit('ID inválido!');
        }

        Produto::excluir($id);
        $this->redirecionar('/produtos');
    }
}
