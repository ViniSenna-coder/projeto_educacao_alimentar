
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Painel administrativo | Raiz</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">
</head>

<body class="dashboard-page admin-page">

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
                    <a class="nav-link" href="index.php">Site</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="dashboard.php">Painel</a>
                </li>
            </ul>

            <a href="logout.php" class="btn btn-login">
                Sair <i class="bi bi-box-arrow-right"></i>
            </a>

        </div>
    </div>
</nav>

<main class="dashboard-main">
    <div class="container">

        <section class="dashboard-welcome admin-welcome">

            <div>
                <span class="section-tag">
                    <i class="bi bi-shield-check"></i>
                    ÁREA ADMINISTRATIVA
                </span>

                <h1>Painel de gerenciamento<span>.</span></h1>

                <p>
                    Gerencie os conteúdos e mantenha as informações
                    do Raiz sempre atualizadas.
                </p>
            </div>

            <div class="welcome-icon">
                <i class="bi bi-person-gear"></i>
            </div>

        </section>

        <div class="admin-section-heading">
            <div>
                <span class="section-tag">GERENCIAMENTO</span>
                <h2>O que deseja fazer?</h2>
            </div>
        </div>

        <section class="dashboard-shortcuts">

            <a href="cadastrar-conteudo.php" class="dashboard-card">
                <div class="dashboard-card-icon">
                    <i class="bi bi-plus-circle"></i>
                </div>

                <span>PUBLICAÇÃO</span>
                <h3>Cadastrar conteúdo</h3>
                <p>Adicione novos materiais educativos à plataforma.</p>

                <div class="dashboard-card-link">
                    Criar conteúdo <i class="bi bi-arrow-up-right"></i>
                </div>
            </a>

            <a href="conteudos.php" class="dashboard-card">
                <div class="dashboard-card-icon">
                    <i class="bi bi-journal-text"></i>
                </div>

                <span>ORGANIZAÇÃO</span>
                <h3>Gerenciar conteúdos</h3>
                <p>Consulte, edite e exclua conteúdos cadastrados.</p>

                <div class="dashboard-card-link">
                    Gerenciar <i class="bi bi-arrow-up-right"></i>
                </div>
            </a>

            <a href="cadastrar-conteudo.php?tipo=novidade" class="dashboard-card">
                <div class="dashboard-card-icon">
                    <i class="bi bi-megaphone"></i>
                </div>

                <span>ATUALIZAÇÕES</span>
                <h3>Publicar novidade</h3>
                <p>Compartilhe novas informações com os usuários.</p>

                <div class="dashboard-card-link">
                    Criar publicação <i class="bi bi-arrow-up-right"></i>
                </div>
            </a>

            <a href="conteudos.php?tipo=alimento" class="dashboard-card">
                <div class="dashboard-card-icon">
                    <i class="bi bi-carrot"></i>
                </div>

                <span>ALIMENTAÇÃO</span>
                <h3>Informações alimentares</h3>
                <p>Organize informações sobre alimentos e categorias.</p>

                <div class="dashboard-card-link">
                    Acessar gerenciamento <i class="bi bi-arrow-up-right"></i>
                </div>
            </a>

        </section>

        <section class="admin-notice">
            <i class="bi bi-info-circle"></i>

            <div>
                <strong>Área de administração</strong>
                <p>
                    Utilize este espaço para manter os conteúdos
                    educativos e as informações da plataforma organizados.
                </p>
            </div>
        </section>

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
