<?php
// ============================================================
// config/app.php  —  Constantes e funções auxiliares globais
// ============================================================

define('APP_NAME', 'GeStock');              // nome do sistema
define('BASE_URL', 'http://localhost/gestock');   // ajuste se necessário
define('APP_VERSION', '1.0.0');

// Limiar de "gestock baixo" (sobrescreve por produto via gestock_minimo)
define('LOW_STOCK_DEFAULT', 5);

// Itens por página na paginação
define('ITEMS_PER_PAGE', 10);

// ── Sessão ──────────────────────────────────────────────────
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

// ── Helpers ─────────────────────────────────────────────────

/** Redireciona para uma URL e encerra. */
function redirect(string $url): never
{
  header('Location: ' . $url);
  exit;
}

/** Escapa saída HTML. */
function e(mixed $value): string
{
  return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Formata valor monetário em BRL. */
function money(float $value): string
{
  return number_format($value, 2, ',', '.') . ' Kz';
}

/** Formata data/hora no padrão brasileiro. */
function dataBR(string $datetime): string
{
  $ts = strtotime($datetime);
  return $ts ? date('d/m/Y H:i', $ts) : '—';
}

/** Armazena mensagem flash na sessão. */
function setFlash(string $type, string $msg): void
{
  $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

/** Retorna e limpa a mensagem flash. */
function getFlash(): ?array
{
  if (!empty($_SESSION['flash'])) {
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $f;
  }
  return null;
}

/** Verifica se o usuário está autenticado; redireciona se não. */
function authRequired(): void
{
  if (empty($_SESSION['user_id'])) {
    setFlash('warning', 'Faça login para continuar.');
    redirect(BASE_URL . '/index.php?page=login');
  }
}

/** Verifica se é administrador; redireciona se não. */
function adminRequired(): void
{
  authRequired();
  if (($_SESSION['user_perfil'] ?? '') !== 'admin') {
    setFlash('danger', 'Acesso restrito a administradores.');
    redirect(BASE_URL . '/views/403.php');
  }
}

/** Usuário logado como array (ou null). */
function currentUser(): ?array
{
  if (empty($_SESSION['user_id']))
    return null;
  return [
    'id' => $_SESSION['user_id'],
    'nome' => $_SESSION['user_nome'],
    'email' => $_SESSION['user_email'],
    'perfil' => $_SESSION['user_perfil'],
  ];
}

/** Sanitiza string para evitar XSS básico. */
function sanitize(string $str): string
{
  return trim(strip_tags($str));
}

/** Gera token CSRF e armazena na sessão. */
function csrfToken(): string
{
  if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
  }
  return $_SESSION['csrf_token'];
}

/** Valida token CSRF; lança exceção se inválido. */
function csrfCheck(): void
{
  $token = $_POST['csrf_token'] ?? '';
  if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
    http_response_code(403);
    die('Requisição inválida (CSRF).');
  }
}

/** Paginação: retorna ['offset', 'currentPage', 'totalPages']. */
function paginate(int $total, int $perPage = ITEMS_PER_PAGE): array
{
  $page = max(1, (int) ($_GET['p'] ?? 1));
  $pages = max(1, (int) ceil($total / $perPage));
  $page = min($page, $pages);
  return [
    'offset' => ($page - 1) * $perPage,
    'currentPage' => $page,
    'totalPages' => $pages,
  ];
}
