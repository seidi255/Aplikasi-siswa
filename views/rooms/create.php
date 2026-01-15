<h2>Tambah Ruangan</h2>
<div class="card mt-3">
    <div class="card-body">
        <form action="<?= BASE_URL ?>/rooms/store" method="POST">
            <div class="mb-3">
                <label for="name" class="form-label">Nama Ruangan</label>
                <input type="text" class="form-control" id="name" name="name" required
                    placeholder="Contoh: Lab Komputer 1">
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="type" class="form-label">Tipe Ruangan</label>
                    <select class="form-select" id="type" name="type">
                        <option value="Kelas">Kelas</option>
                        <option value="Laboratorium">Laboratorium</option>
                        <option value="Kantor">Kantor</option>
                        <option value="Umum">Umum</option>
                        <option value="Khusus">Khusus</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="capacity" class="form-label">Kapasitas</label>
                    <input type="number" class="form-control" id="capacity" name="capacity" value="36">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= BASE_URL ?>/rooms" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>