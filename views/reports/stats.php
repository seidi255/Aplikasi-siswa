<?php
ob_start();
?>

<div class="row mb-4">
    <div class="col-12">
        <div class="card no-print shadow-sm mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-primary">Statistik Siswa Per Kelas</h5>
                <a href="<?= BASE_URL ?>/reports" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
            </div>
        </div>

        <?php
        $reportTitle = "STATISTIK SISWA PER KELAS";
        $reportSubtitle = "Rekapitulasi jumlah siswa Laki-laki dan Perempuan.";
        ?>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th width="5%" class="text-center">No</th>
                    <th width="35%">Nama Kelas</th>
                    <th width="20%" class="text-center">Laki-laki (L)</th>
                    <th width="20%" class="text-center">Perempuan (P)</th>
                    <th width="20%" class="text-center">Total Siswa</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $totalL = 0;
                $totalP = 0;
                $grandTotal = 0;
                $no = 1;
                if (empty($data['reportData'])): ?>
                    <tr>
                        <td colspan="5" class="text-center">Tidak ada data kelas.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($data['reportData'] as $row):
                        $totalL += $row['male'];
                        $totalP += $row['female'];
                        $grandTotal += $row['total'];
                        ?>
                        <tr>
                            <td class="text-center">
                                <?= $no++ ?>
                            </td>
                            <td>
                                <?= $row['name'] ?>
                            </td>
                            <td class="text-center">
                                <?= $row['male'] ?>
                            </td>
                            <td class="text-center">
                                <?= $row['female'] ?>
                            </td>
                            <td class="text-center fw-bold">
                                <?= $row['total'] ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
            <tfoot class="table-light fw-bold">
                <tr>
                    <td colspan="2" class="text-end">Total Keseluruhan :</td>
                    <td class="text-center">
                        <?= $totalL ?>
                    </td>
                    <td class="text-center">
                        <?= $totalP ?>
                    </td>
                    <td class="text-center">
                        <?= $grandTotal ?>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<?php
$content = ob_get_clean();
include 'layout_print.php';
?>