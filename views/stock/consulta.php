<?php
// views/stock/consulta.php
$pageTitle = 'Consultar Estoque';
require __DIR__ . '/../layouts/header.php';
?>

<div class="page-header">
    <h2><i class="bi bi-search" style="color:var(--accent)"></i> Consultar Estoque</h2>
    <a href="<?= BASE_URL ?>/index.php?page=movimentacoes&action=new" class="btn btn-primary">
        <i class="bi bi-arrow-left-right"></i> Movimentar
    </a>
</div>

<!-- Filtros -->
<div class="card mb-4">
    <div class="card-body" style="padding:14px 20px">
        <form method="GET" action="<?= BASE_URL ?>/index.php" style="display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end">
            <input type="hidden" name="page" value="estoque">
            <div style="flex:1;min-width:180px">
                <label class="form-label">Buscar produto</label>
                <input type="text" name="busca" class="form-control"
                       placeholder="Nome ou descrição..." value="<?= e($busca) ?>">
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
                <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Buscar</button>
                <a href="<?= BASE_URL ?>/index.php?page=estoque" class="btn btn-secondary"><i class="bi bi-x"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Cards de produtos -->
<?php if (empty($produtos)): ?>
    <div class="card">
        <div class="card-body" style="text-align:center;padding:48px;color:var(--text-3)">
            <i class="bi bi-inbox" style="font-size:3rem;display:block;margin-bottom:12px"></i>
            <p>Nenhum produto encontrado.</p>
        </div>
    </div>
<?php else: ?>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:16px;margin-bottom:20px">
        <?php foreach ($produtos as $p):
            $pct   = $p['estoque_minimo'] > 0
                   ? round($p['quantidade'] / ($p['estoque_minimo'] * 4) * 100)
                   : ($p['quantidade'] > 0 ? 100 : 0);
            $isLow = $p['quantidade'] <= $p['estoque_minimo'];
            $color = $isLow ? 'var(--danger)' : ($pct < 60 ? 'var(--accent)' : 'var(--accent-2)');
        ?>
        <div class="card" style="transition:border-color .2s" onmouseover="this.style.borderColor='<?= $color ?>'" onmouseout="this.style.borderColor=''">
            <div class="card-body" style="padding:16px">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:10px">
                    <div>
                        <div style="font-weight:600;color:var(--text-1);margin-bottom:2px"><?= e($p['nome']) ?></div>
                        <div style="font-size:.75rem;color:var(--text-3)"><?= e($p['categoria_nome']) ?></div>
                    </div>
                    <?php if ($isLow): ?>
                    <span class="badge badge-low" title="Estoque baixo!"><i class="bi bi-exclamation-triangle"></i></span>
                    <?php endif; ?>
                </div>

                <div style="font-size:2rem;font-family:var(--mono);font-weight:700;color:<?= $color ?>;margin:8px 0 4px">
                    <?= $p['quantidade'] ?>
                </div>
                <div style="font-size:.72rem;color:var(--text-3);margin-bottom:10px">
                    unidades em estoque &bull; mín. <?= $p['estoque_minimo'] ?>
                </div>

                <div class="qty-bar" style="margin-bottom:12px">
                    <div class="qty-bar-fill" data-pct="<?= $pct ?>" style="background:<?= $color ?>"></div>
                </div>

                <div style="display:flex;justify-content:space-between;align-items:center">
                    <span class="mono" style="font-size:.82rem;color:var(--text-2)"><?= money($p['preco']) ?></span>
                    <a href="<?= BASE_URL ?>/index.php?page=movimentacoes&action=new&produto_id=<?= $p['id'] ?>"
                       class="btn btn-sm btn-secondary">
                        <i class="bi bi-arrow-left-right"></i> Movimentar
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Paginação -->
<?php if ($pg['totalPages'] > 1): ?>
<nav style="display:flex;justify-content:center;margin-top:4px">
    <ul class="pagination">
        <li class="page-item <?= $pg['currentPage'] <= 1 ? 'disabled' : '' ?>">
            <a class="page-link" href="?page=estoque&busca=<?= urlencode($busca) ?>&cat=<?= $catId ?>&p=<?= $pg['currentPage'] - 1 ?>"><i class="bi bi-chevron-left"></i></a>
        </li>
        <?php for ($i = max(1, $pg['currentPage'] - 2); $i <= min($pg['totalPages'], $pg['currentPage'] + 2); $i++): ?>
        <li class="page-item <?= $i === $pg['currentPage'] ? 'active' : '' ?>">
            <a class="page-link" href="?page=estoque&busca=<?= urlencode($busca) ?>&cat=<?= $catId ?>&p=<?= $i ?>"><?= $i ?></a>
        </li>
        <?php endfor; ?>
        <li class="page-item <?= $pg['currentPage'] >= $pg['totalPages'] ? 'disabled' : '' ?>">
            <a class="page-link" href="?page=estoque&busca=<?= urlencode($busca) ?>&cat=<?= $catId ?>&p=<?= $pg['currentPage'] + 1 ?>"><i class="bi bi-chevron-right"></i></a>
        </li>
    </ul>
</nav>
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
