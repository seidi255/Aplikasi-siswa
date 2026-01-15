<div class="row mb-4">
    <div class="col-md-12">
        <h2 class="text-primary"><i class="bi bi-printer"></i> Pusat Laporan</h2>
        <p class="text-muted">Pilih jenis laporan yang ingin ditampilkan dan dicetak.</p>
    </div>
</div>

<div class="row">
    <!-- 1. Laporan Absensi -->
    <div class="col-md-6 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h5 class="card-title fw-bold">Laporan Absensi</h5>
                <p class="card-text text-muted">Rekapitulasi kehadiran siswa per kelas berdasarkan rentang tanggal
                    tertentu.</p>
                <a href="<?= BASE_URL ?>/reports/attendance" class="btn btn-primary"><i class="bi bi-eye"></i> Buka
                    Laporan</a>
            </div>
        </div>
    </div>

    <!-- 2. Laporan Poin Pelanggaran -->
    <div class="col-md-6 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h5 class="card-title fw-bold">Laporan Pelanggaran Siswa</h5>
                <p class="card-text text-muted">Daftar siswa yang memiliki poin pelanggaran beserta detail kasusnya.</p>
                <a href="<?= BASE_URL ?>/reports/violations" class="btn btn-primary"><i class="bi bi-eye"></i> Buka
                    Laporan</a>
            </div>
        </div>
    </div>

    <!-- 3. Laporan Poin Prestasi -->
    <div class="col-md-6 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h5 class="card-title fw-bold">Laporan Prestasi Siswa</h5>
                <p class="card-text text-muted">Daftar pencapaian dan prestasi siswa yang tercatat dalam sistem.</p>
                <a href="<?= BASE_URL ?>/reports/achievements" class="btn btn-primary"><i class="bi bi-eye"></i> Buka
                    Laporan</a>
            </div>
        </div>
    </div>

    <!-- 4. Data Siswa -->
    <div class="col-md-6 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h5 class="card-title fw-bold">Daftar Siswa Per Kelas</h5>
                <p class="card-text text-muted">Data lengkap siswa yang dikelompokkan berdasarkan kelas masing-masing.
                </p>
                <a href="<?= BASE_URL ?>/reports/students" class="btn btn-primary"><i class="bi bi-eye"></i> Buka
                    Laporan</a>
            </div>
        </div>
    </div>

    <!-- 5. Jadwal Pelajaran -->
    <div class="col-md-6 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h5 class="card-title fw-bold">Jadwal Pelajaran</h5>
                <p class="card-text text-muted">Jadwal kegiatan belajar mengajar mingguan untuk setiap kelas.</p>
                <a href="<?= BASE_URL ?>/reports/schedules" class="btn btn-primary"><i class="bi bi-eye"></i> Buka
                    Laporan</a>
            </div>
        </div>
    </div>

    <!-- 6. Data Guru -->
    <div class="col-md-6 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h5 class="card-title fw-bold">Data Guru Pengajar</h5>
                <p class="card-text text-muted">Daftar lengkap guru beserta NIP dan kontak yang terdaftar.</p>
                <a href="<?= BASE_URL ?>/reports/teachers" class="btn btn-primary"><i class="bi bi-eye"></i> Buka
                    Laporan</a>
            </div>
        </div>
    </div>

    <!-- 7. Sebaran Mata Pelajaran -->
    <div class="col-md-6 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h5 class="card-title fw-bold">Sebaran Mata Pelajaran</h5>
                <p class="card-text text-muted">Laporan distribusi mata pelajaran dan guru pengampunya.</p>
                <a href="<?= BASE_URL ?>/reports/subjects" class="btn btn-primary"><i class="bi bi-eye"></i> Buka
                    Laporan</a>
            </div>
        </div>
    </div>

    <!-- 8. Statistik Kelas -->
    <div class="col-md-6 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h5 class="card-title fw-bold">Statistik Kelas</h5>
                <p class="card-text text-muted">Data statistik jumlah siswa Laki-laki dan Perempuan per kelas.</p>
                <a href="<?= BASE_URL ?>/reports/stats" class="btn btn-primary"><i class="bi bi-eye"></i> Buka
                    Laporan</a>
            </div>
        </div>
    </div>

    <!-- 9. Daftar Ruangan -->
    <div class="col-md-6 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h5 class="card-title fw-bold">Daftar Ruangan</h5>
                <p class="card-text text-muted">Informasi fasilitas ruangan, tipe, dan kapasitas yang tersedia.</p>
                <a href="<?= BASE_URL ?>/reports/rooms" class="btn btn-primary"><i class="bi bi-eye"></i> Buka
                    Laporan</a>
            </div>
        </div>
    </div>

    <!-- 10. Jam Pelajaran -->
    <div class="col-md-6 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h5 class="card-title fw-bold">Daftar Jam Pelajaran</h5>
                <p class="card-text text-muted">Pengaturan waktu jam pelajaran dan jam istirahat yang berlaku.</p>
                <a href="<?= BASE_URL ?>/reports/hours" class="btn btn-primary"><i class="bi bi-eye"></i> Buka
                    Laporan</a>
            </div>
        </div>
    </div>
</div>