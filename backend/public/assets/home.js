(() => {
  document.querySelectorAll('.site-header form.search[data-suggest-url]').forEach((homeSearch, searchIndex) => {
    const searchInput = homeSearch.querySelector('input[name="q"]');
    let suggestions = homeSearch.querySelector('.search-suggestions');
    if (!suggestions) {
      suggestions = document.createElement('div');
      suggestions.className = 'search-suggestions';
      suggestions.setAttribute('role', 'listbox');
      suggestions.hidden = true;
      homeSearch.append(suggestions);
    }
    if (!suggestions.id) suggestions.id = `header-search-suggestions-${searchIndex + 1}`;
    searchInput?.setAttribute('aria-controls', suggestions.id);
    searchInput?.setAttribute('aria-expanded', 'false');
    const suggestUrl = homeSearch.dataset.suggestUrl;
    let suggestTimer;
    let activeRequest = null;

    const closeSuggestions = () => {
      suggestions.hidden = true;
      suggestions.replaceChildren();
      searchInput?.setAttribute('aria-expanded', 'false');
    };
    const showMessage = (message) => {
      suggestions.replaceChildren();
      const row = document.createElement('div');
      row.className = 'search-suggestion-message';
      row.setAttribute('role', 'status');
      row.textContent = message;
      suggestions.append(row);
      suggestions.hidden = false;
      searchInput?.setAttribute('aria-expanded', 'true');
    };
    const productImageUrl = (path) => {
      const value = String(path || '').trim();
      if (!value) return '';
      if (/^(https?:)?\/\//i.test(value) || value.startsWith('/')) return value;
      const basePath = new URL(suggestUrl, window.location.href).pathname.replace(/\/tim-kiem\/goi-y\/?$/, '');
      return `${basePath}/${value.replace(/^\.\//, '').replace(/^\//, '')}`;
    };

    searchInput?.addEventListener('input', () => {
      window.clearTimeout(suggestTimer);
      activeRequest?.abort();
      const query = searchInput.value.trim();
      if (query.length < 2) {
        closeSuggestions();
        return;
      }

      showMessage('Đang tìm sản phẩm...');
      suggestTimer = window.setTimeout(async () => {
        const controller = new AbortController();
        activeRequest = controller;
        try {
          const response = await fetch(`${suggestUrl}?q=${encodeURIComponent(query)}`, {
            headers: { Accept: 'application/json' },
            signal: controller.signal,
          });
          if (!response.ok) throw new Error('suggest request failed');
          const payload = await response.json();
          if (searchInput.value.trim() !== query) return;
          const items = Array.isArray(payload.items) ? payload.items : [];
          suggestions.replaceChildren();
          if (!items.length) {
            showMessage('Không tìm thấy sản phẩm phù hợp.');
            return;
          }

          items.forEach((product) => {
            const link = document.createElement('a');
            link.className = 'search-suggestion-item';
            link.href = `${new URL(suggestUrl, window.location.href).pathname.replace(/\/tim-kiem\/goi-y\/?$/, '')}/san-pham/${encodeURIComponent(product.ma_san_pham)}`;
            link.setAttribute('role', 'option');
            const imageUrl = productImageUrl(product.hinh_anh);
            if (imageUrl) {
              const image = document.createElement('img');
              image.src = imageUrl;
              image.alt = '';
              image.loading = 'lazy';
              image.onerror = () => image.remove();
              link.append(image);
            } else {
              const placeholder = document.createElement('span');
              placeholder.className = 'search-suggestion-placeholder';
              placeholder.textContent = 'TORANO';
              link.append(placeholder);
            }

            const details = document.createElement('span');
            details.className = 'search-suggestion-details';
            const name = document.createElement('strong');
            name.textContent = String(product.ten_san_pham || 'Sản phẩm');
            const meta = document.createElement('small');
            const brand = String(product.thuong_hieu || '').trim();
            const price = Number(product.don_gia);
            const formattedPrice = Number.isFinite(price)
              ? new Intl.NumberFormat('vi-VN').format(price) + ' ₫'
              : 'Liên hệ';
            meta.textContent = [brand, formattedPrice].filter(Boolean).join(' · ');
            details.append(name, meta);
            link.append(details);
            suggestions.append(link);
          });
          suggestions.hidden = false;
          searchInput.setAttribute('aria-expanded', 'true');
        } catch (error) {
          if (error.name !== 'AbortError') showMessage('Không tải được gợi ý. Bạn có thể nhấn Enter để tìm kiếm.');
        }
      }, 220);
    });

    searchInput?.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') closeSuggestions();
      if (event.key === 'ArrowDown' && !suggestions.hidden) {
        event.preventDefault();
        suggestions.querySelector('a')?.focus();
      }
    });
    suggestions?.addEventListener('keydown', (event) => {
      const links = [...suggestions.querySelectorAll('a')];
      const index = links.indexOf(document.activeElement);
      if (event.key === 'ArrowDown') {
        event.preventDefault();
        links[Math.min(index + 1, links.length - 1)]?.focus();
      } else if (event.key === 'ArrowUp') {
        event.preventDefault();
        if (index <= 0) searchInput?.focus(); else links[index - 1]?.focus();
      } else if (event.key === 'Escape') {
        closeSuggestions();
        searchInput?.focus();
      }
    });
    document.addEventListener('click', (event) => {
      if (!homeSearch.contains(event.target)) closeSuggestions();
    });
    homeSearch.addEventListener('submit', () => closeSuggestions());
  });

  const slides = [...document.querySelectorAll('.hero-slide')];
  const dots = [...document.querySelectorAll('.hero-dots button')];
  let active = 0;
  const showSlide = (index) => {
    active = (index + slides.length) % slides.length;
    slides.forEach((slide, i) => slide.classList.toggle('is-active', i === active));
    dots.forEach((dot, i) => dot.classList.toggle('is-active', i === active));
  };
  document.querySelector('.hero-prev')?.addEventListener('click', () => showSlide(active - 1));
  document.querySelector('.hero-next')?.addEventListener('click', () => showSlide(active + 1));
  let startX = 0;
  const hero = document.querySelector('.hero');
  hero?.addEventListener('touchstart', (event) => { startX = event.changedTouches[0].clientX; }, { passive: true });
  hero?.addEventListener('touchend', (event) => {
    const delta = event.changedTouches[0].clientX - startX;
    if (Math.abs(delta) > 45) showSlide(active + (delta < 0 ? 1 : -1));
  }, { passive: true });
  dots.forEach((dot, index) => dot.addEventListener('click', () => showSlide(index)));
  if (slides.length > 1) window.setInterval(() => showSlide(active + 1), 5000);

  document.querySelectorAll('.category-slider').forEach((slider) => {
    const track = slider.querySelector('.category-track');
    slider.querySelector('.category-prev')?.addEventListener('click', () => track.scrollBy({ left: -track.clientWidth * .7, behavior: 'smooth' }));
    slider.querySelector('.category-next')?.addEventListener('click', () => track.scrollBy({ left: track.clientWidth * .7, behavior: 'smooth' }));
  });
  const listingForm = document.querySelector('.listing-layout');
  let listingSearchTimer;
  listingForm?.addEventListener('change', (event) => {
    if (event.target.matches('input[type="checkbox"],input[type="radio"],select[name="sort"]')) listingForm.requestSubmit();
  });
  listingForm?.addEventListener('submit', () => {
    listingForm.action = listingForm.action.split('#')[0] + '#catalog';
  });
  listingForm?.querySelector('input[name="q"]')?.addEventListener('input', () => {
    window.clearTimeout(listingSearchTimer);
    listingSearchTimer = window.setTimeout(() => listingForm.requestSubmit(), 350);
  });
  const menuMega = document.querySelector('.nav-mega');
  const siteHeader = document.querySelector('.site-header');
  const menuTriggers = [...document.querySelectorAll('[data-menu-trigger]')];
  const menuPanels = [...document.querySelectorAll('[data-menu-panel]')];
  let menuCloseTimer;
  const setMegaMenu = (group) => {
    window.clearTimeout(menuCloseTimer);
    menuMega?.classList.add('is-open');
    menuPanels.forEach((panel) => panel.classList.toggle('is-active', panel.dataset.menuPanel === group));
    menuTriggers.forEach((trigger) => {
      const active = trigger.dataset.menuTrigger === group;
      trigger.setAttribute('aria-expanded', String(active));
    });
  };
  const closeMegaMenu = () => {
    menuCloseTimer = window.setTimeout(() => {
      menuMega?.classList.remove('is-open');
      menuPanels.forEach((panel) => panel.classList.remove('is-active'));
      menuTriggers.forEach((trigger) => trigger.setAttribute('aria-expanded', 'false'));
    }, 120);
  };
  menuTriggers.forEach((trigger) => {
    trigger.addEventListener('mouseenter', () => setMegaMenu(trigger.dataset.menuTrigger));
    trigger.addEventListener('focus', () => setMegaMenu(trigger.dataset.menuTrigger));
    trigger.addEventListener('click', (event) => {
      if (window.matchMedia('(hover: none)').matches) {
        event.preventDefault();
        const open = trigger.getAttribute('aria-expanded') === 'true';
        if (open) closeMegaMenu(); else setMegaMenu(trigger.dataset.menuTrigger);
      }
    });
  });
  menuMega?.addEventListener('mouseenter', () => window.clearTimeout(menuCloseTimer));
  menuMega?.addEventListener('mouseleave', closeMegaMenu);
  siteHeader?.addEventListener('mouseleave', closeMegaMenu);
  siteHeader?.addEventListener('mouseenter', () => window.clearTimeout(menuCloseTimer));
  siteHeader?.addEventListener('focusout', (event) => {
    if (!siteHeader.contains(event.relatedTarget)) closeMegaMenu();
  });
  document.querySelectorAll('.product-card[data-product-url]').forEach((card) => {
    card.addEventListener('click', (event) => {
      if (event.target.closest('a, button')) return;
      window.location.href = card.dataset.productUrl;
    });
    card.addEventListener('keydown', (event) => {
      if (event.key === 'Enter' && event.target === card) window.location.href = card.dataset.productUrl;
    });
  });
  document.querySelectorAll('[data-scroll="vouchers"]').forEach((button) => button.addEventListener('click', () => {
    const track = document.getElementById('vouchers');
    const card = track?.querySelector('.voucher');
    if (!track || !card) return;
    const gap = Number.parseFloat(getComputedStyle(track).columnGap) || 0;
    const distance = card.getBoundingClientRect().width + gap;
    const maxScroll = track.scrollWidth - track.clientWidth;
    const direction = Number(button.dataset.direction);
    const atEnd = track.scrollLeft >= maxScroll - 2;
    const atStart = track.scrollLeft <= 2;
    const left = direction > 0 && atEnd ? 0 : direction < 0 && atStart ? maxScroll : track.scrollLeft + direction * distance;
    track.scrollTo({ left, behavior: 'smooth' });
  }));

  let toastTimer;
  const toast = document.querySelector('.toast');
  document.querySelectorAll('.save-voucher').forEach((button) => button.addEventListener('click', () => {
    const code = button.dataset.code;
    try { localStorage.setItem('torano_saved_voucher', code); } catch (_) {}
    try {
      const m = document.cookie.match(/(?:^|; )torano_saved_vouchers=([^;]*)/);
      const list = m ? decodeURIComponent(m[1]).split(',').filter(Boolean) : [];
      if (!list.includes(code)) list.push(code);
      document.cookie = 'torano_saved_vouchers=' + encodeURIComponent(list.slice(-50).join(',')) + '; path=/; max-age=31536000; SameSite=Lax';
    } catch (_) {}
    toast.textContent = `Đã lưu mã ${code} cho lần mua hàng tiếp theo.`;
    toast.classList.add('is-visible');
    window.clearTimeout(toastTimer);
    toastTimer = window.setTimeout(() => toast.classList.remove('is-visible'), 2600);
  }));
  document.querySelector('.newsletter')?.addEventListener('submit', (event) => {
    event.preventDefault();
    toast.textContent = 'Cảm ơn bạn đã đăng ký nhận tin từ TORANO.';
    toast.classList.add('is-visible');
    window.clearTimeout(toastTimer);
    toastTimer = window.setTimeout(() => toast.classList.remove('is-visible'), 2600);
    event.currentTarget.reset();
  });
})();
