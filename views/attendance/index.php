<h2>Input Absensi</h2>
<div class="card mt-3">
    <div class="card-body">
        <form action="<?= BASE_URL ?>/attendance/create" method="GET">
            <div class="row">
                <div class="col-md-5 mb-3">
                    <label for="class_id" class="form-label">Pilih Kelas</label>
                    <select class="form-select" id="class_id" name="class_id" required>
                        <option value="">-- Pilih Kelas --</option>
                        <?php foreach ($data['classes'] as $class): ?>
                            <option value="<?= $class['id'] ?>">
                                <?= htmlspecialchars($class['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-5 mb-3">
                    <label for="date" class="form-label">Tanggal</label>
                    <input type="date" class="form-control" id="date" name="date" required value="<?= date('Y-m-d') ?>">
                </div>
                <div class="col-md-2 mb-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Lanjut</button>
                </div>
            </div>
        </form>
    </div>
</div>