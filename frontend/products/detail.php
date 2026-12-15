<?php

declare(strict_types=1);

use Torano\Auth\Auth;
use Torano\Cart\Cart;

$e = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
$money = static function ($amount): string {
    return $amount === null ? 'Liên hệ' : number_format((float) $amount, 0, ',', '.') . '₫';
};
$resolveImage = static function (string $path) use ($appBase): string {
    $path = trim($path);
    if ($path === '') {
        return '';
    }
    if (!preg_match('~^(https?:)?//~i', $path) && $path[0] !== '/') {
        return $appBase . '/' . ltrim($path, '/');
    }

    return $path;
};

$homeUrl = $appBase . '/';
$pageTitle = $product !== null
    ? $product['ten_san_pham'] . ' | TORANO'
    : 'Không tìm thấy sản phẩm | TORANO';
$salePercent = $product !== null ? (float) ($product['sale'] ?? 0) : 0.0;
$isDiscontinued = $product !== null && ($product['tinh_trang'] ?? 'DANG_BAN') === 'NGUNG_KINH_DOANH';
$saleText = $salePercent > 0
    ? rtrim(rtrim(number_format($salePercent, 2, '.', ''), '0'), '.')
    : '';
$images = $product !== null ? $product['images'] : [];
$colors = $product !== null ? $product['colors'] : [];
$sizes = $product !== null ? $product['sizes'] : [];
$variants = $product !== null ? $product['variants'] : [];

$defaultVariant = null;
foreach ($variants as $variant) {
    if ($variant['stock'] > 0) {
        $defaultVariant = $variant;
        break;
    }
}
if ($defaultVariant === null && !empty($variants)) {
    $defaultVariant = $variants[0];
}
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#17181c">
    <title><?= $e($pageTitle) ?></title>
    <link rel="stylesheet" href="<?= $e($appBase) ?>/assets/home.css?v=20261209-merge">
    <link rel="stylesheet" href="<?= $e($appBase) ?>/assets/auth.css?v=20261208-menu">
    <link rel="stylesheet" href="<?= $e($appBase) ?>/assets/product-detail.css?v=20261208-7">
</head>
<body>
    <?php require dirname(__DIR__) . '/partials/header.php'; ?>

    <main class="pdp-page">
        <?php if (!empty($cartNotice)): ?><div class="cart-alert" role="status"><?= $e($cartNotice) ?></div><?php endif; ?>
        <?php if (!empty($databaseError)): ?>
            <section class="pdp-empty">
                <h1>Không thể tải thông tin sản phẩm</h1>
                <p>Hệ thống tạm thời chưa kết nối được cơ sở dữ liệu. Vui lòng thử lại sau.</p>
                <a class="pdp-btn pdp-btn-primary" href="<?= $e($homeUrl) ?>">Quay về trang chủ</a>
            </section>
        <?php elseif ($product === null): ?>
            <section class="pdp-empty">
                <span class="pdp-eyebrow">404 · KHÔNG TÌM THẤY</span>
                <h1>Sản phẩm không tồn tại hoặc đã ngừng kinh doanh</h1>
                <p>Đường dẫn sản phẩm bạn truy cập không còn khả dụng. Hãy khám phá thêm các thiết kế khác của Torano.</p>
                <a class="pdp-btn pdp-btn-primary" href="<?= $e($homeUrl) ?>">Quay về trang chủ</a>
            </section>
        <?php else: ?>
            <nav class="pdp-breadcrumb" aria-label="Điều hướng">
                <a href="<?= $e($homeUrl) ?>">Trang chủ</a>
                <span>/</span>
                <a href="<?= $e($homeUrl) ?>#catalog"><?= $e($product['ten_danh_muc']) ?></a>
                <span>/</span>
                <span aria-current="page"><?= $e($product['ten_san_pham']) ?></span>
            </nav>

            <section class="pdp-layout<?= $isDiscontinued ? ' is-discontinued' : '' ?>" data-product-name="<?= $e($product['ten_san_pham']) ?>" data-discontinued="<?= $isDiscontinued ? '1' : '0' ?>">
                <div class="pdp-gallery">
                    <div class="pdp-main-stage">
                        <?php $firstImg = !empty($images) ? $resolveImage((string) $images[0]['duong_dan']) : ''; ?>
                        <?php if ($firstImg !== ''): ?>
                            <img id="pdp-main-image" src="<?= $e($firstImg) ?>" alt="<?= $e($product['ten_san_pham']) ?>">
                        <?php else: ?>
                            <div class="pdp-image-fallback">TORANO</div>
                        <?php endif; ?>

                        <div class="pdp-soldout-overlay" id="pdp-soldout-overlay"<?= ($defaultVariant !== null && $defaultVariant['stock'] > 0) ? ' hidden' : '' ?>>HẾT HÀNG</div>

                        <?php if ($saleText !== ''): ?>
                            <span class="pdp-sale-tag">−<?= $e($saleText) ?>%</span>
                        <?php endif; ?>

                        <?php if ($isDiscontinued): ?><span class="pdp-discontinued-ribbon">NGỪNG BÁN</span><?php endif; ?>
                        <?php if (count($images) > 1): ?>
                            <button type="button" class="pdp-stage-nav pdp-stage-prev" aria-label="Ảnh trước">‹</button>
                            <button type="button" class="pdp-stage-nav pdp-stage-next" aria-label="Ảnh tiếp theo">›</button>
                        <?php endif; ?>
                    </div>

                    <?php if (count($images) > 1): ?>
                        <div class="pdp-thumbs" role="list">
                            <?php foreach ($images as $index => $img): $thumbUrl = $resolveImage((string) $img['duong_dan']); ?>
                                <button
                                    type="button"
                                    class="pdp-thumb<?= $index === 0 ? ' is-active' : '' ?>"
                                    data-image="<?= $e($thumbUrl) ?>"
                                    data-index="<?= $index ?>"
                                    aria-label="Xem ảnh <?= $index + 1 ?>"
                                >
                                    <img src="<?= $e($thumbUrl) ?>" alt="<?= $e($product['ten_san_pham']) ?> - ảnh <?= $index + 1 ?>" loading="lazy">
                                </button>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="pdp-info">
                    <div class="pdp-meta-top">
                        <span class="pdp-eyebrow"><?= $e($product['thuong_hieu']) ?> · <?= $e($product['ten_danh_muc']) ?></span>
                        <span class="pdp-sku">Mã SP: #<?= (int) $product['ma_san_pham'] ?></span>
                    </div>

                    <h1 class="pdp-title"><?= $e($product['ten_san_pham']) ?></h1>

                    <?php if (!empty($product['ten_khuyen_mai'])): ?>
                        <div class="pdp-promo-banner"><?= $e($product['ten_khuyen_mai']) ?></div>
                    <?php endif; ?>

                    <div class="pdp-price-row">
                        <strong id="pdp-price">
                            <?= $money($defaultVariant !== null ? $defaultVariant['price'] : $product['min_price']) ?>
                        </strong>
                        <?php $initialOriginal = $defaultVariant !== null ? $defaultVariant['original_price'] : $product['min_original_price']; ?>
                        <del id="pdp-original-price"<?= $initialOriginal === null ? ' hidden' : '' ?>>
                            <?= $initialOriginal !== null ? $money($initialOriginal) : '' ?>
                        </del>
                        <?php if ($saleText !== ''): ?>
                            <span class="pdp-discount-pill">Giảm <?= $e($saleText) ?>%</span>
                        <?php endif; ?>
                    </div>

                    <form class="pdp-form" id="pdp-purchase-form" action="<?= $e($appBase) ?>/gio-hang" method="post" novalidate>
                        <?= Auth::csrfField() ?>
                        <input type="hidden" name="chi_tiet_san_pham_id" id="pdp-variant-id" value="<?= $defaultVariant !== null ? (int) $defaultVariant['id'] : '' ?>">

                        <?php if (!empty($colors)): ?>
                            <div class="pdp-option-block">
                                <div class="pdp-option-label">
                                    <span>Màu sắc:</span>
                                    <strong id="pdp-selected-color"><?= $e($defaultVariant['color_name'] ?? $colors[0]['name']) ?></strong>
                                </div>
                                <div class="pdp-option-list" id="pdp-color-list">
                                    <?php foreach ($colors as $color): $isSelected = $defaultVariant !== null && $defaultVariant['color_id'] === $color['id']; ?>
                                        <button
                                            type="button"
                                            class="pdp-pill<?= $isSelected ? ' is-active' : '' ?>"
                                            data-color-id="<?= (int) $color['id'] ?>"
                                            data-color-name="<?= $e($color['name']) ?>"
                                        ><?= $e($color['name']) ?></button>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($sizes)): ?>
                            <div class="pdp-option-block">
                                <div class="pdp-option-label">
                                    <span>Kích thước:</span>
                                    <strong id="pdp-selected-size"><?= $e($defaultVariant['size_name'] ?? $sizes[0]['name']) ?></strong>
                                </div>
                                <div class="pdp-option-list" id="pdp-size-list">
                                    <?php foreach ($sizes as $size): $isSelected = $defaultVariant !== null && $defaultVariant['size_id'] === $size['id']; ?>
                                        <button
                                            type="button"
                                            class="pdp-pill pdp-pill-size<?= $isSelected ? ' is-active' : '' ?>"
                                            data-size-id="<?= (int) $size['id'] ?>"
                                            data-size-name="<?= $e($size['name']) ?>"
                                        ><?= $e($size['name']) ?></button>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="pdp-qty-stock">
                            <div class="pdp-qty-box">
                                <span class="pdp-qty-label">Số lượng</span>
                                <div class="pdp-stepper">
                                    <button type="button" id="pdp-qty-minus" aria-label="Giảm số lượng">−</button>
                                    <input type="number" id="pdp-qty-input" name="so_luong" value="1" min="1" max="<?= max(1, (int) ($defaultVariant['stock'] ?? 1)) ?>" aria-label="Số lượng">
                                    <button type="button" id="pdp-qty-plus" aria-label="Tăng số lượng">+</button>
                                </div>
                            </div>
                            <p class="pdp-stock-text" id="pdp-stock-text">
                                <?php if ($isDiscontinued): ?>
                                    Sản phẩm ngừng bán
                                <?php elseif ($defaultVariant !== null && $defaultVariant['stock'] > 0): ?>
                                    Còn <strong><?= (int) $defaultVariant['stock'] ?></strong> sản phẩm
                                <?php else: ?>
                                    Tạm hết hàng
                                <?php endif; ?>
                            </p>
                        </div>
                        <p class="pdp-purchase-error" id="pdp-purchase-error" role="alert" hidden></p>

                        <div class="pdp-cta-row">
                            <button type="submit" name="action" value="add" class="pdp-btn pdp-btn-primary" id="pdp-add-cart"<?= ($isDiscontinued || $defaultVariant === null || $defaultVariant['stock'] <= 0) ? ' disabled' : '' ?>>
                                THÊM VÀO GIỎ HÀNG
                            </button>
                            <button type="submit" name="action" value="buy_now" class="pdp-btn pdp-btn-accent" id="pdp-buy-now"<?= ($isDiscontinued || $defaultVariant === null || $defaultVariant['stock'] <= 0) ? ' disabled' : '' ?>>
                                MUA NGAY
                            </button>
                        </div>
                    </form>

                    <ul class="pdp-policies">
                        <li><strong>Miễn phí vận chuyển</strong> cho đơn hàng từ 499.000₫</li>
                        <li><strong>Đổi trả dễ dàng</strong> trong vòng 7 ngày kể từ khi nhận hàng</li>
                        <li><strong>Sản phẩm chính hãng</strong> từ thương hiệu <?= $e($product['thuong_hieu']) ?></li>
                    </ul>
                </div>
            </section>

            <section class="pdp-details-section">
                <div class="pdp-description-card">
                    <h2>Mô tả sản phẩm</h2>
                    <?php if (trim($product['mo_ta']) !== ''): ?>
                        <div class="pdp-description-text"><?= nl2br($e(trim($product['mo_ta']))) ?></div>
                    <?php else: ?>
                        <p class="pdp-description-muted">Mô tả chi tiết cho sản phẩm này đang được cập nhật.</p>
                    <?php endif; ?>
                </div>

                <aside class="pdp-specs-card">
                    <h2>Thông tin cơ bản</h2>
                    <dl class="pdp-specs-list">
                        <div><dt>Thương hiệu</dt><dd><?= $e($product['thuong_hieu']) ?></dd></div>
                        <div><dt>Danh mục</dt><dd><?= $e($product['ten_danh_muc']) ?></dd></div>
                        <div><dt>Màu sắc</dt><dd><?= $e(implode(', ', array_column($colors, 'name')) ?: 'Đang cập nhật') ?></dd></div>
                        <div><dt>Kích thước</dt><dd><?= $e(implode(', ', array_column($sizes, 'name')) ?: 'Đang cập nhật') ?></dd></div>
                        <div><dt>Tình trạng</dt><dd><?= $product['total_stock'] > 0 ? 'Còn hàng' : 'Tạm hết hàng' ?></dd></div>
                    </dl>
                </aside>
            </section>

            <?php if (!empty($relatedProducts)): ?>
                <section class="pdp-related">
                    <div class="section-heading">
                        <div>
                            <span class="eyebrow">GỢI Ý CHO BẠN</span>
                            <h2>SẢN PHẨM CÙNG DANH MỤC</h2>
                        </div>
                    </div>
                    <div class="product-grid">
                        <?php foreach ($relatedProducts as $item):
                            $relImg = $resolveImage((string) ($item['hinh_anh'] ?? ''));
                            $relImg2 = $resolveImage((string) ($item['hinh_anh_phu'] ?? ''));
                            $relSizes = array_values(array_filter(array_map('trim', explode('|', (string) ($item['sizes'] ?? '')))));
                            $relSale = (float) ($item['sale'] ?? 0);
                            $relUrl = $appBase . '/san-pham/' . (int) $item['ma_san_pham'];
                        ?>
                            <article class="product-card" data-product-url="<?= $e($relUrl) ?>">
                                <a class="product-image" href="<?= $e($relUrl) ?>">
                                    <?php if ($relImg !== ''): ?><img class="primary-image" src="<?= $e($relImg) ?>" alt="<?= $e($item['ten_san_pham']) ?>" loading="lazy"><?php else: ?><span class="image-placeholder">TORANO</span><?php endif; ?>
                                    <?php if ($relImg2 !== ''): ?><img class="secondary-image" src="<?= $e($relImg2) ?>" alt="" loading="lazy"><?php endif; ?>
                                    <span class="quick-view"><span>XEM CHI TIẾT · CHỌN SIZE</span><span class="quick-sizes"><?php foreach (array_slice($relSizes, 0, 5) as $sz): ?><span><?= $e($sz) ?></span><?php endforeach; ?></span></span>
                                </a>
                                <a class="product-name" href="<?= $e($relUrl) ?>"><?= $e($item['ten_san_pham']) ?></a>
                                <div class="product-price<?= $relSale > 0 ? ' has-sale' : '' ?>">
                                    <strong><?= $money($item['don_gia'] ?? null) ?></strong>
                                    <?php if (!empty($item['gia_goc'])): ?><del><?= $money($item['gia_goc']) ?></del><?php endif; ?>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>

            <script type="application/json" id="pdp-variants-data"><?= json_encode($variants, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
        <?php endif; ?>
    </main>

    <footer class="site-footer" id="footer">
        <div class="footer-grid">
            <section><a class="brand footer-brand" href="<?= $e($homeUrl) ?>">TORANO</a><p>Thời trang nam hiện đại, lịch lãm và chỉn chu cho mọi khoảnh khắc.</p><strong>Hotline: 1900 8079</strong><p>8:30 – 19:00 tất cả các ngày trong tuần.</p></section>
            <section><h3>VỀ TORANO</h3><a href="<?= $e($homeUrl) ?>#collections">Bộ sưu tập mới</a><a href="<?= $e($homeUrl) ?>#sale">Khuyến mãi</a><a href="<?= $e($homeUrl) ?>#catalog">Danh mục sản phẩm</a></section>
            <section><h3>HỖ TRỢ KHÁCH HÀNG</h3><a href="#footer">Chính sách vận chuyển</a><a href="#footer">Chính sách đổi trả</a><a href="#footer">Hướng dẫn chọn size</a></section>
            <section><h3>CAM KẾT TORANO</h3><p>Giao hàng toàn quốc, kiểm tra hàng trước khi thanh toán và hỗ trợ đổi size linh hoạt trong 7 ngày.</p></section>
        </div>
        <div class="footer-bottom">© 2026 TORANO FASHION. All rights reserved.</div>
    </footer>

    <div class="toast" role="status" aria-live="polite"></div>
    <script src="<?= $e($appBase) ?>/assets/home.js?v=20261209-merge" defer></script>
    <script src="<?= $e($appBase) ?>/assets/product-detail.js?v=20261209-buynow" defer></script>
</body>
</html>
