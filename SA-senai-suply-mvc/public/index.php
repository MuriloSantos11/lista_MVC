
<?php
declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\HomeController;
use App\Controllers\ProdutoController;
use App\Controllers\MovimentacaoController;
use App\Core\AuthGuard;
use App\Core\Roteador;

// Inicia a sessão
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Carrega o autoload
require_once dirname(__DIR__) . '/vendor/autoload.php';

// Cria o roteador
$roteador = new Roteador();

// Rotas públicas
$roteador->registrar('GET', '/login', [AuthController::class, 'formularioLogin']);
$roteador->registrar('POST', '/login', [AuthController::class, 'login']);

// Permissões de consulta
$guardConsulta = [[AuthGuard::class, ['gestor', 'almoxarife', 'admin']]];

// Rotas de consulta
$roteador->registrar('GET', '/', [HomeController::class, 'index'], $guardConsulta);
$roteador->registrar('GET', '/produtos', [ProdutoController::class, 'listar'], $guardConsulta);
$roteador->registrar('GET', '/produtos/detalhe/{id}', [ProdutoController::class, 'detalhar'], $guardConsulta);
$roteador->registrar('GET', '/api/produtos', [ProdutoController::class, 'listarJson'], $guardConsulta);
$roteador->registrar('GET', '/movimentacoes', [MovimentacaoController::class, 'historico'], $guardConsulta);
$roteador->registrar('POST', '/logout', [AuthController::class, 'logout'], $guardConsulta);

// Permissões operacionais
$guardOperacional = [[AuthGuard::class, ['almoxarife', 'admin']]];

// Rotas de cadastro e exclusão
$roteador->registrar('GET', '/produtos/novo', [ProdutoController::class, 'formulario'], $guardOperacional);
$roteador->registrar('POST', '/produtos/salvar', [ProdutoController::class, 'salvar'], $guardOperacional);
$roteador->registrar('POST', '/produtos/excluir', [ProdutoController::class, 'excluir'], $guardOperacional);

$roteador->registrar('GET', '/movimentacoes/novo', [MovimentacaoController::class, 'formulario'], $guardOperacional);
$roteador->registrar('POST', '/movimentacoes/salvar', [MovimentacaoController::class, 'salvar'], $guardOperacional);

// Despacha a rota
$roteador->despachar(
    $_SERVER['REQUEST_METHOD'],
    $_SERVER['REQUEST_URI']
);
