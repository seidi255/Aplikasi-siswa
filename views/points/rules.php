<div class="row">
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header">Tambah Aturan</div>
            <div class="card-body">
                <form action="<?= BASE_URL ?>/points/storeRule" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="name" class="form-control" required placeholder="Contoh: Terlambat">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jenis</label>
                        <select name="type" class="form-select" required>
                            <option value="PRESTASI">Prestasi</option>
                            <option value="PELANGGARAN">Pelanggaran</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Poin</label>
                        <input type="number" name="points" class="form-control" required value="10">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Simpan</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Daftar Aturan Poin</div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Jenis</th>
                            <th>Poin</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data['rules'])): ?>
                            <tr>
                                <td colspan="4" class="text-center">Belum ada data.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($data['rules'] as $rule): ?>
                                <tr>
                                    <td>
                                        <?= htmlspecialchars($rule['name']) ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= $rule['type'] == 'PRESTASI' ? 'success' : 'danger' ?>">
                                            <?= $rule['type'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?= $rule['points'] ?>
                                    </td>
                                    <td>
                                        <a href="<?= BASE_URL ?>/points/deleteRule/<?= $rule['id'] ?>"
                                            class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')">Hapus</a>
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