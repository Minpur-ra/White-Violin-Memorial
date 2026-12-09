<?php
session_start();
// Autoload simples de controllers e models
spl_autoload_register(function ($class_name) {
    if (file_exists(__DIR__ . '/controllers/' . $class_name . '.php')) {
        require_once __DIR__ . '/controllers/' . $class_name . '.php';
    } elseif (file_exists(__DIR__ . '/models/' . $class_name . '.php')) {
        require_once __DIR__ . '/models/' . $class_name . '.php';
    }
});

// Captura a rota acessada na URL
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Remove o prefixo da subpasta '/trabalho_denis' da URI
$basePath = '/trabalho_denis';
if (strpos($uri, $basePath) === 0) {
    $uri = substr($uri, strlen($basePath));
}

// Garante que a barra inicial exista caso a URI fique vazia (acesso a /trabalho_denis ou /trabalho_denis/)
if (empty($uri)) {
    $uri = '/';
}

$rotasPublicas = ['/', '/login', '/usuarios/adicionar'];

if (!in_array($uri, $rotasPublicas) && !isset($_SESSION['usuario_id'])) {
    header('Location: /trabalho_denis/login');
    exit();
}

// Tabela de Roteamento (Mapeamento de Rotas)
$rotas = [
    '/'               => ['controller' => 'LoginController',    'metodo' => 'index'],
    '/empresa'        => ['controller' => 'HomeController',    'metodo' => 'sobre'],
    '/usuarios/adicionar'       => ['controller' => 'UsuarioController',   'metodo' => 'adicionar'],
    '/homenagens' => ['controller' => 'HomenagemController', 'metodo' => 'index'],
    '/homenagens/adicionar' => ['controller' => 'HomenagemController', 'metodo' => 'adicionar'],
    '/login'  => ['controller' => 'LoginController', 'metodo' => 'index'],
    '/logout' => ['controller' => 'LoginController', 'metodo' => 'logout'],
];

// Verificação de existência da rota
if (array_key_exists($uri, $rotas)) {
    $controllerName = $rotas[$uri]['controller'];
    $metodo = $rotas[$uri]['metodo'];

    $controller = new $controllerName();
    $controller->$metodo();
} else {
    http_response_code(404);
    require __DIR__ . '/views/404.php';
}
