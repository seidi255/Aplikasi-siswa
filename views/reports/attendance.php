<?php
// Capture the content for the print layout
ob_start();
?>

<div class="row mb-4">
    <div class="col-12">
        <!-- Filter Form (No Print) -->
        <div class="card no-print shadow-sm mb-4">
            <div class="card-body">
                <form action="" method="GET" class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label">Kelas</label>
                        <select name="class_id" class="form-select" required>
                            <option value="">-- Pilih Kelas --</option>
                            <?php foreach ($data['classes'] as $class): ?>
                                <option value="<?= $class['id'] ?>" <?= $data['classId'] == $class['id'] ? 'selected' : '' ?>>
                                    <?= $class['name'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Bulan</label>
                        <select name="month" class="form-select">
                            <?php
                            $months = [
                                1 => 'Januari',
                                2 => 'Februari',
                                3 => 'Maret',
                                4 => 'April',
                                5 => 'Mei',
                                6 => 'Juni',
                                7 => 'Juli',
                                8 => 'Agustus',
                                9 => 'September',
                                10 => 'Oktober',
                                11 => 'November',
                                12 => 'Desember'
                            ];
                            foreach ($months as $num => $name): ?>
                                <option value="<?= $num ?>" <?= $data['month'] == $num ? 'selected' : '' ?>>
                                    <?= $name ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Tahun</label>
                        <select name="year" class="form-select">
                            <?php for ($y = date('Y'); $y >= date('Y') - 5; $y--): ?>
                                <option value="<?= $y ?>" <?= $data['year'] == $y ? 'selected' : '' ?>>
                                    <?= $y ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-filter"></i> Tampilkan</button>
                        <a href="<?= BASE_URL ?>/reports" class="btn btn-secondary ms-2"><i
                                class="bi bi-arrow-left"></i> Kembali</a>
                    </div>
                </form>
            </div>
        </div>

        <?php if ($data['classId']): ?>
            <!-- Report Header info for Print (Hidden on Screen if desired, or handled by layout) -->
            <!-- But we want specific subtitle for this report -->
            <?php
            $monthName = $months[$data['month']];
            $reportTitle = "LAPORAN PRESENSI SISWA";
            $reportSubtitle = "Kelas: {$data['className']} | Periode: $monthName {$data['year']}";
            ?>

            <!-- Data Table -->
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">No</th>
                        <th width="15%">NIS</th>
                        <th width="30%">Nama Siswa</th>
                        <th width="10%">Hadir</th>
                        <th width="10%">Izin</th>
                        <th width="10%">Sakit</th>
                        <th width="10%">Alpha</th>
                        <th width="10%">Total Absen</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data['reportData'])): ?>
                        <tr>
                            <td colspan="8" class="text-center">Tidak ada data absensi untuk periode ini.</td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1;
                        foreach ($data['reportData'] as $row):
                            $totalAbsen = $row['izin'] + $row['sakit'] + $row['alpha'];
                            ?>
                            <tr>
                                <td class="text-center">
                                    <?= $no++ ?>
                                </td>
                                <td class="text-center">
                                    <?= $row['nis'] ?>
                                </td>
                                <td>
                                    <?= $row['name'] ?>
                                </td>
                                <td class="text-center">
                                    <?= $row['hadir'] ?>
                                </td>
                                <td class="text-center">
                                    <?= $row['izin'] ?>
                                </td>
                                <td class="text-center">
                                    <?= $row['sakit'] ?>
                                </td>
                                <td class="text-center">
                                    <?= $row['alpha'] ?>
                                </td>
                                <td class="text-center fw-bold">
                                    <?= $totalAbsen ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-info no-print">
                Silakan pilih Kelas, Bulan, dan Tahun untuk menampilkan laporan.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
include 'layout_print.php';
?>