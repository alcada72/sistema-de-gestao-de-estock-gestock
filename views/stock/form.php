<?php
// views/stock/form.php
$pageTitle = 'Nova Movimentação';
require __DIR__ . '/../layouts/header.php';
?>

<div class="page-header">
    <h2><i class="bi bi-arrow-left-right" style="color:var(--accent)"></i> Registrar Movimentação</h2>
    <a href="<?= BASE_URL ?>/index.php?page=movimentacoes" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Histórico
    </a>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;align-items:start" class="mov-grid">

    <!-- Formulário -->
    <div class="card">
        <div class="card-header"><i class="bi bi-plus-circle"></i> Nova movimentação</div>
        <div class="card-body">
            <form method="POST" action="<?= BASE_URL ?>/index.php?page=movimentacoes&action=new" novalidate>
                <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

                <div class="mb-3">
                    <label class="form-label">Produto *</label>
                    <select name="produto_id" class="form-select" required id="selectProduto">
                        <option value="">— Selecione —</option>
                        <?php foreach ($produtos as $p): ?>
                        <option value="<?= $p['id'] ?>"
                                data-qtd="<?= $p['quantidade'] ?>"
                                data-nome="<?= e($p['nome']) ?>"
                                <?= (isset($produto) && $produto['id'] == $p['id']) ? 'selected' : '' ?>>
                            <?= e($p['nome']) ?> (estoque: <?= $p['quantidade'] ?>)
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Info do produto selecionado -->
                <div id="produtoInfo" style="display:none;background:var(--bg-3);border:1px solid var(--border);border-radius:var(--radius);padding:12px;margin-bottom:16px;font-size:.85rem">
                    <div style="display:flex;justify-content:space-between">
                        <span class="text-muted">Estoque atual: </span>
                        <span class="mono fw-bold" id="infoQtd">—</span>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tipo *</label>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
                        <label class="tipo-card" id="cardEntrada">
                            <input type="radio" name="tipo" value="entrada" required style="display:none">
                            <i class="bi bi-arrow-down-circle"></i> Entrada
                        </label>
                        <label class="tipo-card" id="cardSaida">
                            <input type="radio" name="tipo" value="saida" required style="display:none">
                            <i class="bi bi-arrow-up-circle"></i> Saída
                        </label>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Quantidade *</label>
                    <input type="number" name="quantidade" class="form-control" min="1" required
                           placeholder="Ex.: 10" id="inputQtd">
                </div>

                <div class="mb-4">
                    <label class="form-label">Observação</label>
                    <textarea name="observacao" class="form-control" rows="2"
                              placeholder="Ex.: Compra NF-e 1234, venda ao cliente X..."></textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Registrar movimentação
                </button>
            </form>
        </div>
    </div>

    <!-- Guia rápido -->
    <div>
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-info-circle" style="color:var(--info)"></i> Orientações</div>
            <div class="card-body" style="font-size:.85rem;color:var(--text-2);display:flex;flex-direction:column;gap:10px">
                <div style="display:flex;gap:10px;align-items:flex-start">
                    <span class="badge badge-entrada" style="flex-shrink:0">Entrada</span>
                    <span>Registre quando receber mercadoria, devolução ou ajuste para mais. O estoque será incrementado.</span>
                </div>
                <div style="display:flex;gap:10px;align-items:flex-start">
                    <span class="badge badge-saida" style="flex-shrink:0">Saída</span>
                    <span>Registre vendas, transferências ou perdas. O estoque será decrementado. Saída maior que o estoque atual será bloqueada.</span>
                </div>
            </div>
        </div>

        <?php if ($produto): ?>
        <div class="card">
            <div class="card-header"><i class="bi bi-box-seam"></i> <?= e($produto['nome']) ?></div>
            <div class="card-body" style="font-size:.87rem">
                <div style="display:flex;flex-direction:column;gap:8px">
                    <div style="display:flex;justify-content:space-between">
                        <span class="text-muted">Estoque atual</span>
                        <span class="mono fw-bold <?= $produto['quantidade'] <= $produto['estoque_minimo'] ? 'text-danger' : 'text-success' ?>">
                            <?= $produto['quantidade'] ?>
                        </span>
                    </div>
                    <div style="display:flex;justify-content:space-between">
                        <span class="text-muted">Estoque mínimo</span>
                        <span class="mono"><?= $produto['estoque_minimo'] ?></span>
                    </div>
                    <div style="display:flex;justify-content:space-between">
                        <span class="text-muted">Preço unitário</span>
                        <span class="mono"><?= money($produto['preco']) ?></span>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
.tipo-card {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px;
    border: 2px solid var(--border);
    border-radius: var(--radius);
    cursor: pointer;
    font-size: .88rem;
    font-weight: 600;
    color: var(--text-2);
    transition: border-color .15s, color .15s, background .15s;
    user-select: none;
}
.tipo-card:hover { border-color: var(--accent); color: var(--text-1); }
.tipo-card.selected-entrada { border-color: var(--accent-2); color: var(--accent-2); background: rgba(16,185,129,.08); }
.tipo-card.selected-saida   { border-color: var(--danger);   color: var(--danger);   background: rgba(239,68,68,.08); }
@media (max-width: 640px) { .mov-grid { grid-template-columns: 1fr !important; } }
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const sel      = document.getElementById('selectProduto');
    const info     = document.getElementById('produtoInfo');
    const infoQtd  = document.getElementById('infoQtd');
    const cEntrada = document.getElementById('cardEntrada');
    const cSaida   = document.getElementById('cardSaida');

    function updateInfo() {
        const opt = sel.options[sel.selectedIndex];
        if (opt && opt.value) {
            infoQtd.textContent = opt.dataset.qtd;
            info.style.display = 'block';
        } else {
            info.style.display = 'none';
        }
    }
    sel.addEventListener('change', updateInfo);
    updateInfo();

    // Tipo cards
    [cEntrada, cSaida].forEach(card => {
        card.addEventListener('click', () => {
            cEntrada.classList.remove('selected-entrada');
            cSaida.classList.remove('selected-saida');
            const radio = card.querySelector('input[type=radio]');
            radio.checked = true;
            if (radio.value === 'entrada') cEntrada.classList.add('selected-entrada');
            else cSaida.classList.add('selected-saida');
        });
    });
});
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
