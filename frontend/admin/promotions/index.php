<?php

declare(strict_types=1);

$e = static fn ($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$money = static fn ($v): string => $v === null ? '—' : number_format((float) $v, 0, ',', '.') . ' ₫';
$formatDate = static function (?string $dt): string {
    if ($dt === null || trim($dt) === '') {
        return 'Không giới hạn';
    }
    $ts = strtotime($dt);
    return $ts !== false ? date('d/m/Y H:i', $ts) : $dt;
};
$base = $appBase ?? '';
$activeAdminPage = 'promotions';
$topbarBreadcrumb = 'HỆ THỐNG QUẢN TRỊ <b>/</b> QUẢN LÝ KHUYẾN MÃI';
$isVoucherTab = ($activeTab ?? 'campaigns') === 'vouchers';
$perPage = max(1, (int) ($perPage ?? 10));
$page = max(1, (int) ($page ?? 1));
$totalItems = max(0, (int) ($totalItems ?? ($isVoucherTab ? count($vouchers ?? []) : count($campaigns ?? []))));
$totalPages = max(1, (int) ($totalPages ?? 1));
$paginationQuery = array_filter([
    'tab' => $isVoucherTab ? 'vouchers' : null,
    'q' => ($query ?? '') !== '' ? $query : null,
    'status' => ($statusFilter ?? '') !== '' ? $statusFilter : null,
], static fn ($value): bool => $value !== null);

$statusLabels = [
    'DANG_DIEN_RA' => ['Đang diễn ra', 'active'],
    'SAP_DIEN_RA' => ['Sắp diễn ra', 'pending'],
    'DA_KET_THUC' => ['Đã kết thúc', 'inactive'],
    'HET_LUOT' => ['Hết lượt', 'inactive'],
];
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Quản lý khuyến mãi | TORANO</title>
    <link rel="stylesheet" href="<?= $e($base) ?>/assets/auth.css?v=20261204">
    <link rel="stylesheet" href="<?= $e($base) ?>/assets/admin-products.css?v=20261204">
    <style>
        .promo-tabs{display:flex;gap:10px;margin:0 0 18px;border-bottom:1px solid #e6e3dd;padding-bottom:12px}
        .promo-tab{display:inline-flex;align-items:center;gap:8px;padding:9px 16px;border-radius:8px;border:1px solid #e2dfd8;background:#fff;color:#333;font-size:13px;font-weight:700;text-decoration:none;transition:.15s}
        .promo-tab:hover{border-color:#c8963e;color:#8a6421}
        .promo-tab.is-active{background:#17181c;border-color:#17181c;color:#fff}
        .promo-tab b{font-size:11px;padding:2px 7px;border-radius:99px;background:#f2efe9;color:#555}
        .promo-tab.is-active b{background:#c8963e;color:#17181c}
        .ap-status.pending{background:#fff4db;color:#9a6700;border-color:#f2d28b}
        .promo-code{font-family:Consolas,monospace;font-weight:800;font-size:13px;letter-spacing:.05em;background:#f5f2eb;color:#17181c;padding:4px 9px;border-radius:6px;border:1px dashed #c8963e;display:inline-block}
        .promo-sale-badge{display:inline-block;padding:3px 9px;border-radius:99px;background:#fdecec;color:#b83227;font-weight:800;font-size:12px}
    </style>
</head>
<body class="ap-body">
    <?php require dirname(__DIR__) . '/partials/sidebar.php'; ?>
    <main class="ap-main">
        <?php require dirname(__DIR__) . '/partials/topbar.php'; ?>

        <section class="ap-content">
            <div class="ap-title-row">
                <div>
                    <h1>Quản lý khuyến mãi</h1>
                </div>
                <div class="ap-title-actions">
                    <?php if ($isVoucherTab): ?>
                        <a class="ap-button ap-button-gold" href="<?= $e($base) ?>/admin/khuyen-mai/voucher/them">+ Tạo mã giảm giá</a>
                        <a class="ap-button" href="<?= $e($base) ?>/admin/khuyen-mai?tab=vouchers">Làm mới</a>
                    <?php else: ?>
                        <a class="ap-button ap-button-gold" href="<?= $e($base) ?>/admin/khuyen-mai/them">+ Tạo chương trình khuyến mãi</a>
                        <a class="ap-button" href="<?= $e($base) ?>/admin/khuyen-mai">Làm mới</a>
                    <?php endif; ?>
                </div>
            </div>

            <?php if (!empty($toastMessage)): ?><div class="ap-alert success"><?= $e($toastMessage) ?></div><?php endif; ?>
            <?php if (!empty($formError)): ?><div class="ap-alert error"><?= $e($formError) ?></div><?php endif; ?>

            <nav class="promo-tabs" aria-label="Phân loại khuyến mãi">
                <a class="promo-tab<?= !$isVoucherTab ? ' is-active' : '' ?>" href="<?= $e($base) ?>/admin/khuyen-mai">
                    Chương trình giảm giá SP <b><?= (int) $campaignSummary['total'] ?></b>
                </a>
                <a class="promo-tab<?= $isVoucherTab ? ' is-active' : '' ?>" href="<?= $e($base) ?>/admin/khuyen-mai?tab=vouchers">
                    Mã giảm giá / Voucher <b><?= (int) $voucherSummary['total'] ?></b>
                </a>
            </nav>

            <?php if (!$isVoucherTab): ?>
                <div class="ap-stats ap-product-stats">
                    <a class="ap-stat-card ap-stat-gold<?= $statusFilter === '' ? ' is-active' : '' ?>" href="<?= $e($base) ?>/admin/khuyen-mai">
                        <span class="ap-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><circle cx="7" cy="7" r="1.5"/></svg></span>
                        <div class="ap-stat-body">
                            <span>Tổng chương trình</span>
                            <strong><?= number_format((int) $campaignSummary['total']) ?></strong>
                            <small><?= number_format((int) $campaignSummary['products']) ?> sản phẩm đang áp dụng KM</small>
                        </div>
                    </a>
                    <a class="ap-stat-card ap-stat-green<?= $statusFilter === 'DANG_DIEN_RA' ? ' is-active' : '' ?>" href="<?= $e($base) ?>/admin/khuyen-mai?status=DANG_DIEN_RA">
                        <span class="ap-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M20 6L9 17l-5-5"/></svg></span>
                        <div class="ap-stat-body">
                            <span>Đang diễn ra</span>
                            <strong><?= number_format((int) $campaignSummary['active']) ?></strong>
                            <small>Hiển thị giá sale trên web</small>
                        </div>
                    </a>
                    <a class="ap-stat-card ap-stat-blue<?= $statusFilter === 'SAP_DIEN_RA' ? ' is-active' : '' ?>" href="<?= $e($base) ?>/admin/khuyen-mai?status=SAP_DIEN_RA">
                        <span class="ap-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span>
                        <div class="ap-stat-body">
                            <span>Sắp diễn ra</span>
                            <strong><?= number_format((int) $campaignSummary['upcoming']) ?></strong>
                            <small>Chưa tới ngày bắt đầu</small>
                        </div>
                    </a>
                    <a class="ap-stat-card ap-stat-gray<?= $statusFilter === 'DA_KET_THUC' ? ' is-active' : '' ?>" href="<?= $e($base) ?>/admin/khuyen-mai?status=DA_KET_THUC">
                        <span class="ap-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M18 6L6 18M6 6l12 12"/></svg></span>
                        <div class="ap-stat-body">
                            <span>Đã kết thúc</span>
                            <strong><?= number_format((int) $campaignSummary['expired']) ?></strong>
                            <small>Đã qua thời gian hiệu lực</small>
                        </div>
                    </a>
                </div>

                <form class="ap-filters" method="get" action="<?= $e($base) ?>/admin/khuyen-mai">
                    <label class="ap-search">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
                        <input name="q" value="<?= $e($query) ?>" placeholder="Tìm theo tên chương trình hoặc mã (#)...">
                    </label>
                    <select name="status" onchange="this.form.submit()">
                        <option value="">Tất cả trạng thái</option>
                        <option value="DANG_DIEN_RA"<?= $statusFilter === 'DANG_DIEN_RA' ? ' selected' : '' ?>>Đang diễn ra</option>
                        <option value="SAP_DIEN_RA"<?= $statusFilter === 'SAP_DIEN_RA' ? ' selected' : '' ?>>Sắp diễn ra</option>
                        <option value="DA_KET_THUC"<?= $statusFilter === 'DA_KET_THUC' ? ' selected' : '' ?>>Đã kết thúc</option>
                    </select>
                </form>

                <p class="ap-result">Tìm thấy <strong><?= number_format($totalItems) ?></strong> chương trình khuyến mãi</p>

                <div class="ap-table-wrap">
                    <table class="ap-table">
                        <thead>
                            <tr>
                                <th>MÃ</th>
                                <th>TÊN CHƯƠNG TRÌNH</th>
                                <th>SỐ SẢN PHẨM</th>
                                <th>MỨC GIẢM</th>
                                <th>BẮT ĐẦU</th>
                                <th>KẾT THÚC</th>
                                <th>TRẠNG THÁI</th>
                                <th style="text-align:right">THAO TÁC</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!$campaigns): ?>
                                <tr><td colspan="8" class="ap-empty">Chưa có chương trình khuyến mãi phù hợp.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($campaigns as $item):
                                [$label, $cls] = $statusLabels[$item['trang_thai']] ?? ['Đang diễn ra', 'active'];
                                $minSale = $item['min_sale'] !== null ? rtrim(rtrim((string) $item['min_sale'], '0'), '.') : null;
                                $maxSale = $item['max_sale'] !== null ? rtrim(rtrim((string) $item['max_sale'], '0'), '.') : null;
                                $saleText = $minSale === null ? '—' : ($minSale === $maxSale ? '-' . $minSale . '%' : '-' . $minSale . '% đến -' . $maxSale . '%');
                            ?>
                                <tr>
                                    <td class="ap-id">#<?= (int) $item['ma_khuyen_mai'] ?></td>
                                    <td><strong><?= $e($item['ten_khuyen_mai']) ?></strong></td>
                                    <td><span class="ap-variant-count"><?= (int) $item['product_count'] ?> sản phẩm</span></td>
                                    <td><span class="promo-sale-badge"><?= $e($saleText) ?></span></td>
                                    <td><?= $e($formatDate($item['ngay_bat_dau'])) ?></td>
                                    <td><?= $e($formatDate($item['ngay_ket_thuc'])) ?></td>
                                    <td><span class="ap-status <?= $cls ?>"><?= $e($label) ?></span></td>
                                    <td>
                                        <div class="ap-actions" style="justify-content:flex-end">
                                            <a class="ap-mini gold" href="<?= $e($base) ?>/admin/khuyen-mai/<?= (int) $item['ma_khuyen_mai'] ?>/sua">Sửa</a>
                                            <form class="promo-delete-form" method="post" action="<?= $e($base) ?>/admin/khuyen-mai/<?= (int) $item['ma_khuyen_mai'] ?>/xoa" data-confirm="Xóa chương trình khuyến mãi #<?= (int) $item['ma_khuyen_mai'] ?>?">
                                                <?= \Torano\Auth\Auth::csrfField() ?>
                                                <input type="hidden" name="return_q" value="<?= $e($query ?? '') ?>">
                                                <input type="hidden" name="return_status" value="<?= $e($statusFilter ?? '') ?>">
                                                <input type="hidden" name="return_page" value="<?= $page ?>">
                                                <button class="ap-mini red" type="submit">Xóa</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <footer class="ap-pagination">
                    <span>Đang xem <?= $totalItems ? (($page - 1) * $perPage + 1) : 0 ?>–<?= min($page * $perPage, $totalItems) ?> của <?= number_format($totalItems) ?> chương trình</span>
                    <div>
                        <?php if ($page > 1): ?>
                            <a href="?<?= $e(http_build_query($paginationQuery + ['page' => $page - 1])) ?>">Trước</a>
                        <?php endif; ?>
                        <?php for ($p = max(1, $page - 2); $p <= min($totalPages, $page + 2); $p++): ?>
                            <a class="<?= $p === $page ? 'selected' : '' ?>" href="?<?= $e(http_build_query($paginationQuery + ['page' => $p])) ?>"><?= $p ?></a>
                        <?php endfor; ?>
                        <?php if ($page < $totalPages): ?>
                            <a href="?<?= $e(http_build_query($paginationQuery + ['page' => $page + 1])) ?>">Sau</a>
                        <?php endif; ?>
                    </div>
                </footer>
            <?php else: ?>
                <div class="ap-stats ap-product-stats">
                    <a class="ap-stat-card ap-stat-gold<?= $statusFilter === '' ? ' is-active' : '' ?>" href="<?= $e($base) ?>/admin/khuyen-mai?tab=vouchers">
                        <span class="ap-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18"/></svg></span>
                        <div class="ap-stat-body">
                            <span>Tổng mã giảm giá</span>
                            <strong><?= number_format((int) $voucherSummary['total']) ?></strong>
                            <small>Tất cả voucher đã tạo</small>
                        </div>
                    </a>
                    <a class="ap-stat-card ap-stat-green<?= $statusFilter === 'DANG_DIEN_RA' ? ' is-active' : '' ?>" href="<?= $e($base) ?>/admin/khuyen-mai?tab=vouchers&status=DANG_DIEN_RA">
                        <span class="ap-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M20 6L9 17l-5-5"/></svg></span>
                        <div class="ap-stat-body">
                            <span>Đang hoạt động</span>
                            <strong><?= number_format((int) $voucherSummary['active']) ?></strong>
                            <small>Còn lượt &amp; trong hạn</small>
                        </div>
                    </a>
                    <a class="ap-stat-card ap-stat-blue<?= $statusFilter === 'SAP_DIEN_RA' ? ' is-active' : '' ?>" href="<?= $e($base) ?>/admin/khuyen-mai?tab=vouchers&status=SAP_DIEN_RA">
                        <span class="ap-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span>
                        <div class="ap-stat-body">
                            <span>Sắp áp dụng</span>
                            <strong><?= number_format((int) $voucherSummary['upcoming']) ?></strong>
                            <small>Chưa tới ngày hiệu lực</small>
                        </div>
                    </a>
                    <a class="ap-stat-card ap-stat-gray<?= $statusFilter === 'DA_KET_THUC' ? ' is-active' : '' ?>" href="<?= $e($base) ?>/admin/khuyen-mai?tab=vouchers&status=DA_KET_THUC">
                        <span class="ap-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M18 6L6 18M6 6l12 12"/></svg></span>
                        <div class="ap-stat-body">
                            <span>Hết hạn / Hết lượt</span>
                            <strong><?= number_format((int) $voucherSummary['inactive']) ?></strong>
                            <small>Không thể sử dụng</small>
                        </div>
                    </a>
                </div>

                <form class="ap-filters" method="get" action="<?= $e($base) ?>/admin/khuyen-mai">
                    <input type="hidden" name="tab" value="vouchers">
                    <label class="ap-search">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
                        <input name="q" value="<?= $e($query) ?>" placeholder="Tìm theo mã voucher (VD: TORANO50K)...">
                    </label>
                    <select name="status" onchange="this.form.submit()">
                        <option value="">Tất cả trạng thái</option>
                        <option value="DANG_DIEN_RA"<?= $statusFilter === 'DANG_DIEN_RA' ? ' selected' : '' ?>>Đang hoạt động</option>
                        <option value="SAP_DIEN_RA"<?= $statusFilter === 'SAP_DIEN_RA' ? ' selected' : '' ?>>Sắp áp dụng</option>
                        <option value="DA_KET_THUC"<?= $statusFilter === 'DA_KET_THUC' ? ' selected' : '' ?>>Hết hạn / Hết lượt</option>
                    </select>
                </form>

                <p class="ap-result">Tìm thấy <strong><?= number_format($totalItems) ?></strong> mã giảm giá</p>

                <div class="ap-table-wrap">
                    <table class="ap-table">
                        <thead>
                            <tr>
                                <th>MÃ</th>
                                <th>MÃ CODE</th>
                                <th>MỨC GIẢM</th>
                                <th>ĐƠN TỐI THIỂU</th>
                                <th>CÒN LẠI</th>
                                <th>HIỆU LỰC</th>
                                <th>TRẠNG THÁI</th>
                                <th style="text-align:right">THAO TÁC</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!$vouchers): ?>
                                <tr><td colspan="8" class="ap-empty">Chưa có mã giảm giá phù hợp.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($vouchers as $voucher):
                                [$label, $cls] = $statusLabels[$voucher['trang_thai']] ?? ['Đang hoạt động', 'active'];
                                $isPercent = ($voucher['loai_hinh_giam_gia'] ?? '') === 'PHAN_TRAM';
                                $discountText = $isPercent
                                    ? '-' . rtrim(rtrim((string) $voucher['gia_tri_giam'], '0'), '.') . '%'
                                    : '-' . $money($voucher['gia_tri_giam']);
                            ?>
                                <tr>
                                    <td class="ap-id">#<?= (int) $voucher['ma_giam_gia'] ?></td>
                                    <td><span class="promo-code"><?= $e($voucher['ma_code']) ?></span></td>
                                    <td><span class="promo-sale-badge"><?= $e($discountText) ?></span></td>
                                    <td><?= $e($money($voucher['don_hang_toi_thieu'])) ?></td>
                                    <td><strong><?= number_format((int) ($voucher['so_luong'] ?? 0)) ?></strong> <small style="color:#777">(đã dùng <?= (int) $voucher['used_count'] ?>)</small></td>
                                    <td style="font-size:12px">
                                        <div><?= $e($formatDate($voucher['ngay_bat_dau'])) ?></div>
                                        <div style="color:#777">→ <?= $e($formatDate($voucher['ngay_ket_thuc'])) ?></div>
                                    </td>
                                    <td><span class="ap-status <?= $cls ?>"><?= $e($label) ?></span></td>
                                    <td>
                                        <div class="ap-actions" style="justify-content:flex-end">
                                            <a class="ap-mini gold" href="<?= $e($base) ?>/admin/khuyen-mai/voucher/<?= (int) $voucher['ma_giam_gia'] ?>/sua">Sửa</a>
                                            <form class="promo-delete-form" method="post" action="<?= $e($base) ?>/admin/khuyen-mai/voucher/<?= (int) $voucher['ma_giam_gia'] ?>/xoa" data-confirm="<?= $e('Xóa mã giảm giá ' . (string) $voucher['ma_code'] . '?') ?>">
                                                <?= \Torano\Auth\Auth::csrfField() ?>
                                                <input type="hidden" name="return_q" value="<?= $e($query ?? '') ?>">
                                                <input type="hidden" name="return_status" value="<?= $e($statusFilter ?? '') ?>">
                                                <input type="hidden" name="return_page" value="<?= $page ?>">
                                                <button class="ap-mini red" type="submit">Xóa</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <footer class="ap-pagination">
                    <span>Đang xem <?= $totalItems ? (($page - 1) * $perPage + 1) : 0 ?>–<?= min($page * $perPage, $totalItems) ?> của <?= number_format($totalItems) ?> mã giảm giá</span>
                    <div>
                        <?php if ($page > 1): ?>
                            <a href="?<?= $e(http_build_query($paginationQuery + ['page' => $page - 1])) ?>">Trước</a>
                        <?php endif; ?>
                        <?php for ($p = max(1, $page - 2); $p <= min($totalPages, $page + 2); $p++): ?>
                            <a class="<?= $p === $page ? 'selected' : '' ?>" href="?<?= $e(http_build_query($paginationQuery + ['page' => $p])) ?>"><?= $p ?></a>
                        <?php endfor; ?>
                        <?php if ($page < $totalPages): ?>
                            <a href="?<?= $e(http_build_query($paginationQuery + ['page' => $page + 1])) ?>">Sau</a>
                        <?php endif; ?>
                    </div>
                </footer>
            <?php endif; ?>
        </section>
    </main>
    <script>
    (() => {
        document.addEventListener('submit', (event) => {
            const form = event.target;
            if (!(form instanceof HTMLFormElement) || !form.matches('.promo-delete-form[data-confirm]')) return;
            if (!window.confirm(form.dataset.confirm || 'Xác nhận xóa?')) {
                event.preventDefault();
            }
        });
    })();
    </script>
</body>
</html>
