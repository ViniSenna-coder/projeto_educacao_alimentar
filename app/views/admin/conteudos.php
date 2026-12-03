
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gerenciar conteúdos | Raiz</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">
</head>

<body class="dashboard-page admin-page content-management-page">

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

<main class="dashboard-main content-management-main">

    <div class="container">

        <!-- CABEÇALHO -->
        <section class="management-heading">

            <div>
                <a href="admin.php" class="editor-back-link">
                    <i class="bi bi-arrow-left"></i>
                    Voltar ao painel
                </a>

                <span class="section-tag d-block mt-4">
                    <i class="bi bi-journal-text"></i>
                    CENTRAL DE PUBLICAÇÕES
                </span>

                <h1>Gerenciar conteúdos<span>.</span></h1>

                <p>
                    Organize, consulte e administre os materiais
                    publicados na plataforma.
                </p>
            </div>

            <a href="cadastrar-conteudo.php" class="btn btn-primary-custom">
                <i class="bi bi-plus-lg"></i>
                Novo conteúdo
            </a>

        </section>


        <!-- FILTROS -->
        <section class="management-filters">

            <div class="management-search">

                <i class="bi bi-search"></i>

                <input
                    type="search"
                    id="pesquisaConteudo"
                    placeholder="Pesquisar publicação pelo título...">

            </div>

            <select id="filtroTipo" class="form-select management-select">
                <option value="">Todos os tipos</option>
                <option value="educativo">Educativo</option>
                <option value="interativo">Interativo</option>
                <option value="novidade">Novidade</option>
            </select>

            <select id="filtroStatus" class="form-select management-select">
                <option value="">Todos os status</option>
                <option value="rascunho">Rascunho</option>
                <option value="publicado">Publicado</option>
            </select>

        </section>


        <!-- LISTAGEM -->
        <section class="management-panel">

            <div class="management-panel-heading">

                <div>
                    <h2>Suas publicações</h2>
                    <p>Gerencie os materiais da plataforma Raiz.</p>
                </div>

                <span class="management-count" id="quantidadeConteudos">
                    3 publicações
                </span>

            </div>


            <div class="table-responsive">

                <table class="table management-table">

                    <thead>
                        <tr>
                            <th>PUBLICAÇÃO</th>
                            <th>TIPO</th>
                            <th>CATEGORIA</th>
                            <th>STATUS</th>
                            <th>DATA</th>
                            <th class="text-end">AÇÕES</th>
                        </tr>
                    </thead>

                    <tbody id="listaConteudos">

                        <tr data-tipo="educativo" data-status="publicado">
                            <td>
                                <div class="management-content-name">
                                    <div class="management-content-icon">
                                        <i class="bi bi-book"></i>
                                    </div>

                                    <div>
                                        <strong>Alimentação saudável</strong>
                                        <small>Introdução à educação alimentar</small>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="management-type">Educativo</span>
                            </td>

                            <td>Alimentação</td>

                            <td>
                                <span class="management-status status-published">
                                    Publicado
                                </span>
                            </td>

                            <td>--/--/----</td>

                            <td>
                                <div class="management-actions">
                                    <a href="editar-conteudo.php?id=1"
                                       class="management-action edit"
                                       title="Editar">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <button type="button"
                                            class="management-action delete"
                                            title="Excluir"
                                            onclick="excluirDemonstracao(this)">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>


                        <tr data-tipo="interativo" data-status="rascunho">
                            <td>
                                <div class="management-content-name">
                                    <div class="management-content-icon">
                                        <i class="bi bi-controller"></i>
                                    </div>

                                    <div>
                                        <strong>Conhecendo os alimentos</strong>
                                        <small>Atividade de aprendizagem</small>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="management-type">Interativo</span>
                            </td>

                            <td>Alimentos</td>

                            <td>
                                <span class="management-status status-draft">
                                    Rascunho
                                </span>
                            </td>

                            <td>--/--/----</td>

                            <td>
                                <div class="management-actions">
                                    <a href="editar-conteudo.php?id=2"
                                       class="management-action edit"
                                       title="Editar">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <button type="button"
                                            class="management-action delete"
                                            title="Excluir"
                                            onclick="excluirDemonstracao(this)">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>


                        <tr data-tipo="novidade" data-status="publicado">
                            <td>
                                <div class="management-content-name">
                                    <div class="management-content-icon">
                                        <i class="bi bi-megaphone"></i>
                                    </div>

                                    <div>
                                        <strong>Bem-vindo ao Raiz!</strong>
                                        <small>Conheça as novidades da plataforma</small>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="management-type">Novidade</span>
                            </td>

                            <td>Geral</td>

                            <td>
                                <span class="management-status status-published">
                                    Publicado
                                </span>
                            </td>

                            <td>--/--/----</td>

                            <td>
                                <div class="management-actions">
                                    <a href="editar-conteudo.php?id=3"
                                       class="management-action edit"
                                       title="Editar">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <button type="button"
                                            class="management-action delete"
                                            title="Excluir"
                                            onclick="excluirDemonstracao(this)">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

            <div class="management-empty" id="mensagemVazia" hidden>
                <i class="bi bi-search"></i>
                <h3>Nenhuma publicação encontrada</h3>
                <p>Tente alterar os filtros ou a pesquisa.</p>
            </div>

        </section>

        <div class="management-demo-notice">
            <i class="bi bi-info-circle"></i>
            Esta listagem contém dados demonstrativos. A integração
            com o banco de dados será realizada na etapa de backend.
        </div>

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

// Pesquisa e filtros demonstrativos
const pesquisa = document.getElementById('pesquisaConteudo');
const filtroTipo = document.getElementById('filtroTipo');
const filtroStatus = document.getElementById('filtroStatus');

const linhas = document.querySelectorAll('#listaConteudos tr');
const mensagemVazia = document.getElementById('mensagemVazia');
const quantidade = document.getElementById('quantidadeConteudos');

function filtrarConteudos() {

    const termo = pesquisa.value.toLowerCase().trim();
    const tipo = filtroTipo.value;
    const status = filtroStatus.value;

    let encontrados = 0;

    linhas.forEach(function(linha) {

        const titulo = linha.querySelector(
            '.management-content-name strong'
        ).textContent.toLowerCase();

        const correspondeTitulo = titulo.includes(termo);
        const correspondeTipo = !tipo || linha.dataset.tipo === tipo;
        const correspondeStatus = !status || linha.dataset.status === status;

        const mostrar =
            correspondeTitulo &&
            correspondeTipo &&
            correspondeStatus;

        linha.hidden = !mostrar;

        if (mostrar) {
            encontrados++;
        }

    });

    quantidade.textContent = encontrados + ' publicação(ões)';
    mensagemVazia.hidden = encontrados !== 0;

}

pesquisa.addEventListener('input', filtrarConteudos);
filtroTipo.addEventListener('change', filtrarConteudos);
filtroStatus.addEventListener('change', filtrarConteudos);


// Exclusão apenas demonstrativa
function excluirDemonstracao(botao) {

    const confirmado = confirm(
        'Deseja remover esta publicação demonstrativa da tela?'
    );

    if (!confirmado) return;

    botao.closest('tr').remove();
    filtrarConteudos();

}

</script>

</body>
</html>