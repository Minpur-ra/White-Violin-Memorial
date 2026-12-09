<?php
class LoginController
{
    private $model;

    public function __construct()
    {
        $this->model = new Usuario();
    }

    public function index()
{
    $erro = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $email = trim(filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL));
        $senha = $_POST['senha'] ?? '';

        $usuario = $this->model->buscarPorEmail($email);

    if (!$usuario) {
        $_SESSION['erro_login'] = "Essa conta não existe.";
        header('Location: /trabalho_denis/login');
        exit();
    }

    if (!password_verify($senha, $usuario['senha'])) {
        $_SESSION['erro_login'] = "Senha incorreta. Tente Novamente.";
        header('Location: /trabalho_denis/login');
        exit();
    } else {
                $_SESSION['usuario_id']   = $usuario['id'];
                $_SESSION['usuario_nome'] = $usuario['nome'];

                header('Location: /trabalho_denis/inicio.html');
                exit();
            }
        }


        require __DIR__ . '/../views/login/index.php';
    }

    public function logout()
    {
       session_unset();
        session_destroy();

        header('Location: /trabalho_denis/login');
        exit();
    }

}