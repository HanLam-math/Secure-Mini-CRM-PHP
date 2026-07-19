<h2>Cập Nhật Khách Thuê #<?= e((string)$renter['id']) ?></h2>

<form method="POST" action="/renters/update">
    <input type="hidden" name="id" value="<?= e((string)$renter['id']) ?>">

    <div style="margin-bottom: 15px;">
        <label>Họ và Tên (*):</label><br>
        <input type="text" name="name" value="<?= e($renter['name']) ?>" style="width: 100%; padding: 8px;">
        <?php if (isset($errors['name'])): ?>
            <span style="color: red; font-size: 0.9em;"><?= e($errors['name']) ?></span>
        <?php endif; ?>
    </div>

    <div style="margin-bottom: 15px;">
        <label>Email (*):</label><br>
        <input type="email" name="email" value="<?= e($renter['email']) ?>" style="width: 100%; padding: 8px;">
        <?php if (isset($errors['email'])): ?>
            <span style="color: red; font-size: 0.9em;"><?= e($errors['email']) ?></span>
        <?php endif; ?>
    </div>

    <div style="margin-bottom: 15px;">
        <label>Số điện thoại:</label><br>
        <input type="text" name="phone" value="<?= e($renter['phone'] ?? '') ?>" style="width: 100%; padding: 8px;">
    </div>

    <div style="margin-bottom: 15px;">
        <label>Trạng thái:</label><br>
        <select name="status" style="width: 100%; padding: 8px;">
            <option value="new" <?= $renter['status'] === 'new' ? 'selected' : '' ?>>Mới đăng ký (New)</option>
            <option value="contacted" <?= $renter['status'] === 'contacted' ? 'selected' : '' ?>>Đã liên hệ (Contacted)</option>
            <option value="qualified" <?= $renter['status'] === 'qualified' ? 'selected' : '' ?>>Đủ điều kiện (Qualified)</option>
            <option value="lost" <?= $renter['status'] === 'lost' ? 'selected' : '' ?>>Không thuê nữa (Lost)</option>
        </select>
    </div>

    <div style="margin-bottom: 15px;">
        <label>Ghi chú:</label><br>
        <textarea name="note" style="width: 100%; padding: 8px; height: 80px;"><?= e($renter['note'] ?? '') ?></textarea>
    </div>

    <button type="submit" style="padding: 10px 20px; background: #007bff; color: white; border: none; cursor: pointer; border-radius: 4px;">Cập Nhật</button>
    <a href="/renters" style="margin-left: 10px; color: #6c757d; text-decoration: none;">Quay Lại</a>
</form>