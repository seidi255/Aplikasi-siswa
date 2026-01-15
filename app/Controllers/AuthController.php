<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class AuthController extends Controller
{
    public function index()
    {
        if (isset($_SESSION['user_id'])) {
            $this->redirect('/dashboard');
        }
        $this->view('auth/login');
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];

            $db = new Database();
            $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $this->redirect('/dashboard');
            } else {
                $data['error'] = 'Invalid username or password';
                $this->view('auth/login', $data);
            }
        }
    }

    public function logout()
    {
        session_destroy();
        $this->redirect('/auth');
    }

    public function register()
    {
        $this->view('auth/register');
    }

    public function store_register()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];
            $role = $_POST['role'];

            // Simple validation
            if (empty($username) || empty($password) || empty($role)) {
                $data['error'] = 'Semua field harus diisi';
                $this->view('auth/register', $data);
                return;
            }

            $userModel = $this->model('UserModel');

            // Check if username exists
            if ($userModel->getByUsername($username)) {
                $data['error'] = 'Username sudah digunakan';
                $this->view('auth/register', $data);
                return;
            }

            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $data = [
                'username' => $username,
                'password' => $hashedPassword,
                'role' => $role
            ];

            if ($userModel->add($data)) {
                // Redirect to login with success message (or auto login)
                // For now redirect to login
                $this->redirect('/auth');
            } else {
                $data['error'] = 'Gagal mendaftar';
                $this->view('auth/register', $data);
            }
        }
    }
}
