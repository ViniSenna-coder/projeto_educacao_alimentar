
<?php

require_once __DIR__ . '/../../config/database.php';

class Caracteristica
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

    // CADASTRAR CARACTERISTICA
    public function cadastrar(array $dados): bool
    {
        $sql = "INSERT INTO caracteristicas
                (id_alimento, nome, valor, valor_diario)
                VALUES (:alimento, :nome, :valor, :valor_diario)";

        $stmt = $this->conexao->prepare($sql);

        return $stmt->execute([
            ':alimento' => $dados['id_alimento'],
            ':nome' => $dados['nome'],
            ':valor' => $dados['valor'] ?? null,
            ':valor_diario' => $dados['valor_diario'] ?? null
        ]);
    }

    // BUSCAR CARACTERISTICA PELO ID
    public function buscarPorId(int $id): array|false
    {
        $sql = "SELECT *
                FROM caracteristicas
                WHERE id_caracteristicas = :id";

        $stmt = $this->conexao->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch();
    }

    // LISTAR TODAS AS CARACTERISTICAS
    public function listar(): array
    {
        $sql = "SELECT c.*, a.nome AS alimento
                FROM caracteristicas c
                INNER JOIN alimentos a
                ON c.id_alimento = a.id_alimento
                ORDER BY c.nome ASC";

        return $this->conexao->query($sql)->fetchAll();
    }

    // LISTAR CARACTERISTICAS DE UM ALIMENTO
    public function listarPorAlimento(int $idAlimento): array
    {
        $sql = "SELECT *
                FROM caracteristicas
                WHERE id_alimento = :alimento
                ORDER BY nome ASC";

        $stmt = $this->conexao->prepare($sql);

        $stmt->execute([
            ':alimento' => $idAlimento
        ]);

        return $stmt->fetchAll();
    }

    // ATUALIZAR CARACTERISTICA
    public function atualizar(int $id, array $dados): bool
    {
        $sql = "UPDATE caracteristicas
                SET id_alimento = :alimento,
                    nome = :nome,
                    valor = :valor,
                    valor_diario = :valor_diario
                WHERE id_caracteristicas = :id";

        $stmt = $this->conexao->prepare($sql);

        return $stmt->execute([
            ':alimento' => $dados['id_alimento'],
            ':nome' => $dados['nome'],
            ':valor' => $dados['valor'] ?? null,
            ':valor_diario' => $dados['valor_diario'] ?? null,
            ':id' => $id
        ]);
    }

    // EXCLUIR CARACTERISTICA
    public function excluir(int $id): bool
    {
        $sql = "DELETE FROM caracteristicas
                WHERE id_caracteristicas = :id";

        $stmt = $this->conexao->prepare($sql);

        return $stmt->execute([
            ':id' => $id
        ]);
    }
}
