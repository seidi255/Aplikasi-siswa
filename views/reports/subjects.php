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
            $reportTitle = "SEBARAN MATA PELAJARAN";
            $reportSubtitle = "Kelas: {$data['className']}";
            ?>

            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">No</th>
                        <th width="45%">Mata Pelajaran</th>
                        <th width="50%">Guru Pengampu</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data['reportData'])): ?>
                        <tr>
                            <td colspan="3" class="text-center">Belum ada mata pelajaran yang diatur untuk kelas ini.</td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1;
                        foreach ($data['reportData'] as $row): ?>
                            <tr>
                                <td class="text-center">
                                    <?= $no++ ?>
                                </td>
                                <td>
                                    <?= $row['subject_name'] ?>
                                </td>
                                <td>
                                    <?= $row['teacher_name'] ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-info no-print">
                Silakan pilih Kelas untuk menampilkan laporan.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
include 'layout_print.php';
?>