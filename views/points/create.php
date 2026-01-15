<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Input Poin: <?= htmlspecialchars($data['student']['name']) ?> (<?= $data['student']['nis'] ?>)</h2>
    <a href="<?= BASE_URL ?>/points" class="btn btn-secondary">Kembali</a>
</div>

<div class="row">
    <div class="col-md-5">
        <div class="card mb-3">
            <div class="card-header">Form Input</div>
            <div class="card-body">
                <form action="<?= BASE_URL ?>/points/store" method="POST">
                    <input type="hidden" name="student_id" value="<?= $data['student']['id'] ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="date" class="form-control" required value="<?= date('Y-m-d') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jenis Pelanggaran / Prestasi</label>
                        <select name="point_rule_id" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            <optgroup label="PELANGGARAN">
                                <?php foreach($data['rules'] as $r): ?>
                                    <?php if($r['type'] == 'PELANGGARAN'): ?>
                                        <option value="<?= $r['id'] ?>"><?= $r['name'] ?> (<?= $r['points'] ?> Poin)</option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </optgroup>
                            <optgroup label="PRESTASI">
                                <?php foreach($data['rules'] as $r): ?>
                                    <?php if($r['type'] == 'PRESTASI'): ?>
                                        <option value="<?= $r['id'] ?>"><?= $r['name'] ?> (<?= $r['points'] ?> Poin)</option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </optgroup>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Mata Pelajaran (Opsional)</label>
                        <select name="class_subject_id" class="form-select">
                            <option value="">-- Tidak Ada / Umum --</option>
                            <?php foreach($data['subjects'] as $subj): ?>
                                <option value="<?= $subj['id'] ?>">
                                    <?= $subj['subject_name'] ?> (<?= $subj['teacher_name'] ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Pilih jika poin terkait dengan mapel tertentu.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Keterangan (Opsional)</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Simpan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card">
            <div class="card-header">Riwayat Poin</div>
            <div class="card-body">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Mapel</th>
                            <th>Poin</th>
                            <th>Ket</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($data['history'])): ?>
                            <tr><td colspan="6" class="text-center">Belum ada riwayat.</td></tr>
                        <?php else: ?>
                            <?php foreach($data['history'] as $h): ?>
                                <tr>
                                    <td><?= $h['date'] ?></td>
                                    <td>
                                        <span class="badge bg-<?= $h['type'] == 'PRESTASI' ? 'success' : 'danger' ?>">
                                            <?= $h['rule_name'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if(!empty($h['subject_name'])): ?>
                                            <?= htmlspecialchars($h['subject_name']) ?><br>
                                            <small class="text-muted"><?= htmlspecialchars($h['teacher_name']) ?></small>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $h['points'] ?></td>
                                    <td><?= htmlspecialchars($h['description'] ?? '') ?></td>
                                    <td>
                                        <a href="<?= BASE_URL ?>/points/delete/<?= $h['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
