<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'Dashboard') ?> — <?= APP_NAME ?></title>
  <link rel="shortcut icon" href="<?= BASE_URL ?>/assets/img/logo.png" type="image/x-icon">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link
    href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap"
    rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>

<body>

  <?php $user = currentUser(); ?>
  <?php $flash = getFlash(); ?>

  <!-- ── Sidebar ── -->
  <div class="sidebar" id="sidebar">
    <div class="sidebar-brand" style="display: flex;flex-direction: row;align-items: center;gap: 2px;padding: 16px;">

      <img src="<?= BASE_URL ?>/assets/img/logo.png" alt="GeStock" style="object-fit: cover;" width="60" height="60"
        class="brand-logo ">
      <img src="<?= BASE_URL ?>/assets/img/label.png" alt="GeStock"
        style="display: block;width: 100%;height: 40px; object-fit: contain;" class="label-icon ">

    </div>

    <nav class="sidebar-nav">
      <span class="nav-section">Principal</span>
      <a href="<?= BASE_URL ?>/index.php?page=dashboard"
        class="nav-link <?= ($page ?? '') === 'dashboard' ? 'active' : '' ?>">
        <i class="bi bi-grid-1x2"></i> Dashboard
      </a>

      <span class="nav-section">Estoque</span>
      <a href="<?= BASE_URL ?>/index.php?page=estoque"
        class="nav-link <?= ($page ?? '') === 'estoque' ? 'active' : '' ?>">
        <i class="bi bi-search"></i> Consultar Estoque
      </a>
      <a href="<?= BASE_URL ?>/index.php?page=movimentacoes&action=new"
        class="nav-link <?= (($page ?? '') === 'movimentacoes' && ($action ?? '') === 'new') ? 'active' : '' ?>">
        <i class="bi bi-arrow-left-right"></i> Nova Movimentação
      </a>
      <a href="<?= BASE_URL ?>/index.php?page=movimentacoes"
        class="nav-link <?= (($page ?? '') === 'movimentacoes' && ($action ?? 'index') === 'index') ? 'active' : '' ?>">
        <i class="bi bi-clock-history"></i> Histórico
      </a>

      <span class="nav-section">Cadastros</span>
      <a href="<?= BASE_URL ?>/index.php?page=produtos"
        class="nav-link <?= ($page ?? '') === 'produtos' ? 'active' : '' ?>">
        <i class="bi bi-box-seam"></i> Produtos
      </a>
      <a href="<?= BASE_URL ?>/index.php?page=categorias"
        class="nav-link <?= ($page ?? '') === 'categorias' ? 'active' : '' ?>">
        <i class="bi bi-tags"></i> Categorias
      </a>
        <?php if (($_SESSION['user_perfil'] ?? '') === 'admin'): ?>
      <a href="<?= BASE_URL ?>/index.php?page=usuarios"
        class="nav-link <?= ($page ?? '') === 'usuarios' ? 'active' : '' ?>">
        <i class="bi bi-people"></i> Usuários
      </a>
        <?php endif; ?>

      <span class="nav-section">Relatórios</span>
      <a href="<?= BASE_URL ?>/index.php?page=relatorios"
        class="nav-link <?= ($page ?? '') === 'relatorios' ? 'active' : '' ?>">
        <i class="bi bi-bar-chart-line"></i> Relatórios
      </a>
      <span class="nav-section">Fornecedores</span>
      <a href="<?= BASE_URL ?>/index.php?page=fornecedores"
        class="nav-link <?= ($page ?? '') === 'fornecedores' ? 'active' : '' ?>">
        <i class="bi bi-truck"></i> Fornecedores
      </a>
    </nav>

    <div class="sidebar-footer">
      <div class="user-info">
        <div class="user-avatar"><?= strtoupper(substr($user['nome'], 0, 1)) ?></div>
        <div class="user-details">
          <div class="user-name"><?= e($user['nome']) ?></div>
          <div class="user-role"><?= ucfirst($user['perfil']) ?></div>
        </div>
      </div>
      <a href="<?= BASE_URL ?>/index.php?page=logout" class="btn-logout" title="Sair">
        <i class="bi bi-box-arrow-right"></i>
      </a>
    </div>
  </div>

  <!-- ── Main ── -->
  <div class="main-wrapper">

    <!-- Topbar -->
    <header class="topbar">
      <button class="sidebar-toggle" id="sidebarToggle">
        <i class="bi bi-list"></i>
      </button>
      <h1 class="page-title"><?= e($pageTitle ?? 'Dashboard') ?></h1>
      <div class="topbar-right">
        <span class="topbar-user">
          <i class="bi bi-person-circle"></i> <?= e($user['nome']) ?>
        </span>
      </div>
    </header>

    <main class="main-content">
      <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show flash-alert" role="alert">
          <i
            class="bi bi-<?= $flash['type'] === 'success' ? 'check-circle' : ($flash['type'] === 'danger' ? 'exclamation-circle' : 'info-circle') ?>"></i>
          <?= $flash['msg'] ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>