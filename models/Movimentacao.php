<?php
// ============================================================
// models/Movimentacao.php
// ============================================================
require_once __DIR__ . '/../config/database.php';

class Movimentacao
{
    // ── Leitura ──────────────────────────────────────────────

    public static function all(
        int    $produtoId = 0,
        string $tipo      = '',
        string $dataIni   = '',
        string $dataFim   = '',
        int    $limit     = ITEMS_PER_PAGE,
        int    $offset    = 0
    ): array {
        [$where, $params] = self::buildFilter($produtoId, $tipo, $dataIni, $dataFim);

        $sql = "SELECT m.*, p.nome AS produto_nome, u.nome AS usuario_nome
                FROM movimentacoes m
                JOIN produtos p ON p.id = m.produto_id
                JOIN usuarios u ON u.id = m.usuario_id
                $where
                ORDER BY m.criado_em DESC
                LIMIT ? OFFSET ?";

        $params[] = $limit;
        $params[] = $offset;

        $st = getDB()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    public static function count(
        int    $produtoId = 0,
        string $tipo      = '',
        string $dataIni   = '',
        string $dataFim   = ''
    ): int {
        [$where, $params] = self::buildFilter($produtoId, $tipo, $dataIni, $dataFim);
        $st = getDB()->prepare("SELECT COUNT(*) FROM movimentacoes m $where");
        $st->execute($params);
        return (int) $st->fetchColumn();
    }

    public static function byProduto(int $produtoId, int $limit = 20): array
    {
        $st = getDB()->prepare(
            'SELECT m.*, u.nome AS usuario_nome
             FROM movimentacoes m JOIN usuarios u ON u.id = m.usuario_id
             WHERE m.produto_id = ?
             ORDER BY m.criado_em DESC LIMIT ?'
        );
        $st->execute([$produtoId, $limit]);
        return $st->fetchAll();
    }

    // Totais para dashboard
    public static function totalEntradas(): int
    {
        return (int) getDB()->query(
            "SELECT COALESCE(SUM(quantidade),0) FROM movimentacoes WHERE tipo='entrada'"
        )->fetchColumn();
    }

    public static function totalSaidas(): int
    {
        return (int) getDB()->query(
            "SELECT COALESCE(SUM(quantidade),0) FROM movimentacoes WHERE tipo='saida'"
        )->fetchColumn();
    }

    public static function ultimas(int $n = 10): array
    {
        $st = getDB()->prepare(
            'SELECT m.*, p.nome AS produto_nome, u.nome AS usuario_nome
             FROM movimentacoes m
             JOIN produtos p ON p.id = m.produto_id
             JOIN usuarios u ON u.id = m.usuario_id
             ORDER BY m.criado_em DESC LIMIT ?'
        );
        $st->execute([$n]);
        return $st->fetchAll();
    }

    // Exportação CSV (sem paginação)
    public static function exportCSV(
        int    $produtoId = 0,
        string $tipo      = '',
        string $dataIni   = '',
        string $dataFim   = ''
    ): array {
        [$where, $params] = self::buildFilter($produtoId, $tipo, $dataIni, $dataFim);
        $sql = "SELECT m.criado_em, p.nome AS produto, m.tipo, m.quantidade,
                       u.nome AS usuario, m.observacao
                FROM movimentacoes m
                JOIN produtos p ON p.id = m.produto_id
                JOIN usuarios u ON u.id = m.usuario_id
                $where
                ORDER BY m.criado_em DESC";
        $st = getDB()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    // ── Escrita ───────────────────────────────────────────────

    public static function registrar(
        int    $produtoId,
        int    $usuarioId,
        string $tipo,
        int    $quantidade,
        string $obs = ''
    ): true|string {
        if ($quantidade <= 0) {
            return 'A quantidade deve ser maior que zero.';
        }
        if (!in_array($tipo, ['entrada', 'saida'])) {
            return 'Tipo de movimentação inválido.';
        }

        $db = getDB();
        $db->beginTransaction();
        try {
            $delta = $tipo === 'entrada' ? $quantidade : -$quantidade;
            $ok    = require_once __DIR__ . '/Produto.php'; // já carregado
            $atualizado = Produto::updateQuantidade($produtoId, $delta);

            if (!$atualizado) {
                $db->rollBack();
                return 'Estoque insuficiente para realizar a saída.';
            }

            $st = $db->prepare(
                'INSERT INTO movimentacoes (produto_id, usuario_id, tipo, quantidade, observacao)
                 VALUES (?, ?, ?, ?, ?)'
            );
            $st->execute([$produtoId, $usuarioId, $tipo, $quantidade, $obs]);
            $db->commit();
            return true;
        } catch (Throwable $e) {
            $db->rollBack();
            return 'Erro interno: ' . $e->getMessage();
        }
    }

    // ── Privado ───────────────────────────────────────────────

    private static function buildFilter(
        int $produtoId, string $tipo, string $dataIni, string $dataFim
    ): array {
        $conds  = [];
        $params = [];

        if ($produtoId > 0) { $conds[] = 'm.produto_id = ?'; $params[] = $produtoId; }
        if ($tipo !== '')   { $conds[] = 'm.tipo = ?';        $params[] = $tipo; }
        if ($dataIni !== '') { $conds[] = 'DATE(m.criado_em) >= ?'; $params[] = $dataIni; }
        if ($dataFim !== '') { $conds[] = 'DATE(m.criado_em) <= ?'; $params[] = $dataFim; }

        $where = $conds ? 'WHERE ' . implode(' AND ', $conds) : '';
        return [$where, $params];
    }
}
