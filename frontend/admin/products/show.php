<?php

declare(strict_types=1);

$e = static fn ($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$base = $appBase ?? '';
$activeAdminPage = 'products';
$topbarBreadcrumb = 'HỆ THỐNG QUẢN TRỊ <b>/</b> <a href="' . $e($base) . '/admin/san-pham">QUẢN LÝ SẢN PHẨM</a>';
$activeVariants = array_values(array_filter($product['variants'], static fn ($v): bool => ($v['tinh_trang'] ?? null) !== 'NGUNG_KINH_DOANH'));
$stock = array_sum(array_map(static fn ($v): int => (int) ($v['so_luong_ton'] ?? 0), $activeVariants));
$prices = array_values(array_filter(array_map(static fn ($v) => $v['don_gia'] === null ? null : (float) $v['don_gia'], $activeVariants), static fn ($v) => $v !== null));
$isProductActive = ($product['tinh_trang'] ?? 'DANG_BAN') !== 'NGUNG_KINH_DOANH';
$variantCount = count($product['variants']);
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Chi tiết sản phẩm | TORANO</title>
    <link rel="stylesheet" href="<?= $e($base) ?>/assets/auth.css?v=20261204">
    <link rel="stylesheet" href="<?= $e($base) ?>/assets/admin-products.css?v=20261210">
</head>
<body class="ap-body">
    <?php require dirname(__DIR__) . '/partials/sidebar.php'; ?>
    <main class="ap-main">
        <?php require dirname(__DIR__) . '/partials/topbar.php'; ?>

        <section class="ap-content">
            <div class="ap-detail-modal">
                <header class="ap-detail-header">
                    <div class="ap-detail-header-title">
                        <span>CHI TIẾT SẢN PHẨM</span>
                        <span class="ap-id">#<?= (int) $product['ma_san_pham'] ?></span>
                        <span class="ap-status <?= $isProductActive ? 'active' : 'inactive' ?>"><?= $isProductActive ? 'Đang bán' : 'Ngừng kinh doanh' ?></span>
                    </div>
                    <a class="ap-close-btn" href="<?= $e($base) ?>/admin/san-pham" aria-label="Đóng">×</a>
                </header>

                <div class="ap-detail-body">
                    <div class="ap-detail-top">
                        <div>
                            <div class="ap-detail-image">
                                <?php if (!empty($product['images'][0]['duong_dan'])): ?>
                                    <img src="<?= $e($product['images'][0]['duong_dan']) ?>" alt="<?= $e($product['ten_san_pham']) ?>">
                                <?php else: ?>
                                    <span>TORANO</span>
                                <?php endif; ?>
                            </div>
                            <?php if (count($product['images']) > 1): ?>
                                <div class="ap-image-list">
                                    <?php foreach (array_slice($product['images'], 1) as $image): ?>
                                        <img src="<?= $e($image['duong_dan']) ?>" alt="" loading="lazy">
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="ap-detail-info">
                            <h1><?= $e($product['ten_san_pham']) ?></h1>
                            <div class="ap-detail-meta">
                                <span>DANH MỤC: <span class="ap-tag ap-tag-cat"><?= $e($product['ten_danh_muc']) ?></span></span>
                                <span>THƯƠNG HIỆU: <strong><?= $e($product['thuong_hieu'] ?: 'TORANO') ?></strong></span>
                                <span>MÃ QUẢN TRỊ: <strong class="ap-id">#<?= (int) $product['ma_san_pham'] ?></strong></span>
                            </div>

                            <div class="ap-stats ap-detail-stats">
                                <article>
                                    <strong><?= count($activeVariants) ?></strong>
                                    <span>Biến thể màu sắc &amp; size</span>
                                </article>
                                <article>
                                    <strong><?= number_format($stock) ?></strong>
                                    <span>Tổng sản phẩm tồn kho</span>
                                </article>
                                <article class="ap-detail-price-box">
                                    <strong class="ap-price-stat">
                                        <?= $prices ? number_format(min($prices), 0, ',', '.') . ' ₫' : '—' ?><?= count(array_unique($prices)) > 1 ? ' – ' . number_format(max($prices), 0, ',', '.') . ' ₫' : '' ?>
                                    </strong>
                                    <span>Khoảng giá niêm yết</span>
                                </article>
                            </div>

                            <div class="ap-description">
                                <b>MÔ TẢ SẢN PHẨM</b>
                                <p><?= nl2br($e(trim((string) $product['mo_ta']) ?: 'Chưa có mô tả.')) ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="ap-detail-variants">
                        <div class="ap-panel-head">
                            <h2>DANH SÁCH BIẾN THỂ CHI TIẾT (<?= $variantCount ?>)</h2>
                            <a class="ap-button ap-button-gold" href="<?= $e($base) ?>/admin/san-pham/<?= (int) $product['ma_san_pham'] ?>/sua">+ THÊM BIẾN THỂ MỚI</a>
                        </div>
                        <div class="ap-table-wrap ap-detail-table-wrap">
                            <table class="ap-table" id="detail-variants-table">
                                <thead>
                                    <tr>
                                        <th>MÃ BIẾN THỂ</th>
                                        <th>MÀU SẮC</th>
                                        <th>KÍCH THƯỚC</th>
                                        <th>TỒN KHO</th>
                                        <th>ĐƠN GIÁ BÁN</th>
                                        <th>TRẠNG THÁI</th>
                                        <th style="text-align:right">THAO TÁC</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($product['variants'] as $variant): $active = ($variant['tinh_trang'] ?? null) !== 'NGUNG_KINH_DOANH'; ?>
                                        <tr>
                                            <td class="ap-id">#<?= (int) $variant['id'] ?></td>
                                            <td><?= $e($variant['ten_mau']) ?></td>
                                            <td><span class="ap-size-pill"><?= $e($variant['ten_kich_thuoc']) ?></span></td>
                                            <td><span class="ap-stock-pill"><?= number_format((int) $variant['so_luong_ton']) ?></span></td>
                                            <td><strong><?= $variant['don_gia'] === null ? '—' : number_format((float) $variant['don_gia'], 0, ',', '.') . ' ₫' ?></strong></td>
                                            <td><span class="ap-status <?= $active ? 'active' : 'inactive' ?>"><?= $active ? 'Đang bán' : 'Ngừng bán' ?></span></td>
                                            <td style="text-align:right"><a class="ap-mini gold" href="<?= $e($base) ?>/admin/san-pham/<?= (int) $product['ma_san_pham'] ?>/sua">SỬA</a></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <footer class="ap-detail-footer">
                    <a class="ap-button" href="<?= $e($base) ?>/san-pham/<?= (int) $product['ma_san_pham'] ?>" target="_blank" rel="noopener">XEM TRÊN WEBSITE ↗</a>
                    <div class="ap-title-actions">
                        <a class="ap-button ap-button-gold" href="<?= $e($base) ?>/admin/san-pham/<?= (int) $product['ma_san_pham'] ?>/sua">SỬA SẢN PHẨM</a>
                        <a class="ap-button" href="<?= $e($base) ?>/admin/san-pham">ĐÓNG</a>
                    </div>
                </footer>
            </div>
        </section>
    </main>
</body>
</html>
