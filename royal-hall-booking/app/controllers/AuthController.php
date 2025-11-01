<?php
require_once __DIR__ . '/../models/AuthModel.php';
require_once __DIR__ . '/../helpers/Csrf.php';
require_once __DIR__ . '/../helpers/Sanitizer.php';

class AuthController
{
    private $pdo;
    private $model;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
        $this->model = new AuthModel($pdo);
    }

    public function login()
    {
        require_once __DIR__ . '/../views/auth/login.php';
    }

    public function register()
    {
        require_once __DIR__ . '/../views/auth/register.php';
    }

    public function authenticate()
    {
        Csrf::verifyOrFail($_POST['csrf_token'] ?? '');

        $username = Sanitizer::text($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($this->model->checkCredentials($username, $password)) {
            $_SESSION['user'] = $username;
            header('Location: ?c=dashboard&a=index');
            exit;
        } else {
            echo "<p style='color:red;'>Invalid username or password</p>";
            require_once __DIR__ . '/../views/auth/login.php';
        }
    }

    public function store()
    {
        Csrf::verifyOrFail($_POST['csrf_token'] ?? '');

        $username = Sanitizer::text($_POST['username'] ?? '');
        $email = Sanitizer::email($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $this->model->register($username, $email, $password);
        header('Location: ?c=auth&a=login');
        exit;
    }

    public function logout()
    {
        session_destroy();
        header('Location: ?c=auth&a=login');
        exit;
    }
}
