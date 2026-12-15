<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/backend/src/Auth/Auth.php';
require_once dirname(__DIR__) . '/backend/src/Category/AdminCategoryRepository.php';
\Torano\Auth\Auth::startSession();

$databaseReady = false;
$productsByCategory = [];
$saleProducts = [];
$vouchers = [];
$menuCategories = [];
$storefrontGroups = [];
$appBase = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
$currentUser = \Torano\Auth\Auth::user();
$flashToast = \Torano\Auth\Auth::getFlash('toast');

try {
    require_once dirname(__DIR__) . '/backend/src/Database/Connection.php';
    $databaseConfig = require dirname(__DIR__) . '/backend/config/database.php';
    $pdo = \Torano\Database\Connection::create($databaseConfig);
    $databaseReady = true;

    $menuCategories = $pdo->query('SELECT ma_danh_muc, ten_danh_muc FROM danhmuc ORDER BY ma_danh_muc')->fetchAll(PDO::FETCH_ASSOC);
    $storefrontGroups = \Torano\Category\AdminCategoryRepository::storefrontNavigation($pdo);

    $productQuery = $pdo->query(
        "SELECT p.ma_san_pham, p.ten_san_pham, p.ma_danh_muc,
            CASE WHEN MAX(promo.sale) > 0 AND MAX(promo.sale) < 100
                THEN ROUND(MIN(v.don_gia) * (1 - MAX(promo.sale) / 100), 0) ELSE MIN(v.don_gia) END AS don_gia,
            CASE WHEN MAX(promo.sale) > 0 AND MAX(promo.sale) < 100
                THEN MIN(v.don_gia) ELSE NULL END AS gia_goc,
            MAX(promo.sale) AS sale,
            (SELECT h.duong_dan FROM hinhanh h WHERE h.ma_san_pham = p.ma_san_pham ORDER BY h.ma_anh LIMIT 1) AS hinh_anh,
            (SELECT h.duong_dan FROM hinhanh h WHERE h.ma_san_pham = p.ma_san_pham ORDER BY h.ma_anh LIMIT 1, 1) AS hinh_anh_phu,
            (SELECT GROUP_CONCAT(DISTINCT sz.ten_kich_thuoc ORDER BY sz.ma_kich_thuoc SEPARATOR '|')
             FROM chitietsanpham vs INNER JOIN kichthuoc sz ON sz.ma_kich_thuoc = vs.ma_kich_thuoc
             WHERE vs.ma_san_pham = p.ma_san_pham AND (vs.tinh_trang IS NULL OR vs.tinh_trang = 'DANG_BAN')) AS sizes,
            (SELECT GROUP_CONCAT(DISTINCT CONCAT(m.ma_mau, ':', m.ten_mau) ORDER BY m.ma_mau SEPARATOR '|')
             FROM chitietsanpham vc INNER JOIN mau m ON m.ma_mau = vc.ma_mau
             WHERE vc.ma_san_pham = p.ma_san_pham AND (vc.tinh_trang IS NULL OR vc.tinh_trang = 'DANG_BAN')) AS product_colors
         FROM sanpham p
         LEFT JOIN chitietsanpham v ON v.ma_san_pham = p.ma_san_pham
             AND (v.tinh_trang IS NULL OR v.tinh_trang = 'DANG_BAN')
         LEFT JOIN (
             SELECT km.ma_san_pham, MAX(km.sale) AS sale
             FROM chitietkhuyenmai km INNER JOIN khuyenmai k ON k.ma_khuyen_mai = km.ma_khuyen_mai
             WHERE km.sale > 0 AND km.sale < 100
                 AND (k.ngay_bat_dau IS NULL OR k.ngay_bat_dau <= NOW())
                 AND (k.ngay_ket_thuc IS NULL OR k.ngay_ket_thuc >= NOW())
             GROUP BY km.ma_san_pham
         ) promo ON promo.ma_san_pham = p.ma_san_pham
         WHERE p.tinh_trang IS NULL OR p.tinh_trang = 'DANG_BAN'
         GROUP BY p.ma_san_pham, p.ten_san_pham, p.ma_danh_muc
         ORDER BY p.ma_san_pham DESC"
    );
    foreach ($productQuery->fetchAll() as $product) {
        $product['image'] = $product['hinh_anh'] ?: '';
        $productsByCategory[(int) $product['ma_danh_muc']][] = $product;
    }

    try {
        $saleProducts = $pdo->query(
            "SELECT p.ma_san_pham, p.ten_san_pham,
                CASE WHEN MAX(km.sale) > 0 AND MAX(km.sale) < 100
                    THEN ROUND(MIN(v.don_gia) * (1 - MAX(km.sale) / 100), 0) ELSE MIN(v.don_gia) END AS don_gia,
                (SELECT h.duong_dan FROM hinhanh h WHERE h.ma_san_pham = p.ma_san_pham ORDER BY h.ma_anh LIMIT 1) AS hinh_anh,
                MAX(km.sale) AS sale,
                CASE WHEN MAX(km.sale) > 0 AND MAX(km.sale) < 100 THEN MIN(v.don_gia) ELSE NULL END AS gia_goc,
                SUM(GREATEST(COALESCE(v.so_luong_ton, 0), 0)) AS so_luong_ton,
                (SELECT h.duong_dan FROM hinhanh h WHERE h.ma_san_pham = p.ma_san_pham ORDER BY h.ma_anh LIMIT 1, 1) AS hinh_anh_phu,
                (SELECT GROUP_CONCAT(DISTINCT sz.ten_kich_thuoc ORDER BY sz.ma_kich_thuoc SEPARATOR '|') FROM chitietsanpham vs INNER JOIN kichthuoc sz ON sz.ma_kich_thuoc = vs.ma_kich_thuoc WHERE vs.ma_san_pham = p.ma_san_pham AND (vs.tinh_trang IS NULL OR vs.tinh_trang = 'DANG_BAN')) AS sizes
             FROM sanpham p INNER JOIN chitietkhuyenmai km ON km.ma_san_pham = p.ma_san_pham
             INNER JOIN chitietsanpham v ON v.ma_san_pham = p.ma_san_pham
             INNER JOIN khuyenmai k ON k.ma_khuyen_mai = km.ma_khuyen_mai
             WHERE (p.tinh_trang IS NULL OR p.tinh_trang = 'DANG_BAN')
                 AND (v.tinh_trang IS NULL OR v.tinh_trang = 'DANG_BAN')
                 AND km.sale > 0 AND km.sale < 100
                 AND (k.ngay_bat_dau IS NULL OR k.ngay_bat_dau <= NOW())
                 AND (k.ngay_ket_thuc IS NULL OR k.ngay_ket_thuc >= NOW())
             GROUP BY p.ma_san_pham, p.ten_san_pham ORDER BY p.ma_san_pham DESC LIMIT 8"
        )->fetchAll();
    } catch (PDOException $exception) {
        // Promotion tables may not have been imported yet.
    }

    try {
        $vouchers = $pdo->query(
            "SELECT ma_code, gia_tri_giam, loai_hinh_giam_gia, don_hang_toi_thieu, so_luong, ngay_ket_thuc
             FROM giamgia WHERE ma_code IS NOT NULL AND ma_code <> '' AND (so_luong IS NULL OR so_luong > 0)
             AND (ngay_bat_dau IS NULL OR ngay_bat_dau <= NOW())
             AND (ngay_ket_thuc IS NULL OR ngay_ket_thuc >= NOW()) ORDER BY ma_giam_gia DESC"
        )->fetchAll();
    } catch (PDOException $exception) {
        // Render the storefront without voucher cards until voucher data exists.
    }
} catch (Throwable $exception) {
    // The homepage remains previewable before the local MySQL database is configured.
}

$categories = [];
$homeCategoryTitles = [
    8 => 'ÁO KHOÁC & ÁO THU ĐÔNG',
    2 => 'SƠ MI',
    1 => 'POLO',
    3 => 'ÁO THUN',
    4 => 'QUẦN ÂU',
    5 => 'QUẦN KAKI & KHÁC',
    6 => 'QUẦN JEANS',
    7 => 'QUẦN SHORTS',
    9 => 'PHỤ KIỆN',
];
if ($storefrontGroups !== []) {
    foreach ($storefrontGroups as $storefrontGroup) {
        foreach ($storefrontGroup['categories'] as $storefrontCategory) {
            $categories[] = [
                'id' => $storefrontCategory['id'],
                'title' => $homeCategoryTitles[$storefrontCategory['id']] ?? mb_strtoupper($storefrontCategory['name'], 'UTF-8'),
                'image' => $storefrontCategory['image_file'],
                'image_url' => $storefrontCategory['image_url'],
            ];
        }
    }
    $homeCategoryOrder = array_flip([8, 2, 1, 3, 4, 5, 6, 7, 9]);
    usort($categories, static function (array $left, array $right) use ($homeCategoryOrder): int {
        return ($homeCategoryOrder[$left['id']] ?? PHP_INT_MAX) <=> ($homeCategoryOrder[$right['id']] ?? PHP_INT_MAX);
    });
} else {
    $categories = [
        ['id' => 8, 'title' => 'ÁO KHOÁC & ÁO THU ĐÔNG', 'image' => 'cat_ao_khoac.webp', 'image_url' => ''],
        ['id' => 2, 'title' => 'SƠ MI', 'image' => 'cat_ao_so_mi.webp', 'image_url' => ''],
        ['id' => 1, 'title' => 'POLO', 'image' => 'cat_ao_polo.webp', 'image_url' => ''],
        ['id' => 3, 'title' => 'ÁO THUN', 'image' => 'cat_ao_thun.webp', 'image_url' => ''],
        ['id' => 4, 'title' => 'QUẦN ÂU', 'image' => 'cat_quan_au.webp', 'image_url' => ''],
        ['id' => 5, 'title' => 'QUẦN KAKI & KHÁC', 'image' => 'cat_quan_kaki.webp', 'image_url' => ''],
        ['id' => 6, 'title' => 'QUẦN JEANS', 'image' => 'cat_quan_jean.webp', 'image_url' => ''],
        ['id' => 7, 'title' => 'QUẦN SHORTS', 'image' => 'cat_quan_short.webp', 'image_url' => ''],
        ['id' => 9, 'title' => 'PHỤ KIỆN', 'image' => 'cat_ao_blazer.webp', 'image_url' => ''],
    ];
}
$colorHexById = [
    1 => '#D3D3D3', 2 => '#111111', 3 => '#0A192F', 4 => '#FFFFFF', 5 => '#F5F2EB', 6 => '#D8CFC2',
    7 => '#4A4A4A', 8 => '#C48B7F', 9 => '#5B9BD5', 10 => '#C69C72', 11 => '#EAE0C8', 12 => '#A3A89B',
    13 => '#6E7364', 14 => 'linear-gradient(135deg,#FFFFFF 0 48%,#1B2A4A 52% 100%)',
    15 => 'linear-gradient(135deg,#111111 0 48%,#FFFFFF 52% 100%)', 16 => '#795548', 17 => '#808080', 18 => '#1B2A4A',
    19 => '#3B5266', 20 => '#0A192F', 21 => '#3B4D2B', 22 => '#556B2F', 23 => '#6C8EAD', 24 => '#B8AFA2',
    25 => '#9EC5E8', 26 => '#0A192F', 27 => '#D8C3A5', 28 => '#5C768D', 29 => '#7A94AB', 30 => '#8C8265',
    31 => '#B88B5A', 32 => '#B5ABA0', 33 => '#4A2C18', 34 => 'linear-gradient(135deg,#C69C72 0 48%,#111111 52% 100%)',
];
$colorHexByName = [
    html_entity_decode('X&#225;m nh&#7841;t;', ENT_QUOTES, 'UTF-8') => '#D3D3D3',
    html_entity_decode('&#272;en', ENT_QUOTES, 'UTF-8') => '#111111',
    'Dark Navy' => '#0A192F',
    html_entity_decode('N&#226;u &#273;&#7853;m;', ENT_QUOTES, 'UTF-8') => '#4A2C18',
];
$categoryNamesById = [];
foreach ($menuCategories as $menuCategory) {
    $categoryNamesById[(int) $menuCategory['ma_danh_muc']] = (string) $menuCategory['ten_danh_muc'];
}
if (!$categoryNamesById) {
    // Keep navigation available in local preview mode using the categories in the database seed.
    $categoryNamesById = [1 => 'Áo Polo', 2 => 'Áo Sơ Mi', 3 => 'Áo Thun', 4 => 'Quần Âu', 5 => 'Quần Kaki & Khác', 6 => 'Quần Jeans', 7 => 'Quần Shorts', 8 => 'Áo Khoác & Áo Thu Đông', 9 => 'Phụ Kiện'];
}
$money = static function ($amount): string {
    return $amount === null ? 'Liên hệ' : number_format((float) $amount, 0, ',', '.') . '₫';
};
$e = static function ($value): string { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); };
$renderProducts = static function (array $items, bool $compact = false, bool $saleMode = false) use ($e, $money, $appBase, $colorHexById, $colorHexByName): void {
    foreach ($items as $product) {
        $image = trim((string) ($product['image'] ?? $product['hinh_anh'] ?? ''));
        $secondaryImage = trim((string) ($product['hinh_anh_phu'] ?? ''));
        $localImage = $image !== '' && !preg_match('~^(https?:)?//~i', $image) && $image[0] !== '/' ? $appBase . '/' . ltrim($image, '/') : $image;
        $localSecondary = $secondaryImage !== '' && !preg_match('~^(https?:)?//~i', $secondaryImage) && $secondaryImage[0] !== '/' ? $appBase . '/' . ltrim($secondaryImage, '/') : $secondaryImage;
        $sizes = array_values(array_filter(array_map('trim', explode('|', (string) ($product['sizes'] ?? '')))));
        $productColors = array_slice(array_filter(explode('|', (string) ($product['product_colors'] ?? ''))), 0, 6);
        $salePercent = (float) ($product['sale'] ?? 0);
        $productUrl = $appBase . '/san-pham/' . (int) ($product['ma_san_pham'] ?? 0);
        ?>
        <article class="product-card<?= $compact ? ' product-card-compact' : '' ?><?= $saleMode ? ' product-card-sale' : '' ?>" data-product-url="<?= $e($productUrl) ?>" role="link" tabindex="0" aria-label="Xem <?= $e($product['ten_san_pham'] ?? 'sản phẩm TORANO') ?>">
            <a class="product-image" href="<?= $e($productUrl) ?>">
                <?php if ($localImage !== ''): ?><img class="primary-image" src="<?= $e($localImage) ?>" alt="<?= $e($product['ten_san_pham']) ?>" loading="lazy"><?php else: ?><span class="image-placeholder">TORANO</span><?php endif; ?>
                <?php if ($localSecondary !== ''): ?><img class="secondary-image" src="<?= $e($localSecondary) ?>" alt="" loading="lazy"><?php endif; ?>
                <?php if ($saleMode): ?><span class="sale-exclusive">SALE CHỈ CÓ TRÊN WEBSITE</span><?php if (!empty($product['sale'])): ?><span class="sale-discount">−<?= $e(rtrim(rtrim((string) $product['sale'], '0'), '.')) ?>%</span><?php endif; ?><?php endif; ?>
                <span class="quick-view"><span>THÊM NHANH · CHỌN SIZE</span><span class="quick-sizes"><?php foreach (array_slice($sizes, 0, 5) as $size): ?><span><?= $e($size) ?></span><?php endforeach; ?><?php if (!$sizes): ?><span>S</span><span>M</span><span>L</span><span>XL</span><?php endif; ?></span></span>
            </a>
            <a class="product-name" href="<?= $e($productUrl) ?>"><?= $e($product['ten_san_pham'] ?? 'Sản phẩm TORANO') ?></a>
            <div class="product-price<?= $salePercent > 0 ? ' has-sale' : '' ?>"><strong><?= $money($product['don_gia'] ?? null) ?></strong><?php if (!empty($product['gia_goc'])): ?><del><?= $money($product['gia_goc']) ?></del><?php endif; ?></div>
            <div class="product-colors" aria-label="Màu sắc sản phẩm"><?php foreach ($productColors as $encodedColor): [$colorId, $colorName] = array_pad(explode(':', $encodedColor, 2), 2, ''); ?><i title="<?= $e($colorName) ?>" style="--swatch:<?= $e($colorHexByName[$colorName] ?? $colorHexById[(int) $colorId] ?? '#808080') ?>"></i><?php endforeach; ?></div>
            <?php if ($saleMode): $stock = max(0, (int) ($product['so_luong_ton'] ?? 0)); $stockPercent = min(100, max(8, $stock)); ?><div class="sale-stock"><span style="--stock:<?= $stockPercent ?>%"></span></div><div class="sale-stock-meta"><b><?= $stock < 10 ? 'Đang bán chạy' : 'Ưu đãi hôm nay' ?></b><small>Còn <?= $stock ?> sản phẩm</small></div><?php endif; ?>
        </article>
        <?php
    }
};

?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#17181c">
    <title>TORANO | Thời trang nam chính hãng</title>
    <link rel="stylesheet" href="<?= $e($appBase) ?>/assets/home.css?v=20261209-merge">
    <link rel="stylesheet" href="<?= $e($appBase) ?>/assets/auth.css?v=20261208-menu">
</head>
<body>
    <?php require __DIR__ . '/partials/header.php'; ?>

    <main>
        <section class="hero" aria-label="Bộ sưu tập mới">
            <div class="hero-track">
                <img class="hero-slide is-active" src="<?= $e($appBase) ?>/assets/banners/1.webp" alt="Bộ sưu tập TORANO 1" fetchpriority="high">
                <img class="hero-slide" src="<?= $e($appBase) ?>/assets/banners/2.webp" alt="Bộ sưu tập TORANO 2" loading="lazy">
                <img class="hero-slide" src="<?= $e($appBase) ?>/assets/banners/3.webp" alt="Bộ sưu tập TORANO 3" loading="lazy">
            </div>
            <button class="hero-arrow hero-prev" aria-label="Banner trước">‹</button><button class="hero-arrow hero-next" aria-label="Banner tiếp">›</button>
            <div class="hero-dots"><button class="is-active" aria-label="Banner 1"></button><button aria-label="Banner 2"></button><button aria-label="Banner 3"></button></div>
        </section>

        <div class="container">
            <?php if ($vouchers): ?>
            <section class="voucher-section" id="voucher">
                <div class="section-heading">
                    <h2>ĐỘC QUYỀN TRÊN WEBSITE</h2>
                    <div class="slider-buttons"><button type="button" data-scroll="vouchers" data-direction="-1" aria-label="Voucher trước">‹</button><button type="button" data-scroll="vouchers" data-direction="1" aria-label="Voucher tiếp">›</button></div>
                </div>
                <div class="voucher-viewport">
                    <div class="voucher-list" id="vouchers">
                        <?php foreach ($vouchers as $voucher):
                            $voucherValue = (float) $voucher['gia_tri_giam'];
                            $voucherText = ($voucher['loai_hinh_giam_gia'] ?? '') === 'PHAN_TRAM'
                                ? 'Giảm ' . rtrim(rtrim(number_format($voucherValue, 2, '.', ''), '0'), '.') . '%'
                                : 'Giảm ' . number_format($voucherValue, 0, ',', '.') . '₫';
                            $voucherMin = (float) ($voucher['don_hang_toi_thieu'] ?? 0);
                            $voucherExpiry = !empty($voucher['ngay_ket_thuc']) ? date('d/m/Y', strtotime((string) $voucher['ngay_ket_thuc'])) : 'Không giới hạn';
                            ?>
                            <article class="voucher">
                                <small>★ ĐỘC QUYỀN TRÊN WEBSITE</small>
                                <strong><?= $e($voucher['ma_code']) ?></strong>
                                <b><?= $e($voucherText) ?></b>
                                <span><?= $voucherMin > 0 ? 'Áp dụng cho đơn hàng từ ' . number_format($voucherMin, 0, ',', '.') . '₫' : 'Áp dụng cho mọi đơn hàng' ?></span>
                                <span>HSD <?= $e($voucherExpiry) ?><?= $voucher['so_luong'] !== null ? ' · còn ' . (int) $voucher['so_luong'] . ' lượt' : '' ?></span>
                                <button type="button" class="save-voucher" data-code="<?= $e($voucher['ma_code']) ?>">Lưu mã</button>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
            <?php endif; ?>
            <section class="collection-section" id="collections"><a class="campaign-banner" href="#catalog"><img src="<?= $e($appBase) ?>/assets/banners/4.png" alt="Bộ sưu tập áo khoác TORANO" loading="lazy"></a>
                <?php if (!empty($productsByCategory[8])): ?><div class="product-grid"><?php $renderProducts(array_slice($productsByCategory[8], 0, 4)); ?></div><?php endif; ?>
                <div class="center-link"><a class="outline-button" href="<?= $e($appBase) ?>/san-pham?danhMuc=8">KHÁM PHÁ ÁO KHOÁC　→</a></div>
            </section>
            <section class="collection-section"><a class="campaign-banner" href="#catalog"><img src="<?= $e($appBase) ?>/assets/banners/5.png" alt="Bộ sưu tập áo polo TORANO" loading="lazy"></a>
                <?php if (!empty($productsByCategory[1])): ?><div class="product-grid"><?php $renderProducts(array_slice($productsByCategory[1], 0, 4)); ?></div><?php endif; ?>
                <div class="center-link"><a class="outline-button" href="<?= $e($appBase) ?>/san-pham?danhMuc=1">XEM TẤT CẢ ÁO POLO　→</a></div>
            </section>
            <section class="sale-showcase" id="sale">
                <div class="sale-showcase-banner"><span class="eyebrow">TORANO EXCLUSIVE</span><h2>ĐỘC QUYỀN TRÊN WEBSITE <i>·</i> GIẢM ĐẾN 50%</h2><p>Giá tốt dành riêng cho những thiết kế được yêu thích.</p></div>
                <?php if ($saleProducts): ?><div class="sale-showcase-grid"><?php $renderProducts(array_slice($saleProducts, 0, 8), false, true); ?></div>
                <div class="sale-showcase-footer"><a class="sale-all-button" href="<?= $e($appBase) ?>/san-pham?sale=true">Xem tất cả hàng sale <span>›</span></a></div>
                <?php else: ?><p class="sale-empty"><?= $databaseReady ? 'Ưu đãi mới sẽ sớm được cập nhật.' : 'Kết nối MySQL để xem sản phẩm đang ưu đãi.' ?></p><?php endif; ?>
            </section>
            <section class="catalog" id="catalog"><div class="catalog-title"><span class="eyebrow">THE TORANO EDIT</span><h2>KHÁM PHÁ THEO DANH MỤC</h2><p>Thiết kế hiện đại, chỉn chu trong từng chi tiết.</p></div>
                <div class="category-grid"><?php foreach ($categories as $category): $items = array_slice($productsByCategory[$category['id']] ?? [], 0, 6); ?>
                    <section class="category-block"><div class="category-heading"><h3><?= $e($category['title']) ?></h3><a href="<?= $e($appBase) ?>/san-pham?danhMuc=<?= (int) $category['id'] ?>">XEM TẤT CẢ　→</a></div>
                        <?php if ($items): ?><div class="category-slider"><button class="category-arrow category-prev" aria-label="Sản phẩm trước">‹</button><div class="category-track"><?php $renderProducts($items, true); ?></div><button class="category-arrow category-next" aria-label="Sản phẩm tiếp">›</button></div><?php else: ?><a class="category-empty" href="<?= $e($appBase) ?>/san-pham?danhMuc=<?= (int) $category['id'] ?>"><img src="<?= $e($category['image_url'] !== '' ? $category['image_url'] : $appBase . '/assets/banners/' . $category['image']) ?>" alt=""><span><?= $e($category['title']) ?></span><small>XEM BỘ SƯU TẬP　→</small></a><?php endif; ?>
                    </section>
                <?php endforeach; ?></div>
            </section>
            <section class="service-strip"><div><span>♧</span><p><strong>GIAO HÀNG NHANH</strong><small>Freeship đơn từ 499K</small></p></div><div><span>↺</span><p><strong>ĐỔI TRẢ DỄ DÀNG</strong><small>Trong vòng 7 ngày</small></p></div><div><span>☎</span><p><strong>HOTLINE 1900 8079</strong><small>8:30 – 19:00 mỗi ngày</small></p></div><div><span>✧</span><p><strong>CHẤT LƯỢNG CHÍNH HÃNG</strong><small>An tâm mua sắm cùng Torano</small></p></div></section>
        </div>
    </main>
    <footer class="site-footer" id="footer"><div class="footer-grid"><section><a class="brand footer-brand" href="./">TORANO</a><p>Thời trang nam hiện đại, lịch lãm và chỉn chu cho mọi khoảnh khắc.</p><strong>Hotline: 1900 8079</strong><p>8:30 – 19:00 tất cả các ngày trong tuần.</p></section><section><h3>VỀ TORANO</h3><a href="#about">Câu chuyện thương hiệu</a><a href="#store">Hệ thống cửa hàng</a><a href="#contact">Liên hệ</a><a href="#news">Tin tức thời trang</a></section><section><h3>HỖ TRỢ KHÁCH HÀNG</h3><a href="#faq">Câu hỏi thường gặp</a><a href="#shipping">Chính sách vận chuyển</a><a href="#returns">Chính sách đổi trả</a><a href="#sizes">Hướng dẫn chọn size</a></section><section><h3>ĐĂNG KÝ NHẬN TIN</h3><p>Nhận thông tin bộ sưu tập mới và ưu đãi từ Torano.</p><form class="newsletter"><input type="email" placeholder="Email của bạn" required><button>ĐĂNG KÝ　→</button></form><small>Thanh toán an toàn · Giao hàng toàn quốc</small></section></div><div class="footer-bottom">© 2026 TORANO FASHION. All rights reserved.</div></footer>
    <div class="toast<?= !empty($flashToast) ? ' is-visible' : '' ?>" role="status" aria-live="polite"><?= !empty($flashToast) ? $e($flashToast) : '' ?></div>
    <script src="<?= $e($appBase) ?>/assets/home.js?v=20261209-merge" defer></script>
    <?php if (!empty($flashToast)): ?><script>window.setTimeout(function(){var t=document.querySelector('.toast');if(t)t.classList.remove('is-visible');},3200);</script><?php endif; ?>
</body>
</html>
