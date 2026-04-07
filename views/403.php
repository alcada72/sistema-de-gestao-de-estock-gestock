<?php
require_once __DIR__ . '/../config/app.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <title>Não Autorizado — <?= APP_NAME ?></title>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'DM Sans', sans-serif;
      background: #0f1117;
      color: #f1f5f9;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      margin: 0;
    }

    .box {
      text-align: center;
    }

    .code {
      font-size: 6rem;
      font-weight: 700;
      color: #f59e0b;
      margin-bottom: 24px;
      line-height: 1;
    }

    p {
      color: #94a3b8;
      margin: 12px 0 24px;
    }

    a {
      background: #f59e0b;
      color: #000;
      padding: 9px 20px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 600;
    }
  </style>
</head>

<body>
  <div class="box">
    <div class="code">403</div>
    <p>Acesso negado.</p>
    <p>Você não tem permissão para acessar esta página.</p>
    <a href="<?= BASE_URL ?>/index.php">← Voltar ao início</a>
  </div>
</body>

</html>