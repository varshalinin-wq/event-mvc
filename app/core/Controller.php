<?php
class Controller
{
    public function model($name)
    {
        $path = __DIR__ . '/../models/' . $name . '.php';
        if (!file_exists($path)) {
            die("Model not found: " . htmlspecialchars($name));
        }
        require_once $path;
        return new $name();
    }

    public function view($path, $data = [])
    {
        // $data becomes variables
        extract($data);

        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/' . $path . '.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    public function redirect($url)
    {
        header('Location: ' . app_url($url));
        exit;
    }

    protected function notFound($message = 'The page you requested could not be found.')
    {
        $this->errorPage(404, $message);
    }

    protected function forbidden($message = 'You do not have access to this page.')
    {
        $this->errorPage(403, $message);
    }

    private function errorPage($code, $message)
    {
        http_response_code((int)$code);
        $errorMessage = $message;
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/errors/' . (int)$code . '.php';
        require __DIR__ . '/../views/layout/footer.php';
        exit;
    }
}
