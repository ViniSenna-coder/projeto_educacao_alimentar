
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Minha área | Raiz</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Fontes -->
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS principal do Raiz -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="dashboard-page">

<!-- CABEÇALHO -->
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

            <a href="logout.php" class="btn btn-login">
                Sair <i class="bi bi-box-arrow-right"></i>
            </a>

        </div>
    </div>
</nav>

<!-- CONTEÚDO PRINCIPAL -->
<main class="dashboard-main">

    <div class="container">

        <!-- BOAS-VINDAS -->
        <section class="dashboard-welcome">

            <div>
                <span class="section-tag">
                    <i class="bi bi-flower2"></i>
                    ESPAÇO DO USUÁRIO
                </span>

                <h1>
                    Bem-vindo ao seu espaço<span>.</span>
                </h1>

                <p>
                    Explore conhecimentos, acompanhe novidades
                    e continue cuidando da sua alimentação.
                </p>
            </div>

            <div class="welcome-icon">
                <i class="bi bi-person-circle"></i>
            </div>

        </section>

        <!-- ATALHOS -->
        <section class="dashboard-shortcuts">

            <!-- EDUCAÇÃO -->
            <a href="educacao.php" class="dashboard-card">

                <div class="dashboard-card-icon">
                    <i class="bi bi-book-half"></i>
                </div>

                <span>APRENDIZADO</span>

                <h3>Conteúdos educativos</h3>

                <p>
                    Aprenda sobre alimentação, saúde e nutrição.
                </p>

                <div class="dashboard-card-link">
                    Explorar conteúdos
                    <i class="bi bi-arrow-up-right"></i>
                </div>

            </a>

            <!-- NOVIDADES -->
            <a href="novidade.php" class="dashboard-card">

                <div class="dashboard-card-icon">
                    <i class="bi bi-megaphone"></i>
                </div>

                <span>ATUALIZAÇÕES</span>

                <h3>Últimas novidades</h3>

                <p>
                    Acompanhe as novas publicações da plataforma.
                </p>

                <div class="dashboard-card-link">
                    Ver novidades
                    <i class="bi bi-arrow-up-right"></i>
                </div>

            </a>

            <!-- ALIMENTOS -->
            <a href="classificacao.php" class="dashboard-card">

                <div class="dashboard-card-icon">
                    <i class="bi bi-carrot"></i>
                </div>

                <span>ALIMENTAÇÃO</span>

                <h3>Classificação dos alimentos</h3>

                <p>
                    Conheça os grupos e as características dos alimentos.
                </p>

                <div class="dashboard-card-link">
                    Explorar alimentos
                    <i class="bi bi-arrow-up-right"></i>
                </div>

            </a>

        </section>

        <!-- INFORMAÇÕES ADICIONAIS -->
        <section class="dashboard-bottom">

            <div class="dashboard-info">

                <span class="section-tag">
                    SUA JORNADA
                </span>

                <h2>Conhecimento que faz bem.</h2>

                <p>
                    Pequenas escolhas podem contribuir para uma vida
                    mais equilibrada. Continue explorando os materiais
                    disponíveis no Raiz.
                </p>

                <a href="educacao.php" class="btn btn-primary-custom">
                    Continuar aprendendo
                    <i class="bi bi-arrow-right"></i>
                </a>

            </div>

            <div class="dashboard-illustration">
                <i class="bi bi-leaf"></i>
                <i class="bi bi-flower1"></i>
                <i class="bi bi-flower2"></i>
            </div>

        </section>

    </div>

</main>

<!-- RODAPÉ -->
<footer class="raiz-footer">

    <div class="container text-center">

        <p class="footer-copy mb-0">
            &copy; <?php echo date('Y'); ?> Raiz.
            Todos os direitos reservados.
        </p>

    </div>

</footer>

<!-- JAVASCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="js/main.js"></script>

</body>
</html>
