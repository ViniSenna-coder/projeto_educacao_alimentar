
<?php

require_once __DIR__ . '/../../config/database.php';

class Conteudo
{
    private PDO $conexao;

    public function __construct(?PDO $conexao = null)
    {
        if ($conexao !== null) {
            $this->conexao = $conexao;
        } else {
            $banco = new Database();
            $this->conexao = $banco->conectar();
        }
    }

 
// CADASTRAR CONTEUDO
public function cadastrar(array $dados): bool
{
    $sql = "INSERT INTO conteudos
            (id_usuario, titulo, texto, tipo, descricao,
             dados_interativos, status, imagem)
            VALUES
            (:usuario, :titulo, :texto, :tipo, :descricao,
             :dados_interativos, :status, :imagem)";

    $stmt = $this->conexao->prepare($sql);

    $dadosInterativos = $dados['dados_interativos'] ?? null;

    if (is_array($dadosInterativos)) {
        $dadosInterativos = json_encode(
            $dadosInterativos,
            JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
        );
    }

    return $stmt->execute([
        ':usuario' => $dados['id_usuario'],
        ':titulo' => $dados['titulo'],
        ':texto' => $dados['texto'],
        ':tipo' => $dados['tipo'],
        ':descricao' => $dados['descricao'] ?? null,
        ':dados_interativos' => $dadosInterativos,
        ':status' => $dados['status'] ?? 'rascunho',
        ':imagem' => $dados['imagem'] ?? null
    ]);
}


    // BUSCAR CONTEUDO PELO ID
    public function buscarPorId(int $id): array|false
    {
        $sql = "SELECT c.*, u.nome AS autor
                FROM conteudos c
                INNER JOIN usuarios u
                ON c.id_usuario = u.id_usuario
                WHERE c.id_conteudo = :id";

        $stmt = $this->conexao->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch();
    }

    // LISTAR TODOS OS CONTEUDOS
    public function listar(): array
    {
        $sql = "SELECT c.*, u.nome AS autor
                FROM conteudos c
                INNER JOIN usuarios u
                ON c.id_usuario = u.id_usuario
                ORDER BY c.data_publicacao DESC";

        return $this->conexao->query($sql)->fetchAll();
    }

    // LISTAR CONTEUDOS PUBLICADOS
    public function listarPublicados(): array
    {
        $sql = "SELECT c.*, u.nome AS autor
                FROM conteudos c
                INNER JOIN usuarios u
                ON c.id_usuario = u.id_usuario
                WHERE c.status = 'publicado'
                ORDER BY c.data_publicacao DESC";

        return $this->conexao->query($sql)->fetchAll();
    }

    // LISTAR POR TIPO
    public function listarPorTipo(string $tipo): array
    {
        $sql = "SELECT *
                FROM conteudos
                WHERE tipo = :tipo
                AND status = 'publicado'
                ORDER BY data_publicacao DESC";

        $stmt = $this->conexao->prepare($sql);

        $stmt->execute([
            ':tipo' => $tipo
        ]);

        return $stmt->fetchAll();
    }

    // LISTAR CONTEUDOS DE UM ADMINISTRADOR
    public function listarPorUsuario(int $idUsuario): array
    {
        $sql = "SELECT *
                FROM conteudos
                WHERE id_usuario = :usuario
                ORDER BY data_publicacao DESC";

        $stmt = $this->conexao->prepare($sql);

        $stmt->execute([
            ':usuario' => $idUsuario
        ]);

        return $stmt->fetchAll();
    }

   
    // ATUALIZAR CONTEUDO
    public function atualizar(int $id, array $dados): bool
    {
        $sql = "UPDATE conteudos
                SET titulo = :titulo,
                    texto = :texto,
                    tipo = :tipo,
                    descricao = :descricao,
                    dados_interativos = :dados_interativos,
                    status = :status,
                    imagem = COALESCE(:imagem, imagem)
                WHERE id_conteudo = :id";

        $dadosInterativos = $dados['dados_interativos'] ?? null;

        if (is_array($dadosInterativos)) {
            $dadosInterativos = json_encode(
                $dadosInterativos,
                JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
            );
        }

        $stmt = $this->conexao->prepare($sql);

        return $stmt->execute([
            ':titulo' => $dados['titulo'],
            ':texto' => $dados['texto'],
            ':tipo' => $dados['tipo'],
            ':descricao' => $dados['descricao'] ?? null,
            ':dados_interativos' => $dadosInterativos,
            ':status' => $dados['status'],
            ':imagem' => $dados['imagem'] ?? null,
            ':id' => $id
        ]);
    }


    // EXCLUIR CONTEUDO
    public function excluir(int $id): bool
    {
        $sql = "DELETE FROM conteudos
                WHERE id_conteudo = :id";

        $stmt = $this->conexao->prepare($sql);

        return $stmt->execute([
            ':id' => $id
        ]);
    }
}
