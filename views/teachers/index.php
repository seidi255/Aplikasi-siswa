<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Manajemen Guru</h2>
    <a href="<?= BASE_URL ?>/teachers/create" class="btn btn-primary"><i class="bi bi-plus"></i> Tambah Guru</a>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form action="<?= BASE_URL ?>/teachers" method="GET" class="d-flex gap-2">
            <input type="text" name="search" class="form-control" placeholder="Cari Nama atau NIP..."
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
                    <th>NIP</th>
                    <th>Nama</th>
                    <th>Telepon</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($data['teachers'])): ?>
                    <tr>
                        <td colspan="5" class="text-center">Tidak ada data guru ditemukan.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($data['teachers'] as $teacher): ?>
                        <tr>
                            <td>
                                <?= $teacher['id'] ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($teacher['nip']) ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($teacher['name']) ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($teacher['phone'] ?? '-') ?>
                            </td>
                            <td>
                                <a href="<?= BASE_URL ?>/teachers/edit/<?= $teacher['id'] ?>"
                                    class="btn btn-sm btn-warning">Edit</a>
                                <a href="<?= BASE_URL ?>/teachers/delete/<?= $teacher['id'] ?>" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Yakin ingin menghapus guru ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Navigation -->
        <?php if ($data['pagination']['total_pages'] > 1): ?>
            <nav aria-label="Page navigation" class="mt-3">
                <ul class="pagination justify-content-center">
                    <?php for ($i = 1; $i <= $data['pagination']['total_pages']; $i++): ?>
                        <li class="page-item <?= $i == $data['pagination']['page'] ? 'active' : '' ?>">
                            <a class="page-link"
                                href="<?= BASE_URL ?>/teachers?page=<?= $i ?>&search=<?= urlencode($data['pagination']['search']) ?>">
                                <?= $i ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
</div>