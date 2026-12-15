<?php

declare(strict_types=1);

$e = static function ($value): string { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); };
$activeAdminPage = $module['key'];
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $e($module['title']) ?> | TORANO</title>
    <link rel="stylesheet" href="<?= $e($appBase ?? '') ?>/assets/auth.css?v=20261204">
    <link rel="stylesheet" href="<?= $e($appBase ?? '') ?>/assets/admin-products.css?v=20261210">
    <link rel="stylesheet" href="<?= $e($appBase ?? '') ?>/assets/orders.css?v=20261204">
</head>
<body class="ap-body admin-app-body">
<?php require __DIR__ . '/partials/sidebar.php'; ?>
<div class="ap-main admin-app-content">
        <?php $topbarBreadcrumb = 'HỆ THỐNG QUẢN TRỊ <b>/</b> ' . $e(mb_strtoupper($module['title'], 'UTF-8')); require __DIR__ . '/partials/topbar.php'; ?>
        <main class="admin-main orders-main">
            <section class="orders-heading"><div><span class="auth-eyebrow">HỆ THỐNG QUẢN TRỊ</span><h1><?= $e($module['title']) ?></h1><p>Chức năng này chưa được triển khai. Bạn có thể chọn mục khác ở thanh điều hướng bên trái.</p></div></section>
        </main>
</div>
</body>
</html>
