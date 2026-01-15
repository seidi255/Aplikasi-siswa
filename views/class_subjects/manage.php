<h2>Atur Mapel & Guru:
    <?= htmlspecialchars($data['class']['name']) ?>
</h2>
<a href="<?= BASE_URL ?>/class_subjects" class="btn btn-secondary mb-3"><i class="bi bi-arrow-left"></i> Kembali</a>

<!-- Form Assign -->
<div class="card mb-4 border-primary">
    <div class="card-header bg-primary text-white">Tambah Pelajaran ke Kelas Ini</div>
    <div class="card-body">
        <form action="<?= BASE_URL ?>/class_subjects/store" method="POST" class="row g-3">
            <input type="hidden" name="class_id" value="<?= $data['class']['id'] ?>">

            <div class="col-md-5">
                <label for="subject_id" class="form-label">Mata Pelajaran</label>
                <select class="form-select" id="subject_id" name="subject_id" required>
                    <option value="">-- Pilih Mapel --</option>
                    <?php foreach ($data['subjects'] as $subject): ?>
                        <option value="<?= $subject['id'] ?>">
                            <?= htmlspecialchars($subject['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-5">
                <label for="teacher_id" class="form-label">Guru Pengampu</label>
                <select class="form-select" id="teacher_id" name="teacher_id" required>
                    <option value="">-- Pilih Guru --</option>
                    <?php foreach ($data['teachers'] as $teacher): ?>
                        <option value="<?= $teacher['id'] ?>">
                            <?= htmlspecialchars($teacher['name']) ?> (NIP:
                            <?= $teacher['nip'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">Tambahkan</button>
            </div>
        </form>
    </div>
</div>

<!-- List Assigned -->
<div class="card">
    <div class="card-header">Daftar Mapel di Kelas Ini</div>
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Mata Pelajaran</th>
                    <th>Guru Pengampu</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($data['assigned'])): ?>
                    <tr>
                        <td colspan="4" class="text-center">Belum ada mapel yang ditambahkan ke kelas ini.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($data['assigned'] as $index => $row): ?>
                        <tr>
                            <td>
                                <?= $index + 1 ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($row['subject_name']) ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($row['teacher_name']) ?>
                            </td>
                            <td>
                                <a href="<?= BASE_URL ?>/class_subjects/delete/<?= $row['id'] ?>" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Hapus mapel ini dari kelas?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>