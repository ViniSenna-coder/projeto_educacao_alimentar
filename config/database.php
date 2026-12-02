
<?php

class Database {

    private $host = "localhost";
    private $dbname = "raiz_db";
    private $username = "root";
    private $password = "vinicarol"; //caso seu phpmyadmin tiver uma senha 

    public function conectar() {

        try {

            $conexao = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4",
                $this->username,
                $this->password
            );

            $conexao->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            $conexao->setAttribute(
                PDO::ATTR_DEFAULT_FETCH_MODE,
                PDO::FETCH_ASSOC
            );

            return $conexao;

        } catch (PDOException $erro) {

            die("Erro na conexão com o banco de dados: " . $erro->getMessage());

        }
    }
}
