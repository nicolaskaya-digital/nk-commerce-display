/* NK Commerce Display — frontend JS */
(function () {
  'use strict';

  // ── IntersectionObserver stagger entrance ──
  function initAnimations() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const cards = document.querySelectorAll('.nkcd-card.nkcd-animate-in');
    if (!cards.length) return;

    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('nkcd-card--visible');
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.1, rootMargin: '0px 0px -40px 0px' }
    );

    cards.forEach((card) => observer.observe(card));
  }

  // ── AJAX Add to cart ──
  function initAjaxAtc() {
    document.addEventListener('click', function (e) {
      const btn = e.target.closest('.nkcd-btn-atc--ajax');
      if (!btn) return;

      e.preventDefault();

      if (btn.classList.contains('is-loading') || btn.classList.contains('is-success')) return;

      const productId = btn.dataset.productId;
      if (!productId) return;

      btn.classList.add('is-loading');
      btn.setAttribute('aria-busy', 'true');

      const body = new URLSearchParams({
        action:     'woocommerce_ajax_add_to_cart',
        product_id: productId,
        quantity:   '1',
        nonce:      (window.nkcdData || {}).nonce || '',
      });

      fetch((window.nkcdData || {}).ajaxUrl || '/wp-admin/admin-ajax.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: body.toString(),
      })
        .then((r) => r.json())
        .then((data) => {
          btn.classList.remove('is-loading');
          btn.setAttribute('aria-busy', 'false');

          if (data.error) {
            window.location.href = btn.href;
            return;
          }

          btn.classList.add('is-success');

          // Refresh WC mini-cart fragments
          document.body.dispatchEvent(new CustomEvent('wc_fragment_refresh'));

          setTimeout(() => {
            btn.classList.remove('is-success');
          }, 1800);
        })
        .catch(() => {
          btn.classList.remove('is-loading');
          btn.setAttribute('aria-busy', 'false');
          window.location.href = btn.href;
        });
    });
  }

  function init() {
    initAnimations();
    initAjaxAtc();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
