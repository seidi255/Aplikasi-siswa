<h2>Edit Siswa</h2>
<div class="card mt-3">
    <div class="card-body">
        <form action="<?= BASE_URL ?>/students/update/<?= $data['student']['id'] ?>" method="POST"
            enctype="multipart/form-data">
            <div class="mb-3">
                <label for="nis" class="form-label">NIS</label>
                <input type="text" class="form-control" id="nis" name="nis"
                    value="<?= htmlspecialchars($data['student']['nis']) ?>" required>
            </div>
            <div class="mb-3">
                <label for="name" class="form-label">Nama</label>
                <input type="text" class="form-control" id="name" name="name"
                    value="<?= htmlspecialchars($data['student']['name']) ?>" required>
            </div>
            <div class="mb-3">
                <label for="class_id" class="form-label">Kelas</label>
                <select class="form-select" id="class_id" name="class_id" required>
                    <option value="">Pilih Kelas</option>
                    <?php foreach ($data['classes'] as $class): ?>
                        <option value="<?= $class['id'] ?>" <?= $class['id'] == $data['student']['class_id'] ? 'selected' : '' ?>>
                            <?= $class['name'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="gender" class="form-label">Jenis Kelamin</label>
                <select class="form-select" id="gender" name="gender" required>
                    <option value="L" <?= $data['student']['gender'] == 'L' ? 'selected' : '' ?>>Laki-laki</option>
                    <option value="P" <?= $data['student']['gender'] == 'P' ? 'selected' : '' ?>>Perempuan</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="birth_place" class="form-label">Tempat Lahir</label>
                <input type="text" class="form-control" id="birth_place" name="birth_place"
                    value="<?= htmlspecialchars($data['student']['birth_place'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label for="birth_date" class="form-label">Tanggal Lahir</label>
                <input type="date" class="form-control" id="birth_date" name="birth_date"
                    value="<?= htmlspecialchars($data['student']['birth_date'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label for="address" class="form-label">Alamat</label>
                <textarea class="form-control" id="address" name="address"
                    rows="2"><?= htmlspecialchars($data['student']['address']) ?></textarea>
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">No. Telepon</label>
                <input type="text" class="form-control" id="phone" name="phone"
                    value="<?= htmlspecialchars($data['student']['phone'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label for="photo" class="form-label">Foto Siswa</label>
                <?php if (!empty($data['student']['photo'])): ?>
                    <div class="mb-2">
                        <img src="<?= BASE_URL ?>/uploads/students/<?= htmlspecialchars($data['student']['photo']) ?>"
                            alt="Current Photo" style="width: 100px; height: auto; border-radius: 5px;">
                    </div>
                <?php endif; ?>
                <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                <small class="text-muted">Biarkan kosong jika tidak ingin mengubah foto.</small>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="<?= BASE_URL ?>/students" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>