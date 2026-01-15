<?php
ob_start();
?>

<div class="row mb-4">
    <div class="col-12">
        <!-- No Filter needed for Teachers -->
        <div class="card no-print shadow-sm mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-primary">Data Guru Pengajar</h5>
                <a href="<?= BASE_URL ?>/reports" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
            </div>
        </div>

        <?php
        $reportTitle = "DATA GURU PENGAJAR";
        $reportSubtitle = "Daftar seluruh guru yang terdaftar.";
        ?>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th width="5%">No</th>
                    <th width="20%">NIP</th>
                    <th width="45%">Nama Lengkap</th>
                    <th width="30%">No. Telepon</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($data['reportData'])): ?>
                    <tr>
                        <td colspan="4" class="text-center">Tidak ada data guru.</td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1;
                    foreach ($data['reportData'] as $row): ?>
                        <tr>
                            <td class="text-center">
                                <?= $no++ ?>
                            </td>
                            <td class="text-center">
                                <?= $row['nip'] ?>
                            </td>
                            <td>
                                <?= $row['name'] ?>
                            </td>
                            <td>
                                <?= $row['phone'] ?>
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