<?php

declare(strict_types=1);

$sidebarBase = $appBase ?? '';
$activeAdminPage = $activeAdminPage ?? 'home';
?>
<aside class="ap-sidebar">
    <a class="ap-brand" href="<?= htmlspecialchars($sidebarBase . '/admin', ENT_QUOTES, 'UTF-8') ?>">TORANO<small>ADMIN PORTAL</small></a>
    <nav aria-label="Điều hướng quản trị">
        <a class="<?= $activeAdminPage === 'home' ? 'active' : '' ?>" href="<?= htmlspecialchars($sidebarBase . '/admin', ENT_QUOTES, 'UTF-8') ?>">
            <svg class="ap-nav-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/></svg>
            <span>Trang chủ</span>
            <?php if ($activeAdminPage === 'home'): ?><i class="ap-nav-dot" aria-hidden="true"></i><?php endif; ?>
        </a>
        <a class="<?= $activeAdminPage === 'products' ? 'active' : '' ?>" href="<?= htmlspecialchars($sidebarBase . '/admin/san-pham', ENT_QUOTES, 'UTF-8') ?>">
            <svg class="ap-nav-icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
            <span>Quản lý sản phẩm</span>
            <?php if ($activeAdminPage === 'products'): ?><i class="ap-nav-dot" aria-hidden="true"></i><?php endif; ?>
        </a>
        <a class="<?= $activeAdminPage === 'categories' ? 'active' : '' ?>" href="<?= htmlspecialchars($sidebarBase . '/admin/danh-muc', ENT_QUOTES, 'UTF-8') ?>">
            <svg class="ap-nav-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h10"/></svg>
            <span>Quản lý danh mục</span>
            <?php if ($activeAdminPage === 'categories'): ?><i class="ap-nav-dot" aria-hidden="true"></i><?php endif; ?>
        </a>
        <a class="<?= $activeAdminPage === 'orders' ? 'active' : '' ?>" href="<?= htmlspecialchars($sidebarBase . '/admin/don-hang', ENT_QUOTES, 'UTF-8') ?>">
            <svg class="ap-nav-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 7h12l-1 13H7L6 7z"/><path d="M9 7a3 3 0 0 1 6 0"/></svg>
            <span>Quản lý đơn hàng</span>
            <?php if ($activeAdminPage === 'orders'): ?><i class="ap-nav-dot" aria-hidden="true"></i><?php endif; ?>
        </a>
        <?php if (\Torano\Auth\Auth::isAdmin()): ?>
        <a class="<?= $activeAdminPage === 'customers' ? 'active' : '' ?>" href="<?= htmlspecialchars($sidebarBase . '/admin/khach-hang', ENT_QUOTES, 'UTF-8') ?>">
            <svg class="ap-nav-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M5 20c.8-3.8 3.3-5.5 7-5.5s6.2 1.7 7 5.5"/></svg>
            <span>Quản lý khách hàng</span>
            <?php if ($activeAdminPage === 'customers'): ?><i class="ap-nav-dot" aria-hidden="true"></i><?php endif; ?>
        </a>
        <a class="<?= $activeAdminPage === 'promotions' ? 'active' : '' ?>" href="<?= htmlspecialchars($sidebarBase . '/admin/khuyen-mai', ENT_QUOTES, 'UTF-8') ?>">
            <svg class="ap-nav-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><circle cx="7" cy="7" r="1.2"/></svg>
            <span>Quản lý khuyến mãi</span>
            <?php if ($activeAdminPage === 'promotions'): ?><i class="ap-nav-dot" aria-hidden="true"></i><?php endif; ?>
        </a>
        <a class="<?= $activeAdminPage === 'staff' ? 'active' : '' ?>" href="<?= htmlspecialchars($sidebarBase . '/admin/nhan-vien', ENT_QUOTES, 'UTF-8') ?>">
            <svg class="ap-nav-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3.2"/><path d="M3 20c.7-3.4 2.8-5 6-5s5.3 1.6 6 5"/><circle cx="17" cy="9" r="2.3"/><path d="M16.5 14.3c2.2.4 3.9 1.8 4.5 4.7"/></svg>
            <span>Quản lý nhân viên</span>
            <?php if ($activeAdminPage === 'staff'): ?><i class="ap-nav-dot" aria-hidden="true"></i><?php endif; ?>
        </a>
        <?php endif; ?>
    </nav>
    <div class="ap-sidebar-footer">
        <a class="ap-settings<?= $activeAdminPage === 'settings' ? ' active' : '' ?>" href="<?= htmlspecialchars($sidebarBase . '/admin/cai-dat', ENT_QUOTES, 'UTF-8') ?>">
            <svg class="ap-nav-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.6.77 1 1.41 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
            <span>Cài đặt hệ thống</span>
            <?php if ($activeAdminPage === 'settings'): ?><i class="ap-nav-dot" aria-hidden="true"></i><?php endif; ?>
        </a>
    </div>
</aside>
