<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Pengaturan Jam Pelajaran</h2>
    <a href="<?= BASE_URL ?>/lesson-hours/create" class="btn btn-primary"><i class="bi bi-plus"></i> Tambah Jam</a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Jam Mulai</th>
                    <th>Jam Selesai</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($data['lesson_hours'])): ?>
                    <tr>
                        <td colspan="5" class="text-center">Belum ada data jam pelajaran.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($data['lesson_hours'] as $lh): ?>
                        <tr>
                            <td>
                                <?= $lh['id'] ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($lh['name']) ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($lh['start_time']) ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($lh['end_time']) ?>
                            </td>
                            <td>
                                <a href="<?= BASE_URL ?>/lesson-hours/edit/<?= $lh['id'] ?>"
                                    class="btn btn-sm btn-warning">Edit</a>
                                <a href="<?= BASE_URL ?>/lesson-hours/delete/<?= $lh['id'] ?>" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>