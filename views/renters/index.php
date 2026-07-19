<div style="display: flex; justify-content: space-between; align-items: center;">
    <h2>Danh sách Khách thuê (Renters)</h2>
    <a href="/renters/create" style="padding: 8px 15px; background: #28a745; color: white; text-decoration: none; border-radius: 4px;">+ Thêm Khách</a>
</div>

<form method="GET" action="/renters" style="margin-bottom: 20px;">
    <input type="text" name="q" value="<?= e($keyword ?? '') ?>" placeholder="Tìm tên, email, SĐT..." style="padding: 8px; width: 250px;">
    <button type="submit" style="padding: 8px 15px; background: #007bff; color: white; border: none; cursor: pointer;">Tìm kiếm</button>
    <?php if (!empty($keyword)): ?>
        <a href="/renters" style="margin-left: 10px; color: red; text-decoration: none;">x Xóa bộ lọc</a>
    <?php endif; ?>
</form>

<table border="1" style="width: 100%; border-collapse: collapse; text-align: left; background: white;">
    <thead>
        <tr style="background: #e9ecef;">
            <th style="padding: 10px;">ID</th>
            <th style="padding: 10px;">Họ Tên</th>
            <th style="padding: 10px;">Email</th>
            <th style="padding: 10px;">SĐT</th>
            <th style="padding: 10px;">Trạng thái</th>
            <th style="padding: 10px;">Thao tác</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($renters)): ?>
            <tr><td colspan="6" style="padding: 10px; text-align: center;">Chưa có khách thuê nào.</td></tr>
        <?php else: ?>
            <?php foreach ($renters as $r): ?>
            <tr>
                <td style="padding: 10px;"><?= e((string)$r['id']) ?></td>
                <td style="padding: 10px;"><?= e($r['name']) ?></td>
                <td style="padding: 10px;"><?= e($r['email']) ?></td>
                <td style="padding: 10px;"><?= e($r['phone'] ?? 'Chưa có') ?></td>
                <td style="padding: 10px;">
                    <span style="padding: 3px 8px; border-radius: 12px; font-size: 0.9em; background: #17a2b8; color: white;">
                        <?= e($r['status']) ?>
                    </span>
                </td>
                <td style="padding: 10px;">
                    <a href="/renters/edit?id=<?= e((string)$r['id']) ?>" style="color: #ffc107; text-decoration: none;">Sửa</a> |
                    <form method="POST" action="/renters/delete" style="display:inline;" onsubmit="return confirm('Chắc chắn xóa?');">
                        <input type="hidden" name="id" value="<?= e((string)$r['id']) ?>">
                        <button type="submit" style="background: none; border: none; color: #dc3545; cursor: pointer; padding: 0; text-decoration: underline;">Xóa</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<div style="margin-top: 15px; display: flex; justify-content: space-between;">
    <span>Trang <?= e((string)$page) ?> / <?= e((string)$totalPages) ?> (Tổng: <?= e((string)$totalItems) ?> khách)</span>
    <div>
        <?php if ($page > 1): ?>
            <a href="/renters?page=<?= $page - 1 ?>&q=<?= urlencode($keyword) ?>" style="padding: 5px 10px; border: 1px solid #ccc; text-decoration: none;">&laquo; Trước</a>
        <?php endif; ?>
        
        <?php if ($page < $totalPages): ?>
            <a href="/renters?page=<?= $page + 1 ?>&q=<?= urlencode($keyword) ?>" style="padding: 5px 10px; border: 1px solid #ccc; text-decoration: none;">Sau &raquo;</a>
        <?php endif; ?>
    </div>
</div>