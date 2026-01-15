<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Manajemen Kelas</h2>
    <a href="<?= BASE_URL ?>/classes/create" class="btn btn-primary"><i class="bi bi-plus"></i> Tambah Kelas</a>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form action="<?= BASE_URL ?>/classes" method="GET" class="d-flex gap-2">
            <input type="text" name="search" class="form-control" placeholder="Cari nama kelas..."
                value="<?= htmlspecialchars($data['pagination']['search']) ?>">
            <button type="submit" class="btn btn-secondary">Cari</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Kelas</th>
                    <th>Tingkat</th>
                    <th>Jurusan</th>
                    <th>Kapasitas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($data['classes'])): ?>
                    <tr>
                        <td colspan="6" class="text-center">Tidak ada kelas ditemukan.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($data['classes'] as $class): ?>
                        <tr>
                            <td><?= $class['id'] ?></td>
                            <td><?= htmlspecialchars($class['name']) ?></td>
                            <td><?= htmlspecialchars($class['level']) ?></td>
                            <td><?= htmlspecialchars($class['major']) ?></td>
                            <td><?= htmlspecialchars($class['capacity']) ?></td>
                            <td>
                                <a href="<?= BASE_URL ?>/classes/edit/<?= $class['id'] ?>"
                                    class="btn btn-sm btn-warning">Edit</a>
                                <a href="<?= BASE_URL ?>/classes/delete/<?= $class['id'] ?>" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Paganition -->
        <?php if ($data['pagination']['total_pages'] > 1): ?>
            <nav aria-label="Page navigation" class="mt-3">
                <ul class="pagination justify-content-center">
                    <?php for ($i = 1; $i <= $data['pagination']['total_pages']; $i++): ?>
                        <li class="page-item <?= $i == $data['pagination']['page'] ? 'active' : '' ?>">
                            <a class="page-link"
                                href="<?= BASE_URL ?>/classes?page=<?= $i ?>&search=<?= urlencode($data['pagination']['search']) ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
</div>