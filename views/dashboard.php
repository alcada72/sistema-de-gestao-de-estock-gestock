<?php
// views/dashboard.php
$pageTitle = 'Dashboard';
require __DIR__ . '/layouts/header.php';
?>

<!-- Stat Cards -->
<div class="stat-cards">
  <div class="stat-card amber">
    <div class="stat-icon"><i class="bi bi-box-seam"></i></div>
    <div class="stat-value"><?= $totalProdutos ?></div>
    <div class="stat-label">Produtos cadastrados</div>
  </div>
  <div class="stat-card green">
    <div class="stat-icon"><i class="bi bi-arrow-down-circle"></i></div>
    <div class="stat-value mono"><?= number_format($totalEntradas) ?></div>
    <div class="stat-label">Total de entradas</div>
  </div>
  <div class="stat-card red">
    <div class="stat-icon"><i class="bi bi-arrow-up-circle"></i></div>
    <div class="stat-value mono"><?= number_format($totalSaidas) ?></div>
    <div class="stat-label">Total de saídas</div>
  </div>
  <div class="stat-card blue">
    <div class="stat-icon"><i class="bi bi-people"></i></div>
    <div class="stat-value"><?= $totalUsuarios ?></div>
    <div class="stat-label">Usuários do sistema</div>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:24px" class="dashboard-grid">

  <!-- Últimas Movimentações -->
  <div class="card">
    <div class="card-header">
      <i class="bi bi-clock-history" style="color:var(--accent)"></i>
      Últimas Movimentações
    </div>
    <div class="table-wrapper">
      <table class="table">
        <thead>
          <tr>
            <th>Produto</th>
            <th>Tipo</th>
            <th>Qtd</th>
            <th>Data</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($ultimasMov)): ?>
            <tr>
              <td colspan="4" style="text-align:center;color:var(--text-3);padding:24px">Nenhuma movimentação</td>
            </tr>
          <?php else: ?>
            <?php foreach ($ultimasMov as $m): ?>
              <tr>
                <td style="max-width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"
                  title="<?= e($m['produto_nome']) ?>"><?= e($m['produto_nome']) ?></td>
                <td>
                  <span class="badge badge-<?= $m['tipo'] ?>">
                    <?= $m['tipo'] === 'entrada' ? '↓' : '↑' ?>     <?= ucfirst($m['tipo']) ?>
                  </span>
                </td>
                <td class="mono"><?= $m['quantidade'] ?></td>
                <td style="font-size:.78rem;color:var(--text-3)"><?= dataBR($m['criado_em']) ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Estoque Baixo -->
  <div class="card">
    <div class="card-header">
      <i class="bi bi-exclamation-triangle" style="color:var(--warning)"></i>
      Estoque Baixo
    </div>
    <div class="table-wrapper">
      <table class="table">
        <thead>
          <tr>
            <th>Produto</th>
            <th>Qtd</th>
            <th>Mínimo</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($baixoEstoque)): ?>
            <tr>
              <td colspan="3" style="text-align:center;color:var(--text-3);padding:24px">
                <i class="bi bi-check-circle" style="color:var(--accent-2)"></i> Tudo OK!
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($baixoEstoque as $p): ?>
              <tr>
                <td><?= e($p['nome']) ?></td>
                <td class="mono text-danger fw-bold"><?= $p['quantidade'] ?></td>
                <td class="mono text-muted"><?= $p['estoque_minimo'] ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<!-- Quick Actions -->
<div class="card">
  <div class="card-header"><i class="bi bi-lightning" style="color:var(--accent)"></i> Ações Rápidas</div>
  <div class="card-body" style="display:flex;gap:12px;flex-wrap:wrap">
    <a href="<?= BASE_URL ?>/index.php?page=movimentacoes&action=new" class="btn btn-success">
      <i class="bi bi-plus-circle"></i> Nova Movimentação
    </a>
    <a href="<?= BASE_URL ?>/index.php?page=produtos&action=new" class="btn btn-primary">
      <i class="bi bi-box-seam"></i> Novo Produto
    </a>
    <a href="<?= BASE_URL ?>/index.php?page=estoque" class="btn btn-secondary">
      <i class="bi bi-search"></i> Consultar Estoque
    </a>
    <a href="<?= BASE_URL ?>/index.php?page=relatorios" class="btn btn-secondary">
      <i class="bi bi-bar-chart-line"></i> Relatórios
    </a>
  </div>
</div>

<style>
  @media (max-width: 768px) {
    .dashboard-grid {
      grid-template-columns: 1fr !important;
    }
  }
</style>

<?php require __DIR__ . '/layouts/footer.php'; ?>