<?php
// views/products/categorias.php
$pageTitle = 'Categorias';
require __DIR__ . '/../layouts/header.php';
?>

<div class="page-header">
  <h2><i class="bi bi-tags" style="color:var(--accent)"></i> Categorias</h2>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;align-items:start" class="cat-grid">

  <!-- Formulário nova categoria -->
  <?php if (($_SESSION['user_perfil'] ?? '') === 'admin'): ?>
    <div class="card">
      <div class="card-header"><i class="bi bi-plus-circle"></i> Nova Categoria</div>
      <div class="card-body">
        <form method="POST" action="<?= BASE_URL ?>/index.php?page=categorias&action=new">
          <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
          <div class="mb-3">
            <label class="form-label">Nome *</label>
            <input type="text" name="nome" class="form-control" required placeholder="Ex.: Ferramentas">
          </div>
          <div class="mb-3">
            <label class="form-label">Descrição</label>
            <textarea name="descricao" class="form-control" rows="2" placeholder="Opcional"></textarea>
          </div>
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-plus"></i> Criar categoria
          </button>
        </form>
      </div>
    </div>
  <?php endif; ?>

  <!-- Lista de categorias -->
  <div class="card">
    <div class="card-header"><i class="bi bi-list-ul"></i> <?= count($categorias) ?> categorias</div>
    <div class="table-wrapper">
      <table class="table">
        <thead>
          <tr>
            <th>#</th>
            <th>Nome</th>
            <th>Descrição</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($categorias)): ?>
            <tr>
              <td colspan="3" style="text-align:center;padding:24px;color:var(--text-3)">Nenhuma categoria.</td>
            </tr>
          <?php else: ?>
            <?php foreach ($categorias as $c): ?>
              <tr>
                <td class="mono text-muted"><?= $c['id'] ?></td>
                <td style="color:var(--text-1);font-weight:500"><?= e($c['nome']) ?></td>
                <td class="text-muted"><?= e($c['descricao'] ?: '—') ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<style>
  @media (max-width: 640px) {
    .cat-grid {
      grid-template-columns: 1fr !important;
    }
  }
</style>

<?php require __DIR__ . '/../layouts/footer.php'; ?>