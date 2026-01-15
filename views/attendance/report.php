<h2>Laporan Absensi</h2>
<div class="card mt-3 mb-4">
    <div class="card-body">
        <form action="<?= BASE_URL ?>/attendance/report" method="GET">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="class_id" class="form-label">Pilih Kelas</label>
                    <select class="form-select" id="class_id" name="class_id" required>
                        <option value="">-- Pilih Kelas --</option>
                        <?php foreach ($data['classes'] as $class): ?>
                            <option value="<?= $class['id'] ?>" <?= (isset($data['class_id']) && $data['class_id'] == $class['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($class['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="month" class="form-label">Bulan</label>
                    <select class="form-select" id="month" name="month" required>
                        <?php for ($i = 1; $i <= 12; $i++): ?>
                            <option value="<?= $i ?>" <?= $data['month'] == $i ? 'selected' : '' ?>>
                                <?= date("F", mktime(0, 0, 0, $i, 10)) ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="year" class="form-label">Tahun</label>
                    <input type="number" class="form-control" id="year" name="year" required
                        value="<?= $data['year'] ?>">
                </div>
                <div class="col-md-2 mb-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-info w-100 text-white">Tampilkan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php if (isset($data['report'])): ?>
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <h4>Hasil Laporan: <?= date("F", mktime(0, 0, 0, $data['month'], 10)) ?>     <?= $data['year'] ?></h4>
                <a href="<?= BASE_URL ?>/attendance/export?class_id=<?= $data['class_id'] ?>&month=<?= $data['month'] ?>&year=<?= $data['year'] ?>"
                    class="btn btn-success"><i class="bi bi-file-earmark-spreadsheet"></i> Export CSV</a>
            </div>
            <table class="table table-striped table-bordered mt-3">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th class="text-center bg-success text-white">Hadir</th>
                        <th class="text-center bg-primary text-white">Izin</th>
                        <th class="text-center bg-warning text-dark">Sakit</th>
                        <th class="text-center bg-danger text-white">Alpha</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data['report'])): ?>
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada data absensi untuk periode ini.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($data['report'] as $index => $row): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($row['nis']) ?></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td class="text-center fw-bold"><?= $row['hadir'] ?></td>
                                <td class="text-center fw-bold"><?= $row['izin'] ?></td>
                                <td class="text-center fw-bold"><?= $row['sakit'] ?></td>
                                <td class="text-center fw-bold"><?= $row['alpha'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>