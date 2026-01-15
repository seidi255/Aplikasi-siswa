<h2>Edit Kelas</h2>
<div class="card mt-3">
    <div class="card-body">
        <form action="<?= BASE_URL ?>/classes/update/<?= $data['class']['id'] ?>" method="POST">
            <div class="mb-3">
                <label for="name" class="form-label">Nama Kelas</label>
                <input type="text" class="form-control" id="name" name="name"
                    value="<?= htmlspecialchars($data['class']['name']) ?>" required>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="level" class="form-label">Tingkat</label>
                    <select class="form-select" id="level" name="level" required>
                        <option value="10" <?= $data['class']['level'] == '10' ? 'selected' : '' ?>>10</option>
                        <option value="11" <?= $data['class']['level'] == '11' ? 'selected' : '' ?>>11</option>
                        <option value="12" <?= $data['class']['level'] == '12' ? 'selected' : '' ?>>12</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="major" class="form-label">Jurusan</label>
                    <input type="text" class="form-control" id="major" name="major"
                        value="<?= htmlspecialchars($data['class']['major']) ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="capacity" class="form-label">Kapasitas</label>
                    <input type="number" class="form-control" id="capacity" name="capacity"
                        value="<?= htmlspecialchars($data['class']['capacity']) ?>" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="<?= BASE_URL ?>/classes" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>