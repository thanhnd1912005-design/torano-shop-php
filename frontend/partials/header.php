<?php

declare(strict_types=1);

$headerProjectRoot = dirname(__DIR__, 2);
if (!class_exists(\Torano\Auth\Auth::class, false)) {
    require_once $headerProjectRoot . '/backend/src/Auth/Auth.php';
}
if (!class_exists(\Torano\Cart\Cart::class, false)) {
    require_once $headerProjectRoot . '/backend/src/Cart/Cart.php';
}

$headerBase = rtrim((string) ($appBase ?? ''), '/\\');
$headerHomeUrl = $headerBase . '/';
$headerUser = isset($currentUser) ? $currentUser : \Torano\Auth\Auth::user();
$headerSearchQuery = trim((string) ($_GET['q'] ?? ''));
$headerEsc = static fn ($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');

if (!isset($storefrontGroups) || !is_array($storefrontGroups)) {
    require_once $headerProjectRoot . '/backend/src/Category/AdminCategoryRepository.php';
    $storefrontGroups = [];
    try {
        if (isset($pdo) && $pdo instanceof \PDO) {
            $storefrontGroups = \Torano\Category\AdminCategoryRepository::storefrontNavigation($pdo);
        } elseif (isset($connectDatabase) && is_callable($connectDatabase)) {
            $storefrontGroups = \Torano\Category\AdminCategoryRepository::storefrontNavigation($connectDatabase());
        }
    } catch (\Throwable $exception) {
        // Keep the existing navigation fallback available if category data cannot be loaded.
    }
}

$headerCategoryMenus = [
    'ao-nam' => ['label' => 'ÁO NAM', 'ids' => [1, 3, 2, 8]],
    'quan-nam' => ['label' => 'QUẦN NAM', 'ids' => [4, 5, 6, 7]],
    'phu-kien' => ['label' => 'PHỤ KIỆN', 'ids' => [9]],
];
$headerCategoryImagesById = [
    1 => 'cat_ao_polo.webp',
    2 => 'cat_ao_so_mi.webp',
    3 => 'cat_ao_thun.webp',
    4 => 'cat_quan_au.webp',
    5 => 'cat_quan_kaki.webp',
    6 => 'cat_quan_jean.webp',
    7 => 'cat_quan_short.webp',
    8 => 'cat_ao_khoac.webp',
    9 => 'cat_ao_blazer.webp',
];
foreach ($headerCategoryImagesById as $headerCategoryId => $headerCategoryImage) {
    $headerCategoryImagesById[$headerCategoryId] = $headerBase . '/assets/banners/' . $headerCategoryImage;
}
if (isset($storefrontGroups) && is_array($storefrontGroups)) {
    foreach ($storefrontGroups as $headerGroupKey => $headerGroup) {
        $visibleHeaderCategories = array_values(array_filter(
            $headerGroup['categories'],
            static fn (array $category): bool => empty($category['is_hidden'])
        ));
        if ($visibleHeaderCategories === []) {
            unset($headerCategoryMenus[$headerGroupKey]);
            continue;
        }
        $headerCategoryMenus[$headerGroupKey] = [
            'label' => $headerGroup['label'],
            'title' => $headerGroup['title'],
            'ids' => array_column($visibleHeaderCategories, 'id'),
        ];
        foreach ($visibleHeaderCategories as $headerCategory) {
            $headerCategoryImagesById[$headerCategory['id']] = $headerCategory['image_url'] !== ''
                ? $headerCategory['image_url']
                : $headerBase . '/assets/banners/' . $headerCategory['image_file'];
        }
    }
}
$headerDefaultCategoryNames = [
    1 => 'Áo Polo',
    2 => 'Áo Sơ Mi',
    3 => 'Áo Thun',
    4 => 'Quần Âu',
    5 => 'Quần Kaki & Khác',
    6 => 'Quần Jeans',
    7 => 'Quần Shorts',
    8 => 'Áo Khoác & Áo Thu Đông',
    9 => 'Phụ Kiện',
];

$headerCategoryNamesById = [];
if (isset($categoryNamesById) && is_array($categoryNamesById) && $categoryNamesById !== []) {
    foreach ($categoryNamesById as $headerCategoryId => $headerCategoryName) {
        $headerCategoryNamesById[(int) $headerCategoryId] = (string) $headerCategoryName;
    }
} elseif (isset($menuCategories) && is_array($menuCategories) && $menuCategories !== []) {
    foreach ($menuCategories as $headerMenuCategory) {
        if (isset($headerMenuCategory['ma_danh_muc'], $headerMenuCategory['ten_danh_muc'])) {
            $headerCategoryNamesById[(int) $headerMenuCategory['ma_danh_muc']] = (string) $headerMenuCategory['ten_danh_muc'];
        }
    }
} elseif (isset($pdo) && $pdo instanceof \PDO) {
    try {
        $headerCategoryRows = $pdo->query('SELECT ma_danh_muc, ten_danh_muc FROM danhmuc ORDER BY ma_danh_muc')->fetchAll(\PDO::FETCH_ASSOC);
        foreach ($headerCategoryRows as $headerMenuCategory) {
            $headerCategoryNamesById[(int) $headerMenuCategory['ma_danh_muc']] = (string) $headerMenuCategory['ten_danh_muc'];
        }
    } catch (\Throwable $exception) {
        // Fallback category names below keep navigation available.
    }
} elseif (isset($connectDatabase) && is_callable($connectDatabase)) {
    try {
        $headerPdo = $connectDatabase();
        if ($headerPdo instanceof \PDO) {
            $headerCategoryRows = $headerPdo->query('SELECT ma_danh_muc, ten_danh_muc FROM danhmuc ORDER BY ma_danh_muc')->fetchAll(\PDO::FETCH_ASSOC);
            foreach ($headerCategoryRows as $headerMenuCategory) {
                $headerCategoryNamesById[(int) $headerMenuCategory['ma_danh_muc']] = (string) $headerMenuCategory['ten_danh_muc'];
            }
        }
    } catch (\Throwable $exception) {
        // Fallback category names below keep navigation available.
    }
}

foreach ($headerDefaultCategoryNames as $headerDefaultId => $headerDefaultName) {
    if (!isset($headerCategoryNamesById[$headerDefaultId])) {
        $headerCategoryNamesById[$headerDefaultId] = $headerDefaultName;
    }
}
?>
<div class="announcement" aria-label="Ưu đãi TORANO"><div class="announcement-track"><?php for ($headerTicker = 0; $headerTicker < 4; $headerTicker++): ?><span>🚚 Freeship mọi đơn hàng</span><i>•</i><span>🔥 Voucher lớn · Sale giá độc quyền</span><i>•</i><span>↺ Đổi trả dễ dàng trong 7 ngày</span><i>•</i><?php endfor; ?></div></div>
<header class="site-header">
    <div class="header-main">
        <button class="icon-button menu-toggle" type="button" aria-label="Mở danh mục">☰</button>
        <a class="brand" href="<?= $headerEsc($headerHomeUrl) ?>">TORANO</a>
        <form class="search" action="<?= $headerEsc($headerBase) ?>/san-pham" method="get" data-suggest-url="<?= $headerEsc($headerBase) ?>/tim-kiem/goi-y" autocomplete="off"><input name="q" value="<?= $headerEsc($headerSearchQuery) ?>" placeholder="Bạn đang tìm gì..." aria-label="Tìm kiếm" aria-autocomplete="list"><button aria-label="Tìm kiếm"><svg viewBox="0 0 24 24"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg></button></form>
        <div class="header-actions"><?php if ($headerUser !== null && \Torano\Auth\Auth::isStaffOrAdmin()): ?><a class="header-admin-nav" href="<?= $headerEsc($headerBase) ?>/admin"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg><small><?= \Torano\Auth\Auth::isAdmin() ? 'Quản trị' : 'Vận hành' ?></small></a><?php endif; ?><a class="store-link" href="<?= $headerEsc($headerHomeUrl) ?>#store"><svg viewBox="0 0 24 24"><path d="M3 10h18M5 10v10h14V10M3 10l2-6h14l2 6M9 20v-6h6v6"/></svg><small>Cửa hàng</small></a><a href="<?= $headerEsc($headerBase) ?><?= $headerUser !== null ? '/tai-khoan' : '/dang-nhap' ?>" title="<?= $headerUser !== null ? $headerEsc($headerUser['ten_hien_thi'] ?? 'Tài khoản') : 'Đăng nhập' ?>"><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c.7-4 3.4-6 8-6s7.3 2 8 6"/></svg><small>Tài khoản</small></a><a href="<?= $headerEsc($headerBase) ?>/gio-hang"><span class="bag-icon"><svg viewBox="0 0 24 24"><path d="M4 8h16l-1.2 13H5.2L4 8Z"/><path d="M9 9V6a3 3 0 0 1 6 0v3"/></svg><b><?= \Torano\Cart\Cart::count() ?></b></span><small>Giỏ hàng</small></a></div>
    </div>
    <nav class="nav-row" aria-label="Điều hướng chính"><a href="<?= $headerEsc($headerBase) ?>/san-pham">SẢN PHẨM MỚI</a><a class="nav-sale" href="<?= $headerEsc($headerBase) ?>/danh-muc?sale=true">DANH MỤC SALE <em>−53%</em></a><?php foreach ($headerCategoryMenus as $headerGroup => $headerMenu): ?><div class="nav-menu"><a class="nav-menu-trigger" href="<?= $headerEsc($headerBase) ?>/danh-muc?nhom=<?= $headerEsc($headerGroup) ?>" aria-haspopup="true" aria-expanded="false" data-menu-trigger="<?= $headerEsc($headerGroup) ?>"><?= $headerEsc($headerMenu['label']) ?><svg class="nav-chevron" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></a></div><?php endforeach; ?><a href="<?= $headerEsc($headerBase) ?>/tin-tuc">TIN TỨC</a></nav>
    <div class="nav-mega" aria-label="Danh mục sản phẩm"><?php foreach ($headerCategoryMenus as $headerGroup => $headerMenu): ?><div class="nav-mega-panel" data-menu-panel="<?= $headerEsc($headerGroup) ?>" role="region" aria-label="<?= $headerEsc($headerMenu['label']) ?>"><div class="nav-mega-grid"><?php foreach ($headerMenu['ids'] as $headerCategoryId): if (!isset($headerCategoryNamesById[$headerCategoryId])) continue; ?><a class="nav-category-card" href="<?= $headerEsc($headerBase) ?>/san-pham?danhMuc=<?= (int) $headerCategoryId ?>"><img src="<?= $headerEsc($headerCategoryImagesById[$headerCategoryId] ?? $headerBase . '/assets/banners/cat_ao_blazer.webp') ?>" alt="" loading="lazy"><span><?= $headerEsc($headerCategoryNamesById[$headerCategoryId]) ?></span></a><?php endforeach; ?></div></div><?php endforeach; ?></div>
    <nav class="mobile-nav"><a href="<?= $headerEsc($headerBase) ?>/san-pham">Hàng mới</a><?php foreach ($headerCategoryMenus as $headerGroup => $headerMenu): ?><a href="<?= $headerEsc($headerBase) ?>/danh-muc?nhom=<?= $headerEsc($headerGroup) ?>"><?= $headerEsc($headerMenu['title'] ?? $headerMenu['label']) ?></a><?php endforeach; ?><a href="<?= $headerEsc($headerBase) ?>/danh-muc?sale=true">Giá tốt</a></nav>
</header>
