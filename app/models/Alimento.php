
<?php

require_once __DIR__ . '/../../config/database.php';

class Alimento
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

    // CADASTRAR ALIMENTO
    public function cadastrar(array $dados): bool
    {
        $sql = "INSERT INTO alimentos
                (id_categoria, nome, exemplos, descricao)
                VALUES (:categoria, :nome, :exemplos, :descricao)";

        $stmt = $this->conexao->prepare($sql);

        return $stmt->execute([
            ':categoria' => $dados['id_categoria'],
            ':nome' => $dados['nome'],
            ':exemplos' => $dados['exemplos'] ?? null,
            ':descricao' => $dados['descricao'] ?? null
        ]);
    }

    // BUSCAR POR ID
    public function buscarPorId(int $id): array|false
    {
        $sql = "SELECT a.*, c.nome AS categoria
                FROM alimentos a
                INNER JOIN categorias_alimentares c
                ON a.id_categoria = c.id_categoria
                WHERE a.id_alimento = :id";

        $stmt = $this->conexao->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch();
    }

    // LISTAR TODOS
    public function listar(): array
    {
        $sql = "SELECT a.*, c.nome AS categoria
                FROM alimentos a
                INNER JOIN categorias_alimentares c
                ON a.id_categoria = c.id_categoria
                ORDER BY a.nome ASC";

        return $this->conexao->query($sql)->fetchAll();
    }

    // LISTAR POR CATEGORIA
    public function listarPorCategoria(int $idCategoria): array
    {
        $sql = "SELECT *
                FROM alimentos
                WHERE id_categoria = :categoria
                ORDER BY nome ASC";

        $stmt = $this->conexao->prepare($sql);

        $stmt->execute([
            ':categoria' => $idCategoria
        ]);

        return $stmt->fetchAll();
    }

    // ATUALIZAR
    public function atualizar(int $id, array $dados): bool
    {
        $sql = "UPDATE alimentos
                SET id_categoria = :categoria,
                    nome = :nome,
                    exemplos = :exemplos,
                    descricao = :descricao
                WHERE id_alimento = :id";

        $stmt = $this->conexao->prepare($sql);

        return $stmt->execute([
            ':categoria' => $dados['id_categoria'],
            ':nome' => $dados['nome'],
            ':exemplos' => $dados['exemplos'] ?? null,
            ':descricao' => $dados['descricao'] ?? null,
            ':id' => $id
        ]);
    }

    // EXCLUIR
    public function excluir(int $id): bool
    {
        $sql = "DELETE FROM alimentos
                WHERE id_alimento = :id";

        $stmt = $this->conexao->prepare($sql);

        return $stmt->execute([
            ':id' => $id
        ]);
    }
}
