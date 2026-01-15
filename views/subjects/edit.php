<h2>Edit Mata Pelajaran</h2>
<div class="card mt-3">
    <div class="card-body">
        <form action="<?= BASE_URL ?>/subjects/update/<?= $data['subject']['id'] ?>" method="POST">
            <div class="mb-3">
                <label for="name" class="form-label">Nama Mata Pelajaran</label>
                <input type="text" class="form-control" id="name" name="name"
                    value="<?= htmlspecialchars($data['subject']['name']) ?>" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea class="form-control" id="description" name="description"
                    rows="3"><?= htmlspecialchars($data['subject']['description']) ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="<?= BASE_URL ?>/subjects" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>