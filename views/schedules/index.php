<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Jadwal Pelajaran</h2>
    <?php if ($data['class_id']): ?>
        <a href="<?= BASE_URL ?>/schedules/manage?class_id=<?= $data['class_id'] ?>" class="btn btn-primary">Atur Jadwal</a>
    <?php endif; ?>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form action="<?= BASE_URL ?>/schedules" method="GET" class="d-flex align-items-center gap-2">
            <label>Pilih Kelas:</label>
            <select name="class_id" class="form-select w-auto" onchange="this.form.submit()">
                <option value="">-- Pilih --</option>
                <?php foreach ($data['classes'] as $class): ?>
                     <option value="<?= $class['id'] ?>" <?= $data['class_id'] == $class['id'] ? 'selected' : '' ?>>
                        <?= $class['name'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>
</div>

<?php if ($data['class_id']): ?>
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Jam</th>
                        <?php foreach ($data['days'] as $day): ?>
                            <th><?= $day ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data['lesson_hours'])): ?>
                        <tr><td colspan="7">Belum ada pengaturan jam pelajaran.</td></tr>
                    <?php else: ?>
                        <?php foreach ($data['lesson_hours'] as $lh): ?>
                            <tr>
                                <td class="bg-light">
                                    <strong><?= $lh['name'] ?></strong><br>
                                    <small><?= substr($lh['start_time'],0,5) ?> - <?= substr($lh['end_time'],0,5) ?></small>
                                </td>
                                <?php foreach ($data['days'] as $day): ?>
                                    <td>
                                        <?php if (isset($data['schedules'][$lh['id']][$day])): ?>
                                            <?php $sch = $data['schedules'][$lh['id']][$day]; ?>
                                            <div class="fw-bold"><?= $sch['subject_name'] ?></div>
                                            <div class="small text-muted"><?= $sch['teacher_name'] ?></div>
                                            <?php if(isset($sch['room_name'])): ?>
                                                <div class="badge bg-info text-dark"><?= $sch['room_name'] ?></div>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>
