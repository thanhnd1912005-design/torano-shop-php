<?php

declare(strict_types=1);

$e = static fn ($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$money = static fn ($value): string => $value === null ? 'Liên hệ' : number_format((float) $value, 0, ',', '.') . '₫';
$categories = $sizes = $colors = $products = [];
$totalProducts = 0;
$pageSize = 16;
$page = max(1, (int) ($_GET['page'] ?? 1));
$categoryMenus = [
    'ao-nam' => ['label' => 'ÁO NAM', 'title' => 'Áo nam', 'ids' => [1, 3, 2, 8]],
    'quan-nam' => ['label' => 'QUẦN NAM', 'title' => 'Quần nam', 'ids' => [4, 5, 6, 7]],
    'phu-kien' => ['label' => 'PHỤ KIỆN', 'title' => 'Phụ kiện', 'ids' => [9]],
];
$storefrontGroups = [];
if ($pdo instanceof PDO) {
    require_once dirname(__DIR__, 2) . '/backend/src/Category/AdminCategoryRepository.php';
    $storefrontGroups = \Torano\Category\AdminCategoryRepository::storefrontNavigation($pdo);
    foreach ($storefrontGroups as $groupKey => $group) {
        $visibleCategories = array_values(array_filter(
            $group['categories'],
            static fn (array $category): bool => empty($category['is_hidden'])
        ));
        $categoryMenus[$groupKey] = $group;
        $categoryMenus[$groupKey]['ids'] = array_column($visibleCategories, 'id');
    }
}
$query = trim((string) ($_GET['q'] ?? ''));
$selectedGroup = trim((string) ($_GET['nhom'] ?? ''));
$saleOnly = in_array(strtolower(trim((string) ($_GET['sale'] ?? ''))), ['1', 'true', 'yes'], true);
$categoryInput = $_GET['category'] ?? (isset($_GET['danhMuc']) ? [$_GET['danhMuc']] : []);
$selectedCategories = array_values(array_filter(array_map('intval', (array) $categoryInput), static fn ($id) => $id > 0));
if (!$selectedCategories && isset($categoryMenus[$selectedGroup])) {
    $selectedCategories = $categoryMenus[$selectedGroup]['ids'];
}
$selectedSizes = array_values(array_filter(array_map('intval', (array) ($_GET['size'] ?? [])), static fn ($id) => $id > 0));
$colorInput = (array) ($_GET['color'] ?? []);
$selectedColors = [];
foreach ($colorInput as $colorValue) foreach (explode(',', (string) $colorValue) as $colorId) if ((int) $colorId > 0) $selectedColors[] = (int) $colorId;
$priceRange = (string) ($_GET['price'] ?? '');
$sort = (string) ($_GET['sort'] ?? 'newest');
$priceRanges = ['under500' => ['Dưới 500.000₫', null, 500000], '500to900' => ['500.000₫ - 900.000₫', 500000, 900000], '900to1400' => ['900.000₫ - 1.400.000₫', 900000, 1400000], 'over1400' => ['Trên 1.400.000₫', 1400000, null]];
$dbError = false;

if ($pdo instanceof PDO) {
    try {
        $categories = $pdo->query('SELECT ma_danh_muc, ten_danh_muc FROM danhmuc ORDER BY ten_danh_muc')->fetchAll(PDO::FETCH_ASSOC);
        $hiddenCategoryIds = \Torano\Category\AdminCategoryRepository::hiddenCategoryIds();
        if ($hiddenCategoryIds !== []) {
            $categories = array_values(array_filter(
                $categories,
                static fn (array $category): bool => !in_array((int) $category['ma_danh_muc'], $hiddenCategoryIds, true)
            ));
        }
        $sizes = $pdo->query('SELECT ma_kich_thuoc, ten_kich_thuoc FROM kichthuoc ORDER BY ma_kich_thuoc')->fetchAll(PDO::FETCH_ASSOC);
        $colors = $pdo->query('SELECT ma_mau, ten_mau FROM mau ORDER BY ma_mau')->fetchAll(PDO::FETCH_ASSOC);

        $where = ["(p.tinh_trang IS NULL OR p.tinh_trang = 'DANG_BAN')"];
        $params = [];
        if (isset($categoryMenus[$selectedGroup]) && $categoryMenus[$selectedGroup]['ids'] === []) {
            $where[] = '1 = 0';
        }
        if ($query !== '') { $where[] = 'p.ten_san_pham LIKE :q'; $params['q'] = '%' . $query . '%'; }
        if ($selectedCategories) {
            $marks = [];
            foreach ($selectedCategories as $i => $id) { $key = 'cat' . $i; $marks[] = ':' . $key; $params[$key] = $id; }
            $where[] = 'p.ma_danh_muc IN (' . implode(',', $marks) . ')';
        }
        if ($saleOnly) {
            $where[] = 'EXISTS (SELECT 1 FROM chitietkhuyenmai kmf JOIN khuyenmai kf ON kf.ma_khuyen_mai=kmf.ma_khuyen_mai WHERE kmf.ma_san_pham=p.ma_san_pham AND kmf.sale > 0 AND kmf.sale < 100 AND (kf.ngay_bat_dau IS NULL OR kf.ngay_bat_dau<=NOW()) AND (kf.ngay_ket_thuc IS NULL OR kf.ngay_ket_thuc>=NOW()))';
        }
        foreach (['size' => $selectedSizes, 'color' => $selectedColors] as $kind => $ids) {
            if (!$ids) continue;
            $marks = [];
            foreach ($ids as $i => $id) { $key = $kind . $i; $marks[] = ':' . $key; $params[$key] = $id; }
            $column = $kind === 'size' ? 'ma_kich_thuoc' : 'ma_mau';
            $where[] = 'EXISTS (SELECT 1 FROM chitietsanpham vf WHERE vf.ma_san_pham=p.ma_san_pham AND (vf.tinh_trang IS NULL OR vf.tinh_trang=\'DANG_BAN\') AND vf.' . $column . ' IN (' . implode(',', $marks) . '))';
        }
        if (isset($priceRanges[$priceRange])) {
            [, $low, $high] = $priceRanges[$priceRange];
            $effectivePriceSql = 'ROUND(vp.don_gia * (1 - COALESCE((SELECT MAX(km2.sale) FROM chitietkhuyenmai km2 JOIN khuyenmai k2 ON k2.ma_khuyen_mai = km2.ma_khuyen_mai WHERE km2.ma_san_pham = p.ma_san_pham AND km2.sale > 0 AND km2.sale < 100 AND (k2.ngay_bat_dau IS NULL OR k2.ngay_bat_dau <= NOW()) AND (k2.ngay_ket_thuc IS NULL OR k2.ngay_ket_thuc >= NOW())), 0) / 100), 0)';
            $range = [];
            if ($low !== null) { $range[] = $effectivePriceSql . ' >= :priceLow'; $params['priceLow'] = $low; }
            if ($high !== null) { $range[] = $effectivePriceSql . ' < :priceHigh'; $params['priceHigh'] = $high; }
            $where[] = 'EXISTS (SELECT 1 FROM chitietsanpham vp WHERE vp.ma_san_pham=p.ma_san_pham AND (vp.tinh_trang IS NULL OR vp.tinh_trang=\'DANG_BAN\') AND ' . implode(' AND ', $range) . ')';
        }
        $whereSql = implode(' AND ', $where);
        $count = $pdo->prepare("SELECT COUNT(*) FROM sanpham p WHERE $whereSql");
        foreach ($params as $key => $value) $count->bindValue(':' . $key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        $count->execute();
        $totalProducts = (int) $count->fetchColumn();
        $totalPages = max(1, (int) ceil($totalProducts / $pageSize));
        $page = min($page, $totalPages);
        $orderBy = match ($sort) {
            'price-low' => 'don_gia ASC, p.ma_san_pham DESC',
            'price-high' => 'don_gia DESC, p.ma_san_pham DESC',
            'name' => 'p.ten_san_pham ASC',
            'popular' => 'sold_units DESC, p.ma_san_pham DESC',
            'featured' => 'sale DESC, p.ma_san_pham DESC',
            default => 'p.ma_san_pham DESC',
        };
        $offset = ($page - 1) * $pageSize;
        $sql = "SELECT p.ma_san_pham,p.ten_san_pham,
            CASE WHEN MAX(promo.sale) > 0 AND MAX(promo.sale) < 100 THEN ROUND(MIN(v.don_gia)*(1-MAX(promo.sale)/100),0) ELSE MIN(v.don_gia) END don_gia,
            CASE WHEN MAX(promo.sale) > 0 AND MAX(promo.sale) < 100 THEN MIN(v.don_gia) ELSE NULL END gia_goc,
            MAX(promo.sale) sale, COALESCE(MAX(sold.sold_units),0) sold_units,
            (SELECT h.duong_dan FROM hinhanh h WHERE h.ma_san_pham=p.ma_san_pham ORDER BY h.ma_anh LIMIT 1) hinh_anh,
            (SELECT h.duong_dan FROM hinhanh h WHERE h.ma_san_pham=p.ma_san_pham ORDER BY h.ma_anh LIMIT 1,1) hinh_anh_phu,
            (SELECT GROUP_CONCAT(DISTINCT kt.ten_kich_thuoc ORDER BY kt.ma_kich_thuoc SEPARATOR '|') FROM chitietsanpham vs JOIN kichthuoc kt ON kt.ma_kich_thuoc=vs.ma_kich_thuoc WHERE vs.ma_san_pham=p.ma_san_pham AND (vs.tinh_trang IS NULL OR vs.tinh_trang='DANG_BAN')) sizes,
            (SELECT GROUP_CONCAT(DISTINCT CONCAT(m.ma_mau,':',m.ten_mau) ORDER BY m.ma_mau SEPARATOR '|') FROM chitietsanpham vc JOIN mau m ON m.ma_mau=vc.ma_mau WHERE vc.ma_san_pham=p.ma_san_pham AND (vc.tinh_trang IS NULL OR vc.tinh_trang='DANG_BAN')) product_colors
            FROM sanpham p LEFT JOIN chitietsanpham v ON v.ma_san_pham=p.ma_san_pham AND (v.tinh_trang IS NULL OR v.tinh_trang='DANG_BAN')
            LEFT JOIN (SELECT km.ma_san_pham,MAX(km.sale) sale FROM chitietkhuyenmai km JOIN khuyenmai k ON k.ma_khuyen_mai=km.ma_khuyen_mai WHERE km.sale > 0 AND km.sale < 100 AND (k.ngay_bat_dau IS NULL OR k.ngay_bat_dau<=NOW()) AND (k.ngay_ket_thuc IS NULL OR k.ngay_ket_thuc>=NOW()) GROUP BY km.ma_san_pham) promo ON promo.ma_san_pham=p.ma_san_pham
            LEFT JOIN (SELECT cts.ma_san_pham,SUM(ctd.so_luong) sold_units FROM chitietdonhang ctd JOIN chitietsanpham cts ON cts.id=ctd.chi_tiet_san_pham_id GROUP BY cts.ma_san_pham) sold ON sold.ma_san_pham=p.ma_san_pham
            WHERE $whereSql GROUP BY p.ma_san_pham,p.ten_san_pham,p.ma_danh_muc ORDER BY $orderBy LIMIT :limit OFFSET :offset";
        $stmt = $pdo->prepare($sql);
        foreach ($params as $key => $value) $stmt->bindValue(':' . $key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        $stmt->bindValue(':limit', $pageSize, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $exception) {
        $dbError = true;
    }
}
$totalPages = max(1, (int) ceil($totalProducts / $pageSize));
$queryString = static function (array $changes = []) use ($query, $selectedCategories, $selectedSizes, $selectedColors, $priceRange, $sort, $saleOnly): string {
    $state = ['q' => $query, 'category' => $selectedCategories, 'size' => $selectedSizes, 'color' => $selectedColors, 'price' => $priceRange, 'sort' => $sort, 'sale' => $saleOnly ? 'true' : ''];
    foreach ($changes as $key => $value) $state[$key] = $value;
    return '?' . http_build_query(array_filter($state, static fn ($value) => $value !== '' && $value !== []));
};
$colorHexById = [
    1 => '#D3D3D3', 2 => '#111111', 3 => '#0A192F', 4 => '#FFFFFF', 5 => '#F5F2EB', 6 => '#D8CFC2',
    7 => '#4A4A4A', 8 => '#C48B7F', 9 => '#5B9BD5', 10 => '#C69C72', 11 => '#EAE0C8', 12 => '#A3A89B',
    13 => '#6E7364', 14 => 'linear-gradient(135deg,#FFFFFF 0 48%,#1B2A4A 52% 100%)',
    15 => 'linear-gradient(135deg,#111111 0 48%,#FFFFFF 52% 100%)', 16 => '#795548', 17 => '#808080', 18 => '#1B2A4A',
    19 => '#3B5266', 20 => '#0A192F', 21 => '#3B4D2B', 22 => '#556B2F', 23 => '#6C8EAD', 24 => '#B8AFA2',
    25 => '#9EC5E8', 26 => '#0A192F', 27 => '#D8C3A5', 28 => '#5C768D', 29 => '#7A94AB', 30 => '#8C8265',
    31 => '#B88B5A', 32 => '#B5ABA0', 33 => '#4A2C18', 34 => 'linear-gradient(135deg,#C69C72 0 48%,#111111 52% 100%)',
];
$eColor = static fn (int $colorId): string => $colorHexById[$colorId] ?? '#808080';
$categoryNamesById = [];
foreach ($categories as $category) $categoryNamesById[(int) $category['ma_danh_muc']] = (string) $category['ten_danh_muc'];
$sizeNamesById = [];
foreach ($sizes as $size) $sizeNamesById[(int) $size['ma_kich_thuoc']] = (string) $size['ten_kich_thuoc'];
$colorNamesById = [];
foreach ($colors as $color) $colorNamesById[(int) $color['ma_mau']] = (string) $color['ten_mau'];
$pageHeading = 'Sản phẩm mới';
$pageBanner = 'new_items.webp';
if ($saleOnly) {
    $pageHeading = 'Danh mục Sale';
    $pageBanner = 'hero-sale.webp';
} elseif (isset($categoryMenus[$selectedGroup])) {
    $pageHeading = $categoryMenus[$selectedGroup]['title'];
    $pageBanner = match ($selectedGroup) {
        'ao-nam' => 'ao_nam.webp',
        'quan-nam' => 'quan_nam.webp',
        default => 'new_items.webp',
    };
} elseif (count($selectedCategories) === 1 && isset($categoryNamesById[$selectedCategories[0]])) {
    $pageHeading = $categoryNamesById[$selectedCategories[0]];
    $categoryBannerById = [
        1 => 'ao_polo.webp',
        2 => 'ao_somi.webp',
        3 => 'ao_thun.webp',
        4 => 'quan_au.webp',
        5 => 'quan_kaki.webp',
        6 => 'quan_jeans.webp',
        7 => 'quan_short.webp',
        8 => 'hero-look-2.jpg',
    ];
    $pageBanner = $categoryBannerById[$selectedCategories[0]] ?? 'new_items.webp';
}
?>
<!doctype html><html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= $e($pageHeading) ?> | TORANO</title><link rel="stylesheet" href="<?= $e($appBase) ?>/assets/home.css?v=20261209-merge"><link rel="stylesheet" href="<?= $e($appBase) ?>/assets/auth.css?v=20261208-menu"><link rel="stylesheet" href="<?= $e($appBase) ?>/assets/products-list.css?v=20261208-menu"></head><body>
<?php require dirname(__DIR__) . '/partials/header.php'; ?>
<main class="listing-page"><a class="listing-banner" href="#catalog"><img src="<?= $e($appBase) ?>/assets/banners/<?= $e($pageBanner) ?>" alt="<?= $e($pageHeading) ?> TORANO" fetchpriority="high"></a><div class="listing-breadcrumb"><a href="<?= $e($appBase) ?>/">Trang chủ</a> › Danh mục › <?= $e($pageHeading) ?></div>
<?php if ($dbError || !$pdo): ?><p class="listing-message">Không kết nối được cơ sở dữ liệu sản phẩm.</p><?php else: ?>
<form class="listing-layout" id="catalog" method="get" action="<?= $e($appBase) ?>/san-pham"><?php if ($saleOnly): ?><input type="hidden" name="sale" value="true"><?php endif; ?><aside class="listing-filters"><section class="filter-block"><h2>LOẠI SẢN PHẨM</h2><label class="filter-search"><input name="q" value="<?= $e($query) ?>" placeholder="Tìm sản phẩm"><button type="submit" aria-label="Tìm">⌕</button></label><div class="filter-scroll"><?php foreach ($categories as $category): ?><label class="check-option"><input type="checkbox" name="category[]" value="<?= (int) $category['ma_danh_muc'] ?>" <?= in_array((int) $category['ma_danh_muc'], $selectedCategories, true) ? 'checked' : '' ?>><span><?= $e($category['ten_danh_muc']) ?></span></label><?php endforeach; ?></div></section>
<section class="filter-block"><h2>KÍCH CỠ</h2><div class="size-options"><?php foreach ($sizes as $size): ?><label><input type="checkbox" name="size[]" value="<?= (int) $size['ma_kich_thuoc'] ?>" <?= in_array((int) $size['ma_kich_thuoc'], $selectedSizes, true) ? 'checked' : '' ?>><span><?= $e($size['ten_kich_thuoc']) ?></span></label><?php endforeach; ?></div></section>
<section class="filter-block"><h2>MÀU SẮC</h2><div class="color-options"><?php foreach ($colors as $color): $colorId = (int) $color['ma_mau']; ?><label title="<?= $e($color['ten_mau']) ?>"><input type="checkbox" name="color[]" value="<?= $colorId ?>" <?= in_array($colorId, $selectedColors, true) ? 'checked' : '' ?>><i style="--swatch:<?= $e($eColor($colorId)) ?>"></i><span><?= $e($color['ten_mau']) ?></span></label><?php endforeach; ?></div></section>
<section class="filter-block"><h2>KHOẢNG GIÁ</h2><?php foreach ($priceRanges as $key => [$label]): ?><label class="check-option"><input type="radio" name="price" value="<?= $e($key) ?>" <?= $priceRange === $key ? 'checked' : '' ?>><span><?= $e($label) ?></span></label><?php endforeach; ?></section></aside>
<section class="listing-results" id="catalog-results"><div class="results-toolbar"><span><?= number_format($totalProducts) ?> sản phẩm</span><label>Sắp xếp: <select name="sort"><option value="newest" <?= $sort==='newest'?'selected':'' ?>>Mới nhất</option><option value="price-low" <?= $sort==='price-low'?'selected':'' ?>>Giá thấp đến cao</option><option value="price-high" <?= $sort==='price-high'?'selected':'' ?>>Giá cao đến thấp</option><option value="popular" <?= $sort==='popular'?'selected':'' ?>>Bán chạy nhất</option><option value="featured" <?= $sort==='featured'?'selected':'' ?>>Nổi bật</option></select></label></div>
<?php $hasActiveFilters = $query !== '' || $selectedCategories || $selectedSizes || $selectedColors || isset($priceRanges[$priceRange]); if ($hasActiveFilters): ?><div class="active-filters"><?php if ($query !== ''): ?><a class="filter-chip" href="<?= $e($queryString(['q'=>''])) ?>"><?= $e($query) ?><span>×</span></a><?php endif; ?><?php foreach ($selectedCategories as $id): if (!isset($categoryNamesById[$id])) continue; ?><a class="filter-chip" href="<?= $e($queryString(['category'=>array_values(array_diff($selectedCategories,[$id]))])) ?>"><?= $e($categoryNamesById[$id]) ?><span>×</span></a><?php endforeach; ?><?php foreach ($selectedSizes as $id): if (!isset($sizeNamesById[$id])) continue; ?><a class="filter-chip" href="<?= $e($queryString(['size'=>array_values(array_diff($selectedSizes,[$id]))])) ?>"><?= $e($sizeNamesById[$id]) ?><span>×</span></a><?php endforeach; ?><?php foreach ($selectedColors as $id): if (!isset($colorNamesById[$id])) continue; ?><a class="filter-chip" href="<?= $e($queryString(['color'=>array_values(array_diff($selectedColors,[$id]))])) ?>"><?= $e($colorNamesById[$id]) ?><span>×</span></a><?php endforeach; ?><?php if (isset($priceRanges[$priceRange])): ?><a class="filter-chip" href="<?= $e($queryString(['price'=>''])) ?>"><?= $e($priceRanges[$priceRange][0]) ?><span>×</span></a><?php endif; ?><a class="filter-chip filter-chip-clear" href="<?= $e($appBase) ?>/san-pham">Xóa tất cả <span>×</span></a></div><?php endif; ?><div class="product-grid listing-product-grid">
<?php foreach ($products as $product): $img = trim((string) ($product['hinh_anh'] ?? '')); $secondary = trim((string) ($product['hinh_anh_phu'] ?? '')); $img = $img !== '' && $img[0] !== '/' && !preg_match('~^(https?:)?//~i',$img) ? $appBase . '/' . ltrim($img,'/') : $img; $secondary = $secondary !== '' && $secondary[0] !== '/' && !preg_match('~^(https?:)?//~i',$secondary) ? $appBase . '/' . ltrim($secondary,'/') : $secondary; $productUrl = $appBase . '/san-pham/' . (int) $product['ma_san_pham']; $productSizes = array_filter(array_map('trim', explode('|', (string) $product['sizes']))); $productColors = array_slice(array_filter(explode('|', (string) $product['product_colors'])), 0, 6); $sale = (float) ($product['sale'] ?? 0); ?>
<article class="product-card" data-product-url="<?= $e($productUrl) ?>" role="link" tabindex="0" aria-label="Xem <?= $e($product['ten_san_pham']) ?>"><a class="product-image" href="<?= $e($productUrl) ?>"><?php if ($img): ?><img class="primary-image" src="<?= $e($img) ?>" alt="<?= $e($product['ten_san_pham']) ?>" loading="lazy"><?php else: ?><span class="image-placeholder">TORANO</span><?php endif; ?><?php if ($secondary): ?><img class="secondary-image" src="<?= $e($secondary) ?>" alt="" loading="lazy"><?php endif; ?><span class="listing-new-badge">HÀNG MỚI</span><?php if ($sale > 0): ?><span class="product-badge product-badge-sale">−<?= $e(rtrim(rtrim((string) $sale, '0'), '.')) ?>%</span><?php endif; ?><span class="quick-view"><span>THÊM NHANH · CHỌN SIZE</span><span class="quick-sizes"><?php foreach (array_slice($productSizes,0,5) as $sizeName): ?><span><?= $e($sizeName) ?></span><?php endforeach; ?></span></span></a><a class="product-name" href="<?= $e($productUrl) ?>"><?= $e($product['ten_san_pham']) ?></a><div class="product-price<?= $sale>0?' has-sale':'' ?>"><strong><?= $money($product['don_gia']) ?></strong><?php if ($product['gia_goc']): ?><del><?= $money($product['gia_goc']) ?></del><?php endif; ?></div><div class="listing-colors"><?php foreach ($productColors as $encoded): [$colorId,$colorName] = array_pad(explode(':',$encoded,2),2,''); ?><i title="<?= $e($colorName) ?>" style="--swatch:<?= $e($eColor((int) $colorId)) ?>"></i><?php endforeach; ?></div></article><?php endforeach; ?>
</div><?php if (!$products): ?><p class="listing-message">Không tìm thấy sản phẩm phù hợp.</p><?php endif; ?>
<?php if ($totalPages > 1): ?><nav class="pagination" aria-label="Phân trang"><?php if ($page > 1): ?><a href="<?= $e($queryString(['page'=>$page-1])) ?>">‹</a><?php endif; ?><?php for ($n=1;$n<=$totalPages;$n++): if ($n===1||$n===$totalPages||abs($n-$page)<=1): ?><a class="<?= $n===$page?'is-current':'' ?>" href="<?= $e($queryString(['page'=>$n])) ?>"><?= $n ?></a><?php elseif (abs($n-$page)===2): ?><span>…</span><?php endif; endfor; ?><?php if ($page < $totalPages): ?><a href="<?= $e($queryString(['page'=>$page+1])) ?>">›</a><?php endif; ?></nav><?php endif; ?></section></form><?php endif; ?></main>
<script src="<?= $e($appBase) ?>/assets/home.js?v=20261209-merge" defer></script></body></html>

