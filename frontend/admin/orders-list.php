<?php

declare(strict_types=1);

use Torano\Auth\Auth;

$e = static function ($value): string { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); };
$money = static function ($amount): string { return number_format((float) $amount, 0, ',', '.') . ' ₫'; };
$params = $_GET;
$rebuildUrl = static function (array $changes = []) use ($appBase, $params): string {
    $next = array_merge($params, $changes);
    foreach ($next as $key => $value) if ($value === null || $value === '') unset($next[$key]);
    return ($appBase ?? '') . '/admin/don-hang' . ($next ? '?' . http_build_query($next) : '');
};
$hidden = static function (array $exclude = []) use ($params, $e): void {
    foreach ($params as $key => $value) {
        if ($key === 'id' || in_array($key, $exclude, true)) continue;
        foreach (is_array($value) ? $value : [$value] as $item) {
            echo '<input type="hidden" name="' . $e(is_array($value) ? $key . '[]' : $key) . '" value="' . $e($item) . '">';
        }
    }
};
$statusLabels = [
    'CHO_XAC_NHAN' => 'Chưa duyệt',
    'DANG_XU_LY' => 'Đang xử lý',
    'DANG_GIAO' => 'Đang giao',
    'HOAN_THANH' => 'Hoàn thành',
    'DA_HUY' => 'Đã hủy',
];
$provinces = ['Hà Nội', 'Hồ Chí Minh', 'Đà Nẵng', 'Cần Thơ', 'Hải Phòng', 'An Giang', 'Bà Rịa - Vũng Tàu', 'Bắc Giang', 'Bắc Kạn', 'Bạc Liêu', 'Bắc Ninh', 'Bến Tre', 'Bình Định', 'Bình Dương', 'Bình Phước', 'Bình Thuận', 'Cà Mau', 'Cao Bằng', 'Đắk Lắk', 'Đắk Nông', 'Điện Biên', 'Đồng Nai', 'Đồng Tháp', 'Gia Lai', 'Hà Giang', 'Hà Nam', 'Hà Tĩnh', 'Hải Dương', 'Hậu Giang', 'Hòa Bình', 'Hưng Yên', 'Khánh Hòa', 'Kiên Giang', 'Kon Tum', 'Lai Châu', 'Lâm Đồng', 'Lạng Sơn', 'Lào Cai', 'Long An', 'Nam Định', 'Nghệ An', 'Ninh Bình', 'Ninh Thuận', 'Phú Thọ', 'Phú Yên', 'Quảng Bình', 'Quảng Nam', 'Quảng Ngãi', 'Quảng Ninh', 'Quảng Trị', 'Sóc Trăng', 'Sơn La', 'Tây Ninh', 'Thái Bình', 'Thái Nguyên', 'Thanh Hóa', 'Thừa Thiên Huế', 'Tiền Giang', 'Trà Vinh', 'Tuyên Quang', 'Vĩnh Long', 'Vĩnh Phúc', 'Yên Bái'];
$paymentLabel = static function ($status): string {
    if ($status === 'DA_THANH_TOAN') return 'Đã thanh toán';
    if ($status === 'HOAN_TIEN') return 'Hoàn tiền';
    return 'Chưa thanh toán';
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
        <?php $topbarBreadcrumb = 'HỆ THỐNG QUẢN TRỊ <b>/</b> QUẢN LÝ ĐƠN HÀNG'; require __DIR__ . '/partials/topbar.php'; ?>
        <main class="admin-main orders-main">
            <?php if ($toastMessage): ?><div class="orders-alert success" role="status"><?= $e($toastMessage) ?></div><?php endif; ?>
            <?php if ($errorMessage): ?><div class="orders-alert error" role="alert"><?= $e($errorMessage) ?><?php if ($databaseError): ?> <a href="<?= $e($rebuildUrl()) ?>">Thử tải lại</a><?php endif; ?></div><?php endif; ?>
            <section class="orders-heading"><div><span class="auth-eyebrow">KHU VỰC QUẢN TRỊ</span><h1>Quản lý đơn hàng</h1></div></section>
            <form class="order-search-form" method="get" action="<?= $e(($appBase ?? '') . '/admin/don-hang') ?>" data-live-search>
                <?php $hidden(['keyword']); ?>
                <span aria-hidden="true">⌕</span><input type="search" name="keyword" value="<?= $e($filters['keyword']) ?>" placeholder="Tìm theo mã đơn hoặc tên khách hàng" aria-label="Tìm theo mã đơn hoặc tên khách hàng">
            </form>
            <section class="order-card order-list"><div class="order-list-heading"><h2>Danh sách đơn hàng</h2><span data-order-count><?= count($orders) ?> đơn</span></div><div class="table-scroll"><table><thead><tr>
                <th>Mã đơn</th>
                <th>Ngày lập <button class="column-filter" type="button" data-filter-dialog="date" aria-label="Lọc theo ngày lập" title="Lọc theo ngày lập">▦</button></th>
                <th>Khách hàng</th>
                <th>Địa chỉ giao <button class="column-filter" type="button" data-filter-dialog="province" aria-label="Lọc theo tỉnh thành" title="Lọc theo tỉnh thành">▽</button></th>
                <th>Thanh toán <button class="column-filter" type="button" data-filter-dialog="payment" aria-label="Lọc theo thanh toán" title="Lọc theo thanh toán">▽</button></th>
                <th class="right"><a class="column-sort" href="<?= $e($rebuildUrl(['sort' => 'amount', 'direction' => $filters['sort'] === 'amount' && $filters['direction'] === 'desc' ? 'asc' : 'desc'])) ?>">Thành tiền ↕</a></th>
                <th>Trạng thái <button class="column-filter" type="button" data-filter-dialog="status" aria-label="Lọc theo trạng thái" title="Lọc theo trạng thái">▽</button></th><th>Thao tác</th>
            </tr></thead><tbody>
                <?php foreach ($orders as $order): ?>
                    <tr data-order-row>
                        <td><a class="order-id" href="<?= $e($rebuildUrl(['id' => $order['ma_don_hang']])) ?>">#<?= $e($order['ma_don_hang']) ?></a></td>
                        <td><?= $e(date('d/m/Y', strtotime($order['ngay_lap']))) ?></td>
                        <td><strong><?= $e($order['ten_khach_hang']) ?></strong><small class="subline"><?= $e($order['so_dien_thoai']) ?></small></td>
                        <td class="address-cell" title="<?= $e($order['dia_chi_cu_the']) ?>"><?= $e($order['dia_chi_cu_the']) ?></td>
                        <td><span class="payment-pill <?= $order['trang_thai_thanh_toan'] === 'DA_THANH_TOAN' ? 'paid' : ($order['trang_thai_thanh_toan'] === 'HOAN_TIEN' ? 'refunded' : 'unpaid') ?>"><?= $e($paymentLabel($order['trang_thai_thanh_toan'])) ?></span></td>
                        <td class="right"><?= $e($money($order['thanh_tien'])) ?></td>
                        <td><span class="order-status status-<?= $e(strtolower($order['trang_thai'] ?? '')) ?>"><?= $e($statusLabels[$order['trang_thai']] ?? $order['trang_thai']) ?></span></td>
                        <td><div class="row-actions"><a class="button secondary small" href="<?= $e($rebuildUrl(['id' => $order['ma_don_hang']])) ?>">Xem</a>
                            <?php if ($order['trang_thai'] === 'CHO_XAC_NHAN'): ?>
                                <form method="post" action="<?= $e($rebuildUrl()) ?>" data-confirm="Duyệt đơn hàng #<?= $e($order['ma_don_hang']) ?>?"><?= Auth::csrfField() ?><input type="hidden" name="action" value="approve"><input type="hidden" name="order_id" value="<?= $e($order['ma_don_hang']) ?>"><button class="button primary small" type="submit">Duyệt</button></form>
                                <form method="post" action="<?= $e($rebuildUrl()) ?>" data-confirm="Xóa đơn #<?= $e($order['ma_don_hang']) ?> và hoàn kho?"><?= Auth::csrfField() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="order_id" value="<?= $e($order['ma_don_hang']) ?>"><button class="button danger small" type="submit">Xóa</button></form>
                            <?php endif; ?>
                        </div></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$orders): ?><tr><td colspan="8" class="empty-state">Không có đơn hàng phù hợp.</td></tr><?php endif; ?>
            </tbody></table></div></section>
        </main>
</div>

<dialog class="order-filter-dialog" id="filter-status"><form method="get" action="<?= $e(($appBase ?? '') . '/admin/don-hang') ?>">
    <?php $hidden(['statuses', 'apply_statuses']); ?><input type="hidden" name="apply_statuses" value="1">
    <h2>Điều kiện lọc theo trạng thái</h2>
    <label class="dialog-check"><input type="checkbox" data-select-all="statuses">Chọn tất cả</label>
    <div class="dialog-options"><?php foreach ($statusLabels as $key => $label): ?><label class="dialog-check"><input type="checkbox" name="statuses[]" value="<?= $e($key) ?>" <?= in_array($key, $filters['statuses'], true) ? 'checked' : '' ?>><?= $e($label) ?></label><?php endforeach; ?></div>
    <footer><button class="button secondary" type="button" data-close-dialog>Hủy</button><button class="button primary" type="submit">Áp dụng</button></footer>
</form></dialog>

<dialog class="order-filter-dialog" id="filter-payment"><form method="get" action="<?= $e(($appBase ?? '') . '/admin/don-hang') ?>">
    <?php $hidden(['payments', 'apply_payments']); ?><input type="hidden" name="apply_payments" value="1">
    <h2>Điều kiện lọc theo thanh toán</h2>
    <label class="dialog-check"><input type="checkbox" data-select-all="payments">Chọn tất cả</label>
    <div class="dialog-options"><label class="dialog-check"><input type="checkbox" name="payments[]" value="paid" <?= in_array('paid', $filters['payments'], true) ? 'checked' : '' ?>>Đã thanh toán</label><label class="dialog-check"><input type="checkbox" name="payments[]" value="unpaid" <?= in_array('unpaid', $filters['payments'], true) ? 'checked' : '' ?>>Chưa thanh toán</label><label class="dialog-check"><input type="checkbox" name="payments[]" value="refunded" <?= in_array('refunded', $filters['payments'], true) ? 'checked' : '' ?>>Hoàn tiền</label></div>
    <footer><button class="button secondary" type="button" data-close-dialog>Hủy</button><button class="button primary" type="submit">Áp dụng</button></footer>
</form></dialog>

<dialog class="order-filter-dialog" id="filter-date"><form method="get" action="<?= $e(($appBase ?? '') . '/admin/don-hang') ?>">
    <?php $hidden(['date_from', 'date_to']); ?>
    <h2>Điều kiện lọc theo ngày lập</h2>
    <div class="dialog-date-fields"><label>Từ ngày<input type="date" name="date_from" value="<?= $e($filters['date_from']) ?>"></label><label>Đến ngày<input type="date" name="date_to" value="<?= $e($filters['date_to']) ?>"></label></div>
    <footer><a class="button secondary" href="<?= $e($rebuildUrl(['date_from' => null, 'date_to' => null])) ?>">Xóa ngày</a><button class="button secondary" type="button" data-close-dialog>Hủy</button><button class="button primary" type="submit">Áp dụng</button></footer>
</form></dialog>

<dialog class="order-filter-dialog" id="filter-province"><form method="get" action="<?= $e(($appBase ?? '') . '/admin/don-hang') ?>">
    <?php $hidden(['provinces', 'apply_provinces']); ?><input type="hidden" name="apply_provinces" value="1">
    <h2>Điều kiện lọc theo tỉnh/thành</h2>
    <label class="dialog-check"><input type="checkbox" data-select-all="provinces">Chọn tất cả</label>
    <div class="dialog-province-list"><?php foreach ($provinces as $province): ?><label class="dialog-check"><input type="checkbox" name="provinces[]" value="<?= $e($province) ?>" <?= (empty($filters['filter_provinces']) || in_array($province, $filters['provinces'], true)) ? 'checked' : '' ?>><?= $e($province) ?></label><?php endforeach; ?></div>
    <footer><button class="button secondary" type="button" data-close-dialog>Hủy</button><button class="button primary" type="submit">Áp dụng</button></footer>
</form></dialog>
<script src="<?= $e($appBase ?? '') ?>/assets/orders.js?v=20261205" defer></script>
</body></html>
