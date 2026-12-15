<?php

declare(strict_types=1);

use Torano\Auth\Auth;

$e = static fn ($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$base = $appBase ?? '';
$activeAdminPage = 'home';
$topbarBreadcrumb = 'HỆ THỐNG QUẢN TRỊ <b>/</b> TRANG CHỦ';
$isAdmin = ($currentUser['loai_tai_khoan'] ?? '') === Auth::ROLE_ADMIN;
$userName = (string) ($currentUser['ten_hien_thi'] ?? 'Nhân viên');
$toastMessage = Auth::getFlash('toast');
$money = static fn ($value): string => number_format((float) $value, 0, ',', '.') . ' ₫';

$rawMaxRevenue = max([0.0, ...array_map(static fn ($day): float => (float) ($day['revenue'] ?? 0), $dashboardRevenue)]);
$maxRevenue = $rawMaxRevenue > 0 ? $rawMaxRevenue : 20000000.0;
$maxOrders = max([1, ...array_map(static fn ($day): int => (int) ($day['orders'] ?? 0), $dashboardRevenue)]);

$formatAxisTick = static function (float $val): string {
    if ($val <= 0) {
        return '0';
    }
    if ($val >= 1000000) {
        $m = $val / 1000000;
        return ($m == floor($m) ? number_format($m, 0, ',', '.') : number_format($m, 1, ',', '.')) . 'tr';
    }
    if ($val >= 1000) {
        return number_format($val / 1000, 0, ',', '.') . 'k';
    }
    return number_format($val, 0, ',', '.');
};

$chartLeft = 56;
$chartRight = 684;
$chartTop = 26;
$chartBottom = 180;
$chartHeight = $chartBottom - $chartTop;

$chartPoints = [];
$chartPointCount = count($dashboardRevenue);
foreach ($dashboardRevenue as $index => $day) {
    $x = $chartPointCount > 1 ? $chartLeft + ($index * ($chartRight - $chartLeft) / ($chartPointCount - 1)) : ($chartLeft + $chartRight) / 2;
    $revenueY = $chartBottom - (((float) ($day['revenue'] ?? 0) / $maxRevenue) * $chartHeight);
    $ordersY = $chartBottom - (((int) ($day['orders'] ?? 0) / $maxOrders) * $chartHeight);
    $chartPoints[] = ['x' => $x, 'revenueY' => $revenueY, 'ordersY' => $ordersY, 'day' => $day];
}

$buildSmoothPath = static function (array $points, string $yKey): string {
    $n = count($points);
    if ($n === 0) {
        return '';
    }
    if ($n === 1) {
        return 'M ' . number_format($points[0]['x'], 1, '.', '') . ' ' . number_format($points[0][$yKey], 1, '.', '');
    }
    $path = 'M ' . number_format($points[0]['x'], 1, '.', '') . ' ' . number_format($points[0][$yKey], 1, '.', '');
    for ($i = 0; $i < $n - 1; $i++) {
        $p0 = $points[$i];
        $p1 = $points[$i + 1];
        $cx = ($p0['x'] + $p1['x']) / 2;
        $path .= ' C ' . number_format($cx, 1, '.', '') . ' ' . number_format($p0[$yKey], 1, '.', '')
            . ', ' . number_format($cx, 1, '.', '') . ' ' . number_format($p1[$yKey], 1, '.', '')
            . ', ' . number_format($p1['x'], 1, '.', '') . ' ' . number_format($p1[$yKey], 1, '.', '');
    }
    return $path;
};

$revenuePath = $buildSmoothPath($chartPoints, 'revenueY');
$ordersPath = $buildSmoothPath($chartPoints, 'ordersY');
$revenueArea = '';
$ordersArea = '';
if ($chartPoints) {
    $firstX = number_format($chartPoints[0]['x'], 1, '.', '');
    $lastX = number_format($chartPoints[$chartPointCount - 1]['x'], 1, '.', '');
    $baseY = number_format($chartBottom, 1, '.', '');
    $revenueArea = $revenuePath . " L {$lastX} {$baseY} L {$firstX} {$baseY} Z";
    $ordersArea = $ordersPath . " L {$lastX} {$baseY} L {$firstX} {$baseY} Z";
}

$categoryTotal = array_sum(array_map(static fn ($category): float => (float) ($category['revenue'] ?? 0), $categoryRevenue));
$categoryPalette = ['#c58e42', '#1d8a70', '#6d7f8f', '#1c2b33', '#d4b378'];
$categorySegments = [];
$categoryOffset = 0.0;
$catCount = count($categoryRevenue);
foreach ($categoryRevenue as $index => $category) {
    $share = $categoryTotal > 0 ? (float) $category['revenue'] / $categoryTotal * 100 : 0;
    $end = $categoryOffset + $share;
    if ($catCount > 1 && $share > 1.2) {
        $categorySegments[] = $categoryPalette[$index % count($categoryPalette)] . ' '
            . number_format($categoryOffset, 2, '.', '') . '% '
            . number_format($end - 0.6, 2, '.', '') . '%';
        $categorySegments[] = '#ffffff '
            . number_format($end - 0.6, 2, '.', '') . '% '
            . number_format($end, 2, '.', '') . '%';
    } else {
        $categorySegments[] = $categoryPalette[$index % count($categoryPalette)] . ' '
            . number_format($categoryOffset, 2, '.', '') . '% '
            . number_format($end, 2, '.', '') . '%';
    }
    $categoryOffset = $end;
}
$categoryStyle = $categorySegments
    ? 'conic-gradient(from -90deg, ' . implode(', ', $categorySegments) . ')'
    : 'conic-gradient(#eceae6 0 100%)';

$orderStatuses = [
    'CHO_XAC_NHAN' => ['Chờ xác nhận', 'pending'],
    'DANG_XU_LY' => ['Đang xử lý', 'pending'],
    'DANG_GIAO' => ['Đang giao', 'done'],
    'HOAN_THANH' => ['Đã giao', 'done'],
    'DA_HUY' => ['Đã hủy', 'cancel'],
];
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#17181c">
    <title>Trang chủ quản trị | TORANO</title>
    <link rel="stylesheet" href="<?= $e($base) ?>/assets/auth.css?v=20261204">
    <link rel="stylesheet" href="<?= $e($base) ?>/assets/admin-products.css?v=20261210">
</head>
<body class="ap-body">
    <?php require __DIR__ . '/partials/sidebar.php'; ?>

    <main class="ap-main">
        <?php require __DIR__ . '/partials/topbar.php'; ?>

        <section class="ap-content">
            <?php if (!empty($toastMessage)): ?>
                <div class="ap-alert success" role="status"><?= $e($toastMessage) ?></div>
            <?php endif; ?>

            <div class="ap-dashboard-head">
                <div>
                    <h1>Trang chủ <?= $isAdmin ? 'Quản trị viên' : 'Nhân viên' ?></h1>
                </div>
                <div class="ap-dashboard-actions">
                    <a class="ap-button ap-button-gold" href="<?= $e($base) ?>/admin">↻ Làm mới</a>
                    <form action="<?= $e($base) ?>/dang-xuat" method="post">
                        <?= Auth::csrfField() ?>
                        <button class="ap-button" type="submit">Đăng xuất</button>
                    </form>
                </div>
            </div>

            <section class="ap-kpi" aria-label="Thống kê hệ thống">
                <div class="ap-stats ap-dashboard-stats">
                    <article class="ap-kpi-revenue">
                        <span class="ap-kpi-icon" aria-hidden="true">$</span>
                        <span>Doanh thu hôm nay</span>
                        <strong><?= $stats['donhang'] !== null ? $e($money($todayRevenue)) : '—' ?></strong>
                        <small class="ap-kpi-trend">Doanh thu từ đơn không bị hủy</small>
                    </article>
                    <article class="ap-kpi-orders">
                        <span class="ap-kpi-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><circle cx="9" cy="20" r="1.5"/><circle cx="17" cy="20" r="1.5"/><path d="M3 4h2l2.4 11.2a1 1 0 0 0 1 .8h9.2a1 1 0 0 0 1-.8L20 8H6.2"/></svg>
                        </span>
                        <span>Đơn hàng hôm nay</span>
                        <strong><?= $stats['donhang'] !== null ? number_format($todayOrderCount) . ' đơn' : '—' ?></strong>
                        <small><?= $stats['donhang'] !== null ? 'Tổng hệ thống: ' . number_format($stats['donhang']) : 'Tổng đơn trong hệ thống' ?></small>
                    </article>
                    <article class="ap-kpi-customers">
                        <span class="ap-kpi-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="3.5"/><path d="M5 20c.8-3.8 3.3-5.5 7-5.5s6.2 1.7 7 5.5"/></svg>
                        </span>
                        <span>Khách hàng</span>
                        <strong><?= $stats['khachhang'] !== null ? number_format($stats['khachhang']) : '—' ?></strong>
                        <small>Tổng khách hàng trong hệ thống</small>
                    </article>
                    <article class="ap-kpi-products">
                        <span class="ap-kpi-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z"/><path d="M12 12l8-4.5M12 12v9M12 12L4 7.5"/></svg>
                        </span>
                        <span>Sản phẩm</span>
                        <strong><?= $stats['sanpham'] !== null ? number_format($stats['sanpham']) : '—' ?></strong>
                        <small class="ap-kpi-trend">Đang kinh doanh trên hệ thống</small>
                    </article>
                </div>
            </section>

            <div class="ap-dashboard-grid">
                <section class="ap-dashboard-card ap-revenue-card">
                    <h2>Thống kê Doanh thu &amp; Đơn hàng</h2>
                    <div class="ap-chart-legend">
                        <span><i class="revenue"></i>Doanh thu</span>
                        <span><i class="orders"></i>Đơn hàng</span>
                    </div>
                    <?php if ($dashboardRevenue): ?>
                        <svg class="ap-line-chart" viewBox="0 0 720 220" role="img" aria-label="Biểu đồ doanh thu và đơn hàng trong 7 ngày gần nhất">
                            <defs>
                                <linearGradient id="revAreaGrad" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#c58e42" stop-opacity="0.25"/>
                                    <stop offset="100%" stop-color="#c58e42" stop-opacity="0.0"/>
                                </linearGradient>
                                <linearGradient id="ordAreaGrad" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#1d8a70" stop-opacity="0.20"/>
                                    <stop offset="100%" stop-color="#1d8a70" stop-opacity="0.0"/>
                                </linearGradient>
                            </defs>
                            <?php foreach ([0, 0.25, 0.5, 0.75, 1] as $ratio):
                                $gridY = $chartBottom - ($ratio * $chartHeight);
                                $tickVal = $maxRevenue * $ratio;
                            ?>
                                <line x1="<?= $chartLeft ?>" y1="<?= number_format($gridY, 1, '.', '') ?>" x2="<?= $chartRight ?>" y2="<?= number_format($gridY, 1, '.', '') ?>" class="ap-chart-gridline"></line>
                                <text x="<?= $chartLeft - 8 ?>" y="<?= number_format($gridY + 3.5, 1, '.', '') ?>" class="ap-chart-ytick"><?= $e($formatAxisTick($tickVal)) ?></text>
                            <?php endforeach; ?>
                            <path d="<?= $e($revenueArea) ?>" fill="url(#revAreaGrad)"></path>
                            <path d="<?= $e($ordersArea) ?>" fill="url(#ordAreaGrad)"></path>
                            <path d="<?= $e($revenuePath) ?>" class="ap-chart-line revenue"></path>
                            <path d="<?= $e($ordersPath) ?>" class="ap-chart-line orders"></path>
                            <?php foreach ($chartPoints as $point): ?>
                                <circle cx="<?= number_format($point['x'], 1, '.', '') ?>" cy="<?= number_format($point['revenueY'], 1, '.', '') ?>" r="4" class="ap-chart-point revenue">
                                    <title><?= $e($point['day']['label']) ?>: <?= $e($money($point['day']['revenue'] ?? 0)) ?></title>
                                </circle>
                                <circle cx="<?= number_format($point['x'], 1, '.', '') ?>" cy="<?= number_format($point['ordersY'], 1, '.', '') ?>" r="4" class="ap-chart-point orders">
                                    <title><?= $e($point['day']['label']) ?>: <?= number_format((int) ($point['day']['orders'] ?? 0)) ?> đơn</title>
                                </circle>
                                <text x="<?= number_format($point['x'], 1, '.', '') ?>" y="205" class="ap-chart-date"><?= $e($point['day']['label']) ?></text>
                            <?php endforeach; ?>
                        </svg>
                    <?php else: ?>
                        <p class="ap-empty-state">Chưa có dữ liệu doanh thu.</p>
                    <?php endif; ?>
                </section>

                <section class="ap-dashboard-card ap-category-card">
                    <h2>Tỷ lệ Doanh thu theo Danh mục</h2>
                    <?php if ($categoryRevenue && $categoryTotal > 0): ?>
                        <div class="ap-donut-top-legend">
                            <?php foreach (array_slice($categoryRevenue, 0, 5) as $categoryIndex => $category): ?>
                                <span class="ap-donut-top-item">
                                    <i style="background: <?= $e($categoryPalette[$categoryIndex % count($categoryPalette)]) ?>"></i>
                                    <span><?= $e($category['ten_danh_muc']) ?></span>
                                </span>
                            <?php endforeach; ?>
                        </div>
                        <div class="ap-donut-layout">
                            <div class="ap-donut" style="--donut-background: <?= $e($categoryStyle) ?>" role="img" aria-label="Biểu đồ tỷ trọng doanh thu theo danh mục"></div>
                            <div class="ap-donut-legend">
                                <?php foreach ($categoryRevenue as $categoryIndex => $category): ?>
                                    <?php $categoryPercent = (int) round(((float) $category['revenue'] / $categoryTotal) * 100); ?>
                                    <div class="ap-donut-legend-row">
                                        <i style="background: <?= $e($categoryPalette[$categoryIndex % count($categoryPalette)]) ?>"></i>
                                        <span><?= $e($category['ten_danh_muc']) ?></span>
                                        <strong><?= $categoryPercent ?>%</strong>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php else: ?>
                        <p class="ap-empty-state">Chưa có dữ liệu danh mục.</p>
                    <?php endif; ?>
                </section>
            </div>

            <div class="ap-dashboard-grid ap-dashboard-lower">
                <section class="ap-dashboard-card">
                    <h2>Đơn hàng mới nhất</h2>
                    <div class="ap-table-wrap ap-table-clean">
                        <table class="ap-dashboard-table">
                            <thead>
                                <tr><th>MÃ ĐH</th><th>KHÁCH HÀNG</th><th>THỜI GIAN</th><th>TỔNG TIỀN</th><th>TRẠNG THÁI</th></tr>
                            </thead>
                            <tbody>
                                <?php if (!$recentOrders): ?>
                                    <tr><td class="ap-empty-state" colspan="5">Chưa có đơn hàng.</td></tr>
                                <?php endif; ?>
                                <?php foreach ($recentOrders as $order): ?>
                                    <?php
                                    $status = (string) ($order['trang_thai'] ?? '');
                                    [$statusLabel, $statusClass] = $orderStatuses[$status] ?? ['Chưa cập nhật', 'pending'];
                                    ?>
                                    <tr>
                                        <td class="ap-id">M<?= (int) $order['ma_don_hang'] ?></td>
                                        <td><?= $e($order['ten_khach_hang']) ?></td>
                                        <td><?= $e(date('d/m/Y H:i', strtotime((string) $order['ngay_lap']))) ?></td>
                                        <td><strong><?= $e($money($order['thanh_tien'])) ?></strong></td>
                                        <td><span class="ap-order-status <?= $e($statusClass) ?>"><?= $e($statusLabel) ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </section>

                <section class="ap-dashboard-card">
                    <h2>Sản phẩm bán chạy</h2>
                    <?php if ($topProducts): ?>
                        <div class="ap-table-wrap ap-table-clean">
                            <table class="ap-dashboard-table">
                                <thead><tr><th>SẢN PHẨM</th><th>ĐÃ BÁN</th><th style="text-align:right">DOANH THU</th></tr></thead>
                                <tbody>
                                    <?php foreach ($topProducts as $product): ?>
                                        <tr>
                                            <td>
                                                <div class="ap-top-product">
                                                    <div class="ap-product-dot">
                                                        <?php if (!empty($product['image_url'])): ?>
                                                            <img src="<?= $e($product['image_url']) ?>" alt="" loading="lazy">
                                                        <?php else: ?>
                                                            T
                                                        <?php endif; ?>
                                                    </div>
                                                    <span class="ap-product-name"><?= $e($product['ten_san_pham']) ?></span>
                                                </div>
                                            </td>
                                            <td><strong><?= number_format((int) $product['sold']) ?></strong></td>
                                            <td style="text-align:right"><strong><?= $e($money($product['revenue'])) ?></strong></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="ap-empty-state">Chưa có dữ liệu sản phẩm bán chạy.</p>
                    <?php endif; ?>
                </section>
            </div>
        </section>
    </main>
</body>
</html>
