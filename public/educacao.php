
<?php

require_once dirname(__DIR__) . '/app/models/Conteudo.php';

$modelConteudo = new Conteudo();

$conteudosEducativos = $modelConteudo->listarPorTipo('educativo');

?>


<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Educação Alimentar | Raiz</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Fontes -->
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS principal do projeto -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="education-page">

    <!-- NAVEGAÇÃO -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">

            <a class="navbar-brand" href="index.php">
                <i class="bi bi-flower1"></i>
                raiz<span>.</span>
            </a>

            <button
                class="navbar-toggler"
                type="button"
                aria-label="Abrir menu de navegação"
                data-bs-toggle="collapse"
                data-bs-target="#menu"
                aria-controls="menu"
                aria-expanded="false">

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
                        <a class="nav-link active" href="educacao.php">Educação</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="novidade.php">Novidades</a>
                    </li>

                </ul>

                <div class="d-flex gap-2">

                    <a href="login.php" class="btn btn-login">
                        Entrar
                    </a>

                    <a href="cadastro.php" class="btn btn-primary-custom">
                        Criar conta
                    </a>

                </div>

            </div>
        </div>
    </nav>


    <!-- HERO -->
    <section class="edu-hero">

        <div class="container">

            <div class="row align-items-center g-5">

                <div class="col-lg-7">

                    <span class="section-tag">
                        <i class="bi bi-book-half"></i>
                        CONHECIMENTO E QUALIDADE DE VIDA
                    </span>

                    <h1>
                        Informação que
                        transforma a maneira
                        de <span>viver.</span>
                    </h1>

                    <p>
                        Explore conhecimentos sobre alimentação,
                        nutrição e saúde. Descubra como pequenas
                        escolhas podem contribuir para uma vida
                        mais consciente e saudável.
                    </p>

                    <a href="#areas-educativas" class="btn btn-primary-custom btn-lg mt-3">
                        Explorar conhecimentos
                        <i class="bi bi-arrow-down"></i>
                    </a>

                </div>


                <div class="col-lg-5">

                    <div class="edu-hero-image">

                        <img
                            src="https://images.unsplash.com/photo-1490645935967-10de6ba17061?w=1200&q=85"
                            alt="Refeição saudável com alimentos naturais"
                            fetchpriority="high">

                        <div class="edu-image-label">

                            <i class="bi bi-leaf"></i>

                            <span>Aprender também é cuidar.</span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- ÁREAS EDUCATIVAS -->
    <section class="edu-areas section-space" id="areas-educativas">

        <div class="container">

            <div class="section-heading">

                <span class="section-tag">
                    EXPLORE NOSSOS CONTEÚDOS
                </span>

                <h2>
                    Conhecimento para
                    <span>cada aspecto da sua saúde.</span>
                </h2>

                <p>
                    Selecione uma área e descubra informações
                    educativas organizadas para facilitar seu aprendizado.
                </p>

            </div>


            <div class="row g-4">

                <!-- ALIMENTAÇÃO SAUDÁVEL -->
                <div class="col-md-6">

                    <article class="edu-card">

                        <div class="edu-card-image">

                            <img
                                src="https://images.unsplash.com/photo-1540420773420-3366772f4999?w=900"
                                alt="Frutas e vegetais"
                                loading="lazy">

                            <span class="edu-card-number">01</span>

                        </div>

                        <div class="edu-card-content">

                            <span class="category-label">
                                ALIMENTAÇÃO
                            </span>

                            <h3>Alimentação saudável</h3>

                            <p>
                                Entenda a importância de uma alimentação
                                equilibrada, conheça os grupos alimentares
                                e descubra como fazer escolhas conscientes.
                            </p>

                            <a href="conteudos.php?tema=alimentacao" class="edu-card-link">

                                Explorar conhecimentos

                                <i class="bi bi-arrow-up-right"></i>

                            </a>

                        </div>

                    </article>

                </div>


                <!-- SAÚDE E NUTRIÇÃO -->
                <div class="col-md-6">

                    <article class="edu-card">

                        <div class="edu-card-image">

                            <img
                                src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=900"
                                alt="Prato colorido com vegetais e alimentos nutritivos"
                                loading="lazy">

                            <span class="edu-card-number">02</span>

                        </div>

                        <div class="edu-card-content">

                            <span class="category-label">
                                SAÚDE
                            </span>

                            <h3>Saúde e nutrição</h3>

                            <p>
                                Conheça os nutrientes, suas funções no
                                organismo e a relação entre alimentação
                                e bem-estar.
                            </p>

                            <a href="conteudos.php?tema=nutricao" class="edu-card-link">

                                Explorar conhecimentos

                                <i class="bi bi-arrow-up-right"></i>

                            </a>

                        </div>

                    </article>

                </div>


                <!-- PREVENÇÃO DE DOENÇAS -->
                <div class="col-md-6">

                    <article class="edu-card">

                        <div class="edu-card-image">

                            <img
                                src="https://images.unsplash.com/photo-1505751172876-fa1923c5c528?w=900"
                                alt="Cuidados com a saúde"
                                loading="lazy">

                            <span class="edu-card-number">03</span>

                        </div>

                        <div class="edu-card-content">

                            <span class="category-label">
                                PREVENÇÃO
                            </span>

                            <h3>Prevenção de doenças</h3>

                            <p>
                                Aprenda sobre a relação entre hábitos
                                alimentares, qualidade de vida e prevenção
                                de problemas de saúde.
                            </p>

                            <a href="conteudos.php?tema=prevencao" class="edu-card-link">

                                Explorar conhecimentos

                                <i class="bi bi-arrow-up-right"></i>

                            </a>

                        </div>

                    </article>

                </div>


                <!-- HÁBITOS SAUDÁVEIS -->
                <div class="col-md-6">

                    <article class="edu-card">

                        <div class="edu-card-image">

                            <img
                                src="https://images.unsplash.com/photo-1498837167922-ddd27525d352?w=900"
                                alt="Preparação de alimentos saudáveis"
                                loading="lazy">

                            <span class="edu-card-number">04</span>

                        </div>

                        <div class="edu-card-content">

                            <span class="category-label">
                                QUALIDADE DE VIDA
                            </span>

                            <h3>Hábitos saudáveis</h3>

                            <p>
                                Descubra práticas que podem contribuir
                                para uma rotina equilibrada, envolvendo
                                alimentação, hidratação e autocuidado.
                            </p>

                            <a href="conteudos.php?tema=habitos" class="edu-card-link">

                                Explorar conhecimentos

                                <i class="bi bi-arrow-up-right"></i>

                            </a>

                        </div>

                    </article>

                </div>

            </div>

        </div>

    </section>


<!-- CONTEÚDOS CADASTRADOS NO BANCO -->
<section class="edu-dynamic-content section-space">

    <div class="container">

        <div class="section-heading">

            <span class="section-tag">
                <i class="bi bi-journal-text"></i>
                CONTEÚDOS PUBLICADOS
            </span>

            <h2>
                Aprenda com nossos
                <span>conteúdos educativos.</span>
            </h2>

            <p>
                Confira os materiais publicados pela equipe Raiz.
            </p>

        </div>

        <div class="row g-4">

            <?php if (!empty($conteudosEducativos)): ?>

                <?php foreach ($conteudosEducativos as $conteudo): ?>

                    <div class="col-md-6 col-lg-4">

                       <article class="edu-card h-100">

    <?php if (!empty($conteudo['imagem'])): ?>

        <div class="edu-card-image">

            <img
                src="<?= htmlspecialchars(
                    $conteudo['imagem'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>"
                alt="<?= htmlspecialchars(
                    $conteudo['titulo'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>"
                loading="lazy">

        </div>

    <?php endif; ?>

                            <div class="edu-card-content">

                                <span class="category-label">
                                    CONTEÚDO EDUCATIVO
                                </span>

                                <h3>
                                    <?= htmlspecialchars(
                                        $conteudo['titulo'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </h3>

                                <p>
                                    <?= htmlspecialchars(
                                        $conteudo['descricao'] ?? '',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </p>

                                <div class="mt-3">

                                    <small class="text-secondary">
                                        Publicado em:
                                        <?= date(
                                            'd/m/Y',
                                            strtotime($conteudo['data_publicacao'])
                                        ) ?>
                                    </small>

                                </div>

                                <details class="mt-3">

                                    <summary class="edu-card-link">
                                        Ler conteúdo
                                        <i class="bi bi-arrow-up-right"></i>
                                    </summary>

                                    <div class="mt-3">

                                        <p>
                                            <?= nl2br(htmlspecialchars(
                                                $conteudo['texto'],
                                                ENT_QUOTES,
                                                'UTF-8'
                                            )) ?>
                                        </p>

                                    </div>

                                </details>

                            </div>

                        </article>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="col-12">

                    <div class="text-center p-5">

                        <i class="bi bi-journal-x fs-1"></i>

                        <h3 class="mt-3">
                            Nenhum conteúdo publicado ainda.
                        </h3>

                        <p>
                            Em breve teremos novos materiais educativos
                            disponíveis para você!
                        </p>

                    </div>

                </div>

            <?php endif; ?>

        </div>

    </div>

</section>

    <!-- DICAS E ORIENTAÇÕES -->
    <section class="edu-tips section-space">

        <div class="container">

            <div class="row align-items-center g-5">

                <div class="col-lg-5">

                    <span class="section-tag">
                        <i class="bi bi-lightbulb"></i>
                        APRENDIZADO NO DIA A DIA
                    </span>

                    <h2>
                        Pequenas atitudes,
                        grandes mudanças.
                    </h2>

                    <p>
                        A educação alimentar também acontece nas
                        escolhas realizadas diariamente. Conhecimento
                        e informação ajudam a desenvolver hábitos
                        mais conscientes.
                    </p>

                    <a href="dicas.php" class="btn btn-primary-custom mt-3">

                        Ver dicas e orientações

                        <i class="bi bi-arrow-up-right"></i>

                    </a>

                </div>


                <div class="col-lg-7">

                    <!-- DICA 1 -->
                    <div class="tip-item">

                        <div class="tip-icon">
                            <i class="bi bi-droplet"></i>
                        </div>

                        <div>

                            <h4>Hidratação</h4>

                            <p>
                                Conheça a importância da água para
                                o funcionamento do organismo.
                            </p>

                        </div>

                    </div>


                    <!-- DICA 2 -->
                    <div class="tip-item">

                        <div class="tip-icon">
                            <i class="bi bi-basket2"></i>
                        </div>

                        <div>

                            <h4>Escolhas alimentares</h4>

                            <p>
                                Aprenda a identificar diferentes
                                tipos de alimentos e suas características.
                            </p>

                        </div>

                    </div>


                    <!-- DICA 3 -->
                    <div class="tip-item">

                        <div class="tip-icon">
                            <i class="bi bi-clock-history"></i>
                        </div>

                        <div>

                            <h4>Rotina equilibrada</h4>

                            <p>
                                Entenda como a organização da rotina
                                pode contribuir para hábitos saudáveis.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- CONTEÚDOS INTERATIVOS -->
    <section class="edu-interactive">

        <div class="container">

            <div class="interactive-content">

                <div>

                    <span class="section-tag">
                        APRENDA NA PRÁTICA
                    </span>

                    <h2>
                        Aprender pode ser
                        <span>interativo.</span>
                    </h2>

                    <p>
                        Explore atividades educativas e coloque
                        seus conhecimentos em prática.
                    </p>

                    <a href="interativos.php" class="btn btn-primary-custom">

                        Conhecer atividades

                        <i class="bi bi-arrow-up-right"></i>

                    </a>

                </div>


                <div class="interactive-icon">

                    <i class="bi bi-mortarboard"></i>

                    <i class="bi bi-stars"></i>

                </div>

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

                    <p>
                        Educação Alimentar e Promoção da Saúde.
                    </p>

                    <small>
                        Projeto Integrador • 2026
                    </small>

                </div>

            </div>

            <hr>

            <p class="copyright text-center">
                © 2026 Raiz. Todos os direitos reservados.
            </p>

        </div>

    </footer>


    <!-- JAVASCRIPT BOOTSTRAP -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- JAVASCRIPT DO PROJETO -->
    <script src="js/main.js"></script>

</body>
</html>
