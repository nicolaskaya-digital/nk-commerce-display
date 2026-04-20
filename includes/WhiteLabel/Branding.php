<?php
declare(strict_types=1);

namespace NKDigital\CommerceDisplay\WhiteLabel;

if ( ! defined( 'ABSPATH' ) ) { exit; }

class Branding {

    public static function name(): string {
        return (string) apply_filters( 'nkcd_branding_name', get_option( 'nkcd_branding_name', 'NK Commerce Display' ) );
    }

    public static function logo_url(): string {
        $stored = get_option( 'nkcd_branding_logo_url', '' );
        $default = NKCD_URL . 'assets/images/nk-logo.svg';
        return (string) apply_filters( 'nkcd_branding_logo_url', $stored ?: $default );
    }

    public static function color_primary(): string {
        return (string) apply_filters( 'nkcd_branding_color_primary', get_option( 'nkcd_branding_color_primary', '#DF0A0A' ) );
    }

    public static function color_dark(): string {
        return (string) apply_filters( 'nkcd_branding_color_dark', get_option( 'nkcd_branding_color_dark', '#0F0D1D' ) );
    }

    public static function support_url(): string {
        return (string) apply_filters( 'nkcd_branding_support_url', get_option( 'nkcd_branding_support_url', 'https://nkaydigit.com/support' ) );
    }

    public static function inline_css_overrides(): string {
        $primary = esc_attr( self::color_primary() );
        $dark    = esc_attr( self::color_dark() );
        return ":root{--nkcd-color-primary:{$primary};--nkcd-color-dark:{$dark};}";
    }
}
