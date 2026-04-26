/* NK Commerce Display — Slider init (Phase 2, Splide.js) */
(function () {
    'use strict';

    function initSliders() {
        document.querySelectorAll('.nkcd-slider.splide').forEach(function (el) {
            if (el.dataset.splideInitialized) return;
            el.dataset.splideInitialized = '1';

            var config = {};
            try {
                config = JSON.parse(el.dataset.splide || '{}');
            } catch (e) {
                console.warn('[NKCD] Slider config parse error', e);
            }

            // Accessibility defaults
            config.accessibility = config.accessibility !== false;
            config.keyboard = 'global';

            var splide = new Splide(el, config);

            // Pause autoplay on keyboard focus inside slider
            if (config.autoplay) {
                el.addEventListener('focusin', function () { splide.Components.Autoplay.pause(); });
                el.addEventListener('focusout', function () { splide.Components.Autoplay.play(); });
            }

            splide.mount();
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initSliders);
    } else {
        initSliders();
    }

    // Elementor editor live preview re-init
    if (typeof window.elementorFrontend !== 'undefined') {
        window.elementorFrontend.hooks.addAction('frontend/element_ready/nkcd_products_slider.default', initSliders);
    }
})();
