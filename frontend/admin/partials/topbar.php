<?php

declare(strict_types=1);

use Torano\Auth\Auth;

$topbarEsc = static fn ($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$topbarBase = $appBase ?? '';
$topbarUser = $currentUser ?? [];
$topbarIsAdmin = ($topbarUser['loai_tai_khoan'] ?? '') === Auth::ROLE_ADMIN;
$topbarUserName = (string) ($topbarUser['ten_hien_thi'] ?? 'Quản trị viên');
$topbarRoleLabel = $topbarIsAdmin ? 'Quản trị viên' : 'Nhân viên';
$topbarBreadcrumb = $topbarBreadcrumb ?? 'HỆ THỐNG QUẢN TRỊ <b>/</b> TRANG CHỦ';
?>
<header class="ap-top">
    <span class="ap-breadcrumb"><?= $topbarBreadcrumb ?></span>
    <div class="ap-top-user">
        <span class="ap-notification" aria-label="Thông báo">
            <span>Thông báo</span>
            <span class="ap-bell-wrap">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/></svg>
                <span class="ap-bell-badge">1</span>
            </span>
        </span>
        <div class="ap-user-menu">
            <div class="ap-user-pill" tabindex="0">
                <span class="ap-user-avatar" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="3.5"/><path d="M5 21c.5-4 2.8-6 7-6s6.5 2 7 6"/></svg>
                </span>
                <span class="ap-user-label">
                    <strong><?= $topbarEsc($topbarUserName) ?></strong>
                    <small><?= $topbarEsc($topbarRoleLabel) ?></small>
                </span>
            </div>
            <div class="ap-user-dropdown">
                <a class="ap-user-drop-item" href="<?= $topbarEsc($topbarBase . '/') ?>">← Về cửa hàng</a>
                <form method="post" action="<?= $topbarEsc($topbarBase . '/dang-xuat') ?>">
                    <?= Auth::csrfField() ?>
                    <button type="submit" class="ap-user-drop-item ap-user-logout">Đăng xuất</button>
                </form>
            </div>
        </div>
    </div>
</header>
<style>
    .ap-user-menu{position:relative}
    .ap-user-menu .ap-user-pill{cursor:pointer}
    .ap-user-dropdown{display:none;position:absolute;top:100%;right:0;min-width:176px;padding:6px;margin-top:4px;background:#fff;border:1px solid #e6e3dd;border-radius:10px;box-shadow:0 12px 28px rgba(17,18,22,.12);z-index:50}
    .ap-user-menu::after{content:'';position:absolute;left:0;right:0;top:100%;height:8px}
    .ap-user-menu:hover .ap-user-dropdown,.ap-user-menu:focus-within .ap-user-dropdown{display:flex;flex-direction:column;gap:2px}
    .ap-user-drop-item{display:flex;align-items:center;width:100%;padding:9px 12px;border:0;border-radius:7px;background:transparent;color:#222;font:600 13px/1.3 inherit;text-align:left;text-decoration:none;cursor:pointer}
    .ap-user-drop-item:hover{background:#f5f3ee}
    .ap-user-logout{color:#b83227}
    .ap-user-logout:hover{background:#fdecec}
</style>
