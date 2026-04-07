<?php
// views/products/form.php
$isEdit = isset($produto);
$pageTitle = $isEdit ? 'Editar Produto' : 'Novo Produto';
require __DIR__ . '/../layouts/header.php';

// Pré-preenche com dados existentes (edição) ou com POST (erro de validação)
$v = [
  'categoria_id' => $produto['categoria_id'] ?? '',
  'nome' => $produto['nome'] ?? '',
  'descricao' => $produto['descricao'] ?? '',
  'preco' => isset($produto['preco']) ? number_format($produto['preco'], 2, ',', '.') : '',
  'quantidade' => $produto['quantidade'] ?? 0,
  'estoque_minimo' => $produto['estoque_minimo'] ?? LOW_STOCK_DEFAULT,
  'ativo' => $produto['ativo'] ?? 1,
];
?>

<div class="page-header">
  <h2>
    <i class="bi bi-<?= $isEdit ? 'pencil-square' : 'plus-circle' ?>" style="color:var(--accent)"></i>
    <?= $pageTitle ?>
  </h2>
  <a href="<?= BASE_URL ?>/index.php?page=produtos" class="btn btn-secondary">
    <i class="bi bi-arrow-left"></i> Voltar
  </a>
</div>

<div class="card" style="max-width:680px">
  <div class="card-body">
    <form method="POST"
      action="<?= BASE_URL ?>/index.php?page=produtos&action=<?= $isEdit ? 'edit' : 'new' ?>"
      novalidate>
      <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
      <?php if ($isEdit): ?>
        <input type="hidden" name="id" value="<?= $produto['id'] ?>">
      <?php endif; ?>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px" class="form-grid">

        <div style="grid-column:1/-1">
          <label class="form-label">Nome do Produto *</label>
          <input type="text" name="nome" class="form-control" required placeholder="Ex.: Monitor 24 pol."
            value="<?= e($v['nome']) ?>">
        </div>

        <div>
          <label class="form-label">Categoria *</label>
          <select name="categoria_id" class="form-select" required>
            <option value="">— Selecione —</option>
            <?php foreach ($categorias as $c): ?>
              <option value="<?= $c['id'] ?>" <?= $v['categoria_id'] == $c['id'] ? 'selected' : '' ?>>
                <?= e($c['nome']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div>
          <label class="form-label">Preço (Kz) *</label>
          <input type="text" name="preco" class="form-control" required placeholder="0,00"
            value="<?= e($v['preco']) ?>">
        </div>

        <?php if (!$isEdit): ?>
          <div>
            <label class="form-label">Quantidade Inicial</label>
            <input type="number" name="quantidade" class="form-control" min="0" value="<?= e($v['quantidade']) ?>">
          </div>
        <?php endif; ?>

        <div>
          <label class="form-label">Estoque Mínimo</label>
          <input type="number" name="estoque_minimo" class="form-control" min="0"
            value="<?= e($v['estoque_minimo']) ?>">
          <small class="text-muted" style="font-size:.73rem">Alerta de estoque baixo abaixo deste valor</small>
        </div>

        <div style="grid-column:1/-1">
          <label class="form-label">Descrição</label>
          <textarea name="descricao" class="form-control" rows="3"
            placeholder="Detalhes do produto..."><?= e($v['descricao']) ?></textarea>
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
          <?= $isEdit ? 'Salvar alterações' : 'Cadastrar produto' ?>
        </button>
        <a href="<?= BASE_URL ?>/index.php?page=produtos" class="btn btn-secondary">Cancelar</a>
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