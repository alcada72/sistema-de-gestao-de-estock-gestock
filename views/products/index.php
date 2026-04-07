<?php
// views/products/index.php
$pageTitle = 'Produtos';
require __DIR__ . '/../layouts/header.php';
?>

<div class="page-header">
    <h2><i class="bi bi-box-seam" style="color:var(--accent)"></i> Produtos</h2>
    <a href="<?= BASE_URL ?>/index.php?page=produtos&action=new" class="btn btn-primary">
        <i class="bi bi-plus"></i> Novo Produto
    </a>
</div>

<!-- Filtros -->
<div class="card mb-4">
    <div class="card-body" style="padding:14px 20px">
        <form method="GET" action="<?= BASE_URL ?>/index.php" style="display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end">
            <input type="hidden" name="page" value="produtos">
            <div style="flex:1;min-width:180px">
                <label class="form-label">Buscar</label>
                <input type="text" name="busca" class="form-control" placeholder="Nome ou descrição..."
                       value="<?= e($busca) ?>">
            </div>
            <div style="min-width:160px">
                <label class="form-label">Categoria</label>
                <select name="cat" class="form-select">
                    <option value="0">Todas</option>
                    <?php foreach ($categorias as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= $catId == $c['id'] ? 'selected' : '' ?>>
                        <?= e($c['nome']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="display:flex;gap:6px">
                <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Filtrar</button>
                <a href="<?= BASE_URL ?>/index.php?page=produtos" class="btn btn-secondary"><i class="bi bi-x"></i></a>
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
            <thead><tr>
                <th>#</th>
                <th>Nome</th>
                <th>Categoria</th>
                <th>Preço</th>
                <th>Estoque</th>
                <th>Status</th>
                <th style="text-align:right">Ações</th>
            </tr></thead>
            <tbody>
            <?php if (empty($produtos)): ?>
                <tr><td colspan="7" style="text-align:center;padding:32px;color:var(--text-3)">
                    <i class="bi bi-inbox" style="font-size:2rem;display:block;margin-bottom:8px"></i>
                    Nenhum produto encontrado.
                </td></tr>
            <?php else: ?>
                <?php foreach ($produtos as $p):
                    $pct = $p['estoque_minimo'] > 0
                         ? round($p['quantidade'] / ($p['estoque_minimo'] * 4) * 100)
                         : ($p['quantidade'] > 0 ? 100 : 0);
                    $isLow = $p['quantidade'] <= $p['estoque_minimo'];
                ?>
                <tr>
                    <td class="mono text-muted"><?= $p['id'] ?></td>
                    <td><strong style="color:var(--text-1)"><?= e($p['nome']) ?></strong>
                        <?php if ($p['descricao']): ?>
                        <br><small class="text-muted"><?= e(mb_strimwidth($p['descricao'], 0, 60, '…')) ?></small>
                        <?php endif; ?>
                    </td>
                    <td><?= e($p['categoria_nome']) ?></td>
                    <td class="mono"><?= money($p['preco']) ?></td>
                    <td>
                        <div class="qty-bar-wrap">
                            <div class="qty-bar">
                                <div class="qty-bar-fill" data-pct="<?= $pct ?>"></div>
                            </div>
                            <span class="qty-val <?= $isLow ? 'text-danger fw-bold' : '' ?>"><?= $p['quantidade'] ?></span>
                            <?php if ($isLow): ?>
                                <span class="badge badge-low" title="Estoque abaixo do mínimo (<?= $p['estoque_minimo'] ?>)">!</span>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td>
                        <?php if ($p['ativo']): ?>
                            <span class="badge badge-ok"><i class="bi bi-check2"></i> Ativo</span>
                        <?php else: ?>
                            <span class="badge" style="background:rgba(100,100,100,.15);color:var(--text-3);border:1px solid var(--border)">Inativo</span>
                        <?php endif; ?>
                    </td>
                    <td style="text-align:right">
                        <div style="display:flex;gap:4px;justify-content:flex-end">
                            <a href="<?= BASE_URL ?>/index.php?page=movimentacoes&action=new&produto_id=<?= $p['id'] ?>"
                               class="btn btn-sm btn-success btn-icon" title="Movimentar estoque">
                                <i class="bi bi-arrow-left-right"></i>
                            </a>
                            <a href="<?= BASE_URL ?>/index.php?page=produtos&action=edit&id=<?= $p['id'] ?>"
                               class="btn btn-sm btn-secondary btn-icon" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST"
                                  action="<?= BASE_URL ?>/index.php?page=produtos&action=delete"
                                  data-confirm="Deseja realmente remover o produto '<?= e($p['nome']) ?>'?">
                                <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-danger btn-icon" title="Remover">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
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
            <a class="page-link" href="?page=produtos&busca=<?= urlencode($busca) ?>&cat=<?= $catId ?>&p=<?= $pg['currentPage'] - 1 ?>">
                <i class="bi bi-chevron-left"></i>
            </a>
        </li>
        <?php for ($i = max(1, $pg['currentPage'] - 2); $i <= min($pg['totalPages'], $pg['currentPage'] + 2); $i++): ?>
        <li class="page-item <?= $i === $pg['currentPage'] ? 'active' : '' ?>">
            <a class="page-link" href="?page=produtos&busca=<?= urlencode($busca) ?>&cat=<?= $catId ?>&p=<?= $i ?>"><?= $i ?></a>
        </li>
        <?php endfor; ?>
        <li class="page-item <?= $pg['currentPage'] >= $pg['totalPages'] ? 'disabled' : '' ?>">
            <a class="page-link" href="?page=produtos&busca=<?= urlencode($busca) ?>&cat=<?= $catId ?>&p=<?= $pg['currentPage'] + 1 ?>">
                <i class="bi bi-chevron-right"></i>
            </a>
        </li>
    </ul>
</nav>
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
