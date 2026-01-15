<?php

namespace App\Controllers;

use App\Core\Controller;

class ReportsController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Pusat Laporan'
        ];
        $this->view('templates/header', $data);
        $this->view('reports/index', $data);
        $this->view('templates/footer');
    }

    public function attendance()
    {
        $classModel = $this->model('ClassModel');
        $attendanceModel = $this->model('AttendanceModel');

        $month = $_GET['month'] ?? date('n');
        $year = $_GET['year'] ?? date('Y');
        $classId = $_GET['class_id'] ?? null;

        $reportData = [];
        $selectedClass = null;

        if ($classId) {
            $reportData = $attendanceModel->getReport($classId, $month, $year);
            $selectedClass = $classModel->getById($classId);
        }

        $data = [
            'title' => 'Laporan Absensi',
            'classes' => $classModel->getAll(1000, 0), // Get all classes
            'month' => $month,
            'year' => $year,
            'classId' => $classId,
            'reportData' => $reportData,
            'className' => $selectedClass ? $selectedClass['name'] : 'Semua Kelas'
        ];

        $this->view('templates/header', $data);
        $this->view('reports/attendance', $data);
        $this->view('templates/footer');
    }
    public function violations()
    {
        $this->pointsReport('PELANGGARAN', 'Laporan Pelanggaran Siswa', 'violations');
    }

    public function achievements()
    {
        $this->pointsReport('PRESTASI', 'Laporan Prestasi Siswa', 'achievements');
    }

    public function students()
    {
        $classModel = $this->model('ClassModel');
        $studentModel = $this->model('StudentModel');

        $classId = $_GET['class_id'] ?? null;
        $reportData = [];
        $selectedClass = null;

        if ($classId) {
            $reportData = $studentModel->getByClass($classId);
            $selectedClass = $classModel->getById($classId);
        }

        $data = [
            'title' => 'Laporan Data Siswa',
            'classes' => $classModel->getAll(1000, 0),
            'classId' => $classId,
            'reportData' => $reportData,
            'className' => $selectedClass ? $selectedClass['name'] : 'Semua Kelas'
        ];

        $this->view('templates/header', $data);
        $this->view('reports/students', $data);
        $this->view('templates/footer');
    }

    public function schedules()
    {
        $classModel = $this->model('ClassModel');
        $scheduleModel = $this->model('ScheduleModel');

        $classId = $_GET['class_id'] ?? null;
        $reportData = [];
        $selectedClass = null;

        if ($classId) {
            // Group by Day
            $rawSchedule = $scheduleModel->getByClass($classId);
            foreach ($rawSchedule as $row) {
                $reportData[$row['day']][] = $row;
            }
            $selectedClass = $classModel->getById($classId);
        }

        $data = [
            'title' => 'Laporan Jadwal Pelajaran',
            'classes' => $classModel->getAll(1000, 0),
            'classId' => $classId,
            'reportData' => $reportData,
            'className' => $selectedClass ? $selectedClass['name'] : 'Semua Kelas'
        ];

        $this->view('templates/header', $data);
        $this->view('reports/schedules', $data);
        $this->view('templates/footer');
    }

    public function teachers()
    {
        $teacherModel = $this->model('TeacherModel');
        $reportData = $teacherModel->getAll('', 1000, 0);

        $data = [
            'title' => 'Laporan Data Guru',
            'reportData' => $reportData
        ];

        $this->view('templates/header', $data);
        $this->view('reports/teachers', $data);
        $this->view('templates/footer');
    }

    public function subjects()
    {
        $classModel = $this->model('ClassModel');
        $classSubjectModel = $this->model('ClassSubjectModel');

        $classId = $_GET['class_id'] ?? null;
        $reportData = [];
        $selectedClass = null;

        if ($classId) {
            $reportData = $classSubjectModel->getByClass($classId);
            $selectedClass = $classModel->getById($classId);
        }

        $data = [
            'title' => 'Laporan Sebaran Mata Pelajaran',
            'classes' => $classModel->getAll(1000, 0),
            'classId' => $classId,
            'reportData' => $reportData,
            'className' => $selectedClass ? $selectedClass['name'] : 'Semua Kelas'
        ];

        $this->view('templates/header', $data);
        $this->view('reports/subjects', $data);
        $this->view('templates/footer');
    }

    public function stats()
    {
        $classModel = $this->model('ClassModel');
        $reportData = $classModel->getStats();

        $data = [
            'title' => 'Laporan Statistik Kelas',
            'reportData' => $reportData
        ];

        $this->view('templates/header', $data);
        $this->view('reports/stats', $data);
        $this->view('templates/footer');
    }

    public function rooms()
    {
        $roomModel = $this->model('RoomModel');
        $reportData = $roomModel->getAll();

        $data = [
            'title' => 'Laporan Daftar Ruangan',
            'reportData' => $reportData
        ];

        $this->view('templates/header', $data);
        $this->view('reports/rooms', $data);
        $this->view('templates/footer');
    }

    public function hours()
    {
        $hourModel = $this->model('LessonHourModel');
        $reportData = $hourModel->getAll(); // Assuming getAll exists or I need to add it

        $data = [
            'title' => 'Laporan Jam Pelajaran',
            'reportData' => $reportData
        ];

        $this->view('templates/header', $data);
        $this->view('reports/hours', $data);
        $this->view('templates/footer');
    }

    private function pointsReport($type, $title, $view)
    {
        $classModel = $this->model('ClassModel');
        $pointModel = $this->model('StudentPointModel');

        $classId = $_GET['class_id'] ?? null;
        $reportData = [];
        $selectedClass = null;

        if ($classId) {
            $reportData = $pointModel->getDetailsByType($classId, $type);
            $selectedClass = $classModel->getById($classId);
        }

        $data = [
            'title' => $title,
            'classes' => $classModel->getAll(1000, 0),
            'classId' => $classId,
            'reportData' => $reportData,
            'className' => $selectedClass ? $selectedClass['name'] : 'Semua Kelas',
            'reportType' => $type
        ];

        $this->view('templates/header', $data);
        $this->view('reports/' . $view, $data); // We can reuse a view or have specific ones
        $this->view('templates/footer');
    }
}
