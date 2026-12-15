<?php

declare(strict_types=1);

$e = static fn ($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$base = $appBase ?? '';
$activeAdminPage = 'products';
$topbarBreadcrumb = 'HỆ THỐNG QUẢN TRỊ <b>/</b> <a href="' . $e($base) . '/admin/san-pham">QUẢN LÝ SẢN PHẨM</a>';
$isEdit = is_array($product);
$productOld = is_array($productOld ?? null) ? $productOld : [];
$formValues = array_replace(is_array($product) ? $product : [], $productOld);
$variantMap = [];
if ($isEdit) {
    foreach ($product['variants'] as $variant) {
        $variantMap[(int) $variant['ma_mau'] . ':' . (int) $variant['ma_kich_thuoc']] = $variant;
    }
}
if (isset($productOld['variants']) && is_array($productOld['variants'])) {
    $variantMap = [];
    foreach ($productOld['variants'] as $variant) {
        if (!is_array($variant) || empty($variant['color_id']) || empty($variant['size_id'])) continue;
        $variantMap[(int) $variant['color_id'] . ':' . (int) $variant['size_id']] = [
            'ma_mau' => (int) $variant['color_id'],
            'ma_kich_thuoc' => (int) $variant['size_id'],
            'so_luong_ton' => $variant['stock'] ?? 0,
            'don_gia' => $variant['price'] ?? 0,
            'tinh_trang' => !empty($variant['active']) ? 'DANG_BAN' : 'NGUNG_KINH_DOANH',
        ];
    }
}
$selectedColorIds = isset($productOld['selected_color_ids']) && is_array($productOld['selected_color_ids'])
    ? array_values(array_filter(array_map('intval', $productOld['selected_color_ids'])))
    : [];
$selectedSizeIds = isset($productOld['selected_size_ids']) && is_array($productOld['selected_size_ids'])
    ? array_values(array_filter(array_map('intval', $productOld['selected_size_ids'])))
    : [];
$imageList = $isEdit ? array_values(array_filter(array_column($product['images'], 'duong_dan'))) : [];
$imageUrls = array_key_exists('image_urls', $productOld) ? (string) $productOld['image_urls'] : implode("\n", $imageList);
$imageError = (string) ($imageError ?? '');

$alphaSizes = 0;
$numericSizes = 0;
foreach ($catalogs['sizes'] as $s) {
    if (ctype_digit(trim((string) $s['name']))) {
        $numericSizes++;
    } else {
        $alphaSizes++;
    }
}
$totalSizes = count($catalogs['sizes']);
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= $isEdit ? 'Sửa' : 'Tạo' ?> sản phẩm | TORANO</title>
    <link rel="stylesheet" href="<?= $e($base) ?>/assets/auth.css?v=20261204">
    <link rel="stylesheet" href="<?= $e($base) ?>/assets/admin-products.css?v=20261210">
</head>
<body class="ap-body">
    <?php require dirname(__DIR__) . '/partials/sidebar.php'; ?>
    <main class="ap-main">
        <?php require dirname(__DIR__) . '/partials/topbar.php'; ?>

        <section class="ap-content">
            <div class="ap-title-row">
                <div>
                    <h1><?= $isEdit ? 'Chỉnh sửa sản phẩm' : 'Quản lý sản phẩm' ?></h1>
                </div>
                <div class="ap-title-actions">
                    <a class="ap-button ap-button-gold-outline" href="<?= $e($base) ?>/admin/san-pham"><?= $isEdit ? '← QUAY LẠI DANH SÁCH' : 'THU GỌN FORM TẠO MỚI' ?></a>
                    <button class="ap-button ap-button-upper" type="button" id="open-import-modal">NHẬP TỪ FILE</button>
                    <a class="ap-button ap-button-upper" href="<?= $e($base) ?>/admin/san-pham/<?= $isEdit ? (int) $product['ma_san_pham'] . '/sua' : 'them' ?>">LÀM MỚI</a>
                </div>
            </div>

            <?php if (!empty($formError) && empty($imageError)): ?><div class="ap-alert error"><?= $e($formError) ?></div><?php endif; ?>

            <form id="product-form" class="ap-form" method="post" action="<?= $e($base) ?>/admin/san-pham/<?= $isEdit ? (int) $product['ma_san_pham'] . '/' : '' ?>luu">
                <?= \Torano\Auth\Auth::csrfField() ?>

                <div class="ap-form-shell">
                    <div class="ap-form-grid">
                        <!-- Left Column: General Product Info -->
                        <section class="ap-panel ap-form-panel">
                            <div class="ap-panel-head">
                                <h2>THÔNG TIN SẢN PHẨM CHUNG</h2>
                                <?php if ($isEdit): ?><span class="ap-id">Mã #<?= (int) $product['ma_san_pham'] ?></span><?php endif; ?>
                            </div>
                            <div class="ap-fields">
                                <label class="wide">
                                    <span>TÊN SẢN PHẨM <em>*</em></span>
                                    <input name="ten_san_pham" maxlength="255" required value="<?= $e($formValues['ten_san_pham'] ?? '') ?>" placeholder="Ví dụ: Áo khoác phao nam">
                                </label>
                                <label>
                                    <span>DANH MỤC <em>*</em></span>
                                    <select name="ma_danh_muc" required>
                                        <option value="">Chọn danh mục</option>
                                        <?php foreach ($catalogs['categories'] as $category): ?>
                                            <option value="<?= (int) $category['id'] ?>"<?= isset($formValues['ma_danh_muc']) && (int) $formValues['ma_danh_muc'] === (int) $category['id'] ? ' selected' : '' ?>><?= $e($category['name']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </label>
                                <label>
                                    <span>THƯƠNG HIỆU</span>
                                    <input name="thuong_hieu" maxlength="255" value="<?= $e($formValues['thuong_hieu'] ?? 'TORANO') ?>">
                                </label>
                                <label class="wide">
                                    <span>TÌNH TRẠNG KINH DOANH</span>
                                    <select name="tinh_trang">
                                        <option value="DANG_BAN"<?= ($formValues['tinh_trang'] ?? 'DANG_BAN') !== 'NGUNG_KINH_DOANH' ? ' selected' : '' ?>>Đang bán</option>
                                        <option value="NGUNG_KINH_DOANH"<?= ($formValues['tinh_trang'] ?? '') === 'NGUNG_KINH_DOANH' ? ' selected' : '' ?>>Ngừng kinh doanh</option>
                                    </select>
                                </label>
                                <label class="wide">
                                    <span>MÔ TẢ SẢN PHẨM</span>
                                    <textarea name="mo_ta" rows="4" placeholder="Chất liệu, phom dáng, hướng dẫn bảo quản..."><?= $e($formValues['mo_ta'] ?? '') ?></textarea>
                                </label>
                                <div class="ap-field-block wide">
                                    <span class="ap-field-label">HÌNH ẢNH SẢN PHẨM</span>
                                    <div class="ap-image-preview-list" id="image-preview-list"></div>
                                    <div class="ap-image-add-row">
                                        <input type="text" inputmode="url" id="image-url-input" placeholder="Hoặc dán trực tiếp URL hình ảnh...">
                                        <button type="button" id="add-image-url" class="ap-button ap-button-soft">THÊM LINK</button>
                                    </div>
                                    <textarea name="image_urls" id="image-urls-field" class="ap-image-urls-raw" rows="2" placeholder="Danh sách URL ảnh: http/https...(mỗi dòng một URL)"><?= $e($imageUrls) ?></textarea>
                                </div>
                            </div>
                        </section>

                        <!-- Right Column: Variant Configurator -->
                        <section class="ap-panel ap-form-panel">
                            <div class="ap-panel-head">
                                <h2>CẤU HÌNH BIẾN THỂ SẢN PHẨM</h2>
                                <span class="ap-variant-badge" id="variant-count">ĐÃ CHỌN 0/0 TỔ HỢP</span>
                            </div>

                            <!-- Step 1: Colors -->
                            <div class="ap-step-box">
                                <div class="ap-step-head">
                                    <strong>BƯỚC 1: CHỌN MÀU SẮC</strong>
                                    <span class="ap-step-pill" id="color-count">Đã chọn 0 màu</span>
                                </div>
                                <label class="ap-step-search">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
                                    <input type="search" id="color-search" placeholder="Tìm kiếm màu sắc...">
                                </label>
                                <div class="ap-choice-list" id="color-list">
                                    <?php foreach ($catalogs['colors'] as $color): ?>
                                        <label class="ap-choice" data-color-name="<?= $e(mb_strtolower((string) $color['name'])) ?>">
                                            <input type="checkbox" class="variant-choice color-choice" value="<?= (int) $color['id'] ?>">
                                            <span><?= $e($color['name']) ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                                <p class="ap-selection-error" id="color-selection-error" hidden></p>
                            </div>

                            <!-- Step 2: Sizes -->
                            <div class="ap-step-box">
                                <div class="ap-step-head">
                                    <strong>BƯỚC 2: CHỌN KÍCH CỠ</strong>
                                    <span class="ap-step-pill" id="size-count">Đã chọn 0 kích cỡ</span>
                                </div>
                                <div class="ap-size-tabs" role="tablist">
                                    <button type="button" class="ap-size-tab active" data-size-filter="all">TẤT CẢ (<?= $totalSizes ?>)</button>
                                    <button type="button" class="ap-size-tab" data-size-filter="alpha">SIZE ÁO (<?= $alphaSizes ?>)</button>
                                    <button type="button" class="ap-size-tab" data-size-filter="numeric">SIZE QUẦN (<?= $numericSizes ?>)</button>
                                </div>
                                <div class="ap-choice-list" id="size-list">
                                    <?php foreach ($catalogs['sizes'] as $size):
                                        $isNumeric = ctype_digit(trim((string) $size['name']));
                                    ?>
                                        <label class="ap-choice" data-size-type="<?= $isNumeric ? 'numeric' : 'alpha' ?>">
                                            <input type="checkbox" class="variant-choice size-choice" value="<?= (int) $size['id'] ?>">
                                            <span><?= $e($size['name']) ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <!-- Step 3: Variant Table & Quick Fill -->
                            <div class="ap-step-box ap-step3-box" id="step3-box">
                                <div class="ap-step-head">
                                    <strong>BƯỚC 3: XÁC NHẬN BIẾN THỂ VÀ GIÁ BÁN (<span id="step3-count">0/0</span> BIẾN THỂ)</strong>
                                    <div class="ap-step3-actions">
                                        <button type="button" class="ap-mini-btn ap-mini-brown" id="select-all-variants">✓ BÁN TẤT CẢ (<span id="btn-all-count">0</span>)</button>
                                        <button type="button" class="ap-mini-btn" id="deselect-all-variants">× BỎ TẤT CẢ</button>
                                    </div>
                                </div>

                                <div class="ap-quickfill">
                                    <span>ĐIỀN NHANH CHO DÒNG ĐANG TÍCH:</span>
                                    <div class="ap-quickfill-controls">
                                        <input type="number" id="bulk-stock" min="0" step="1" placeholder="Số lượng tồn" value="50">
                                        <input type="number" id="bulk-price" min="0" step="1000" placeholder="Đơn giá (VNĐ)" value="350000">
                                        <button type="button" class="ap-button ap-button-gold" id="apply-bulk-variants">ÁP DỤNG ĐỒNG LOẠT</button>
                                    </div>
                                </div>

                                <div class="ap-variant-table-wrap">
                                    <table class="ap-table ap-variant-table">
                                        <thead>
                                            <tr>
                                                <th style="width:60px">BÁN?</th>
                                                <th>BIẾN THỂ (MÀU — SIZE)</th>
                                                <th style="width:140px">SỐ LƯỢNG TỒN</th>
                                                <th style="width:160px">ĐƠN GIÁ (VNĐ)</th>
                                            </tr>
                                        </thead>
                                        <tbody id="variant-rows"></tbody>
                                    </table>
                                </div>

                                <button class="ap-button ap-button-gold ap-submit-wide" type="submit" id="submit-variants-btn">LƯU SẢN PHẨM &amp; TẠO 0 BIẾN THỂ ĐÃ CHỌN</button>
                                <p class="ap-help">Tổ hợp cũ đã bỏ chọn được chuyển sang ngừng kinh doanh, không xóa khỏi dữ liệu đơn hàng.</p>
                            </div>
                        </section>
                    </div>
                </div>

                <div class="ap-form-actions">
                    <a class="ap-button ap-button-upper" href="<?= $e($base) ?>/admin/san-pham">HỦY</a>
                    <button class="ap-button ap-button-gold ap-button-upper" type="submit">LƯU SẢN PHẨM</button>
                </div>
            </form>
        </section>
    </main>
    <?php require __DIR__ . '/import-modal.php'; ?>
    <script type="application/json" id="variant-seed"><?= json_encode(['variants' => array_values($variantMap), 'colors' => $catalogs['colors'], 'sizes' => $catalogs['sizes'], 'selected_colors' => $selectedColorIds, 'selected_sizes' => $selectedSizeIds], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
    <script src="<?= $e($base) ?>/assets/admin-products.js?v=20261208-2" defer></script>
    <style>
        .ap-field-block.has-image-error textarea{border:1px solid #c9362b!important;box-shadow:0 0 0 2px #c9362b20}
        .ap-image-error{margin:0;color:#b42318;font-size:12px;font-weight:600;letter-spacing:0}
        .ap-selection-error{margin:8px 0 0;color:#b42318;font-size:12px;font-weight:600}
    </style>
    <script>
        (() => {
            const form = document.getElementById('product-form');
            const field = document.getElementById('image-urls-field');
            const block = field?.closest('.ap-field-block');
            const linkInput = document.getElementById('image-url-input');
            const colorChoices = [...document.querySelectorAll('.color-choice')];
            const sizeChoices = [...document.querySelectorAll('.size-choice')];
            const sizeList = document.getElementById('size-list');
            if (!form || !field || !block) return;
            const error = document.createElement('p');
            error.className = 'ap-image-error';
            error.id = 'image-urls-error';
            error.setAttribute('role', 'alert');
            error.hidden = true;
            field.insertAdjacentElement('afterend', error);
            const colorSelectionError = document.getElementById('color-selection-error');
            const sizeSelectionError = document.createElement('p');
            sizeSelectionError.className = 'ap-selection-error';
            sizeSelectionError.hidden = true;
            sizeList?.insertAdjacentElement('afterend', sizeSelectionError);
            const selectionError = sizeSelectionError;

            const validateImages = () => {
                const textUrls = field.value.split(/\r?\n/).map(value => value.trim()).filter(Boolean);
                const hiddenUrls = [...block.querySelectorAll('input[name^="images_by_color["]')].map(input => input.value.trim()).filter(Boolean);
                const urls = [...textUrls, ...hiddenUrls];
                let message = '';
                if (!urls.length) {
                    message = 'Vui lòng nhập ít nhất một link ảnh sản phẩm.';
                } else if (urls.some(value => {
                    try {
                        const url = new URL(value);
                        return !['http:', 'https:'].includes(url.protocol) || value.length > 500;
                    } catch (_) { return true; }
                })) {
                    message = 'Link ảnh phải đúng định dạng http:// hoặc https:// và không quá 500 ký tự.';
                }

                block.classList.toggle('has-image-error', message !== '');
                field.setAttribute('aria-invalid', message ? 'true' : 'false');
                error.textContent = message;
                error.hidden = message === '';
                return message === '';
            };

            form.addEventListener('submit', event => {
                const selectedColors = colorChoices.filter(input => input.checked).map(input => input.value);
                const selectedSizes = sizeChoices.filter(input => input.checked).map(input => input.value);
                if (!selectedColors.length) {
                    colorSelectionError.textContent = 'Vui lòng chọn ít nhất một màu sắc.';
                    colorSelectionError.hidden = false;
                    event.preventDefault();
                    document.getElementById('color-list')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    return;
                }
                if (!selectedColors.length || !selectedSizes.length) {
                    selectionError.textContent = !selectedColors.length
                        ? 'Vui lòng chọn ít nhất một màu sắc.'
                        : 'Vui lòng chọn ít nhất một kích cỡ.';
                    selectionError.hidden = false;
                    event.preventDefault();
                    (selectedColors.length ? sizeList : document.getElementById('color-list'))?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    return;
                }
                selectionError.hidden = true;
                form.querySelectorAll('.preserved-variant-choice').forEach(input => input.remove());
                [...selectedColors.map(value => ['selected_color_ids[]', value]), ...selectedSizes.map(value => ['selected_size_ids[]', value])].forEach(([name, value]) => {
                    const hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = name;
                    hidden.value = value;
                    hidden.className = 'preserved-variant-choice';
                    form.append(hidden);
                });

                const pendingUrl = linkInput?.value.trim() || '';
                if (pendingUrl) {
                    const currentUrls = field.value.split(/\r?\n/).map(value => value.trim()).filter(Boolean);
                    if (!currentUrls.includes(pendingUrl)) currentUrls.push(pendingUrl);
                    field.value = currentUrls.join('\n');
                    if (linkInput) linkInput.value = '';
                }
                if (validateImages()) return;
                event.preventDefault();
                field.focus();
                block.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });

            field.addEventListener('input', () => {
                if (block.classList.contains('has-image-error')) validateImages();
            });
            [...colorChoices, ...sizeChoices].forEach(input => input.addEventListener('change', () => {
                if (colorChoices.some(choice => choice.checked) && sizeChoices.some(choice => choice.checked)) {
                    selectionError.hidden = true;
                }
            }));
            colorChoices.forEach(input => input.addEventListener('change', () => {
                if (colorChoices.some(choice => choice.checked)) colorSelectionError.hidden = true;
            }));

            const serverMessage = <?= json_encode($imageError ?? '', JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>;
            if (serverMessage) {
                error.textContent = serverMessage;
                error.hidden = false;
                block.classList.add('has-image-error');
                field.setAttribute('aria-invalid', 'true');
            }
        })();
    </script>
</body>
</html>
