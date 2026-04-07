<?php
// ============================================================
// controllers/ProdutoController.php
// ============================================================
require_once __DIR__ . '/../models/Produto.php';

class ProdutoController
{
  // GET ?page=produtos
  public static function index(): void
  {
    authRequired();
    $busca = sanitize($_GET['busca'] ?? '');
    $catId = (int) ($_GET['cat'] ?? 0);
    $total = Produto::count($busca, $catId);
    $pg = paginate($total);
    $produtos = Produto::all($busca, $catId, ITEMS_PER_PAGE, $pg['offset']);
    $categorias = Produto::allCategorias();
    require __DIR__ . '/../views/products/index.php';
  }

  // GET ?page=produtos&action=new
  public static function create(): void
  {
    authRequired();
    $categorias = Produto::allCategorias();
    require __DIR__ . '/../views/products/form.php';
  }

  // POST ?page=produtos&action=new
  public static function store(): void
  {
    authRequired();
    csrfCheck();

    $data = self::extractForm();
    $errors = self::validate($data);

    if ($errors) {
      setFlash('danger', implode('<br>', $errors));
      redirect(BASE_URL . '/index.php?page=produtos&action=new');
    }

    $id = Produto::create($data);
    if ($id) {
      setFlash('success', 'Produto cadastrado com sucesso!');
      redirect(BASE_URL . '/index.php?page=produtos');
    } else {
      setFlash('danger', 'Erro ao salvar produto.');
      redirect(BASE_URL . '/index.php?page=produtos&action=new');
    }
  }

  // GET ?page=produtos&action=edit&id=X
  public static function edit(): void
  {
    adminRequired();
    authRequired();
    $produto = self::findOrFail((int) ($_GET['id'] ?? 0));
    $categorias = Produto::allCategorias();
    require __DIR__ . '/../views/products/form.php';
  }

  // POST ?page=produtos&action=edit&id=X
  public static function update(): void
  {
    adminRequired();
    authRequired();
    csrfCheck();

    $id = (int) ($_POST['id'] ?? 0);
    $produto = self::findOrFail($id);
    $data = self::extractForm();
    $errors = self::validate($data);

    if ($errors) {
      setFlash('danger', implode('<br>', $errors));
      redirect(BASE_URL . "/index.php?page=produtos&action=edit&id=$id");
    }

    Produto::update($id, $data);
    setFlash('success', 'Produto atualizado!');
    redirect(BASE_URL . '/index.php?page=produtos');
  }

  // POST ?page=produtos&action=delete&id=X
  public static function destroy(): void
  {
    adminRequired();
    csrfCheck();
    $id = (int) ($_POST['id'] ?? 0);
    self::findOrFail($id);
    Produto::delete($id);
    setFlash('success', 'Produto removido.');
    redirect(BASE_URL . '/index.php?page=produtos');
  }

  // ── Categorias ─────────────────────────────────────────────

  // POST ?page=categorias&action=new
  public static function storeCategoria(): void
  {
    adminRequired();
    csrfCheck();
    $nome = sanitize($_POST['nome'] ?? '');
    $desc = sanitize($_POST['descricao'] ?? '');
    if (strlen($nome) < 2) {
      setFlash('danger', 'Nome da categoria muito curto.');
    } else {
      Produto::createCategoria($nome, $desc);
      setFlash('success', 'Categoria criada!');
    }
    redirect(BASE_URL . '/index.php?page=categorias');
  }

  // GET ?page=categorias
  public static function categorias(): void
  {
    authRequired();
    $categorias = Produto::allCategorias();
    require __DIR__ . '/../views/products/categorias.php';
  }

  // ── Helpers ────────────────────────────────────────────────

  private static function extractForm(): array
  {
    return [
      'categoria_id' => (int) ($_POST['categoria_id'] ?? 0),
      'nome' => sanitize($_POST['nome'] ?? ''),
      'descricao' => sanitize($_POST['descricao'] ?? ''),
      'preco' => (float) str_replace(',', '.', $_POST['preco'] ?? '0'),
      'quantidade' => (int) ($_POST['quantidade'] ?? 0),
      'estoque_minimo' => (int) ($_POST['estoque_minimo'] ?? LOW_STOCK_DEFAULT),
      'ativo' => isset($_POST['ativo']) ? 1 : 0,
    ];
  }

  private static function validate(array $d): array
  {
    $e = [];
    if ($d['categoria_id'] <= 0)
      $e[] = 'Selecione uma categoria.';
    if (strlen($d['nome']) < 2)
      $e[] = 'Nome do produto muito curto.';
    if ($d['preco'] < 0)
      $e[] = 'Preço inválido.';
    if ($d['quantidade'] < 0)
      $e[] = 'Quantidade não pode ser negativa.';
    return $e;
  }

  private static function findOrFail(int $id): array
  {
    $produto = Produto::findById($id);
    if (!$produto) {
      setFlash('danger', 'Produto não encontrado.');
      redirect(BASE_URL . '/index.php?page=produtos');
    }
    return $produto;
  }
}
