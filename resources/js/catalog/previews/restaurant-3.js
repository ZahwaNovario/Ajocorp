(() => {
  const root = document.querySelector('[data-preview-root="restaurant-3"]');
  if (!root) {
    return;
  }

  const PHONE = '6285188627365';

  function onReady(callback) {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', callback, { once: true });
    } else {
      callback();
    }
  }

  /* ---------------- OPEN BADGE ---------------- */

  function updateOpenBadge() {
    const hour = new Date().getHours();
    const open = hour >= 10 && hour < 22;
    const dot = root.querySelector('[data-open-dot]');
    const text = root.querySelector('[data-open-text]');

    if (dot) {
      dot.classList.toggle('sate-hero__dot--open', open);
      dot.classList.toggle('sate-hero__dot--closed', !open);
    }

    if (text) {
      text.textContent = open ? 'Sedang bakar' : 'Tutup, buka besok 10:00';
    }
  }

  /* ---------------- MENU FILTER ---------------- */

  function setupMenuFilter() {
    const pills = Array.from(root.querySelectorAll('[data-filter]'));
    const cards = Array.from(root.querySelectorAll('[data-menu-card]'));

    if (!pills.length) {
      return;
    }

    function applyFilter(filter) {
      pills.forEach((pill) => {
        const active = pill.dataset.filter === filter;
        pill.classList.toggle('sate-filter-pill--active', active);
        pill.setAttribute('aria-pressed', active ? 'true' : 'false');
      });

      cards.forEach((card) => {
        card.hidden = !(filter === 'Semua' || card.dataset.category === filter);
      });
    }

    pills.forEach((pill) => {
      pill.addEventListener('click', () => applyFilter(pill.dataset.filter || 'Semua'));
    });
  }

  /* ---------------- MENU CART ---------------- */

  function setupMenuCart() {
    const cards = Array.from(root.querySelectorAll('[data-menu-card]'));
    const bar = root.querySelector('[data-cart-bar]');
    const countElement = root.querySelector('[data-cart-count]');
    const totalElement = root.querySelector('[data-cart-total]');
    const orderLink = root.querySelector('[data-cart-order]');

    const items = cards.map((card) => {
      const priceElement = card.querySelector('.sate-menu-card__price');
      const name = card.dataset.itemName || '';

      return {
        name,
        price: Number(card.dataset.itemPrice) || 0,
        label: priceElement ? priceElement.textContent.trim() : '',
        addButton: card.querySelector('[data-item-add]'),
        removeButton: card.querySelector('[data-item-remove]'),
        qtyElement: card.querySelector('[data-item-qty]'),
      };
    });

    const cart = Object.create(null);

    function renderCart() {
      let count = 0;
      let total = 0;

      items.forEach((item) => {
        const qty = cart[item.name] || 0;
        count += qty;
        total += qty * item.price;

        if (item.qtyElement) {
          item.qtyElement.hidden = qty <= 0;
          item.qtyElement.textContent = String(qty);
        }
        if (item.removeButton) {
          item.removeButton.hidden = qty <= 0;
        }
      });

      if (bar) {
        bar.hidden = count <= 0;
      }
      if (countElement) {
        countElement.textContent = String(count);
      }
      if (totalElement) {
        totalElement.textContent = total.toLocaleString('id-ID');
      }

      if (orderLink) {
        const lines = items
          .filter((item) => cart[item.name])
          .map((item) => `${cart[item.name]}x ${item.name} (${item.label})`);
        const message = `Halo Sate Madura Pak Karto, saya mau pesan:\n\n${lines.join('\n')}\n\nTotal: Rp ${total.toLocaleString('id-ID')}\n\nMohon konfirmasi ya.`;
        orderLink.href = `https://wa.me/${PHONE}?text=${encodeURIComponent(message)}`;
      }
    }

    function addToCart(name) {
      if (!name) {
        return;
      }
      cart[name] = (cart[name] || 0) + 1;
      renderCart();
    }

    function removeFromCart(name) {
      if (!name || !cart[name]) {
        return;
      }
      if (cart[name] > 1) {
        cart[name] -= 1;
      } else {
        delete cart[name];
      }
      renderCart();
    }

    items.forEach((item) => {
      if (item.addButton) {
        item.addButton.addEventListener('click', () => addToCart(item.name));
      }
      if (item.removeButton) {
        item.removeButton.addEventListener('click', () => removeFromCart(item.name));
      }
    });

    renderCart();
  }

  /* ---------------- BRANCH TABS ---------------- */

  function setupBranchTabs() {
    const tabs = Array.from(root.querySelectorAll('[data-branch-tab]'));
    const panels = Array.from(root.querySelectorAll('[data-branch-panel]'));

    if (!tabs.length) {
      return;
    }

    function setBranch(index) {
      tabs.forEach((tab) => {
        const active = Number(tab.dataset.branchTab) === index;
        tab.classList.toggle('sate-branch-tab--active', active);
        tab.setAttribute('aria-pressed', active ? 'true' : 'false');
      });

      panels.forEach((panel) => {
        panel.hidden = Number(panel.dataset.branchPanel) !== index;
      });
    }

    tabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        const index = Number(tab.dataset.branchTab);
        if (!Number.isNaN(index)) {
          setBranch(index);
        }
      });
    });
  }

  onReady(() => {
    updateOpenBadge();
    setupMenuFilter();
    setupMenuCart();
    setupBranchTabs();
  });
})();
