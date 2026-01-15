<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\ClassSubjectModel;
use App\Models\ClassModel;
use App\Models\SubjectModel;
use App\Models\TeacherModel;

class ClassSubjectsController extends Controller
{
    private $classSubjectModel;
    private $classModel;
    private $subjectModel;
    private $teacherModel;

    public function __construct()
    {
        parent::__construct();
        $this->classSubjectModel = new ClassSubjectModel();
        $this->classModel = new ClassModel();
        $this->subjectModel = new SubjectModel();
        $this->teacherModel = new TeacherModel();
    }

    public function index()
    {
        // List all classes to select one for management
        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        $limit = 10;
        $offset = ($page - 1) * $limit;
        $search = isset($_GET['search']) ? $_GET['search'] : '';

        $classes = $this->classModel->getAll($limit, $offset, $search);
        // We reuse ClassModel content but we might want to check if they have subjects assigned count

        // For simplicity, just listing classes similar to Class Index but for "Manage Subjects" action
        $totalClasses = $this->classModel->countAll($search);
        $totalPages = ceil($totalClasses / $limit);

        $data = [
            'classes' => $classes,
            'pagination' => [
                'page' => $page,
                'total_pages' => $totalPages,
                'search' => $search
            ]
        ];

        $this->view('templates/header', $data);
        $this->view('class_subjects/index', $data);
        $this->view('templates/footer');
    }

    public function manage($classId)
    {
        $class = $this->classModel->getById($classId);
        if (!$class) {
            $this->redirect('/class_subjects');
            exit;
        }

        $assignedSubjects = $this->classSubjectModel->getByClass($classId);

        // Get all subjects and teachers for dropdowns
        // Limit is high to get all for selection
        $allSubjects = $this->subjectModel->getAll(1000, 0, '');
        $allTeachers = $this->teacherModel->getAll('', 1000, 0);

        $data = [
            'class' => $class,
            'assigned' => $assignedSubjects,
            'subjects' => $allSubjects,
            'teachers' => $allTeachers
        ];

        $this->view('templates/header', $data);
        $this->view('class_subjects/manage', $data);
        $this->view('templates/footer');
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $classId = $_POST['class_id'];
            $subjectId = $_POST['subject_id'];
            $teacherId = $_POST['teacher_id'];

            if ($this->classSubjectModel->assign($classId, $subjectId, $teacherId)) {
                $this->redirect('/class_subjects/manage/' . $classId);
            } else {
                // Ideally show error message (e.g. subject already assigned)
                // For now just redirect back
                $this->redirect('/class_subjects/manage/' . $classId);
            }
        }
    }

    public function delete($id)
    {
        // Need to know class_id to redirect back
        // We can fetch it first or pass it via GET. Let's fetch it.
        // Or simpler: We don't implement fetch in model for single item yet.
        // Let's rely on HTTP_REFERER or just redirect to Index if unsure.

        // Actually, let's just delete. If we want to redirect back to manage, we need class_id.
        // I'll grab class_id from the record before deleting if I need it, but creating a getById in ClassSubjectModel is better.
        // Shortpath: Just delete and redirect to Referer.

        if ($this->classSubjectModel->delete($id)) {
            header('Location: ' . $_SERVER['HTTP_REFERER']);
            exit;
        } else {
            echo "Error deleting assignment.";
        }
    }
}
