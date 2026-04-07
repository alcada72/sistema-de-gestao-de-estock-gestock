<?php
// ============================================================
// config/database.php  —  Configurações de conexão MySQL
// ============================================================

define('DB_HOST', 'localhost');
define('DB_NAME', 'estoque_db');
define('DB_USER', 'root');       // altere se necessário
define('DB_PASS', '');           // altere se necessário
define('DB_CHARSET', 'utf8mb4');


function getDB(): PDO
{
  static $pdo = null;

  if ($pdo === null) {
    $dsn = sprintf(
      'mysql:host=%s;dbname=%s;charset=%s',
      DB_HOST,
      DB_NAME,
      DB_CHARSET
    );
    try {
      $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
      ]);
    } catch (PDOException $e) {
      die('<div style="font-family:sans-serif;color:#c0392b;padding:20px">
          <strong>Erro de conexão com o banco de dados:</strong><br>
         ' . htmlspecialchars($e->getMessage()) . '
      </div>');
    }
  }

  return $pdo;
}
