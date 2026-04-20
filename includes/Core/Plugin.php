<?php
declare(strict_types=1);

namespace NKDigital\CommerceDisplay\Core;

if ( ! defined( 'ABSPATH' ) ) { exit; }

use NKDigital\CommerceDisplay\Admin\Admin_Menu;
use NKDigital\CommerceDisplay\Frontend\Assets;
use NKDigital\CommerceDisplay\Elementor\Elementor_Loader;
use NKDigital\CommerceDisplay\Shortcodes\Shortcode_Manager;

final class Plugin {

    private static ?Plugin $instance = null;

    public static function instance(): self {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {}

    public function init(): void {
        load_plugin_textdomain( 'nk-commerce-display', false, NKCD_SLUG . '/languages' );

        if ( is_admin() ) {
            ( new Admin_Menu() )->init();
        }

        ( new Assets() )->init();
        ( new Elementor_Loader() )->init();
        ( new Shortcode_Manager() )->init();
    }
}
