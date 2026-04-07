<?php
// ============================================================
// controllers/EstoqueController.php
// ============================================================
require_once __DIR__ . '/../models/Movimentacao.php';
require_once __DIR__ . '/../models/Produto.php';

class EstoqueController
{
    // GET ?page=movimentacoes
    public static function index(): void
    {
        authRequired();
        $produtoId = (int)($_GET['produto'] ?? 0);
        $tipo      = in_array($_GET['tipo'] ?? '', ['entrada','saida','']) ? ($_GET['tipo'] ?? '') : '';
        $dataIni   = sanitize($_GET['data_ini'] ?? '');
        $dataFim   = sanitize($_GET['data_fim'] ?? '');

        $total = Movimentacao::count($produtoId, $tipo, $dataIni, $dataFim);
        $pg    = paginate($total);

        $movimentacoes = Movimentacao::all($produtoId, $tipo, $dataIni, $dataFim, ITEMS_PER_PAGE, $pg['offset']);
        $produtos      = Produto::all('', 0, 999, 0);

        require __DIR__ . '/../views/stock/index.php';
    }

    // GET ?page=movimentacoes&action=new&produto_id=X
    public static function create(): void
    {
        authRequired();
        $produtos = Produto::all('', 0, 999, 0);
        $produto  = null;
        if ($pid = (int)($_GET['produto_id'] ?? 0)) {
            $produto = Produto::findById($pid);
        }
        require __DIR__ . '/../views/stock/form.php';
    }

    // POST ?page=movimentacoes&action=new
    public static function store(): void
    {
        authRequired();
        csrfCheck();

        $produtoId = (int)($_POST['produto_id'] ?? 0);
        $tipo      = $_POST['tipo']             ?? '';
        $quantidade = (int)($_POST['quantidade'] ?? 0);
        $obs       = sanitize($_POST['observacao'] ?? '');
        $userId    = $_SESSION['user_id'];

        $result = Movimentacao::registrar($produtoId, $userId, $tipo, $quantidade, $obs);

        if ($result === true) {
            setFlash('success', 'Movimentação registrada com sucesso!');
            redirect(BASE_URL . '/index.php?page=movimentacoes');
        } else {
            setFlash('danger', $result);
            redirect(BASE_URL . '/index.php?page=movimentacoes&action=new');
        }
    }

    // GET ?page=estoque
    public static function consulta(): void
    {
        authRequired();
        $busca  = sanitize($_GET['busca'] ?? '');
        $catId  = (int)($_GET['cat'] ?? 0);
        $total  = Produto::count($busca, $catId);
        $pg     = paginate($total);
        $produtos   = Produto::all($busca, $catId, ITEMS_PER_PAGE, $pg['offset']);
        $categorias = Produto::allCategorias();
        require __DIR__ . '/../views/stock/consulta.php';
    }

    // GET ?page=relatorios
    public static function relatorios(): void
    {
        authRequired();
        $baixoEstoque = Produto::lowStock(50);
        $ultimas      = Movimentacao::ultimas(10);
        require __DIR__ . '/../views/stock/relatorios.php';
    }

    // GET ?page=relatorios&action=export_csv
    public static function exportCSV(): void
    {
        authRequired();
        $produtoId = (int)($_GET['produto'] ?? 0);
        $tipo      = in_array($_GET['tipo'] ?? '', ['entrada','saida','']) ? ($_GET['tipo'] ?? '') : '';
        $dataIni   = sanitize($_GET['data_ini'] ?? '');
        $dataFim   = sanitize($_GET['data_fim'] ?? '');

        $rows = Movimentacao::exportCSV($produtoId, $tipo, $dataIni, $dataFim);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="movimentacoes_' . date('Ymd_His') . '.csv"');

        $out = fopen('php://output', 'w');
        fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF)); // BOM UTF-8

        fputcsv($out, ['Data/Hora', 'Produto', 'Tipo', 'Quantidade', 'Usuário', 'Observação'], ';');
        foreach ($rows as $r) {
            fputcsv($out, [
                dataBR($r['criado_em']),
                $r['produto'],
                ucfirst($r['tipo']),
                $r['quantidade'],
                $r['usuario'],
                $r['observacao'],
            ], ';');
        }
        fclose($out);
        exit;
    }
}
