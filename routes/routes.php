<?php
/**
 * routes/routes.php
 * Bootstrap e roteamento central do sistema
 * ─────────────────────────────────────────
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';

session_init();

spl_autoload_register(function (string $class): void {
    $paths = [
        BASE_PATH . '/models/'      . $class . '.php',
        BASE_PATH . '/controllers/' . $class . '.php',
    ];

    foreach ($paths as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

$basePath = rtrim(parse_url(APP_URL, PHP_URL_PATH) ?? '', '/');
$request  = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$request  = rtrim($request, '/');

if ($basePath !== '' && str_starts_with($request, $basePath)) {
    $request = substr($request, strlen($basePath));
}
if ($request === '') {
    $request = '';
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

$routes = [
    'GET'  => [
        ''                           => ['AuthController', 'showLogin'],
        '/login'                     => ['AuthController', 'showLogin'],
        '/logout'                    => ['AuthController', 'logout'],
        '/views/auth/login.php'      => ['AuthController', 'showLogin'],
        '/views/dashboard/index.php' => function () {
            auth_require('/views/auth/login.php');
            require VIEWS_PATH . '/dashboard/index.php';
        },
        
        // ── Rotas do Módulo de Clientes ──
        '/customers'                 => ['CustomerController', 'index'],
        '/customers/create'          => ['CustomerController', 'create'],
    ],
    'POST' => [
        '/login'                     => ['AuthController', 'processLogin'],
        '/auth/login'                => ['AuthController', 'processLogin'],
        
        // ── Rotas do Módulo de Clientes ──
        '/customers/store'           => ['CustomerController', 'store'],
    ],
];

$handler = $routes[$method][$request] ?? null;

if ($handler !== null) {
    if ($handler instanceof Closure) {
        $handler();
    } else {
        [$controllerClass, $action] = $handler;
        $controller = new $controllerClass();
        $controller->$action();
    }
} else {
    http_response_code(404);
    require VIEWS_PATH . '/errors/404.php';
}