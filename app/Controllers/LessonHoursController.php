<?php

namespace App\Controllers;

use App\Core\Controller;

class LessonHoursController extends Controller
{
    public function index()
    {
        $model = $this->model('LessonHourModel');
        $data = [
            'title' => 'Manage Lesson Hours',
            'lesson_hours' => $model->getAll()
        ];
        $this->view('templates/header', $data);
        $this->view('lesson_hours/index', $data);
        $this->view('templates/footer');
    }

    public function create()
    {
        $data = [
            'title' => 'Add Lesson Hour'
        ];
        $this->view('templates/header', $data);
        $this->view('lesson_hours/create', $data);
        $this->view('templates/footer');
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $model = $this->model('LessonHourModel');
            if ($model->add($_POST)) {
                $this->redirect('/lesson-hours');
            }
        }
    }

    public function edit($id)
    {
        $model = $this->model('LessonHourModel');
        $data = [
            'title' => 'Edit Lesson Hour',
            'lesson_hour' => $model->getById($id)
        ];
        $this->view('templates/header', $data);
        $this->view('lesson_hours/edit', $data);
        $this->view('templates/footer');
    }

    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $model = $this->model('LessonHourModel');
            if ($model->update($id, $_POST)) {
                $this->redirect('/lesson-hours');
            }
        }
    }

    public function delete($id)
    {
        $model = $this->model('LessonHourModel');
        $model->delete($id);
        $this->redirect('/lesson-hours');
    }
}
