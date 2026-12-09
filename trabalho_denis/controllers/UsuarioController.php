<?php
class UsuarioController
{
    private $model;

    public function __construct()
    {
        
        $this->model = new Usuario();
    }

    public function index()
    {
        $usuarios = $this->model->listar();
        require __DIR__ . '/../views/usuarios/index.php';
    }

    public function adicionar()
    {

    
        $erro = '';

        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nome      = trim(filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS));
            $email     = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
            $senha     = $_POST['senha'] ?? '';

            $ativo     = 1;

            

            if (!$nome || !$email) {
                $erro = "Dados inválidos. Por favor, verifique os campos.";
            } elseif (strlen($senha) < 6) {
                $erro = "A senha deve ter pelo menos 6 caracteres.";
            } else {
                $hash = password_hash($senha, PASSWORD_DEFAULT);

                try {
                    $this->model->salvar($nome, $email, $hash, $ativo);
                    $_SESSION['sucesso'] = "Conta criada com sucesso!";
                    header('Location: /trabalho_denis/inicio.html');
                    exit();
                } catch (PDOException $e) {
                    if ($e->getCode() == 23000) {
                        $erro = "E-mail já cadastrado.";
                    } else {
                        $erro = "Erro ao salvar o usuário.";
                    }
                }
            }
        }

        require __DIR__ . '/../views/usuarios/cadastro.php';
    }

    public function editar()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            header('Location: /trabalho_denis/usuarios');
            exit();
        }

        $erro = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nome      = trim(filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS));
            $email     = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
            $senha     = $_POST['senha'] ?? '';
            $confirmar = $_POST['confirmar_senha'] ?? '';
            $ativo     = isset($_POST['ativo']) ? 1 : 0;

            if (!$nome || !$email) {
                $erro = "Dados inválidos. Por favor, verifique os campos.";
            } elseif ($senha !== '' && strlen($senha) < 6) {
                $erro = "A senha deve ter pelo menos 6 caracteres.";
            } elseif ($senha !== $confirmar) {
                $erro = "As senhas não conferem.";
            } else {
                $hash = $senha !== '' ? password_hash($senha, PASSWORD_DEFAULT) : null;

                try {
                    $this->model->atualizar($id, $nome, $email, $hash, $ativo);
                    header('Location: /trabalho_denis/usuarios');
                    exit();
                } catch (PDOException $e) {
                    $erro = $e->getCode() == 23000
                        ? "E-mail já cadastrado."
                        : "Erro ao atualizar o usuário.";
                }
            }
        }

        $usuario = $this->model->buscarPorId($id);
        if (!$usuario) {
            header('Location: /trabalho_denis/usuarios');
            exit();
        }
        require __DIR__ . '/../views/usuarios/editar.php';
    }


    public function excluir()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            $this->model->excluir($id);
        }
        header('Location: /trabalho_denis/usuarios');
        exit();
    }
}
