<?php
declare(strict_types=1);

namespace NKDigital\CommerceDisplay\Core;

if ( ! defined( 'ABSPATH' ) ) { exit; }

class Activator {
    public static function activate(): void {
        if ( ! get_option( 'nkcd_license_status' ) ) {
            update_option( 'nkcd_license_status', 'not_activated' );
        }
        if ( ! get_option( 'nkcd_branding_name' ) ) {
            update_option( 'nkcd_branding_name', 'NK Commerce Display' );
        }
        if ( ! get_option( 'nkcd_branding_color_primary' ) ) {
            update_option( 'nkcd_branding_color_primary', '#DF0A0A' );
        }
        if ( ! get_option( 'nkcd_branding_color_dark' ) ) {
            update_option( 'nkcd_branding_color_dark', '#0F0D1D' );
        }
        if ( ! get_option( 'nkcd_branding_support_url' ) ) {
            update_option( 'nkcd_branding_support_url', 'https://nkaydigit.com/support' );
        }
        flush_rewrite_rules();
    }
}
