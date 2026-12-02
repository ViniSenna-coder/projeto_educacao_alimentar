
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Entrar | Raiz</title>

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
                    <i class="bi bi-flower2"></i>
                </div>

                <span class="section-tag">BEM-VINDO AO RAIZ</span>

                <h1>
                    O conhecimento
                    transforma suas
                    <span>escolhas.</span>
                </h1>

                <p>
                    Continue sua jornada de aprendizagem sobre
                    alimentação, saúde e nutrição.
                </p>

                <div class="auth-benefit">
                    <i class="bi bi-check-circle-fill"></i>
                    Conteúdos educativos
                </div>

                <div class="auth-benefit">
                    <i class="bi bi-check-circle-fill"></i>
                    Informações atualizadas
                </div>

                <div class="auth-benefit">
                    <i class="bi bi-check-circle-fill"></i>
                    Acompanhamento de novidades
                </div>
            </div>

            <div class="auth-form-area">

                <div class="auth-form-header">
                    <span class="auth-label">SUA CONTA</span>

                    <h2>Entre na sua conta</h2>

                    <p>
                        Informe seus dados para continuar.
                    </p>
                </div>

                <?php if (!empty($mensagem)): ?>
    <div class="alert alert-danger" role="alert">
        <?= htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<?php if (isset($_GET['cadastro']) && $_GET['cadastro'] === 'sucesso'): ?>
    <div class="alert alert-success" role="alert">
        Cadastro realizado com sucesso! Faça seu login.
    </div>
<?php endif; ?>

                <form method="POST" action="" class="auth-form">

                    <div class="mb-4">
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
                                placeholder="Digite sua senha"
                                autocomplete="current-password"
                                required>
                        </div>
                    </div>

                    <div class="auth-options">
                        <label class="auth-remember">
                            <input type="checkbox" name="lembrar">
                            <span>Manter conectado</span>
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary-custom auth-submit">
                        Entrar na plataforma
                        <i class="bi bi-arrow-right"></i>
                    </button>

                </form>

                <div class="auth-switch">
                    Ainda não possui uma conta?
                    <a href="cadastro.php">Cadastre-se</a>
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
