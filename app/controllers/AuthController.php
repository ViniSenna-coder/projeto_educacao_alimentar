
<?php

require_once __DIR__ . '/../models/Usuario.php';

class AuthController
{
    private Usuario $usuario;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->usuario = new Usuario();
    }

    // PROCESSAR CADASTRO
    public function cadastrar(): ?string
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return null;
        }

        $nome = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';
        $confirmarSenha = $_POST['confirmar_senha'] ?? '';

        if (
            $nome === '' ||
            $email === '' ||
            $senha === '' ||
            $confirmarSenha === ''
        ) {
            return 'Preencha todos os campos.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return 'Informe um e-mail válido.';
        }

        if (strlen($senha) < 8) {
            return 'A senha precisa ter pelo menos 8 caracteres.';
        }

        if ($senha !== $confirmarSenha) {
            return 'As senhas não coincidem.';
        }

        if (!isset($_POST['termos'])) {
            return 'Você precisa aceitar os termos de utilização.';
        }

        try {

            if ($this->usuario->buscarPorEmail($email)) {
                return 'Este e-mail já está cadastrado.';
            }

            $this->usuario->cadastrar([
                'nome' => $nome,
                'email' => $email,
                'senha' => $senha
            ]);

            header('Location: login.php?cadastro=sucesso');
            exit;

        } catch (PDOException $erro) {

            error_log($erro->getMessage());

            return 'Não foi possível realizar o cadastro. Tente novamente.';
        }
    }

    // PROCESSAR LOGIN
    public function login(): ?string
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return null;
        }

        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        if ($email === '' || $senha === '') {
            return 'Informe seu e-mail e sua senha.';
        }

        try {

            $usuario = $this->usuario->buscarPorEmail($email);

            if (
                !$usuario ||
                !password_verify($senha, $usuario['senha'])
            ) {
                return 'E-mail ou senha incorretos.';
            }

            session_regenerate_id(true);

            $_SESSION['usuario_id'] = $usuario['id_usuario'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['usuario_email'] = $usuario['email'];
            $_SESSION['usuario_tipo'] = $usuario['tipo'];

            if ($usuario['tipo'] === 'admin') {
                header('Location: admin.php');
            } else {
                header('Location: usuario.php');
            }

            exit;

        } catch (PDOException $erro) {

            error_log($erro->getMessage());

            return 'Não foi possível realizar o login. Tente novamente.';
        }
    }

    // ENCERRAR SESSAO
    public function logout(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $parametros = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $parametros['path'],
                $parametros['domain'],
                $parametros['secure'],
                $parametros['httponly']
            );
        }

        session_destroy();

        header('Location: login.php');
        exit;
    }
}
