<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Novidades | Raiz</title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Bootstrap Icons -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <!-- CSS principal do projeto -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="news-page">

   <!-- NAVEGAÇÃO -->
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
                    <a class="nav-link active" href="novidade.php">Novidades</a>
                </li>
            </ul>

            <div class="d-flex gap-2">
                <a href="login.php" class="btn btn-login">Entrar</a>
                <a href="cadastro.php" class="btn btn-primary-custom">Criar conta</a>
            </div>

        </div>
    </div>
</nav>

    <!-- HERO -->
    <main>

        <section class="news-hero">

            <div class="container">

                <div class="row align-items-center g-5">

                    <div class="col-lg-7">

                        <span class="news-eyebrow">
                            <i class="bi bi-stars"></i>
                            Novidades
                        </span>

                        <h1>
                            Fique por dentro do que
                            <span>está acontecendo.</span>
                        </h1>

                        <p class="news-hero-text">
                            Acompanhe novos conteúdos, informações e atualizações
                            do Raiz para continuar aprendendo sobre alimentação,
                            saúde e nutrição.
                        </p>

                    </div>

                    <div class="col-lg-5">

                        <div class="news-hero-card">

                            <div class="news-hero-icon">
                                <i class="bi bi-megaphone"></i>
                            </div>

                            <div>
                                <span>Informação em movimento</span>

                                <h3>
                                    Novos conteúdos para você
                                </h3>

                                <p>
                                    Descubra informações preparadas para tornar
                                    sua jornada de aprendizagem mais prática.
                                </p>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>


        <!-- DESTAQUE -->
        <section class="news-featured-section">

            <div class="container">

                <div class="news-section-heading">

                    <div>
                        <span class="news-section-label">
                            Em destaque
                        </span>

                        <h2>
                            Conteúdos recentes
                        </h2>
                    </div>

                    <p>
                        Confira as novidades publicadas no Raiz.
                    </p>

                </div>


                <div class="row g-4">

                    <!-- CARD PRINCIPAL -->
                    <div class="col-lg-7">

                        <article class="news-featured-card">

                            <div class="news-featured-image">
                                <div class="news-image-overlay"></div>

                                <span class="news-category">
                                    Alimentação
                                </span>

                                <div class="news-featured-content">

                                    <small>
                                        <i class="bi bi-calendar3"></i>
                                        Conteúdo em destaque
                                    </small>

                                    <h3>
                                        Como construir uma alimentação
                                        mais equilibrada?
                                    </h3>

                                    <p>
                                        Entenda alguns princípios importantes
                                        para fazer escolhas alimentares mais
                                        conscientes no dia a dia.
                                    </p>

                                    <a href="educacao.php" class="news-read-link">
                                        Ler conteúdo
                                        <i class="bi bi-arrow-up-right"></i>
                                    </a>

                                </div>
                            </div>

                        </article>

                    </div>


                    <!-- CARDS MENORES -->
                    <div class="col-lg-5">

                        <div class="news-small-list">

                            <article class="news-small-card">

                                <div class="news-small-icon">
                                    <i class="bi bi-heart-pulse"></i>
                                </div>

                                <div>

                                    <span class="news-card-tag">
                                        Saúde
                                    </span>

                                    <h3>
                                        Saúde e alimentação caminham juntas
                                    </h3>

                                    <p>
                                        Conheça a importância dos hábitos
                                        alimentares para o cuidado com a saúde.
                                    </p>

                                    <a href="educacao.php">
                                        Saiba mais
                                        <i class="bi bi-arrow-right"></i>
                                    </a>

                                </div>

                            </article>


                            <article class="news-small-card">

                                <div class="news-small-icon">
                                    <i class="bi bi-shield-check"></i>
                                </div>

                                <div>

                                    <span class="news-card-tag">
                                        Prevenção
                                    </span>

                                    <h3>
                                        Informação também é prevenção
                                    </h3>

                                    <p>
                                        Aprenda como o conhecimento pode ajudar
                                        na construção de hábitos mais saudáveis.
                                    </p>

                                    <a href="educacao.php">
                                        Saiba mais
                                        <i class="bi bi-arrow-right"></i>
                                    </a>

                                </div>

                            </article>

                        </div>

                    </div>

                </div>

            </div>

        </section>


        <!-- MAIS NOVIDADES -->
        <section class="news-list-section">

            <div class="container">

                <div class="news-section-heading">

                    <div>
                        <span class="news-section-label">
                            Mais informações
                        </span>

                        <h2>
                            Continue explorando
                        </h2>
                    </div>

                </div>


                <div class="row g-4">

                    <div class="col-md-6 col-lg-4">

                        <article class="news-card">

                            <div class="news-card-top">
                                <span class="news-card-tag">
                                    Nutrição
                                </span>

                                <i class="bi bi-arrow-up-right"></i>
                            </div>

                            <div class="news-card-icon">
                                <i class="bi bi-apple"></i>
                            </div>

                            <h3>
                                Conheça melhor os alimentos
                            </h3>

                            <p>
                                Descubra informações sobre diferentes grupos
                                alimentares e sua importância.
                            </p>

                            <a href="classificacao.php">
                                Explorar alimentos
                                <i class="bi bi-arrow-right"></i>
                            </a>

                        </article>

                    </div>


                    <div class="col-md-6 col-lg-4">

                        <article class="news-card">

                            <div class="news-card-top">
                                <span class="news-card-tag">
                                    Educação
                                </span>

                                <i class="bi bi-arrow-up-right"></i>
                            </div>

                            <div class="news-card-icon">
                                <i class="bi bi-book"></i>
                            </div>

                            <h3>
                                Aprenda de forma simples
                            </h3>

                            <p>
                                Acesse conteúdos educativos pensados para
                                facilitar o aprendizado.
                            </p>

                            <a href="educacao.php">
                                Acessar conteúdos
                                <i class="bi bi-arrow-right"></i>
                            </a>

                        </article>

                    </div>


                    <div class="col-md-6 col-lg-4">

                        <article class="news-card">

                            <div class="news-card-top">
                                <span class="news-card-tag">
                                    Hábitos
                                </span>

                                <i class="bi bi-arrow-up-right"></i>
                            </div>

                            <div class="news-card-icon">
                                <i class="bi bi-leaf"></i>
                            </div>

                            <h3>
                                Pequenas escolhas fazem diferença
                            </h3>

                            <p>
                                Veja como atitudes simples podem contribuir
                                para uma rotina mais saudável.
                            </p>

                            <a href="educacao.php">
                                Ver dicas
                                <i class="bi bi-arrow-right"></i>
                            </a>

                        </article>

                    </div>

                </div>

            </div>

        </section>


        <!-- CTA -->
        <section class="news-cta-section">

            <div class="container">

                <div class="news-cta">

                    <div class="news-cta-icon">
                        <i class="bi bi-person-plus"></i>
                    </div>

                    <div class="news-cta-content">

                        <span>
                            Faça parte do Raiz
                        </span>

                        <h2>
                            Crie sua conta e acompanhe
                            as novidades.
                        </h2>

                        <p>
                            Tenha acesso aos conteúdos educativos e às
                            próximas informações publicadas na plataforma.
                        </p>

                    </div>

                    <div class="news-cta-action">

                        <a href="cadastro.php" class="btn btn-raiz-primary">
                            Criar minha conta
                            <i class="bi bi-arrow-right ms-1"></i>
                        </a>

                    </div>

                </div>

            </div>

        </section>

    </main>


    <!-- FOOTER -->
    <footer class="raiz-footer">

        <div class="container">

            <div class="row g-4 align-items-center">

                <div class="col-md-6">

                    <a href="index.php" class="raiz-brand footer-brand">
                        raiz<span>.</span>
                    </a>

                    <p class="footer-text">
                        Educação alimentar de forma simples,
                        acessível e consciente.
                    </p>

                </div>

                <div class="col-md-6 text-md-end">

                    <p class="footer-copy mb-0">
                        &copy; <?php echo date('Y'); ?> Raiz.
                        Todos os direitos reservados.
                    </p>

                </div>

            </div>

        </div>

    </footer>


    <!-- Bootstrap JS -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

    <!-- JS principal -->
    <script src="js/main.js"></script>

</body>

</html>