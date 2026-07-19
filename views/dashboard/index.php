<div style="display: flex; justify-content: space-between; align-items: center;">
    <h2>Chào mừng, <?= e($_SESSION['user_name'] ?? 'Bạn') ?>!</h2>
    <form method="POST" action="/logout">
        <button type="submit" style="padding: 8px 15px; background: #dc3545; color: white; border: none; cursor: pointer; border-radius: 4px;">Đăng xuất</button>
    </form>
</div>

<p>Bạn đang đăng nhập với quyền: <strong><?= e(strtoupper($_SESSION['role'] ?? 'STAFF')) ?></strong></p>

<hr>

<p>Đây là khu vực quản trị trung tâm. Từ đây bạn có thể quản lý Khách thuê và Phiếu thuê.</p>

<div style="margin-top: 20px;">
    <!-- Nút chuyển sang trang Quản lý Khách thuê -->
    <a href="/renters" style="display: inline-block; padding: 10px 15px; background: #6c757d; color: white; text-decoration: none; border-radius: 4px;">
        Quản lý Khách Thuê (Renters)
    </a>

    <!-- Nút chuyển sang trang Quản lý Phiếu thuê -->
    <a href="/rentals" style="display: inline-block; padding: 10px 15px; background: #fd7e14; color: white; text-decoration: none; border-radius: 4px; margin-left: 10px;">
        Quản lý Phiếu Thuê (Rentals)
    </a>
</div>