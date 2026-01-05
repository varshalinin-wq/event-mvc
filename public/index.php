<?php
session_start();

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../app/core/Controller.php';
require_once __DIR__ . '/../app/core/Auth.php';

function render_error($code, $message)
{
    http_response_code((int)$code);
    $errorMessage = $message;
    require __DIR__ . '/../app/views/layout/header.php';
    require __DIR__ . '/../app/views/errors/' . (int)$code . '.php';
    require __DIR__ . '/../app/views/layout/footer.php';
    exit;
}

$initError = ensure_database();
if ($initError !== '') {
    render_error(500, $initError);
}

// Very simple router: index.php?url=controller/method/param1/param2
$url = isset($_GET['url']) ? trim($_GET['url']) : '';
$url = trim($url, '/');

if ($url === '') {
    $controllerName = 'ServiceController';
    $method = 'index';
    $params = [];
} else {
    $parts = explode('/', $url);
    $controllerPart = preg_replace('/[^a-zA-Z0-9_]/', '', $parts[0] ?? '');
    $controllerPart = $controllerPart !== '' ? strtolower($controllerPart) : 'service';

    $method = preg_replace('/[^a-zA-Z0-9_]/', '', $parts[1] ?? 'index');
    $method = $method !== '' ? $method : 'index';

    $params = array_slice($parts, 2);
    $params = array_values(array_filter($params, function ($p) {
        return $p !== '';
    }));
    $params = array_map(function ($p) {
        return preg_replace('/[^a-zA-Z0-9_-]/', '', $p);
    }, $params);

    $controllerName = ucfirst($controllerPart) . 'Controller';
}

$controllerFile = __DIR__ . '/../app/controllers/' . $controllerName . '.php';

if (!file_exists($controllerFile)) {
    render_error(404, 'Controller not found.');
}

require_once $controllerFile;

if (!class_exists($controllerName)) {
    render_error(404, 'Controller class missing.');
}

$controller = new $controllerName();

if (!method_exists($controller, $method)) {
    render_error(404, 'Method not found.');
}

call_user_func_array([$controller, $method], $params);
