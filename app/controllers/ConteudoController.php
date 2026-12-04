
<?php

require_once __DIR__ . '/../models/Conteudo.php';

class ConteudoController
{
    private Conteudo $conteudo;

    public function __construct()
    {
        $this->conteudo = new Conteudo();
    }

    // BUSCAR CONTEUDO PARA EDICAO
    public function editar(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id || $id <= 0) {
            header('Location: conteudos.php?erro=id_invalido');
            exit;
        }

        $conteudo = $this->conteudo->buscarPorId($id);

        if (!$conteudo) {
            header('Location: conteudos.php?erro=nao_encontrado');
            exit;
        }

        require dirname(__DIR__) . '/views/admin/editar-conteudo.php';
    }

    // ATUALIZAR CONTEUDO
    public function atualizar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: conteudos.php');
            exit;
        }

        $id = filter_input(INPUT_POST, 'id_conteudo', FILTER_VALIDATE_INT);

        if (!$id || $id <= 0) {
            header('Location: conteudos.php?erro=id_invalido');
            exit;
        }

        $conteudoAtual = $this->conteudo->buscarPorId($id);

        if (!$conteudoAtual) {
            header('Location: conteudos.php?erro=nao_encontrado');
            exit;
        }

        $titulo = trim($_POST['titulo'] ?? '');
        $texto = trim($_POST['texto'] ?? '');
        $descricao = trim($_POST['descricao'] ?? '');
        $tipo = $_POST['tipo'] ?? '';
        $status = $_POST['status'] ?? '';

        $tiposPermitidos = ['educativo', 'interativo', 'novidade'];
        $statusPermitidos = ['publicado', 'rascunho'];

        if (
            $titulo === '' ||
            $texto === '' ||
            !in_array($tipo, $tiposPermitidos, true) ||
            !in_array($status, $statusPermitidos, true)
        ) {
            header("Location: editar-conteudo.php?id={$id}&erro=dados");
            exit;
        }

        $imagem = null;
        $novaImagem = null;

        if (
            isset($_FILES['imagem']) &&
            $_FILES['imagem']['error'] !== UPLOAD_ERR_NO_FILE
        ) {
            $arquivo = $_FILES['imagem'];

            if ($arquivo['error'] !== UPLOAD_ERR_OK) {
                header("Location: editar-conteudo.php?id={$id}&erro=imagem");
                exit;
            }

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($arquivo['tmp_name']);

            $extensoes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if (!isset($extensoes[$mime])) {
                header("Location: editar-conteudo.php?id={$id}&erro=imagem");
                exit;
            }

            $pasta = dirname(__DIR__, 2) . '/public/uploads/conteudos/';

            if (!is_dir($pasta)) {
                mkdir($pasta, 0755, true);
            }

            $nomeArquivo = bin2hex(random_bytes(16))
                . '.' . $extensoes[$mime];

            if (!move_uploaded_file(
                $arquivo['tmp_name'],
                $pasta . $nomeArquivo
            )) {
                header("Location: editar-conteudo.php?id={$id}&erro=imagem");
                exit;
            }

            $imagem = 'uploads/conteudos/' . $nomeArquivo;
            $novaImagem = $pasta . $nomeArquivo;
        }

        $dados = [
            'titulo' => $titulo,
            'texto' => $texto,
            'descricao' => $descricao,
            'tipo' => $tipo,
            'status' => $status,
            'dados_interativos' => $conteudoAtual['dados_interativos'] ?? null,
            'imagem' => $imagem
        ];

        try {
            $atualizado = $this->conteudo->atualizar($id, $dados);

            if (!$atualizado) {
                if ($novaImagem && is_file($novaImagem)) {
                    unlink($novaImagem);
                }

                header("Location: editar-conteudo.php?id={$id}&erro=atualizacao");
                exit;
            }

            // REMOVER IMAGEM ANTIGA APENAS APOS ATUALIZACAO
            if ($novaImagem) {
                $imagemAntiga = $conteudoAtual['imagem'] ?? '';

                if (
                    $imagemAntiga !== '' &&
                    str_starts_with($imagemAntiga, 'uploads/conteudos/')
                ) {
                    $pastaReal = realpath(
                        dirname(__DIR__, 2) . '/public/uploads/conteudos'
                    );

                    $arquivoAntigo = realpath(
                        dirname(__DIR__, 2) . '/public/' . $imagemAntiga
                    );

                    if (
                        $pastaReal !== false &&
                        $arquivoAntigo !== false &&
                        str_starts_with(
                            $arquivoAntigo,
                            $pastaReal . DIRECTORY_SEPARATOR
                        ) &&
                        is_file($arquivoAntigo)
                    ) {
                        unlink($arquivoAntigo);
                    }
                }
            }

            header('Location: conteudos.php?edicao=sucesso');
            exit;

        } catch (Throwable $erro) {
            if ($novaImagem && is_file($novaImagem)) {
                unlink($novaImagem);
            }

            error_log($erro->getMessage());

            header("Location: editar-conteudo.php?id={$id}&erro=atualizacao");
            exit;
        }
    }

    

    // CADASTRAR CONTEUDO
    public function cadastrar(): ?string
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return null;
        }

        $titulo = trim($_POST['titulo'] ?? '');
        $resumo = trim($_POST['resumo'] ?? '');
        $texto = trim($_POST['conteudo'] ?? '');
        $tipo = $_POST['tipo_conteudo'] ?? '';
        $status = $_POST['status'] ?? 'rascunho';

        if (
            $titulo === '' ||
            $resumo === '' ||
            $texto === '' ||
            $tipo === ''
        ) {
            return 'Preencha todos os campos obrigatórios.';
        }

        if (mb_strlen($titulo) > 180) {
            return 'O título deve ter no máximo 180 caracteres.';
        }

        if (mb_strlen($resumo) > 255) {
            return 'O resumo deve ter no máximo 255 caracteres.';
        }

        $tiposPermitidos = [
            'educativo',
            'interativo',
            'novidade'
        ];

        if (!in_array($tipo, $tiposPermitidos, true)) {
            return 'Selecione um tipo de publicação válido.';
        }

        $statusPermitidos = [
            'rascunho',
            'publicado'
        ];

        if (!in_array($status, $statusPermitidos, true)) {
            return 'Selecione um status válido.';
        }

        if (empty($_SESSION['usuario_id'])) {
            return 'Sua sessão expirou. Faça login novamente.';
        }

        $caminhoImagem = null;
        $arquivoSalvo = null;

        try {

            // PROCESSAR IMAGEM
            if (
                isset($_FILES['imagem']) &&
                $_FILES['imagem']['error'] !== UPLOAD_ERR_NO_FILE
            ) {

                $imagem = $_FILES['imagem'];

                if ($imagem['error'] !== UPLOAD_ERR_OK) {
                    return 'Ocorreu um erro ao enviar a imagem.';
                }

                // LIMITE DE 5 MB
                if ($imagem['size'] > 5 * 1024 * 1024) {
                    return 'A imagem deve ter no máximo 5 MB.';
                }

                // VERIFICAR O TIPO REAL DO ARQUIVO
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($imagem['tmp_name']);

                $formatosPermitidos = [
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png',
                    'image/webp' => 'webp'
                ];

                if (!isset($formatosPermitidos[$mime])) {
                    return 'Formato inválido. Utilize JPG, PNG ou WEBP.';
                }

                // CONFIRMAR QUE O ARQUIVO É UMA IMAGEM
                if (getimagesize($imagem['tmp_name']) === false) {
                    return 'O arquivo enviado não é uma imagem válida.';
                }

                // CRIAR PASTA SE NECESSÁRIO
                $pasta = dirname(__DIR__, 2)
                    . '/public/uploads/conteudos/';

                if (
                    !is_dir($pasta) &&
                    !mkdir($pasta, 0755, true)
                ) {
                    throw new RuntimeException(
                        'Não foi possível criar a pasta de imagens.'
                    );
                }

                // GERAR NOME ALEATÓRIO
                $nomeArquivo = bin2hex(random_bytes(16))
                    . '.' . $formatosPermitidos[$mime];

                $destino = $pasta . $nomeArquivo;

                if (!move_uploaded_file(
                    $imagem['tmp_name'],
                    $destino
                )) {
                    throw new RuntimeException(
                        'Não foi possível salvar a imagem.'
                    );
                }

                $arquivoSalvo = $destino;

                $caminhoImagem = 'uploads/conteudos/' . $nomeArquivo;
            }

            // PREPARAR DADOS
            $dados = [
                'id_usuario' => (int) $_SESSION['usuario_id'],
                'titulo' => $titulo,
                'texto' => $texto,
                'tipo' => $tipo,
                'descricao' => $resumo,
                'dados_interativos' => null,
                'status' => $status,
                'imagem' => $caminhoImagem
            ];

            // SALVAR NO BANCO
            if (!$this->conteudo->cadastrar($dados)) {
                throw new RuntimeException(
                    'Não foi possível cadastrar a publicação.'
                );
            }

            header('Location: conteudos.php?cadastro=sucesso');
            exit;

        } catch (Throwable $erro) {

            // REMOVER IMAGEM SE O CADASTRO FALHAR
            if ($arquivoSalvo !== null && file_exists($arquivoSalvo)) {
                unlink($arquivoSalvo);
            }

            error_log($erro->getMessage());

            return 'Não foi possível cadastrar a publicação. Tente novamente.';
        }
    }


    // EXCLUIR CONTEUDO
    public function excluir(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: conteudos.php');
            exit;
        }

        $id = filter_input(INPUT_POST, 'id_conteudo', FILTER_VALIDATE_INT);

        if (!$id || $id <= 0) {
            header('Location: conteudos.php?erro=id_invalido');
            exit;
        }

        try {
            $publicacao = $this->conteudo->buscarPorId($id);

            if (!$publicacao) {
                header('Location: conteudos.php?erro=nao_encontrado');
                exit;
            }

            $excluido = $this->conteudo->excluir($id);

            if (!$excluido) {
                header('Location: conteudos.php?erro=exclusao');
                exit;
            }

            // REMOVER A IMAGEM ASSOCIADA, SE EXISTIR
            $imagem = $publicacao['imagem'] ?? '';

            if (
                $imagem !== '' &&
                str_starts_with($imagem, 'uploads/conteudos/')
            ) {
                $caminho = dirname(__DIR__, 2)
                    . '/public/' . $imagem;

                $pastaPermitida = realpath(
                    dirname(__DIR__, 2) . '/public/uploads/conteudos'
                );

                $arquivoReal = realpath($caminho);

                if (
                    $pastaPermitida !== false &&
                    $arquivoReal !== false &&
                    str_starts_with(
                        $arquivoReal,
                        $pastaPermitida . DIRECTORY_SEPARATOR
                    ) &&
                    is_file($arquivoReal)
                ) {
                    unlink($arquivoReal);
                }
            }

            header('Location: conteudos.php?exclusao=sucesso');
            exit;

        } catch (Throwable $erro) {
            error_log($erro->getMessage());

            header('Location: conteudos.php?erro=exclusao');
            exit;
        }
    }


}
