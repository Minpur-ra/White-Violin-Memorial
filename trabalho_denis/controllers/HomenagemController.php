<?php

require_once __DIR__ . '/../models/Homenagem.php';

class HomenagemController
{
    private $model;

    public function __construct()
    {
        $this->model = new Homenagem();
    }

    public function index()
{
    $homenagens = $this->model->listar();
    require __DIR__ . '/../views/homenagens/index.php';
}

public function adicionar()
{
    $erro = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nome = trim($_POST['nome_homenageado'] ?? '');

        if (!$nome) {
            $erro = "Digite o nome da pessoa.";
        } elseif (empty($_FILES['foto']['name'])) {
            $erro = "Escolha uma foto.";
        } else {
            $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            $permitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

            if (!in_array($ext, $permitidas)) {
                $erro = "Formato de imagem inválido.";
            } else {
                $novoNome = uniqid('vela_') . '.' . $ext;
                $destino = __DIR__ . '/../img/homenagens/' . $novoNome;

                if (!is_dir(__DIR__ . '/../img/homenagens/')) {
                    mkdir(__DIR__ . '/../img/homenagens/', 0777, true);
                }

                if (move_uploaded_file($_FILES['foto']['tmp_name'], $destino)) {
                    $this->model->salvar(
                        $_SESSION['usuario_id'],
                        $nome,
                        'img/homenagens/' . $novoNome
                    );
                    header('Location: /trabalho_denis/homenagens');
                    exit();
                } else {
                    $erro = "Erro ao salvar a foto.";
                }
            }
        }
    }

    require __DIR__ . '/../views/homenagens/adicionar.php';
}
}