<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Poin Siswa</h2>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form action="<?= BASE_URL ?>/points" method="GET" class="d-flex gap-2">
            <select name="class_id" class="form-select w-auto" onchange="this.form.submit()">
                <option value="">-- Filter Kelas --</option>
                <?php foreach ($data['classes'] as $cls): ?>
                    <option value="<?= $cls['id'] ?>" <?= $data['class_id'] == $cls['id'] ? 'selected' : '' ?>>
                        <?= $cls['name'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>
        <?php if ($data['class_id']): ?>
            <a href="<?= BASE_URL ?>/points/export?class_id=<?= $data['class_id'] ?>" class="btn btn-success ms-auto"><i
                    class="bi bi-file-earmark-spreadsheet"></i> Export CSV</a>
        <?php endif; ?>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>NIS</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th class="text-center">Pelanggaran</th>
                    <th class="text-center">Prestasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($data['students'])): ?>
                    <tr>
                        <td colspan="6" class="text-center">Tidak ada data siswa.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($data['students'] as $s): ?>
                        <tr>
                            <td>
                                <?= $s['nis'] ?>
                            </td>
                            <td>
                                <?= $s['name'] ?>
                            </td>
                            <td>
                                <?= $s['class_name'] ?>
                            </td>
                            <td class="text-center text-danger fw-bold">
                                <?= $s['total_violation'] ?>
                            </td>
                            <td class="text-center text-success fw-bold">
                                <?= $s['total_achievement'] ?>
                            </td>
                            <td>
                                <a href="<?= BASE_URL ?>/points/create?student_id=<?= $s['id'] ?>"
                                    class="btn btn-sm btn-primary">Input Poin</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>