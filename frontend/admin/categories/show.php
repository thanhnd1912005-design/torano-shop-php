<?php

declare(strict_types=1);

$e = static fn ($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$base = $appBase ?? '';
$activeAdminPage = 'categories';
$categoryListQuery = ['q' => $query, 'sort' => $sortFilter, 'page' => $page];
if ($query === '') unset($categoryListQuery['q']);
if ($sortFilter === 'id_asc') unset($categoryListQuery['sort']);
if ($page === 1) unset($categoryListQuery['page']);
$categoryListQueryString = $categoryListQuery !== [] ? '?' . http_build_query($categoryListQuery) : '';
$categoryListUrl = $base . '/admin/danh-muc' . $categoryListQueryString;
$categoryEditUrl = $base . '/admin/danh-muc/' . (int) $categoryViewing['ma_danh_muc'] . '/sua' . $categoryListQueryString;
$categoryViewImage = $categoryViewing['image_url'] !== ''
    ? $categoryViewing['image_url']
    : $base . '/assets/banners/' . $categoryViewing['image_file'];
$topbarBreadcrumb = 'HỆ THỐNG QUẢN TRỊ <b>/</b> <a href="' . $e($categoryListUrl) . '">QUẢN LÝ DANH MỤC</a> <b>/</b> CHI TIẾT DANH MỤC';
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Chi tiết danh mục | TORANO</title>
    <link rel="stylesheet" href="<?= $e($base) ?>/assets/auth.css?v=20261204">
    <link rel="stylesheet" href="<?= $e($base) ?>/assets/admin-products.css?v=20261210">
    <style>
        .category-detail-summary{display:grid;grid-template-columns:180px minmax(0,1fr);gap:22px;align-items:center;margin-bottom:24px;padding:20px;border:1px solid #e4e2dd;border-radius:14px;background:#fff}
        .category-detail-image{width:180px;height:135px;object-fit:cover;border:1px solid #e4e2dd;border-radius:9px;background:#fff}
        .category-detail-info{display:grid;gap:10px}
        .category-detail-info h1{margin:0;font-size:24px}
        .category-detail-badges{display:flex;flex-wrap:wrap;gap:8px;align-items:center}
        .category-products-heading{margin:0 0 14px}
        .category-products-heading h2{margin:0;font-size:17px}
        @media(max-width:600px){.category-detail-summary{grid-template-columns:1fr}.category-detail-image{width:100%;height:190px}}
    </style>
</head>
<body class="ap-body">
    <?php require dirname(__DIR__) . '/partials/sidebar.php'; ?>
    <main class="ap-main">
        <?php require dirname(__DIR__) . '/partials/topbar.php'; ?>
        <section class="ap-content">
            <div class="ap-title-row">
                <div><h1>Chi tiết danh mục</h1></div>
                <div class="ap-title-actions">
                    <a class="ap-button" href="<?= $e($categoryListUrl) ?>">← QUAY LẠI DANH SÁCH</a>
                    <a class="ap-button ap-button-gold" href="<?= $e($categoryEditUrl) ?>">SỬA DANH MỤC</a>
                </div>
            </div>

            <section class="category-detail-summary">
                <img class="category-detail-image" src="<?= $e($categoryViewImage) ?>" alt="<?= $e($categoryViewing['ten_danh_muc']) ?>">
                <div class="category-detail-info">
                    <span class="ap-id">Mã danh mục #<?= (int) $categoryViewing['ma_danh_muc'] ?></span>
                    <h1><?= $e($categoryViewing['ten_danh_muc']) ?></h1>
                    <span class="ap-tag ap-tag-cat"><?= $e($categoryViewing['store_group']) ?></span>
                    <div class="category-detail-badges">
                        <span class="ap-status <?= $categoryViewing['is_hidden'] ? 'inactive' : 'active' ?>"><?= $categoryViewing['is_hidden'] ? 'Ngừng sử dụng' : 'Đang sử dụng' ?></span>
                        <span class="ap-variant-count"><?= number_format($categoryViewTotalProducts) ?> sản phẩm</span>
                    </div>
                </div>
            </section>

            <div class="ap-panel">
                <div class="ap-panel-head category-products-heading">
                    <h2>Danh sách sản phẩm trong danh mục</h2>
                    <span class="ap-result"><?= number_format($categoryViewTotalProducts) ?> sản phẩm</span>
                </div>
                <div class="ap-table-wrap">
                    <table class="ap-table">
                        <thead><tr><th>MÃ</th><th>TÊN SẢN PHẨM</th><th>THƯƠNG HIỆU</th><th>BIẾN THỂ</th><th>TỒN KHO</th><th>TRẠNG THÁI</th></tr></thead>
                        <tbody>
                        <?php if (!$categoryViewProducts): ?>
                            <tr><td colspan="6" class="ap-empty">Danh mục chưa có sản phẩm.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($categoryViewProducts as $viewProduct): $viewProductActive = ($viewProduct['tinh_trang'] ?? null) !== 'NGUNG_KINH_DOANH'; ?>
                            <tr>
                                <td class="ap-id">#<?= (int) $viewProduct['ma_san_pham'] ?></td>
                                <td><a href="<?= $e($base) ?>/admin/san-pham/<?= (int) $viewProduct['ma_san_pham'] ?>"><strong><?= $e($viewProduct['ten_san_pham']) ?></strong></a></td>
                                <td><?= $e($viewProduct['thuong_hieu'] ?: 'TORANO') ?></td>
                                <td><span class="ap-variant-count"><?= (int) $viewProduct['variant_count'] ?> biến thể</span></td>
                                <td><?= number_format((int) $viewProduct['total_stock']) ?></td>
                                <td><span class="ap-status <?= $viewProductActive ? 'active' : 'inactive' ?>"><?= $viewProductActive ? 'Đang bán' : 'Ngừng bán' ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php if ($categoryViewTotalPages > 1): ?>
                <footer class="ap-pagination">
                    <span>Đang xem <?= (($categoryViewPage - 1) * $categoryViewPerPage) + 1 ?>–<?= min($categoryViewPage * $categoryViewPerPage, $categoryViewTotalProducts) ?> của <?= number_format($categoryViewTotalProducts) ?> sản phẩm</span>
                    <div>
                        <?php for ($viewPage = max(1, $categoryViewPage - 2); $viewPage <= min($categoryViewTotalPages, $categoryViewPage + 2); $viewPage++):
                            $viewQuery = $categoryListQuery + ['products_page' => $viewPage];
                        ?>
                            <a class="<?= $viewPage === $categoryViewPage ? 'selected' : '' ?>" href="<?= $e($base) ?>/admin/danh-muc/<?= (int) $categoryViewing['ma_danh_muc'] ?>?<?= $e(http_build_query($viewQuery)) ?>"><?= $viewPage ?></a>
                        <?php endfor; ?>
                    </div>
                </footer>
                <?php endif; ?>
            </div>
        </section>
    </main>
</body>
</html>
