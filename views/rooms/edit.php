<h2>Edit Ruangan</h2>
<div class="card mt-3">
    <div class="card-body">
        <form action="<?= BASE_URL ?>/rooms/update/<?= $data['room']['id'] ?>" method="POST">
            <div class="mb-3">
                <label for="name" class="form-label">Nama Ruangan</label>
                <input type="text" class="form-control" id="name" name="name"
                    value="<?= htmlspecialchars($data['room']['name']) ?>" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="type" class="form-label">Tipe Ruangan</label>
                    <select class="form-select" id="type" name="type">
                        <option value="Kelas" <?= $data['room']['type'] == 'Kelas' ? 'selected' : '' ?>>Kelas</option>
                        <option value="Laboratorium" <?= $data['room']['type'] == 'Laboratorium' ? 'selected' : '' ?>>
                            Laboratorium</option>
                        <option value="Kantor" <?= $data['room']['type'] == 'Kantor' ? 'selected' : '' ?>>Kantor</option>
                        <option value="Umum" <?= $data['room']['type'] == 'Umum' ? 'selected' : '' ?>>Umum</option>
                        <option value="Khusus" <?= $data['room']['type'] == 'Khusus' ? 'selected' : '' ?>>Khusus</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="capacity" class="form-label">Kapasitas</label>
                    <input type="number" class="form-control" id="capacity" name="capacity"
                        value="<?= htmlspecialchars($data['room']['capacity']) ?>">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="<?= BASE_URL ?>/rooms" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>