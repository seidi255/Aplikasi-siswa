<div class="row">
    <div class="col-md-3 mb-3">
        <div class="card bg-primary text-white h-100">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-people-fill"></i> Students</h5>
                <h2 class="card-text">
                    <?= $data['counts']['students'] ?>
                </h2>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a href="<?= BASE_URL ?>/students" class="small text-white stretched-link">View Details</a>
                <div class="small text-white"><i class="bi bi-chevron-right"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-success text-white h-100">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-building"></i> Classes</h5>
                <h2 class="card-text">
                    <?= $data['counts']['classes'] ?>
                </h2>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a href="<?= BASE_URL ?>/classes" class="small text-white stretched-link">View Details</a>
                <div class="small text-white"><i class="bi bi-chevron-right"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-warning text-dark h-100">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-book-fill"></i> Subjects</h5>
                <h2 class="card-text">
                    <?= $data['counts']['subjects'] ?>
                </h2>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a href="<?= BASE_URL ?>/subjects" class="small text-dark stretched-link">View Details</a>
                <div class="small text-dark"><i class="bi bi-chevron-right"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-info text-white h-100">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-person-badge"></i> Teachers</h5>
                <h2 class="card-text">
                    <?= $data['counts']['teachers'] ?>
                </h2>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a href="<?= BASE_URL ?>/teachers" class="small text-white stretched-link">View Details</a>
                <div class="small text-white"><i class="bi bi-chevron-right"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <i class="bi bi-pie-chart"></i> Absensi Hari Ini (<?= date('d M Y') ?>)
            </div>
            <div class="card-body">
                <canvas id="attendanceChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <i class="bi bi-bar-chart"></i> Poin Siswa (Total)
            </div>
            <div class="card-body">
                <canvas id="pointsChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Attendance Chart
    const ctxAtt = document.getElementById('attendanceChart').getContext('2d');
    new Chart(ctxAtt, {
        type: 'pie',
        data: {
            labels: ['Hadir', 'Sakit', 'Izin', 'Alpa'],
            datasets: [{
                data: [
                    <?= $data['attendance_today']['Hadir'] ?>,
                    <?= $data['attendance_today']['Sakit'] ?>,
                    <?= $data['attendance_today']['Izin'] ?>,
                    <?= $data['attendance_today']['Alpa'] ?>
                ],
                backgroundColor: ['#198754', '#ffc107', '#0dcaf0', '#dc3545']
            }]
        }
    });

    // Points Chart
    const ctxPoints = document.getElementById('pointsChart').getContext('2d');
    new Chart(ctxPoints, {
        type: 'bar',
        data: {
            labels: ['Pelanggaran', 'Prestasi'],
            datasets: [{
                label: 'Total Poin',
                data: [
                    <?= $data['points_summary']['PELANGGARAN'] ?>,
                    <?= $data['points_summary']['PRESTASI'] ?>
                ],
                backgroundColor: ['#dc3545', '#198754']
            }]
        },
        options: {
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>