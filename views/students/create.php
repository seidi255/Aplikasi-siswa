<h2>Tambah Siswa Baru</h2>
<div class="card mt-3">
    <div class="card-body">
        <form action="<?= BASE_URL ?>/students/store" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="nis" class="form-label">NIS</label>
                <input type="text" class="form-control" id="nis" name="nis" required placeholder="Nomor Induk Siswa">
            </div>
            <div class="mb-3">
                <label for="name" class="form-label">Nama</label>
                <input type="text" class="form-control" id="name" name="name" required placeholder="Nama Lengkap">
            </div>
            <div class="mb-3">
                <label for="class_id" class="form-label">Kelas</label>
                <select class="form-select" id="class_id" name="class_id" required>
                    <option value="">Pilih Kelas</option>
                    <?php foreach ($data['classes'] as $class): ?>
                        <option value="<?= $class['id'] ?>">
                            <?= $class['name'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="gender" class="form-label">Jenis Kelamin</label>
                <select class="form-select" id="gender" name="gender" required>
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="birth_place" class="form-label">Tempat Lahir</label>
                <input type="text" class="form-control" id="birth_place" name="birth_place">
            </div>
            <div class="mb-3">
                <label for="birth_date" class="form-label">Tanggal Lahir</label>
                <input type="date" class="form-control" id="birth_date" name="birth_date">
            </div>
            <div class="mb-3">
                <label for="address" class="form-label">Alamat</label>
                <textarea class="form-control" id="address" name="address" rows="2"></textarea>
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">No. Telepon</label>
                <input type="text" class="form-control" id="phone" name="phone">
            </div>
            <div class="mb-3">
                <label for="photo" class="form-label">Foto Siswa</label>
                <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= BASE_URL ?>/students" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>