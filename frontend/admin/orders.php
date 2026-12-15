<?php

declare(strict_types=1);

use Torano\Auth\Auth;

$e = static function ($value): string { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); };
$params = $_GET;
$listUrl = ($appBase ?? '') . '/admin/don-hang' . ($params ? '?' . http_build_query(array_diff_key($params, ['id' => true])) : '');
$statusLabels = [
    'CHO_XAC_NHAN' => 'Chưa duyệt',
    'DANG_XU_LY' => 'Đang xử lý',
    'DANG_GIAO' => 'Đang giao',
    'HOAN_THANH' => 'Hoàn thành',
    'DA_HUY' => 'Đã hủy',
];
$statusCounts = array_fill_keys(array_keys($statusLabels), 0);
foreach ($orders as $row) if (isset($statusCounts[$row['trang_thai']])) $statusCounts[$row['trang_thai']]++;
$money = static function ($amount): string { return number_format((float) $amount, 0, ',', '.') . ' ₫'; };
$provinces = ['Hà Nội', 'Hồ Chí Minh', 'Đà Nẵng', 'Cần Thơ', 'Hải Phòng', 'An Giang', 'Bà Rịa - Vũng Tàu', 'Bắc Giang', 'Bắc Kạn', 'Bạc Liêu', 'Bắc Ninh', 'Bến Tre', 'Bình Định', 'Bình Dương', 'Bình Phước', 'Bình Thuận', 'Cà Mau', 'Cao Bằng', 'Đắk Lắk', 'Đắk Nông', 'Điện Biên', 'Đồng Nai', 'Đồng Tháp', 'Gia Lai', 'Hà Giang', 'Hà Nam', 'Hà Tĩnh', 'Hải Dương', 'Hậu Giang', 'Hòa Bình', 'Hưng Yên', 'Khánh Hòa', 'Kiên Giang', 'Kon Tum', 'Lai Châu', 'Lâm Đồng', 'Lạng Sơn', 'Lào Cai', 'Long An', 'Nam Định', 'Nghệ An', 'Ninh Bình', 'Ninh Thuận', 'Phú Thọ', 'Phú Yên', 'Quảng Bình', 'Quảng Nam', 'Quảng Ngãi', 'Quảng Ninh', 'Quảng Trị', 'Sóc Trăng', 'Sơn La', 'Tây Ninh', 'Thái Bình', 'Thái Nguyên', 'Thanh Hóa', 'Thừa Thiên Huế', 'Tiền Giang', 'Trà Vinh', 'Tuyên Quang', 'Vĩnh Long', 'Vĩnh Phúc', 'Yên Bái'];
$rebuildUrl = static function (array $changes = []) use ($appBase, $params): string {
    $next = array_merge($params, $changes);
    foreach ($next as $key => $value) if ($value === null || $value === '') unset($next[$key]);
    return ($appBase ?? '') . '/admin/don-hang' . ($next ? '?' . http_build_query($next) : '');
};
$emitHiddenParams = static function (array $exclude = []) use ($params, $e): void {
    foreach ($params as $key => $value) {
        if ($key === 'id' || in_array($key, $exclude, true)) continue;
        foreach (is_array($value) ? $value : [$value] as $item) {
            echo '<input type="hidden" name="' . $e(is_array($value) ? $key . '[]' : $key) . '" value="' . $e($item) . '">';
        }
    }
};
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#17181c"><title>Quản lý đơn hàng | TORANO</title>
    <link rel="stylesheet" href="<?= $e($appBase ?? '') ?>/assets/auth.css?v=20261204">
    <link rel="stylesheet" href="<?= $e($appBase ?? '') ?>/assets/admin-products.css?v=20261210">
    <link rel="stylesheet" href="<?= $e($appBase ?? '') ?>/assets/orders.css?v=20261208">
</head>
<body class="ap-body admin-app-body">
<?php $activeAdminPage = 'orders'; require __DIR__ . '/partials/sidebar.php'; ?>
<div class="ap-main admin-app-content">
<?php
$topbarBreadcrumb = $selectedOrder
    ? 'HỆ THỐNG QUẢN TRỊ <b>/</b> <a href="' . $e($listUrl) . '">QUẢN LÝ ĐƠN HÀNG</a> <b>/</b> ĐƠN #' . $e($selectedOrder['ma_don_hang'])
    : 'HỆ THỐNG QUẢN TRỊ <b>/</b> QUẢN LÝ ĐƠN HÀNG';
require __DIR__ . '/partials/topbar.php';
?>
<header class="admin-topbar"><div class="admin-topbar-inner">
    <div class="admin-brand-group"><a class="auth-brand auth-brand-light" href="<?= $e(($appBase ?? '') . '/') ?>">TORANO</a><span class="auth-badge auth-badge-gold">Quản trị viên</span></div>
    <div class="admin-topbar-actions"><span class="admin-user-info"><strong><?= $e($currentUser['ten_hien_thi'] ?? '') ?></strong><small><?= $e($currentUser['email'] ?? '') ?></small></span><a class="auth-btn auth-btn-ghost" href="<?= $e(($appBase ?? '') . '/admin') ?>">Bảng điều khiển</a><form action="<?= $e(($appBase ?? '') . '/dang-xuat') ?>" method="post" class="inline-form"><?= Auth::csrfField() ?><button type="submit" class="auth-btn auth-btn-outline-light">Đăng xuất</button></form></div>
</div></header>
<main class="admin-main orders-main">
    <?php if ($toastMessage): ?><div class="orders-alert success" role="status"><?= $e($toastMessage) ?></div><?php endif; ?>
    <?php if ($errorMessage): ?><div class="orders-alert error" role="alert"><?= $e($errorMessage) ?><?php if ($databaseError): ?> <a href="<?= $e($rebuildUrl()) ?>">Thử tải lại</a><?php endif; ?></div><?php endif; ?>
    <?php if ($selectedOrder): ?>
        <?php
        $detailSubtotal = 0.0;
        foreach ($selectedOrder['items'] as $detailItem) {
            $detailSubtotal += (float) $detailItem['gia_ban'] * (int) $detailItem['so_luong'];
        }
        $detailDiscount = 0.0;
        if ($selectedOrder['ma_giam_gia'] !== null && $selectedOrder['gia_tri_giam'] !== null) {
            $detailDiscount = $selectedOrder['loai_hinh_giam_gia'] === 'PHAN_TRAM'
                ? round($detailSubtotal * (float) $selectedOrder['gia_tri_giam'] / 100, 0, PHP_ROUND_HALF_UP)
                : (float) $selectedOrder['gia_tri_giam'];
            $detailDiscount = max(0.0, min($detailSubtotal, $detailDiscount));
        }
        ?>
        <a class="orders-back" href="<?= $e($listUrl) ?>">← Quay lại danh sách</a>
        <section class="orders-heading"><div><span class="auth-eyebrow">CHI TIẾT ĐƠN HÀNG</span><h1>Đơn hàng #<?= $e($selectedOrder['ma_don_hang']) ?></h1><p>Lập lúc <?= $e(date('d/m/Y H:i', strtotime($selectedOrder['ngay_lap']))) ?></p></div><span class="order-status status-<?= $e(strtolower($selectedOrder['trang_thai'] ?? '')) ?>"><?= $e($statusLabels[$selectedOrder['trang_thai']] ?? $selectedOrder['trang_thai']) ?></span></section>
        <?php if ($selectedOrder['trang_thai'] === 'CHO_XAC_NHAN'): ?><div class="order-actions detail-actions">
            <form method="post" action="<?= $e($rebuildUrl()) ?>" data-confirm="Duyệt đơn hàng #<?= $e($selectedOrder['ma_don_hang']) ?> sang trạng thái Đang xử lý?"><?= Auth::csrfField() ?><input type="hidden" name="action" value="approve"><input type="hidden" name="order_id" value="<?= $e($selectedOrder['ma_don_hang']) ?>"><button class="button primary" type="submit">Duyệt đơn</button></form>
            <form method="post" action="<?= $e($rebuildUrl()) ?>" data-confirm="Xóa đơn hàng #<?= $e($selectedOrder['ma_don_hang']) ?> và hoàn lại tồn kho?"><?= Auth::csrfField() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="order_id" value="<?= $e($selectedOrder['ma_don_hang']) ?>"><button class="button danger" type="submit">Xóa đơn</button></form>
        </div><?php endif; ?>
        <div class="order-info-grid">
            <section class="order-card"><h2>Thông tin khách hàng</h2><dl><dt>Khách hàng</dt><dd><?= $e($selectedOrder['ten_khach_hang']) ?></dd><dt>Số điện thoại</dt><dd><?= $e($selectedOrder['so_dien_thoai']) ?></dd><dt>Email</dt><dd><?= $e($selectedOrder['email']) ?></dd><dt>Địa chỉ giao</dt><dd><?= $e($selectedOrder['dia_chi_cu_the']) ?></dd></dl></section>
            <?php
            $paymentStatus = $selectedOrder['trang_thai_thanh_toan'] ?? null;
            $paymentClass = $paymentStatus === 'DA_THANH_TOAN' ? 'paid' : ($paymentStatus === 'HOAN_TIEN' ? 'refunded' : 'unpaid');
            $paymentText = $paymentStatus === 'DA_THANH_TOAN' ? 'Đã thanh toán' : ($paymentStatus === 'HOAN_TIEN' ? 'Hoàn tiền' : 'Chưa thanh toán');
            ?>
            <section class="order-card"><h2>Thanh toán & vận chuyển</h2><dl><dt>Thanh toán</dt><dd><?= $e($selectedOrder['ten_phuong_thuc_thanh_toan']) ?> · <span class="payment-pill <?= $e($paymentClass) ?>"><?= $e($paymentText) ?></span></dd><dt>Vận chuyển</dt><dd><?= $e($selectedOrder['ten_phuong_thuc_van_chuyen']) ?></dd><dt>Ghi chú</dt><dd><?= $e($selectedOrder['ghi_chu'] ?: 'Không có ghi chú') ?></dd></dl></section>
        </div>
        <section class="order-card order-products"><h2>Sản phẩm trong đơn</h2><div class="table-scroll"><table><thead><tr><th>Mã SP</th><th>Sản phẩm</th><th>Màu</th><th>Kích thước</th><th class="right">Số lượng</th><th class="right">Giá bán</th><th class="right">Thành tiền</th></tr></thead><tbody>
        <?php $subtotal = 0.0; foreach ($selectedOrder['items'] as $item): $lineTotal = (float) $item['gia_ban'] * (int) $item['so_luong']; $subtotal += $lineTotal; ?><tr><td>#<?= $e($item['ma_san_pham']) ?></td><td><?= $e($item['ten_san_pham']) ?></td><td><?= $e($item['ten_mau']) ?></td><td><?= $e($item['ten_kich_thuoc']) ?></td><td class="right"><?= $e($item['so_luong']) ?></td><td class="right"><?= $e($money($item['gia_ban'])) ?></td><td class="right"><strong><?= $e($money($lineTotal)) ?></strong></td></tr><?php endforeach; ?>
        </tbody></table></div><div class="order-totals"><div><span>Tạm tính</span><strong><?= $e($money($subtotal)) ?></strong></div><div><span>Tiền giảm giá</span><strong><?= $detailDiscount > 0 ? '−' . $e($money($detailDiscount)) : $e($money(0)) ?></strong></div><div><span>Phí vận chuyển</span><strong><?= $e($money($selectedOrder['phi_van_chuyen'])) ?></strong></div><div class="grand-total"><span>Tổng thanh toán</span><strong><?= $e($money($selectedOrder['thanh_tien'])) ?></strong></div></div></section>
    <?php else: ?>
        <section class="orders-heading"><div><span class="auth-eyebrow">KHU VỰC QUẢN TRỊ</span><h1>Quản lý đơn hàng</h1><p>Theo dõi đơn, duyệt đơn mới và kiểm tra thông tin mua hàng.</p></div></section>
        <section class="order-stats" aria-label="Thống kê trạng thái"><?php foreach ($statusLabels as $key => $label): ?><a class="order-stat <?= in_array($key, $filters['statuses'], true) && $filters['filter_statuses'] ? 'selected' : '' ?>" href="<?= $e($rebuildUrl(['statuses' => [$key], 'apply_statuses' => '1', 'id' => null])) ?>"><small><?= $e($label) ?></small><strong><?= number_format($statusCounts[$key]) ?></strong></a><?php endforeach; ?></section>
        <section class="order-card filter-card" aria-label="Bộ lọc đơn hàng">
            <h2 class="filter-card-title">Bộ lọc đơn hàng</h2>
            <form method="get" action="<?= $e(($appBase ?? '') . '/admin/don-hang') ?>" class="order-filters">
            <label class="wide">Tìm mã đơn hoặc khách hàng<input type="search" name="keyword" value="<?= $e($filters['keyword']) ?>" placeholder="Nhập mã đơn hoặc tên khách hàng"></label>
            <fieldset><legend>Trạng thái</legend><?php foreach ($statusLabels as $key => $label): ?><label class="check-option"><input type="checkbox" name="statuses[]" value="<?= $e($key) ?>" <?= in_array($key, $filters['statuses'], true) ? 'checked' : '' ?>><?= $e($label) ?></label><?php endforeach; ?><input type="hidden" name="apply_statuses" value="1"></fieldset>
            <fieldset><legend>Thanh toán</legend><label class="check-option"><input type="checkbox" name="payments[]" value="paid" <?= in_array('paid', $filters['payments'], true) ? 'checked' : '' ?>>Đã thanh toán</label><label class="check-option"><input type="checkbox" name="payments[]" value="unpaid" <?= in_array('unpaid', $filters['payments'], true) ? 'checked' : '' ?>>Chưa thanh toán</label><input type="hidden" name="apply_payments" value="1"></fieldset>
            <label>Từ ngày<input type="date" name="date_from" value="<?= $e($filters['date_from']) ?>"></label><label>Đến ngày<input type="date" name="date_to" value="<?= $e($filters['date_to']) ?>"></label>
            <label>Tỉnh/thành<select name="provinces[]" multiple size="4" aria-label="Chọn một hoặc nhiều tỉnh thành"><?php foreach ($provinces as $province): ?><option value="<?= $e($province) ?>" <?= in_array($province, $filters['provinces'], true) ? 'selected' : '' ?>><?= $e($province) ?></option><?php endforeach; ?></select><small>Giữ Ctrl để chọn nhiều tỉnh/thành</small><input type="hidden" name="apply_provinces" value="1"></label>
            <label>Sắp xếp<select name="sort"><option value="date" <?= $filters['sort'] === 'date' ? 'selected' : '' ?>>Ngày lập</option><option value="amount" <?= $filters['sort'] === 'amount' ? 'selected' : '' ?>>Thành tiền</option></select></label><label>Thứ tự<select name="direction"><option value="desc" <?= $filters['direction'] === 'desc' ? 'selected' : '' ?>>Giảm dần</option><option value="asc" <?= $filters['direction'] === 'asc' ? 'selected' : '' ?>>Tăng dần</option></select></label>
            <div class="filter-actions"><button class="button primary" type="submit">Áp dụng bộ lọc</button><a class="button secondary" href="<?= $e(($appBase ?? '') . '/admin/don-hang') ?>">Xóa bộ lọc</a></div>
            </form>
        </section>
        <section class="order-card order-list"><div class="order-list-heading"><h2>Danh sách đơn hàng</h2><span><?= count($orders) ?> đơn</span></div><div class="table-scroll"><table><thead><tr><th>Mã đơn</th><th>Ngày lập</th><th>Khách hàng</th><th>Địa chỉ giao</th><th>Thanh toán</th><th class="right">Thành tiền</th><th>Trạng thái</th><th>Thao tác</th></tr></thead><tbody>
        <?php foreach ($orders as $order): ?><tr><td><a class="order-id" href="<?= $e($rebuildUrl(['id' => $order['ma_don_hang']])) ?>">#<?= $e($order['ma_don_hang']) ?></a></td><td><?= $e(date('d/m/Y', strtotime($order['ngay_lap']))) ?></td><td><strong><?= $e($order['ten_khach_hang']) ?></strong><small class="subline"><?= $e($order['so_dien_thoai']) ?></small></td><td class="address-cell" title="<?= $e($order['dia_chi_cu_the']) ?>"><?= $e($order['dia_chi_cu_the']) ?></td><td><span class="payment-pill <?= $order['trang_thai_thanh_toan'] === 'DA_THANH_TOAN' ? 'paid' : '' ?>"><?= $e($order['trang_thai_thanh_toan'] === 'DA_THANH_TOAN' ? 'Đã thanh toán' : ($order['trang_thai_thanh_toan'] === 'HOAN_TIEN' ? 'Hoàn tiền' : 'Chưa thanh toán')) ?></span></td><td class="right"><?= $e($money($order['thanh_tien'])) ?></td><td><span class="order-status status-<?= $e(strtolower($order['trang_thai'] ?? '')) ?>"><?= $e($statusLabels[$order['trang_thai']] ?? $order['trang_thai']) ?></span></td><td><div class="row-actions"><a class="button secondary small" href="<?= $e($rebuildUrl(['id' => $order['ma_don_hang']])) ?>">Chi tiết</a><?php if ($order['trang_thai'] === 'CHO_XAC_NHAN'): ?><form method="post" action="<?= $e($rebuildUrl()) ?>" data-confirm="Duyệt đơn hàng #<?= $e($order['ma_don_hang']) ?>?"><?= Auth::csrfField() ?><input type="hidden" name="action" value="approve"><input type="hidden" name="order_id" value="<?= $e($order['ma_don_hang']) ?>"><button class="button primary small" type="submit">Duyệt</button></form><form method="post" action="<?= $e($rebuildUrl()) ?>" data-confirm="Xóa đơn #<?= $e($order['ma_don_hang']) ?> và hoàn kho?"><?= Auth::csrfField() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="order_id" value="<?= $e($order['ma_don_hang']) ?>"><button class="button danger small" type="submit">Xóa</button></form><?php endif; ?></div></td></tr><?php endforeach; ?>
        <?php if (!$orders): ?><tr><td colspan="8" class="empty-state">Không có đơn hàng phù hợp.</td></tr><?php endif; ?>
        </tbody></table></div></section>
    <?php endif; ?>
</main>
<script src="<?= $e($appBase ?? '') ?>/assets/orders.js?v=20261204" defer></script>
</div>
</body></html>
