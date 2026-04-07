<?php
// ============================================================
// models/Usuario.php
// ============================================================
require_once __DIR__ . '/../config/database.php';

class Usuario
{
  // ── Leitura ──────────────────────────────────────────────

  public static function findByEmail(string $email): ?array
  {
    $st = getDB()->prepare('SELECT * FROM usuarios WHERE email = ? AND ativo = 1 LIMIT 1');
    $st->execute([$email]);
    return $st->fetch() ?: null;
  }

  public static function findById(int $id): ?array
  {
    $st = getDB()->prepare('SELECT id, nome, email, telefone, perfil,  ativo, criado_em FROM usuarios WHERE id = ? LIMIT 1');
    $st->execute([$id]);
    return $st->fetch() ?: null;
  }

  public static function all(int $limit = 100, int $offset = 0): array
  {
    $st = getDB()->prepare(
      'SELECT id, nome, email, telefone, perfil, ativo, criado_em FROM usuarios ORDER BY criado_em ASC LIMIT ? OFFSET ?'
    );
    $st->execute([$limit, $offset]);
    return $st->fetchAll();
  }

  public static function count(): int
  {
    return (int) getDB()->query('SELECT COUNT(*) FROM usuarios')->fetchColumn();
  }

  // ── Escrita ───────────────────────────────────────────────

  public static function create(array $data): int|false
  {
    $st = getDB()->prepare(
      'INSERT INTO usuarios (nome, email, telefone, senha, perfil) VALUES (?, ?, ?, ?, ?)'
    );
    $ok = $st->execute([
      $data['nome'],
      $data['email'],
      $data['telefone'],
      password_hash($data['senha'], PASSWORD_BCRYPT),
      $data['perfil'] ?? 'comum',
    ]);
    return $ok ? (int) getDB()->lastInsertId() : false;
  }

  public static function update(int $id, array $data): bool
  {
    adminRequired();


    $fields = ['nome = ?', 'email = ?', 'telefone = ?', 'perfil = ?', 'ativo = ?'];
    $params = [$data['nome'], $data['email'], $data['telefone'], $data['perfil'], $data['ativo']];

    if (!empty($data['senha'])) {
      $fields[] = 'senha = ?';
      $params[] = password_hash($data['senha'], PASSWORD_BCRYPT);
    }
    $params[] = $id;

    $st = getDB()->prepare(
      'UPDATE usuarios SET ' . implode(', ', $fields) . ' WHERE id = ?'
    );

    return $st->execute($params);
  }

  public static function delete(int $id): bool
  {
    adminRequired();
    $st = getDB()->prepare('DELETE FROM usuarios WHERE id = ?');
    return $st->execute([$id]);
  }

  // ── Autenticação ─────────────────────────────────────────

  public static function authenticate(string $email, string $senha): ?array
  {
    $user = self::findByEmail($email);
    if ($user && password_verify($senha, $user['senha'])) {
      return $user;
    }
    return null;
  }

  public static function emailExists(string $email, int $excludeId = 0): bool
  {
    $st = getDB()->prepare('SELECT COUNT(*) FROM usuarios WHERE email = ? AND id != ?');
    $st->execute([$email, $excludeId]);
    return (int) $st->fetchColumn() > 0;
  }
}
