(() => {
  const SELECTOR = '[data-preview-root="saas-2"]';

  function readJson(root, selector) {
    const node = root.querySelector(selector);
    if (!node) {
      return null;
    }
    try {
      return JSON.parse(node.textContent || 'null');
    } catch {
      return null;
    }
  }

  function formatNumber(value) {
    if (value >= 1000000) {
      return (value / 1000000).toFixed(value >= 10000000 ? 0 : 1).replace('.', ',') + 'jt';
    }
    return value.toLocaleString('id-ID');
  }

  function fmtRp(value) {
    return 'Rp ' + value.toLocaleString('id-ID');
  }

  function init() {
    const root = document.querySelector(SELECTOR);
    if (!root) {
      return;
    }

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const kpiMap = readJson(root, 'script[data-kas-kpi]') || {};
    const tables = readJson(root, 'script[data-kas-tables]') || {};

    let toastTimer = null;
    function showToast(message) {
      const toast = root.querySelector('[data-kas-toast]');
      if (!toast) {
        return;
      }
      toast.textContent = message;
      toast.hidden = false;
      if (toastTimer) {
        window.clearTimeout(toastTimer);
      }
      toastTimer = window.setTimeout(() => {
        toast.hidden = true;
      }, 3500);
    }

    /* ------------------------------------------------------------
     * KPI tiles + table
     * ---------------------------------------------------------- */
    let activeTimeRange = 'bulan';
    let sortKey = 'deadline';
    let sortDir = 'asc';
    let kpiAnimated = [false, false, false, false];

    const kpiEls = Array.from(root.querySelectorAll('[data-kas-kpi]'));
    const tabs = Array.from(root.querySelectorAll('[data-kas-tab]'));
    const sortHeaders = Array.from(root.querySelectorAll('[data-kas-sort]'));
    const tbody = root.querySelector('[data-kas-tbody]');
    const rowTemplate = root.querySelector('[data-kas-row-template]');
    const tableCount = root.querySelector('[data-kas-table-count]');

    const getKpi = () => kpiMap[activeTimeRange] || kpiMap.bulan || {};
    const getTableData = () => tables[activeTimeRange] || [];

    function animateCounter(el, target, duration, prefix = '', suffix = '') {
      if (reduceMotion) {
        el.textContent = prefix + formatNumber(target) + suffix;
        return;
      }
      const start = performance.now();
      function tick(now) {
        const elapsed = now - start;
        const progress = Math.min(elapsed / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 4);
        const current = Math.round(target * eased);
        el.textContent = prefix + formatNumber(current) + suffix;
        if (progress < 1) {
          requestAnimationFrame(tick);
        }
      }
      requestAnimationFrame(tick);
    }

    function triggerKpiAnimation() {
      const kpi = getKpi();
      const targets = [
        { value: kpi.pendapatan || 0, prefix: 'Rp ', suffix: '' },
        { value: kpi.faktur || 0, prefix: 'Rp ', suffix: '' },
        { value: kpi.proyek || 0, prefix: '', suffix: '' },
        { value: kpi.klien || 0, prefix: '', suffix: '' },
      ];
      kpiEls.forEach((tile, index) => {
        const valueEl = tile.querySelector('.kas-dash__kpi-value');
        const target = targets[index];
        if (valueEl && target) {
          animateCounter(valueEl, target.value, 1200, target.prefix, target.suffix);
        }
      });
    }

    function applyKpiMeta() {
      const kpi = getKpi();
      const setDelta = (key, text) => {
        const el = root.querySelector(`[data-kas-delta="${key}"] [data-kas-delta-text]`);
        if (el) {
          el.textContent = text;
        }
      };
      const setSub = (key, text) => {
        const el = root.querySelector(`[data-kas-sub="${key}"]`);
        if (el) {
          el.textContent = text;
        }
      };
      setDelta('pendapatan', kpi.pendapatanDelta || '');
      setDelta('faktur', kpi.fakturDelta || '');
      setSub('faktur', `${kpi.fakturCount ?? 0} faktur`);
      setSub('proyek', kpi.proyekSub || '');
      setSub('klien', kpi.klienSub || '');
    }

    function sortedTable() {
      const data = [...getTableData()];
      const key = sortKey;
      const direction = sortDir === 'asc' ? 1 : -1;
      return data.sort((a, b) => {
        if (key === 'nilai') {
          return (a.nilai - b.nilai) * direction;
        }
        if (key === 'klien') {
          return a.klien.localeCompare(b.klien) * direction;
        }
        if (key === 'proyek') {
          return a.proyek.localeCompare(b.proyek) * direction;
        }
        if (key === 'status') {
          return a.status.localeCompare(b.status) * direction;
        }
        return 0;
      });
    }

    function renderTable() {
      if (!tbody || !rowTemplate) {
        return;
      }
      const rows = sortedTable();
      const total = getTableData().length;
      tbody.textContent = '';
      rows.forEach((row) => {
        const fragment = rowTemplate.content.cloneNode(true);
        const tr = fragment.querySelector('tr');
        if (!tr) {
          return;
        }
        const setCell = (name, text) => {
          const el = tr.querySelector(`[data-cell="${name}"]`);
          if (el) {
            el.textContent = text;
          }
        };
        setCell('proyek', row.proyek);
        setCell('sub', row.sub);
        setCell('klien', row.klien);
        setCell('nilai', fmtRp(row.nilai));
        setCell('status', row.status);
        setCell('deadline', row.deadline);
        const statusWrap = tr.querySelector('[data-cell="status-wrap"]');
        if (statusWrap) {
          statusWrap.classList.add('kas-dash__status--' + String(row.status).toLowerCase());
        }
        tbody.appendChild(fragment);
      });
      if (tableCount) {
        tableCount.textContent = `Menampilkan 1-${rows.length} dari ${total} proyek`;
      }
    }

    function updateSortHeaders() {
      sortHeaders.forEach((th) => {
        const key = th.dataset.kasSort;
        const active = key === sortKey;
        th.classList.toggle('kas-dash__th--active', active);
        th.setAttribute('aria-sort', active ? (sortDir === 'asc' ? 'ascending' : 'descending') : 'none');
        const arrow = th.querySelector('[data-kas-sort-arrow]');
        if (arrow) {
          arrow.hidden = !active;
          arrow.textContent = active ? (sortDir === 'asc' ? '\u25B2' : '\u25BC') : '';
        }
      });
    }

    function toggleSort(key) {
      if (sortKey === key) {
        sortDir = sortDir === 'asc' ? 'desc' : 'asc';
      } else {
        sortKey = key;
        sortDir = 'asc';
      }
      updateSortHeaders();
      renderTable();
    }

    sortHeaders.forEach((th) => {
      th.addEventListener('click', () => toggleSort(th.dataset.kasSort));
    });

    function setRange(range) {
      if (!kpiMap[range]) {
        return;
      }
      activeTimeRange = range;
      tabs.forEach((tab) => {
        const active = tab.dataset.kasTab === range;
        tab.classList.toggle('kas-dash__tab--active', active);
      });
      applyKpiMeta();
      kpiAnimated = [false, false, false, false];
      triggerKpiAnimation();
      renderTable();
    }

    tabs.forEach((tab) => {
      tab.addEventListener('click', () => setRange(tab.dataset.kasTab));
    });

    // Start KPI values at zero and animate them in when visible.
    kpiEls.forEach((tile, index) => {
      const valueEl = tile.querySelector('.kas-dash__kpi-value');
      if (valueEl) {
        valueEl.textContent = tile.dataset.kasKpiAbbr === '1' ? 'Rp 0' : '0';
      }
    });

    if ('IntersectionObserver' in window) {
      const kpiObserver = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (!entry.isIntersecting) {
              return;
            }
            const idx = Number(entry.target.dataset.kasKpi);
            if (!Number.isNaN(idx) && !kpiAnimated[idx]) {
              kpiAnimated[idx] = true;
              triggerKpiAnimation();
            }
          });
        },
        { threshold: 0.3 },
      );
      kpiEls.forEach((el) => kpiObserver.observe(el));
    } else {
      triggerKpiAnimation();
    }

    /* ------------------------------------------------------------
     * Top bar panels
     * ---------------------------------------------------------- */
    const notifButton = root.querySelector('[data-kas-toggle-notif]');
    const notifPanel = root.querySelector('[data-kas-notif-panel]');
    const profileButton = root.querySelector('[data-kas-toggle-profile]');
    const profilePanel = root.querySelector('[data-kas-profile-panel]');
    let notifOpen = false;
    let profileOpen = false;

    if (notifButton && notifPanel) {
      notifButton.addEventListener('click', () => {
        notifOpen = !notifOpen;
        notifPanel.hidden = !notifOpen;
        notifButton.setAttribute('aria-expanded', notifOpen ? 'true' : 'false');
      });
    }
    if (profileButton && profilePanel) {
      profileButton.addEventListener('click', () => {
        profileOpen = !profileOpen;
        profilePanel.hidden = !profileOpen;
        profileButton.setAttribute('aria-expanded', profileOpen ? 'true' : 'false');
      });
    }

    /* ------------------------------------------------------------
     * Sidebar active state
     * ---------------------------------------------------------- */
    const sidebarItems = Array.from(root.querySelectorAll('[data-kas-sidebar]'));
    const setActiveSidebar = (key) => {
      sidebarItems.forEach((item) => {
        item.classList.toggle('kas-dash__sidebar-item--active', item.dataset.kasSidebar === key);
      });
    };
    sidebarItems.forEach((item) => {
      item.addEventListener('click', () => setActiveSidebar(item.dataset.kasSidebar));
      item.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' || event.key === ' ') {
          event.preventDefault();
          setActiveSidebar(item.dataset.kasSidebar);
        }
      });
    });

    /* ------------------------------------------------------------
     * Export button
     * ---------------------------------------------------------- */
    const exportButton = root.querySelector('[data-kas-export]');
    if (exportButton) {
      exportButton.addEventListener('click', () => showToast('Mengekspor data...'));
    }

    /* ------------------------------------------------------------
     * Command palette
     * ---------------------------------------------------------- */
    const cmdModal = root.querySelector('[data-kas-cmd]');
    const cmdBackdrop = root.querySelector('[data-kas-cmd-backdrop]');
    const cmdInput = root.querySelector('[data-kas-cmd-input]');
    const cmdGroups = Array.from(root.querySelectorAll('[data-kas-cmd-group]'));
    const cmdEmpty = root.querySelector('[data-kas-cmd-empty]');
    const cmdItems = Array.from(root.querySelectorAll('[data-kas-cmd-item]'));
    let cmdOpen = false;
    let cmdSelected = 0;
    let visibleCmdItems = [];

    function renderCmd() {
      const query = cmdInput ? cmdInput.value : '';
      const needle = query.toLowerCase();
      visibleCmdItems = [];
      cmdGroups.forEach((group) => {
        let groupVisible = 0;
        Array.from(group.querySelectorAll('[data-kas-cmd-item]')).forEach((item) => {
          const label = item.dataset.label || item.textContent || '';
          const match = !needle || label.toLowerCase().includes(needle);
          item.hidden = !match;
          if (match) {
            visibleCmdItems.push(item);
            groupVisible += 1;
          }
        });
        group.hidden = groupVisible === 0;
      });
      if (visibleCmdItems.length === 0) {
        cmdSelected = 0;
      } else {
        cmdSelected = Math.min(Math.max(cmdSelected, 0), visibleCmdItems.length - 1);
      }
      visibleCmdItems.forEach((item, index) => {
        item.classList.toggle('kas-cmd__item--selected', index === cmdSelected);
      });
      if (cmdEmpty) {
        cmdEmpty.hidden = visibleCmdItems.length !== 0;
        cmdEmpty.textContent = `Tidak ada hasil untuk "${query}"`;
      }
    }

    function openCmd() {
      cmdOpen = true;
      if (cmdBackdrop) {
        cmdBackdrop.hidden = false;
      }
      if (cmdModal) {
        cmdModal.hidden = false;
      }
      if (cmdInput) {
        cmdInput.value = '';
      }
      cmdSelected = 0;
      renderCmd();
      requestAnimationFrame(() => {
        if (cmdInput) {
          cmdInput.focus();
        }
      });
    }

    function closeCmd() {
      cmdOpen = false;
      if (cmdBackdrop) {
        cmdBackdrop.hidden = true;
      }
      if (cmdModal) {
        cmdModal.hidden = true;
      }
    }

    const openCmdButton = root.querySelector('[data-kas-open-cmd]');
    if (openCmdButton) {
      openCmdButton.addEventListener('click', openCmd);
    }
    if (cmdBackdrop) {
      cmdBackdrop.addEventListener('click', closeCmd);
    }
    if (cmdInput) {
      cmdInput.addEventListener('input', () => {
        cmdSelected = 0;
        renderCmd();
      });
    }
    cmdItems.forEach((item) => {
      item.addEventListener('click', () => {
        showToast(`Membuka ${item.dataset.label}`);
        closeCmd();
      });
      item.addEventListener('mouseenter', () => {
        const index = visibleCmdItems.indexOf(item);
        if (index >= 0) {
          cmdSelected = index;
          visibleCmdItems.forEach((el, i) => {
            el.classList.toggle('kas-cmd__item--selected', i === cmdSelected);
          });
        }
      });
    });
    if (cmdModal) {
      cmdModal.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
          closeCmd();
          return;
        }
        if (event.key === 'ArrowDown') {
          event.preventDefault();
          if (visibleCmdItems.length > 0) {
            cmdSelected = Math.min(cmdSelected + 1, visibleCmdItems.length - 1);
            renderCmd();
          }
          return;
        }
        if (event.key === 'ArrowUp') {
          event.preventDefault();
          if (visibleCmdItems.length > 0) {
            cmdSelected = Math.max(cmdSelected - 1, 0);
            renderCmd();
          }
          return;
        }
        if (event.key === 'Enter') {
          event.preventDefault();
          const item = visibleCmdItems[cmdSelected];
          if (item) {
            showToast(`Membuka ${item.dataset.label}`);
            closeCmd();
          }
        }
      });
    }

    document.addEventListener('keydown', (event) => {
      if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k') {
        event.preventDefault();
        if (cmdOpen) {
          closeCmd();
        } else {
          openCmd();
        }
        return;
      }
      if (event.key === 'Escape' && cmdOpen) {
        closeCmd();
      }
    });

    /* ------------------------------------------------------------
     * Pricing selection
     * ---------------------------------------------------------- */
    const tierCards = Array.from(root.querySelectorAll('[data-kas-tier]'));
    tierCards.forEach((card) => {
      card.addEventListener('click', () => {
        tierCards.forEach((other) => {
          other.classList.toggle('kas-pricing__card--selected', other === card);
        });
      });
    });

    /* ------------------------------------------------------------
     * Feature 1: price calculator
     * ---------------------------------------------------------- */
    const calcUsersInput = root.querySelector('[data-kas-calc-users-input]');
    const calcTxInput = root.querySelector('[data-kas-calc-tx-input]');
    const calcUsersEl = root.querySelector('[data-kas-calc-users]');
    const calcTxEl = root.querySelector('[data-kas-calc-tx]');
    const calcPriceEl = root.querySelector('[data-kas-calc-price]');
    const calcTierEl = root.querySelector('[data-kas-calc-tier]');

    function calcCost(users, tx) {
      if (users <= 1 && tx <= 100) {
        return { price: 0, tier: 'Pemula' };
      }
      if (users <= 5 && tx <= 5000) {
        return { price: 149000, tier: 'Berkembang' };
      }
      if (users <= 15) {
        return { price: 449000, tier: 'Skala' };
      }
      return { price: 449000 + (users - 15) * 25000, tier: 'Skala' };
    }

    function renderCalc() {
      const users = calcUsersInput ? Number(calcUsersInput.value) : 5;
      const tx = calcTxInput ? Number(calcTxInput.value) : 1200;
      if (calcUsersEl) {
        calcUsersEl.textContent = String(users);
      }
      if (calcTxEl) {
        calcTxEl.textContent = tx.toLocaleString('id-ID');
      }
      const cost = calcCost(users, tx);
      if (calcPriceEl) {
        calcPriceEl.textContent = fmtRp(cost.price);
      }
      if (calcTierEl) {
        calcTierEl.textContent = `Paket ${cost.tier}`;
      }
    }

    if (calcUsersInput) {
      calcUsersInput.addEventListener('input', renderCalc);
    }
    if (calcTxInput) {
      calcTxInput.addEventListener('input', renderCalc);
    }

    /* ------------------------------------------------------------
     * Feature 2: QRIS toggle
     * ---------------------------------------------------------- */
    const qrisWrap = root.querySelector('[data-kas-qris]');
    const qrisRects = root.querySelector('[data-kas-qris-rects]');
    const qrisToggle = root.querySelector('[data-kas-qris-toggle]');
    const qrisLabel = root.querySelector('[data-kas-qris-label]');
    let qrisActive = true;
    if (qrisToggle) {
      qrisToggle.addEventListener('click', () => {
        qrisActive = !qrisActive;
        if (qrisWrap) {
          qrisWrap.classList.toggle('kas-feature__qris-qr--off', !qrisActive);
        }
        if (qrisRects) {
          qrisRects.style.display = qrisActive ? '' : 'none';
        }
        qrisToggle.classList.toggle('kas-feature__qris-toggle--on', qrisActive);
        qrisToggle.setAttribute('aria-pressed', qrisActive ? 'true' : 'false');
        if (qrisLabel) {
          qrisLabel.textContent = qrisActive ? 'AKTIF' : 'NON-AKTIF';
        }
      });
    }

    /* ------------------------------------------------------------
     * Feature 3: integrations toggle
     * ---------------------------------------------------------- */
    const integTiles = Array.from(root.querySelectorAll('[data-kas-integ]'));
    let integrationToggleCount = 0;
    integTiles.forEach((tile) => {
      tile.addEventListener('click', () => {
        const on = tile.classList.toggle('kas-feature__integ-tile--on');
        tile.setAttribute('aria-pressed', on ? 'true' : 'false');
        integrationToggleCount += 1;
        if (integrationToggleCount >= 3) {
          showToast('3 integrasi diperbarui');
          integrationToggleCount = 0;
        }
      });
    });

    /* ------------------------------------------------------------
     * FAQ accordion
     * ---------------------------------------------------------- */
    const faqItems = Array.from(root.querySelectorAll('[data-kas-faq-item]'));
    if (faqItems.length > 0) {
      let openFaq = faqItems.findIndex((item) => item.classList.contains('kas-faq__item--open'));
      if (openFaq < 0) {
        openFaq = null;
      }
      const renderFaq = () => {
        faqItems.forEach((item, index) => {
          const open = openFaq === index;
          item.classList.toggle('kas-faq__item--open', open);
          const button = item.querySelector('[data-kas-faq-btn]');
          const answer = item.querySelector('.kas-faq__a');
          if (button) {
            button.setAttribute('aria-expanded', open ? 'true' : 'false');
          }
          if (answer) {
            answer.hidden = !open;
          }
        });
      };
      faqItems.forEach((item, index) => {
        const button = item.querySelector('[data-kas-faq-btn]');
        if (!button) {
          return;
        }
        button.addEventListener('click', () => {
          openFaq = openFaq === index ? null : index;
          renderFaq();
        });
      });
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init, { once: true });
  } else {
    init();
  }
})();
