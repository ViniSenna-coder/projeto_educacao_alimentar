
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editar conteúdo | Raiz</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">
</head>

<body class="dashboard-page admin-page content-editor-page">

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
                    <a class="nav-link active" href="conteudos.php">Publicações</a>
                </li>

            </ul>

            <a href="logout.php" class="btn btn-login">
                Sair <i class="bi bi-box-arrow-right"></i>
            </a>

        </div>

    </div>

</nav>


<main class="dashboard-main content-editor-main">

    <div class="container">

        <!-- CABEÇALHO -->

        <section class="editor-heading">

            <div>

                <a href="conteudos.php" class="editor-back-link">
                    <i class="bi bi-arrow-left"></i>
                    Voltar às publicações
                </a>

                <span class="section-tag d-block mt-4">
                    <i class="bi bi-pencil-square"></i>
                    GERENCIAMENTO DE PUBLICAÇÕES
                </span>

                <h1>Editar conteúdo<span>.</span></h1>

                <p>
                    Atualize as informações e mantenha seus conteúdos sempre organizados.
                </p>

            </div>

            <div class="editor-heading-icon">
                <i class="bi bi-file-earmark-ruled"></i>
            </div>

        </section>


        <form id="formEditarConteudo">

            <div class="row g-4">

                <!-- COLUNA PRINCIPAL -->

                <div class="col-lg-8">

                    <section class="editor-panel">

                        <div class="editor-panel-heading">

                            <div class="editor-panel-icon">
                                <i class="bi bi-file-earmark-text"></i>
                            </div>

                            <div>
                                <h2>Informações da publicação</h2>
                                <p>Edite os dados principais do conteúdo.</p>
                            </div>

                        </div>


                        <div class="editor-form-group">

                            <label for="tipo_conteudo">
                                Tipo de publicação <span>*</span>
                            </label>

                            <select class="form-select editor-control"
                                id="tipo_conteudo" required>

                                <option value="educativo">Conteúdo educativo</option>
                                <option value="interativo">Conteúdo interativo</option>
                                <option value="novidade">Novidade</option>

                            </select>

                        </div>


                        <div class="editor-form-group">

                            <label for="titulo">
                                Título da publicação <span>*</span>
                            </label>

                            <input
                                type="text"
                                class="form-control editor-control"
                                id="titulo"
                                maxlength="150"
                                value="Alimentação saudável"
                                required>

                        </div>


                        <div class="editor-form-group">

                            <label for="resumo">
                                Resumo da publicação <span>*</span>
                            </label>

                            <textarea
                                class="form-control editor-control"
                                id="resumo"
                                rows="3"
                                maxlength="300"
                                required>Conheça a importância de manter uma alimentação equilibrada e seus benefícios para a saúde.</textarea>

                            <div class="editor-character-counter">
                                <span id="contadorResumo">0</span>/300 caracteres
                            </div>

                        </div>

                    </section>


                    <!-- CORPO DO CONTEÚDO -->

                    <section class="editor-panel">

                        <div class="editor-panel-heading">

                            <div class="editor-panel-icon">
                                <i class="bi bi-card-text"></i>
                            </div>

                            <div>
                                <h2>Corpo da publicação</h2>
                                <p>Atualize o material apresentado aos usuários.</p>
                            </div>

                        </div>


                        <div class="editor-form-group">

                            <label for="conteudo">
                                Texto completo <span>*</span>
                            </label>

                            <textarea
                                class="form-control editor-control editor-content-textarea"
                                id="conteudo"
                                rows="12"
                                required>Uma alimentação saudável é fundamental para o bom funcionamento do organismo.

Ela envolve o consumo equilibrado de diferentes grupos alimentares, incluindo frutas, verduras, legumes, cereais e proteínas.

Manter hábitos alimentares saudáveis contribui para o bem-estar e para uma melhor qualidade de vida.</textarea>

                        </div>

                    </section>


                    <!-- CATEGORIA -->

                    <section class="editor-panel">

                        <div class="editor-panel-heading">

                            <div class="editor-panel-icon">
                                <i class="bi bi-tags"></i>
                            </div>

                            <div>
                                <h2>Classificação</h2>
                                <p>Organize o conteúdo em uma categoria.</p>
                            </div>

                        </div>


                        <div class="editor-form-group">

                            <label for="categoria_id">
                                Categoria alimentar
                            </label>

                            <select class="form-select editor-control" id="categoria_id">

                                <option value="">Selecione uma categoria</option>
                                <option value="1">Frutas</option>
                                <option value="2">Verduras e legumes</option>
                                <option value="3">Cereais</option>
                                <option value="4">Proteínas</option>

                            </select>

                            <small>
                                As categorias de demonstração serão substituídas
                                pelas categorias cadastradas no banco de dados.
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
                                <p>Imagem atual da publicação.</p>
                            </div>

                        </div>


                        <div class="editor-image-preview" id="previewImagem">

                            <div class="editor-image-placeholder">

                                <i class="bi bi-image"></i>

                                <strong>Nenhuma imagem cadastrada</strong>

                                <span>Selecione uma nova imagem para substituir.</span>

                            </div>

                        </div>


                        <label for="imagem" class="editor-upload-button">

                            <i class="bi bi-upload"></i>
                            Substituir imagem

                        </label>


                        <input
                            type="file"
                            id="imagem"
                            class="d-none"
                            accept="image/png,image/jpeg,image/webp">

                        <small class="editor-upload-info">
                            JPG, PNG ou WEBP.
                        </small>

                    </section>


                    <!-- STATUS -->

                    <section class="editor-panel editor-side-panel">

                        <div class="editor-panel-heading">

                            <div class="editor-panel-icon">
                                <i class="bi bi-gear"></i>
                            </div>

                            <div>
                                <h2>Publicação</h2>
                                <p>Controle a disponibilidade.</p>
                            </div>

                        </div>


                        <div class="editor-form-group">

                            <label for="status">
                                Status atual
                            </label>

                            <select class="form-select editor-control" id="status">

                                <option value="rascunho">Rascunho</option>
                                <option value="publicado" selected>Publicado</option>

                            </select>

                        </div>


                        <div class="editor-status-info">

                            <i class="bi bi-info-circle"></i>

                            <p>
                                As alterações realizadas serão aplicadas
                                à publicação após a integração com o backend.
                            </p>

                        </div>

                    </section>


                    <!-- IDENTIFICAÇÃO -->

                    <section class="editor-panel editor-side-panel">

                        <div class="editor-panel-heading">

                            <div class="editor-panel-icon">
                                <i class="bi bi-info-square"></i>
                            </div>

                            <div>
                                <h2>Identificação</h2>
                                <p>Informações demonstrativas.</p>
                            </div>

                        </div>

                        <div class="editor-info-item">
                            <span>ID da publicação</span>
                            <strong id="identificadorConteudo">1</strong>
                        </div>

                        <div class="editor-info-item">
                            <span>Última atualização</span>
                            <strong>Não disponível</strong>
                        </div>

                    </section>

                </div>

            </div>


            <!-- BOTÕES -->

            <div class="editor-actions">

                <a href="conteudos.php" class="btn editor-cancel-button">
                    Cancelar
                </a>

                <button type="reset" class="btn editor-reset-button">
                    <i class="bi bi-arrow-counterclockwise"></i>
                    Restaurar exemplo
                </button>

                <button type="submit" class="btn btn-primary-custom editor-submit-button">
                    <i class="bi bi-check-circle"></i>
                    Salvar alterações
                </button>

            </div>

        </form>

    </div>

</main>


<footer class="raiz-footer">

    <div class="container text-center">

        <p class="footer-copy mb-0">
            &copy; <?php echo date('Y'); ?> Raiz.
            Todos os direitos reservados.
        </p>

    </div>

</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="js/main.js"></script>


<script>

// Identificação demonstrativa
const parametros = new URLSearchParams(window.location.search);
const id = parametros.get('id') || '1';

document.getElementById('identificadorConteudo').textContent = id;


// Contador de caracteres
const resumo = document.getElementById('resumo');
const contador = document.getElementById('contadorResumo');

function atualizarContador() {
    contador.textContent = resumo.value.length;
}

resumo.addEventListener('input', atualizarContador);
atualizarContador();


// Pré-visualização da imagem
const campoImagem = document.getElementById('imagem');
const previewImagem = document.getElementById('previewImagem');

campoImagem.addEventListener('change', function() {

    const arquivo = this.files[0];

    if (!arquivo) return;

    const formatos = [
        'image/jpeg',
        'image/png',
        'image/webp'
    ];

    if (!formatos.includes(arquivo.type)) {
        alert('Selecione uma imagem JPG, PNG ou WEBP.');
        this.value = '';
        return;
    }

    const leitor = new FileReader();

    leitor.onload = function(evento) {

        previewImagem.innerHTML = `
            <img src="${evento.target.result}" alt="Nova imagem selecionada">
        `;

    };

    leitor.readAsDataURL(arquivo);

});


// Aviso demonstrativo de salvamento
document.getElementById('formEditarConteudo').addEventListener('submit', function(evento) {

    evento.preventDefault();

    alert(
        'A interface está funcionando! O salvamento definitivo será implementado na etapa de backend.'
    );

});

</script>

</body>
</html>