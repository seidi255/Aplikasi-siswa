<?php
ob_start();
?>

<div class="row mb-4">
    <div class="col-12">
        <div class="card no-print shadow-sm mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-primary">Daftar Ruangan</h5>
                <a href="<?= BASE_URL ?>/reports" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
            </div>
        </div>

        <?php
        $reportTitle = "DAFTAR RUANGAN";
        $reportSubtitle = "Inventaris ruangan dan kapasitas.";
        ?>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th width="5%" class="text-center">No</th>
                    <th width="40%">Nama Ruangan</th>
                    <th width="35%">Tipe Ruangan</th>
                    <th width="20%" class="text-center">Kapasitas</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($data['reportData'])): ?>
                    <tr>
                        <td colspan="4" class="text-center">Tidak ada data ruangan.</td>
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
                            <td>
                                <?= $row['type'] ?>
                            </td>
                            <td class="text-center">
                                <?= $row['capacity'] ?> Orang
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