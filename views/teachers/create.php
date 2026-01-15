<h2>Tambah Guru Baru</h2>
<div class="card mt-3">
    <div class="card-body">
        <form action="<?= BASE_URL ?>/teachers/store" method="POST">
            <div class="mb-3">
                <label for="nip" class="form-label">NIP</label>
                <input type="text" class="form-control" id="nip" name="nip" required placeholder="NIP Guru">
            </div>
            <div class="mb-3">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" id="name" name="name" required placeholder="Nama Guru">
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Nomor Telepon</label>
                <input type="text" class="form-control" id="phone" name="phone" placeholder="Contoh: 08123456789">
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= BASE_URL ?>/teachers" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>