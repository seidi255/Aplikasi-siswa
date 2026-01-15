<?php
ob_start();
?>

<div class="row mb-4">
    <div class="col-12">
        <div class="card no-print shadow-sm mb-4">
            <div class="card-body">
                <form action="" method="GET" class="row g-3 align-items-end">
                    <div class="col-md-4">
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
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-filter"></i> Tampilkan</button>
                        <a href="<?= BASE_URL ?>/reports" class="btn btn-secondary ms-2"><i
                                class="bi bi-arrow-left"></i> Kembali</a>
                    </div>
                </form>
            </div>
        </div>

        <?php if ($data['classId']): ?>
            <?php
            $reportTitle = "JADWAL PELAJARAN";
            $reportSubtitle = "Kelas: {$data['className']}";
            $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
            ?>

            <?php if (empty($data['reportData'])): ?>
                <div class="alert alert-warning text-center">Belum ada jadwal untuk kelas ini.</div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($days as $day): ?>
                        <div class="col-md-6 mb-4 break-inside-avoid">
                            <div class="card h-100">
                                <div class="card-header bg-light fw-bold text-center text-uppercase border-bottom-0 pb-1 pt-2">
                                    <?= $day ?>
                                </div>
                                <div class="card-body p-0">
                                    <table class="table mb-0 table-sm">
                                        <thead class="">
                                            <tr>
                                                <th width="30%">Jam</th>
                                                <th width="40%">Mapel</th>
                                                <th width="30%">Guru</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (isset($data['reportData'][$day])): ?>
                                                <?php foreach ($data['reportData'][$day] as $sched): ?>
                                                    <tr>
                                                        <td class="text-center align-middle">
                                                            <?= substr($sched['start_time'], 0, 5) ?> -
                                                            <?= substr($sched['end_time'], 0, 5) ?>
                                                        </td>
                                                        <td class="align-middle fw-bold">
                                                            <?= $sched['subject_name'] ?>
                                                        </td>
                                                        <td class="align-middle small">
                                                            <?= $sched['teacher_name'] ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="3" class="text-center text-muted">- Libur / Kosong -</td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <div class="alert alert-info no-print">
                Silakan pilih Kelas untuk menampilkan laporan.
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    /* Custom for schedule cards printing */
    @media print {
        .col-md-6 {
            width: 48% !important;
            float: left;
            margin-right: 2%;
        }

        .break-inside-avoid {
            break-inside: avoid;
        }
    }
</style>

<?php
$content = ob_get_clean();
include 'layout_print.php';
?>