<?php
// views/stock/relatorios.php
$pageTitle = 'Relatórios';
require __DIR__ . '/../layouts/header.php';
?>

<div class="page-header">
    <h2><i class="bi bi-bar-chart-line" style="color:var(--accent)"></i> Relatórios</h2>
    <a href="<?= BASE_URL ?>/index.php?page=relatorios&action=export_csv"
       class="btn btn-secondary">
        <i class="bi bi-download"></i> Exportar todas as movimentações (CSV)
    </a>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px" class="rel-grid">

    <!-- Produtos com Estoque Baixo -->
    <div class="card">
        <div class="card-header">
            <i class="bi bi-exclamation-triangle" style="color:var(--warning)"></i>
            Produtos com Estoque Baixo
            <span style="margin-left:auto;background:var(--accent-dim);color:var(--accent);padding:2px 9px;border-radius:20px;font-size:.72rem;font-weight:700">
                <?= count($baixoEstoque) ?>
            </span>
        </div>
        <div class="table-wrapper">
            <table class="table">
                <thead><tr>
                    <th>Produto</th><th>Categoria</th><th>Atual</th><th>Mínimo</th>
                </tr></thead>
                <tbody>
                <?php if (empty($baixoEstoque)): ?>
                    <tr><td colspan="4" style="text-align:center;padding:28px;color:var(--text-3)">
                        <i class="bi bi-check-circle" style="color:var(--accent-2);font-size:1.5rem;display:block;margin-bottom:6px"></i>
                        Nenhum produto com estoque baixo! 🎉
                    </td></tr>
                <?php else: ?>
                    <?php foreach ($baixoEstoque as $p): ?>
                    <tr>
                        <td style="color:var(--text-1)"><?= e($p['nome']) ?></td>
                        <td class="text-muted"><?= e($p['categoria_nome']) ?></td>
                        <td class="mono fw-bold text-danger"><?= $p['quantidade'] ?></td>
                        <td class="mono text-muted"><?= $p['estoque_minimo'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Últimas movimentações -->
    <div class="card">
        <div class="card-header">
            <i class="bi bi-clock-history" style="color:var(--accent)"></i>
            Últimas 10 Movimentações
            <a href="<?= BASE_URL ?>/index.php?page=movimentacoes" style="margin-left:auto;font-size:.75rem">Ver todas →</a>
        </div>
        <div class="table-wrapper">
            <table class="table">
                <thead><tr>
                    <th>Produto</th><th>Tipo</th><th>Qtd</th><th>Data</th>
                </tr></thead>
                <tbody>
                <?php if (empty($ultimasMov)): ?>
                    <tr><td colspan="4" style="text-align:center;padding:28px;color:var(--text-3)">Sem movimentações.</td></tr>
                <?php else: ?>
                    <?php foreach ($ultimasMov as $m): ?>
                    <tr>
                        <td style="color:var(--text-1);max-width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"
                            title="<?= e($m['produto_nome']) ?>"><?= e($m['produto_nome']) ?></td>
                        <td>
                            <span class="badge badge-<?= $m['tipo'] ?>">
                                <?= $m['tipo'] === 'entrada' ? '↓ Entrada' : '↑ Saída' ?>
                            </span>
                        </td>
                        <td class="mono <?= $m['tipo'] === 'entrada' ? 'text-success' : 'text-danger' ?>">
                            <?= $m['tipo'] === 'entrada' ? '+' : '-' ?><?= $m['quantidade'] ?>
                        </td>
                        <td style="font-size:.78rem;color:var(--text-3)"><?= dataBR($m['criado_em']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Exportações específicas -->
<div class="card" style="margin-top:20px">
    <div class="card-header"><i class="bi bi-file-earmark-spreadsheet" style="color:var(--accent-2)"></i> Exportações CSV</div>
    <div class="card-body" style="display:flex;gap:12px;flex-wrap:wrap">
        <a href="<?= BASE_URL ?>/index.php?page=relatorios&action=export_csv" class="btn btn-secondary">
            <i class="bi bi-download"></i> Todas as Movimentações
        </a>
        <a href="<?= BASE_URL ?>/index.php?page=relatorios&action=export_csv&tipo=entrada" class="btn btn-secondary">
            <i class="bi bi-arrow-down-circle" style="color:var(--accent-2)"></i> Somente Entradas
        </a>
        <a href="<?= BASE_URL ?>/index.php?page=relatorios&action=export_csv&tipo=saida" class="btn btn-secondary">
            <i class="bi bi-arrow-up-circle" style="color:var(--danger)"></i> Somente Saídas
        </a>
        <?php
        // CSV para mês atual
        $ini = date('Y-m-01');
        $fim = date('Y-m-t');
        ?>
        <a href="<?= BASE_URL ?>/index.php?page=relatorios&action=export_csv&data_ini=<?= $ini ?>&data_fim=<?= $fim ?>" class="btn btn-secondary">
            <i class="bi bi-calendar-month"></i> Mês Atual (<?= date('m/Y') ?>)
        </a>
    </div>
</div>

<style>
@media (max-width: 640px) { .rel-grid { grid-template-columns: 1fr !important; } }
</style>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
