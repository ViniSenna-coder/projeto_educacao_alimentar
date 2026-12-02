
<?php

require_once __DIR__ . '/../../config/database.php';

class Usuario
{
    private PDO $conexao;
    private string $tabela = 'usuarios';

    public function __construct(?PDO $conexao = null)
    {
        if ($conexao !== null) {
            $this->conexao = $conexao;
        } else {
            $banco = new Database();
            $this->conexao = $banco->conectar();
        }
    }

    // CADASTRAR USUARIO NORMAL
    public function cadastrar(array $dados): bool
    {
        $sql = "INSERT INTO usuarios (nome, email, senha, tipo)
                VALUES (:nome, :email, :senha, 'usuario')";

        $senhaHash = password_hash(
            $dados['senha'],
            PASSWORD_DEFAULT
        );

        $stmt = $this->conexao->prepare($sql);

        return $stmt->execute([
            ':nome' => $dados['nome'],
            ':email' => $dados['email'],
            ':senha' => $senhaHash
        ]);
    }

    // BUSCAR USUARIO PELO EMAIL
    public function buscarPorEmail(string $email): array|false
    {
        $sql = "SELECT * FROM usuarios WHERE email = :email";

        $stmt = $this->conexao->prepare($sql);
        $stmt->execute([':email' => $email]);

        return $stmt->fetch();
    }

    // BUSCAR USUARIO PELO ID
    public function buscarPorId(int $id): array|false
    {
        $sql = "SELECT id_usuario, nome, email, tipo, data_cadastro
                FROM usuarios
                WHERE id_usuario = :id";

        $stmt = $this->conexao->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch();
    }

    // LISTAR USUARIOS
    public function listar(): array
    {
        $sql = "SELECT id_usuario, nome, email, tipo, data_cadastro
                FROM usuarios
                ORDER BY nome ASC";

        return $this->conexao->query($sql)->fetchAll();
    }

    // ATUALIZAR USUARIO
    public function atualizar(int $id, array $dados): bool
    {
        $sql = "UPDATE usuarios
                SET nome = :nome, email = :email
                WHERE id_usuario = :id";

        $stmt = $this->conexao->prepare($sql);

        return $stmt->execute([
            ':nome' => $dados['nome'],
            ':email' => $dados['email'],
            ':id' => $id
        ]);
    }

    // ALTERAR SENHA
    public function alterarSenha(int $id, string $senha): bool
    {
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        $sql = "UPDATE usuarios
                SET senha = :senha
                WHERE id_usuario = :id";

        $stmt = $this->conexao->prepare($sql);

        return $stmt->execute([
            ':senha' => $senhaHash,
            ':id' => $id
        ]);
    }

    // EXCLUIR USUARIO
    public function excluir(int $id): bool
    {
        $sql = "DELETE FROM usuarios
                WHERE id_usuario = :id";

        $stmt = $this->conexao->prepare($sql);

        return $stmt->execute([':id' => $id]);
    }
}
