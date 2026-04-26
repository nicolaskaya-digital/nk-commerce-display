<?php
declare(strict_types=1);

namespace NKDigital\CommerceDisplay\Frontend;

if ( ! defined( 'ABSPATH' ) ) { exit; }

use NKDigital\CommerceDisplay\WhiteLabel\Branding;

class Assets {

    private const SPLIDE_VERSION = '4.1.4';
    private const SPLIDE_CDN_CSS = 'https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css';
    private const SPLIDE_CDN_JS  = 'https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js';
    private const SPLIDE_CSS_SRI = 'sha384-8k5XRsZ4JiE/lNfXcTY5G0C1gTrUJCJETsWQPOQY3HZJuBqnWV3g72IQIP8Dg0S';
    private const SPLIDE_JS_SRI  = 'sha384-TP/nGSRp1pVXFNlixBp3aBIjleA2gPVzJFPnq7P/RM/HAZ62BnNh7PmNH7b7l6Q';

    public function init(): void {
        add_action( 'wp_enqueue_scripts',             [ $this, 'enqueue' ] );
        add_action( 'elementor/preview/enqueue_styles', [ $this, 'enqueue' ] );
    }

    public function enqueue(): void {
        if ( ! $this->should_load() ) {
            return;
        }

        // ── Core (Phase 1) ──────────────────────────────────────────────────
        wp_register_style( 'nkcd-frontend', NKCD_URL . 'assets/css/nkcd-frontend.css', [], NKCD_VERSION );
        wp_enqueue_style( 'nkcd-frontend' );
        wp_add_inline_style( 'nkcd-frontend', Branding::inline_css_overrides() );

        wp_register_script( 'nkcd-frontend', NKCD_URL . 'assets/js/nkcd-frontend.js', [], NKCD_VERSION, true );
        wp_enqueue_script( 'nkcd-frontend' );
        wp_localize_script( 'nkcd-frontend', 'nkcdData', [
            'ajaxUrl' => admin_url( 'admin-ajax.php' ),
            'nonce'   => wp_create_nonce( 'nkcd_add_to_cart' ),
        ] );

        // ── Splide.js (Phase 2 — Slider) ─────────────────────────────────
        wp_register_style(
            'splide',
            self::SPLIDE_CDN_CSS,
            [],
            self::SPLIDE_VERSION
        );
        wp_register_script(
            'splide',
            self::SPLIDE_CDN_JS,
            [],
            self::SPLIDE_VERSION,
            true
        );

        // ── Slider widget ────────────────────────────────────────────────
        wp_register_style( 'nkcd-slider', NKCD_URL . 'assets/css/nkcd-slider.css', [ 'splide', 'nkcd-frontend' ], NKCD_VERSION );
        wp_register_script( 'nkcd-slider', NKCD_URL . 'assets/js/nkcd-slider.js',  [ 'splide' ], NKCD_VERSION, true );

        // ── List widget ──────────────────────────────────────────────────
        wp_register_style( 'nkcd-list', NKCD_URL . 'assets/css/nkcd-list.css', [ 'nkcd-frontend' ], NKCD_VERSION );

        // ── Categories Grid widget ───────────────────────────────────────
        wp_register_style( 'nkcd-categories-grid', NKCD_URL . 'assets/css/nkcd-categories-grid.css', [ 'nkcd-frontend' ], NKCD_VERSION );
    }

    private function should_load(): bool {
        if ( defined( 'ELEMENTOR_VERSION' ) && \Elementor\Plugin::$instance->preview->is_preview_mode() ) {
            return true;
        }
        global $post;
        if ( $post instanceof \WP_Post ) {
            $shortcodes = [ 'nkcd_products_grid', 'nkcd_products_slider', 'nkcd_products_list', 'nkcd_categories_grid' ];
            foreach ( $shortcodes as $sc ) {
                if ( has_shortcode( $post->post_content, $sc ) ) {
                    return true;
                }
            }
        }
        if ( function_exists( 'elementor_theme_do_location' ) ) {
            return true;
        }
        return apply_filters( 'nkcd_load_assets', false );
    }
}
