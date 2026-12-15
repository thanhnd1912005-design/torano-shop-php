<?php

declare(strict_types=1);

use Torano\Auth\Auth;

$e = static fn ($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$base = $appBase ?? '';
$activeAdminPage = 'staff';
$breadcrumbSuffix = '';
if ($staffMode === 'detail' && $staff) {
    $breadcrumbSuffix = ' <b>/</b> CHI TIẾT';
} elseif ($staffMode === 'form') {
    $breadcrumbSuffix = $staffEditing ? ' <b>/</b> CHỈNH SỬA' : ' <b>/</b> THÊM MỚI';
}
$topbarBreadcrumb = 'HỆ THỐNG QUẢN TRỊ <b>/</b> <a href="' . $e($base) . '/admin/nhan-vien">QUẢN LÝ NHÂN VIÊN</a>' . $breadcrumbSuffix;
$money = static fn ($value): string => $value === null ? '—' : number_format((float) $value, 0, ',', '.') . ' ₫';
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
    <title>Quản lý nhân viên | TORANO</title>
    <link rel="stylesheet" href="<?= $e($base) ?>/assets/auth.css?v=20261204">
    <link rel="stylesheet" href="<?= $e($base) ?>/assets/admin-products.css?v=20261210">
    <link rel="stylesheet" href="<?= $e($base) ?>/assets/admin-customers.css?v=20261214">
    <link rel="stylesheet" href="<?= $e($base) ?>/assets/admin-staff.css?v=20261216">
</head>
<body class="ap-body">
<?php require __DIR__ . '/partials/sidebar.php'; ?>
<main class="ap-main">
    <?php require __DIR__ . '/partials/topbar.php'; ?>
    <section class="ap-content customer-content">
        <?php if ($staffToast): ?>
            <div class="ap-alert success" role="status"><?= $e($staffToast) ?></div>
        <?php endif; ?>
        <?php if ($staffError): ?>
            <div class="ap-alert error" role="alert"><?= $e($staffError) ?></div>
        <?php endif; ?>

        <?php if ($staffMode === 'detail' && $staff): ?>
            <?php
            $displayName = (string) ($staff['ten_nhan_vien'] ?: 'N');
            $initial = function_exists('mb_substr')
                ? mb_strtoupper(mb_substr($displayName, 0, 1, 'UTF-8'), 'UTF-8')
                : strtoupper(substr($displayName, 0, 1));
            $lockConfirm = !empty($staff['is_locked'])
                ? 'Mở khóa tài khoản nhân viên này?'
                : 'Khóa tài khoản nhân viên này? Nhân viên sẽ không thể đăng nhập.';
            ?>
            <div class="ap-title-row customer-detail-heading">
                <div>
                    <a class="customer-backlink" href="<?= $e($base) ?>/admin/nhan-vien">← Danh sách nhân viên</a>
                    <h1>Hồ sơ nhân viên</h1>
                    <p class="customer-subtitle">Thông tin nhân sự, phân cấp quản lý và đơn hàng phụ trách</p>
                </div>
                <div class="ap-title-actions">
                    <a class="ap-button" href="<?= $e($base) ?>/admin/nhan-vien/<?= (int) $staff['ma_nhan_vien'] ?>/sua">Chỉnh sửa</a>
                    <?php if (!empty($staff['can_lock'])): ?>
                        <form method="post" action="<?= $e($base) ?>/admin/nhan-vien/<?= (int) $staff['ma_nhan_vien'] ?>/khoa" onsubmit="return confirm(<?= $e(json_encode($lockConfirm, JSON_UNESCAPED_UNICODE)) ?>);">
                            <?= Auth::csrfField() ?>
                            <input type="hidden" name="return_to" value="detail">
                            <button class="ap-button <?= !empty($staff['is_locked']) ? 'customer-unlock' : 'customer-lock' ?>" type="submit">
                                <?= !empty($staff['is_locked']) ? 'Mở khóa tài khoản' : 'Khóa tài khoản' ?>
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>

            <section class="customer-profile-hero">
                <div class="customer-avatar" aria-hidden="true"><?= $e($initial) ?></div>
                <div class="customer-profile-name">
                    <span class="customer-eyebrow">NHÂN VIÊN #<?= (int) $staff['ma_nhan_vien'] ?></span>
                    <h2><?= $e($staff['ten_nhan_vien'] ?: 'Nhân viên chưa cập nhật tên') ?></h2>
                    <p>
                        <?= $e($staff['account_email'] ?: 'Chưa liên kết email tài khoản') ?>
                        <?php if (!empty($staff['manager_name'])): ?>
                            <span>·</span>Quản lý: <?= $e($staff['manager_name']) ?>
                        <?php endif; ?>
                    </p>
                </div>
                <div class="customer-profile-badge <?= !empty($staff['is_locked']) ? 'is-locked' : ($staff['ma_tai_khoan'] ? 'is-linked' : '') ?>">
                    <i></i><?= !empty($staff['is_locked']) ? 'Tài khoản đã khóa' : ($staff['ma_tai_khoan'] ? 'Tài khoản hoạt động' : 'Chưa liên kết') ?>
                </div>
            </section>

            <div class="customer-detail-metrics">
                <article>
                    <span class="customer-metric-icon gold">₫</span>
                    <div>
                        <small>Lương cơ bản</small>
                        <strong><?= $e($money($staff['luong'])) ?></strong>
                        <small class="customer-metric-caption">Mức lương hiện tại</small>
                    </div>
                </article>
                <article>
                    <span class="customer-metric-icon green">▤</span>
                    <div>
                        <small>Đơn đã phụ trách</small>
                        <strong><?= number_format((int) $staff['order_count']) ?></strong>
                        <small class="customer-metric-caption">Đơn hàng được phân công</small>
                    </div>
                </article>
                <article>
                    <span class="customer-metric-icon blue">₫</span>
                    <div>
                        <small>Giá trị đơn xử lý</small>
                        <strong><?= $e($money($staff['total_order_value'])) ?></strong>
                        <small class="customer-metric-caption">Không tính đơn đã hủy</small>
                    </div>
                </article>
                <article>
                    <span class="customer-metric-icon gray">◎</span>
                    <div>
                        <small>Nhân viên trực thuộc</small>
                        <strong><?= number_format(count($staff['subordinates'])) ?></strong>
                        <small class="customer-metric-caption">Báo cáo trực tiếp</small>
                    </div>
                </article>
            </div>

            <div class="customer-detail-grid">
                <section class="customer-panel">
                    <div class="customer-panel-heading">
                        <div>
                            <span class="customer-eyebrow">NHÂN SỰ</span>
                            <h2>Thông tin nhân sự</h2>
                        </div>
                        <span class="customer-panel-mark">01</span>
                    </div>
                    <dl class="customer-info">
                        <div><dt>Họ và tên</dt><dd><?= $e($staff['ten_nhan_vien'] ?: 'Chưa cập nhật') ?></dd></div>
                        <div><dt>Email tài khoản</dt><dd><?= $staff['ma_tai_khoan'] ? $e($staff['account_email'] ?: 'Chưa cập nhật') : 'Chưa liên kết tài khoản' ?></dd></div>
                        <div>
                            <dt>Quản lý trực tiếp</dt>
                            <dd>
                                <?php if (!empty($staff['ma_quan_ly']) && !empty($staff['manager_name'])): ?>
                                    <a class="staff-manager-link" href="<?= $e($base) ?>/admin/nhan-vien/<?= (int) $staff['ma_quan_ly'] ?>">
                                        #<?= (int) $staff['ma_quan_ly'] ?> · <?= $e($staff['manager_name']) ?>
                                    </a>
                                <?php else: ?>
                                    Không có
                                <?php endif; ?>
                            </dd>
                        </div>
                        <div><dt>Lương cơ bản</dt><dd><?= $e($money($staff['luong'])) ?></dd></div>
                    </dl>
                    <?php if (!empty($staff['is_locked'])): ?>
                        <p class="customer-note is-locked">
                            <span>!</span>
                            <span>Tài khoản này đang bị khóa và không thể đăng nhập vào hệ thống.</span>
                        </p>
                    <?php endif; ?>
                </section>

                <section class="customer-panel">
                    <div class="customer-panel-heading">
                        <div>
                            <span class="customer-eyebrow">PHÂN CẤP</span>
                            <h2>Nhân viên trực thuộc</h2>
                        </div>
                        <span class="customer-panel-mark">02</span>
                    </div>
                    <?php if (!$staff['subordinates']): ?>
                        <div class="customer-empty">
                            <span>◎</span>
                            <p>Chưa có nhân viên nào trực thuộc.</p>
                        </div>
                    <?php else: ?>
                        <ul class="customer-addresses">
                            <?php foreach ($staff['subordinates'] as $sub): ?>
                                <li>
                                    <span class="customer-address-icon">◎</span>
                                    <span>
                                        <small>NHÂN VIÊN #<?= (int) $sub['ma_nhan_vien'] ?></small>
                                        <a class="staff-subordinate-link" href="<?= $e($base) ?>/admin/nhan-vien/<?= (int) $sub['ma_nhan_vien'] ?>">
                                            <?= $e($sub['ten_nhan_vien'] ?: 'Chưa cập nhật') ?>
                                        </a>
                                        <?php if (!empty($sub['account_email'])): ?>
                                            <small class="staff-subordinate-email"><?= $e($sub['account_email']) ?></small>
                                        <?php endif; ?>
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
                        <span class="customer-eyebrow">LỊCH SỬ XỬ LÝ</span>
                        <h2>Đơn hàng gần đây đã phụ trách</h2>
                    </div>
                    <span class="customer-order-count"><?= count($staff['orders']) ?> đơn gần đây</span>
                </div>
                <div class="ap-table-wrap">
                    <table class="ap-table">
                        <thead>
                            <tr>
                                <th>MÃ ĐƠN</th>
                                <th>KHÁCH HÀNG</th>
                                <th>NGÀY LẬP</th>
                                <th>TRẠNG THÁI</th>
                                <th>THANH TOÁN</th>
                                <th class="customer-right">THÀNH TIỀN</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!$staff['orders']): ?>
                                <tr><td colspan="6" class="ap-empty">Nhân viên chưa phụ trách đơn hàng nào.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($staff['orders'] as $order):
                                $orderStatus = (string) $order['trang_thai'];
                                $paymentStatus = (string) $order['trang_thai_thanh_toan'];
                            ?>
                                <tr>
                                    <td class="ap-id"><a class="staff-manager-link" href="<?= $e($base) ?>/admin/don-hang?id=<?= (int) $order['ma_don_hang'] ?>">#<?= (int) $order['ma_don_hang'] ?></a></td>
                                    <td><?= $e($order['ten_khach_hang'] ?: '—') ?></td>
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
        <?php elseif ($staffMode === 'form'): ?>
            <?php
            $formAction = $staffEditing
                ? $base . '/admin/nhan-vien/' . (int) $staff['ma_nhan_vien'] . '/luu'
                : $base . '/admin/nhan-vien/luu';
            $cancelUrl = $staffEditing
                ? $base . '/admin/nhan-vien/' . (int) $staff['ma_nhan_vien']
                : $base . '/admin/nhan-vien';
            $valName = $staffEditing ? ($staff['ten_nhan_vien'] ?? '') : ($staffOld['ten_nhan_vien'] ?? '');
            $valEmail = $staffEditing ? ($staff['account_email'] ?? '') : ($staffOld['email'] ?? '');
            $valSalary = $staffOld['luong'] ?? (isset($staff['luong']) && $staff['luong'] !== null ? (string) (float) $staff['luong'] : '');
            $valManager = (string) ($staffOld['ma_quan_ly'] ?? ($staff['ma_quan_ly'] ?? ''));
            ?>
            <div class="ap-title-row customer-detail-heading">
                <div>
                    <a class="customer-backlink" href="<?= $e($cancelUrl) ?>">
                        <?= $staffEditing ? '← Hồ sơ nhân viên' : '← Danh sách nhân viên' ?>
                    </a>
                    <h1><?= $staffEditing ? 'Chỉnh sửa nhân viên #' . (int) $staff['ma_nhan_vien'] : 'Thêm nhân viên mới' ?></h1>
                    <p class="customer-subtitle">
                        <?= $staffEditing
                            ? 'Chỉ điều chỉnh lương cơ bản và quản lý trực tiếp. Thông tin cá nhân và tài khoản đăng nhập không chỉnh sửa tại đây.'
                            : 'Tạo hồ sơ nhân sự, thiết lập lương, quản lý trực tiếp và tài khoản đăng nhập.' ?>
                    </p>
                </div>
            </div>

            <form class="ap-form" method="post" action="<?= $e($formAction) ?>">
                <?= Auth::csrfField() ?>
                <section class="ap-panel staff-form-panel">
                    <div class="ap-panel-head">
                        <h2><?= $staffEditing ? 'ĐIỀU CHỈNH QUẢN TRỊ NHÂN SỰ' : 'THÔNG TIN NHÂN VIÊN' ?></h2>
                    </div>
                    <div class="ap-fields">
                        <?php if ($staffEditing): ?>
                            <div class="ap-field-block">
                                <span>Họ và tên</span>
                                <div class="staff-readonly-field"><?= $e($valName ?: 'Chưa cập nhật') ?></div>
                            </div>
                            <div class="ap-field-block">
                                <span>Email tài khoản</span>
                                <div class="staff-readonly-field"><?= $e($valEmail ?: 'Chưa liên kết tài khoản') ?></div>
                            </div>
                        <?php else: ?>
                            <label>
                                <span>Họ và tên <em>*</em></span>
                                <input type="text" name="ten_nhan_vien" value="<?= $e($valName) ?>" required maxlength="100" placeholder="Ví dụ: Nguyễn Văn A">
                            </label>
                            <label>
                                <span>Email đăng nhập <em>*</em></span>
                                <input type="email" name="email" value="<?= $e($valEmail) ?>" required maxlength="255" placeholder="nv.ten@torano.vn">
                            </label>
                        <?php endif; ?>
                        <label>
                            <span>Lương cơ bản (VNĐ)</span>
                            <input type="number" name="luong" value="<?= $e($valSalary) ?>" min="0" max="999999999999" step="1" placeholder="Ví dụ: 9500000">
                        </label>
                        <label>
                            <span>Quản lý trực tiếp</span>
                            <select name="ma_quan_ly">
                                <option value="">Không có quản lý trực tiếp</option>
                                <?php foreach ($managerOptions as $option): ?>
                                    <option value="<?= (int) $option['ma_nhan_vien'] ?>"<?= $valManager === (string) $option['ma_nhan_vien'] ? ' selected' : '' ?>>
                                        #<?= (int) $option['ma_nhan_vien'] ?> · <?= $e($option['ten_nhan_vien'] ?: 'Chưa cập nhật') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <?php if (!$staffEditing): ?>
                            <label class="wide">
                                <span>Mật khẩu đăng nhập <em>*</em></span>
                                <input type="password" name="password" value="" required minlength="6" maxlength="72" autocomplete="new-password" placeholder="Tối thiểu 6 ký tự">
                            </label>
                        <?php endif; ?>
                    </div>
                    <div class="staff-form-actions">
                        <a class="ap-button" href="<?= $e($cancelUrl) ?>">Hủy</a>
                        <button class="ap-button ap-button-gold" type="submit">
                            <?= $staffEditing ? 'Lưu thay đổi' : 'Lưu nhân viên' ?>
                        </button>
                    </div>
                </section>
            </form>
        <?php else: ?>
            <div class="ap-title-row">
                <div>
                    <h1>Quản lý nhân viên</h1>
                    <p class="customer-subtitle">Tra cứu hồ sơ, lương, quản lý trực tiếp và trạng thái tài khoản nhân viên.</p>
                </div>
                <div class="ap-title-actions">
                    <a class="ap-button ap-button-gold" href="<?= $e($base) ?>/admin/nhan-vien/them">+ Thêm nhân viên</a>
                    <a class="ap-button" href="<?= $e($base) ?>/admin/nhan-vien">Làm mới</a>
                </div>
            </div>

            <form class="customer-search-form" method="get" action="<?= $e($base) ?>/admin/nhan-vien" data-staff-live-search>
                <span aria-hidden="true">⌕</span>
                <input type="search" name="q" value="<?= $e($staffFilters['q']) ?>" placeholder="Tìm theo tên, mã, email, quản lý..." aria-label="Tìm theo tên, mã, email, quản lý">
            </form>

            <p class="ap-result">Tìm thấy <strong data-staff-count><?= number_format($staffResult['total']) ?></strong> nhân viên</p>

            <div class="ap-table-wrap">
                <table class="ap-table customer-table staff-table">
                    <thead>
                        <tr>
                            <th>MÃ</th>
                            <th>NHÂN VIÊN</th>
                            <th>EMAIL TÀI KHOẢN</th>
                            <th>QUẢN LÝ</th>
                            <th>LƯƠNG</th>
                            <th>ĐƠN PHỤ TRÁCH</th>
                            <th>TÀI KHOẢN</th>
                            <th class="customer-right">THAO TÁC</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$staffResult['items']): ?>
                            <tr data-server-empty="true"><td colspan="8" class="ap-empty">Chưa có nhân viên nào phù hợp.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($staffResult['items'] as $item):
                            $searchHaystack = implode(' ', [
                                '#' . (int) $item['ma_nhan_vien'],
                                (string) $item['ma_nhan_vien'],
                                (string) ($item['ten_nhan_vien'] ?? ''),
                                (string) ($item['account_email'] ?? ''),
                                (string) ($item['manager_name'] ?? ''),
                            ]);
                            $rowConfirm = !empty($item['is_locked'])
                                ? 'Mở khóa tài khoản nhân viên #' . (int) $item['ma_nhan_vien'] . '?'
                                : 'Khóa tài khoản nhân viên #' . (int) $item['ma_nhan_vien'] . '? Nhân viên sẽ không thể đăng nhập.';
                        ?>
                            <tr data-staff-row data-search="<?= $e($searchHaystack) ?>">
                                <td class="ap-id">#<?= (int) $item['ma_nhan_vien'] ?></td>
                                <td>
                                    <strong><?= $e($item['ten_nhan_vien'] ?: 'Chưa cập nhật') ?></strong>
                                    <?php if ((int) $item['subordinate_count'] > 0): ?>
                                        <small class="customer-address-count"><?= (int) $item['subordinate_count'] ?> nhân viên trực thuộc</small>
                                    <?php endif; ?>
                                </td>
                                <td><?= $e($item['account_email'] ?: '—') ?></td>
                                <td><?= $e($item['manager_name'] ?: '—') ?></td>
                                <td class="staff-salary"><?= $e($money($item['luong'])) ?></td>
                                <td><?= number_format((int) $item['order_count']) ?></td>
                                <td>
                                    <?php if (empty($item['ma_tai_khoan'])): ?>
                                        <span class="ap-status inactive">Chưa liên kết</span>
                                    <?php elseif (!empty($item['is_locked'])): ?>
                                        <span class="ap-status locked">Đã khóa</span>
                                    <?php else: ?>
                                        <span class="ap-status active">Hoạt động</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="ap-actions customer-row-actions">
                                        <a class="ap-mini gold" href="<?= $e($base) ?>/admin/nhan-vien/<?= (int) $item['ma_nhan_vien'] ?>">Xem</a>
                                        <a class="ap-mini" href="<?= $e($base) ?>/admin/nhan-vien/<?= (int) $item['ma_nhan_vien'] ?>/sua">Sửa</a>
                                        <?php if (!empty($item['can_lock'])): ?>
                                            <form method="post" action="<?= $e($base) ?>/admin/nhan-vien/<?= (int) $item['ma_nhan_vien'] ?>/khoa" onsubmit="return confirm(<?= $e(json_encode($rowConfirm, JSON_UNESCAPED_UNICODE)) ?>);">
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
<?php if ($staffMode === 'list'): ?>
    <script src="<?= $e($base) ?>/assets/admin-staff.js?v=20261214" defer></script>
<?php endif; ?>
</body>
</html>
