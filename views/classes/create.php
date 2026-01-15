<h2>Tambah Kelas Baru</h2>
<div class="card mt-3">
    <div class="card-body">
        <form action="<?= BASE_URL ?>/classes/store" method="POST">
            <div class="mb-3">
                <label for="name" class="form-label">Nama Kelas</label>
                <input type="text" class="form-control" id="name" name="name" required placeholder="cth. X-RPL-1">
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="level" class="form-label">Tingkat</label>
                    <select class="form-select" id="level" name="level" required>
                        <option value="10">10</option>
                        <option value="11">11</option>
                        <option value="12">12</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="major" class="form-label">Jurusan</label>
                    <input type="text" class="form-control" id="major" name="major" required placeholder="cth. RPL">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="capacity" class="form-label">Kapasitas</label>
                    <input type="number" class="form-control" id="capacity" name="capacity" required value="36">
                </div>
            </div>

            <div class="alert alert-info d-flex align-items-center" role="alert">
                <i class="bi bi-info-circle me-2"></i>
                <div>
                    <strong>Catatan:</strong> Pengaturan <strong>Mata Pelajaran</strong> dan <strong>Guru
                        Pengampu</strong> dapat dilakukan setelah Anda menekan tombol <strong>Simpan</strong>. Anda akan
                    diarahkan secara otomatis.
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= BASE_URL ?>/classes" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>