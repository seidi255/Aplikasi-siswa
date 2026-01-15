<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Manajemen Ruangan</h2>
    <a href="<?= BASE_URL ?>/rooms/create" class="btn btn-primary"><i class="bi bi-plus"></i> Tambah Ruangan</a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Ruangan</th>
                    <th>Tipe</th>
                    <th>Kapasitas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($data['rooms'])): ?>
                    <tr>
                        <td colspan="5" class="text-center">Belum ada data ruangan.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($data['rooms'] as $room): ?>
                        <tr>
                            <td>
                                <?= $room['id'] ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($room['name']) ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($room['type']) ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($room['capacity']) ?>
                            </td>
                            <td>
                                <a href="<?= BASE_URL ?>/rooms/edit/<?= $room['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="<?= BASE_URL ?>/rooms/delete/<?= $room['id'] ?>" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>