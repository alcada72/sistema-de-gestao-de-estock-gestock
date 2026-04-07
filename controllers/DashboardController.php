<?php
// ============================================================
// controllers/DashboardController.php
// ============================================================
require_once __DIR__ . '/../models/Produto.php';
require_once __DIR__ . '/../models/Movimentacao.php';
require_once __DIR__ . '/../models/Usuario.php';

class DashboardController
{
  public static function index(): void
  {
    authRequired();

    $totalProdutos = Produto::totalProdutos();
    $totalEntradas = Movimentacao::totalEntradas();
    $totalSaidas = Movimentacao::totalSaidas();
    $baixoEstoque = Produto::lowStock(5);
    $ultimasMov = Movimentacao::ultimas(8);
    $totalUsuarios = Usuario::count();

    require __DIR__ . '/../views/dashboard.php';
  }

}
