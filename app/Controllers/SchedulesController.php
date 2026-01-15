<?php

namespace App\Controllers;

use App\Core\Controller;

class SchedulesController extends Controller
{
    public function index()
    {
        $classModel = $this->model('ClassModel');
        $scheduleModel = $this->model('ScheduleModel');
        $lessonHourModel = $this->model('LessonHourModel');

        $classId = isset($_GET['class_id']) ? $_GET['class_id'] : '';

        $schedules = [];
        $lessonHours = $lessonHourModel->getAll(); // Need this for grid row headers

        if ($classId) {
            $rawSchedules = $scheduleModel->getByClass($classId);
            // Transform to easier structure [lesson_hour_id][day] = details
            foreach ($rawSchedules as $sch) {
                $schedules[$sch['lesson_hour_id']][$sch['day']] = $sch;
            }
        }

        $data = [
            'title' => 'Jadwal Pelajaran',
            'classes' => $classModel->getAll(),
            'class_id' => $classId,
            'schedules' => $schedules,
            'lesson_hours' => $lessonHours,
            'days' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu']
        ];

        $this->view('templates/header', $data);
        $this->view('schedules/index', $data);
        $this->view('templates/footer');
    }

    public function manage()
    {
        // Simple page to add schedule items
        $classId = isset($_GET['class_id']) ? $_GET['class_id'] : '';
        if (!$classId) {
            $this->redirect('/schedules');
            return;
        }

        $classModel = $this->model('ClassModel');
        $classSubjectModel = $this->model('ClassSubjectModel');
        $lessonHourModel = $this->model('LessonHourModel');
        $scheduleModel = $this->model('ScheduleModel');
        $roomModel = $this->model('RoomModel');

        $data = [
            'title' => 'Atur Jadwal',
            'class' => $classModel->getById($classId),
            'class_subjects' => $classSubjectModel->getByClass($classId),
            'lesson_hours' => $lessonHourModel->getAll(),
            'rooms' => $roomModel->getAll(),
            'existing_schedules' => $scheduleModel->getByClass($classId),
            'days' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu']
        ];

        $this->view('templates/header', $data);
        $this->view('schedules/manage', $data);
        $this->view('templates/footer');
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $scheduleModel = $this->model('ScheduleModel');

            // Validation: Check if slot occupied
            // Note: need class_id to check occupation. We can get it from class_subject_id usually, 
            // but for verify check we might need to lookup.
            // For now, let's assume UI handles some, and we check model.

            // To simplify, we trust the input for now or add check later.
            // But wait, we need class_id to check duplicate. 
            // We can get classId from the form (hidden input) or query class_subjects.

            if ($scheduleModel->add($_POST)) {
                // Success
            }

            $this->redirect('/schedules/manage?class_id=' . $_POST['class_id']);
        }
    }

    public function delete($id)
    {
        $scheduleModel = $this->model('ScheduleModel');
        $classId = isset($_GET['class_id']) ? $_GET['class_id'] : '';
        $scheduleModel->delete($id);

        if ($classId) {
            $this->redirect('/schedules/manage?class_id=' . $classId);
        } else {
            $this->redirect('/schedules');
        }
    }
}
