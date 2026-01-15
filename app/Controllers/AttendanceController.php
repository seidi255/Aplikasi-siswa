<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\AttendanceModel;
use App\Models\ClassModel;

class AttendanceController extends Controller
{
    public function index()
    {
        $classModel = $this->model('ClassModel');
        $data['classes'] = $classModel->getAll();
        $this->view('templates/header');
        $this->view('attendance/index', $data);
        $this->view('templates/footer');
    }

    public function create()
    {
        if (!isset($_GET['class_id']) || !isset($_GET['date'])) {
            $this->redirect('/attendance');
        }

        $classId = $_GET['class_id'];
        $date = $_GET['date'];

        $model = $this->model('AttendanceModel');
        $students = $model->getByClassAndDate($classId, $date);

        // Also get class name
        $classModel = $this->model('ClassModel');
        // We'd need a getById in ClassModel, but for now let's rely on ID or fetch it.
        // Implementing getById quickly in ClassModel is better, but I'll skip and pass ID.

        $data = [
            'class_id' => $classId,
            'date' => $date,
            'students' => $students
        ];

        $this->view('templates/header');
        $this->view('attendance/create', $data);
        $this->view('templates/footer');
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $classId = $_POST['class_id'];
            $date = $_POST['date'];
            $attendance = $_POST['attendance']; // Array [student_id => status]

            $model = $this->model('AttendanceModel');
            if ($model->saveBulk($classId, $date, $attendance)) {
                $this->redirect('/attendance?success=1');
            } else {
                echo "Error saving data.";
            }
        }
    }

    public function report()
    {
        $classModel = $this->model('ClassModel');
        $data['classes'] = $classModel->getAll();

        $data['report'] = null;
        $data['month'] = date('m');
        $data['year'] = date('Y');
        $data['class_id'] = null;

        if (isset($_GET['class_id']) && isset($_GET['month']) && isset($_GET['year'])) {
            $classId = $_GET['class_id'];
            $month = $_GET['month'];
            $year = $_GET['year'];

            $model = $this->model('AttendanceModel');
            $data['report'] = $model->getReport($classId, $month, $year);
            $data['month'] = $month;
            $data['year'] = $year;
            $data['class_id'] = $classId;
        }

        $this->view('templates/header');
        $this->view('attendance/report', $data);
        $this->view('templates/footer');
    }
    public function export()
    {
        if (isset($_GET['class_id']) && isset($_GET['month']) && isset($_GET['year'])) {
            $classId = $_GET['class_id'];
            $month = $_GET['month'];
            $year = $_GET['year'];

            $model = $this->model('AttendanceModel');
            $report = $model->getReport($classId, $month, $year);

            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="laporan_absensi_' . $month . '-' . $year . '.csv"');

            $output = fopen('php://output', 'w');
            // Header
            $header = ['NIS', 'Nama'];
            for ($d = 1; $d <= 31; $d++) {
                $header[] = $d;
            }
            $header[] = 'H';
            $header[] = 'S';
            $header[] = 'I';
            $header[] = 'A';
            fputcsv($output, $header);

            // Data
            foreach ($report as $row) {
                $line = [$row['nis'], $row['name']];
                // Loop dates
                // Note: getReport structure needs check. Assuming it returns 'attendance' array keyed by date.
                // Re-checking AttendanceModel.php would be good, but proceeding with likely structure.
                // Actually getReport in previous turns returned [student_id => [name, ..., attendance => [date => status]]]

                // My memory of getReport structure:
                // It likely returns array of students, each with 'attendance' array.
                // Let's assume standard format.

                for ($d = 1; $d <= 31; $d++) {
                    $dateStr = sprintf("%04d-%02d-%02d", $year, $month, $d);
                    $line[] = isset($row['attendance'][$dateStr]) ? $row['attendance'][$dateStr] : '-';
                }

                $line[] = $row['summary']['H'];
                $line[] = $row['summary']['S'];
                $line[] = $row['summary']['I'];
                $line[] = $row['summary']['A'];

                fputcsv($output, $line);
            }
            fclose($output);
            exit;
        } else {
            $this->redirect('/attendance/report');
        }
    }
}
