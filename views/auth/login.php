<?php
// views/auth/login.php
require_once __DIR__ . '/../../config/app.php';
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — <?= APP_NAME ?></title>
  <link rel="shortcut icon" href="<?= BASE_URL ?>/assets/img/logo.png" type="image/x-icon">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>

<body>
  <div class="auth-page">

    <div class="auth-box">

      <div class="auth-logo">

        <div class="auth-brand" style="display: flex;flex-direction: row;align-items: center;gap: 2px;padding: 16px;">

          <img src="<?= BASE_URL ?>/assets/img/logo.png" alt="GeStock" width="60" height="60" class="brand-logo ">

          <img src="<?= BASE_URL ?>/assets/img/label.png" alt="GeStock" class="brand-label">

        </div>
        <h1>Entre na sua conta</h1>
        <p>Sistema de Gestão de Estoque</p>
      </div>

      <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?> flash-alert mb-3" role="alert">
          <?= $flash['msg'] ?>
        </div>
      <?php endif; ?>

      <form action="<?= BASE_URL ?>/index.php?page=login" method="POST" novalidate>
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

        <div class="mb-3">
          <label class="form-label">E-mail</label>
          <input type="email" name="email" class="form-control" placeholder="seu@email.com" required autofocus
            value="<?= e($_POST['email'] ?? '') ?>">
        </div>
        <div class="mb-4">
          <label class="form-label">Senha</label>
          <input type="password" name="senha" class="form-control" placeholder="••••••••" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">
          <i class="bi bi-box-arrow-in-right"></i> Entrar
        </button>
      </form>

      <p style="text-align:center;margin-top:18px;font-size:.82rem;color:var(--text-3)">
        Com difículdades para acessar sua conta? <a href="<?= BASE_URL ?>/index.php?page=forgot_password">Recupere sua
          senha</a>
    </div>

    <div class="illustration-container">
      <span class="description">
        <i class="bi bi-stack" style="font-size:3rem;color:var(--accent)"></i>

        <h2>Sistema de Gestão de Estoque</h2>
        <br>

        <p>
          Organize, controle e otimize seu estoque com facilidade.
          <br>
        </p>
      </span>

      <img src="<?= BASE_URL ?>/assets/img/login-illustration.png" alt="Ilustração de login">
      <span
        style="display: flex;flex-direction: row;align-items: center;justify-content: center;flex-wrap: wrap;gap: 12px;margin-top: 24px">
        <span class="social-media" style="display:flex;gap:12px;">
          <a href="https://github.com/alcada72" target="_blank">
            <i class="bi bi-github" style="font-size:1.4rem;color:var(--text)"></i>
          </a>
          <a href="https://linkedin.com/in/alcada-kilundica" target="_blank">
            <i class="bi bi-linkedin" style="font-size:1.4rem;color:var(--text)"></i>
          </a>
        </span>
        <span>
          <p style="font-size:.82rem;color:var(--text-3);">
            Desenvolvido pela <a href="https://alcada-kilundica-portifolio.vercel.app" target="_blank">Coordenação
              GesTock</a>
          </p>
        </span>

      </span>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?= BASE_URL ?>/assets/js/app.js"></script>
</body>

</html>