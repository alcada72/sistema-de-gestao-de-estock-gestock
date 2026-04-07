<?php
// views/fornecedores/index.php
$pageTitle = 'Fornecedores';
require __DIR__ . '/../layouts/header.php';
?>

<div class="page-header">
  <h2><i class="bi bi-box-seam" style="color:var(--accent)"></i> Fornecedores</h2>
      <?php if (($_SESSION['user_perfil'] ?? '') === 'admin'): ?>
  <a href="<?= BASE_URL ?>/index.php?page=fornecedores&action=new" class="btn btn-primary">
    <i class="bi bi-plus"></i> Novo Fornecedor
  </a>
   <?php endif; ?>
</div>

<!-- Filtros -->
<div class="card mb-4">
  <div class="card-body" style="padding:14px 20px">
    <form method="GET" action="<?= BASE_URL ?>/index.php"
      style="display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end">
      <input type="hidden" name="page" value="fornecedores">
      <div style="flex:1;min-width:180px">
        <label class="form-label">Buscar</label>
        <input type="text" name="busca" class="form-control" placeholder="Nome ou descrição..."
          value="<?= e($busca) ?>">
      </div>

      <div style="display:flex;gap:6px">
        <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> buscar</button>
        <a href="<?= BASE_URL ?>/index.php?page=fornecedores" class="btn btn-secondary"><i class="bi bi-x"></i></a>
      </div>
    </form>
  </div>
</div>


<!-- Tabela -->
<div class="card">
  <div class="card-header">
    <i class="bi bi-list-ul"></i>
    <?= number_format($total) ?> produto(s) encontrado(s)
  </div>
  <div class="table-wrapper">
    <table class="table table-striped">
      <thead>
        <tr>
          <th>#</th>
          <th>Nome da Empresa</th>
          <th>Contato</th>
          <th>E-mail</th>
          <th>Telefone</th>
          <th>Status</th>
          <?php if (($_SESSION['user_perfil'] ?? '') === 'admin'): ?>

            <th style="text-align:right">Ações</th>
          <?php endif; ?>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($fornecedores)): ?>
          <tr>
            <td colspan="7" style="text-align:center;padding:32px;background: transparent ;  color:var(--text-3) ">
              <i class="bi bi-inbox" style="font-size:2rem;display:block;margin-bottom:8px"></i>
              Nenhum fornecedor encontrado.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($fornecedores as $f): ?>
            <tr>
              <td class="mono text-muted"><?= $f['id'] ?></td>
              <td><strong style="color:var(--text-1)"><?= e($f['nome']) ?></strong>
                <?php if ($f['nome']): ?>
                  <br><small class="text-muted"><?= e(mb_strimwidth($f['nome'], 0, 60, '…')) ?></small>
                <?php endif; ?>
              </td>
              <td><?= e($f['contato']) ?></td>
              <td><?= e($f['email']) ?></td>
              <td><?= e($f['telefone']) ?></td>
              <td>
                <?php if ($f['ativo']): ?>
                  <span class="badge badge-ok"><i class="bi bi-check2"></i> Ativo</span>
                <?php else: ?>
                  <span class="badge"
                    style="background:rgba(100,100,100,.15);color:var(--text-3);border:1px solid var(--border)">Inativo</span>
                <?php endif; ?>
              </td>
              <?php if (($_SESSION['user_perfil'] ?? '') === 'admin'): ?>
                <td style="text-align:right">
                  <div style="display:flex;gap:4px;justify-content:flex-end">
                    <a href="<?= BASE_URL ?>/index.php?page=fornecedores&action=edit&id=<?= $f['id'] ?>"
                      class="btn btn-sm btn-secondary btn-icon" title="Editar">
                      <i class="bi bi-pencil"></i>
                    </a>
                    <form method="POST" action="<?= BASE_URL ?>/index.php?page=fornecedores&action=delete"
                      data-confirm="Deseja realmente remover o fornecedor '<?= e($f['nome']) ?>'?">
                      <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                      <input type="hidden" name="id" value="<?= $f['id'] ?>">
                      <button type="submit" class="btn btn-sm btn-danger btn-icon" title="Remover">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  </div>
                </td>
              <?php endif; ?>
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
          href="?page=produtos&busca=<?= urlencode($busca) ?>&cat=<?= $catId ?>&p=<?= $pg['currentPage'] - 1 ?>">
          <i class="bi bi-chevron-left"></i>
        </a>
      </li>
      <?php for ($i = max(1, $pg['currentPage'] - 2); $i <= min($pg['totalPages'], $pg['currentPage'] + 2); $i++): ?>
        <li class="page-item <?= $i === $pg['currentPage'] ? 'active' : '' ?>">
          <a class="page-link"
            href="?page=produtos&busca=<?= urlencode($busca) ?>&cat=<?= $catId ?>&p=<?= $i ?>"><?= $i ?></a>
        </li>
      <?php endfor; ?>
      <li class="page-item <?= $pg['currentPage'] >= $pg['totalPages'] ? 'disabled' : '' ?>">
        <a class="page-link"
          href="?page=produtos&busca=<?= urlencode($busca) ?>&cat=<?= $catId ?>&p=<?= $pg['currentPage'] + 1 ?>">
          <i class="bi bi-chevron-right"></i>
        </a>
      </li>
    </ul>
  </nav>
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>