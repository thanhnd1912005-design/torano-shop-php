<?php

declare(strict_types=1);

$e = static fn ($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$money = static fn ($v): string => $v === null ? '—' : number_format((float) $v, 0, ',', '.') . ' ₫';
$toInputDateTime = static function (?string $dt): string {
    if ($dt === null || trim($dt) === '') {
        return '';
    }
    $ts = strtotime($dt);
    return $ts !== false ? date('Y-m-d\TH:i', $ts) : '';
};

$base = $appBase ?? '';
$activeAdminPage = 'promotions';
$isEdit = is_array($campaign);
$topbarBreadcrumb = 'HỆ THỐNG QUẢN TRỊ <b>/</b> <a href="' . $e($base) . '/admin/khuyen-mai">QUẢN LÝ KHUYẾN MÃI</a> <b>/</b> ' . ($isEdit ? 'CHỈNH SỬA' : 'TẠO MỚI');

$hasOld = isset($campaignOld) && is_array($campaignOld) && $campaignOld !== [];
$campaignName = $hasOld ? (string) ($campaignOld['ten_khuyen_mai'] ?? '') : (string) ($campaign['ten_khuyen_mai'] ?? '');
$startInputVal = $hasOld ? (string) ($campaignOld['ngay_bat_dau'] ?? '') : $toInputDateTime($campaign['ngay_bat_dau'] ?? null);
$endInputVal = $hasOld ? (string) ($campaignOld['ngay_ket_thuc'] ?? '') : $toInputDateTime($campaign['ngay_ket_thuc'] ?? null);

$selectedSalesByProduct = [];
if ($hasOld) {
    $oldProductIds = (array) ($campaignOld['product_ids'] ?? []);
    $oldSales = (array) ($campaignOld['product_sales'] ?? []);
    foreach ($oldProductIds as $rawPid) {
        $pid = (int) $rawPid;
        if ($pid > 0) {
            $selectedSalesByProduct[$pid] = trim((string) ($oldSales[$pid] ?? '15'));
        }
    }
} elseif ($isEdit && !empty($campaign['items'])) {
    foreach ($campaign['items'] as $item) {
        $selectedSalesByProduct[(int) $item['ma_san_pham']] = rtrim(rtrim((string) $item['sale'], '0'), '.');
    }
}
$visibleSelectedCount = 0;
foreach ($allProducts as $product) {
    if (array_key_exists((int) $product['ma_san_pham'], $selectedSalesByProduct)) {
        $visibleSelectedCount++;
    }
}
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= $isEdit ? 'Sửa' : 'Tạo' ?> chương trình khuyến mãi | TORANO</title>
    <link rel="stylesheet" href="<?= $e($base) ?>/assets/auth.css?v=20261204">
    <link rel="stylesheet" href="<?= $e($base) ?>/assets/admin-products.css?v=20261204">
    <style>
        .promo-picker-bar{display:flex;flex-wrap:wrap;gap:10px;align-items:center;justify-content:space-between;margin-bottom:14px}
        .promo-picker-bar input[type="search"]{flex:1;min-width:220px;height:38px;padding:0 12px;border:1px solid #d9d6cf;border-radius:8px;font-size:13px}
        .promo-bulk{display:flex;align-items:center;gap:8px;font-size:12px;font-weight:600;color:#444}
        .promo-bulk input{width:76px;height:36px;padding:0 10px;border:1px solid #d9d6cf;border-radius:8px;font-size:13px}
        .promo-product-list{max-height:430px;overflow:auto;border:1px solid #e6e3dd;border-radius:10px;background:#fff}
        .promo-product-row{display:grid;grid-template-columns:32px 1fr 140px 110px;align-items:center;gap:12px;padding:10px 14px;border-bottom:1px solid #f0ede7;font-size:13px}
        .promo-product-row:last-child{border-bottom:0}
        .promo-product-row.is-checked{background:#fdfaf3}
        .promo-product-row small{display:block;color:#777;font-size:11px;margin-top:2px}
        .promo-sale-input{width:100%;height:34px;padding:0 10px;border:1px solid #d9d6cf;border-radius:7px;font-size:13px;font-weight:700;text-align:right}
        .promo-sale-input:disabled{background:#f5f4f1;color:#999}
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
                    <h1><?= $isEdit ? 'Chỉnh sửa chương trình khuyến mãi' : 'Tạo chương trình khuyến mãi' ?></h1>
                </div>
                <div class="ap-title-actions">
                    <a class="ap-button ap-button-gold-outline" href="<?= $e($base) ?>/admin/khuyen-mai">← QUAY LẠI DANH SÁCH</a>
                </div>
            </div>

            <?php if (!empty($formError)): ?><div class="ap-alert error"><?= $e($formError) ?></div><?php endif; ?>

            <form class="ap-form" method="post" action="<?= $e($base) ?>/admin/khuyen-mai/<?= $isEdit ? (int) $campaign['ma_khuyen_mai'] . '/' : '' ?>luu">
                <?= \Torano\Auth\Auth::csrfField() ?>

                <div class="ap-form-shell">
                    <section class="ap-panel ap-form-panel" style="margin-bottom:20px">
                        <div class="ap-panel-head">
                            <h2>THÔNG TIN CHƯƠNG TRÌNH</h2>
                            <?php if ($isEdit): ?><span class="ap-id">Mã #<?= (int) $campaign['ma_khuyen_mai'] ?></span><?php endif; ?>
                        </div>
                        <div class="ap-fields">
                            <label class="wide">
                                <span>TÊN CHƯƠNG TRÌNH KHUYẾN MÃI <em>*</em></span>
                                <input name="ten_khuyen_mai" maxlength="255" required value="<?= $e($campaignName) ?>" placeholder="Ví dụ: SIÊU SALE MÙA HÈ - GIẢM 20% TOÀN BỘ POLO">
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
                    </section>

                    <section class="ap-panel ap-form-panel">
                        <div class="ap-panel-head">
                            <h2>SẢN PHẨM ÁP DỤNG (<span id="selected-count"><?= $visibleSelectedCount ?></span> đã chọn)</h2>
                        </div>
                        <p style="margin:0 0 12px;font-size:12px;color:#666">Giá bán hiển thị trên web, giỏ hàng và khi thanh toán sẽ được giảm trực tiếp theo % từ <strong>giá gốc</strong> khi chương trình đang diễn ra.</p>
                        <div class="promo-picker-bar">
                            <input type="search" id="promo-product-search" placeholder="Lọc nhanh theo tên sản phẩm hoặc danh mục...">
                            <div class="promo-bulk">
                                <span>Áp dụng nhanh % giảm:</span>
                                <input type="number" id="bulk-sale-value" min="0.01" max="99.99" step="0.01" value="15">
                                <button type="button" class="ap-button" id="apply-bulk-sale">Áp dụng cho SP đã chọn</button>
                            </div>
                        </div>
                        <div class="promo-product-list" id="promo-product-list">
                            <?php foreach ($allProducts as $product):
                                $pid = (int) $product['ma_san_pham'];
                                $checked = array_key_exists($pid, $selectedSalesByProduct);
                                $saleVal = $checked ? $selectedSalesByProduct[$pid] : '15';
                                $isInactiveProduct = ($product['tinh_trang'] ?? 'DANG_BAN') === 'NGUNG_KINH_DOANH';
                            ?>
                                <div class="promo-product-row<?= $checked ? ' is-checked' : '' ?>" data-search="<?= $e(mb_strtolower($product['ten_san_pham'] . ' ' . ($product['ten_danh_muc'] ?? '') . ' #' . $pid, 'UTF-8')) ?>">
                                    <input type="checkbox" class="promo-check" name="product_ids[]" value="<?= $pid ?>"<?= $checked ? ' checked' : '' ?>>
                                    <div>
                                        <strong>#<?= $pid ?> · <?= $e($product['ten_san_pham']) ?><?php if ($isInactiveProduct): ?><span class="ap-status inactive" style="margin-left:6px;padding:2px 7px;font-size:10px">Ngừng bán</span><?php endif; ?></strong>
                                        <small><?= $e($product['ten_danh_muc'] ?? 'Chưa phân loại') ?> · Giá gốc từ <?= $e($money($product['min_price'])) ?><?= $isInactiveProduct ? ' · Cần bỏ chọn trước khi lưu' : '' ?></small>
                                    </div>
                                    <div style="text-align:right;font-size:12px;color:#666">Mức giảm (%):</div>
                                    <input type="number" class="promo-sale-input" name="product_sales[<?= $pid ?>]" min="0.01" max="99.99" step="0.01" value="<?= $e($saleVal) ?>"<?= $checked ? '' : ' disabled' ?>>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="promo-form-actions">
                            <a class="ap-button" href="<?= $e($base) ?>/admin/khuyen-mai">Hủy</a>
                            <button class="ap-button ap-button-gold" type="submit"><?= $isEdit ? 'Lưu thay đổi' : 'Tạo chương trình' ?></button>
                        </div>
                    </section>
                </div>
            </form>
        </section>
    </main>
    <script>
    (() => {
        const list = document.getElementById('promo-product-list');
        const search = document.getElementById('promo-product-search');
        const countEl = document.getElementById('selected-count');
        const bulkInput = document.getElementById('bulk-sale-value');
        const bulkBtn = document.getElementById('apply-bulk-sale');

        const updateCount = () => {
            countEl.textContent = String(list.querySelectorAll('.promo-check:checked').length);
        };

        list.addEventListener('change', (e) => {
            if (!e.target.classList.contains('promo-check')) return;
            const row = e.target.closest('.promo-product-row');
            const input = row.querySelector('.promo-sale-input');
            input.disabled = !e.target.checked;
            row.classList.toggle('is-checked', e.target.checked);
            updateCount();
        });

        search.addEventListener('input', () => {
            const q = search.value.trim().toLowerCase();
            list.querySelectorAll('.promo-product-row').forEach((row) => {
                row.style.display = q === '' || row.dataset.search.includes(q) ? '' : 'none';
            });
        });

        bulkBtn.addEventListener('click', () => {
            const val = Number(bulkInput.value);
            if (!(val > 0 && val < 100)) return;
            list.querySelectorAll('.promo-product-row.is-checked .promo-sale-input').forEach((input) => {
                input.value = String(val);
            });
        });

        updateCount();
    })();
    </script>
</body>
</html>
