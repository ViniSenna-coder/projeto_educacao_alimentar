
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Classificação dos Alimentos | Raiz</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">
</head>

<body class="classification-page">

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
                    <a class="nav-link active" href="classificacao.php">Alimentos</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="index.php#conteudos">Educação</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="index.php#novidades">Novidades</a>
                </li>
            </ul>

            <div class="d-flex gap-2">
                <a href="login.php" class="btn btn-login">Entrar</a>
                <a href="cadastro.php" class="btn btn-primary-custom">Criar conta</a>
            </div>

        </div>
    </div>
</nav>

<!-- APRESENTAÇÃO -->
<section class="classification-hero">
    <div class="container">

        <div class="classification-intro">

            <span class="section-tag">
                <i class="bi bi-leaf"></i>
                CONHECENDO OS ALIMENTOS
            </span>

            <h1>
                Nem todo alimento
                passa pelo mesmo
                <span>caminho.</span>
            </h1>

            <p>
                Entender como os alimentos são produzidos e processados
                é um passo importante para fazer escolhas alimentares
                mais conscientes.
            </p>

            <a href="#categorias" class="btn btn-primary-custom btn-lg mt-3">
                Conhecer as categorias
                <i class="bi bi-arrow-down"></i>
            </a>

        </div>

        <div class="classification-decoration">
            <i class="bi bi-flower3"></i>
            <span>CONHECIMENTO QUE NUTRE</span>
        </div>

    </div>
</section>

<!-- INTRODUÇÃO -->
<section class="classification-explanation">
    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-5">
                <span class="section-tag">ENTENDA A CLASSIFICAÇÃO</span>

                <h2>
                    O processamento também faz parte da história do alimento.
                </h2>
            </div>

            <div class="col-lg-7">
                <p>
                    Os alimentos podem ser classificados de acordo com
                    a natureza e a extensão dos processos industriais
                    ou culinários aos quais são submetidos.
                </p>

                <p>
                    Essa classificação ajuda a compreender as diferenças
                    entre alimentos naturais, produtos processados e
                    formulações industriais.
                </p>

                <div class="classification-info">
                    <i class="bi bi-info-circle"></i>
                    <span>
                        Conheça as cinco categorias e entenda suas
                        principais características.
                    </span>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- CATEGORIAS -->
<section class="food-categories section-space" id="categorias">

    <div class="container">

        <div class="section-heading">
            <span class="section-tag">AS CINCO CATEGORIAS</span>

            <h2>
                Explore o universo dos
                <span>alimentos.</span>
            </h2>

            <p>
                Selecione uma categoria para conhecer suas características,
                exemplos e formas de processamento.
            </p>
        </div>

        <div class="row g-4">

            <!-- CATEGORIA 1 -->
            <div class="col-md-6 col-xl-4">
                <article class="category-card">

                    <div class="category-image">
                        <img
                            src="https://images.unsplash.com/photo-1540420773420-3366772f4999?w=800"
                            alt="Frutas e vegetais frescos">

                        <span class="category-badge">CATEGORIA 01</span>
                    </div>

                    <div class="category-content">

                        <span class="category-label">ORIGEM NATURAL</span>

                        <h3>In natura</h3>

                        <p>
                            Alimentos obtidos diretamente de plantas
                            ou animais e adquiridos para consumo sem
                            alterações após sua obtenção.
                        </p>

                        <div class="category-examples">
                            <strong>Exemplos:</strong>
                            <span>Frutas, verduras, ovos e leite.</span>
                        </div>

                        <a href="#" class="category-action">
                            Explorar categoria
                            <i class="bi bi-arrow-up-right"></i>
                        </a>

                    </div>
                </article>
            </div>

            <!-- CATEGORIA 2 -->
            <div class="col-md-6 col-xl-4">
                <article class="category-card">

                    <div class="category-image">
                        <img
                            src="https://images.unsplash.com/photo-1518843875459-f738682238a6?w=800"
                            alt="Vegetais e alimentos frescos preparados">

                        <span class="category-badge">CATEGORIA 02</span>
                    </div>

                    <div class="category-content">

                        <span class="category-label">PROCESSAMENTO MÍNIMO</span>

                        <h3>Minimamente processados</h3>

                        <p>
                            Alimentos in natura submetidos a processos
                            como limpeza, moagem, secagem, pasteurização
                            ou congelamento.
                        </p>

                        <div class="category-examples">
                            <strong>Exemplos:</strong>
                            <span>Arroz, feijão e leite pasteurizado.</span>
                        </div>

                        <a href="#" class="category-action">
                            Explorar categoria
                            <i class="bi bi-arrow-up-right"></i>
                        </a>

                    </div>
                </article>
            </div>

            <!-- CATEGORIA 3 -->
            <div class="col-md-6 col-xl-4">
                <article class="category-card">

                    <div class="category-image">
                        <img
                            src="https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?w=800"
                            alt="Óleo vegetal utilizado na culinária">

                        <span class="category-badge">CATEGORIA 03</span>
                    </div>

                    <div class="category-content">

                        <span class="category-label">USO CULINÁRIO</span>

                        <h3>Ingredientes culinários</h3>

                        <p>
                            Substâncias obtidas de alimentos ou da natureza,
                            utilizadas para temperar e preparar refeições.
                        </p>

                        <div class="category-examples">
                            <strong>Exemplos:</strong>
                            <span>Óleos, açúcar e sal.</span>
                        </div>

                        <a href="#" class="category-action">
                            Explorar categoria
                            <i class="bi bi-arrow-up-right"></i>
                        </a>

                    </div>
                </article>
            </div>

            <!-- CATEGORIA 4 -->
            <div class="col-md-6 col-xl-4">
                <article class="category-card">

                    <div class="category-image">
                        <img
                            src="https://images.unsplash.com/photo-1490645935967-10de6ba17061?w=800"
                            alt="Refeição com alimentos preparados">

                        <span class="category-badge">CATEGORIA 04</span>
                    </div>

                    <div class="category-content">

                        <span class="category-label">PROCESSAMENTO</span>

                        <h3>Processados</h3>

                        <p>
                            Alimentos produzidos com a adição de sal,
                            açúcar ou outros ingredientes culinários
                            a alimentos in natura.
                        </p>

                        <div class="category-examples">
                            <strong>Exemplos:</strong>
                            <span>Conservas, queijos e pães tradicionais.</span>
                        </div>

                        <a href="#" class="category-action">
                            Explorar categoria
                            <i class="bi bi-arrow-up-right"></i>
                        </a>

                    </div>
                </article>
            </div>

            <!-- CATEGORIA 5 -->
            <div class="col-md-6 col-xl-4">
                <article class="category-card category-ultra">

                    <div class="category-image">
                        <img
                            src="https://images.unsplash.com/photo-1585238342024-78d387f4a707?w=800"
                            alt="Produtos alimentícios industrializados">

                        <span class="category-badge">CATEGORIA 05</span>
                    </div>

                    <div class="category-content">

                        <span class="category-label">FORMULAÇÕES INDUSTRIAIS</span>

                        <h3>Ultraprocessados</h3>

                        <p>
                            Formulações industriais geralmente elaboradas
                            com diversos ingredientes e aditivos,
                            incluindo substâncias pouco utilizadas
                            em preparações culinárias.
                        </p>

                        <div class="category-examples">
                            <strong>Exemplos:</strong>
                            <span>Refrigerantes, salgadinhos e biscoitos recheados.</span>
                        </div>

                        <a href="#" class="category-action">
                            Explorar categoria
                            <i class="bi bi-arrow-up-right"></i>
                        </a>

                    </div>
                </article>
            </div>

        </div>

    </div>
</section>

<!-- ENCERRAMENTO -->
<section class="classification-bottom">
    <div class="container">

        <div class="classification-bottom-content">

            <i class="bi bi-flower1"></i>

            <h2>
                Conhecer os alimentos é
                <span>transformar escolhas.</span>
            </h2>

            <p>
                Continue explorando nossos conteúdos e descubra
                novas informações sobre educação alimentar.
            </p>

            <a href="index.php#conteudos" class="btn btn-primary-custom">
                Explorar conteúdos
                <i class="bi bi-arrow-up-right"></i>
            </a>

        </div>

    </div>
</section>

<!-- RODAPÉ -->
<footer class="footer">
    <div class="container">

        <div class="row gy-4">

            <div class="col-md-6">
                <a class="navbar-brand" href="index.php">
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
