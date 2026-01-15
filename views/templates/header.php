<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Management App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
    <style>
        .sidebar {
            height: 100vh;
            background-color: #212529 !important;
            color: white;
            overflow-y: auto;
            position: sticky;
            top: 0;
            border-right: 1px solid #495057;
        }

        .list-group-item-action:hover {
            filter: brightness(1.1);
        }

        main {
            padding: 20px;
        }
    </style>
</head>

<body>
    <div class="d-flex">
        <div class="sidebar col-md-2 d-none d-md-block p-0">
            <div class="d-flex align-items-center p-3 text-white border-bottom border-secondary"
                style="background-color: #212529;">
                <h4 class="mb-0 fw-bold">SMART SCHOOL</h4>
            </div>

            <div class="list-group list-group-flush">
                <a href="<?= BASE_URL ?>/dashboard"
                    class="list-group-item list-group-item-action bg-dark text-white border-bottom-0 py-3">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>

                <!-- Data Master -->
                <a class="list-group-item list-group-item-action bg-dark text-white border-bottom-0 py-3 d-flex justify-content-between align-items-center"
                    data-bs-toggle="collapse" href="#dataMasterSubmenu">
                    <div><i class="bi bi-folder me-2"></i> Data Master</div>
                    <i class="bi bi-chevron-down small"></i>
                </a>
                <div class="collapse" id="dataMasterSubmenu" style="background-color: #2c3034;">
                    <a href="<?= BASE_URL ?>/students"
                        class="list-group-item list-group-item-action bg-transparent text-white border-0 ps-5 py-2 small">Data
                        Siswa</a>
                    <a href="<?= BASE_URL ?>/teachers"
                        class="list-group-item list-group-item-action bg-transparent text-white border-0 ps-5 py-2 small">Data
                        Guru</a>
                    <a href="<?= BASE_URL ?>/classes"
                        class="list-group-item list-group-item-action bg-transparent text-white border-0 ps-5 py-2 small">Data
                        Kelas</a>
                    <a href="<?= BASE_URL ?>/subjects"
                        class="list-group-item list-group-item-action bg-transparent text-white border-0 ps-5 py-2 small">Mata
                        Pelajaran</a>
                    <a href="<?= BASE_URL ?>/rooms"
                        class="list-group-item list-group-item-action bg-transparent text-white border-0 ps-5 py-2 small">Manajemen
                        Ruangan</a>
                    <a href="<?= BASE_URL ?>/lesson-hours"
                        class="list-group-item list-group-item-action bg-transparent text-white border-0 ps-5 py-2 small">Pengaturan
                        Jam</a>
                    <a href="<?= BASE_URL ?>/points/rules"
                        class="list-group-item list-group-item-action bg-transparent text-white border-0 ps-5 py-2 small">Aturan
                        Poin</a>
                </div>

                <!-- Menu Transaksi -->
                <a class="list-group-item list-group-item-action bg-dark text-white border-bottom-0 py-3 d-flex justify-content-between align-items-center"
                    data-bs-toggle="collapse" href="#transaksiSubmenu">
                    <div><i class="bi bi-cart me-2"></i> Menu Transaksi</div>
                    <i class="bi bi-chevron-down small"></i>
                </a>
                <div class="collapse" id="transaksiSubmenu" style="background-color: #2c3034;">
                    <a href="<?= BASE_URL ?>/class_subjects"
                        class="list-group-item list-group-item-action bg-transparent text-white border-0 ps-5 py-2 small">Set
                        Mapel Kelas</a>
                    <a href="<?= BASE_URL ?>/schedules"
                        class="list-group-item list-group-item-action bg-transparent text-white border-0 ps-5 py-2 small">Jadwal
                        Pelajaran</a>
                    <a href="<?= BASE_URL ?>/attendance"
                        class="list-group-item list-group-item-action bg-transparent text-white border-0 ps-5 py-2 small">Input
                        Absensi</a>
                    <a href="<?= BASE_URL ?>/points"
                        class="list-group-item list-group-item-action bg-transparent text-white border-0 ps-5 py-2 small">Input
                        Poin Siswa</a>
                </div>

                <!-- Laporan -->
                <a class="list-group-item list-group-item-action bg-dark text-white border-bottom-0 py-3 d-flex justify-content-between align-items-center"
                    data-bs-toggle="collapse" href="#laporanSubmenu">
                    <div><i class="bi bi-file-earmark-text me-2"></i> Laporan</div>
                    <i class="bi bi-chevron-down small"></i>
                </a>
                <div class="collapse" id="laporanSubmenu" style="background-color: #2c3034;">
                    <a href="<?= BASE_URL ?>/reports"
                        class="list-group-item list-group-item-action bg-transparent text-white border-0 ps-5 py-2 small">Pusat
                        Laporan</a>
                </div>

                <!-- Administrator (Admin Only) -->
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                    <a class="list-group-item list-group-item-action bg-dark text-white border-bottom-0 py-3 d-flex justify-content-between align-items-center"
                        data-bs-toggle="collapse" href="#adminSubmenu">
                        <div><i class="bi bi-shield-lock me-2"></i> Administrator</div>
                        <i class="bi bi-chevron-down small"></i>
                    </a>
                    <div class="collapse" id="adminSubmenu" style="background-color: #2c3034;">
                        <a href="<?= BASE_URL ?>/users"
                            class="list-group-item list-group-item-action bg-transparent text-white border-0 ps-5 py-2 small">Kelola
                            Akun</a>
                    </div>
                <?php endif; ?>

                <a href="<?= BASE_URL ?>/auth/logout"
                    class="list-group-item list-group-item-action bg-dark text-danger border-bottom-0 py-3 mt-3">
                    <i class="bi bi-box-arrow-right me-2"></i> Keluar
                </a>
            </div>
        </div>
        <div class="col-md-10 col-12">
            <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4 shadow-sm">
                <div class="container-fluid">
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#sidebarMenu">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <span class="navbar-brand mb-0 h1 ps-3">School Management</span>
                </div>
            </nav>
            <main>