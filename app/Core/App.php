<?php

namespace App\Core;

class App
{
    protected $controller = 'DashboardController';
    protected $method = 'index';
    protected $params = [];

    public function __construct()
    {
        $url = $this->parseUrl();

        // Check if controller exists
        if (isset($url[0])) {
            // Convert kebab-case or snake_case to PascalCase
            // e.g., lesson-hours -> LessonHours, class_subjects -> ClassSubjects
            $u = str_replace(['-', '_'], ' ', $url[0]);
            $u = ucwords($u);
            $u = str_replace(' ', '', $u);

            if (file_exists('../app/Controllers/' . $u . 'Controller.php')) {
                $this->controller = $u . 'Controller';
                unset($url[0]);
            }
        }

        require_once '../app/Controllers/' . $this->controller . '.php';

        // Instantiate controller class (e.g., new \App\Controllers\DashboardController)
        $controllerName = 'App\\Controllers\\' . $this->controller;
        $this->controller = new $controllerName;

        // Check for method
        if (isset($url[1])) {
            if (method_exists($this->controller, $url[1])) {
                $this->method = $url[1];
                unset($url[1]);
            }
        }

        $this->params = $url ? array_values($url) : [];

        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    public function parseUrl()
    {
        if (isset($_GET['url'])) {
            return explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL));
        }
        return [];
    }
}
