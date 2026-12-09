<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-md-8 offset-md-2">
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">THÊM MỚI LỚP HỌC</h4>
        </div>
        <div class="card-body">
            <?php require __DIR__ . '/../layouts/errors.php'; ?>
            <form method="POST" action="index.php?action=class-create">
                <div class="mb-3">
                    <label class="form-label">Mã lớp</label>
                    <input type="text" name="class_code" class="form-control text-uppercase" placeholder="Ví dụ: DA23TTA" minlength="3" maxlength="15" pattern="[A-Za-z0-9]{3,15}" title="Chỉ gồm chữ và số, 3-15 ký tự" value="<?= htmlspecialchars($old['class_code'] ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tên lớp</label>
                    <input type="text" name="class_name" class="form-control" placeholder="Ví dụ: Đại học Công nghệ thông tin A 2023" maxlength="100" value="<?= htmlspecialchars($old['class_name'] ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Thuộc Ngành</label>
                    <select name="major_code" class="form-select" required>
                        <option value="">-- Chọn Ngành --</option>
                        <?php foreach ($majors as $m): ?>
                            <option value="<?= htmlspecialchars($m['major_code']) ?>" <?= (($old['major_code'] ?? '') == $m['major_code']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($m['major_name']) ?> (<?= htmlspecialchars($m['major_code']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-success">Lưu lớp học</button>
                <a href="index.php?action=classes" class="btn btn-secondary">Hủy bỏ</a>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
