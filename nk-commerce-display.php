<?php
/**
 * Plugin Name: NK Commerce Display
 * Plugin URI:  https://nkaydigit.com
 * Description: Affichage WooCommerce premium — widget Elementor Products Grid + shortcode, design tokens, licensing local.
 * Version:     1.1.0
 * Author:      NK Digital
 * Author URI:  https://nkaydigit.com
 * License:     GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: nk-commerce-display
 * Domain Path: /languages
 * Requires at least: 6.0
 * Requires PHP: 8.0
 * WC requires at least: 7.0
 * WC tested up to: 10.7
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'NKCD_VERSION',   '1.1.0' );
define( 'NKCD_SLUG',      'nk-commerce-display' );
define( 'NKCD_PATH',      plugin_dir_path( __FILE__ ) );
define( 'NKCD_URL',       plugin_dir_url( __FILE__ ) );
define( 'NKCD_BASENAME',  plugin_basename( __FILE__ ) );

require_once NKCD_PATH . 'includes/Core/Autoloader.php';

\NKDigital\CommerceDisplay\Core\Autoloader::register();

register_activation_hook(   __FILE__, [ \NKDigital\CommerceDisplay\Core\Activator::class,   'activate'   ] );
register_deactivation_hook( __FILE__, [ \NKDigital\CommerceDisplay\Core\Deactivator::class, 'deactivate' ] );

add_action( 'plugins_loaded', function (): void {
    \NKDigital\CommerceDisplay\Core\Plugin::instance()->init();
} );
