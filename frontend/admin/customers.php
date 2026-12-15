<?php

declare(strict_types=1);

use Torano\Auth\Auth;

$e = static fn ($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$base = $appBase ?? '';
$activeAdminPage = 'customers';
$topbarBreadcrumb = 'HỆ THỐNG QUẢN TRỊ <b>/</b> <a href="' . $e($base) . '/admin/khach-hang">QUẢN LÝ KHÁCH HÀNG</a>' . ($customer ? ' <b>/</b> CHI TIẾT' : '');
$money = static fn ($value): string => number_format((float) $value, 0, ',', '.') . ' ₫';
$orderStatusLabels = [
    'CHO_XAC_NHAN' => 'Chờ xác nhận',
    'DANG_XU_LY' => 'Đang xử lý',
    'DANG_GIAO' => 'Đang giao',
    'HOAN_THANH' => 'Hoàn thành',
    'DA_HUY' => 'Đã hủy',
];
$paymentStatusLabels = [
    'CHUA_THANH_TOAN' => 'Chưa thanh toán',
    'DA_THANH_TOAN' => 'Đã thanh toán',
    'HOAN_TIEN' => 'Hoàn tiền',
];
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Quản lý khách hàng | TORANO</title>
    <link rel="stylesheet" href="<?= $e($base) ?>/assets/auth.css?v=20261204">
    <link rel="stylesheet" href="<?= $e($base) ?>/assets/admin-products.css?v=20261210">
    <link rel="stylesheet" href="<?= $e($base) ?>/assets/admin-customers.css?v=20261214">
</head>
<body class="ap-body">
<?php require __DIR__ . '/partials/sidebar.php'; ?>
<main class="ap-main">
    <?php require __DIR__ . '/partials/topbar.php'; ?>
    <section class="ap-content customer-content">
        <?php if ($customerToast): ?>
            <div class="ap-alert success" role="status"><?= $e($customerToast) ?></div>
        <?php endif; ?>
        <?php if ($customerError): ?>
            <div class="ap-alert error" role="alert"><?= $e($customerError) ?></div>
        <?php endif; ?>

        <?php if ($customer): ?>
            <?php
            $displayName = (string) ($customer['ten_khach_hang'] ?: 'K');
            $initial = function_exists('mb_substr')
                ? mb_strtoupper(mb_substr($displayName, 0, 1, 'UTF-8'), 'UTF-8')
                : strtoupper(substr($displayName, 0, 1));
            $lockConfirm = !empty($customer['is_locked'])
                ? 'Mở khóa tài khoản khách hàng này?'
                : 'Khóa tài khoản khách hàng này? Khách hàng sẽ không thể đăng nhập.';
            ?>
            <div class="ap-title-row customer-detail-heading">
                <div>
                    <a class="customer-backlink" href="<?= $e($base) ?>/admin/khach-hang">← Danh sách khách hàng</a>
                    <h1>Hồ sơ khách hàng</h1>
                    <p class="customer-subtitle">Thông tin liên hệ và hoạt động mua hàng</p>
                </div>
                <div class="ap-title-actions">
                    <?php if (!empty($customer['ma_tai_khoan'])): ?>
                        <form method="post" action="<?= $e($base) ?>/admin/khach-hang/<?= (int) $customer['ma_khach_hang'] ?>/khoa" onsubmit="return confirm(<?= $e(json_encode($lockConfirm, JSON_UNESCAPED_UNICODE)) ?>);">
                            <?= Auth::csrfField() ?>
                            <input type="hidden" name="return_to" value="detail">
                            <button class="ap-button <?= !empty($customer['is_locked']) ? 'customer-unlock' : 'customer-lock' ?>" type="submit">
                                <?= !empty($customer['is_locked']) ? 'Mở khóa tài khoản' : 'Khóa tài khoản' ?>
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>

            <section class="customer-profile-hero">
                <div class="customer-avatar" aria-hidden="true"><?= $e($initial) ?></div>
                <div class="customer-profile-name">
                    <span class="customer-eyebrow">KHÁCH HÀNG #<?= (int) $customer['ma_khach_hang'] ?></span>
                    <h2><?= $e($customer['ten_khach_hang'] ?: 'Khách hàng chưa cập nhật tên') ?></h2>
                    <p>
                        <?= $e($customer['email'] ?: 'Chưa cập nhật email') ?>
                        <?php if ($customer['so_dien_thoai']): ?>
                            <span>·</span><?= $e($customer['so_dien_thoai']) ?>
                        <?php endif; ?>
                    </p>
                </div>
                <div class="customer-profile-badge <?= !empty($customer['is_locked']) ? 'is-locked' : ($customer['ma_tai_khoan'] ? 'is-linked' : '') ?>">
                    <i></i><?= !empty($customer['is_locked']) ? 'Tài khoản đã khóa' : ($customer['ma_tai_khoan'] ? 'Tài khoản hoạt động' : 'Khách mua nhanh') ?>
                </div>
            </section>

            <div class="customer-detail-metrics">
                <article>
                    <span class="customer-metric-icon gold">₫</span>
                    <div>
                        <small>Tổng giá trị đơn hàng</small>
                        <strong><?= $e($money($customer['total_order_value'])) ?></strong>
                        <small class="customer-metric-caption">Tổng cộng từ các đơn hàng</small>
                    </div>
                </article>
                <article>
                    <span class="customer-metric-icon green">▤</span>
                    <div>
                        <small>Tổng đơn hàng</small>
                        <strong><?= number_format((int) $customer['order_count']) ?></strong>
                        <small class="customer-metric-caption">Đơn hàng trong hệ thống</small>
                    </div>
                </article>
                <article>
                    <span class="customer-metric-icon blue">⌖</span>
                    <div>
                        <small>Địa chỉ đã lưu</small>
                        <strong><?= number_format(count($customer['addresses'])) ?></strong>
                        <small class="customer-metric-caption">Địa chỉ giao hàng</small>
                    </div>
                </article>
                <article>
                    <span class="customer-metric-icon gray">◷</span>
                    <div>
                        <small>Ngày sinh</small>
                        <strong class="customer-metric-date"><?= $customer['ngay_sinh'] ? $e(date('d/m/Y', strtotime($customer['ngay_sinh']))) : '—' ?></strong>
                        <small class="customer-metric-caption">Thông tin cá nhân</small>
                    </div>
                </article>
            </div>

            <div class="customer-detail-grid">
                <section class="customer-panel">
                    <div class="customer-panel-heading">
                        <div>
                            <span class="customer-eyebrow">HỒ SƠ</span>
                            <h2>Thông tin liên hệ</h2>
                        </div>
                        <span class="customer-panel-mark">01</span>
                    </div>
                    <dl class="customer-info">
                        <div><dt>Họ và tên</dt><dd><?= $e($customer['ten_khach_hang'] ?: 'Chưa cập nhật') ?></dd></div>
                        <div><dt>Email khách hàng</dt><dd><?= $e($customer['email'] ?: 'Chưa cập nhật') ?></dd></div>
                        <div><dt>Số điện thoại</dt><dd><?= $e($customer['so_dien_thoai'] ?: 'Chưa cập nhật') ?></dd></div>
                        <div><dt>Email tài khoản</dt><dd><?= $customer['ma_tai_khoan'] ? $e($customer['account_email'] ?: 'Chưa cập nhật') : 'Chưa liên kết tài khoản' ?></dd></div>
                    </dl>
                    <?php if (!empty($customer['is_locked'])): ?>
                        <p class="customer-note is-locked">
                            <span>!</span>
                            <span>Tài khoản này đang bị khóa và không thể đăng nhập vào hệ thống.</span>
                        </p>
                    <?php endif; ?>
                </section>

                <section class="customer-panel">
                    <div class="customer-panel-heading">
                        <div>
                            <span class="customer-eyebrow">GIAO HÀNG</span>
                            <h2>Địa chỉ đã lưu</h2>
                        </div>
                        <span class="customer-panel-mark">02</span>
                    </div>
                    <?php if (!$customer['addresses']): ?>
                        <div class="customer-empty">
                            <span>⌖</span>
                            <p>Khách hàng chưa lưu địa chỉ giao hàng.</p>
                        </div>
                    <?php else: ?>
                        <ul class="customer-addresses">
                            <?php foreach ($customer['addresses'] as $address): ?>
                                <li>
                                    <span class="customer-address-icon">⌖</span>
                                    <span>
                                        <small>ĐỊA CHỈ #<?= (int) $address['ma_dia_chi'] ?></small>
                                        <?= $e($address['dia_chi_cu_the']) ?>
                                    </span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </section>
            </div>

            <section class="customer-panel customer-orders">
                <div class="customer-panel-heading">
                    <div>
                        <span class="customer-eyebrow">LỊCH SỬ MUA HÀNG</span>
                        <h2>Đơn hàng gần đây</h2>
                    </div>
                    <span class="customer-order-count"><?= count($customer['orders']) ?> đơn gần đây</span>
                </div>
                <div class="ap-table-wrap">
                    <table class="ap-table">
                        <thead>
                            <tr>
                                <th>MÃ ĐƠN</th>
                                <th>NGÀY LẬP</th>
                                <th>TRẠNG THÁI</th>
                                <th>THANH TOÁN</th>
                                <th class="customer-right">THÀNH TIỀN</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!$customer['orders']): ?>
                                <tr><td colspan="5" class="ap-empty">Khách hàng chưa có đơn hàng.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($customer['orders'] as $order):
                                $orderStatus = (string) $order['trang_thai'];
                                $paymentStatus = (string) $order['trang_thai_thanh_toan'];
                            ?>
                                <tr>
                                    <td class="ap-id">#<?= (int) $order['ma_don_hang'] ?></td>
                                    <td><?= $e(date('d/m/Y H:i', strtotime($order['ngay_lap']))) ?></td>
                                    <td>
                                        <span class="customer-order-status status-<?= $e(strtolower($orderStatus)) ?>">
                                            <?= $e($orderStatusLabels[$orderStatus] ?? $orderStatus) ?>
                                        </span>
                                    </td>
                                    <td><?= $e($paymentStatusLabels[$paymentStatus] ?? $paymentStatus) ?></td>
                                    <td class="customer-right"><strong><?= $e($money($order['thanh_tien'])) ?></strong></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        <?php else: ?>
            <div class="ap-title-row">
                <div>
                    <h1>Quản lý khách hàng</h1>
                    <p class="customer-subtitle">Tra cứu hồ sơ, thông tin liên hệ và lịch sử mua hàng.</p>
                </div>
                <a class="ap-button" href="<?= $e($base) ?>/admin/khach-hang">Làm mới</a>
            </div>

            <form class="customer-search-form" method="get" action="<?= $e($base) ?>/admin/khach-hang" data-customer-live-search>
                <span aria-hidden="true">⌕</span>
                <input type="search" name="q" value="<?= $e($customerFilters['q']) ?>" placeholder="Tìm theo tên, mã, email, số điện thoại..." aria-label="Tìm theo tên, mã, email, số điện thoại">
            </form>

            <p class="ap-result">Tìm thấy <strong data-customer-count><?= number_format($customerResult['total']) ?></strong> khách hàng</p>

            <div class="ap-table-wrap">
                <table class="ap-table customer-table">
                    <thead>
                        <tr>
                            <th>MÃ</th>
                            <th>KHÁCH HÀNG</th>
                            <th>EMAIL</th>
                            <th>SỐ ĐIỆN THOẠI</th>
                            <th>TÀI KHOẢN</th>
                            <th>ĐƠN HÀNG</th>
                            <th>NGÀY SINH</th>
                            <th class="customer-right">THAO TÁC</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$customerResult['items']): ?>
                            <tr data-server-empty="true"><td colspan="8" class="ap-empty">Không tìm thấy khách hàng phù hợp.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($customerResult['items'] as $item):
                            $searchHaystack = implode(' ', [
                                '#' . (int) $item['ma_khach_hang'],
                                (string) $item['ma_khach_hang'],
                                (string) ($item['ten_khach_hang'] ?? ''),
                                (string) ($item['email'] ?? ''),
                                (string) ($item['so_dien_thoai'] ?? ''),
                                (string) ($item['account_email'] ?? ''),
                            ]);
                            $rowConfirm = !empty($item['is_locked'])
                                ? 'Mở khóa tài khoản khách hàng #' . (int) $item['ma_khach_hang'] . '?'
                                : 'Khóa tài khoản khách hàng #' . (int) $item['ma_khach_hang'] . '? Khách hàng sẽ không thể đăng nhập.';
                        ?>
                            <tr data-customer-row data-search="<?= $e($searchHaystack) ?>">
                                <td class="ap-id">#<?= (int) $item['ma_khach_hang'] ?></td>
                                <td>
                                    <strong><?= $e($item['ten_khach_hang'] ?: 'Chưa cập nhật') ?></strong>
                                    <small class="customer-address-count"><?= (int) $item['address_count'] ?> địa chỉ</small>
                                </td>
                                <td><?= $e($item['email'] ?: '—') ?></td>
                                <td><?= $e($item['so_dien_thoai'] ?: '—') ?></td>
                                <td>
                                    <?php if (empty($item['ma_tai_khoan'])): ?>
                                        <span class="ap-status inactive">Khách nhanh</span>
                                    <?php elseif (!empty($item['is_locked'])): ?>
                                        <span class="ap-status locked">Đã khóa</span>
                                    <?php else: ?>
                                        <span class="ap-status active">Hoạt động</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= number_format((int) $item['order_count']) ?></td>
                                <td><?= $item['ngay_sinh'] ? $e(date('d/m/Y', strtotime($item['ngay_sinh']))) : '—' ?></td>
                                <td>
                                    <div class="ap-actions customer-row-actions">
                                        <a class="ap-mini gold" href="<?= $e($base) ?>/admin/khach-hang/<?= (int) $item['ma_khach_hang'] ?>">Xem</a>
                                        <?php if (!empty($item['ma_tai_khoan'])): ?>
                                            <form method="post" action="<?= $e($base) ?>/admin/khach-hang/<?= (int) $item['ma_khach_hang'] ?>/khoa" onsubmit="return confirm(<?= $e(json_encode($rowConfirm, JSON_UNESCAPED_UNICODE)) ?>);">
                                                <?= Auth::csrfField() ?>
                                                <button class="ap-mini <?= !empty($item['is_locked']) ? 'green-btn' : 'red' ?>" type="submit">
                                                    <?= !empty($item['is_locked']) ? 'Mở khóa' : 'Khóa' ?>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</main>
<?php if (!$customer): ?>
    <script src="<?= $e($base) ?>/assets/admin-customers.js?v=20261214" defer></script>
<?php endif; ?>
</body>
</html>
