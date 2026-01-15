<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Manajemen Mata Pelajaran</h2>
    <a href="<?= BASE_URL ?>/subjects/create" class="btn btn-primary"><i class="bi bi-plus"></i> Tambah Mapel</a>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form action="<?= BASE_URL ?>/subjects" method="GET" class="d-flex gap-2">
            <input type="text" name="search" class="form-control" placeholder="Cari nama atau deskripsi..."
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
                    <th>Nama Mapel</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($data['subjects'])): ?>
                    <tr>
                        <td colspan="4" class="text-center">Tidak ada mata pelajaran ditemukan.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($data['subjects'] as $subject): ?>
                        <tr>
                            <td><?= $subject['id'] ?></td>
                            <td><?= htmlspecialchars($subject['name']) ?></td>
                            <td><?= htmlspecialchars($subject['description'] ?? '') ?></td>
                            <td>
                                <a href="<?= BASE_URL ?>/subjects/edit/<?= $subject['id'] ?>"
                                    class="btn btn-sm btn-warning">Edit</a>
                                <a href="<?= BASE_URL ?>/subjects/delete/<?= $subject['id'] ?>" class="btn btn-sm btn-danger"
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
                                href="<?= BASE_URL ?>/subjects?page=<?= $i ?>&search=<?= urlencode($data['pagination']['search']) ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
</div>