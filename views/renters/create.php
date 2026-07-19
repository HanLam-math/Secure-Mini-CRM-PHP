<h2>Thêm Mới Khách Thuê</h2>

<?php if (isset($errors['general'])): ?>
    <div style="padding: 10px; background: #f8d7da; color: #721c24; margin-bottom: 15px; border-radius: 4px;">
        <?= e($errors['general']) ?>
    </div>
<?php endif; ?>

<form method="POST" action="/renters/store">
    <div style="display:none;">
        <label>Nếu bạn là người thường, ĐỪNG ĐIỀN vào ô này:</label>
        <input type="text" name="website" value="">
    </div>

    <div style="margin-bottom: 15px;">
        <label>Họ và Tên (*):</label><br>
        <input type="text" name="name" value="<?= old('name') ?>" style="width: 100%; padding: 8px;">
        <?php if (isset($errors['name'])): ?>
            <span style="color: red; font-size: 0.9em;"><?= e($errors['name']) ?></span>
        <?php endif; ?>
    </div>

    <div style="margin-bottom: 15px;">
        <label>Email (*):</label><br>
        <input type="email" name="email" value="<?= old('email') ?>" style="width: 100%; padding: 8px;">
        <?php if (isset($errors['email'])): ?>
            <span style="color: red; font-size: 0.9em;"><?= e($errors['email']) ?></span>
        <?php endif; ?>
    </div>

    <div style="margin-bottom: 15px;">
        <label>Số điện thoại:</label><br>
        <input type="text" name="phone" value="<?= old('phone') ?>" style="width: 100%; padding: 8px;">
    </div>

    <button type="submit" style="padding: 10px 20px; background: #28a745; color: white; border: none; cursor: pointer; border-radius: 4px;">Lưu Khách Thuê</button>
    <a href="/renters" style="margin-left: 10px; color: #6c757d; text-decoration: none;">Hủy</a>
</form>