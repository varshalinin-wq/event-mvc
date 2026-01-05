<?php
class Auth
{
    public static function check()
    {
        return isset($_SESSION['user']);
    }

    public static function user()
    {
        return $_SESSION['user'] ?? null;
    }

    public static function id()
    {
        return $_SESSION['user']['id'] ?? null;
    }

    public static function role()
    {
        return $_SESSION['user']['role'] ?? 'Guest';
    }

    public static function login($userRow)
    {
        // Only store minimal safe fields in session
        $_SESSION['user'] = [
            'id' => (int)$userRow['id'],
            'name' => $userRow['name'],
            'email' => $userRow['email'],
            'role' => $userRow['role_name'],
        ];
    }

    public static function logout()
    {
        unset($_SESSION['user']);
    }

    public static function csrfToken()
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
        }
        return $_SESSION['csrf_token'];
    }

    public static function verifyCsrf($token)
    {
        if (!isset($_SESSION['csrf_token']) || !is_string($token)) {
            return false;
        }
        return hash_equals($_SESSION['csrf_token'], $token);
    }

    public static function requireCsrf()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['csrf_token'] ?? '';
            if (!self::verifyCsrf($token)) {
                self::renderError(403, 'Invalid request token. Please refresh and try again.');
            }
        }
    }

    public static function requireLogin()
    {
        if (!self::check()) {
            header('Location: ' . app_url('auth/login'));
            exit;
        }
    }

    public static function requireRole($roles)
    {
        // $roles is array: ['Admin','Coordinator',...]
        self::requireLogin();
        $current = self::role();
        if (!in_array($current, $roles)) {
            self::renderError(403, '403 Forbidden (role required).');
        }
    }

    private static function renderError($code, $message)
    {
        http_response_code((int)$code);
        $errorMessage = $message;
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/errors/' . (int)$code . '.php';
        require __DIR__ . '/../views/layout/footer.php';
        exit;
    }
}
