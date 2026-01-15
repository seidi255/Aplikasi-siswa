<div class="row">
    <div class="col-md-6 offset-md-3">
        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">Edit User</h5>
            </div>
            <div class="card-body">
                <form action="<?= BASE_URL ?>/users/update/<?= $data['user']['id'] ?>" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" value="<?= $data['user']['username'] ?>"
                            required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password (Biarkan kosong jika tidak ingin mengubah)</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select" required>
                            <option value="admin" <?= $data['user']['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                            <option value="guru" <?= $data['user']['role'] == 'guru' ? 'selected' : '' ?>>Guru</option>
                            <option value="siswa" <?= $data['user']['role'] == 'siswa' ? 'selected' : '' ?>>Siswa</option>
                        </select>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="<?= BASE_URL ?>/users" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-warning">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>