<?php

namespace App\Controllers;

use App\Core\Controller;

class SubjectsController extends Controller
{
    public function index()
    {
        $model = $this->model('SubjectModel');

        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        $search = isset($_GET['search']) ? $_GET['search'] : '';
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $totalItems = $model->countAll($search);
        $totalPages = ceil($totalItems / $limit);

        $data = [
            'title' => 'Manage Subjects',
            'subjects' => $model->getAll($limit, $offset, $search),
            'pagination' => [
                'page' => $page,
                'total_pages' => $totalPages,
                'search' => $search
            ]
        ];
        $this->view('templates/header', $data);
        $this->view('subjects/index', $data);
        $this->view('templates/footer');
    }

    public function create()
    {
        $data = ['title' => 'Add Subject'];
        $this->view('templates/header', $data);
        $this->view('subjects/create', $data);
        $this->view('templates/footer');
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $model = $this->model('SubjectModel');
            if ($model->add($_POST)) {
                $this->redirect('/subjects');
            }
        }
    }

    public function edit($id)
    {
        $model = $this->model('SubjectModel');
        $data = [
            'title' => 'Edit Subject',
            'subject' => $model->getById($id)
        ];
        $this->view('templates/header', $data);
        $this->view('subjects/edit', $data);
        $this->view('templates/footer');
    }

    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $model = $this->model('SubjectModel');
            if ($model->update($id, $_POST)) {
                $this->redirect('/subjects');
            }
        }
    }

    public function delete($id)
    {
        $model = $this->model('SubjectModel');
        $model->delete($id);
        $this->redirect('/subjects');
    }
}
