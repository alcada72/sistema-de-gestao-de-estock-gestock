<?php
// ============================================================
// models/Produto.php
// ============================================================
require_once __DIR__ . '/../config/database.php';

class Produto
{
    // ── Leitura ──────────────────────────────────────────────

    public static function all(
        string $busca    = '',
        int    $catId    = 0,
        int    $limit    = ITEMS_PER_PAGE,
        int    $offset   = 0
    ): array {
        [$where, $params] = self::buildFilter($busca, $catId);

        $sql = "SELECT p.*, c.nome AS categoria_nome
                FROM produtos p
                JOIN categorias c ON c.id = p.categoria_id
                $where
                ORDER BY p.nome
                LIMIT ? OFFSET ?";

        $params[] = $limit;
        $params[] = $offset;

        $st = getDB()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    public static function count(string $busca = '', int $catId = 0): int
    {
        [$where, $params] = self::buildFilter($busca, $catId);
        $st = getDB()->prepare("SELECT COUNT(*) FROM produtos p JOIN categorias c ON c.id = p.categoria_id $where");
        $st->execute($params);
        return (int) $st->fetchColumn();
    }

    public static function findById(int $id): ?array
    {
        $st = getDB()->prepare(
            'SELECT p.*, c.nome AS categoria_nome
             FROM produtos p JOIN categorias c ON c.id = p.categoria_id
             WHERE p.id = ? LIMIT 1'
        );
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public static function lowStock(int $limit = 50): array
    {
        $st = getDB()->prepare(
            'SELECT p.*, c.nome AS categoria_nome
             FROM produtos p JOIN categorias c ON c.id = p.categoria_id
             WHERE p.quantidade <= p.estoque_minimo AND p.ativo = 1
             ORDER BY p.quantidade ASC
             LIMIT ?'
        );
        $st->execute([$limit]);
        return $st->fetchAll();
    }

    public static function totalProdutos(): int
    {
        return (int) getDB()->query('SELECT COUNT(*) FROM produtos WHERE ativo = 1')->fetchColumn();
    }

    // ── Escrita ───────────────────────────────────────────────

    public static function create(array $d): int|false
    {
        $st = getDB()->prepare(
            'INSERT INTO produtos (categoria_id, nome, descricao, preco, quantidade, estoque_minimo)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $ok = $st->execute([
            $d['categoria_id'], $d['nome'], $d['descricao'],
            $d['preco'], $d['quantidade'], $d['estoque_minimo'],
        ]);
        return $ok ? (int) getDB()->lastInsertId() : false;
    }

    public static function update(int $id, array $d): bool
    {
        $st = getDB()->prepare(
            'UPDATE produtos
             SET categoria_id=?, nome=?, descricao=?, preco=?, estoque_minimo=?, ativo=?
             WHERE id=?'
        );
        return $st->execute([
            $d['categoria_id'], $d['nome'], $d['descricao'],
            $d['preco'], $d['estoque_minimo'], $d['ativo'], $id,
        ]);
    }

    public static function updateQuantidade(int $id, int $delta): bool
    {
        // delta positivo = entrada, negativo = saída
        $st = getDB()->prepare(
            'UPDATE produtos SET quantidade = quantidade + ? WHERE id = ? AND (quantidade + ?) >= 0'
        );
        $st->execute([$delta, $id, $delta]);
        return $st->rowCount() > 0;
    }

    public static function delete(int $id): bool
    {
        $st = getDB()->prepare('UPDATE produtos SET ativo = 0 WHERE id = ?');
        return $st->execute([$id]);
    }

    // ── Categorias ────────────────────────────────────────────

    public static function allCategorias(): array
    {
        return getDB()->query('SELECT * FROM categorias ORDER BY nome')->fetchAll();
    }

    public static function createCategoria(string $nome, string $desc = ''): int|false
    {
        $st = getDB()->prepare('INSERT INTO categorias (nome, descricao) VALUES (?, ?)');
        $ok = $st->execute([$nome, $desc]);
        return $ok ? (int) getDB()->lastInsertId() : false;
    }

    // ── Privado ───────────────────────────────────────────────

    private static function buildFilter(string $busca, int $catId): array
    {
        $conds  = ['p.ativo = 1'];
        $params = [];

        if ($busca !== '') {
            $conds[]  = '(p.nome LIKE ? OR p.descricao LIKE ?)';
            $params[] = "%$busca%";
            $params[] = "%$busca%";
        }
        if ($catId > 0) {
            $conds[]  = 'p.categoria_id = ?';
            $params[] = $catId;
        }

        $where = 'WHERE ' . implode(' AND ', $conds);
        return [$where, $params];
    }
}
