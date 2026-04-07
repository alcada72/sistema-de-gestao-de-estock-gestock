<?php
// ============================================================
// index.php  —  Front Controller / Roteador
// ============================================================
declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';

// Carrega controllers
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/DashboardController.php';
require_once __DIR__ . '/controllers/ProdutoController.php';
require_once __DIR__ . '/controllers/EstoqueController.php';
require_once __DIR__ . '/controllers/FornecedoresController.php';
require_once __DIR__ . '/controllers/UsuariosController.php';

$page = $_GET['page'] ?? 'dashboard';
$action = $_GET['action'] ?? 'index';
$method = $_SERVER['REQUEST_METHOD'];

// ── Tabela de rotas ─────────────────────────────────────────
// formato: 'pagina' => ['GET action' => callable, 'POST action' => callable]
$routes = [

  // Auth
  'login' => [
    'GET:index' => [AuthController::class, 'showLogin'],
    'POST:index' => [AuthController::class, 'doLogin']
  ],
  'logout' => ['GET:index' => [AuthController::class, 'doLogout']],
  'register' => [
    'GET:index' => [AuthController::class, 'showRegister'],
    'POST:index' => [AuthController::class, 'doRegister']
  ],

  // Dashboard
  'dashboard' => ['GET:index' => [DashboardController::class, 'index']],


  'usuarios' => [
    'GET:index' => [UsuariosController::class, 'index'],
    'GET:new' => [UsuariosController::class, 'create'],
    'POST:new' => [UsuariosController::class, 'store'],
    'GET:edit' => [UsuariosController::class, 'edit'],
    'POST:edit' => [UsuariosController::class, 'update'],
    'POST:delete' => [UsuariosController::class, 'destroy'],
  ],

  // Produtos
  'produtos' => [
    'GET:index' => [ProdutoController::class, 'index'],
    'GET:new' => [ProdutoController::class, 'create'],
    'POST:new' => [ProdutoController::class, 'store'],
    'GET:edit' => [ProdutoController::class, 'edit'],
    'POST:edit' => [ProdutoController::class, 'update'],
    'POST:delete' => [ProdutoController::class, 'destroy'],
  ],

  'fornecedores' => [
    'GET:index' => [FornecedoresController::class, 'index'],
    'GET:new' => [FornecedoresController::class, 'create'],
    'POST:new' => [FornecedoresController::class, 'store'],
    'GET:edit' => [FornecedoresController::class, 'edit'],
    'POST:edit' => [FornecedoresController::class, 'update'],
    'POST:delete' => [FornecedoresController::class, 'destroy'],
  ],

  // Categorias
  'categorias' => [
    'GET:index' => [ProdutoController::class, 'categorias'],
    'POST:new' => [ProdutoController::class, 'storeCategoria'],
  ],

  // Movimentações
  'movimentacoes' => [
    'GET:index' => [EstoqueController::class, 'index'],
    'GET:new' => [EstoqueController::class, 'create'],
    'POST:new' => [EstoqueController::class, 'store'],
  ],

  // Consulta de estoque
  'estoque' => ['GET:index' => [EstoqueController::class, 'consulta']],

  // Relatórios
  'relatorios' => [
    'GET:index' => [EstoqueController::class, 'relatorios'],
    'GET:export_csv' => [EstoqueController::class, 'exportCSV'],
  ],
];

// ── Despachar ───────────────────────────────────────────────
$key = "$method:$action";

if (isset($routes[$page][$key])) {
  call_user_func($routes[$page][$key]);
} elseif (isset($routes[$page]["GET:index"])) {
  // fallback para GET:index
  call_user_func($routes[$page]['GET:index']);
} else {
  http_response_code(404);
  require __DIR__ . '/views/404.php';
}
