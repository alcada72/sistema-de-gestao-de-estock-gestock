<?php
// views/stock/index.php
$pageTitle = 'Histórico de Movimentações';
require __DIR__ . '/../layouts/header.php';
?>

<div class="page-header">
  <h2><i class="bi bi-clock-history" style="color:var(--accent)"></i> Histórico de Movimentações</h2>
  <a href="<?= BASE_URL ?>/index.php?page=movimentacoes&action=new" class="btn btn-primary">
    <i class="bi bi-plus"></i> Nova Movimentação
  </a>
</div>

<!-- Filtros -->
<div class="card mb-4">
  <div class="card-body" style="padding:14px 20px">
    <form method="GET" action="<?= BASE_URL ?>/index.php"
      style="display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end">
      <input type="hidden" name="page" value="movimentacoes">

      <div style="min-width:160px;flex:2">
        <label class="form-label">Produto</label>
        <select name="produto" class="form-select">
          <option value="0">Todos</option>
          <?php foreach ($produtos as $p): ?>
            <option value="<?= $p['id'] ?>" <?= $produtoId == $p['id'] ? 'selected' : '' ?>>
              <?= e($p['nome']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div style="min-width:130px">
        <label class="form-label">Tipo</label>
        <select name="tipo" class="form-select">
          <option value="">Todos</option>
          <option value="entrada" <?= $tipo === 'entrada' ? 'selected' : '' ?>>Entrada</option>
          <option value="saida" <?= $tipo === 'saida' ? 'selected' : '' ?>>Saída</option>
        </select>
      </div>

      <div>
        <label class="form-label">Data inicial</label>
        <input type="date" name="data_ini" class="form-control" value="<?= e($dataIni) ?>">
      </div>
      <div>
        <label class="form-label">Data final</label>
        <input type="date" name="data_fim" class="form-control" value="<?= e($dataFim) ?>">
      </div>

      <div style="display:flex;gap:6px;align-items:flex-end">
        <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Filtrar</button>
        <a href="<?= BASE_URL ?>/index.php?page=movimentacoes" class="btn btn-secondary"><i class="bi bi-x"></i></a>
      </div>
    </form>
  </div>
</div>

<!-- Exportar CSV -->
<div style="display:flex;justify-content:flex-end;margin-bottom:10px">
  <a href="<?= BASE_URL ?>/index.php?page=relatorios&action=export_csv&produto=<?= $produtoId ?>&tipo=<?= urlencode($tipo) ?>&data_ini=<?= urlencode($dataIni) ?>&data_fim=<?= urlencode($dataFim) ?>"
    class="btn btn-secondary btn-sm">
    <i class="bi bi-download"></i> Exportar CSV
  </a>
</div>

<!-- Tabela -->
<div class="card">
  <div class="card-header">
    <i class="bi bi-list-ul"></i>
    <?= number_format($total) ?> movimentação(ões)
  </div>
  <div class="table-wrapper">
    <table class="table">
      <thead>
        <tr>
          <th>#</th>
          <th>Data/Hora</th>
          <th>Produto</th>
          <th>Tipo</th>
          <th>Quantidade</th>
          <th>Usuário</th>
          <th>Observação</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($movimentacoes)): ?>
          <tr>
            <td colspan="7" style="text-align:center;padding:32px;color:var(--text-3)">
              <i class="bi bi-inbox" style="font-size:2rem;display:block;margin-bottom:8px"></i>
              Nenhuma movimentação encontrada.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($movimentacoes as $m): ?>
            <tr>
              <td class="mono text-muted"><?= $m['id'] ?></td>
              <td style="font-size:.8rem;color:var(--text-3);white-space:nowrap"><?= dataBR($m['criado_em']) ?></td>
              <td style="color:var(--text-1)"><?= e($m['produto_nome']) ?></td>
              <td>
                <span class="badge badge-<?= $m['tipo'] ?>">
                  <?= $m['tipo'] === 'entrada'
                    ? '<i class="bi bi-arrow-down-circle"></i> Entrada'
                    : '<i class="bi bi-arrow-up-circle"></i> Saída' ?>
                </span>
              </td>
              <td class="mono fw-bold <?= $m['tipo'] === 'entrada' ? 'text-success' : 'text-danger' ?>">
                <?= $m['tipo'] === 'entrada' ? '+' : '-' ?>    <?= $m['quantidade'] ?>
              </td>
              <td class="text-muted"><?= e($m['usuario_nome']) ?></td>
              <td class="text-muted" style="font-size:.82rem"><?= e($m['observacao'] ?: '—') ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Paginação -->
<?php if ($pg['totalPages'] > 1): ?>
  <nav style="display:flex;justify-content:center;margin-top:20px">
    <ul class="pagination">
      <li class="page-item <?= $pg['currentPage'] <= 1 ? 'disabled' : '' ?>">
        <a class="page-link"
          href="?page=movimentacoes&produto=<?= $produtoId ?>&tipo=<?= urlencode($tipo) ?>&data_ini=<?= urlencode($dataIni) ?>&data_fim=<?= urlencode($dataFim) ?>&p=<?= $pg['currentPage'] - 1 ?>"><i
            class="bi bi-chevron-left"></i></a>
      </li>
      <?php for ($i = max(1, $pg['currentPage'] - 2); $i <= min($pg['totalPages'], $pg['currentPage'] + 2); $i++): ?>
        <li class="page-item <?= $i === $pg['currentPage'] ? 'active' : '' ?>">
          <a class="page-link"
            href="?page=movimentacoes&produto=<?= $produtoId ?>&tipo=<?= urlencode($tipo) ?>&data_ini=<?= urlencode($dataIni) ?>&data_fim=<?= urlencode($dataFim) ?>&p=<?= $i ?>"><?= $i ?></a>
        </li>
      <?php endfor; ?>
      <li class="page-item <?= $pg['currentPage'] >= $pg['totalPages'] ? 'disabled' : '' ?>">
        <a class="page-link"
          href="?page=movimentacoes&produto=<?= $produtoId ?>&tipo=<?= urlencode($tipo) ?>&data_ini=<?= urlencode($dataIni) ?>&data_fim=<?= urlencode($dataFim) ?>&p=<?= $pg['currentPage'] + 1 ?>"><i
            class="bi bi-chevron-right"></i></a>
      </li>
    </ul>
  </nav>
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>