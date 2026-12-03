
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cadastrar conteúdo | Raiz</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Fontes -->
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS principal -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="dashboard-page admin-page content-editor-page">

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
                    <a class="nav-link" href="index.php">Site</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="admin.php">Painel</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active" href="cadastrar-conteudo.php">
                        Publicações
                    </a>
                </li>
            </ul>

            <a href="logout.php" class="btn btn-login">
                Sair <i class="bi bi-box-arrow-right"></i>
            </a>

        </div>
    </div>
</nav>


<!-- CONTEÚDO PRINCIPAL -->
<main class="dashboard-main content-editor-main">

    <div class="container">

        <!-- CABEÇALHO DA PÁGINA -->
        <section class="editor-heading">

            <div>
                <a href="admin.php" class="editor-back-link">
                    <i class="bi bi-arrow-left"></i>
                    Voltar ao painel
                </a>

                <span class="section-tag d-block mt-4">
                    <i class="bi bi-pencil-square"></i>
                    GERENCIAMENTO DE PUBLICAÇÕES
                </span>

                <h1>Cadastrar conteúdo<span>.</span></h1>

                <p>
                    Compartilhe conhecimentos e informações
                    importantes com a comunidade Raiz.
                </p>
            </div>

            <div class="editor-heading-icon">
                <i class="bi bi-journal-plus"></i>
            </div>

        </section>


        <!-- FORMULÁRIO -->
        <form method="POST"
              action=""
              enctype="multipart/form-data"
              id="formConteudo">

            <div class="row g-4">

                <!-- COLUNA PRINCIPAL -->
                <div class="col-lg-8">

                    <!-- IDENTIFICAÇÃO -->
                    <section class="editor-panel">

                        <div class="editor-panel-heading">

                            <div class="editor-panel-icon">
                                <i class="bi bi-file-earmark-text"></i>
                            </div>

                            <div>
                                <h2>Informações da publicação</h2>
                                <p>Identifique e organize seu conteúdo.</p>
                            </div>

                        </div>

                        <div class="editor-form-group">

                            <label for="tipo_conteudo">
                                Tipo de publicação
                                <span>*</span>
                            </label>

                            <select
                                class="form-select editor-control"
                                id="tipo_conteudo"
                                name="tipo_conteudo"
                                required>

                                <option value="" selected disabled>
                                    Selecione o tipo de publicação
                                </option>

                                <option value="educativo">
                                    Conteúdo educativo
                                </option>

                                <option value="interativo">
                                    Conteúdo interativo
                                </option>

                                <option value="novidade">
                                    Novidade
                                </option>

                            </select>

                            <small>
                                Escolha o formato da publicação que será criada.
                            </small>

                        </div>

                        <div class="editor-form-group">

                            <label for="titulo">
                                Título da publicação
                                <span>*</span>
                            </label>

                            <input
                                type="text"
                                class="form-control editor-control"
                                id="titulo"
                                name="titulo"
                                placeholder="Ex.: A importância de uma alimentação equilibrada"
                                maxlength="150"
                                required>

                        </div>

                        <div class="editor-form-group">

                            <label for="resumo">
                                Resumo da publicação
                                <span>*</span>
                            </label>

                            <textarea
                                class="form-control editor-control"
                                id="resumo"
                                name="resumo"
                                rows="3"
                                maxlength="300"
                                placeholder="Apresente brevemente o assunto que será abordado..."
                                required></textarea>

                            <div class="editor-character-counter">
                                <span id="contadorResumo">0</span>/300 caracteres
                            </div>

                        </div>

                    </section>


                    <!-- CONTEÚDO -->
                    <section class="editor-panel">

                        <div class="editor-panel-heading">

                            <div class="editor-panel-icon">
                                <i class="bi bi-card-text"></i>
                            </div>

                            <div>
                                <h2>Corpo da publicação</h2>
                                <p>Desenvolva o material que será apresentado.</p>
                            </div>

                        </div>

                        <div class="editor-form-group">

                            <label for="conteudo">
                                Texto completo
                                <span>*</span>
                            </label>

                            <textarea
                                class="form-control editor-control editor-content-textarea"
                                id="conteudo"
                                name="conteudo"
                                rows="12"
                                placeholder="Escreva aqui o conteúdo completo da publicação..."
                                required></textarea>

                            <small>
                                Organize as informações de maneira clara,
                                educativa e acessível.
                            </small>

                        </div>

                    </section>


                    <!-- CATEGORIA -->
                    <section class="editor-panel">

                        <div class="editor-panel-heading">

                            <div class="editor-panel-icon">
                                <i class="bi bi-tags"></i>
                            </div>

                            <div>
                                <h2>Classificação do conteúdo</h2>
                                <p>Organize a publicação de acordo com sua categoria.</p>
                            </div>

                        </div>

                        <div class="editor-form-group">

                            <label for="categoria_id">
                                Categoria alimentar
                            </label>

                            <select
                                class="form-select editor-control"
                                id="categoria_id"
                                name="categoria_id">

                                <option value="" selected>
                                    Selecione uma categoria
                                </option>

                            </select>

                            <small>
                                As categorias serão carregadas do banco de dados
                                quando implementarmos a integração.
                            </small>

                        </div>

                    </section>

                </div>


                <!-- COLUNA LATERAL -->
                <div class="col-lg-4">

                    <!-- IMAGEM -->
                    <section class="editor-panel editor-side-panel">

                        <div class="editor-panel-heading">

                            <div class="editor-panel-icon">
                                <i class="bi bi-image"></i>
                            </div>

                            <div>
                                <h2>Imagem de capa</h2>
                                <p>Identidade visual da publicação.</p>
                            </div>

                        </div>

                        <div class="editor-image-preview" id="previewImagem">

                            <div class="editor-image-placeholder">
                                <i class="bi bi-cloud-arrow-up"></i>

                                <strong>Adicione uma imagem</strong>

                                <span>
                                    Selecione uma imagem do seu computador.
                                </span>
                            </div>

                        </div>

                        <label for="imagem" class="editor-upload-button">
                            <i class="bi bi-upload"></i>
                            Escolher imagem
                        </label>

                        <input
                            type="file"
                            id="imagem"
                            name="imagem"
                            class="d-none"
                            accept="image/png,image/jpeg,image/webp">

                        <small class="editor-upload-info">
                            Formatos aceitos: JPG, PNG e WEBP.
                        </small>

                    </section>


                    <!-- PUBLICAÇÃO -->
                    <section class="editor-panel editor-side-panel">

                        <div class="editor-panel-heading">

                            <div class="editor-panel-icon">
                                <i class="bi bi-gear"></i>
                            </div>

                            <div>
                                <h2>Configurações</h2>
                                <p>Defina a situação da publicação.</p>
                            </div>

                        </div>

                        <div class="editor-form-group">

                            <label for="status">
                                Status da publicação
                                <span>*</span>
                            </label>

                            <select
                                class="form-select editor-control"
                                id="status"
                                name="status"
                                required>

                                <option value="rascunho">
                                    Salvar como rascunho
                                </option>

                                <option value="publicado">
                                    Publicar conteúdo
                                </option>

                            </select>

                        </div>

                        <div class="editor-status-info">
                            <i class="bi bi-info-circle"></i>

                            <p>
                                Rascunhos ficam reservados para edição.
                                Publicações disponibilizadas poderão ser
                                visualizadas pelos usuários após a integração.
                            </p>
                        </div>

                    </section>


                    <!-- ORIENTAÇÕES -->
                    <section class="editor-tip">

                        <div class="editor-tip-icon">
                            <i class="bi bi-lightbulb"></i>
                        </div>

                        <div>
                            <strong>Dica para publicar</strong>

                            <p>
                                Utilize informações claras, títulos objetivos
                                e materiais confiáveis para contribuir com
                                a educação alimentar.
                            </p>
                        </div>

                    </section>

                </div>

            </div>


            <!-- BOTÕES -->
            <div class="editor-actions">

                <a href="admin.php" class="btn editor-cancel-button">
                    Cancelar
                </a>

                <button
                    type="reset"
                    class="btn editor-reset-button">

                    <i class="bi bi-arrow-counterclockwise"></i>
                    Limpar formulário

                </button>

                <button
                    type="submit"
                    class="btn btn-primary-custom editor-submit-button">

                    <i class="bi bi-check-circle"></i>
                    Salvar publicação

                </button>

            </div>

        </form>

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


<!-- BOOTSTRAP -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- JAVASCRIPT PRINCIPAL -->
<script src="js/main.js"></script>

<!-- FUNCIONALIDADES VISUAIS DO FORMULÁRIO -->
<script>

// Contador de caracteres do resumo
const campoResumo = document.getElementById('resumo');
const contadorResumo = document.getElementById('contadorResumo');

campoResumo.addEventListener('input', function () {
    contadorResumo.textContent = this.value.length;
});


// Pré-visualização da imagem
const campoImagem = document.getElementById('imagem');
const previewImagem = document.getElementById('previewImagem');

campoImagem.addEventListener('change', function () {

    const arquivo = this.files[0];

    if (!arquivo) {
        previewImagem.innerHTML = `
            <div class="editor-image-placeholder">
                <i class="bi bi-cloud-arrow-up"></i>
                <strong>Adicione uma imagem</strong>
                <span>Selecione uma imagem do seu computador.</span>
            </div>
        `;
        return;
    }

    const formatosPermitidos = [
        'image/jpeg',
        'image/png',
        'image/webp'
    ];

    if (!formatosPermitidos.includes(arquivo.type)) {
        alert('Selecione uma imagem JPG, PNG ou WEBP.');
        this.value = '';
        return;
    }

    const leitor = new FileReader();

    leitor.onload = function (evento) {

        previewImagem.innerHTML = `
            <img src="${evento.target.result}" alt="Pré-visualização da imagem">
        `;

    };

    leitor.readAsDataURL(arquivo);

});


// Confirmação visual antes de limpar
document.getElementById('formConteudo').addEventListener('reset', function () {

    setTimeout(function () {

        contadorResumo.textContent = '0';

        previewImagem.innerHTML = `
            <div class="editor-image-placeholder">
                <i class="bi bi-cloud-arrow-up"></i>
                <strong>Adicione uma imagem</strong>
                <span>Selecione uma imagem do seu computador.</span>
            </div>
        `;

    }, 0);

});

</script>

</body>
</html>