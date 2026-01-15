<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Manajemen Siswa</h2>
    <a href="<?= BASE_URL ?>/students/create" class="btn btn-primary"><i class="bi bi-plus"></i> Tambah Siswa</a>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form action="<?= BASE_URL ?>/students" method="GET" class="d-flex gap-2">
            <input type="text" name="search" class="form-control" placeholder="Cari Nama atau NIS..."
                value="<?= htmlspecialchars($data['pagination']['search']) ?>">

            <select name="class_id" class="form-select" style="width: 200px;">
                <option value="">Semua Kelas</option>
                <?php foreach ($data['classes'] as $class): ?>
                    <option value="<?= $class['id'] ?>" <?= $data['pagination']['class_id'] == $class['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($class['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="btn btn-secondary">Filter</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Foto</th>
                    <th>NIS</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Jenis Kelamin</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($data['students'])): ?>
                    <tr>
                        <td colspan="7" class="text-center">Tidak ada siswa ditemukan.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($data['students'] as $student): ?>
                        <tr>
                            <td><?= $student['id'] ?></td>
                            <td>
                                <?php if (!empty($student['photo'])): ?>
                                    <img src="<?= BASE_URL ?>/uploads/students/<?= htmlspecialchars($student['photo']) ?>"
                                        alt="Foto" style="width: 50px; height: 50px; object-fit: cover; border-radius: 50%;">
                                <?php else: ?>
                                    <span class="badge bg-secondary">No Photo</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($student['nis']) ?></td>
                            <td><?= htmlspecialchars($student['name']) ?></td>
                            <td><?= htmlspecialchars($student['class_name'] ?? '-') ?></td>
                            <td><?= $student['gender'] == 'L' ? 'Male' : 'Female' ?></td>
                            <td>
                                <a href="<?= BASE_URL ?>/students/edit/<?= $student['id'] ?>"
                                    class="btn btn-sm btn-warning">Edit</a>
                                <a href="<?= BASE_URL ?>/students/delete/<?= $student['id'] ?>" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Are you sure?')">Delete</a>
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
                                href="<?= BASE_URL ?>/students?page=<?= $i ?>&search=<?= urlencode($data['pagination']['search']) ?>&class_id=<?= $data['pagination']['class_id'] ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
</div>