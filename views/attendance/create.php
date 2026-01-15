<h2>Input Absensi</h2>
<div class="mb-3">
    <strong>Kelas ID:</strong>
    <?= $data['class_id'] ?> |
    <strong>Tanggal:</strong>
    <?= $data['date'] ?>
</div>

<form action="<?= BASE_URL ?>/attendance/store" method="POST">
    <input type="hidden" name="class_id" value="<?= $data['class_id'] ?>">
    <input type="hidden" name="date" value="<?= $data['date'] ?>">

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th class="text-center">Status Kehadiran</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data['students'])): ?>
                        <tr>
                            <td colspan="4" class="text-center">Tidak ada siswa ditemukan di kelas ini.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($data['students'] as $index => $student): ?>
                            <tr>
                                <td>
                                    <?= $index + 1 ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($student['nis']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($student['student_name']) ?>
                                </td>
                                <td class="text-center">
                                    <?php
                                    $status = $student['status'] ?? 'Hadir'; // Default to Hadir
                                    ?>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="attendance[<?= $student['id'] ?>]"
                                            value="Hadir" <?= $status == 'Hadir' ? 'checked' : '' ?>>
                                        <label class="form-check-label">Hadir</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="attendance[<?= $student['id'] ?>]"
                                            value="Izin" <?= $status == 'Izin' ? 'checked' : '' ?>>
                                        <label class="form-check-label">Izin</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="attendance[<?= $student['id'] ?>]"
                                            value="Sakit" <?= $status == 'Sakit' ? 'checked' : '' ?>>
                                        <label class="form-check-label">Sakit</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="attendance[<?= $student['id'] ?>]"
                                            value="Alpha" <?= $status == 'Alpha' ? 'checked' : '' ?>>
                                        <label class="form-check-label">Alpha</label>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

            <button type="submit" class="btn btn-success mt-3">Simpan Absensi</button>
            <a href="<?= BASE_URL ?>/attendance" class="btn btn-secondary mt-3">Batal</a>
        </div>
    </div>
</form>