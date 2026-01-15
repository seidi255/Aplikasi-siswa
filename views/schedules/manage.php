<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Atur Jadwal:
        <?= $data['class']['name'] ?>
    </h2>
    <a href="<?= BASE_URL ?>/schedules?class_id=<?= $data['class']['id'] ?>" class="btn btn-secondary">Kembali</a>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header">Tambah Jadwal</div>
            <div class="card-body">
                <form action="<?= BASE_URL ?>/schedules/store" method="POST">
                    <input type="hidden" name="class_id" value="<?= $data['class']['id'] ?>">

                    <div class="mb-3">
                        <label class="form-label">Hari</label>
                        <select name="day" class="form-select" required>
                            <?php foreach ($data['days'] as $day): ?>
                                <option value="<?= $day ?>">
                                    <?= $day ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jam Pelajaran</label>
                        <select name="lesson_hour_id" class="form-select" required>
                            <?php foreach ($data['lesson_hours'] as $lh): ?>
                                <option value="<?= $lh['id'] ?>">
                                    <?= $lh['name'] ?> (
                                    <?= substr($lh['start_time'], 0, 5) ?>-
                                    <?= substr($lh['end_time'], 0, 5) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Mata Pelajaran (Guru)</label>
                        <select name="class_subject_id" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            <?php foreach ($data['class_subjects'] as $cs): ?>
                                <option value="<?= $cs['id'] ?>">
                                    <?= $cs['subject_name'] ?> -
                                    <?= $cs['teacher_name'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text">
                            Hanya menampilkan mapel yang sudah dialokasikan ke kelas ini.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ruangan (Opsional)</label>
                        <select name="room_id" class="form-select">
                            <option value="">-- Tidak Spesifik --</option>
                            <?php foreach ($data['rooms'] as $room): ?>
                                <option value="<?= $room['id'] ?>">
                                    <?= $room['name'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Simpan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Jadwal Terdaftar</div>
            <div class="card-body">
                <table class="table table-sm table-bordered">
                    <thead>
                        <tr>
                            <th>Hari</th>
                            <th>Jam</th>
                            <th>Mapel</th>
                            <th>Guru</th>
                            <th>Ruangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data['existing_schedules'] as $sch): ?>
                            <tr>
                                <td><?= $sch['day'] ?></td>
                                <td><?= $sch['period_name'] ?></td>
                                <td><?= $sch['subject_name'] ?></td>
                                <td><?= $sch['teacher_name'] ?></td>
                                <td><?= $sch['room_name'] ?? '-' ?></td>
                                <td>
                                    <a href="<?= BASE_URL ?>/schedules/delete/<?= $sch['id'] ?>?class_id=<?= $data['class']['id'] ?>"
                                        class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>