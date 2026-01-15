<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\TeacherModel;

class TeachersController extends Controller
{
    private $teacherModel;

    public function __construct()
    {
        parent::__construct();
        $this->teacherModel = new TeacherModel();
    }

    public function index()
    {
        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        $limit = 10;
        $offset = ($page - 1) * $limit;
        $search = isset($_GET['search']) ? $_GET['search'] : '';

        $teachers = $this->teacherModel->getAll($search, $limit, $offset);
        $totalTeachers = $this->teacherModel->countAll($search);
        $totalPages = ceil($totalTeachers / $limit);

        $data = [
            'teachers' => $teachers,
            'pagination' => [
                'page' => $page,
                'total_pages' => $totalPages,
                'search' => $search
            ]
        ];

        $this->view('templates/header', $data);
        $this->view('teachers/index', $data);
        $this->view('templates/footer');
    }

    public function create()
    {
        $this->view('templates/header');
        $this->view('teachers/create');
        $this->view('templates/footer');
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'nip' => $_POST['nip'],
                'name' => $_POST['name'],
                'phone' => $_POST['phone']
            ];

            if ($this->teacherModel->add($data)) {
                $this->redirect('/teachers');
            } else {
                echo "Error adding teacher.";
            }
        }
    }

    public function edit($id)
    {
        $teacher = $this->teacherModel->getById($id);
        $data = ['teacher' => $teacher];
        $this->view('templates/header', $data);
        $this->view('teachers/edit', $data);
        $this->view('templates/footer');
    }

    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'nip' => $_POST['nip'],
                'name' => $_POST['name'],
                'phone' => $_POST['phone']
            ];

            if ($this->teacherModel->update($id, $data)) {
                $this->redirect('/teachers');
            } else {
                echo "Error updating teacher.";
            }
        }
    }

    public function delete($id)
    {
        if ($this->teacherModel->delete($id)) {
            $this->redirect('/teachers');
        } else {
            echo "Error deleting teacher.";
        }
    }
}
