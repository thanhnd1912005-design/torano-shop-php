<?php
declare(strict_types=1);
use Torano\Auth\Auth;
$e = static function ($value): string { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); };
$imageUrl = static function ($path) use ($appBase): string {
    $path = trim((string) $path);
    if ($path === '') return '';
    return preg_match('~^(https?:)?//~i', $path) || $path[0] === '/' ? $path : $appBase . '/' . ltrim($path, '/');
};
$customerProfile = isset($customerProfile) && is_array($customerProfile) ? $customerProfile : [];
$userName = (string) ($customerProfile['ten_khach_hang'] ?? $currentUser['ten_khach_hang'] ?? $currentUser['ten_hien_thi'] ?? '');
$userPhone = (string) ($customerProfile['so_dien_thoai'] ?? '');
$userEmail = (string) ($customerProfile['email'] ?? $currentUser['email'] ?? '');
$savedAddressMap = [];
foreach ($customerAddresses as $index => $addr) {
    $addrId = (int) ($addr['ma_dia_chi'] ?? 0);
    if ($addrId <= 0) {
        continue;
    }
    $savedAddressMap[$addrId] = [
        'ma_dia_chi' => $addrId,
        'dia_chi_cu_the' => (string) ($addr['dia_chi_cu_the'] ?? ''),
        'is_latest' => $index === 0,
    ];
}
$oldAddressId = isset($oldCheckout['ma_dia_chi']) ? trim((string) $oldCheckout['ma_dia_chi']) : '';
$oldAddressText = isset($oldCheckout['dia_chi']) ? trim((string) $oldCheckout['dia_chi']) : '';
$selectedAddressId = '';
$selectedAddressText = '';
$selectedAddressIsLatest = false;
if ($oldAddressId !== '' && ctype_digit($oldAddressId) && isset($savedAddressMap[(int) $oldAddressId])) {
    $matched = $savedAddressMap[(int) $oldAddressId];
    $selectedAddressId = (string) $matched['ma_dia_chi'];
    $selectedAddressText = $matched['dia_chi_cu_the'];
    $selectedAddressIsLatest = $matched['is_latest'];
} elseif ($oldAddressId === 'new' && $oldAddressText !== '') {
    $selectedAddressId = 'new';
    $selectedAddressText = $oldAddressText;
    $selectedAddressIsLatest = false;
} elseif (!empty($customerAddresses)) {
    $firstAddress = $customerAddresses[0];
    $selectedAddressId = (string) (int) $firstAddress['ma_dia_chi'];
    $selectedAddressText = (string) ($firstAddress['dia_chi_cu_the'] ?? '');
    $selectedAddressIsLatest = true;
}
$hasSelectedAddress = ($selectedAddressText !== '');
$newAddressValue = ($selectedAddressId === 'new') ? $selectedAddressText : '';
$subtotal = 0.0;
foreach ($checkoutItems as $item) if (!empty($item['available'])) $subtotal += (float) $item['don_gia'] * (int) $item['quantity'];
$selectedShipping = (string) ($oldCheckout['ma_phuong_thuc_van_chuyen'] ?? ($shippingMethods[0]['ma_phuong_thuc_van_chuyen'] ?? ''));
$selectedPayment = (string) ($oldCheckout['ma_phuong_thuc_thanh_toan'] ?? ($paymentMethods[0]['ma_phuong_thuc_thanh_toan'] ?? ''));
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Thanh toán | TORANO</title>
    <link rel="stylesheet" href="<?= $e($appBase) ?>/assets/home.css?v=20261209-merge">
    <link rel="stylesheet" href="<?= $e($appBase) ?>/assets/auth.css?v=20261208-menu">
    <link rel="stylesheet" href="<?= $e($appBase) ?>/assets/cart.css?v=20261208-checkout">
    <link rel="stylesheet" href="<?= $e($appBase) ?>/assets/checkout.css?v=20261209-choice-spacing">
</head>
<body class="cart-checkout-page">
<?php require dirname(__DIR__) . '/partials/header.php'; ?>
<main class="checkout-page">
    <nav class="checkout-breadcrumb"><a href="<?= $e($appBase) ?>/">Trang chủ</a><span>/</span><a href="<?= $e($appBase) ?>/gio-hang">Giỏ hàng</a><span>/</span><strong>Thanh toán</strong></nav>
    <div class="checkout-page-heading"><div><span class="checkout-eyebrow">HOÀN TẤT ĐƠN HÀNG</span><h1>Thông tin thanh toán</h1><p>Kiểm tra thông tin giao hàng và phương thức thanh toán của bạn.</p></div><span class="checkout-step"><b>01</b> Thông tin <i>—</i> <span>02</span> Hoàn tất</span></div>
    <?php if (!empty($checkoutError)): ?><div class="checkout-alert" role="alert"><span>!</span><?= $e($checkoutError) ?></div><?php endif; ?>
    <?php if (!empty($checkoutSuccess)): ?><div class="checkout-alert success" role="status"><span>✓</span>Đặt hàng thành công. Mã đơn #<?= (int) ($checkoutSuccess['id'] ?? 0) ?>.</div><?php endif; ?>
    <form method="post" action="<?= $e($appBase) ?>/thanh-toan" id="checkout-form">
        <?= Auth::csrfField() ?>
        <?php foreach ($checkoutSelectedIds as $selectedId): ?><input type="hidden" name="items[]" value="<?= (int) $selectedId ?>"><?php endforeach; ?>
        <input type="hidden" name="confirm_payment" id="checkout-confirm-payment" value="0">
        <input type="hidden" name="payment_reference" id="checkout-payment-reference" value="">
        <div class="checkout-page-grid">
            <section class="checkout-form-column">
                <section class="checkout-panel"><div class="checkout-panel-heading"><span class="checkout-panel-icon">01</span><div><h2>Thông tin người nhận</h2><p>Địa chỉ giao hàng cho đơn hàng của bạn</p></div></div><div class="checkout-fields">
                    <label class="full"><span class="checkout-field-label">Họ và tên <em>*</em></span><input name="ten_khach_hang" required minlength="2" maxlength="100" autocomplete="name" placeholder="Tên người nhận" value="<?= $e($oldCheckout['ten_khach_hang'] ?? $userName) ?>"></label>
                    <label><span class="checkout-field-label">Số điện thoại <em>*</em></span><input name="so_dien_thoai" required inputmode="numeric" pattern="[0-9]{10,11}" maxlength="11" autocomplete="tel" placeholder="0912 345 678" value="<?= $e($oldCheckout['so_dien_thoai'] ?? $userPhone) ?>"></label>
                    <label><span class="checkout-field-label">Email</span><input value="<?= $e($userEmail) ?>" readonly aria-label="Email tài khoản"></label>
                    <div class="checkout-address-section" id="checkout-address-section">
                        <span class="checkout-field-label">Địa chỉ giao hàng <em>*</em></span>
                        <input type="hidden" name="ma_dia_chi" id="checkout-address-id" value="<?= $e($selectedAddressId) ?>">
                        <input type="hidden" name="dia_chi" id="checkout-address-text" value="<?= $e($newAddressValue) ?>">
                        <div class="checkout-address-summary<?= $hasSelectedAddress ? '' : ' is-empty' ?>" id="checkout-address-summary">
                            <span class="checkout-address-pin" aria-hidden="true">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            </span>
                            <div class="checkout-address-summary-copy">
                                <strong id="checkout-address-display"><?= $hasSelectedAddress ? $e($selectedAddressText) : 'Chưa có địa chỉ giao hàng' ?></strong>
                                <small id="checkout-address-meta"><?= $hasSelectedAddress ? ($selectedAddressIsLatest ? 'Địa chỉ dùng gần nhất' : 'Địa chỉ đã lưu') : 'Thiết lập địa chỉ để giao hàng và lưu cho lần sau' ?></small>
                            </div>
                            <button type="button" class="checkout-address-change-btn" id="checkout-address-open-btn"><?= $hasSelectedAddress ? 'Thay đổi' : '+ Thiết lập' ?></button>
                        </div>
                        <p class="checkout-address-feedback" id="checkout-address-feedback" aria-live="polite"></p>
                    </div>
                    <label class="full"><span class="checkout-field-label">Ghi chú đơn hàng <span class="optional">(không bắt buộc)</span></span><textarea class="checkout-note-input" name="ghi_chu" maxlength="255" placeholder="Lưu ý khi giao hàng..."><?= $e($oldCheckout['ghi_chu'] ?? '') ?></textarea></label>
                </div></section>
                <section class="checkout-panel"><div class="checkout-panel-heading"><span class="checkout-panel-icon">02</span><div><h2>Phương thức vận chuyển</h2><p>Chọn cách nhận hàng phù hợp</p></div></div><div class="checkout-choice-list">
                    <?php foreach ($shippingMethods as $shipping): ?><label class="checkout-choice"><input type="radio" name="ma_phuong_thuc_van_chuyen" required value="<?= (int) $shipping['ma_phuong_thuc_van_chuyen'] ?>" data-fee="<?= (float) $shipping['phi_van_chuyen'] ?>"<?= $selectedShipping === (string) $shipping['ma_phuong_thuc_van_chuyen'] ? ' checked' : '' ?>><span class="checkout-radio-mark"></span><span class="checkout-choice-copy"><strong><?= $e($shipping['ten_phuong_thuc_van_chuyen']) ?></strong><small>Giao hàng đến địa chỉ của bạn</small></span><b><?= number_format((float) $shipping['phi_van_chuyen'], 0, ',', '.') ?>₫</b></label><?php endforeach; ?>
                    <?php if (!$shippingMethods): ?><p class="checkout-empty-state">Chưa có phương thức vận chuyển khả dụng.</p><?php endif; ?>
                </div></section>
                <section class="checkout-panel"><div class="checkout-panel-heading"><span class="checkout-panel-icon">03</span><div><h2>Phương thức thanh toán</h2><p>Thông tin thanh toán được xác nhận sau khi nhận tiền</p></div></div><div class="checkout-choice-list">
                    <?php foreach ($paymentMethods as $payment): ?><label class="checkout-choice"><input type="radio" name="ma_phuong_thuc_thanh_toan" required value="<?= (int) $payment['ma_phuong_thuc_thanh_toan'] ?>"<?= $selectedPayment === (string) $payment['ma_phuong_thuc_thanh_toan'] ? ' checked' : '' ?>><span class="checkout-radio-mark"></span><span class="checkout-choice-copy"><strong><?= $e($payment['ten_phuong_thuc_thanh_toan']) ?></strong><small>Trạng thái thanh toán sẽ cập nhật sau khi xác nhận</small></span><span class="checkout-payment-tag">Khả dụng</span></label><?php endforeach; ?>
                    <?php if (!$paymentMethods): ?><p class="checkout-empty-state">Chưa có phương thức thanh toán khả dụng.</p><?php endif; ?>
                </div></section>
            </section>
            <aside class="checkout-order-card"><div class="checkout-order-heading"><h2>Đơn hàng</h2><a href="<?= $e($appBase) ?>/gio-hang">Sửa</a></div>
                <section class="checkout-voucher">
                    <label for="checkout-voucher-input">MÃ ƯU ĐÃI</label>
                    <div class="checkout-voucher-entry"><input id="checkout-voucher-input" name="voucher_code" type="text" maxlength="50" autocomplete="off" placeholder="Nhập mã giảm giá" value="<?= $e($oldCheckout['voucher_code'] ?? '') ?>"><button id="checkout-voucher-apply" type="button">ÁP DỤNG</button></div>
                    <p class="checkout-voucher-feedback" id="checkout-voucher-feedback" aria-live="polite"></p>
                    <?php if ($availableVouchers): ?><div class="checkout-voucher-list"><?php foreach ($availableVouchers as $voucher): ?><?php $voucherAmount = (float) $voucher['gia_tri_giam']; $voucherLabel = ($voucher['loai_hinh_giam_gia'] ?? '') === 'PHAN_TRAM' ? '-' . rtrim(rtrim(number_format($voucherAmount, 2, '.', ''), '0'), '.') . '%' : '-' . number_format($voucherAmount, 0, ',', '.') . '₫'; ?><button class="checkout-voucher-chip" type="button" data-voucher-code="<?= $e($voucher['ma_code']) ?>"><strong><?= $e($voucher['ma_code']) ?></strong><span><?= $e($voucherLabel) ?></span><small>Đơn từ <?= number_format((float) $voucher['don_hang_toi_thieu'], 0, ',', '.') ?>₫</small></button><?php endforeach; ?></div><?php else: ?><p class="checkout-voucher-empty">Hiện chưa có mã ưu đãi khả dụng.</p><?php endif; ?>
                </section>
                <div class="checkout-order-items">
                <?php if (!$checkoutItems): ?><div class="checkout-empty-state">Giỏ hàng đang trống.<br><a href="<?= $e($appBase) ?>/san-pham">Tiếp tục mua sắm</a></div><?php endif; ?>
                <?php foreach ($checkoutItems as $item): ?><div class="checkout-order-item"><div class="checkout-order-image"><?php $image = $imageUrl($item['image'] ?? ''); ?><?php if ($image !== ''): ?><img src="<?= $e($image) ?>" alt="<?= $e($item['ten_san_pham']) ?>" loading="lazy"><?php else: ?><span>TORANO</span><?php endif; ?><span class="checkout-order-qty"><?= (int) $item['quantity'] ?></span></div><div class="checkout-order-item-copy"><strong><?= $e($item['ten_san_pham']) ?></strong><small><?= $e($item['ten_mau']) ?> · <?= $e($item['ten_kich_thuoc']) ?></small></div><b><?php if (!empty($item['gia_goc'])): ?><del style="display:block;color:#999;font-size:10px;font-weight:400"><?= number_format((float) $item['gia_goc'] * (int) $item['quantity'], 0, ',', '.') ?>₫</del><?php endif; ?><?= number_format((float) $item['don_gia'] * (int) $item['quantity'], 0, ',', '.') ?>₫</b></div><?php endforeach; ?>
                </div>
                <div class="checkout-order-totals"><div><span>Tạm tính</span><b><?= number_format($subtotal, 0, ',', '.') ?>₫</b></div><div id="checkout-discount-row" hidden><span>Giảm giá <small id="checkout-discount-code"></small></span><b id="checkout-discount-amount">−0₫</b></div><div><span>Phí vận chuyển</span><b id="checkout-shipping-fee">—</b></div><div class="checkout-grand-total"><strong>Tổng cộng</strong><strong id="checkout-grand-total"><?= number_format($subtotal, 0, ',', '.') ?>₫</strong></div></div>
                <p class="checkout-secure-note"><span>▣</span> Tổng tiền cuối cùng được tính từ giá và phí vận chuyển hiện hành.</p>
                <button class="checkout-place-order" type="submit"<?= !$checkoutItems || !$shippingMethods || !$paymentMethods ? ' disabled' : '' ?>>ĐẶT HÀNG <span>→</span></button>
                <a class="checkout-return-link" href="<?= $e($appBase) ?>/gio-hang">← Quay lại giỏ hàng</a>
                <p class="checkout-terms">Bằng việc đặt hàng, bạn xác nhận thông tin giao hàng là chính xác.</p>
            </aside>
        </div>
    </form>
</main>
<div class="checkout-qr-overlay" id="checkout-qr-modal" hidden>
    <section class="checkout-qr-modal" role="dialog" aria-modal="true" aria-labelledby="checkout-qr-title">
        <button class="checkout-qr-close" id="checkout-qr-close" type="button" aria-label="Đóng">×</button>
        <span class="checkout-eyebrow">THANH TOÁN BẰNG MÃ QR</span>
        <h2 id="checkout-qr-title">Quét mã để chuyển khoản</h2>
        <p class="checkout-qr-intro">Quét mã VietQR bằng ứng dụng ngân hàng hoặc VNPAY, sau đó xác nhận giao dịch.</p>
        <div class="checkout-qr-image"><img id="checkout-qr-image" src="" alt="Mã QR chuyển khoản TORANO"></div>
        <div class="checkout-qr-details">
            <div><span>Ngân hàng</span><strong>MB Bank</strong></div>
            <div><span>Số tài khoản</span><strong>0384385537</strong></div>
            <div><span>Chủ tài khoản</span><strong>CONG TY THOI TRANG TORANO</strong></div>
            <div><span>Số tiền</span><strong id="checkout-qr-amount"></strong></div>
            <div><span>Nội dung chuyển khoản</span><strong id="checkout-qr-reference"></strong></div>
        </div>
        <p class="checkout-qr-warning">Chỉ xác nhận sau khi giao dịch đã thành công.</p>
        <button class="checkout-qr-confirm" id="checkout-qr-confirm" type="button">TÔI ĐÃ CHUYỂN KHOẢN THÀNH CÔNG</button>
    </section>
</div>
<div class="checkout-qr-overlay checkout-address-overlay" id="checkout-address-modal" hidden>
    <section class="checkout-qr-modal checkout-address-modal" role="dialog" aria-modal="true" aria-labelledby="checkout-address-modal-title">
        <button class="checkout-qr-close" id="checkout-address-modal-close" type="button" aria-label="Đóng">×</button>
        <div id="checkout-address-list-view">
            <span class="checkout-eyebrow">SỔ ĐỊA CHỈ</span>
            <h2 id="checkout-address-modal-title">Địa chỉ giao hàng của tôi</h2>
            <div class="checkout-choice-list checkout-address-modal-list" id="checkout-address-modal-list">
                <?php foreach ($customerAddresses as $index => $addr): ?>
                    <?php $addrId = (int) $addr['ma_dia_chi']; ?>
                    <label class="checkout-choice checkout-address-choice">
                        <input type="radio" name="modal_address_choice" value="<?= $addrId ?>"<?= $selectedAddressId === (string) $addrId ? ' checked' : '' ?>>
                        <span class="checkout-radio-mark"></span>
                        <span class="checkout-choice-copy">
                            <strong><?= $e($addr['dia_chi_cu_the']) ?></strong>
                            <small><?= $index === 0 ? 'Địa chỉ dùng gần nhất' : 'Địa chỉ đã lưu' ?></small>
                        </span>
                        <?php if ($index === 0): ?><span class="checkout-address-badge">Gần nhất</span><?php endif; ?>
                    </label>
                <?php endforeach; ?>
            </div>
            <button type="button" class="checkout-modal-add-btn" id="checkout-open-new-address">+ Thiết lập địa chỉ mới</button>
            <div class="checkout-address-modal-footer">
                <button type="button" class="checkout-modal-secondary-btn" id="checkout-address-cancel">Hủy</button>
                <button type="button" class="checkout-modal-primary-btn" id="checkout-address-confirm">Xác nhận</button>
            </div>
        </div>
        <div id="checkout-address-new-view" hidden>
            <span class="checkout-eyebrow">ĐỊA CHỈ MỚI</span>
            <h2>Thiết lập địa chỉ giao hàng</h2>
            <div class="checkout-modal-form">
                <label for="checkout-modal-new-address">
                    <span class="checkout-field-label">Địa chỉ cụ thể <em>*</em></span>
                    <textarea id="checkout-modal-new-address" maxlength="500" autocomplete="street-address" placeholder="Số nhà, tên đường, phường/xã, quận/huyện, tỉnh/thành phố"></textarea>
                </label>
                <p class="checkout-new-address-hint">Địa chỉ mới sẽ được lưu vào sổ địa chỉ và tự động chọn cho đơn hàng này.</p>
                <p class="checkout-address-feedback" id="checkout-modal-address-feedback" aria-live="polite"></p>
            </div>
            <div class="checkout-address-modal-footer">
                <button type="button" class="checkout-modal-secondary-btn" id="checkout-address-back">← Quay lại</button>
                <button type="button" class="checkout-modal-primary-btn" id="checkout-save-address-btn">Lưu &amp; Chọn địa chỉ này</button>
            </div>
        </div>
    </section>
</div>
<script>
(() => {
    const form = document.getElementById('checkout-form');
    const subtotal = <?= json_encode($subtotal) ?>;
    const shippingOutput = document.getElementById('checkout-shipping-fee');
    const totalOutput = document.getElementById('checkout-grand-total');
    const voucherInput = document.getElementById('checkout-voucher-input');
    const voucherFeedback = document.getElementById('checkout-voucher-feedback');
    const discountRow = document.getElementById('checkout-discount-row');
    const discountAmount = document.getElementById('checkout-discount-amount');
    const discountCode = document.getElementById('checkout-discount-code');
    const vouchers = <?= json_encode($availableVouchers, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const paymentMethods = <?= json_encode($paymentMethods, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const qrModal = document.getElementById('checkout-qr-modal');
    const paymentReferenceInput = document.getElementById('checkout-payment-reference');
    const confirmPaymentInput = document.getElementById('checkout-confirm-payment');
    const addressIdInput = document.getElementById('checkout-address-id');
    const addressTextInput = document.getElementById('checkout-address-text');
    const addressSummary = document.getElementById('checkout-address-summary');
    const addressDisplay = document.getElementById('checkout-address-display');
    const addressMeta = document.getElementById('checkout-address-meta');
    const addressOpenBtn = document.getElementById('checkout-address-open-btn');
    const addressFeedback = document.getElementById('checkout-address-feedback');
    const addressModal = document.getElementById('checkout-address-modal');
    const addressModalClose = document.getElementById('checkout-address-modal-close');
    const addressListView = document.getElementById('checkout-address-list-view');
    const addressNewView = document.getElementById('checkout-address-new-view');
    const addressModalList = document.getElementById('checkout-address-modal-list');
    const openNewAddressBtn = document.getElementById('checkout-open-new-address');
    const addressCancelBtn = document.getElementById('checkout-address-cancel');
    const addressConfirmBtn = document.getElementById('checkout-address-confirm');
    const addressBackBtn = document.getElementById('checkout-address-back');
    const modalNewAddressInput = document.getElementById('checkout-modal-new-address');
    const modalAddressFeedback = document.getElementById('checkout-modal-address-feedback');
    const saveAddressBtn = document.getElementById('checkout-save-address-btn');
    let appliedDiscount = 0;
    let appliedCode = '';
    const money = (amount) => Math.round(amount).toLocaleString('vi-VN') + '₫';
    const setFeedback = (el, message, state) => {
        if (!el) return;
        el.textContent = message || '';
        if (state) {
            el.dataset.state = state;
        } else {
            delete el.dataset.state;
        }
    };
    const hasSavedAddresses = () => Boolean(addressModalList?.querySelector('input[name="modal_address_choice"]'));
    const showModalView = (view) => {
        const isNew = view === 'new';
        if (addressListView) addressListView.hidden = isNew;
        if (addressNewView) addressNewView.hidden = !isNew;
        if (addressBackBtn) addressBackBtn.hidden = !hasSavedAddresses();
        setFeedback(modalAddressFeedback, '', '');
        if (isNew) {
            modalNewAddressInput?.focus();
        }
    };
    const openAddressModal = (preferredView) => {
        if (!addressModal) return;
        const useNew = !hasSavedAddresses() || preferredView === 'new';
        if (!useNew && addressModalList) {
            const radios = Array.from(addressModalList.querySelectorAll('input[name="modal_address_choice"]'));
            const currentId = addressIdInput?.value || '';
            const match = radios.find((radio) => radio.value === currentId) || radios[0];
            if (match) match.checked = true;
        }
        addressModal.hidden = false;
        showModalView(useNew ? 'new' : 'list');
    };
    const closeAddressModal = () => {
        if (!addressModal) return;
        addressModal.hidden = true;
        setFeedback(modalAddressFeedback, '', '');
        addressOpenBtn?.focus();
    };
    const applySelectedAddress = (id, text, isLatest) => {
        if (addressIdInput) addressIdInput.value = String(id);
        if (addressTextInput) addressTextInput.value = '';
        if (addressDisplay) addressDisplay.textContent = text;
        if (addressMeta) addressMeta.textContent = isLatest ? 'Địa chỉ dùng gần nhất' : 'Địa chỉ đã lưu';
        if (addressSummary) addressSummary.classList.remove('is-empty');
        if (addressOpenBtn) addressOpenBtn.textContent = 'Thay đổi';
        if (addressFeedback?.dataset.state === 'error') {
            setFeedback(addressFeedback, '', '');
        }
    };
    const createSavedAddressOption = (addrId, addrText) => {
        const label = document.createElement('label');
        label.className = 'checkout-choice checkout-address-choice';

        const radio = document.createElement('input');
        radio.type = 'radio';
        radio.name = 'modal_address_choice';
        radio.value = String(addrId);
        radio.checked = true;

        const mark = document.createElement('span');
        mark.className = 'checkout-radio-mark';

        const copy = document.createElement('span');
        copy.className = 'checkout-choice-copy';
        const strong = document.createElement('strong');
        strong.textContent = addrText;
        const small = document.createElement('small');
        small.textContent = 'Địa chỉ dùng gần nhất';
        copy.appendChild(strong);
        copy.appendChild(small);

        const badge = document.createElement('span');
        badge.className = 'checkout-address-badge';
        badge.textContent = 'Gần nhất';

        label.appendChild(radio);
        label.appendChild(mark);
        label.appendChild(copy);
        label.appendChild(badge);
        return label;
    };
    const updateTotals = () => {
        const selected = document.querySelector('input[name="ma_phuong_thuc_van_chuyen"]:checked');
        const fee = selected ? Number(selected.dataset.fee || 0) : 0;
        if (shippingOutput) shippingOutput.textContent = selected ? money(fee) : '—';
        if (discountRow) discountRow.hidden = appliedDiscount <= 0;
        if (discountAmount) discountAmount.textContent = '−' + money(appliedDiscount);
        if (discountCode) discountCode.textContent = appliedCode ? '(' + appliedCode + ')' : '';
        if (totalOutput) totalOutput.textContent = money(Math.max(0, subtotal - appliedDiscount) + fee);
    };
    form?.addEventListener('submit', (event) => {
        const activeAddressId = (addressIdInput?.value || '').trim();
        const activeAddressText = (addressTextInput?.value || '').trim();
        if (!activeAddressId || (activeAddressId === 'new' && !activeAddressText)) {
            event.preventDefault();
            setFeedback(addressFeedback, 'Vui lòng chọn hoặc thiết lập địa chỉ giao hàng.', 'error');
            openAddressModal(hasSavedAddresses() ? 'list' : 'new');
            return;
        }
        const pendingVoucher = (voucherInput?.value || '').trim().toUpperCase();
        if (pendingVoucher !== '' && pendingVoucher !== appliedCode) {
            applyVoucher(pendingVoucher);
            if (appliedCode === '') {
                event.preventDefault();
                voucherInput?.focus();
                return;
            }
        } else if (pendingVoucher === '' && appliedCode !== '') {
            appliedDiscount = 0;
            appliedCode = '';
            if (voucherFeedback) {
                voucherFeedback.textContent = '';
                delete voucherFeedback.dataset.state;
            }
            document.querySelectorAll('.checkout-voucher-chip').forEach((chip) => chip.classList.remove('is-selected'));
            updateTotals();
        }
        if (confirmPaymentInput?.value === '1') return;
        const selectedPayment = document.querySelector('input[name="ma_phuong_thuc_thanh_toan"]:checked');
        const method = paymentMethods.find((item) => String(item.ma_phuong_thuc_thanh_toan) === String(selectedPayment?.value));
        const methodName = String(method?.ten_phuong_thuc_thanh_toan || '');
        if (!/VietQR|VNPAY/i.test(methodName)) return;
        event.preventDefault();
        const reference = 'OW1-' + String(Math.floor(100000 + Math.random() * 900000));
        if (paymentReferenceInput) paymentReferenceInput.value = reference;
        const fee = Number(document.querySelector('input[name="ma_phuong_thuc_van_chuyen"]:checked')?.dataset.fee || 0);
        const amount = Math.round(Math.max(0, subtotal - appliedDiscount) + fee);
        const qrParams = new URLSearchParams({ amount: String(amount), addInfo: reference, accountName: 'CONG TY THOI TRANG TORANO' });
        const qrImage = document.getElementById('checkout-qr-image');
        if (qrImage) qrImage.src = 'https://img.vietqr.io/image/MB-0384385537-compact2.png?' + qrParams.toString();
        document.getElementById('checkout-qr-amount').textContent = money(amount);
        document.getElementById('checkout-qr-reference').textContent = reference;
        if (qrModal) { qrModal.hidden = false; document.getElementById('checkout-qr-confirm')?.focus(); }
    });
    document.getElementById('checkout-qr-close')?.addEventListener('click', () => { if (qrModal) qrModal.hidden = true; });
    document.getElementById('checkout-qr-confirm')?.addEventListener('click', () => {
        if (confirmPaymentInput) confirmPaymentInput.value = '1';
        if (qrModal) qrModal.hidden = true;
        form?.requestSubmit();
    });
    const applyVoucher = (code) => {
        const normalized = (code || '').trim().toUpperCase();
        if (!normalized) {
            appliedDiscount = 0; appliedCode = '';
            if (voucherFeedback) { voucherFeedback.textContent = 'Nhập mã ưu đãi hoặc chọn một mã bên dưới.'; voucherFeedback.dataset.state = 'error'; }
            updateTotals(); return;
        }
        const voucher = vouchers.find((item) => String(item.ma_code || '').toUpperCase() === normalized);
        if (!voucher) {
            appliedDiscount = 0; appliedCode = '';
            if (voucherFeedback) { voucherFeedback.textContent = 'Mã ưu đãi không hợp lệ hoặc đã hết hạn.'; voucherFeedback.dataset.state = 'error'; }
            updateTotals(); return;
        }
        if (subtotal < Number(voucher.don_hang_toi_thieu || 0)) {
            appliedDiscount = 0; appliedCode = '';
            if (voucherFeedback) { voucherFeedback.textContent = 'Đơn hàng chưa đạt giá trị tối thiểu ' + money(Number(voucher.don_hang_toi_thieu)) + '.'; voucherFeedback.dataset.state = 'error'; }
            updateTotals(); return;
        }
        const value = Number(voucher.gia_tri_giam || 0);
        appliedDiscount = Math.min(subtotal, voucher.loai_hinh_giam_gia === 'PHAN_TRAM' ? Math.round(subtotal * value / 100) : value);
        appliedCode = normalized;
        if (voucherInput) voucherInput.value = normalized;
        if (voucherFeedback) { voucherFeedback.textContent = 'Đã áp dụng mã ' + normalized + ' — giảm ' + money(appliedDiscount) + '.'; voucherFeedback.dataset.state = 'success'; }
        document.querySelectorAll('.checkout-voucher-chip').forEach((chip) => chip.classList.toggle('is-selected', chip.dataset.voucherCode === normalized));
        updateTotals();
    };
    document.querySelectorAll('input[name="ma_phuong_thuc_van_chuyen"]').forEach((input) => input.addEventListener('change', updateTotals));
    document.getElementById('checkout-voucher-apply')?.addEventListener('click', () => applyVoucher(voucherInput?.value || ''));
    voucherInput?.addEventListener('keydown', (event) => { if (event.key === 'Enter') { event.preventDefault(); applyVoucher(voucherInput.value); } });
    document.querySelectorAll('.checkout-voucher-chip').forEach((chip) => chip.addEventListener('click', () => applyVoucher(chip.dataset.voucherCode || '')));
    if (voucherInput && !voucherInput.value) {
  try {
    const savedVoucher = (localStorage.getItem('torano_saved_voucher') || '').trim().toUpperCase();
    if (savedVoucher !== '') voucherInput.value = savedVoucher;
  } catch (_) {}
}
if (voucherInput?.value) applyVoucher(voucherInput.value);
    updateTotals();

    addressOpenBtn?.addEventListener('click', () => openAddressModal());
    addressModalClose?.addEventListener('click', closeAddressModal);
    addressCancelBtn?.addEventListener('click', closeAddressModal);
    openNewAddressBtn?.addEventListener('click', () => showModalView('new'));
    addressBackBtn?.addEventListener('click', () => showModalView('list'));
    addressModal?.addEventListener('click', (event) => {
        if (event.target === addressModal) closeAddressModal();
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && addressModal && !addressModal.hidden) {
            closeAddressModal();
        }
    });

    addressConfirmBtn?.addEventListener('click', () => {
        const selected = addressModalList?.querySelector('input[name="modal_address_choice"]:checked');
        if (!selected) {
            showModalView('new');
            return;
        }
        const choiceLabel = selected.closest('.checkout-address-choice');
        const addrText = choiceLabel?.querySelector('.checkout-choice-copy strong')?.textContent?.trim() || '';
        const isLatest = Boolean(choiceLabel?.querySelector('.checkout-address-badge'));
        if (addrText) {
            applySelectedAddress(selected.value, addrText, isLatest);
        }
        closeAddressModal();
    });

    saveAddressBtn?.addEventListener('click', async () => {
        const rawAddress = (modalNewAddressInput?.value || '').trim();
        if (!rawAddress || rawAddress.length > 500) {
            setFeedback(modalAddressFeedback, 'Vui lòng nhập địa chỉ giao hàng (tối đa 500 ký tự).', 'error');
            modalNewAddressInput?.focus();
            return;
        }

        const csrfValue = form?.querySelector('input[name="_csrf"]')?.value || '';
        const actionUrl = form?.getAttribute('action') || window.location.pathname;
        const originalText = saveAddressBtn.textContent;
        saveAddressBtn.disabled = true;
        saveAddressBtn.textContent = 'Đang lưu...';
        setFeedback(modalAddressFeedback, '', '');

        try {
            const body = new URLSearchParams({
                _csrf: csrfValue,
                action: 'save_address',
                dia_chi: rawAddress,
            });
            const response = await fetch(actionUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: body.toString(),
            });
            const data = await response.json();
            if (!response.ok || !data.ok || !data.address) {
                setFeedback(modalAddressFeedback, data?.error || 'Không thể lưu địa chỉ mới.', 'error');
                return;
            }

            const savedId = String(data.address.ma_dia_chi);
            const savedText = String(data.address.dia_chi_cu_the);
            let isLatest = true;

            if (addressModalList) {
                const existingRadio = Array.from(addressModalList.querySelectorAll('input[name="modal_address_choice"]'))
                    .find((input) => input.value === savedId);
                if (existingRadio) {
                    existingRadio.checked = true;
                    isLatest = Boolean(existingRadio.closest('.checkout-address-choice')?.querySelector('.checkout-address-badge'));
                } else {
                    addressModalList.querySelectorAll('.checkout-address-badge').forEach((el) => el.remove());
                    const firstSmall = addressModalList.querySelector('.checkout-address-choice .checkout-choice-copy small');
                    if (firstSmall) firstSmall.textContent = 'Địa chỉ đã lưu';
                    const newLabel = createSavedAddressOption(savedId, savedText);
                    addressModalList.insertBefore(newLabel, addressModalList.firstChild);
                    isLatest = true;
                }
            }

            applySelectedAddress(savedId, savedText, isLatest);
            if (modalNewAddressInput) modalNewAddressInput.value = '';
            closeAddressModal();
            setFeedback(addressFeedback, data.message || 'Đã lưu địa chỉ mới.', 'success');
        } catch (error) {
            setFeedback(modalAddressFeedback, 'Không thể kết nối máy chủ để lưu địa chỉ.', 'error');
        } finally {
            saveAddressBtn.disabled = false;
            saveAddressBtn.textContent = originalText;
        }
    });
})();
</script>
<script src="<?= $e($appBase) ?>/assets/home.js?v=20261209-merge" defer></script>
</body>
</html>
