<?php

declare(strict_types=1);

use Torano\Auth\Auth;

$e = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
$homeUrl = ($appBase ?? '') . '/';
$registerAction = ($appBase ?? '') . '/dang-ky';
$loginUrl = ($appBase ?? '') . '/dang-nhap';
$old = is_array($oldRegister ?? null) ? $oldRegister : [];
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#17181c">
    <title>Đăng ký tài khoản | TORANO</title>
    <link rel="stylesheet" href="<?= $e($appBase ?? '') ?>/assets/home.css?v=20261208-menu">
    <link rel="stylesheet" href="<?= $e($appBase ?? '') ?>/assets/auth.css?v=20261208-menu">
</head>
<body class="auth-body">
    <?php require dirname(__DIR__) . '/partials/header.php'; ?>
    <main class="auth-shell">
        <section class="auth-card">
            <a class="auth-brand" href="<?= $e($homeUrl) ?>">TORANO</a>
            <span class="auth-eyebrow">THÀNH VIÊN MỚI</span>
            <h1>Đăng ký tài khoản</h1>
            <p class="auth-sub">Tạo tài khoản khách hàng để lưu giỏ hàng và theo dõi đơn hàng.</p>

            <?php if (!empty($errorMessage)): ?>
                <div class="auth-alert auth-alert-error" role="alert"><?= $e($errorMessage) ?></div>
            <?php endif; ?>

            <form class="auth-form" action="<?= $e($registerAction) ?>" method="post" novalidate>
                <?= Auth::csrfField() ?>

                <label class="auth-field">
                    <span>Họ và tên</span>
                    <input
                        type="text"
                        name="ten_khach_hang"
                        value="<?= $e($old['ten_khach_hang'] ?? '') ?>"
                        placeholder="Nguyễn Văn A"
                        autocomplete="name"
                        required
                        autofocus
                    >
                </label>

                <label class="auth-field">
                    <span>Email</span>
                    <input
                        type="email"
                        name="email"
                        value="<?= $e($old['email'] ?? '') ?>"
                        placeholder="ban@example.com"
                        autocomplete="email"
                        required
                    >
                </label>

                <label class="auth-field">
                    <span>Số điện thoại <small>(không bắt buộc)</small></span>
                    <input
                        type="tel"
                        name="so_dien_thoai"
                        value="<?= $e($old['so_dien_thoai'] ?? '') ?>"
                        placeholder="0912345678"
                        autocomplete="tel"
                    >
                </label>

                <label class="auth-field">
                    <span>Mật khẩu</span>
                    <div class="auth-password-wrap">
                        <input
                            type="password"
                            name="password"
                            id="register-password"
                            placeholder="Ít nhất 6 ký tự"
                            autocomplete="new-password"
                            minlength="6"
                            required
                        >
                        <button type="button" class="auth-toggle-pw" data-target="register-password" aria-label="Hiện hoặc ẩn mật khẩu">Hiện</button>
                    </div>
                </label>

                <label class="auth-field">
                    <span>Xác nhận mật khẩu</span>
                    <div class="auth-password-wrap">
                        <input
                            type="password"
                            name="password_confirmation"
                            id="register-password-confirm"
                            placeholder="Nhập lại mật khẩu"
                            autocomplete="new-password"
                            minlength="6"
                            required
                        >
                        <button type="button" class="auth-toggle-pw" data-target="register-password-confirm" aria-label="Hiện hoặc ẩn mật khẩu">Hiện</button>
                    </div>
                </label>

                <button type="submit" class="auth-btn auth-btn-primary auth-btn-block">TẠO TÀI KHOẢN</button>
            </form>

            <div class="auth-footer-links">
                <span>Đã có tài khoản? <a href="<?= $e($loginUrl) ?>">Đăng nhập</a></span>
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
