<?php

declare(strict_types=1);

use Torano\Auth\Auth;

$e = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
$homeUrl = ($appBase ?? '') . '/';
$loginAction = ($appBase ?? '') . '/dang-nhap';
$registerUrl = ($appBase ?? '') . '/dang-ky';
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#17181c">
    <title>Đăng nhập | TORANO</title>
    <link rel="stylesheet" href="<?= $e($appBase ?? '') ?>/assets/home.css?v=20261208-menu">
    <link rel="stylesheet" href="<?= $e($appBase ?? '') ?>/assets/auth.css?v=20261208-menu">
</head>
<body class="auth-body">
    <?php require dirname(__DIR__) . '/partials/header.php'; ?>
    <main class="auth-shell">
        <section class="auth-card">
            <a class="auth-brand" href="<?= $e($homeUrl) ?>">TORANO</a>
            <span class="auth-eyebrow">TÀI KHOẢN THÀNH VIÊN</span>
            <h1>Đăng nhập</h1>
            <p class="auth-sub">Đăng nhập để mua sắm thuận tiện hoặc truy cập khu vực quản trị.</p>

            <?php if (!empty($errorMessage)): ?>
                <div class="auth-alert auth-alert-error" role="alert"><?= $e($errorMessage) ?></div>
            <?php endif; ?>

            <form class="auth-form" action="<?= $e($loginAction) ?>" method="post" novalidate>
                <?= Auth::csrfField() ?>
                <?php if (!empty($redirectTarget)): ?>
                    <input type="hidden" name="redirect" value="<?= $e($redirectTarget) ?>">
                <?php endif; ?>

                <label class="auth-field">
                    <span>Email</span>
                    <input
                        type="email"
                        name="email"
                        value="<?= $e($oldEmail ?? '') ?>"
                        placeholder="ban@example.com"
                        autocomplete="email"
                        required
                        autofocus
                    >
                </label>

                <label class="auth-field">
                    <span>Mật khẩu</span>
                    <div class="auth-password-wrap">
                        <input
                            type="password"
                            name="password"
                            id="login-password"
                            placeholder="Nhập mật khẩu"
                            autocomplete="current-password"
                            required
                        >
                        <button type="button" class="auth-toggle-pw" data-target="login-password" aria-label="Hiện hoặc ẩn mật khẩu">Hiện</button>
                    </div>
                </label>

                <button type="submit" class="auth-btn auth-btn-primary auth-btn-block">ĐĂNG NHẬP</button>
            </form>

            <div class="auth-footer-links">
                <span>Chưa có tài khoản? <a href="<?= $e($registerUrl) ?>">Đăng ký ngay</a></span>
                <a class="auth-back-link" href="<?= $e($homeUrl) ?>">← Quay về trang chủ</a>
            </div>
        </section>
    </main>
    <script>
        document.querySelectorAll('.auth-toggle-pw').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var input = document.getElementById(btn.dataset.target);
                if (!input) return;
                var showing = input.type === 'text';
                input.type = showing ? 'password' : 'text';
                btn.textContent = showing ? 'Hiện' : 'Ẩn';
            });
        });
    </script>
    <script src="<?= $e($appBase ?? '') ?>/assets/home.js?v=20261208-menu" defer></script>
</body>
</html>
