<?php

declare(strict_types=1);

$e = static fn ($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$base = $appBase ?? '';
$activeAdminPage = 'categories';
$topbarBreadcrumb = 'HỆ THỐNG QUẢN TRỊ <b>/</b> QUẢN LÝ DANH MỤC';
$categoryListQuery = [
    'q' => $query,
    'status' => $statusFilter,
    'store_group' => $storeGroupFilter,
    'sort' => $sortFilter,
    'page' => $page,
];
if ($query === '') unset($categoryListQuery['q']);
if ($statusFilter === '') unset($categoryListQuery['status']);
if ($storeGroupFilter === '') unset($categoryListQuery['store_group']);
if ($sortFilter === 'id_asc') unset($categoryListQuery['sort']);
if ($page === 1) unset($categoryListQuery['page']);
$categoryListQueryString = $categoryListQuery !== [] ? '?' . http_build_query($categoryListQuery) : '';
$categoryCardQuery = [
    'q' => $query !== '' ? $query : null,
    'store_group' => $storeGroupFilter !== '' ? $storeGroupFilter : null,
];
$categoryCardQuery = array_filter($categoryCardQuery, static fn ($value): bool => $value !== null);
$allCategoriesUrl = $base . '/admin/danh-muc' . ($categoryCardQuery !== [] ? '?' . http_build_query($categoryCardQuery) : '');
$activeCategoriesUrl = $base . '/admin/danh-muc?' . http_build_query($categoryCardQuery + ['status' => 'active']);
$inactiveCategoriesUrl = $base . '/admin/danh-muc?' . http_build_query($categoryCardQuery + ['status' => 'inactive']);
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Quản lý danh mục | TORANO</title>
    <link rel="stylesheet" href="<?= $e($base) ?>/assets/auth.css?v=20261204">
    <link rel="stylesheet" href="<?= $e($base) ?>/assets/admin-products.css?v=20261210">
</head>
<body class="ap-body">
    <?php require dirname(__DIR__) . '/partials/sidebar.php'; ?>
    <main class="ap-main">
        <?php require dirname(__DIR__) . '/partials/topbar.php'; ?>
        <section class="ap-content">
            <div class="ap-title-row">
                <div><h1>Quản lý danh mục</h1></div>
                <div class="ap-title-actions">
                    <a class="ap-button ap-button-gold" href="<?= $e($base) ?>/admin/danh-muc/them<?= $e($categoryListQueryString) ?>">
                        <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path d="M12 5v14M5 12h14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                        Thêm danh mục
                    </a>
                </div>
            </div>
            <?php if (is_string($toastMessage) && $toastMessage !== ''): ?>
                <div class="ap-alert success" role="status"><?= $e($toastMessage) ?></div>
            <?php endif; ?>
            <?php if (is_string($categoryError) && $categoryError !== ''): ?>
                <div class="ap-alert error" role="alert"><?= $e($categoryError) ?></div>
            <?php endif; ?>

            <div class="ap-stats ap-product-stats ap-category-stats">
                <a class="ap-stat-card ap-stat-gold<?= $statusFilter === '' ? ' is-active' : '' ?>" href="<?= $e($allCategoriesUrl) ?>">
                    <span class="ap-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg></span>
                    <div class="ap-stat-body"><span>Tổng danh mục</span><strong><?= number_format((int) $categorySummary['total']) ?></strong><small>Danh mục trong cửa hàng</small></div>
                </a>
                <a class="ap-stat-card ap-stat-green<?= $statusFilter === 'active' ? ' is-active' : '' ?>" href="<?= $e($activeCategoriesUrl) ?>">
                    <span class="ap-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 12l4 4L19 6"/></svg></span>
                    <div class="ap-stat-body"><span>Danh mục đang sử dụng</span><strong><?= number_format((int) $categorySummary['active']) ?></strong><small>Đang hiển thị trên cửa hàng</small></div>
                </a>
                <a class="ap-stat-card ap-stat-gray<?= $statusFilter === 'inactive' ? ' is-active' : '' ?>" href="<?= $e($inactiveCategoriesUrl) ?>">
                    <span class="ap-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M18 6L6 18M6 6l12 12"/></svg></span>
                    <div class="ap-stat-body"><span>Danh mục ngừng sử dụng</span><strong><?= number_format((int) $categorySummary['inactive']) ?></strong><small>Đang ẩn khỏi cửa hàng</small></div>
                </a>
                <article class="ap-stat-card ap-stat-blue">
                    <span class="ap-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="4" y="5" width="16" height="15" rx="2"/><path d="M8 5V3m8 2V3M4 10h16"/></svg></span>
                    <div class="ap-stat-body"><span>Sản phẩm đã phân loại</span><strong><?= number_format((int) $categorySummary['products']) ?></strong><small>Sản phẩm gắn danh mục</small></div>
                </article>
            </div>

            <form class="ap-filters" method="get" action="<?= $e($base) ?>/admin/danh-muc">
                <label class="ap-search">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
                    <input type="search" name="q" value="<?= $e($query) ?>" placeholder="Tìm theo tên danh mục...">
                </label>
                <select name="status" aria-label="Lọc theo trạng thái" onchange="this.form.submit()">
                    <option value="">Tất cả trạng thái</option>
                    <option value="active"<?= $statusFilter === 'active' ? ' selected' : '' ?>>Đang sử dụng</option>
                    <option value="inactive"<?= $statusFilter === 'inactive' ? ' selected' : '' ?>>Ngừng sử dụng</option>
                </select>
                <select name="store_group" aria-label="Lọc theo nhóm cửa hàng" onchange="this.form.submit()">
                    <option value="">Tất cả nhóm cửa hàng</option>
                    <?php foreach ($storeGroupOptions as $storeGroup): ?>
                        <option value="<?= $e($storeGroup) ?>"<?= $storeGroupFilter === $storeGroup ? ' selected' : '' ?>><?= $e($storeGroup) ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="sort" aria-label="Sắp xếp danh mục" onchange="this.form.submit()">
                    <option value="id_asc"<?= $sortFilter === 'id_asc' ? ' selected' : '' ?>>Mã danh mục tăng dần</option>
                    <option value="id_desc"<?= $sortFilter === 'id_desc' ? ' selected' : '' ?>>Mã danh mục giảm dần</option>
                    <option value="products_asc"<?= $sortFilter === 'products_asc' ? ' selected' : '' ?>>Số sản phẩm tăng dần</option>
                    <option value="products_desc"<?= $sortFilter === 'products_desc' ? ' selected' : '' ?>>Số sản phẩm giảm dần</option>
                </select>
                <?php if ($query !== '' || $statusFilter !== '' || $storeGroupFilter !== '' || $sortFilter !== 'id_asc'): ?><a class="ap-button" href="<?= $e($base) ?>/admin/danh-muc">Xóa lọc</a><?php endif; ?>
            </form>
            <p class="ap-result">Tìm thấy <strong><?= number_format($totalCategories) ?></strong> / <?= number_format((int) $categorySummary['total']) ?> danh mục</p>
            <div class="ap-table-wrap">
                <table class="ap-table">
                    <thead><tr><th>MÃ</th><th>HÌNH ẢNH</th><th>TÊN DANH MỤC</th><th>NHÓM CỬA HÀNG</th><th>SẢN PHẨM</th><th>TRẠNG THÁI</th><th style="text-align:right">THAO TÁC</th></tr></thead>
                    <tbody>
                    <?php if (!$categories): ?><tr><td colspan="7" class="ap-empty">Chưa có danh mục phù hợp.</td></tr><?php endif; ?>
                    <?php foreach ($categories as $category): ?>
                        <tr>
                            <td class="ap-id">#<?= (int) $category['ma_danh_muc'] ?></td>
                            <td><div class="ap-thumb"><img src="<?= $e($category['image_url'] !== '' ? $category['image_url'] : $base . '/assets/banners/' . $category['image_file']) ?>" alt="<?= $e($category['ten_danh_muc']) ?>" loading="lazy"></div></td>
                            <td><strong><?= $e($category['ten_danh_muc']) ?></strong></td>
                            <td><span class="ap-tag ap-tag-cat"><?= $e($category['parent_group']) ?></span></td>
                            <td><span class="ap-variant-count"><?= number_format((int) $category['product_count']) ?> sản phẩm</span></td>
                            <td><span class="ap-status <?= $category['is_hidden'] ? 'inactive' : 'active' ?>"><?= $category['is_hidden'] ? 'Ngừng sử dụng' : 'Đang sử dụng' ?></span></td>
                            <td>
                                <div class="ap-actions" style="justify-content:flex-end">
                                    <a class="ap-icon" title="Xem thông tin danh mục" aria-label="Xem thông tin danh mục <?= $e($category['ten_danh_muc']) ?>" href="<?= $e($base) ?>/admin/danh-muc/<?= (int) $category['ma_danh_muc'] ?><?= $e($categoryListQueryString) ?>">
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/><circle cx="12" cy="12" r="3"/></svg>
                                    </a>
                                    <a class="ap-mini gold" href="<?= $e($base) ?>/admin/danh-muc/<?= (int) $category['ma_danh_muc'] ?>/sua<?= $e($categoryListQueryString) ?>">Sửa</a>
                                    <form method="post" action="<?= $e($base) ?>/admin/danh-muc">
                                        <?= \Torano\Auth\Auth::csrfField() ?>
                                        <input type="hidden" name="action" value="set_visibility">
                                        <input type="hidden" name="id" value="<?= (int) $category['ma_danh_muc'] ?>">
                                        <input type="hidden" name="is_hidden" value="<?= $category['is_hidden'] ? '0' : '1' ?>">
                                        <input type="hidden" name="return_q" value="<?= $e($query) ?>">
                                        <input type="hidden" name="return_status" value="<?= $e($statusFilter) ?>">
                                        <input type="hidden" name="return_store_group" value="<?= $e($storeGroupFilter) ?>">
                                        <input type="hidden" name="return_sort" value="<?= $e($sortFilter) ?>">
                                        <input type="hidden" name="return_page" value="<?= (int) $page ?>">
                                        <button class="ap-mini <?= $category['is_hidden'] ? 'green-btn' : 'gold' ?>" type="submit"><?= $category['is_hidden'] ? 'Hiện' : 'Ẩn' ?></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <footer class="ap-pagination">
                <span>Đang xem <?= $totalCategories ? (($page - 1) * $perPage + 1) : 0 ?>–<?= min($page * $perPage, $totalCategories) ?> của <?= number_format($totalCategories) ?> danh mục</span>
                <div>
                    <?php
                    $categoryQuery = [
                        'q' => $query,
                        'status' => $statusFilter,
                        'store_group' => $storeGroupFilter,
                        'sort' => $sortFilter,
                    ];
                    if ($query === '') unset($categoryQuery['q']);
                    if ($statusFilter === '') unset($categoryQuery['status']);
                    if ($storeGroupFilter === '') unset($categoryQuery['store_group']);
                    if ($sortFilter === 'id_asc') unset($categoryQuery['sort']);
                    ?>
                    <?php if ($page > 1): ?>
                        <a href="?<?= $e(http_build_query($categoryQuery + ['page' => $page - 1])) ?>">Trước</a>
                    <?php endif; ?>
                    <?php for ($p = max(1, $page - 2); $p <= min($totalPages, $page + 2); $p++): ?>
                        <a class="<?= $p === $page ? 'selected' : '' ?>" href="?<?= $e(http_build_query($categoryQuery + ['page' => $p])) ?>"><?= $p ?></a>
                    <?php endfor; ?>
                    <?php if ($page < $totalPages): ?>
                        <a href="?<?= $e(http_build_query($categoryQuery + ['page' => $page + 1])) ?>">Sau</a>
                    <?php endif; ?>
                </div>
            </footer>
        </section>
    </main>
</body>
</html>
