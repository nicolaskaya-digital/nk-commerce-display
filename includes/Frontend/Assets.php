<?php
declare(strict_types=1);

namespace NKDigital\CommerceDisplay\Frontend;

if ( ! defined( 'ABSPATH' ) ) { exit; }

use NKDigital\CommerceDisplay\WhiteLabel\Branding;

class Assets {

    public function init(): void {
        add_action( 'wp_enqueue_scripts', [ $this, 'enqueue' ] );
        add_action( 'elementor/preview/enqueue_styles', [ $this, 'enqueue' ] );
    }

    public function enqueue(): void {
        if ( ! $this->should_load() ) {
            return;
        }

        wp_register_style(
            'nkcd-frontend',
            NKCD_URL . 'assets/css/nkcd-frontend.css',
            [],
            NKCD_VERSION
        );
        wp_enqueue_style( 'nkcd-frontend' );

        wp_add_inline_style( 'nkcd-frontend', Branding::inline_css_overrides() );

        wp_register_script(
            'nkcd-frontend',
            NKCD_URL . 'assets/js/nkcd-frontend.js',
            [],
            NKCD_VERSION,
            true
        );
        wp_enqueue_script( 'nkcd-frontend' );

        wp_localize_script( 'nkcd-frontend', 'nkcdData', [
            'ajaxUrl' => admin_url( 'admin-ajax.php' ),
            'nonce'   => wp_create_nonce( 'nkcd_add_to_cart' ),
        ] );
    }

    private function should_load(): bool {
        if ( defined( 'ELEMENTOR_VERSION' ) && \Elementor\Plugin::$instance->preview->is_preview_mode() ) {
            return true;
        }
        global $post;
        if ( $post instanceof \WP_Post && has_shortcode( $post->post_content, 'nkcd_products_grid' ) ) {
            return true;
        }
        if ( function_exists( 'elementor_theme_do_location' ) ) {
            return true;
        }
        return apply_filters( 'nkcd_load_assets', false );
    }
}
