<?php
// ============================================================
// controllers/AuthController.php
// ============================================================

require_once __DIR__ . '/../models/Usuario.php';

class AuthController
{
    // GET /index.php?page=login
    public static function showLogin(): void
    {
        if (!empty($_SESSION['user_id'])) {
            redirect(BASE_URL . '/index.php?page=dashboard');
        }
        require __DIR__ . '/../views/auth/login.php';
    }

    // POST /index.php?page=login
    public static function doLogin(): void
    {
        csrfCheck();

        $email = sanitize($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        if ($email === '' || $senha === '') {
            setFlash('danger', 'Preencha e-mail e senha.');
            redirect(BASE_URL . '/index.php?page=login');
        }

        $user = Usuario::authenticate($email, $senha);

        if ($user === null) {
            setFlash('danger', 'E-mail ou senha incorretos.');
            redirect(BASE_URL . '/index.php?page=login');
        }

        // Regenera ID de sessão para prevenir session fixation
        session_regenerate_id(true);

        // Gera novo token CSRF após regeneração da sessão
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        $_SESSION['user_id']     = $user['id'];
        $_SESSION['user_nome']   = $user['nome'];
        $_SESSION['user_email']  = $user['email'];
        $_SESSION['user_perfil'] = $user['perfil'];

        setFlash('success', 'Bem-vindo, ' . $user['nome'] . '!');
        redirect(BASE_URL . '/index.php?page=dashboard');
    }

    // GET /index.php?page=logout
    public static function doLogout(): void
    {
        session_unset();
        session_destroy();
        redirect(BASE_URL . '/index.php?page=login');
    }

    // GET /index.php?page=register
    public static function showRegister(): void
    {
        if (!empty($_SESSION['user_id'])) {
            redirect(BASE_URL . '/index.php?page=dashboard');
        }
        require __DIR__ . '/../views/auth/register.php';
    }

    // POST /index.php?page=register
    public static function doRegister(): void
    {
        csrfCheck();

        $nome  = sanitize($_POST['nome']  ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $senha = $_POST['senha']          ?? '';
        $conf  = $_POST['senha_conf']     ?? '';

        $errors = [];
        if (strlen($nome)  < 3)  $errors[] = 'Nome deve ter ao menos 3 caracteres.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'E-mail inválido.';
        if (strlen($senha) < 6)  $errors[] = 'Senha deve ter ao menos 6 caracteres.';
        if ($senha !== $conf)    $errors[] = 'As senhas não conferem.';

        if (empty($errors) && Usuario::emailExists($email)) {
            $errors[] = 'E-mail já cadastrado.';
        }

        if ($errors) {
            setFlash('danger', implode('<br>', $errors));
            redirect(BASE_URL . '/index.php?page=register');
        }

        $id = Usuario::create(['nome' => $nome, 'email' => $email, 'senha' => $senha]);

        if ($id) {
            setFlash('success', 'Cadastro realizado! Faça login.');
            redirect(BASE_URL . '/index.php?page=login');
        } else {
            setFlash('danger', 'Erro ao criar conta. Tente novamente.');
            redirect(BASE_URL . '/index.php?page=register');
        }
    }
}
