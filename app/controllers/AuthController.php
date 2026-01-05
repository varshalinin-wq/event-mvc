<?php
class AuthController extends Controller
{
    public function login()
    {
        if (Auth::check()) {
            $this->redirect('service/index');
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Auth::requireCsrf();
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($email === '' || $password === '') {
                $error = "Email and password required.";
            } else {
                $userModel = $this->model('User');
                $user = $userModel->findByEmail($email);

                if ($user && password_verify($password, $user['password_hash'])) {
                    Auth::login($user);
                    $this->redirect('service/index');
                } else {
                    $error = "Invalid login.";
                }
            }
        }

        $this->view('auth/login', ['error' => $error]);
    }

    public function register()
    {
        if (Auth::check()) {
            $this->redirect('service/index');
        }

        $error = '';
        $ok = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Auth::requireCsrf();
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($name === '' || $email === '' || $password === '') {
                $error = "All fields required.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = "Invalid email format.";
            } elseif (strlen($password) < 6) {
                $error = "Password must be at least 6 chars.";
            } else {
                $userModel = $this->model('User');
                if ($userModel->findByEmail($email)) {
                    $error = "Email already exists.";
                } else {
                    $roleId = $userModel->roleIdByName('User');
                    if (!$roleId) {
                        $error = "User role not found. Please contact admin.";
                    } else {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $userModel->create($name, $email, $hash, $roleId);
                    $ok = "Account created. You can login now.";
                    }
                }
            }
        }

        $this->view('auth/register', ['error' => $error, 'ok' => $ok]);
    }

    public function logout()
    {
        Auth::logout();
        $this->redirect('service/index');
    }
}
