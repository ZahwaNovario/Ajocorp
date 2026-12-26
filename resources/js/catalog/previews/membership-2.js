(() => {
  const root = document.querySelector('[data-preview-root="membership-2"]');
  if (!root) {
    return;
  }

  const init = () => {
    const reducedMotion = typeof window.matchMedia === 'function'
      && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* Hero loading skeleton */
    const skeleton = root.querySelector('[data-hero-skeleton]');
    const content = root.querySelector('[data-hero-content]');
    if (skeleton && content) {
      content.classList.add('hidden');
      skeleton.classList.remove('hidden');
      window.setTimeout(() => {
        skeleton.classList.add('hidden');
        content.classList.remove('hidden');
      }, 400);
    }

    /* Animated counters */
    const memberEl = root.querySelector('[data-member-count]');
    const onlineEl = root.querySelector('[data-online-count]');
    const memberTarget = 4820;
    const onlineTarget = 1210;
    const format = (value) => Number(value).toLocaleString('id-ID');
    const renderCounts = (members, online) => {
      if (memberEl) {
        memberEl.textContent = format(members);
      }
      if (onlineEl) {
        onlineEl.textContent = format(online);
      }
    };

    if (reducedMotion || typeof window.requestAnimationFrame !== 'function') {
      renderCounts(memberTarget, onlineTarget);
    } else {
      const duration = 1600;
      const start = performance.now();
      const tick = (now) => {
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        renderCounts(
          Math.round(eased * memberTarget),
          Math.round(eased * onlineTarget),
        );
        if (progress < 1) {
          window.requestAnimationFrame(tick);
        }
      };
      renderCounts(0, 0);
      window.requestAnimationFrame(tick);
    }

    /* FAQ accordion */
    const faqItems = Array.from(root.querySelectorAll('[data-faq-item]'));
    const closeItem = (item) => {
      const toggle = item.querySelector('[data-faq-toggle]');
      const answer = item.querySelector('[data-faq-answer]');
      const icon = item.querySelector('[data-faq-icon]');
      item.classList.remove('is-open');
      if (toggle) {
        toggle.setAttribute('aria-expanded', 'false');
      }
      if (answer) {
        answer.hidden = true;
      }
      if (icon) {
        icon.style.transform = 'rotate(0deg)';
      }
    };

    faqItems.forEach((item) => {
      const toggle = item.querySelector('[data-faq-toggle]');
      const answer = item.querySelector('[data-faq-answer]');
      const icon = item.querySelector('[data-faq-icon]');
      if (!toggle || !answer) {
        return;
      }

      toggle.addEventListener('click', () => {
        const isOpen = toggle.getAttribute('aria-expanded') === 'true';
        faqItems.forEach(closeItem);
        if (isOpen) {
          return;
        }
        item.classList.add('is-open');
        toggle.setAttribute('aria-expanded', 'true');
        answer.hidden = false;
        if (icon) {
          icon.style.transform = 'rotate(45deg)';
        }
      });
    });
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init, { once: true });
  } else {
    init();
  }
})();
