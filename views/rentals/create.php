<h2>Thêm Mới Phiếu Thuê</h2>

<?php if (isset($errors['general'])): ?>
    <div style="padding: 10px; background: #f8d7da; color: #721c24; margin-bottom: 15px; border-radius: 4px;">
        <?= e($errors['general']) ?>
    </div>
<?php endif; ?>

<form method="POST" action="/rentals/store">
    <div style="display:none;"><input type="text" name="website" value=""></div>

    <div style="margin-bottom: 15px;">
        <label>Mã Phiếu (*):</label><br>
        <input type="text" name="rental_code" value="<?= old('rental_code') ?>" style="width: 100%; padding: 8px;">
        <?php if (isset($errors['rental_code'])): ?><span style="color: red;"><?= e($errors['rental_code']) ?></span><?php endif; ?>
    </div>

    <div style="margin-bottom: 15px;">
        <label>Tên Khách Hàng (*):</label><br>
        <input type="text" name="customer_name" value="<?= old('customer_name') ?>" style="width: 100%; padding: 8px;">
        <?php if (isset($errors['customer_name'])): ?><span style="color: red;"><?= e($errors['customer_name']) ?></span><?php endif; ?>
    </div>

    <div style="margin-bottom: 15px;">
        <label>Tên Thiết Bị (*):</label><br>
        <input type="text" name="equipment_name" value="<?= old('equipment_name') ?>" style="width: 100%; padding: 8px;">
        <?php if (isset($errors['equipment_name'])): ?><span style="color: red;"><?= e($errors['equipment_name']) ?></span><?php endif; ?>
    </div>

    <div style="margin-bottom: 15px;">
        <label>Tổng Tiền (VNĐ):</label><br>
        <input type="number" name="total_amount" value="<?= old('total_amount', '0') ?>" style="width: 100%; padding: 8px;">
        <?php if (isset($errors['total_amount'])): ?><span style="color: red;"><?= e($errors['total_amount']) ?></span><?php endif; ?>
    </div>

    <div style="margin-bottom: 15px;">
        <label>Trạng Thái:</label><br>
        <select name="status" style="width: 100%; padding: 8px;">
            <option value="pending" <?= old('status') === 'pending' ? 'selected' : '' ?>>Đang chờ (Pending)</option>
            <option value="active" <?= old('status') === 'active' ? 'selected' : '' ?>>Đang thuê (Active)</option>
            <option value="completed" <?= old('status') === 'completed' ? 'selected' : '' ?>>Đã trả (Completed)</option>
        </select>
    </div>

    <button type="submit" style="padding: 10px 20px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer;">Lưu Phiếu Thuê</button>
    <a href="/rentals" style="margin-left: 10px; color: #6c757d; text-decoration: none;">Hủy</a>
</form>