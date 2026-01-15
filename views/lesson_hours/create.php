<h2>Tambah Jam Pelajaran</h2>
<div class="card mt-3">
    <div class="card-body">
        <form action="<?= BASE_URL ?>/lesson-hours/store" method="POST">
            <div class="mb-3">
                <label for="name" class="form-label">Nama (Contoh: Jam 1, Istirahat)</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="start_time" class="form-label">Jam Mulai</label>
                    <input type="time" class="form-control" id="start_time" name="start_time" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="end_time" class="form-label">Jam Selesai</label>
                    <input type="time" class="form-control" id="end_time" name="end_time" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= BASE_URL ?>/lesson-hours" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>