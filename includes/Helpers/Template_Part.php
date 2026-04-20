<?php
declare(strict_types=1);

namespace NKDigital\CommerceDisplay\Helpers;

if ( ! defined( 'ABSPATH' ) ) { exit; }

class Template_Part {

    public static function get( string $slug, array $vars = [] ): string {
        $theme_file  = get_stylesheet_directory() . '/nk-commerce-display/' . $slug . '.php';
        $plugin_file = NKCD_PATH . 'templates/' . $slug . '.php';

        $file = file_exists( $theme_file ) ? $theme_file : $plugin_file;

        if ( ! file_exists( $file ) ) {
            return '';
        }

        ob_start();
        extract( $vars, EXTR_SKIP );
        include $file;
        return ob_get_clean() ?: '';
    }
}
