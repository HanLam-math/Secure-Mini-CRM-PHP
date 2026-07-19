<h2>Cập Nhật Phiếu Thuê #<?= e((string)$rental['rental_code']) ?></h2>

<form method="POST" action="/rentals/update">
    <input type="hidden" name="id" value="<?= e((string)$rental['id']) ?>">

    <div style="margin-bottom: 15px;">
        <label>Mã Phiếu (*):</label><br>
        <input type="text" name="rental_code" value="<?= e($rental['rental_code']) ?>" style="width: 100%; padding: 8px;">
        <?php if (isset($errors['rental_code'])): ?><span style="color: red;"><?= e($errors['rental_code']) ?></span><?php endif; ?>
    </div>

    <div style="margin-bottom: 15px;">
        <label>Tên Khách Hàng (*):</label><br>
        <input type="text" name="customer_name" value="<?= e($rental['customer_name']) ?>" style="width: 100%; padding: 8px;">
        <?php if (isset($errors['customer_name'])): ?><span style="color: red;"><?= e($errors['customer_name']) ?></span><?php endif; ?>
    </div>

    <div style="margin-bottom: 15px;">
        <label>Tên Thiết Bị (*):</label><br>
        <input type="text" name="equipment_name" value="<?= e($rental['equipment_name']) ?>" style="width: 100%; padding: 8px;">
        <?php if (isset($errors['equipment_name'])): ?><span style="color: red;"><?= e($errors['equipment_name']) ?></span><?php endif; ?>
    </div>

    <div style="margin-bottom: 15px;">
        <label>Tổng Tiền (VNĐ):</label><br>
        <input type="number" name="total_amount" value="<?= e((string)$rental['total_amount']) ?>" style="width: 100%; padding: 8px;">
        <?php if (isset($errors['total_amount'])): ?><span style="color: red;"><?= e($errors['total_amount']) ?></span><?php endif; ?>
    </div>

    <div style="margin-bottom: 15px;">
        <label>Trạng Thái:</label><br>
        <select name="status" style="width: 100%; padding: 8px;">
            <option value="pending" <?= $rental['status'] === 'pending' ? 'selected' : '' ?>>Đang chờ (Pending)</option>
            <option value="active" <?= $rental['status'] === 'active' ? 'selected' : '' ?>>Đang thuê (Active)</option>
            <option value="completed" <?= $rental['status'] === 'completed' ? 'selected' : '' ?>>Đã trả (Completed)</option>
        </select>
    </div>

    <button type="submit" style="padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;">Cập Nhật</button>
    <a href="/rentals" style="margin-left: 10px; color: #6c757d; text-decoration: none;">Quay Lại</a>
</form>