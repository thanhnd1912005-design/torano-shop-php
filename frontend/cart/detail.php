<?php
declare(strict_types=1);
use Torano\Auth\Auth;
use Torano\Cart\Cart;
$e = static function ($value): string { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); };
$imageUrl = static function ($path) use ($appBase): string {
    $path = trim((string) $path);
    if ($path === '') return '';
    return preg_match('~^(https?:)?//~i', $path) || $path[0] === '/' ? $path : $appBase . '/' . ltrim($path, '/');
};
$soldOutCount = 0;
$checkoutBlockedCount = 0;
foreach ($cartItems as $cartRow) {
    if ((int) $cartRow['stock'] < 1 || $cartRow['variant_status'] === 'NGUNG_KINH_DOANH' || $cartRow['product_status'] === 'NGUNG_KINH_DOANH') $soldOutCount++;
    if (!$cartRow['available']) $checkoutBlockedCount++;
}
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Giỏ hàng | TORANO</title>
    <link rel="stylesheet" href="<?= $e($appBase) ?>/assets/home.css?v=20261208-menu">
    <link rel="stylesheet" href="<?= $e($appBase) ?>/assets/auth.css?v=20261208-menu">
    <link rel="stylesheet" href="<?= $e($appBase) ?>/assets/cart.css?v=20261209-1">
</head>
<body class="cart-checkout-page">
<?php require dirname(__DIR__) . '/partials/header.php'; ?>
<main class="checkout-layout">
    <?php if (!empty($cartError)): ?><div class="checkout-message error"><?= $e($cartError) ?></div><?php endif; ?>
    <?php if (!empty($cartNotice)): ?><div class="checkout-message"><?= $e($cartNotice) ?></div><?php endif; ?>
    <section class="checkout-left">
        <div class="checkout-list-card">
            <div class="checkout-select-all"><label><input id="select-all-items" type="checkbox" checked><strong>CHỌN TẤT CẢ</strong></label><form method="post" action="<?= $e($appBase) ?>/gio-hang" data-ajax-action="<?= $e($appBase) ?>/index.php?__cart_action=update"><?= Auth::csrfField() ?><input type="hidden" name="action" value="remove_all"><button type="submit">Xóa tất cả</button></form></div>
            <?php if (!$cartItems): ?>
                <div class="checkout-empty">Giỏ hàng đang trống. <a href="<?= $e($appBase) ?>/san-pham">Tiếp tục mua sắm</a></div>
            <?php else: ?>
                <?php foreach ($cartItems as $item):
                    $image = $imageUrl($item['image'] ?? '');
                    $isSoldOut = (int) $item['stock'] < 1 || $item['variant_status'] === 'NGUNG_KINH_DOANH' || $item['product_status'] === 'NGUNG_KINH_DOANH';
                    $isProductActive = $item['product_status'] === null || $item['product_status'] === 'DANG_BAN';
                    $isPurchasable = !$isSoldOut && $item['don_gia'] !== null;
                    $unitPrice = $isPurchasable ? (float) $item['don_gia'] : 0.0;
                    $itemTotal = $item['available'] ? $unitPrice * (int) $item['quantity'] : 0.0;
                    $productId = (int) ($item['ma_san_pham'] ?? 0);
                    $productHref = $productId > 0 ? $appBase . '/san-pham/' . $productId : '';
                    $lineStockWarning = '';
                    if (is_array($cartStockAdjustments) && array_key_exists((int) $item['id'], $cartStockAdjustments)) {
                        $lineStockWarning = 'Vượt quá số lượng tồn kho.' . "\n" . 'Số lượng còn lại: ' . (int) $cartStockAdjustments[(int) $item['id']];
                    }
                    elseif (is_array($cartStockError) && (int) ($cartStockError['variant_id'] ?? 0) === (int) $item['id']) {
                        $lineStockWarning = (string) ($cartStockError['message'] ?? '');
                    } elseif (!$item['available'] && (int) $item['stock'] < (int) $item['quantity']) {
                        $lineStockWarning = 'Vượt quá số lượng tồn kho.' . "\n" . 'Số lượng còn lại: ' . (int) $item['stock'];
                    }
                    $variants = array_values(array_filter($item['variants'] ?? [], static function (array $variant) use ($item): bool {
                        return $variant['don_gia'] !== null || (int) $variant['id'] === (int) $item['id'];
                    }));
                    $colors = [];
                    foreach ($variants as $variant) $colors[(int) $variant['color_id']] = (string) $variant['color_name'];
                    $variantsJson = json_encode($variants, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
                ?>
                    <article class="checkout-item" data-available="<?= $item['available'] ? '1' : '0' ?>" data-product-active="<?= $isProductActive ? '1' : '0' ?>" data-initial-qty="<?= (int) $item['quantity'] ?>" data-total="<?= $itemTotal ?>" data-unit-price="<?= $unitPrice ?>">
                        <input class="checkout-item-check" type="checkbox" checked value="<?= (int) $item['id'] ?>" aria-label="Chọn sản phẩm">
                        <?php if ($productHref !== ''): ?>
                            <a class="checkout-image<?= $isSoldOut ? ' is-sold-out' : '' ?>" href="<?= $e($productHref) ?>"><?php if ($image !== ''): ?><img src="<?= $e($image) ?>" alt="<?= $e($item['ten_san_pham']) ?>"><?php else: ?><span>TORANO</span><?php endif; ?><?php if ($isSoldOut): ?><span class="checkout-soldout-badge">HẾT HÀNG</span><?php endif; ?></a>
                        <?php else: ?>
                            <span class="checkout-image<?= $isSoldOut ? ' is-sold-out' : '' ?>"><?php if ($image !== ''): ?><img src="<?= $e($image) ?>" alt="<?= $e($item['ten_san_pham']) ?>"><?php else: ?><span>TORANO</span><?php endif; ?><?php if ($isSoldOut): ?><span class="checkout-soldout-badge">HẾT HÀNG</span><?php endif; ?></span>
                        <?php endif; ?>
                        <div class="checkout-product">
                            <small><?= $e($item['thuong_hieu'] ?: 'TORANO') ?></small>
                            <?php if ($productHref !== ''): ?>
                                <a class="checkout-product-name" href="<?= $e($productHref) ?>"><?= $e($item['ten_san_pham']) ?></a>
                            <?php else: ?>
                                <span class="checkout-product-name"><?= $e($item['ten_san_pham']) ?></span>
                            <?php endif; ?>
                            <form class="checkout-edit" method="post" action="<?= $e($appBase) ?>/gio-hang" data-ajax-action="<?= $e($appBase) ?>/index.php?__cart_action=update" data-variants="<?= $e($variantsJson ?: '[]') ?>" novalidate>
                                <?= Auth::csrfField() ?><input class="checkout-action" type="hidden" name="action" value="update"><input type="hidden" name="source_variant_id" value="<?= (int) $item['id'] ?>"><input type="hidden" class="checkout-target-variant" name="chi_tiet_san_pham_id" value="<?= (int) $item['id'] ?>"><input type="hidden" class="checkout-stock-adjusted" name="stock_adjusted" value="0">
                                <span class="checkout-color-chip" aria-hidden="true"></span>
                                <select class="checkout-color" aria-label="Màu sắc"><?php foreach ($colors as $id => $name): ?><option value="<?= (int) $id ?>"<?= (int) $item['ma_mau'] === $id ? ' selected' : '' ?>><?= $e($name) ?></option><?php endforeach; ?></select>
                                <select class="checkout-size" aria-label="Kích thước"></select>
                                <div class="checkout-quantity"><button type="button" class="checkout-minus" aria-label="Giảm số lượng">−</button><input name="so_luong" type="number" min="0" max="<?= max(1, (int) $item['stock']) ?>" value="<?= (int) $item['quantity'] ?>" aria-label="Số lượng"<?= $isSoldOut ? ' readonly' : '' ?>><button type="button" class="checkout-plus" aria-label="Tăng số lượng">+</button></div>
                                <small class="checkout-stock-warning" role="alert"<?= $lineStockWarning === '' ? ' hidden' : '' ?>><?= $e($lineStockWarning) ?></small>
                            </form>
                            <form class="checkout-remove" method="post" action="<?= $e($appBase) ?>/gio-hang"><?= Auth::csrfField() ?><input type="hidden" name="action" value="remove"><input type="hidden" name="chi_tiet_san_pham_id" value="<?= (int) $item['id'] ?>"><button type="submit" aria-label="Xóa sản phẩm"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M9 7V4h6v3m3 0-1 13H7L6 7m4 4v6m4-6v6"/></svg></button></form>
                        </div>
                        <div class="checkout-price"><?php if (!empty($item['gia_goc'])): ?><del><?= number_format((float) $item['gia_goc'], 0, ',', '.') ?>₫</del><?php else: ?><del hidden></del><?php endif; ?><strong><?= number_format((float) ($item['don_gia'] ?? 0), 0, ',', '.') ?>₫</strong></div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
            <?php if ($soldOutCount > 0): ?><div class="checkout-soldout-summary">Có <strong><?= $soldOutCount ?></strong> sản phẩm hết hàng trong giỏ. Vui lòng đổi màu/size hoặc xóa sản phẩm để đặt hàng.</div><?php endif; ?>
        </div>
        <?php if ($cartRecommendations): ?>
            <section class="checkout-recommendations"><div class="checkout-recommendation-heading"><h2><span class="torano-logo-mark" aria-label="TORANO"><img src="<?= $e($appBase) ?>/cart-assets/logo.png" alt="TORANO"></span> GỢI Ý DÀNH CHO BẠN</h2><div class="checkout-recommendation-arrows"><button type="button" class="recommendation-prev" aria-label="Sản phẩm trước">‹</button><button type="button" class="recommendation-next" aria-label="Sản phẩm tiếp theo">›</button></div></div><div class="checkout-recommendation-track" id="checkout-recommendation-track">
                <?php foreach ($cartRecommendations as $suggestion): $suggestionImage = $imageUrl($suggestion['hinh_anh'] ?? ''); ?>
                    <a class="checkout-recommendation" href="<?= $e($appBase) ?>/san-pham/<?= (int) $suggestion['ma_san_pham'] ?>"><div class="checkout-recommendation-image"><?php if ($suggestionImage): ?><img src="<?= $e($suggestionImage) ?>" alt="<?= $e($suggestion['ten_san_pham']) ?>"><?php else: ?><span>TORANO</span><?php endif; ?></div><strong><?= $e($suggestion['ten_san_pham']) ?></strong><b><?= number_format((float) ($suggestion['don_gia'] ?? 0), 0, ',', '.') ?>₫</b></a>
                <?php endforeach; ?>
            </div></section>
        <?php endif; ?>
    </section>
    <aside class="checkout-summary">
        <h1>TÓM TẮT ĐƠN HÀNG</h1>
        <div class="checkout-summary-row"><span>Tổng tiền hàng</span><span id="checkout-subtotal">0₫</span></div>
        <div class="checkout-summary-row"><span>Phí vận chuyển</span><span>0₫</span></div>
        <div class="checkout-summary-total"><strong>Tổng thanh toán</strong><strong id="checkout-total">0₫</strong></div>
        <label class="invoice-option"><input type="checkbox"><span><strong>Xuất hóa đơn</strong><small>Lưu ý hóa đơn VAT sẽ được gửi trong vòng 24h</small></span></label>
        <a class="checkout-submit" id="checkout-submit" href="<?= $e($appBase) ?>/thanh-toan"<?= $checkoutBlockedCount > 0 || !$cartItems ? ' aria-disabled="true" tabindex="-1" style="pointer-events:none;opacity:.55"' : '' ?>>TIẾP TỤC THANH TOÁN <span>↗</span></a>
    </aside>
</main>
<script>
(() => {
  const rows = [...document.querySelectorAll('.checkout-item')];
  const selectAll = document.getElementById('select-all-items');
  const subtotal = document.getElementById('checkout-subtotal');
  const total = document.getElementById('checkout-total');
  const format = (amount) => Math.round(amount).toLocaleString('vi-VN') + '₫';
  const recalc = () => {
    const checkedRows = rows.filter((row) => row.querySelector('.checkout-item-check').checked);
    const amount = checkedRows.reduce((sum, row) => sum + Number(row.dataset.total), 0);
    if (subtotal) subtotal.textContent = format(amount);
    if (total) total.textContent = format(amount);
    if (selectAll) selectAll.checked = rows.length > 0 && rows.every((row) => row.querySelector('.checkout-item-check').checked);
    const checkoutLink = document.getElementById('checkout-submit');
    if (checkoutLink) {
      const hasUnavailable = checkedRows.some((row) => row.dataset.available !== '1');
      const blocked = checkedRows.length === 0 || hasUnavailable;
      const params = new URLSearchParams();
      checkedRows.forEach((row) => params.append('items[]', row.querySelector('.checkout-item-check').value));
      checkoutLink.href = `${checkoutLink.pathname}${params.toString() ? `?${params.toString()}` : ''}`;
      checkoutLink.setAttribute('aria-disabled', blocked ? 'true' : 'false');
      if (blocked) checkoutLink.setAttribute('tabindex', '-1');
      else checkoutLink.removeAttribute('tabindex');
      checkoutLink.style.pointerEvents = blocked ? 'none' : '';
      checkoutLink.style.opacity = blocked ? '.55' : '';
    }
  };
  const updateCartBadge = (count) => {
    const numericCount = Number(count);
    if (!Number.isFinite(numericCount)) return;
    document.querySelectorAll('.bag-icon b').forEach((badge) => {
      badge.textContent = String(Math.max(0, Math.round(numericCount)));
    });
  };
  const readMaxStock = (input) => {
    const parsedMax = Number(input.max);
    return Number.isFinite(parsedMax) && parsedMax > 0 ? parsedMax : 0;
  };
  selectAll?.addEventListener('change', () => { rows.forEach((row) => { row.querySelector('.checkout-item-check').checked = selectAll.checked; }); recalc(); });
  rows.forEach((row) => {
    row.querySelector('.checkout-item-check').addEventListener('change', recalc);
    const form = row.querySelector('.checkout-edit');
    let variants = []; try { variants = JSON.parse(form.dataset.variants || '[]'); } catch (_) {}
    const color = form.querySelector('.checkout-color'), size = form.querySelector('.checkout-size');
    const target = form.querySelector('.checkout-target-variant'), qty = form.querySelector('[name="so_luong"]');
    const warning = form.querySelector('.checkout-stock-warning');
    const adjusted = form.querySelector('.checkout-stock-adjusted');
    const action = form.querySelector('.checkout-action');
    const sourceId = Number(form.querySelector('[name="source_variant_id"]').value);
    const start = variants.find((variant) => Number(variant.id) === Number(form.querySelector('[name="source_variant_id"]').value));
    const saveClampedQuantity = (stock) => {
      if (Number(row.dataset.initialQty) === stock) {
        row.dataset.available = '1';
        row.dataset.total = String(Number(row.dataset.unitPrice || 0) * stock);
        recalc();
        return;
      }
      action.value = 'update';
      target.value = String(sourceId);
      const body = new FormData(form);
      body.set('_ajax', 'cart_update');
      fetch(form.dataset.ajaxAction || form.getAttribute('action'), {
        method: 'POST',
        body,
        credentials: 'same-origin',
        headers: {'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json'}
      }).then(async (response) => {
        const result = await response.json().catch(() => null);
        if (!response.ok || !result || !result.ok || Number(result.quantity) !== stock) {
          throw new Error(result?.error || 'Không lưu được số lượng. Vui lòng thử lại.');
        }
        row.dataset.initialQty = String(stock);
        row.dataset.available = '1';
        row.dataset.total = String(Number(row.dataset.unitPrice || 0) * stock);
        if (result.cart_count !== undefined) updateCartBadge(result.cart_count);
        recalc();
      }).catch((error) => {
        warning.textContent = error.message || 'Không lưu được số lượng. Vui lòng thử lại.';
        warning.hidden = false;
      });
    };
    const showStockWarning = (stock) => {
      warning.textContent = 'Vượt quá số lượng tồn kho.\nSố lượng còn lại: ' + stock;
      adjusted.value = '1';
      qty.value = String(stock);
      warning.hidden = false;
      const unitPrice = Number(row.dataset.unitPrice || 0);
      row.dataset.total = String(unitPrice * stock);
      recalc();
      saveClampedQuantity(stock);
    };
    const sync = (wanted, chooseAvailable = false, autoClamp = false) => {
      const colorVariants = variants.filter((v) => Number(v.color_id) === Number(color.value));
      size.replaceChildren();
      colorVariants.forEach((v) => {
        const option = document.createElement('option');
        option.value = String(v.size_id);
        option.textContent = v.size_name;
        option.disabled = Number(v.stock) < 1 || (v.tinh_trang !== null && v.tinh_trang !== 'DANG_BAN');
        size.append(option);
      });
      const choice = colorVariants.find((v) => Number(v.size_id) === Number(wanted) && !chooseAvailable)
        || colorVariants.find((v) => Number(v.stock) > 0 && (v.tinh_trang === null || v.tinh_trang === 'DANG_BAN') && Number(v.size_id) === Number(wanted))
        || (chooseAvailable ? colorVariants.find((v) => Number(v.stock) > 0 && (v.tinh_trang === null || v.tinh_trang === 'DANG_BAN')) : null)
        || colorVariants[0];
      if (!choice) { const option = document.createElement('option'); option.textContent = 'Hết hàng'; size.append(option); target.value = ''; return false; }
      size.value = String(choice.size_id); target.value = String(choice.id); qty.max = String(choice.stock);
      const productActive = row.dataset.productActive === '1';
      const variantAvailable = productActive && Number(choice.stock) > 0 && (choice.tinh_trang === null || choice.tinh_trang === 'DANG_BAN') && choice.don_gia !== null;
      qty.readOnly = !variantAvailable;
      form.querySelector('.checkout-minus').disabled = !variantAvailable;
      form.querySelector('.checkout-plus').disabled = !variantAvailable;
      if (variantAvailable && Number(qty.value) > Number(choice.stock)) {
        if (autoClamp) {
          showStockWarning(Number(choice.stock));
        } else {
          qty.value = String(choice.stock);
          adjusted.value = '1';
        }
      }
      const colorName = (color.options[color.selectedIndex]?.textContent || '').trim().toLowerCase();
      const swatches = {'trắng':'#f4f4f1','đen':'#202124','nâu':'#753c3c','đỏ':'#b52d37','xanh':'#315c82','dark navy':'#202c46','navy':'#202c46','be':'#d6c4a2','kem':'#e6ddc8','xám':'#92959a','ghi':'#92959a','xanh rêu':'#59634c'};
      const matchedSwatch = Object.keys(swatches).sort((a, b) => b.length - a.length).find((name) => colorName.includes(name));
      form.querySelector('.checkout-color-chip').style.backgroundColor = swatches[colorName] || (matchedSwatch ? swatches[matchedSwatch] : '#777');
      form.querySelector('.checkout-color-chip').style.border = ['trắng','kem','be'].includes(colorName) ? '1px solid #c8c8c8' : '0';
      return variantAvailable;
    };
    sync(start?.size_id, false, true);
    const submit = () => form.requestSubmit();
    const removeItem = () => {
      target.value = String(sourceId);
      action.value = 'remove';
      form.requestSubmit();
    };
    const showInvalidQuantityError = (stock) => {
      warning.textContent = stock > 0
        ? 'Vui lòng nhập số nguyên từ 1 đến ' + stock + ' (hoặc 0 để xóa).'
        : 'Sản phẩm hiện đã hết hàng.';
      adjusted.value = '0';
      warning.hidden = false;
    };
    const commitQuantity = () => {
      const raw = qty.value.trim();
      const stock = readMaxStock(qty);
      const badInput = Boolean(qty.validity && qty.validity.badInput);
      const entered = Number(raw);
      if (badInput || raw === '' || !Number.isFinite(entered) || !Number.isInteger(entered) || entered < 0) {
        showInvalidQuantityError(stock);
        return;
      }
      if (entered === 0) { removeItem(); return; }
      if (stock < 1) {
        showInvalidQuantityError(0);
        return;
      }
      if (entered > stock) { showStockWarning(stock); return; }
      if (adjusted.value === '1' && !warning.hidden) return;
      warning.hidden = true;
      adjusted.value = '0';
      action.value = 'update';
      qty.value = String(entered);
      submit();
    };
    const readValidBaseQuantity = () => {
      const rawQty = qty.value.trim();
      const parsedQty = Number(rawQty);
      return (!qty.validity?.badInput && rawQty !== '' && Number.isInteger(parsedQty) && parsedQty > 0)
        ? parsedQty
        : Math.max(1, Number(row.dataset.initialQty) || 1);
    };
    color.addEventListener('change', () => {
      qty.value = String(readValidBaseQuantity());
      warning.hidden = true;
      adjusted.value = '0';
      if (sync(null, true, false)) {
        action.value = 'update';
        submit();
      } else {
        if (start) color.value = String(start.color_id);
        sync(start?.size_id, false, false);
      }
    });
    size.addEventListener('change', () => {
      const v = variants.find((x) => Number(x.color_id) === Number(color.value) && Number(x.size_id) === Number(size.value));
      if (v) {
        qty.value = String(readValidBaseQuantity());
        warning.hidden = true;
        adjusted.value = '0';
        target.value = String(v.id);
        action.value = 'update';
        if (Number(v.stock) > 0 && Number(qty.value) > Number(v.stock)) {
          qty.value = String(v.stock);
          adjusted.value = '1';
        }
        submit();
      }
    });
    form.querySelector('.checkout-minus').addEventListener('click', () => {
      const next = readValidBaseQuantity() - 1;
      if (next <= 0) { removeItem(); return; }
      qty.value = String(next);
      warning.hidden = true;
      adjusted.value = '0';
      action.value = 'update';
      submit();
    });
    form.querySelector('.checkout-plus').addEventListener('click', () => {
      const stock = readMaxStock(qty);
      if (stock < 1) return;
      const next = readValidBaseQuantity() + 1;
      if (next > stock) { showStockWarning(stock); return; }
      qty.value = String(next);
      warning.hidden = true;
      adjusted.value = '0';
      action.value = 'update';
      submit();
    });
    qty.addEventListener('input', () => {
      const raw = qty.value.trim();
      const val = Number(raw);
      const stock = readMaxStock(qty);
      if (!qty.validity?.badInput && raw !== '' && Number.isInteger(val) && val >= 0 && (stock < 1 || val <= stock)) {
        warning.hidden = true;
        adjusted.value = '0';
      }
    });
    qty.addEventListener('change', commitQuantity);
    qty.addEventListener('keydown', (event) => {
      if (event.key === 'Enter') {
        event.preventDefault();
        commitQuantity();
      }
    });
  });
  recalc();
  let cartSyncInFlight = false;
  const syncCartOnReturn = async () => {
    if (document.visibilityState === 'hidden' || cartSyncInFlight) return;
    if (document.activeElement && document.activeElement.closest('.checkout-edit')) return;
    const cartForm = document.querySelector('.checkout-select-all form');
    if (!cartForm) return;
    cartSyncInFlight = true;
    try {
      const body = new FormData(cartForm);
      body.set('action', 'sync');
      body.set('_ajax', 'cart_update');
      const response = await fetch(cartForm.dataset.ajaxAction || cartForm.getAttribute('action'), {
        method: 'POST',
        body,
        credentials: 'same-origin',
        headers: {'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json'}
      });
      const result = await response.json();
      if (!response.ok || !result.ok) return;
      const localItems = rows.map((row) => {
        const form = row.querySelector('.checkout-edit');
        return [Number(form.querySelector('[name="source_variant_id"]').value), Number(row.dataset.initialQty || 0)];
      }).sort((a, b) => a[0] - b[0]);
      const serverItems = (result.items || []).map((item) => [Number(item.variant_id), Number(item.quantity)]).sort((a, b) => a[0] - b[0]);
      if (JSON.stringify(localItems) !== JSON.stringify(serverItems)) window.location.reload();
    } catch (_) {
      // Leave the current view intact if the server cannot be reached.
    } finally {
      cartSyncInFlight = false;
    }
  };
  window.addEventListener('focus', syncCartOnReturn);
  document.addEventListener('visibilitychange', () => { if (!document.hidden) syncCartOnReturn(); });
  const recommendationTrack = document.getElementById('checkout-recommendation-track');
  document.querySelector('.recommendation-prev')?.addEventListener('click', () => recommendationTrack?.scrollBy({left: -recommendationTrack.clientWidth * 0.8, behavior: 'smooth'}));
  document.querySelector('.recommendation-next')?.addEventListener('click', () => recommendationTrack?.scrollBy({left: recommendationTrack.clientWidth * 0.8, behavior: 'smooth'}));
})();
</script>
<script src="<?= $e($appBase) ?>/assets/home.js?v=20261208-menu" defer></script>
</body>
</html>
