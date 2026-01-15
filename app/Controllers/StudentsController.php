<?php

namespace App\Controllers;

use App\Core\Controller;

class StudentsController extends Controller
{
    public function index()
    {
        $model = $this->model('StudentModel');
        $classModel = $this->model('ClassModel');

        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        $search = isset($_GET['search']) ? $_GET['search'] : '';
        $class_id = isset($_GET['class_id']) ? $_GET['class_id'] : '';
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $totalItems = $model->countAll($search, $class_id);
        $totalPages = ceil($totalItems / $limit);

        $data = [
            'title' => 'Manage Students',
            'students' => $model->getAll($limit, $offset, $search, $class_id),
            'classes' => $classModel->getAll(), // For filter dropdown
            'pagination' => [
                'page' => $page,
                'total_pages' => $totalPages,
                'search' => $search,
                'class_id' => $class_id
            ]
        ];
        $this->view('templates/header', $data);
        $this->view('students/index', $data);
        $this->view('templates/footer');
    }

    public function create()
    {
        $classModel = $this->model('ClassModel');
        $data = [
            'title' => 'Add Student',
            'classes' => $classModel->getAll()
        ];

        $this->view('templates/header', $data);
        $this->view('students/create', $data);
        $this->view('templates/footer');
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $model = $this->model('StudentModel');
            $data = $_POST;

            // Handle Photo Upload
            if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
                $uploadDir = 'public/uploads/students/';
                if (!is_dir($uploadDir))
                    mkdir($uploadDir, 0777, true);

                $fileName = time() . '_' . basename($_FILES['photo']['name']);
                $targetPath = $uploadDir . $fileName;

                if (move_uploaded_file($_FILES['photo']['tmp_name'], $targetPath)) {
                    $data['photo'] = $fileName;
                }
            }

            if ($model->add($data)) {
                $this->redirect('/students');
            }
        }
    }

    public function edit($id)
    {
        $studentModel = $this->model('StudentModel');
        $classModel = $this->model('ClassModel');
        $data = [
            'title' => 'Edit Student',
            'student' => $studentModel->getById($id),
            'classes' => $classModel->getAll()
        ];
        $this->view('templates/header', $data);
        $this->view('students/edit', $data);
        $this->view('templates/footer');
    }

    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $model = $this->model('StudentModel');
            $data = $_POST;

            // Handle Photo Upload
            if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
                $uploadDir = 'public/uploads/students/';
                if (!is_dir($uploadDir))
                    mkdir($uploadDir, 0777, true);

                $fileName = time() . '_' . basename($_FILES['photo']['name']);
                $targetPath = $uploadDir . $fileName;

                if (move_uploaded_file($_FILES['photo']['tmp_name'], $targetPath)) {
                    // Delete old photo
                    $student = $model->getById($id);
                    if ($student['photo'] && file_exists($uploadDir . $student['photo'])) {
                        unlink($uploadDir . $student['photo']);
                    }
                    $data['photo'] = $fileName;
                }
            } else {
                // Keep old photo if new one not uploaded
                //$data['photo'] = ... (model handles this check) 
            }

            if ($model->update($id, $data)) {
                $this->redirect('/students');
            }
        }
    }

    public function delete($id)
    {
        $model = $this->model('StudentModel');
        // Delete photo
        $student = $model->getById($id);
        if ($student['photo']) {
            $filePath = 'public/uploads/students/' . $student['photo'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        $model->delete($id);
        $this->redirect('/students');
    }
}
