<?php

declare(strict_types=1);

$e = static fn ($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$toInputDateTime = static function (?string $dt): string {
    if ($dt === null || trim($dt) === '') {
        return '';
    }
    $ts = strtotime($dt);
    return $ts !== false ? date('Y-m-d\TH:i', $ts) : '';
};

$base = $appBase ?? '';
$activeAdminPage = 'promotions';
$isEdit = is_array($voucher);
$topbarBreadcrumb = 'HỆ THỐNG QUẢN TRỊ <b>/</b> <a href="' . $e($base) . '/admin/khuyen-mai?tab=vouchers">MÃ GIẢM GIÁ</a> <b>/</b> ' . ($isEdit ? 'CHỈNH SỬA' : 'TẠO MỚI');
$hasOld = isset($voucherOld) && is_array($voucherOld) && $voucherOld !== [];
$type = $hasOld ? (string) ($voucherOld['loai_hinh_giam_gia'] ?? 'GIA_TRI') : (string) ($voucher['loai_hinh_giam_gia'] ?? 'GIA_TRI');
if (!in_array($type, ['GIA_TRI', 'PHAN_TRAM'], true)) {
    $type = 'GIA_TRI';
}
$codeVal = $hasOld ? (string) ($voucherOld['ma_code'] ?? '') : (string) ($voucher['ma_code'] ?? '');
$valueVal = $hasOld
    ? (string) ($voucherOld['gia_tri_giam'] ?? '')
    : (isset($voucher['gia_tri_giam']) ? rtrim(rtrim((string) $voucher['gia_tri_giam'], '0'), '.') : '');
$quantityVal = $hasOld ? (string) ($voucherOld['so_luong'] ?? '100') : (string) ($voucher['so_luong'] ?? 100);
$minOrderVal = $hasOld
    ? (string) ($voucherOld['don_hang_toi_thieu'] ?? '0')
    : (isset($voucher['don_hang_toi_thieu']) ? rtrim(rtrim((string) $voucher['don_hang_toi_thieu'], '0'), '.') : '0');
$startInputVal = $hasOld ? (string) ($voucherOld['ngay_bat_dau'] ?? '') : $toInputDateTime($voucher['ngay_bat_dau'] ?? null);
$endInputVal = $hasOld ? (string) ($voucherOld['ngay_ket_thuc'] ?? '') : $toInputDateTime($voucher['ngay_ket_thuc'] ?? null);
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= $isEdit ? 'Sửa' : 'Tạo' ?> mã giảm giá | TORANO</title>
    <link rel="stylesheet" href="<?= $e($base) ?>/assets/auth.css?v=20261204">
    <link rel="stylesheet" href="<?= $e($base) ?>/assets/admin-products.css?v=20261204">
    <style>
        .promo-form-actions{display:flex;justify-content:flex-end;gap:10px;margin-top:20px}
    </style>
</head>
<body class="ap-body">
    <?php require dirname(__DIR__) . '/partials/sidebar.php'; ?>
    <main class="ap-main">
        <?php require dirname(__DIR__) . '/partials/topbar.php'; ?>

        <section class="ap-content">
            <div class="ap-title-row">
                <div>
                    <h1><?= $isEdit ? 'Chỉnh sửa mã giảm giá' : 'Tạo mã giảm giá mới' ?></h1>
                </div>
                <div class="ap-title-actions">
                    <a class="ap-button ap-button-gold-outline" href="<?= $e($base) ?>/admin/khuyen-mai?tab=vouchers">← QUAY LẠI DANH SÁCH</a>
                </div>
            </div>

            <?php if (!empty($formError)): ?><div class="ap-alert error"><?= $e($formError) ?></div><?php endif; ?>

            <form class="ap-form" method="post" action="<?= $e($base) ?>/admin/khuyen-mai/voucher/<?= $isEdit ? (int) $voucher['ma_giam_gia'] . '/' : '' ?>luu">
                <?= \Torano\Auth\Auth::csrfField() ?>

                <div class="ap-form-shell">
                    <section class="ap-panel ap-form-panel">
                        <div class="ap-panel-head">
                            <h2>THÔNG TIN MÃ GIẢM GIÁ (VOUCHER)</h2>
                            <?php if ($isEdit): ?><span class="ap-id">Mã #<?= (int) $voucher['ma_giam_gia'] ?></span><?php endif; ?>
                        </div>
                        <div class="ap-fields">
                            <label>
                                <span>MÃ CODE <em>*</em></span>
                                <input name="ma_code" maxlength="50" required style="text-transform:uppercase" value="<?= $e($codeVal) ?>" placeholder="VD: TORANO50K">
                            </label>
                            <label>
                                <span>LOẠI HÌNH GIẢM GIÁ <em>*</em></span>
                                <select name="loai_hinh_giam_gia" id="voucher-type-select" required>
                                    <option value="GIA_TRI"<?= $type === 'GIA_TRI' ? ' selected' : '' ?>>Giảm theo số tiền (₫)</option>
                                    <option value="PHAN_TRAM"<?= $type === 'PHAN_TRAM' ? ' selected' : '' ?>>Giảm theo phần trăm (%)</option>
                                </select>
                            </label>
                            <label>
                                <span id="voucher-value-label">GIÁ TRỊ GIẢM (<?= $type === 'PHAN_TRAM' ? '%' : '₫' ?>) <em>*</em></span>
                                <input id="voucher-value-input" type="number" name="gia_tri_giam" min="<?= $type === 'PHAN_TRAM' ? '0.01' : '1' ?>" max="<?= $type === 'PHAN_TRAM' ? '99.99' : '999999999999' ?>" step="<?= $type === 'PHAN_TRAM' ? '0.01' : 'any' ?>" required value="<?= $e($valueVal) ?>" placeholder="<?= $type === 'PHAN_TRAM' ? 'VD: 10, 20 (lớn hơn 0 và nhỏ hơn 100%)' : 'VD: 50000' ?>">
                            </label>
                            <label>
                                <span>SỐ LƯỢNG CÒN LẠI <em>*</em></span>
                                <input type="number" name="so_luong" min="0" max="2147483647" step="1" required value="<?= $e($quantityVal) ?>">
                            </label>
                            <label>
                                <span>ĐƠN HÀNG TỐI THIỂU (₫)</span>
                                <input type="number" name="don_hang_toi_thieu" min="0" max="999999999999" step="any" value="<?= $e($minOrderVal) ?>">
                            </label>
                            <label>
                                <span>NGÀY BẮT ĐẦU</span>
                                <input type="datetime-local" name="ngay_bat_dau" value="<?= $e($startInputVal) ?>">
                            </label>
                            <label>
                                <span>NGÀY KẾT THÚC</span>
                                <input type="datetime-local" name="ngay_ket_thuc" value="<?= $e($endInputVal) ?>">
                            </label>
                        </div>

                        <div class="promo-form-actions">
                            <a class="ap-button" href="<?= $e($base) ?>/admin/khuyen-mai?tab=vouchers">Hủy</a>
                            <button class="ap-button ap-button-gold" type="submit"><?= $isEdit ? 'Lưu thay đổi' : 'Tạo mã giảm giá' ?></button>
                        </div>
                    </section>
                </div>
            </form>
        </section>
    </main>
    <script>
    (() => {
        const typeSelect = document.getElementById('voucher-type-select');
        const valueLabel = document.getElementById('voucher-value-label');
        const valueInput = document.getElementById('voucher-value-input');
        if (!typeSelect || !valueLabel || !valueInput) return;

        const syncTypeConstraints = () => {
            const isPercent = typeSelect.value === 'PHAN_TRAM';
            valueLabel.innerHTML = (isPercent ? 'GIÁ TRỊ GIẢM (%)' : 'GIÁ TRỊ GIẢM (₫)') + ' <em>*</em>';
            valueInput.min = isPercent ? '0.01' : '1';
            valueInput.max = isPercent ? '99.99' : '999999999999';
            valueInput.step = isPercent ? '0.01' : 'any';
            valueInput.placeholder = isPercent ? 'VD: 10, 20 (lớn hơn 0 và nhỏ hơn 100%)' : 'VD: 50000';
        };

        typeSelect.addEventListener('change', syncTypeConstraints);
        syncTypeConstraints();
    })();
    </script>
</body>
</html>
