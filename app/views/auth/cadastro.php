
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Criar conta | Raiz</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">
</head>

<body class="auth-page">

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">

        <a class="navbar-brand" href="index.php">
            <i class="bi bi-flower1"></i>
            raiz<span>.</span>
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">

            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Início</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="classificacao.php">Alimentos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="educacao.php">Educação</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="novidade.php">Novidades</a>
                </li>
            </ul>

            <div class="d-flex gap-2">
                <a href="login.php" class="btn btn-login">Entrar</a>
                <a href="cadastro.php" class="btn btn-primary-custom">Criar conta</a>
            </div>

        </div>
    </div>
</nav>

<main class="auth-main">

    <div class="container">

        <div class="auth-wrapper">

            <div class="auth-decoration">

                <div class="auth-decoration-icon">
                    <i class="bi bi-leaf"></i>
                </div>

                <span class="section-tag">FAÇA PARTE DO RAIZ</span>

                <h1>
                    Uma nova jornada
                    começa com uma
                    <span>escolha.</span>
                </h1>

                <p>
                    Crie sua conta e tenha um espaço para
                    acompanhar conteúdos educativos e novidades
                    sobre alimentação.
                </p>

                <div class="auth-benefit">
                    <i class="bi bi-check-circle-fill"></i>
                    Acesso aos conteúdos educativos
                </div>

                <div class="auth-benefit">
                    <i class="bi bi-check-circle-fill"></i>
                    Acompanhamento de publicações
                </div>

                <div class="auth-benefit">
                    <i class="bi bi-check-circle-fill"></i>
                    Perfil pessoal
                </div>

            </div>

            <div class="auth-form-area">

                <div class="auth-form-header">

                    <span class="auth-label">CADASTRO</span>

                    <h2>Crie sua conta</h2>

                    <p>
                        Preencha seus dados para começar.
                    </p>

                </div>

                <?php if (!empty($mensagem)): ?>
    <div class="alert alert-danger" role="alert">
        <?= htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

                <form method="POST" action="" class="auth-form">

                    <div class="mb-3">
                        <label for="nome" class="form-label">
                            Nome completo
                        </label>

                        <div class="auth-input-group">
                            <i class="bi bi-person"></i>

                            <input
                                type="text"
                                class="form-control"
                                id="nome"
                                name="nome"
                                placeholder="Digite seu nome completo"
                                autocomplete="name"
                                required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">
                            E-mail
                        </label>

                        <div class="auth-input-group">
                            <i class="bi bi-envelope"></i>

                            <input
                                type="email"
                                class="form-control"
                                id="email"
                                name="email"
                                placeholder="seuemail@exemplo.com"
                                autocomplete="email"
                                required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="senha" class="form-label">
                            Senha
                        </label>

                        <div class="auth-input-group">
                            <i class="bi bi-lock"></i>

                            <input
                                type="password"
                                class="form-control"
                                id="senha"
                                name="senha"
                                placeholder="Crie uma senha"
                                autocomplete="new-password"
                                minlength="8"
                                required>
                        </div>

                        <small class="auth-hint">
                            Utilize pelo menos 8 caracteres.
                        </small>
                    </div>

                    <div class="mb-3">
                        <label for="confirmar_senha" class="form-label">
                            Confirmar senha
                        </label>

                        <div class="auth-input-group">
                            <i class="bi bi-shield-lock"></i>

                            <input
                                type="password"
                                class="form-control"
                                id="confirmar_senha"
                                name="confirmar_senha"
                                placeholder="Digite a senha novamente"
                                autocomplete="new-password"
                                minlength="8"
                                required>
                        </div>
                    </div>

                    <div class="auth-terms">
                        <input
                            type="checkbox"
                            id="termos"
                            name="termos"
                            required>

                        <label for="termos">
                            Concordo com os termos de utilização da plataforma.
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary-custom auth-submit">
                        Criar minha conta
                        <i class="bi bi-arrow-right"></i>
                    </button>

                </form>

                <div class="auth-switch">
                    Já possui uma conta?
                    <a href="login.php">Entre aqui</a>
                </div>

                <div class="auth-security">
                    <i class="bi bi-shield-lock"></i>
                    Seus dados serão protegidos.
                </div>

            </div>

        </div>

    </div>

</main>

<footer class="raiz-footer">
    <div class="container text-center">
        <p class="footer-copy mb-0">
            &copy; <?php echo date('Y'); ?> Raiz. Todos os direitos reservados.
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/main.js"></script>

</body>
</html>
