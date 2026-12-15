(() => {
  const seedNode = document.getElementById('variant-seed');
  const rowsNode = document.getElementById('variant-rows');
  if (!seedNode || !rowsNode) return;

  const seed = JSON.parse(seedNode.textContent || '{}');
  const existing = new Map((seed.variants || []).map(v => [`${v.ma_mau}:${v.ma_kich_thuoc}`, v]));
  const colorInputs = [...document.querySelectorAll('.color-choice')];
  const sizeInputs = [...document.querySelectorAll('.size-choice')];

  for (const id of seed.selected_colors || []) {
    const input = document.querySelector(`.color-choice[value="${id}"]`);
    if (input) input.checked = true;
  }
  for (const id of seed.selected_sizes || []) {
    const input = document.querySelector(`.size-choice[value="${id}"]`);
    if (input) input.checked = true;
  }

  const countNode = document.getElementById('variant-count');
  const colorCountNode = document.getElementById('color-count');
  const sizeCountNode = document.getElementById('size-count');
  const step3CountNode = document.getElementById('step3-count');
  const btnAllCountNode = document.getElementById('btn-all-count');
  const submitWideBtn = document.getElementById('submit-variants-btn');
  const step3Box = document.getElementById('step3-box');

  const escapeHtml = value => String(value).replace(/[&<>"']/g, char => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
  }[char]));

  // Pre-select colors & sizes from existing variants when editing
  for (const variant of seed.variants || []) {
    const color = document.querySelector(`.color-choice[value="${variant.ma_mau}"]`);
    const size = document.querySelector(`.size-choice[value="${variant.ma_kich_thuoc}"]`);
    if (color) color.checked = true;
    if (size) size.checked = true;
  }

  // Track live edits in DOM before re-render
  const captureCurrentInputs = () => {
    rowsNode.querySelectorAll('tr').forEach(tr => {
      const colorId = tr.querySelector('input[name$="[color_id]"]')?.value;
      const sizeId = tr.querySelector('input[name$="[size_id]"]')?.value;
      if (!colorId || !sizeId) return;
      const key = `${colorId}:${sizeId}`;
      const active = tr.querySelector('input[name$="[active]"]')?.checked ?? true;
      const stock = tr.querySelector('input[name$="[stock]"]')?.value ?? '0';
      const price = tr.querySelector('input[name$="[price]"]')?.value ?? '0';
      existing.set(key, {
        ma_mau: Number(colorId),
        ma_kich_thuoc: Number(sizeId),
        tinh_trang: active ? 'DANG_BAN' : 'NGUNG_KINH_DOANH',
        so_luong_ton: Number(stock),
        don_gia: Number(price)
      });
    });
  };

  const updateCounts = () => {
    const selectedColors = colorInputs.filter(i => i.checked).length;
    const selectedSizes = sizeInputs.filter(i => i.checked).length;
    const totalRows = rowsNode.querySelectorAll('tr').length;
    const activeRows = rowsNode.querySelectorAll('input[name$="[active]"]:checked').length;

    if (colorCountNode) colorCountNode.textContent = `Đã chọn ${selectedColors} màu`;
    if (sizeCountNode) sizeCountNode.textContent = `Đã chọn ${selectedSizes} kích cỡ`;
    if (countNode) countNode.textContent = `ĐÃ CHỌN ${activeRows}/${totalRows} TỔ HỢP`;
    if (step3CountNode) step3CountNode.textContent = `${activeRows}/${totalRows}`;
    if (btnAllCountNode) btnAllCountNode.textContent = `${totalRows}`;
    if (submitWideBtn) submitWideBtn.textContent = `LƯU SẢN PHẨM & TẠO ${activeRows} BIẾN THỂ ĐÃ CHỌN`;
  };

  const render = () => {
    captureCurrentInputs();
    const selectedColors = colorInputs.filter(i => i.checked);
    const selectedSizes = sizeInputs.filter(i => i.checked);
    const combinations = selectedColors.flatMap(c => selectedSizes.map(s => [c, s]));

    if (step3Box) {
      step3Box.style.display = combinations.length > 0 ? '' : 'none';
    }

    rowsNode.innerHTML = combinations.map(([colorInput, sizeInput], index) => {
      const color = seed.colors.find(x => String(x.id) === colorInput.value);
      const size = seed.sizes.find(x => String(x.id) === sizeInput.value);
      const key = `${colorInput.value}:${sizeInput.value}`;
      const old = existing.get(key) || {};
      const active = old.tinh_trang !== 'NGUNG_KINH_DOANH';
      const stockVal = old.so_luong_ton !== undefined ? Number(old.so_luong_ton) : 50;
      const priceVal = old.don_gia !== undefined ? Number(old.don_gia) : 350000;

      return `<tr>
        <td><input type="checkbox" class="ap-row-check" name="variants[${index}][active]" value="1" ${active ? 'checked' : ''} aria-label="Đang bán"></td>
        <td>
          <strong>${escapeHtml(color?.name || '')} — SIZE ${escapeHtml(size?.name || '')}</strong>
          <input type="hidden" name="variants[${index}][color_id]" value="${colorInput.value}">
          <input type="hidden" name="variants[${index}][size_id]" value="${sizeInput.value}">
        </td>
        <td><input class="ap-number" type="number" name="variants[${index}][stock]" min="0" step="1" required value="${stockVal}"></td>
        <td><input class="ap-number" type="number" name="variants[${index}][price]" min="0" step="1" required value="${priceVal}"></td>
      </tr>`;
    }).join('');

    updateCounts();
  };

  rowsNode.addEventListener('change', event => {
    if (event.target.matches('input[name$="[active]"]')) {
      updateCounts();
    }
  });

  [...colorInputs, ...sizeInputs].forEach(input => input.addEventListener('change', render));

  // Color search filter
  const colorSearch = document.getElementById('color-search');
  if (colorSearch) {
    colorSearch.addEventListener('input', () => {
      const q = colorSearch.value.trim().toLowerCase();
      document.querySelectorAll('#color-list .ap-choice').forEach(label => {
        const name = label.dataset.colorName || '';
        label.style.display = !q || name.includes(q) ? '' : 'none';
      });
    });
  }

  // Size filter tabs
  const sizeTabs = document.querySelectorAll('.ap-size-tab');
  sizeTabs.forEach(tab => {
    tab.addEventListener('click', () => {
      sizeTabs.forEach(t => t.classList.remove('active'));
      tab.classList.add('active');
      const filter = tab.dataset.sizeFilter || 'all';
      document.querySelectorAll('#size-list .ap-choice').forEach(label => {
        const type = label.dataset.sizeType || 'alpha';
        label.style.display = filter === 'all' || type === filter ? '' : 'none';
      });
    });
  });

  // Select / deselect all variants
  document.getElementById('select-all-variants')?.addEventListener('click', () => {
    rowsNode.querySelectorAll('input[name$="[active]"]').forEach(cb => { cb.checked = true; });
    updateCounts();
  });
  document.getElementById('deselect-all-variants')?.addEventListener('click', () => {
    rowsNode.querySelectorAll('input[name$="[active]"]').forEach(cb => { cb.checked = false; });
    updateCounts();
  });

  // Bulk apply stock & price to checked rows
  document.getElementById('apply-bulk-variants')?.addEventListener('click', () => {
    const bulkStock = document.getElementById('bulk-stock')?.value;
    const bulkPrice = document.getElementById('bulk-price')?.value;
    rowsNode.querySelectorAll('tr').forEach(tr => {
      const active = tr.querySelector('input[name$="[active]"]')?.checked;
      if (!active) return;
      if (bulkStock !== '' && bulkStock !== undefined) {
        const stockInput = tr.querySelector('input[name$="[stock]"]');
        if (stockInput) stockInput.value = bulkStock;
      }
      if (bulkPrice !== '' && bulkPrice !== undefined) {
        const priceInput = tr.querySelector('input[name$="[price]"]');
        if (priceInput) priceInput.value = bulkPrice;
      }
    });
  });

  // Image URL manager
  const urlInput = document.getElementById('image-url-input');
  const addUrlBtn = document.getElementById('add-image-url');
  const rawUrlsField = document.getElementById('image-urls-field');
  const previewList = document.getElementById('image-preview-list');

  const renderPreviews = () => {
    if (!rawUrlsField || !previewList) return;
    const urls = rawUrlsField.value.split(/\r?\n/).map(s => s.trim()).filter(Boolean);
    previewList.innerHTML = urls.map((url, idx) => `
      <div class="ap-image-chip">
        <img src="${escapeHtml(url)}" alt="">
        <button type="button" data-remove-idx="${idx}" title="Xóa ảnh">×</button>
      </div>
    `).join('');
  };

  if (addUrlBtn && urlInput && rawUrlsField) {
    addUrlBtn.addEventListener('click', () => {
      const val = urlInput.value.trim();
      if (!val) return;
      const current = rawUrlsField.value.split(/\r?\n/).map(s => s.trim()).filter(Boolean);
      if (!current.includes(val)) {
        current.push(val);
        rawUrlsField.value = current.join('\n');
        renderPreviews();
      }
      urlInput.value = '';
    });
    rawUrlsField.addEventListener('input', renderPreviews);
    previewList?.addEventListener('click', event => {
      const btn = event.target.closest('button[data-remove-idx]');
      if (!btn) return;
      const idx = Number(btn.dataset.removeIdx);
      const current = rawUrlsField.value.split(/\r?\n/).map(s => s.trim()).filter(Boolean);
      current.splice(idx, 1);
      rawUrlsField.value = current.join('\n');
      renderPreviews();
    });
    renderPreviews();
  }

  render();
})();
