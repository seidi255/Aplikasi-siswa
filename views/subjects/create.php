<h2>Tambah Mata Pelajaran</h2>
<div class="card mt-3">
    <div class="card-body">
        <form action="<?= BASE_URL ?>/subjects/store" method="POST">
            <div class="mb-3">
                <label for="name" class="form-label">Nama Mata Pelajaran</label>
                <input type="text" class="form-control" id="name" name="name" required placeholder="cth. Matematika">
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea class="form-control" id="description" name="description" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= BASE_URL ?>/subjects" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>