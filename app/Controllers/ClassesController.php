<?php

namespace App\Controllers;

use App\Core\Controller;

class ClassesController extends Controller
{
    public function index()
    {
        $model = $this->model('ClassModel');

        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        $search = isset($_GET['search']) ? $_GET['search'] : '';
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $totalItems = $model->countAll($search);
        $totalPages = ceil($totalItems / $limit);

        $data = [
            'title' => 'Manage Classes',
            'classes' => $model->getAll($limit, $offset, $search),
            'pagination' => [
                'page' => $page,
                'total_pages' => $totalPages,
                'search' => $search
            ]
        ];
        $this->view('templates/header', $data);
        $this->view('classes/index', $data);
        $this->view('templates/footer');
    }

    public function create()
    {
        $data = ['title' => 'Add Class'];
        $this->view('templates/header', $data);
        $this->view('classes/create', $data);
        $this->view('templates/footer');
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $model = $this->model('ClassModel');
            $newClassId = $model->add($_POST);
            if ($newClassId) {
                $this->redirect('/class_subjects/manage/' . $newClassId);
            } else {
                // Handle error
            }
        }
    }

    public function edit($id)
    {
        $model = $this->model('ClassModel');
        $data = [
            'title' => 'Edit Class',
            'class' => $model->getById($id)
        ];
        $this->view('templates/header', $data);
        $this->view('classes/edit', $data);
        $this->view('templates/footer');
    }

    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $model = $this->model('ClassModel');
            if ($model->update($id, $_POST)) {
                $this->redirect('/classes');
            }
        }
    }

    public function delete($id)
    {
        $model = $this->model('ClassModel');
        $model->delete($id);
        $this->redirect('/classes');
    }
}
