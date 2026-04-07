<?php
// ============================================================
// controllers/FornecedoresController.php
// ==============================================================

require_once __DIR__ . '/../models/Fornecedores.php';

class FornecedoresController
{
  // GET ?page=fornecedores
  public static function index(): void
  {
    adminRequired();
    authRequired();
    $busca = sanitize($_GET['busca'] ?? '');
    $total = Fornecedores::count($busca);
    $pg = paginate($total);
    $fornecedores = Fornecedores::all($busca, ITEMS_PER_PAGE, $pg['offset']);
    require __DIR__ . '/../views/fornecedores/index.php';
  }


  public static function create()
  {
    adminRequired();
    authRequired();
    require __DIR__ . '/../views/fornecedores/form.php';
  }

  public static function store()
  {
    authRequired();
    csrfCheck();

    $data = self::extractForm();
    $errors = self::validate($data);

    if ($errors) {
      setFlash('danger', implode('<br>', $errors));
      redirect(BASE_URL . '/index.php?page=fornecedores&action=create');
    }

    Fornecedores::create($data);
    setFlash('success', 'Fornecedor criado!');
    header('Location: ' . BASE_URL . '/index.php?page=fornecedores&action=index');
    exit;
  }

  public static function edit()
  {
    authRequired();
    $id = (int) $_GET['id'];
    $fornecedor = self::findOrFail($id);
    require __DIR__ . '/../views/fornecedores/form.php';
  }

  public static function update()
  {
    authRequired();
    csrfCheck();

    $id = (int) ($_POST['id'] ?? 0);
    $fornecedor = self::findOrFail($id);
    $data = self::extractForm();
    $errors = self::validate($data);


    if ($errors) {
      setFlash('danger', implode('<br>', $errors));
      redirect(BASE_URL . "/index.php?page=fornecedores&action=edit&id=$id");
    }


    Fornecedores::update($id, $data);
    setFlash('success', 'Fornecedor atualizado!');
    redirect(BASE_URL . '/index.php?page=fornecedores');
  }

  public static function destroy()
  {
    adminRequired();
    authRequired();
    csrfCheck();
    $id = (int) ($_POST['id'] ?? 0);
    self::findOrFail($id);
    Fornecedores::delete($id);
    setFlash('success', 'Fornecedor removido!');
    header('Location: ' . BASE_URL . '/index.php?page=fornecedores&action=index');
    exit;
  }


  private static function extractForm(): array
  {
    return [
      'nome' => sanitize($_POST['nome'] ?? ''),
      'email' => sanitize($_POST['email'] ?? ''),
      'contato' => sanitize($_POST['contato'] ?? ''),
      'telefone' => sanitize($_POST['telefone'] ?? ''),
      'ativo' => isset($_POST['ativo']) ? 1 : 0,
    ];
  }

  private static function validate(array $d): array
  {
    $e = [];
    if (strlen($d['nome']) <= 0)
      $e[] = 'Nome é inválido.';
    if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL))
      $e[] = 'Email inválido.';
    if (strlen($d['contato']) <= 0)
      $e[] = 'Contato inválido.';
    if (strlen($d['telefone']) <= 0)
      $e[] = 'Telefone inválido.';
    return $e;
  }


  private static function findOrFail(int $id): array
  {
    $fornecedor = Fornecedores::get($id);
    if (!$fornecedor) {
      setFlash('danger', 'Fornecedor não encontrado.');
      redirect(BASE_URL . '/index.php?page=fornecedores');
    }
    return $fornecedor;
  }
}
