<?php

namespace App\Controllers;

use App\Core\Controller;

class UsersController extends Controller
{
    public function __construct()
    {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            header('Location: ' . BASE_URL . '/dashboard');
            exit;
        }
    }

    public function index()
    {
        $userModel = $this->model('UserModel');
        $data = [
            'users' => $userModel->getAll()
        ];
        $this->view('templates/header', ['title' => 'Kelola Akun']);
        $this->view('users/index', $data);
        $this->view('templates/footer');
    }

    public function create()
    {
        $this->view('templates/header', ['title' => 'Tambah User']);
        $this->view('users/create');
        $this->view('templates/footer');
    }

    public function store()
    {
        $username = $_POST['username'];
        $password = $_POST['password'];
        $role = $_POST['role'];

        $userModel = $this->model('UserModel');

        if ($userModel->getByUsername($username)) {
            // Should handle error better, but for now simple redirect or view
            header('Location: ' . BASE_URL . '/users/create?error=Username exists');
            return;
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $data = [
            'username' => $username,
            'password' => $hashedPassword,
            'role' => $role
        ];

        if ($userModel->add($data)) {
            header('Location: ' . BASE_URL . '/users');
        } else {
            header('Location: ' . BASE_URL . '/users/create?error=Failed to add');
        }
    }

    public function edit($id)
    {
        $userModel = $this->model('UserModel');
        $user = $userModel->getById($id);

        if (!$user) {
            header('Location: ' . BASE_URL . '/users');
            exit;
        }

        $data = [
            'user' => $user
        ];

        $this->view('templates/header', ['title' => 'Edit User']);
        $this->view('users/edit', $data);
        $this->view('templates/footer');
    }

    public function update($id)
    {
        $username = $_POST['username'];
        $password = $_POST['password'];
        $role = $_POST['role'];

        $userModel = $this->model('UserModel');

        // Prepare data. If password is empty, it won't be updated in model logic if handled there
        // My UserModel logic handles empty password check
        $data = [
            'username' => $username,
            'password' => !empty($password) ? password_hash($password, PASSWORD_DEFAULT) : '',
            'role' => $role
        ];

        $userModel->update($id, $data);
        header('Location: ' . BASE_URL . '/users');
    }

    public function delete($id)
    {
        // Prevent deleting self?
        if ($_SESSION['user_id'] == $id) {
            header('Location: ' . BASE_URL . '/users?error=Cannot delete yourself');
            exit;
        }

        $userModel = $this->model('UserModel');
        $userModel->delete($id);
        header('Location: ' . BASE_URL . '/users');
    }
}
