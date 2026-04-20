<?php
declare(strict_types=1);

namespace NKDigital\CommerceDisplay\Admin;

if ( ! defined( 'ABSPATH' ) ) { exit; }

use NKDigital\CommerceDisplay\WhiteLabel\Branding;
use NKDigital\CommerceDisplay\Licensing\Local_License;

class Admin_Menu {

    public function init(): void {
        add_action( 'admin_menu',    [ $this, 'register_menu' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_assets' ] );
        add_action( 'admin_notices', [ $this, 'license_notice' ] );
        add_action( 'admin_post_nkcd_save_settings', [ $this, 'save_settings' ] );
        add_action( 'admin_post_nkcd_activate_license', [ $this, 'handle_license' ] );
    }

    public function register_menu(): void {
        add_menu_page(
            esc_html( Branding::name() ),
            esc_html( Branding::name() ),
            'manage_options',
            'nk-commerce-display',
            [ $this, 'render_page' ],
            'dashicons-grid-view',
            58
        );
    }

    public function enqueue_assets( string $hook ): void {
        if ( ! str_contains( $hook, 'nk-commerce-display' ) ) {
            return;
        }
        wp_enqueue_style(
            'nkcd-admin',
            NKCD_URL . 'includes/Admin/assets/nkcd-admin.css',
            [],
            NKCD_VERSION
        );
    }

    public function license_notice(): void {
        if ( Local_License::is_active() ) {
            return;
        }
        $url = admin_url( 'admin.php?page=nk-commerce-display&tab=licence' );
        printf(
            '<div class="notice notice-warning"><p>%s <a href="%s">%s</a></p></div>',
            esc_html__( 'NK Commerce Display — Licence non activée.', 'nk-commerce-display' ),
            esc_url( $url ),
            esc_html__( 'Activer la licence', 'nk-commerce-display' )
        );
    }

    public function render_page(): void {
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }
        $tab = isset( $_GET['tab'] ) ? sanitize_key( $_GET['tab'] ) : 'general';
        include NKCD_PATH . 'includes/Admin/views/page-settings.php';
    }

    public function save_settings(): void {
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( esc_html__( 'Accès refusé.', 'nk-commerce-display' ) );
        }
        check_admin_referer( 'nkcd_save_settings' );

        if ( isset( $_POST['nkcd_branding_name'] ) ) {
            update_option( 'nkcd_branding_name', sanitize_text_field( $_POST['nkcd_branding_name'] ) );
        }
        if ( isset( $_POST['nkcd_branding_color_primary'] ) ) {
            update_option( 'nkcd_branding_color_primary', sanitize_hex_color( $_POST['nkcd_branding_color_primary'] ) );
        }
        if ( isset( $_POST['nkcd_branding_color_dark'] ) ) {
            update_option( 'nkcd_branding_color_dark', sanitize_hex_color( $_POST['nkcd_branding_color_dark'] ) );
        }
        if ( isset( $_POST['nkcd_branding_logo_url'] ) ) {
            update_option( 'nkcd_branding_logo_url', esc_url_raw( $_POST['nkcd_branding_logo_url'] ) );
        }
        if ( isset( $_POST['nkcd_branding_support_url'] ) ) {
            update_option( 'nkcd_branding_support_url', esc_url_raw( $_POST['nkcd_branding_support_url'] ) );
        }

        wp_redirect( admin_url( 'admin.php?page=nk-commerce-display&tab=branding&saved=1' ) );
        exit;
    }

    public function handle_license(): void {
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( esc_html__( 'Accès refusé.', 'nk-commerce-display' ) );
        }
        check_admin_referer( 'nkcd_license_action' );

        $action = sanitize_key( $_POST['nkcd_license_action'] ?? 'activate' );
        $key    = sanitize_text_field( $_POST['nkcd_license_key'] ?? '' );

        if ( $action === 'deactivate' ) {
            Local_License::deactivate();
        } else {
            Local_License::activate( $key );
        }

        wp_redirect( admin_url( 'admin.php?page=nk-commerce-display&tab=licence' ) );
        exit;
    }
}
