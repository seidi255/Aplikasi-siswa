<h2>Edit Guru</h2>
<div class="card mt-3">
    <div class="card-body">
        <form action="<?= BASE_URL ?>/teachers/update/<?= $data['teacher']['id'] ?>" method="POST">
            <div class="mb-3">
                <label for="nip" class="form-label">NIP</label>
                <input type="text" class="form-control" id="nip" name="nip"
                    value="<?= htmlspecialchars($data['teacher']['nip']) ?>" required>
            </div>
            <div class="mb-3">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" id="name" name="name"
                    value="<?= htmlspecialchars($data['teacher']['name']) ?>" required>
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Nomor Telepon</label>
                <input type="text" class="form-control" id="phone" name="phone"
                    value="<?= htmlspecialchars($data['teacher']['phone']) ?>">
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="<?= BASE_URL ?>/teachers" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>