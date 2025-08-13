<?php
require_once __DIR__ . '/../models/UserModel.php';

class AuthController
{
    private $model;

    public function __construct()
    {
        $this->model = new UserModel();
    }

    // Halaman Login
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];

            // Ambil user berdasarkan username
            $user = $this->model->getUserByUsername($username);

            // Periksa apakah username dan password cocok
            if ($user && $password === $user['password']) {
                // Login berhasil
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                // Arahkan ke halaman berdasarkan role
                if ($user['role'] === 'admin') {
                    header('Location: index.php?controller=tiket&action=index');
                } else {
                    // Pengguna dengan role 'user' diarahkan ke landingmain
                    header('Location: index.php?controller=landing&action=main');
                }
                exit();
            } else {
                echo "<script>alert('Login gagal! Username atau password salah.');</script>";
            }
        }
        require_once __DIR__ . '/../views/auth/login.php';
    }

    // Halaman Register
    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'];
            $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
            $role = 'user'; // Default user role saat register

            if ($this->model->registerUser($username, $password, $role)) {
                header('Location: index.php?controller=auth&action=login');
                exit();
            } else {
                echo "<script>alert('Registrasi gagal!');</script>";
            }
        }

        require_once __DIR__ . '/../views/auth/register.php';
    }

    // Logout
    public function logout()
    {
        session_destroy();
        header('Location: index.php?controller=auth&action=login');
        exit();
    }
}
