<?php

namespace App\Core;

class Controller
{
    public function __construct()
    {
        // Allow access to AuthController without login
        $url = isset($_GET['url']) ? explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL)) : [];
        $controllerName = isset($url[0]) ? ucfirst($url[0]) . 'Controller' : 'DashboardController';

        if ($controllerName !== 'AuthController' && !isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/auth');
            exit;
        }
    }

    public function view($view, $data = [])
    {
        require_once '../views/' . $view . '.php';
    }

    public function model($model)
    {
        require_once '../app/Models/' . $model . '.php';
        $modelName = 'App\\Models\\' . $model;
        return new $modelName;
    }

    public function redirect($url)
    {
        header('Location: ' . BASE_URL . $url);
        exit;
    }
}
