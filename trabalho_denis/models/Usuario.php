<?php
require_once __DIR__ . '/../config/Database.php';

class Usuario
{

    private $pdo;
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
        $this->pdo = Database::getConnection();
    }

    public function listar()
    {
        $stmt = $this->db->query("SELECT * FROM usuarios ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function salvar(string $nome, string $email, string $hash, int $ativo)
    {
        $sql = "INSERT INTO usuarios (nome, email, senha, ativo)
                VALUES (:nome, :email, :senha, :ativo)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nome'  => $nome,
            ':email' => $email,
            ':senha' => $hash,
            ':ativo' => $ativo,
        ]);
    }

    public function atualizar(int $id, string $nome, string $email, ?string $hash, int $ativo)
    {
        if ($hash !== null) {
            $sql = "UPDATE usuarios SET nome = :nome, email = :email, senha = :senha, ativo = :ativo WHERE id = :id";
            $values = [':nome' => $nome, ':email' => $email, ':senha' => $hash, ':ativo' => $ativo, ':id' => $id];
        } else {
            $sql = "UPDATE usuarios SET nome = :nome, email = :email, ativo = :ativo WHERE id = :id";
            $values = [':nome' => $nome, ':email' => $email, ':ativo' => $ativo, ':id' => $id];
        }
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($values);
    }

    public function buscarPorId(int $id)
    {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function buscarPorEmail(string $email)
    {
         $sql = "SELECT * FROM usuarios WHERE email = :email LIMIT 1";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([':email' => $email]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function excluir(int $id)
    {
        $stmt = $this->db->prepare("DELETE FROM usuarios WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}