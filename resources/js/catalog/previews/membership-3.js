(() => {
  const root = document.querySelector('[data-preview-root="membership-3"]');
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

    /* Tip amount selector */
    const formatRupiah = (amount) => `Rp ${Number(amount).toLocaleString('id-ID')}`;
    const tipButtons = Array.from(root.querySelectorAll('[data-tip-value]'));
    const tipLabel = root.querySelector('[data-tip-label]');
    let selectedTip = 25000;

    const selectTip = (amount) => {
      selectedTip = amount;
      tipButtons.forEach((button) => {
        const isActive = Number(button.getAttribute('data-tip-value')) === selectedTip;
        button.classList.toggle('raka__tip-chip--active', isActive);
        button.setAttribute('aria-pressed', isActive ? 'true' : 'false');
      });
      if (tipLabel) {
        tipLabel.textContent = `Traktir Kopi - ${formatRupiah(selectedTip)}`;
      }
    };

    const initiallyActiveTip = tipButtons.find(
      (button) => button.classList.contains('raka__tip-chip--active'),
    );
    if (initiallyActiveTip) {
      const parsed = Number(initiallyActiveTip.getAttribute('data-tip-value'));
      if (!Number.isNaN(parsed)) {
        selectedTip = parsed;
      }
    }

    tipButtons.forEach((button) => {
      button.addEventListener('click', () => {
        const value = Number(button.getAttribute('data-tip-value'));
        if (!Number.isNaN(value)) {
          selectTip(value);
        }
      });
    });

    /* Support tier selector */
    const tierCards = Array.from(root.querySelectorAll('[data-tier-id]'));
    const selectTier = (tierId) => {
      tierCards.forEach((card) => {
        card.classList.toggle('raka__tier--selected', card.getAttribute('data-tier-id') === tierId);
      });
    };

    tierCards.forEach((card) => {
      card.addEventListener('click', () => {
        const tierId = card.getAttribute('data-tier-id');
        if (tierId) {
          selectTier(tierId);
        }
      });
    });

    /* Milestone observer */
    const milestoneItems = Array.from(root.querySelectorAll('[data-milestone]'));
    const revealMilestone = (item) => {
      item.classList.add('raka__milestone--visible');
      const fill = item.querySelector('[data-milestone-fill]');
      if (fill) {
        const width = fill.getAttribute('data-width') || '0%';
        fill.style.width = width;
      }
    };

    if (milestoneItems.length) {
      if (reducedMotion || typeof window.IntersectionObserver !== 'function') {
        milestoneItems.forEach(revealMilestone);
      } else {
        const observer = new IntersectionObserver((entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              revealMilestone(entry.target);
              observer.unobserve(entry.target);
            }
          });
        }, { threshold: 0.3 });
        milestoneItems.forEach((item) => observer.observe(item));
      }
    }

    /* FAQ accordion */
    const faqItems = Array.from(root.querySelectorAll('[data-faq-item]'));
    const closeFaq = (item) => {
      const toggle = item.querySelector('[data-faq-toggle]');
      const answer = item.querySelector('[data-faq-answer]');
      const icon = item.querySelector('[data-faq-toggle-icon]');
      item.classList.remove('raka__faq-item--open');
      if (toggle) {
        toggle.setAttribute('aria-expanded', 'false');
      }
      if (answer) {
        answer.hidden = true;
      }
      if (icon) {
        icon.textContent = '+';
      }
    };

    faqItems.forEach((item) => {
      const toggle = item.querySelector('[data-faq-toggle]');
      const answer = item.querySelector('[data-faq-answer]');
      const icon = item.querySelector('[data-faq-toggle-icon]');
      if (!toggle || !answer) {
        return;
      }

      toggle.addEventListener('click', () => {
        const isOpen = toggle.getAttribute('aria-expanded') === 'true';
        faqItems.forEach(closeFaq);
        if (isOpen) {
          return;
        }
        item.classList.add('raka__faq-item--open');
        toggle.setAttribute('aria-expanded', 'true');
        answer.hidden = false;
        if (icon) {
          icon.textContent = '\u2212';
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
