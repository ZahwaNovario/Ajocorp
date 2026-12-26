(() => {
  const root = document.querySelector('[data-preview-root="membership-1"]');
  if (!root) {
    return;
  }

  const init = () => {
    const reducedMotion = typeof window.matchMedia === 'function'
      && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* Smooth scroll hooks */
    root.querySelectorAll('[data-scroll-to]').forEach((button) => {
      button.addEventListener('click', () => {
        const id = button.getAttribute('data-scroll-to');
        const target = id ? root.querySelector(`#${id}`) : null;
        if (!target) {
          return;
        }
        target.scrollIntoView({
          behavior: reducedMotion ? 'auto' : 'smooth',
          block: 'start',
        });
      });
    });

    root.querySelectorAll('[data-scroll-top]').forEach((button) => {
      button.addEventListener('click', () => {
        window.scrollTo({
          top: 0,
          behavior: reducedMotion ? 'auto' : 'smooth',
        });
      });
    });

    /* Archive filter */
    const filterButtons = Array.from(root.querySelectorAll('[data-filter]'));
    const archiveItems = Array.from(root.querySelectorAll('[data-archive-item]'));
    const archiveYears = Array.from(root.querySelectorAll('[data-archive-year]'));
    const archiveEmpty = root.querySelector('[data-archive-empty]');

    const applyFilter = (activeCategory) => {
      filterButtons.forEach((button) => {
        const isActive = button.getAttribute('data-filter') === activeCategory;
        button.classList.toggle('catatan__filter-pill--active', isActive);
        button.setAttribute('aria-pressed', isActive ? 'true' : 'false');
      });

      archiveItems.forEach((item) => {
        const matches = activeCategory === 'Semua'
          || item.getAttribute('data-category') === activeCategory;
        item.hidden = !matches;
      });

      archiveYears.forEach((yearEl) => {
        const year = yearEl.getAttribute('data-archive-year');
        const hasVisible = archiveItems.some(
          (item) => !item.hidden && item.getAttribute('data-year') === year,
        );
        yearEl.hidden = !hasVisible;
      });

      if (archiveEmpty) {
        archiveEmpty.hidden = archiveItems.some((item) => !item.hidden);
      }
    };

    const slugifyCategory = (category) => category.toLowerCase().replace(/\s+/g, '-');

    const setFilter = (category) => {
      applyFilter(category);
      try {
        if (category === 'Semua') {
          window.history.replaceState(null, '', window.location.pathname);
        } else {
          window.history.replaceState(null, '', `#${slugifyCategory(category)}`);
        }
      } catch {
        /* History updates are optional in restricted contexts. */
      }
    };

    filterButtons.forEach((button) => {
      button.addEventListener('click', () => {
        const category = button.getAttribute('data-filter');
        if (category) {
          setFilter(category);
        }
      });
    });

    const initialHash = window.location.hash.slice(1);
    if (initialHash) {
      const matching = filterButtons.find(
        (button) => button.getAttribute('data-filter')
          && slugifyCategory(button.getAttribute('data-filter')) === initialHash,
      );
      if (matching) {
        applyFilter(matching.getAttribute('data-filter'));
      } else {
        applyFilter('Semua');
      }
    } else {
      applyFilter('Semua');
    }

    /* Animated post counter */
    const counter = root.querySelector('[data-post-count]');
    if (counter) {
      const target = archiveItems.length || Number(counter.textContent) || 0;
      if (reducedMotion || typeof window.requestAnimationFrame !== 'function') {
        counter.textContent = String(target);
      } else {
        const duration = 1200;
        const start = performance.now();
        const tick = (now) => {
          const progress = Math.min((now - start) / duration, 1);
          const eased = 1 - Math.pow(1 - progress, 3);
          counter.textContent = String(Math.round(eased * target));
          if (progress < 1) {
            window.requestAnimationFrame(tick);
          }
        };
        counter.textContent = '0';
        window.requestAnimationFrame(tick);
      }
    }

    /* Testimonial reveal observer */
    const testimonialItems = Array.from(root.querySelectorAll('[data-testimonial]'));
    if (!testimonialItems.length) {
      return;
    }

    const revealAll = () => {
      testimonialItems.forEach((item) => item.classList.add('catatan__testimoni--visible'));
    };

    if (reducedMotion || typeof window.IntersectionObserver !== 'function') {
      revealAll();
      return;
    }

    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('catatan__testimoni--visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.2 });

    testimonialItems.forEach((item) => observer.observe(item));
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init, { once: true });
  } else {
    init();
  }
})();
