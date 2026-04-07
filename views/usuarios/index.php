<?php
// views/usuarios/index.php
$pageTitle = 'Usuários';
require __DIR__ . '/../layouts/header.php';
?>

<div class="page-header">
  <h2><i class="bi bi-people" style="color:var(--accent)"></i> Usuários</h2>
  <?php if (($_SESSION['user_perfil'] ?? '') === 'admin'): ?>
    <a href="<?= BASE_URL ?>/index.php?page=usuarios&action=new" class="btn btn-primary">
      <i class="bi bi-plus"></i> Novo Usuário
    </a>
  <?php endif; ?>
</div>

<!-- Tabela -->
<div class="card">
  <div class="card-header">
    <i class="bi bi-list-ul"></i>
    <?= number_format($total) ?> Usuário(s) encontrado(s)
  </div>
  <div class="table-wrapper">
    <table class="table table-striped">
      <thead>
        <tr>
          <th>#</th>
          <th>Nome</th>
          <th>E-mail</th>
          <th>Telefone</th>
          <th>Perfil</th>
          <th>Status</th>
          <?php if (($_SESSION['user_perfil'] ?? '') === 'admin'): ?>
            <th style="text-align:right">Ações</th>
          <?php endif; ?>
          <th>Data de cad</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($usuarios)): ?>
          <tr>
            <td colspan="7" style="text-align:center;padding:32px;background: transparent ;  color:var(--text-3) ">
              <i class="bi bi-inbox" style="font-size:2rem;display:block;margin-bottom:8px"></i>
              Nenhum usuário encontrado.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($usuarios as $u): ?>
            <tr>
              <td class="mono text-muted"><?= $u['id'] ?></td>
              <td><strong style="color:var(--text-1)"><?= e($u['nome']) ?></strong>

              </td>
              <td><?= e($u['email']) ?></td>
              <td><?= e($u['telefone']) ?></td>
              <td><?= e($u['perfil']) ?></td>
              <td>
                <?php if ($u['ativo']): ?>
                  <span class="badge badge-ok"><i class="bi bi-check2"></i> Ativo</span>
                <?php else: ?>
                  <span class="badge"
                    style="background:rgba(100,100,100,.15);color:var(--text-3);border:1px solid var(--border)">Inativo</span>
                <?php endif; ?>
              </td>
              <?php if (($_SESSION['user_perfil'] ?? '') === 'admin'): ?>
                <td style="text-align:right">
                  <div style="display:flex;gap:4px;justify-content:flex-end">
                    <a href="<?= BASE_URL ?>/index.php?page=usuarios&action=edit&id=<?= $u['id'] ?>"
                      class="btn btn-sm btn-secondary btn-icon" title="Editar">
                      <i class="bi bi-pencil"></i>
                    </a>
                    <form method="POST" action="<?= BASE_URL ?>/index.php?page=usuarios&action=delete"
                      data-confirm="Deseja realmente remover o usuário '<?= e($u['nome']) ?>'?">
                      <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                      <input type="hidden" name="id" value="<?= $u['id'] ?>">
                      <button type="submit" class="btn btn-sm btn-danger btn-icon" title="Remover">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  </div>
                </td>
                <td>
                   <?= dataBR($u['criado_em']) ?>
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