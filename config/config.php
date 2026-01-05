<?php
// Basic config (MySQL)
define('APP_NAME', 'Event Organizing Services');

require_once __DIR__ . '/db_credentials.php';

// If your project is inside htdocs/event-mvc, keep BASE_URL empty and use relative links.
// You can set it like: /event-mvc/public (or /event-mvc/public/index.php)
define('BASE_URL', '');

function app_url($route = '')
{
    $route = trim((string)$route, '/');
    $base = trim(BASE_URL);

    if ($base === '') {
        return 'index.php' . ($route !== '' ? '?url=' . $route : '');
    }

    if (strpos($base, 'index.php') !== false) {
        return rtrim($base, '/') . ($route !== '' ? '?url=' . $route : '');
    }

    return rtrim($base, '/') . '/index.php' . ($route !== '' ? '?url=' . $route : '');
}

function asset_url($path)
{
    $path = ltrim((string)$path, '/');
    $base = trim(BASE_URL);

    if ($base === '') {
        return 'assets/' . $path;
    }

    if (strpos($base, 'index.php') !== false) {
        $dir = rtrim(dirname($base), '/');
        return $dir . '/assets/' . $path;
    }

    return rtrim($base, '/') . '/assets/' . $path;
}
