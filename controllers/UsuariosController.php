<?php

require_once __DIR__ . '/../models/Usuario.php';

class UsuariosController
{
  public static function index(): void
  {
    authRequired();
    $busca = sanitize($_GET['busca'] ?? '');
    $total = Usuario::count();
    $pg = paginate($total);
    $usuarios = Usuario::all($total, $pg['offset']);
    require __DIR__ . '/../views/usuarios/index.php';
  }

  public static function create(): void
  {
    adminRequired();
    authRequired();
    require __DIR__ . '/../views/usuarios/form.php';
  }

  public static function store(): void
  {
    adminRequired();
    authRequired();
    csrfCheck();

    $data = self::extractForm();
    $errors = self::validate($data);

    if ($errors) {
      setFlash('danger', implode('<br>', $errors));
      redirect(BASE_URL . '/index.php?page=usuarios&action=new');
    }

    if (Usuario::create($data)) {
      setFlash('success', 'Usuário criado com sucesso!');
      redirect(BASE_URL . '/index.php?page=usuarios');
    } else {
      setFlash('danger', 'Erro ao criar usuário.');
      redirect(BASE_URL . '/index.php?page=usuarios&action=new');
    }
  }

  public static function update(): void
  {
    adminRequired();
    authRequired();
    csrfCheck();

    $id = (int) ($_POST['id'] ?? 0);
    $usuario = self::findOrFail($id);
    $data = self::extractForm();
    $errors = self::validate($data);

    if ($errors) {
      setFlash('danger', implode('<br>', $errors));
      redirect(BASE_URL . "/index.php?page=usuarios&action=edit&id=$id");
    }

    if (Usuario::update($id, $data)) {
      setFlash('success', 'Usuário atualizado com sucesso!');
      redirect(BASE_URL . '/index.php?page=usuarios');
    } else {
      setFlash('danger', 'Erro ao atualizar usuário.');
      redirect(BASE_URL . "/index.php?page=usuarios&action=edit&id=$id");
    }
  }

  public static function edit(): void
  {
    adminRequired();
    authRequired();
    $id = (int) ($_GET['id'] ?? 0);
    $usuario = self::findOrFail($id);
    require __DIR__ . '/../views/usuarios/form.php';
  }

  public static function destroy(): void
  {
    adminRequired();
    authRequired();
    csrfCheck();

    $id = (int) ($_POST['id'] ?? 0);
    $usuario = self::findOrFail($id);

    if (Usuario::delete($id)) {
      setFlash('success', 'Usuário excluído com sucesso!');
    } else {
      setFlash('danger', 'Erro ao excluir usuário.');
    }
    redirect(BASE_URL . '/index.php?page=usuarios');
  }

  private static function validate(array $data): array
  {
    $errors = [];
    if (strlen($data['nome']) < 3) {
      $errors[] = 'Nome deve ter ao menos 3 caracteres.';
    }
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
      $errors[] = 'E-mail inválido.';
    }
    if (strlen($data['telefone']) < 9) {
      $errors[] = 'Telefone inválido. Minimo 9 caracteres.';
    }
    if (!empty($data['senha']) && strlen($data['senha']) < 6) {
      $errors[] = 'Senha deve ter ao menos 6 caracteres.';
    }

    return $errors;
  }

  private static function extractForm(): array
  {
    return [
      'nome' => sanitize($_POST['nome'] ?? ''),
      'email' => sanitize($_POST['email'] ?? ''),
      'telefone' => sanitize($_POST['telefone'] ?? ''),
      'senha' => $_POST['senha'] ?? '',
      'perfil' => $_POST['perfil'] ?? 'comum',
      'ativo' => isset($_POST['ativo']) ? 1 : 0,
    ];
  }

  private static function findOrFail(int $id): array
  {
    $usuario = Usuario::findById($id);
    if (!$usuario) {
      setFlash('danger', 'Usuário não encontrado. ' . [$id]);
      redirect(BASE_URL . '/index.php?page=usuarios');
    }
    return $usuario;
  }
}