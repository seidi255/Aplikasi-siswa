<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Manajemen Mapel per Kelas (Jadwal)</h2>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form action="<?= BASE_URL ?>/class_subjects" method="GET" class="d-flex gap-2">
            <input type="text" name="search" class="form-control" placeholder="Cari Kelas..."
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
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($data['classes'])): ?>
                    <tr>
                        <td colspan="5" class="text-center">Tidak ada kelas ditemukan.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($data['classes'] as $class): ?>
                        <tr>
                            <td>
                                <?= $class['id'] ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($class['name']) ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($class['level']) ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($class['major']) ?>
                            </td>
                            <td>
                                <a href="<?= BASE_URL ?>/class_subjects/manage/<?= $class['id'] ?>"
                                    class="btn btn-sm btn-info text-white">
                                    <i class="bi bi-gear"></i> Atur Mapel & Guru
                                </a>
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
                                href="<?= BASE_URL ?>/class_subjects?page=<?= $i ?>&search=<?= urlencode($data['pagination']['search']) ?>">
                                <?= $i ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
</div>