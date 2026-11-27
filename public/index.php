
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Raiz | Educação Alimentar</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS próprio -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">

        <a class="navbar-brand" href="#">
            <i class="bi bi-flower1"></i>
            raiz<span>.</span>
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">

            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link active" href="#">Início</a></li>
                <li class="nav-item"><a class="nav-link" href="classificacao.php">Alimentos</a></li>
                <li class="nav-item"><a class="nav-link" href="educacao.php">Educação</a></li>
                <li class="nav-item"><a class="nav-link" href="novidade.php">Novidades</a></li>
            </ul>

            <div class="d-flex gap-2">
                <a href="login.php" class="btn btn-login">Entrar</a>
                <a href="cadastro.php" class="btn btn-primary-custom">Criar conta</a>
            </div>

        </div>
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-6 hero-content">

                <span class="section-tag">
                    <i class="bi bi-leaf"></i>
                    CONHECIMENTO QUE NUTRE
                </span>

                <h1>
                    Sua saúde começa
                    com aquilo que
                    <span>você escolhe.</span>
                </h1>

                <p>
                    Descubra o universo da alimentação, conheça
                    os alimentos e desenvolva escolhas mais
                    conscientes para sua saúde.
                </p>

                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="classificacao.php" class="btn btn-primary-custom btn-lg">
                        Explorar alimentos
                        <i class="bi bi-arrow-up-right"></i>
                    </a>

                    <a href="educacao.php" class="btn btn-outline-custom btn-lg">
                        Conhecer a plataforma
                    </a>
                </div>

                <div class="hero-note">
                    <i class="bi bi-stars"></i>
                    Informação, consciência e qualidade de vida.
                </div>

            </div>

            <div class="col-lg-6 hero-image-area">
                <div class="hero-image">
                    <img
                        src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=1000"
                        alt="Variedade de alimentos naturais e vegetais">

                    <div class="floating-card">
                        <i class="bi bi-heart-pulse"></i>
                        <div>
                            <strong>Alimentação consciente</strong>
                            <small>Conhecimento para sua saúde</small>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- CLASSIFICAÇÃO -->
<section class="classification section-space" id="classificacao">
    <div class="container">

        <div class="section-heading text-center">
            <span class="section-tag">CONHEÇA OS ALIMENTOS</span>
            <h2>Entenda o que está <span>no seu prato.</span></h2>
            <p>
                Conheça as categorias de alimentos e entenda
                como o processamento influencia nossas escolhas.
            </p>
        </div>

        <div class="row g-4 mt-3">

            <div class="col-md-6 col-lg-4">
                <div class="food-card">
                    <div class="food-icon"><i class="bi bi-flower2"></i></div>
                    <span class="food-number">01</span>
                    <h4>In natura</h4>
                    <p>Alimentos obtidos diretamente de plantas ou animais, sem alterações após sua obtenção.</p>
                    <a href="#" class="card-link">Explorar categoria <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="food-card">
                    <div class="food-icon"><i class="bi bi-tree"></i></div>
                    <span class="food-number">02</span>
                    <h4>Minimamente processados</h4>
                    <p>Alimentos naturais submetidos a processos simples, sem adição de ingredientes.</p>
                    <a href="#" class="card-link">Explorar categoria <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="food-card">
                    <div class="food-icon"><i class="bi bi-droplet"></i></div>
                    <span class="food-number">03</span>
                    <h4>Ingredientes culinários</h4>
                    <p>Produtos utilizados para preparar e temperar alimentos.</p>
                    <a href="#" class="card-link">Explorar categoria <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="food-card">
                    <div class="food-icon"><i class="bi bi-basket"></i></div>
                    <span class="food-number">04</span>
                    <h4>Processados</h4>
                    <p>Alimentos naturais que recebem adição de sal, açúcar ou outras substâncias.</p>
                    <a href="#" class="card-link">Explorar categoria <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="food-card food-card-highlight">
                    <div class="food-icon"><i class="bi bi-exclamation-circle"></i></div>
                    <span class="food-number">05</span>
                    <h4>Ultraprocessados</h4>
                    <p>Formulações industriais que geralmente apresentam muitos ingredientes e aditivos.</p>
                    <a href="#" class="card-link">Explorar categoria <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- EDUCAÇÃO -->
<section class="education section-space" id="conteudos">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <img
                    class="education-image"
                    src="https://images.unsplash.com/photo-1490645935967-10de6ba17061?w=1000"
                    alt="Alimentação saudável">
            </div>

            <div class="col-lg-6">
                <span class="section-tag">EDUCAÇÃO ALIMENTAR</span>

                <h2>Conhecimento é o primeiro passo para <span>transformar hábitos.</span></h2>

                <p>
                    Aprender sobre os alimentos permite compreender
                    melhor nossas escolhas e construir hábitos
                    alimentares mais conscientes.
                </p>

                <a href="#" class="btn btn-primary-custom mt-3">
                    Descobrir conteúdos
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>

        </div>
    </div>
</section>

<!-- NOVIDADES -->
<section class="news section-space" id="novidades">
    <div class="container">

        <div class="section-heading">
            <span class="section-tag">FIQUE POR DENTRO</span>
            <h2>Conhecimento em <span>constante movimento.</span></h2>
            <p>Acompanhe as novidades e os conteúdos publicados na plataforma.</p>
        </div>

        <div class="news-empty">
            <i class="bi bi-journal-richtext"></i>
            <h4>Novos conhecimentos estão a caminho.</h4>
            <p>Em breve, você encontrará novidades e publicações por aqui.</p>
        </div>

    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <div class="container">
        <div class="row gy-4">

            <div class="col-md-6">
                <a class="navbar-brand" href="#">
                    <i class="bi bi-flower1"></i>
                    raiz<span>.</span>
                </a>
                <p class="mt-3">
                    Educação alimentar e conhecimento
                    para escolhas mais conscientes.
                </p>
            </div>

            <div class="col-md-6 text-md-end">
                <p>Educação Alimentar e Promoção da Saúde.</p>
                <small>Projeto Integrador • 2026</small>
            </div>

        </div>

        <hr>
        <p class="copyright text-center">
            © 2026 Raiz. Todos os direitos reservados.
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/main.js"></script>

</body>
</html>
