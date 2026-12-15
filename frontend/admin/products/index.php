<?php

declare(strict_types=1);

$e = static fn ($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$money = static fn ($v): string => $v === null ? '—' : number_format((float) $v, 0, ',', '.') . ' ₫';
$base = $appBase ?? '';
$activeAdminPage = 'products';
$topbarBreadcrumb = 'HỆ THỐNG QUẢN TRỊ <b>/</b> QUẢN LÝ SẢN PHẨM';
$sortFilter = $sortFilter ?? 'newest';
$queryString = array_filter([
    'q' => $query !== '' ? $query : null,
    'status' => $statusFilter !== '' ? $statusFilter : null,
    'category' => $categoryFilter ?: null,
    'sort' => $sortFilter !== 'newest' ? $sortFilter : null,
], static fn ($v): bool => $v !== null);
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Quản lý sản phẩm | TORANO</title>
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
                    <h1>Quản lý sản phẩm</h1>
                </div>
                <div class="ap-title-actions">
                    <a class="ap-button ap-button-gold" href="<?= $e($base) ?>/admin/san-pham/them">+ Thêm sản phẩm mới</a>
                    <button class="ap-button ap-button-upper" type="button" id="open-import-modal">NHẬP TỪ FILE</button>
                    <a class="ap-button" href="<?= $e($base) ?>/admin/san-pham">Làm mới</a>
                </div>
            </div>

            <?php
            $cardBaseQuery = array_filter([
                'q' => $query !== '' ? $query : null,
                'category' => $categoryFilter ?: null,
            ], static fn ($v): bool => $v !== null);
            $allUrl = $e($base) . '/admin/san-pham' . ($cardBaseQuery ? '?' . $e(http_build_query($cardBaseQuery)) : '');
            $activeUrl = $e($base) . '/admin/san-pham?' . $e(http_build_query($cardBaseQuery + ['status' => 'DANG_BAN']));
            $inactiveUrl = $e($base) . '/admin/san-pham?' . $e(http_build_query($cardBaseQuery + ['status' => 'NGUNG_KINH_DOANH']));
            $stockUrl = $e($base) . '/admin/san-pham?' . $e(http_build_query($cardBaseQuery + ['sort' => 'stock_desc']));
            ?>
            <div class="ap-stats ap-product-stats">
                <a class="ap-stat-card ap-stat-gold<?= $statusFilter === '' && $sortFilter !== 'stock_desc' ? ' is-active' : '' ?>" href="<?= $allUrl ?>">
                    <span class="ap-stat-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                    </span>
                    <div class="ap-stat-body">
                        <span>Tổng sản phẩm</span>
                        <strong><?= number_format((int) $summary['total']) ?></strong>
                        <small>Đã khởi tạo trong hệ thống</small>
                    </div>
                </a>
                <a class="ap-stat-card ap-stat-green<?= $statusFilter === 'DANG_BAN' ? ' is-active' : '' ?>" href="<?= $activeUrl ?>">
                    <span class="ap-stat-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M6 7h12l-1 13H7L6 7z"/><path d="M9 7a3 3 0 0 1 6 0"/></svg>
                    </span>
                    <div class="ap-stat-body">
                        <span>Đang bán</span>
                        <strong><?= number_format((int) $summary['active']) ?></strong>
                        <small>Sản phẩm đang hiển thị</small>
                    </div>
                </a>
                <a class="ap-stat-card ap-stat-gray<?= $statusFilter === 'NGUNG_KINH_DOANH' ? ' is-active' : '' ?>" href="<?= $inactiveUrl ?>">
                    <span class="ap-stat-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M18 6L6 18M6 6l12 12"/></svg>
                    </span>
                    <div class="ap-stat-body">
                        <span>Ngừng kinh doanh</span>
                        <strong><?= number_format((int) $summary['inactive']) ?></strong>
                        <small>Đang tạm ngừng bán</small>
                    </div>
                </a>
                <a class="ap-stat-card ap-stat-blue<?= $sortFilter === 'stock_desc' ? ' is-active' : '' ?>" href="<?= $stockUrl ?>">
                    <span class="ap-stat-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M12 21s-6-5.3-6-10a6 6 0 1 1 12 0c0 4.7-6 10-6 10z"/><circle cx="12" cy="11" r="2"/></svg>
                    </span>
                    <div class="ap-stat-body">
                        <span>Tổng biến thể &amp; kho</span>
                        <strong><?= number_format((int) ($summary['variants'] ?? 0)) ?></strong>
                        <small><?= number_format((int) $summary['stock'], 0, ',', '.') ?> sản phẩm trong kho</small>
                    </div>
                </a>
            </div>

            <form class="ap-filters" method="get">
                <div class="ap-search-wrap">
                <label class="ap-search">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
                    <input name="q" value="<?= $e($query) ?>" placeholder="Tìm theo tên sản phẩm, mã SP(#), thương hiệu...">
                </label>
                <div class="ap-search-suggestions" id="product-search-suggestions" role="listbox" hidden></div>
                </div>
                <select name="category" onchange="this.form.submit()">
                    <option value="0">Tất cả danh mục</option>
                    <?php foreach ($catalogs['categories'] as $category): ?>
                        <option value="<?= (int) $category['id'] ?>"<?= $categoryFilter === (int) $category['id'] ? ' selected' : '' ?>><?= $e($category['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="status" onchange="this.form.submit()">
                    <option value="">Tất cả trạng thái</option>
                    <option value="DANG_BAN"<?= $statusFilter === 'DANG_BAN' ? ' selected' : '' ?>>Đang bán</option>
                    <option value="NGUNG_KINH_DOANH"<?= $statusFilter === 'NGUNG_KINH_DOANH' ? ' selected' : '' ?>>Ngừng kinh doanh</option>
                </select>
                <select name="sort" onchange="this.form.submit()">
                    <option value="newest"<?= $sortFilter === 'newest' ? ' selected' : '' ?>>Mới nhất (Mã SP giảm dần)</option>
                    <option value="oldest"<?= $sortFilter === 'oldest' ? ' selected' : '' ?>>Cũ nhất (Mã SP tăng dần)</option>
                    <option value="stock_desc"<?= $sortFilter === 'stock_desc' ? ' selected' : '' ?>>Tồn kho giảm dần</option>
                    <option value="stock_asc"<?= $sortFilter === 'stock_asc' ? ' selected' : '' ?>>Tồn kho tăng dần</option>
                </select>
            </form>

            <p class="ap-result">Tìm thấy <strong><?= number_format($totalProducts) ?></strong> / <?= number_format((int) $summary['total']) ?> sản phẩm</p>

            <div class="ap-table-wrap">
                <table class="ap-table">
                    <thead>
                        <tr>
                            <th>MÃ</th>
                            <th>HÌNH ẢNH</th>
                            <th>TÊN SẢN PHẨM</th>
                            <th>DANH MỤC</th>
                            <th>THƯƠNG HIỆU</th>
                            <th>BIẾN THỂ</th>
                            <th>TỒN KHO</th>
                            <th>KHOẢNG GIÁ</th>
                            <th>TRẠNG THÁI</th>
                            <th style="text-align:right">THAO TÁC</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$products): ?>
                            <tr><td colspan="10" class="ap-empty">Chưa có sản phẩm phù hợp.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($products as $item): $active = $item['tinh_trang'] !== 'NGUNG_KINH_DOANH'; ?>
                            <tr>
                                <td class="ap-id">#<?= (int) $item['ma_san_pham'] ?></td>
                                <td>
                                    <div class="ap-thumb">
                                        <?php if (!empty($item['image_url'])): ?>
                                            <img src="<?= $e($item['image_url']) ?>" alt="" loading="lazy">
                                        <?php else: ?>
                                            <span>T</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td><strong><?= $e($item['ten_san_pham']) ?></strong></td>
                                <td><span class="ap-tag ap-tag-cat"><?= $e($item['ten_danh_muc']) ?></span></td>
                                <td><?= $e($item['thuong_hieu'] ?: 'TORANO') ?></td>
                                <td><span class="ap-variant-count"><?= (int) $item['variant_count'] ?> biến thể</span></td>
                                <td><strong><?= number_format((int) $item['total_stock']) ?></strong></td>
                                <td>
                                    <strong><?= $e($money($item['min_price'])) ?></strong><?= $item['max_price'] !== null && (float) $item['max_price'] !== (float) $item['min_price'] ? ' – ' . $e($money($item['max_price'])) : '' ?>
                                </td>
                                <td><span class="ap-status <?= $active ? 'active' : 'inactive' ?>"><?= $active ? 'Đang bán' : 'Ngừng bán' ?></span></td>
                                <td>
                                    <div class="ap-actions" style="justify-content:flex-end">
                                        <a class="ap-icon" title="Chi tiết" href="<?= $e($base) ?>/admin/san-pham/<?= (int) $item['ma_san_pham'] ?>">
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/><circle cx="12" cy="12" r="3"/></svg>
                                        </a>
                                        <a class="ap-mini gold" href="<?= $e($base) ?>/admin/san-pham/<?= (int) $item['ma_san_pham'] ?>/sua">Sửa</a>
                                        <form method="post" action="<?= $e($base) ?>/admin/san-pham/<?= (int) $item['ma_san_pham'] ?>/trang-thai">
                                            <?= \Torano\Auth\Auth::csrfField() ?>
                                            <input type="hidden" name="return_q" value="<?= $e($query) ?>">
                                            <input type="hidden" name="return_status" value="<?= $e($statusFilter) ?>">
                                            <input type="hidden" name="return_category" value="<?= (int) $categoryFilter ?>">
                                            <input type="hidden" name="return_sort" value="<?= $e($sortFilter) ?>">
                                            <input type="hidden" name="return_page" value="<?= (int) $page ?>">
                                            <button class="ap-mini <?= $active ? 'red' : 'green-btn' ?>"><?= $active ? 'Ngừng' : 'Mở bán' ?></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <footer class="ap-pagination">
                <span>Đang xem <?= $totalProducts ? (($page - 1) * 10 + 1) : 0 ?>–<?= min($page * 10, $totalProducts) ?> của <?= number_format($totalProducts) ?> sản phẩm</span>
                <div>
                    <?php if ($page > 1): ?>
                        <a href="?<?= $e(http_build_query($queryString + ['page' => $page - 1])) ?>">Trước</a>
                    <?php endif; ?>
                    <?php for ($p = max(1, $page - 2); $p <= min($totalPages, $page + 2); $p++): ?>
                        <a class="<?= $p === $page ? 'selected' : '' ?>" href="?<?= $e(http_build_query($queryString + ['page' => $p])) ?>"><?= $p ?></a>
                    <?php endfor; ?>
                    <?php if ($page < $totalPages): ?>
                        <a href="?<?= $e(http_build_query($queryString + ['page' => $page + 1])) ?>">Sau</a>
                    <?php endif; ?>
                </div>
            </footer>
        </section>
    </main>
    <?php require __DIR__ . '/import-modal.php'; ?>
    <style>
        .ap-search-wrap{position:relative;min-width:0;flex:1}
        .ap-search-suggestions{position:absolute;top:calc(100% + 6px);left:0;right:0;z-index:80;max-height:360px;overflow:auto;padding:5px;background:#fff;border:1px solid #e4e4e8;border-radius:9px;box-shadow:0 12px 30px #17181c24}
        .ap-search-suggestions[hidden]{display:none}
        .ap-search-suggestion{display:flex;flex-direction:column;gap:4px;padding:10px 12px;border-radius:6px;color:#22242a;text-decoration:none}
        .ap-search-suggestion:hover,.ap-search-suggestion:focus{outline:0;background:#f7f3eb}
        .ap-search-suggestion strong{font-size:13px}
        .ap-search-suggestion small,.ap-search-empty{font-size:11px;color:#72747b}
        .ap-search-empty{padding:12px}
        @media(max-width:700px){.ap-search-wrap{flex-basis:100%}}
    </style>
    <script>
        (() => {
            const input = document.querySelector('.ap-search-wrap input[name="q"]');
            const box = document.getElementById('product-search-suggestions');
            const endpoint = <?= json_encode($base . '/admin/san-pham/goi-y', JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
            if (!input || !box) return;

            let timer = 0;
            let request = null;
            const hide = () => { box.hidden = true; };
            const search = async () => {
                const query = input.value.trim();
                if (query.length < 2) { hide(); return; }
                request?.abort();
                request = new AbortController();
                try {
                    const response = await fetch(`${endpoint}?q=${encodeURIComponent(query)}`, {
                        headers: { Accept: 'application/json' },
                        signal: request.signal
                    });
                    if (!response.ok) { hide(); return; }
                    const items = await response.json();
                    box.replaceChildren();
                    if (!items.length) {
                        const empty = document.createElement('div');
                        empty.className = 'ap-search-empty';
                        empty.textContent = 'Không tìm thấy sản phẩm phù hợp';
                        box.append(empty);
                    } else {
                        items.forEach((item) => {
                            const link = document.createElement('a');
                            link.className = 'ap-search-suggestion';
                            link.setAttribute('role', 'option');
                            link.href = <?= json_encode($base . '/admin/san-pham/', JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?> + encodeURIComponent(item.id);
                            const name = document.createElement('strong');
                            name.textContent = item.name;
                            const meta = document.createElement('small');
                            meta.textContent = `#${item.id} · ${item.brand || 'TORANO'} · ${item.category}`;
                            link.append(name, meta);
                            box.append(link);
                        });
                    }
                    box.hidden = false;
                } catch (error) {
                    if (error.name !== 'AbortError') hide();
                }
            };

            input.addEventListener('input', () => {
                window.clearTimeout(timer);
                timer = window.setTimeout(search, 220);
            });
            input.addEventListener('focus', search);
            input.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') hide();
            });
            document.addEventListener('click', (event) => {
                if (!event.target.closest('.ap-search-wrap')) hide();
            });
        })();
    </script>
    <?php if (!empty($toastMessage) || !empty($formError)): ?>
        <script>
            const productImportMessage = <?= json_encode(
                (string) ($formError ?: $toastMessage),
                JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE
            ) ?>;
            window.addEventListener('load', () => {
                window.setTimeout(() => window.alert(productImportMessage), 150);
            });
        </script>
    <?php endif; ?>
</body>
</html>
