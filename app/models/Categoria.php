
<?php

require_once __DIR__ . '/../../config/database.php';

class Categoria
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

    // CADASTRAR CATEGORIA
    public function cadastrar(array $dados): bool
    {
        $sql = "INSERT INTO categorias_alimentares (nome, descricao)
                VALUES (:nome, :descricao)";

        $stmt = $this->conexao->prepare($sql);

        return $stmt->execute([
            ':nome' => $dados['nome'],
            ':descricao' => $dados['descricao'] ?? null
        ]);
    }

    // BUSCAR CATEGORIA PELO ID
    public function buscarPorId(int $id): array|false
    {
        $sql = "SELECT *
                FROM categorias_alimentares
                WHERE id_categoria = :id";

        $stmt = $this->conexao->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch();
    }

    // LISTAR TODAS AS CATEGORIAS
    public function listar(): array
    {
        $sql = "SELECT *
                FROM categorias_alimentares
                ORDER BY nome ASC";

        return $this->conexao->query($sql)->fetchAll();
    }

    // ATUALIZAR CATEGORIA
    public function atualizar(int $id, array $dados): bool
    {
        $sql = "UPDATE categorias_alimentares
                SET nome = :nome,
                    descricao = :descricao
                WHERE id_categoria = :id";

        $stmt = $this->conexao->prepare($sql);

        return $stmt->execute([
            ':nome' => $dados['nome'],
            ':descricao' => $dados['descricao'] ?? null,
            ':id' => $id
        ]);
    }

    // EXCLUIR CATEGORIA
    public function excluir(int $id): bool
    {
        $sql = "DELETE FROM categorias_alimentares
                WHERE id_categoria = :id";

        $stmt = $this->conexao->prepare($sql);

        return $stmt->execute([':id' => $id]);
    }
}
