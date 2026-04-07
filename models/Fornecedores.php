<?php
// ============================================================
// models/Fornecedores.php
// ============================================================
require_once __DIR__ . '/../config/database.php';

class Fornecedores
{
  public static function all(
    string $busca = '',
    int $limit = ITEMS_PER_PAGE,
    int $offset = 0
  ): array {
    [$where, $params] = self::buildFilter($busca);

    $sql = 'SELECT * FROM fornecedores f ' . $where . ' ORDER BY f.criado_em ASC LIMIT ? OFFSET ?';

    $params[] = $limit;
    $params[] = $offset;

    $st = getDB()->prepare($sql);
    $st->execute($params);
    return $st->fetchAll();
  }

  public static function get(int $id): array
  {
    $st = getDB()->prepare('SELECT * FROM fornecedores WHERE id = ? LIMIT 1');
    $st->execute([$id]);
    return $st->fetch();
  }
  public static function update(int $id, array $data): int
  {
    $st = getDB()->prepare('UPDATE fornecedores SET nome = ?, contato = ?, telefone = ?, email = ? WHERE id = ?');
    $st->execute([$data['nome'], $data['contato'], $data['telefone'], $data['email'], $id]);
    return $st->rowCount();
  }
  
  public static function create(array $data): int
  {
    $st = getDB()->prepare('INSERT INTO fornecedores (nome, contato, telefone, email, ativo) VALUES (?, ?, ?, ?, ?)');
    $st->execute([$data['nome'] , $data['contato'], $data['telefone'], $data['email'], 1]);
    return (int) getDB()->lastInsertId();
  }

  public static function delete(int $id): int
  {
    $st = getDB()->prepare('DELETE FROM fornecedores WHERE id = ?');
    $st->execute([$id]);
    return $st->rowCount();
  }
 

  public static function count(string $busca = ''): int
  {
    [$where, $params] = self::buildFilter($busca);

    $sql = "SELECT COUNT(*) FROM fornecedores f $where";
    $st = getDB()->prepare($sql);
    $st->execute($params);
    return (int) $st->fetchColumn();
  }

  public static function totalFornecedores(): int
  {
    return (int) getDB()->query('SELECT COUNT(*) FROM fornecedores')->fetchColumn();
  }

  private static function buildFilter(string $busca): array
  {
    $conds = ['f.ativo = 1'];
    $params = [];

    if ($busca !== '') {
      $conds[] = '(f.nome LIKE ? OR f.contato LIKE ? OR f.telefone LIKE ? OR f.email LIKE ?)';
      $params[] = "%$busca%";
      $params[] = "%$busca%";
      $params[] = "%$busca%";
      $params[] = "%$busca%";
    }

    $where = 'WHERE ' . implode(' AND ', $conds);
    return [$where, $params];
  }
}
