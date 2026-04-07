<?php
// views/usuarios/form.php
$isEdit = isset($usuario);
$pageTitle = $isEdit ? 'Editar Usuário' : 'Novo Usuário';
require __DIR__ . '/../layouts/header.php';

// Pré-preenche com dados existentes (edição) ou com POST (erro de validação)
$v = [
  'nome' => $usuario['nome'] ?? '',
  'email' => $usuario['email'] ?? '',
  'telefone' => $usuario['telefone'] ?? '',
  'perfil' => $usuario['perfil'] ?? 'comum',
  'ativo' => $usuario['ativo'] ?? 1,
  'senha' => $usuario['senha'] ?? '',
];
?>

<div class="page-header">
  <h2>
    <i class="bi bi-<?= $isEdit ? 'pencil-square' : 'plus-circle' ?>" style="color:var(--accent)"></i>
    <?= $pageTitle ?>
  </h2>
  <a href="<?= BASE_URL ?>/index.php?page=usuarios" class="btn btn-secondary">
    <i class="bi bi-arrow-left"></i> Voltar
  </a>
</div>

<div class="card" style="max-width:680px">
  <div class="card-body">
    <form method="POST"
      action="<?= BASE_URL ?>/index.php?page=usuarios&action=<?= $isEdit ? 'edit' : 'new' ?>"
      novalidate>
      <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
      <?php if ($isEdit): ?>
        <input type="hidden" name="id" value="<?= $usuario['id'] ?>">
      <?php endif; ?>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px" class="form-grid">

        <div style="grid-column:1/-1">
          <label class="form-label">Nome do Usuário *</label>
          <input type="text" name="nome" class="form-control" required placeholder="Ex.: João da Silva"
            value="<?= e($v['nome']) ?>">
        </div>

        <div>
          <label class="form-label">Email *</label>
          <input type="email" name="email" class="form-control" required placeholder="Ex.: contato@empresa.com"
            value="<?= e($v['email']) ?>">
        </div>

        <div>
          <label class="form-label">Telefone *</label>
          <input type="tel" name="telefone" class="form-control" required placeholder="Ex.: 999 999 999"
            value="<?= e($v['telefone']) ?>">
        </div>

        <div>
          <label class="form-label">Perfil *</label>
          <select name="perfil" class="form-control" required>
            <option value="comum" <?= $v['perfil'] === 'comum' ? 'selected' : '' ?>>Comum</option>
            <option value="admin" <?= $v['perfil'] === 'admin' ? 'selected' : '' ?>>Administrador</option>
          </select>
        </div>

        <div>
          <label class="form-label">Senha *</label>
          <input type="password" name="senha" class="form-control" required placeholder="Ex.: ********"
            value="<?= e($v['senha']) ?>">
        </div>

        <?php if ($isEdit): ?>
          <div style="grid-column:1/-1">
            <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
              <input type="checkbox" name="ativo" value="1" <?= $v['ativo'] ? 'checked' : '' ?>
                style="width:16px;height:16px;accent-color:var(--accent)">
              <span class="form-label" style="margin:0">Usuario ativo</span>
            </label>
          </div>
        <?php endif; ?>

      </div><!-- /form-grid -->

      <div style="display:flex;gap:10px;margin-top:20px">
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-<?= $isEdit ? 'floppy' : 'plus-circle' ?>"></i>
          <?= $isEdit ? 'Salvar alterações' : 'Cadastrar Usuário' ?>
        </button>
        <a href="<?= BASE_URL ?>/index.php?page=usuarios" class="btn btn-secondary">Cancelar</a>
      </div>
    </form>
  </div>
</div>

<style>
  @media (max-width: 520px) {
    .form-grid {
      grid-template-columns: 1fr !important;
    }

    .form-grid>* {
      grid-column: 1 !important;
    }
  }
</style>
<?php require __DIR__ . '/../layouts/footer.php'; ?>