(() => {
  const layout = document.querySelector('.pdp-layout');
  const isDiscontinued = layout?.dataset.discontinued === '1';
  const variantsEl = document.getElementById('pdp-variants-data');
  const toast = document.querySelector('.toast');
  let toastTimer = null;

  const showToast = (message) => {
    if (!toast) return;
    toast.textContent = message;
    toast.classList.add('is-visible');
    window.clearTimeout(toastTimer);
    toastTimer = window.setTimeout(() => toast.classList.remove('is-visible'), 3000);
  };

  // Gallery thumbnail & arrow switching
  const mainImage = document.getElementById('pdp-main-image');
  const thumbs = [...document.querySelectorAll('.pdp-thumb')];
  let currentImageIdx = 0;

  const setActiveImage = (index) => {
    if (!mainImage || thumbs.length === 0) return;
    currentImageIdx = (index + thumbs.length) % thumbs.length;
    const target = thumbs[currentImageIdx];
    mainImage.src = target.dataset.image;
    thumbs.forEach((btn, idx) => btn.classList.toggle('is-active', idx === currentImageIdx));
  };

  thumbs.forEach((btn, idx) => btn.addEventListener('click', () => setActiveImage(idx)));
  document.querySelector('.pdp-stage-prev')?.addEventListener('click', () => setActiveImage(currentImageIdx - 1));
  document.querySelector('.pdp-stage-next')?.addEventListener('click', () => setActiveImage(currentImageIdx + 1));

  // Related product card click delegation
  document.querySelectorAll('.product-card[data-product-url]').forEach((card) => {
    card.addEventListener('click', (event) => {
      if (event.target.closest('a, button')) return;
      window.location.href = card.dataset.productUrl;
    });
  });

  if (!layout || !variantsEl) return;

  let variants = [];
  try {
    variants = JSON.parse(variantsEl.textContent || '[]');
  } catch (_) {
    variants = [];
  }

  const colorButtons = [...document.querySelectorAll('#pdp-color-list .pdp-pill')];
  const sizeButtons = [...document.querySelectorAll('#pdp-size-list .pdp-pill')];
  const selectedColorLabel = document.getElementById('pdp-selected-color');
  const selectedSizeLabel = document.getElementById('pdp-selected-size');
  const priceEl = document.getElementById('pdp-price');
  const originalPriceEl = document.getElementById('pdp-original-price');
  const stockEl = document.getElementById('pdp-stock-text');
  const variantIdInput = document.getElementById('pdp-variant-id');
  const qtyInput = document.getElementById('pdp-qty-input');
  const purchaseError = document.getElementById('pdp-purchase-error');
  const soldOutOverlay = document.getElementById('pdp-soldout-overlay');
  const mainStage = document.querySelector('.pdp-main-stage');
  const minusButton = document.getElementById('pdp-qty-minus');
  const plusButton = document.getElementById('pdp-qty-plus');
  const addCartBtn = document.getElementById('pdp-add-cart');
  const buyNowBtn = document.getElementById('pdp-buy-now');

  const formatMoney = (amount) => {
    if (amount === null || amount === undefined || Number.isNaN(Number(amount))) {
      return 'Liên hệ';
    }
    return `${Math.round(Number(amount)).toLocaleString('vi-VN')}₫`;
  };

  let activeColorId = Number(colorButtons.find((b) => b.classList.contains('is-active'))?.dataset.colorId || 0);
  let activeSizeId = Number(sizeButtons.find((b) => b.classList.contains('is-active'))?.dataset.sizeId || 0);

  const findVariant = (colorId, sizeId) =>
    variants.find((v) => v.color_id === colorId && v.size_id === sizeId) || null;
  const remainingForCustomer = (variant) =>
    Math.max(0, Number(variant?.stock || 0) - Number(variant?.cart_quantity || 0));
  const clearPurchaseError = () => {
    if (purchaseError) purchaseError.hidden = true;
  };
  const showPurchaseError = (message) => {
    if (!purchaseError) return;
    purchaseError.textContent = message;
    purchaseError.hidden = false;
  };

  const syncUi = () => {
    sizeButtons.forEach((btn) => {
      const sizeId = Number(btn.dataset.sizeId);
      const match = findVariant(activeColorId, sizeId);
      const available = !isDiscontinued && match !== null && remainingForCustomer(match) > 0;
      btn.disabled = isDiscontinued || !available;
      btn.classList.toggle('is-unavailable', !available);
    });

    let current = findVariant(activeColorId, activeSizeId);
    if (!current || remainingForCustomer(current) <= 0) {
      const fallback = variants.find((v) => v.color_id === activeColorId && remainingForCustomer(v) > 0);
      if (fallback) {
        activeSizeId = fallback.size_id;
        current = fallback;
      }
    }

    colorButtons.forEach((btn) => {
      const isMatch = Number(btn.dataset.colorId) === activeColorId;
      btn.disabled = isDiscontinued;
      btn.classList.toggle('is-active', isMatch);
      if (isMatch && selectedColorLabel) selectedColorLabel.textContent = btn.dataset.colorName || '';
    });

    sizeButtons.forEach((btn) => {
      const isMatch = Number(btn.dataset.sizeId) === activeSizeId;
      btn.classList.toggle('is-active', isMatch);
      if (isMatch && selectedSizeLabel) selectedSizeLabel.textContent = btn.dataset.sizeName || '';
    });

    const remaining = remainingForCustomer(current);
    const inStock = current !== null && current.stock > 0;
    if (variantIdInput) variantIdInput.value = current ? String(current.id) : '';
    if (priceEl && current) priceEl.textContent = formatMoney(current.price);

    if (originalPriceEl && current) {
      if (current.original_price !== null) {
        originalPriceEl.textContent = formatMoney(current.original_price);
        originalPriceEl.hidden = false;
      } else {
        originalPriceEl.hidden = true;
      }
    }

    if (stockEl) {
      stockEl.classList.toggle('is-out', !inStock);
      stockEl.innerHTML = inStock && remaining > 0
        ? `Có thể thêm <strong>${remaining}</strong> sản phẩm`
        : inStock
          ? 'Bạn đã có đủ số lượng tồn kho này trong giỏ hàng'
          : 'Tạm hết hàng cho lựa chọn này';
    }

    if (qtyInput) {
      const maxQty = inStock && !isDiscontinued ? remaining : 0;
      qtyInput.max = String(maxQty);
      qtyInput.disabled = isDiscontinued || !inStock || maxQty < 1;
      if (maxQty > 0) {
        const val = Math.max(1, Math.min(maxQty, Number.parseInt(qtyInput.value || '1', 10) || 1));
        qtyInput.value = String(val);
      }
    }

    if (addCartBtn) addCartBtn.disabled = isDiscontinued || !inStock;
    if (buyNowBtn) buyNowBtn.disabled = isDiscontinued || !inStock;
    if (isDiscontinued && stockEl) {
      stockEl.textContent = 'Tạm ngừng bán';
      stockEl.classList.add('is-out');
      stockEl.classList.add('is-discontinued-message');
    }
    document.getElementById('pdp-qty-minus')?.toggleAttribute('disabled', isDiscontinued);
    document.getElementById('pdp-qty-plus')?.toggleAttribute('disabled', isDiscontinued);
    const canAdd = !isDiscontinued && inStock && remaining > 0;
    if (soldOutOverlay) soldOutOverlay.hidden = inStock || isDiscontinued;
    if (mainStage) mainStage.classList.toggle('is-sold-out', !inStock && !isDiscontinued);
    if (minusButton) minusButton.disabled = !canAdd;
    if (plusButton) plusButton.disabled = !canAdd;
    if (addCartBtn) addCartBtn.disabled = !canAdd;
    if (buyNowBtn) buyNowBtn.disabled = !canAdd;
  };

  colorButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
      clearPurchaseError();
      activeColorId = Number(btn.dataset.colorId);
      syncUi();
    });
  });

  sizeButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
      if (btn.disabled) return;
      clearPurchaseError();
      activeSizeId = Number(btn.dataset.sizeId);
      syncUi();
    });
  });

  const adjustQty = (delta) => {
    if (!qtyInput) return;
    const currentVal = Number.parseInt(qtyInput.value || '1', 10) || 1;
    qtyInput.value = String(Math.max(1, Math.min(999, currentVal + delta)));
    clearPurchaseError();
  };

  document.getElementById('pdp-qty-minus')?.addEventListener('click', () => adjustQty(-1));
  document.getElementById('pdp-qty-plus')?.addEventListener('click', () => adjustQty(1));
  qtyInput?.addEventListener('input', clearPurchaseError);

  const notifySelection = (actionLabel) => {
    const current = findVariant(activeColorId, activeSizeId);
    if (!current || current.stock <= 0) {
      showToast('Vui lòng chọn màu sắc và kích thước còn hàng.');
      return;
    }
    const qty = Number.parseInt(qtyInput?.value || '1', 10) || 1;
    const productName = layout.dataset.productName || 'sản phẩm';
    showToast(`${actionLabel}: ${productName} (${current.color_name} · ${current.size_name} × ${qty}).`);
  };

  document.getElementById('pdp-purchase-form')?.addEventListener('submit', (event) => {
    const current = findVariant(activeColorId, activeSizeId);
    const rawQty = qtyInput?.value.trim() || '';
    const qty = rawQty === '' ? NaN : Number(rawQty);
    if (!Number.isInteger(qty) || qty <= 0) {
      event.preventDefault();
      if (qtyInput && qty === 0) qtyInput.value = '1';
      showPurchaseError('Số lượng không hợp lệ.');
      return;
    }
    if (!current || current.stock < 1 || remainingForCustomer(current) < 1) {
      event.preventDefault();
      showPurchaseError('Biến thể này hiện đã hết hàng.');
      return;
    }
    const remaining = remainingForCustomer(current);
    if (qty > remaining) {
      event.preventDefault();
      if (qtyInput) qtyInput.value = String(remaining);
      showPurchaseError(`Vượt quá số lượng tồn kho. Số lượng còn lại: ${remaining}`);
      return;
    }
    clearPurchaseError();
  });

  buyNowBtn?.addEventListener('click', () => document.getElementById('pdp-purchase-form')?.requestSubmit());

  syncUi();
})();
