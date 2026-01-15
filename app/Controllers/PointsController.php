<?php

namespace App\Controllers;

use App\Core\Controller;

class PointsController extends Controller
{
    public function index()
    {
        // Summary View
        $classModel = $this->model('ClassModel');
        $spModel = $this->model('StudentPointModel');

        $classId = isset($_GET['class_id']) ? $_GET['class_id'] : '';

        $data = [
            'title' => 'Poin Siswa',
            'classes' => $classModel->getAll(),
            'class_id' => $classId,
            'students' => $spModel->getSummaryWithStudents($classId)
        ];

        $this->view('templates/header', $data);
        $this->view('points/index', $data);
        $this->view('templates/footer');
    }

    public function rules()
    {
        // Master Data View
        $model = $this->model('PointRuleModel');
        $data = [
            'title' => 'Aturan Poin',
            'rules' => $model->getAll()
        ];
        $this->view('templates/header', $data);
        $this->view('points/rules', $data);
        $this->view('templates/footer');
    }

    public function storeRule()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $model = $this->model('PointRuleModel');
            if ($model->add($_POST)) {
                $this->redirect('/points/rules');
            }
        }
    }

    public function deleteRule($id)
    {
        $model = $this->model('PointRuleModel');
        $model->delete($id);
        $this->redirect('/points/rules');
    }

    public function create()
    {
        // Form to assign point
        $studentId = isset($_GET['student_id']) ? $_GET['student_id'] : '';
        $studentModel = $this->model('StudentModel');
        $ruleModel = $this->model('PointRuleModel');
        $spModel = $this->model('StudentPointModel'); // Restore this
        $classSubjectModel = $this->model('ClassSubjectModel');
        $student = $studentModel->getById($studentId);

        if (!$student) {
            $this->redirect('/points');
            return;
        }

        $assignedSubjects = $classSubjectModel->getByClass($student['class_id']);

        $data = [
            'title' => 'Input Poin: ' . $student['name'],
            'student' => $student,
            'rules' => $ruleModel->getAll(),
            'history' => $spModel->getByStudent($studentId),
            'subjects' => $assignedSubjects
        ];

        $this->view('templates/header', $data);
        $this->view('points/create', $data);
        $this->view('templates/footer');
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $model = $this->model('StudentPointModel');
            if ($model->addLog($_POST)) {
                // Redirect back to create page (history view)
                $this->redirect('/points/create?student_id=' . $_POST['student_id']);
            }
        }
    }

    public function delete($id)
    {
        $spModel = $this->model('StudentPointModel');
        // Logic to redirect back correctly is a bit tricky without knowing student_id.
        // Usually we fetch the record first or pass student_id in query.
        // For simplicity redirect to index or use referrer.
        $spModel->delete($id);

        if (isset($_SERVER['HTTP_REFERER'])) {
            header("Location: " . $_SERVER['HTTP_REFERER']);
        } else {
            $this->redirect('/points');
        }
    }

    public function export()
    {
        $classId = isset($_GET['class_id']) ? $_GET['class_id'] : '';
        $spModel = $this->model('StudentPointModel');
        $data = $spModel->getSummaryWithStudents($classId);

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="laporan_poin_' . date('Y-m-d') . '.csv"');

        $output = fopen('php://output', 'w');
        fputcsv($output, ['NIS', 'Nama Siswa', 'Kelas', 'Total Pelanggaran', 'Total Prestasi']);

        foreach ($data as $row) {
            fputcsv($output, [
                $row['nis'],
                $row['name'],
                $row['class_name'],
                $row['total_violation'],
                $row['total_achievement']
            ]);
        }
        fclose($output);
        exit;
    }
}
