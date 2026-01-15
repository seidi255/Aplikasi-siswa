<?php
ob_start();
?>

<div class="row mb-4">
    <div class="col-12">
        <div class="card no-print shadow-sm mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-primary">Pengaturan Jam Pelajaran</h5>
                <a href="<?= BASE_URL ?>/reports" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
            </div>
        </div>

        <?php
        $reportTitle = "DAFTAR JAM PELAJARAN";
        $reportSubtitle = "Jadwal waktu kegiatan belajar mengajar.";
        ?>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th width="5%" class="text-center">No</th>
                    <th width="45%">Nama Jam / Kegiatan</th>
                    <th width="25%" class="text-center">Jam Mulai</th>
                    <th width="25%" class="text-center">Jam Selesai</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($data['reportData'])): ?>
                    <tr>
                        <td colspan="4" class="text-center">Tidak ada data jam pelajaran.</td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1;
                    foreach ($data['reportData'] as $row): ?>
                        <tr>
                            <td class="text-center">
                                <?= $no++ ?>
                            </td>
                            <td>
                                <?= $row['name'] ?>
                            </td>
                            <td class="text-center">
                                <?= substr($row['start_time'], 0, 5) ?>
                            </td>
                            <td class="text-center">
                                <?= substr($row['end_time'], 0, 5) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
$content = ob_get_clean();
include 'layout_print.php';
?>