<?php

namespace App\Controllers;

use App\Core\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Dashboard',
            'counts' => [
                'students' => 0,
                'classes' => 0,
                'subjects' => 0
            ]
        ];

        // Fetch counts
        $db = new \App\Core\Database();

        $res = $db->query("SELECT COUNT(*) as count FROM students");
        $data['counts']['students'] = $res->fetch_assoc()['count'];

        $res = $db->query("SELECT COUNT(*) as count FROM classes");
        $data['counts']['classes'] = $res->fetch_assoc()['count'];

        $res = $db->query("SELECT COUNT(*) as count FROM subjects");
        $data['counts']['subjects'] = $res->fetch_assoc()['count'];

        $res = $db->query("SELECT COUNT(*) as count FROM teachers");
        $data['counts']['teachers'] = $res->fetch_assoc()['count'];

        // Attendance Today
        $today = date('Y-m-d');
        $attSql = "SELECT status, COUNT(*) as count FROM attendance WHERE date = '$today' GROUP BY status";
        $attRes = $db->query($attSql);
        $attendance = ['Hadir' => 0, 'Sakit' => 0, 'Izin' => 0, 'Alpa' => 0];
        while ($row = $attRes->fetch_assoc()) {
            $attendance[$row['status']] = $row['count'];
        }
        $data['attendance_today'] = $attendance;

        // Points Distribution (All Time)
        $pointSql = "SELECT pr.type, SUM(pr.points) as total 
                     FROM student_points sp 
                     JOIN point_rules pr ON sp.point_rule_id = pr.id 
                     GROUP BY pr.type";
        $pointRes = $db->query($pointSql);
        $points = ['PELANGGARAN' => 0, 'PRESTASI' => 0];
        while ($row = $pointRes->fetch_assoc()) {
            $points[$row['type']] = $row['total'];
        }
        $data['points_summary'] = $points;

        $this->view('templates/header', $data);
        $this->view('dashboard/index', $data);
        $this->view('templates/footer');
    }
}
