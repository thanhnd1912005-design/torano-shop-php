<?php

declare(strict_types=1);

use Torano\Account\AccountService;
use Torano\Auth\Auth;

$e = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$money = static function ($amount): string {
    return number_format((float) $amount, 0, ',', '.') . ' đ';
};

$formatDate = static function (?string $rawDate, string $fallback = '—'): string {
    $rawDate = trim((string) $rawDate);
    if ($rawDate === '') {
        return $fallback;
    }
    $timestamp = strtotime($rawDate);
    if ($timestamp === false) {
        return $fallback;
    }

    return date('j/n/Y', $timestamp);
};

$resolveImage = static function (?string $path) use ($appBase): string {
    $path = trim((string) $path);
    if ($path === '') {
        return '';
    }
    if (!preg_match('~^(https?:)?//~i', $path) && $path[0] !== '/') {
        return $appBase . '/' . ltrim($path, '/');
    }

    return $path;
};

$homeUrl = $appBase . '/';
$accountUrl = $appBase . '/tai-khoan';
$displayName = (string) ($profile['ten_hien_thi'] ?? ($currentUser['ten_hien_thi'] ?? 'Thành viên'));
$customerId = (int) ($profile['ma_khach_hang'] ?? 0);
$staffId = (int) ($profile['ma_nhan_vien'] ?? 0);
$canEditProfile = ($customerId > 0 || $staffId > 0);
$isCustomer = $customerId > 0;

$menuItems = [
    ['id' => 'thong-tin', 'label' => 'Thông tin tài khoản'],
    ['id' => 'ma-giam-gia', 'label' => 'Mã giảm giá của tôi'],
    ['id' => 'dia-chi', 'label' => 'Địa chỉ'],
    ['id' => 'don-hang', 'label' => 'Danh sách đơn hàng'],
];
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#17181c">
    <title>Tài khoản | TORANO</title>
    <link rel="stylesheet" href="<?= $e($appBase) ?>/assets/home.css?v=20261209-merge">
    <link rel="stylesheet" href="<?= $e($appBase) ?>/assets/auth.css?v=20261208-menu">
    <link rel="stylesheet" href="<?= $e($appBase) ?>/assets/account.css?v=20261212-account">
</head>
<body>
    <?php require dirname(__DIR__) . '/partials/header.php'; ?>

    <main class="owen-account-layout">
        <nav class="owen-account-breadcrumb" aria-label="Đường dẫn">
            <a href="<?= $e($homeUrl) ?>">TRANG CHỦ</a>
            <span>&gt;</span>
            <span class="is-current">TÀI KHOẢN</span>
        </nav>

        <div class="owen-account-grid">
            <aside class="owen-account-sidebar">
                <h1 class="owen-account-main-title">TÀI KHOẢN</h1>
                <div class="owen-account-greeting">
                    Xin chào, <strong><?= $e($displayName) ?></strong>
                </div>

                <nav class="owen-account-nav" aria-label="Menu tài khoản">
                    <?php foreach ($menuItems as $item): ?>
                        <a
                            href="<?= $e($accountUrl) ?>?tab=<?= $e($item['id']) ?>"
                            class="owen-account-nav-item<?= $activeTab === $item['id'] ? ' active' : '' ?>"
                        ><?= $e($item['label']) ?></a>
                    <?php endforeach; ?>

                    <?php if (Auth::isStaffOrAdmin()): ?>
                        <a href="<?= $e($appBase) ?>/admin" class="owen-account-nav-item owen-account-nav-admin">
                            Trang quản trị hệ thống
                        </a>
                    <?php endif; ?>

                    <form action="<?= $e($appBase) ?>/dang-xuat" method="post">
                        <?= Auth::csrfField() ?>
                        <button type="submit" class="owen-account-nav-logout">Đăng xuất</button>
                    </form>
                </nav>
            </aside>

            <section class="owen-account-content">
                <?php if (!empty($accountError)): ?>
                    <div class="owen-account-alert is-error" role="alert"><?= $e($accountError) ?></div>
                <?php endif; ?>
                <?php if (!empty($accountToast)): ?>
                    <div class="owen-account-alert is-success" role="status"><?= $e($accountToast) ?></div>
                <?php endif; ?>

                <?php if (!$isCustomer && in_array($activeTab, ['ma-giam-gia', 'dia-chi', 'don-hang'], true)): ?>
                    <div class="owen-empty-subview">
                        <h3 class="owen-empty-subview-title">CHỈ DÀNH CHO KHÁCH HÀNG</h3>
                        <p class="owen-empty-subview-desc">
                            Tài khoản <?= $e(Auth::roleLabel((string) ($profile['loai_tai_khoan'] ?? ''))) ?> không có đơn hàng, địa chỉ hay mã giảm giá cá nhân. Chức năng này chỉ áp dụng cho tài khoản khách hàng.
                        </p>
                        <a class="owen-subview-primary-btn" href="<?= $e($appBase) ?>/admin">VỀ TRANG QUẢN TRỊ</a>
                    </div>

                <?php elseif ($activeTab === 'thong-tin'): ?>
                    <div class="owen-subview-container">
                        <h2 class="owen-subview-heading">THÔNG TIN TÀI KHOẢN</h2>
                        <div class="owen-subview-card">
                            <div class="owen-info-row">
                                <span class="owen-info-label">Họ và tên</span>
                                <span class="owen-info-val"><?= $e($profile['ten_khach_hang'] !== '' ? $profile['ten_khach_hang'] : $displayName) ?></span>
                            </div>
                            <div class="owen-info-row">
                                <span class="owen-info-label">Địa chỉ email</span>
                                <span class="owen-info-val"><?= $e($profile['email'] ?? '') ?></span>
                            </div>
                            <div class="owen-info-row">
                                <span class="owen-info-label">Số điện thoại</span>
                                <span class="owen-info-val"><?= $e(($profile['so_dien_thoai'] ?? '') !== '' ? $profile['so_dien_thoai'] : 'Chưa cập nhật') ?></span>
                            </div>
                            <div class="owen-info-row">
                                <span class="owen-info-label">Ngày sinh</span>
                                <span class="owen-info-val"><?= $e($formatDate((string) ($profile['ngay_sinh'] ?? ''), 'Chưa cập nhật')) ?></span>
                            </div>
                            <div class="owen-info-row">
                                <span class="owen-info-label">Loại tài khoản</span>
                                <span class="owen-info-val"><?= $e(Auth::roleLabel((string) ($profile['loai_tai_khoan'] ?? ''))) ?></span>
                            </div>
                            <div class="owen-info-row">
                                <span class="owen-info-label">Trạng thái</span>
                                <span class="owen-info-val" style="color: #27AE60; font-weight: 600;"><?= $e($profile['trang_thai'] ?? 'Đang hoạt động') ?></span>
                            </div>
                        </div>

                        <div class="owen-subview-actions">
                            <?php if ($canEditProfile): ?>
                                <button type="button" class="owen-subview-primary-btn" data-toggle-panel="account-edit-profile-panel">
                                    CHỈNH SỬA THÔNG TIN
                                </button>
                            <?php endif; ?>
                            <button type="button" class="owen-subview-secondary-btn" data-toggle-panel="account-change-password-panel">
                                ĐỔI MẬT KHẨU
                            </button>
                        </div>

                        <?php if ($canEditProfile): ?>
                            <div id="account-edit-profile-panel" class="owen-inline-form-card" hidden>
                                <h3 class="owen-inline-form-title">Cập nhật thông tin cá nhân</h3>
                                <form action="<?= $e($accountUrl) ?>?tab=thong-tin" method="post">
                                    <?= Auth::csrfField() ?>
                                    <input type="hidden" name="action" value="update_profile">
                                    <div class="owen-form-grid">
                                        <div class="owen-form-field">
                                            <label for="profile-name">Họ và tên *</label>
                                            <input
                                                id="profile-name"
                                                type="text"
                                                name="ten_khach_hang"
                                                value="<?= $e($profile['ten_khach_hang'] !== '' ? $profile['ten_khach_hang'] : $displayName) ?>"
                                                minlength="2"
                                                maxlength="100"
                                                required
                                            >
                                        </div>
                                        <?php if ($isCustomer): ?>
                                            <div class="owen-form-field">
                                                <label for="profile-phone">Số điện thoại</label>
                                                <input
                                                    id="profile-phone"
                                                    type="tel"
                                                    name="so_dien_thoai"
                                                    value="<?= $e($profile['so_dien_thoai'] ?? '') ?>"
                                                    placeholder="0912345678"
                                                    pattern="0[0-9]{9,10}"
                                                >
                                            </div>
                                            <div class="owen-form-field">
                                                <label for="profile-dob">Ngày sinh</label>
                                                <input
                                                    id="profile-dob"
                                                    type="date"
                                                    name="ngay_sinh"
                                                    value="<?= $e($profile['ngay_sinh'] ?? '') ?>"
                                                    max="<?= $e(date('Y-m-d')) ?>"
                                                >
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="owen-form-actions">
                                        <button type="submit" class="owen-subview-primary-btn">LƯU THAY ĐỔI</button>
                                        <button type="button" class="owen-subview-secondary-btn" data-close-panel="account-edit-profile-panel">HỦY</button>
                                    </div>
                                </form>
                            </div>
                        <?php endif; ?>

                        <div id="account-change-password-panel" class="owen-inline-form-card" hidden>
                            <h3 class="owen-inline-form-title">Đổi mật khẩu</h3>
                            <form action="<?= $e($accountUrl) ?>?tab=thong-tin" method="post">
                                <?= Auth::csrfField() ?>
                                <input type="hidden" name="action" value="change_password">
                                <div class="owen-form-grid">
                                    <div class="owen-form-field is-full">
                                        <label for="current-password">Mật khẩu hiện tại *</label>
                                        <input id="current-password" type="password" name="current_password" required autocomplete="current-password">
                                    </div>
                                    <div class="owen-form-field">
                                        <label for="new-password">Mật khẩu mới *</label>
                                        <input id="new-password" type="password" name="new_password" minlength="6" maxlength="72" required autocomplete="new-password">
                                    </div>
                                    <div class="owen-form-field">
                                        <label for="confirm-password">Xác nhận mật khẩu mới *</label>
                                        <input id="confirm-password" type="password" name="confirm_password" minlength="6" maxlength="72" required autocomplete="new-password">
                                    </div>
                                </div>
                                <div class="owen-form-actions">
                                    <button type="submit" class="owen-subview-primary-btn">CẬP NHẬT MẬT KHẨU</button>
                                    <button type="button" class="owen-subview-secondary-btn" data-close-panel="account-change-password-panel">HỦY</button>
                                </div>
                            </form>
                        </div>
                    </div>

                <?php elseif ($activeTab === 'ma-giam-gia'): ?>
                    <div class="owen-subview-container">
                        <h2 class="owen-subview-heading">MÃ GIẢM GIÁ CỦA TÔI</h2>
                        <p class="owen-subview-subtext">Các mã giảm giá quý khách đã lưu hoặc đã sử dụng.</p>
                        <?php if (empty($vouchers)): ?>
                            <div class="owen-empty-subview">
                                <h3 class="owen-empty-subview-title">BẠN CHƯA LƯU HOẶC SỬ DỤNG MÃ NÀO</h3>
                                <p class="owen-empty-subview-desc">Hãy lưu mã ưu đãi tại trang chủ để dùng cho lần mua hàng tiếp theo.</p>
                                <a class="owen-subview-primary-btn" href="<?= $e($appBase) ?>/san-pham">KHÁM PHÁ SẢN PHẨM</a>
                            </div>
                        <?php else: ?>
                            <div class="owen-coupon-grid">
                                <?php foreach ($vouchers as $voucher): ?>
                                    <?php
                                    $code = (string) ($voucher['ma_code'] ?? '');
                                    $isPercent = ($voucher['loai_hinh_giam_gia'] ?? '') === 'PHAN_TRAM';
                                    $val = (float) ($voucher['gia_tri_giam'] ?? 0);
                                    $discountText = $isPercent
                                        ? 'Giảm ' . rtrim(rtrim(number_format($val, 2, '.', ''), '0'), '.') . '%'
                                        : 'Giảm ' . number_format($val, 0, ',', '.') . ' đ';
                                    $minOrder = (float) ($voucher['don_hang_toi_thieu'] ?? 0);
                                    $conditionText = $minOrder > 0
                                        ? 'Đơn hàng tối thiểu ' . number_format($minOrder, 0, ',', '.') . ' đ'
                                        : 'Áp dụng cho mọi đơn hàng';
                                    $expiryText = !empty($voucher['ngay_ket_thuc'])
                                        ? $formatDate((string) $voucher['ngay_ket_thuc'])
                                        : 'Không giới hạn';
                                    ?>
                                    <div class="owen-coupon-card">
                                        <div class="owen-coupon-top">
                                            <div class="owen-coupon-badge"><?= $e($code) ?></div>
                                        </div>
                                        <div class="owen-coupon-val"><?= $e($discountText) ?></div>
                                        <div class="owen-coupon-cond"><?= $e($conditionText) ?></div>
                                        <div class="owen-coupon-meta">
                                            <span>HSD: <?= $e($expiryText) ?></span>
                                            <span class="owen-coupon-status"<?= ($voucher['status'] ?? '') === 'Có hiệu lực' ? '' : ' style="color:#878787"' ?>><?= $e($voucher['status'] ?? 'Có hiệu lực') ?></span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                <?php elseif ($activeTab === 'dia-chi'): ?>
                    <div class="owen-subview-container">
                        <div class="owen-subview-header-flex">
                            <h2 class="owen-subview-heading">SỔ ĐỊA CHỈ</h2>
                            <?php if ($isCustomer): ?>
                                <button type="button" class="owen-subview-add-btn" data-toggle-panel="account-add-address-panel">
                                    + THÊM ĐỊA CHỈ MỚI
                                </button>
                            <?php endif; ?>
                        </div>

                        <?php if (!$isCustomer): ?>
                            <div class="owen-empty-subview">
                                <h3 class="owen-empty-subview-title">CHƯA HỖ TRỢ SỔ ĐỊA CHỈ</h3>
                                <p class="owen-empty-subview-desc">Sổ địa chỉ giao hàng chỉ áp dụng cho tài khoản khách hàng.</p>
                            </div>
                        <?php else: ?>
                            <div id="account-add-address-panel" class="owen-inline-form-card" style="margin-top: 0; margin-bottom: 20px;" hidden>
                                <h3 class="owen-inline-form-title">Thêm địa chỉ giao hàng mới</h3>
                                <form action="<?= $e($accountUrl) ?>?tab=dia-chi" method="post">
                                    <?= Auth::csrfField() ?>
                                    <input type="hidden" name="action" value="add_address">
                                    <div class="owen-form-field">
                                        <label for="new-address-input">Địa chỉ chi tiết *</label>
                                        <input
                                            id="new-address-input"
                                            type="text"
                                            name="dia_chi"
                                            maxlength="500"
                                            placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành phố"
                                            required
                                        >
                                    </div>
                                    <div class="owen-form-actions">
                                        <button type="submit" class="owen-subview-primary-btn">LƯU ĐỊA CHỈ</button>
                                        <button type="button" class="owen-subview-secondary-btn" data-close-panel="account-add-address-panel">HỦY</button>
                                    </div>
                                </form>
                            </div>

                            <?php if (empty($addresses)): ?>
                                <div class="owen-empty-subview">
                                    <h3 class="owen-empty-subview-title">BẠN CHƯA CÓ ĐỊA CHỈ NÀO</h3>
                                    <p class="owen-empty-subview-desc">Hãy thêm địa chỉ giao hàng để thanh toán nhanh chóng hơn cho các đơn hàng tiếp theo.</p>
                                </div>
                            <?php else: ?>
                                <div class="owen-address-list">
                                    <?php foreach ($addresses as $index => $addr): ?>
                                        <?php
                                        $addressId = (int) ($addr['ma_dia_chi'] ?? 0);
                                        $addressText = (string) ($addr['dia_chi_cu_the'] ?? '');
                                        $editPanelId = 'edit-address-panel-' . $addressId;
                                        ?>
                                        <div class="owen-address-item-card">
                                            <div class="owen-address-item-top">
                                                <div class="owen-address-item-name">
                                                    <strong><?= $e($profile['ten_khach_hang'] !== '' ? $profile['ten_khach_hang'] : $displayName) ?></strong>
                                                    <?php if (($profile['so_dien_thoai'] ?? '') !== ''): ?>
                                                        <span class="owen-address-sep">|</span>
                                                        <span><?= $e($profile['so_dien_thoai']) ?></span>
                                                    <?php endif; ?>
                                                    <?php if ($index === 0): ?>
                                                        <span class="owen-address-default-badge">MẶC ĐỊNH</span>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="owen-address-actions">
                                                    <button type="button" class="owen-address-action-link" data-toggle-panel="<?= $e($editPanelId) ?>">Chỉnh sửa</button>
                                                    <span class="owen-address-sep">|</span>
                                                    <form action="<?= $e($accountUrl) ?>?tab=dia-chi" method="post" class="inline-form" onsubmit="return confirm('Bạn có chắc chắn muốn xóa địa chỉ này?');">
                                                        <?= Auth::csrfField() ?>
                                                        <input type="hidden" name="action" value="delete_address">
                                                        <input type="hidden" name="ma_dia_chi" value="<?= $addressId ?>">
                                                        <button type="submit" class="owen-address-action-link delete">Xóa</button>
                                                    </form>
                                                </div>
                                            </div>
                                            <div class="owen-address-item-text"><?= $e($addressText) ?></div>

                                            <div id="<?= $e($editPanelId) ?>" class="owen-inline-form-card" hidden>
                                                <form action="<?= $e($accountUrl) ?>?tab=dia-chi" method="post">
                                                    <?= Auth::csrfField() ?>
                                                    <input type="hidden" name="action" value="update_address">
                                                    <input type="hidden" name="ma_dia_chi" value="<?= $addressId ?>">
                                                    <div class="owen-form-field">
                                                        <label for="edit-address-<?= $addressId ?>">Cập nhật địa chỉ *</label>
                                                        <input
                                                            id="edit-address-<?= $addressId ?>"
                                                            type="text"
                                                            name="dia_chi"
                                                            value="<?= $e($addressText) ?>"
                                                            maxlength="500"
                                                            required
                                                        >
                                                    </div>
                                                    <div class="owen-form-actions">
                                                        <button type="submit" class="owen-subview-primary-btn">LƯU</button>
                                                        <button type="button" class="owen-subview-secondary-btn" data-close-panel="<?= $e($editPanelId) ?>">HỦY</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>

                <?php else: ?>
                    <?php if ($selectedOrder === null): ?>
                        <div class="owen-orders-tab-bar">
                            <a
                                href="<?= $e($accountUrl) ?>?tab=don-hang"
                                class="owen-orders-tab<?= $orderChannel === 'online' ? ' active' : '' ?>"
                            >Đơn hàng online</a>
                            <a
                                href="<?= $e($accountUrl) ?>?tab=don-hang&amp;kenh=offline"
                                class="owen-orders-tab<?= $orderChannel === 'offline' ? ' active' : '' ?>"
                            >Đơn hàng tại cửa hàng</a>
                        </div>

                        <?php if ($orderChannel === 'offline'): ?>
                            <div class="owen-empty-subview" style="padding: 40px 20px;">
                                <h3 class="owen-empty-subview-title">CHƯA CÓ ĐƠN HÀNG TẠI CỬA HÀNG</h3>
                                <p class="owen-empty-subview-desc">
                                    Khi mua sắm trực tiếp tại hệ thống showroom TORANO, quý khách vui lòng đọc số điện thoại để hệ thống tự động đồng bộ hóa đơn vào tài khoản.
                                </p>
                                <a href="<?= $e($homeUrl) ?>#store" class="owen-subview-secondary-btn" style="margin-top: 12px;">
                                    HỆ THỐNG CỬA HÀNG
                                </a>
                            </div>
                        <?php elseif (empty($orders)): ?>
                            <div class="owen-cart-error-card" style="margin-top: 20px;">
                                <h2 class="owen-error-title">BẠN CHƯA CÓ ĐƠN HÀNG NÀO</h2>
                                <p class="owen-error-desc">Hãy khám phá bộ sưu tập thời trang mới nhất của TORANO để đặt đơn hàng đầu tiên!</p>
                                <a class="owen-error-btn" href="<?= $e($appBase) ?>/san-pham">
                                    KHÁM PHÁ NGAY
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="owen-orders-table-wrap">
                                <table class="owen-orders-table">
                                    <thead>
                                        <tr>
                                            <th>Mã đơn hàng</th>
                                            <th>Ngày mua</th>
                                            <th style="text-align: center;">Sản phẩm</th>
                                            <th style="text-align: right;">Tổng tiền</th>
                                            <th style="text-align: left;">Đơn vị giao hàng</th>
                                            <th>Trạng thái</th>
                                            <th style="text-align: right;">Chi tiết đơn hàng</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($orders as $order): ?>
                                            <?php
                                            $orderId = (int) ($order['ma_don_hang'] ?? 0);
                                            $detailHref = $accountUrl . '?tab=don-hang&don=' . $orderId;
                                            $itemCount = max(1, (int) ($order['item_count'] ?? 1));
                                            $status = (string) ($order['trang_thai'] ?? 'CHO_XAC_NHAN');
                                            ?>
                                            <tr>
                                                <td>
                                                    <a href="<?= $e($detailHref) ?>" class="owen-order-code-link"><?= $orderId ?></a>
                                                </td>
                                                <td><?= $e($formatDate((string) ($order['ngay_lap'] ?? ''), '')) ?></td>
                                                <td style="text-align: center;"><?= $itemCount ?></td>
                                                <td style="text-align: right; font-weight: 600;">
                                                    <?= $e($money($order['thanh_tien'] ?? 0)) ?>
                                                </td>
                                                <td><?= $e($order['ten_phuong_thuc_van_chuyen'] ?? 'Giao hàng tiêu chuẩn') ?></td>
                                                <td style="color: <?= $e(AccountService::statusColor($status)) ?>; font-weight: 600;">
                                                    <?= $e(AccountService::statusLabel($status)) ?>
                                                </td>
                                                <td style="text-align: right;">
                                                    <a href="<?= $e($detailHref) ?>" class="owen-order-view-detail-btn">Xem chi tiết</a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>

                    <?php else: ?>
                        <?php
                        $orderId = (int) ($selectedOrder['ma_don_hang'] ?? 0);
                        $status = (string) ($selectedOrder['trang_thai'] ?? 'CHO_XAC_NHAN');
                        $paymentStatus = (string) ($selectedOrder['trang_thai_thanh_toan'] ?? 'CHUA_THANH_TOAN');
                        $isPaid = $paymentStatus === 'DA_THANH_TOAN';
                        $isRefunded = $paymentStatus === 'HOAN_TIEN';
                        $isCancelable = ($status === 'CHO_XAC_NHAN' || $status === 'DANG_XU_LY');
                        $isCancelled = ($status === 'DA_HUY');
                        $isDeliveringOrCompleted = ($status === 'DANG_GIAO' || $status === 'HOAN_THANH');
                        $orderItems = is_array($selectedOrder['items'] ?? null) ? $selectedOrder['items'] : [];
                        ?>
                        <div>
                            <div class="owen-detail-back-bar">
                                <a href="<?= $e($accountUrl) ?>?tab=don-hang" class="owen-detail-back-btn">
                                    ← Chi tiết đơn hàng
                                </a>
                            </div>

                            <div class="owen-order-detail-layout">
                                <div class="owen-detail-info-col">
                                    <div class="owen-detail-card">
                                        <div class="owen-detail-card-row">
                                            <span>Mã đơn hàng</span>
                                            <span>#<?= $orderId ?></span>
                                        </div>
                                        <div class="owen-detail-card-row">
                                            <span>Ngày đặt hàng</span>
                                            <span><?= $e($formatDate((string) ($selectedOrder['ngay_lap'] ?? ''))) ?></span>
                                        </div>
                                        <div class="owen-detail-card-row">
                                            <span>Số lượng</span>
                                            <span><?= max(1, (int) ($selectedOrder['total_qty'] ?? 1)) ?></span>
                                        </div>
                                        <?php if ((float) ($selectedOrder['discount_amount'] ?? 0) > 0): ?>
                                            <div class="owen-detail-card-row">
                                                <span>Giảm giá</span>
                                                <span>-<?= $e($money($selectedOrder['discount_amount'])) ?></span>
                                            </div>
                                        <?php endif; ?>
                                        <div class="owen-detail-card-row">
                                            <span>Tổng tiền</span>
                                            <span><?= $e($money($selectedOrder['final_total'] ?? 0)) ?></span>
                                        </div>
                                        <div class="owen-detail-card-row">
                                            <span>Trạng thái</span>
                                            <span style="color: <?= $e(AccountService::statusColor($status)) ?>; font-weight: 600;">
                                                <?= $e(AccountService::statusLabel($status)) ?>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="owen-detail-card">
                                        <h4 class="owen-detail-card-title">Địa chỉ giao hàng</h4>
                                        <div class="owen-detail-address-text">
                                            <div style="font-weight: 600; margin-bottom: 4px;">
                                                <?= $e($selectedOrder['ten_khach_hang'] ?? $displayName) ?>
                                                <?php if (!empty($selectedOrder['so_dien_thoai'])): ?>
                                                    &nbsp;|&nbsp; <?= $e($selectedOrder['so_dien_thoai']) ?>
                                                <?php endif; ?>
                                            </div>
                                            <div style="color: #656565;">
                                                <?= $e($selectedOrder['dia_chi_cu_the'] ?? '') ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="owen-detail-card">
                                        <h4 class="owen-detail-card-title">Phương thức giao hàng</h4>
                                        <div class="owen-detail-card-row" style="padding: 0;">
                                            <span><?= $e($selectedOrder['ten_phuong_thuc_van_chuyen'] ?? 'Giao hàng tiêu chuẩn') ?></span>
                                            <span><?= $e($money($selectedOrder['shipping_fee'] ?? 0)) ?></span>
                                        </div>
                                    </div>

                                    <div class="owen-detail-card">
                                        <h4 class="owen-detail-card-title">Phương thức thanh toán</h4>
                                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px; flex-wrap: wrap; font-size: 14px;">
                                            <div style="display: flex; align-items: center; gap: 8px; font-weight: 600;">
                                                <span style="display: inline-flex; align-items: center;">
                                                    <svg width="18" height="13" viewBox="0 0 18 13" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                        <rect width="18" height="13" rx="2" fill="#2980B9"/>
                                                        <rect y="3" width="18" height="2.5" fill="#FFFFFF"/>
                                                        <rect x="2.5" y="8" width="3.5" height="2" rx="0.5" fill="#FFFFFF"/>
                                                    </svg>
                                                </span>
                                                <span><?= $e($selectedOrder['ten_phuong_thuc_thanh_toan'] ?? 'Thanh toán khi nhận hàng (COD)') ?></span>
                                            </div>
                                            <span style="font-size: 12px; font-weight: 600; padding: 2px 8px; border-radius: 4px; color: <?= $isPaid ? '#108043' : ($isRefunded ? '#656565' : '#D97706') ?>; background-color: <?= $isPaid ? '#E3F1DF' : ($isRefunded ? '#F3F3F3' : '#FEF3C7') ?>;">
                                                <?= $isPaid ? 'Đã thanh toán' : ($isRefunded ? 'Đã hoàn tiền' : 'Chưa thanh toán') ?>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="owen-detail-cancel-box">
                                        <?php if ($isCancelable): ?>
                                            <form
                                                action="<?= $e($accountUrl) ?>?tab=don-hang&amp;don=<?= $orderId ?>"
                                                method="post"
                                                onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn hàng #<?= $orderId ?> không? Sau khi hủy, đơn hàng sẽ không thể khôi phục.');"
                                            >
                                                <?= Auth::csrfField() ?>
                                                <input type="hidden" name="action" value="cancel_order">
                                                <input type="hidden" name="order_id" value="<?= $orderId ?>">
                                                <button type="submit" class="owen-btn-cancel-order">HỦY ĐƠN HÀNG</button>
                                            </form>
                                        <?php else: ?>
                                            <button type="button" class="owen-btn-cancel-order" disabled>
                                                <?= $isCancelled ? 'ĐƠN HÀNG ĐÃ HỦY' : ($isDeliveringOrCompleted ? 'KHÔNG THỂ HỦY ĐƠN' : 'HỦY ĐƠN HÀNG') ?>
                                            </button>
                                        <?php endif; ?>
                                        <p class="owen-cancel-note">
                                            <?php if ($isCancelled): ?>
                                                Đơn hàng này đã bị hủy bỏ.
                                            <?php elseif ($isDeliveringOrCompleted): ?>
                                                Đơn hàng đang giao hoặc đã hoàn thành nên không thể hủy.
                                            <?php else: ?>
                                                Bạn chỉ có thể hủy đơn khi đơn hàng chưa giao cho đơn vị vận chuyển.
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                </div>

                                <div class="owen-detail-products-col">
                                    <h3 class="owen-detail-prods-title">Sản phẩm (<?= count($orderItems) ?>)</h3>

                                    <table class="owen-summary-table">
                                        <thead>
                                            <tr>
                                                <th>Sản phẩm</th>
                                                <th style="text-align: center;">Số lượng</th>
                                                <th style="text-align: right;">Giá tiền</th>
                                                <th style="text-align: right;">Tổng tiền</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($orderItems as $item): ?>
                                                <?php
                                                $qty = (int) ($item['so_luong'] ?? 1);
                                                $price = (float) ($item['gia_ban'] ?? 0);
                                                $lineTotal = $price * $qty;
                                                $thumb = $resolveImage($item['hinh_anh'] ?? '');
                                                ?>
                                                <tr>
                                                    <td>
                                                        <div class="owen-summary-prod-cell">
                                                            <?php if ($thumb !== ''): ?>
                                                                <img src="<?= $e($thumb) ?>" alt="<?= $e($item['ten_san_pham'] ?? 'Sản phẩm') ?>" class="owen-summary-thumb">
                                                            <?php endif; ?>
                                                            <div>
                                                                <div class="owen-summary-prod-name">
                                                                    <a href="<?= $e($appBase) ?>/san-pham/<?= (int) ($item['ma_san_pham'] ?? 0) ?>">
                                                                        <?= $e($item['ten_san_pham'] ?? 'Sản phẩm') ?>
                                                                    </a>
                                                                </div>
                                                                <div class="owen-summary-prod-meta">
                                                                    <?php if (!empty($item['ten_mau'])): ?>
                                                                        <span>Màu sắc: <?= $e($item['ten_mau']) ?></span>
                                                                    <?php endif; ?>
                                                                    <?php if (!empty($item['ten_kich_thuoc'])): ?>
                                                                        <span><?= !empty($item['ten_mau']) ? '| ' : '' ?>Kích cỡ: <?= $e($item['ten_kich_thuoc']) ?></span>
                                                                    <?php endif; ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="owen-summary-qty-cell"><?= $qty ?></td>
                                                    <td class="owen-summary-price-cell"><?= $e($money($price)) ?></td>
                                                    <td class="owen-summary-subtotal-cell"><?= $e($money($lineTotal)) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>

                                    <div class="owen-detail-calc-box">
                                        <div class="owen-detail-calc-row">
                                            <span>Tổng tiền hàng</span>
                                            <span><?= $e($money($selectedOrder['subtotal'] ?? 0)) ?></span>
                                        </div>
                                        <div class="owen-detail-calc-row">
                                            <span>Phí vận chuyển</span>
                                            <span><?= $e($money($selectedOrder['shipping_fee'] ?? 0)) ?></span>
                                        </div>
                                        <?php if ((float) ($selectedOrder['discount_amount'] ?? 0) > 0): ?>
                                            <div class="owen-detail-calc-row" style="color: #DB2C38; font-weight: 600;">
                                                <span>Giảm giá<?= !empty($selectedOrder['ma_code']) ? ' (' . $e($selectedOrder['ma_code']) . ')' : '' ?></span>
                                                <span>-<?= $e($money($selectedOrder['discount_amount'])) ?></span>
                                            </div>
                                        <?php endif; ?>
                                        <div class="owen-detail-calc-row total">
                                            <span>Tổng thanh toán:</span>
                                            <span><?= $e($money($selectedOrder['final_total'] ?? 0)) ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </section>
        </div>
    </main>

    <footer class="site-footer" id="footer">
        <div class="footer-grid">
            <section>
                <a class="brand footer-brand" href="<?= $e($homeUrl) ?>">TORANO</a>
                <p>Thời trang nam hiện đại, lịch lãm và chỉn chu cho mọi khoảnh khắc.</p>
                <strong>Hotline: 1900 8079</strong>
                <p>8:30 – 19:00 tất cả các ngày trong tuần.</p>
            </section>
            <section>
                <h3>VỀ TORANO</h3>
                <a href="<?= $e($homeUrl) ?>#about">Câu chuyện thương hiệu</a>
                <a href="<?= $e($homeUrl) ?>#store">Hệ thống cửa hàng</a>
                <a href="<?= $e($homeUrl) ?>#contact">Liên hệ</a>
                <a href="<?= $e($homeUrl) ?>#news">Tin tức thời trang</a>
            </section>
            <section>
                <h3>HỖ TRỢ KHÁCH HÀNG</h3>
                <a href="<?= $e($homeUrl) ?>#faq">Câu hỏi thường gặp</a>
                <a href="<?= $e($homeUrl) ?>#shipping">Chính sách vận chuyển</a>
                <a href="<?= $e($homeUrl) ?>#returns">Chính sách đổi trả</a>
                <a href="<?= $e($homeUrl) ?>#sizes">Hướng dẫn chọn size</a>
            </section>
            <section>
                <h3>ĐĂNG KÝ NHẬN TIN</h3>
                <p>Nhận thông tin bộ sưu tập mới và ưu đãi từ Torano.</p>
                <form class="newsletter"><input type="email" placeholder="Email của bạn" required><button>ĐĂNG KÝ　→</button></form>
                <small>Thanh toán an toàn · Giao hàng toàn quốc</small>
            </section>
        </div>
        <div class="footer-bottom">© 2026 TORANO FASHION. All rights reserved.</div>
    </footer>

    <div class="toast" role="status" aria-live="polite"></div>

    <script>
        (function () {
            var toast = document.querySelector('.toast');
            var toastTimer = null;
            var showToast = function (message) {
                if (!toast) return;
                toast.textContent = message;
                toast.classList.add('is-visible');
                window.clearTimeout(toastTimer);
                toastTimer = window.setTimeout(function () {
                    toast.classList.remove('is-visible');
                }, 2600);
            };

            document.querySelectorAll('[data-toggle-panel]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var targetId = btn.getAttribute('data-toggle-panel');
                    var panel = targetId ? document.getElementById(targetId) : null;
                    if (!panel) return;
                    var willOpen = panel.hasAttribute('hidden');
                    if (targetId === 'account-edit-profile-panel' || targetId === 'account-change-password-panel') {
                        ['account-edit-profile-panel', 'account-change-password-panel'].forEach(function (id) {
                            var other = document.getElementById(id);
                            if (other && id !== targetId) other.setAttribute('hidden', '');
                        });
                    }
                    if (willOpen) {
                        panel.removeAttribute('hidden');
                        var firstInput = panel.querySelector('input:not([type="hidden"])');
                        if (firstInput) firstInput.focus();
                    } else {
                        panel.setAttribute('hidden', '');
                    }
                });
            });

            document.querySelectorAll('[data-close-panel]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var targetId = btn.getAttribute('data-close-panel');
                    var panel = targetId ? document.getElementById(targetId) : null;
                    if (panel) panel.setAttribute('hidden', '');
                });
            });

            document.querySelectorAll('[data-save-voucher]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var code = btn.getAttribute('data-save-voucher') || '';
                    try {
                        localStorage.setItem('torano_saved_voucher', code);
                    } catch (_) {}
                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText(code).catch(function () {});
                    }
                    showToast('Đã lưu mã ' + code + ' cho lần mua hàng tiếp theo.');
                });
            });
        })();
    </script>
    <script src="<?= $e($appBase) ?>/assets/home.js?v=20261209-merge" defer></script>
</body>
</html>
