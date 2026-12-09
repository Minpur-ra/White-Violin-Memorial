


<?php 

require_once __DIR__ . '/../config/Database.php';

class Homenagem
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function salvar($usuario_id, $nome, $foto)
    {
        $sql = "INSERT INTO homenagens (usuario_id, nome_homenageado, foto) 
                VALUES (:usuario_id, :nome, :foto)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':usuario_id' => $usuario_id,
            ':nome'       => $nome,
            ':foto'       => $foto
        ]);
    }

    public function listar()
    {
        $sql = "SELECT * FROM homenagens ORDER BY data_criacao DESC";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}


?>