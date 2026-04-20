<?php
declare(strict_types=1);

namespace NKDigital\CommerceDisplay\Core;

if ( ! defined( 'ABSPATH' ) ) { exit; }

class Autoloader {

    public static function register(): void {
        spl_autoload_register( [ self::class, 'load' ] );
    }

    public static function load( string $class ): void {
        $prefix = 'NKDigital\\CommerceDisplay\\';
        if ( ! str_starts_with( $class, $prefix ) ) {
            return;
        }
        $relative = substr( $class, strlen( $prefix ) );
        $file = NKCD_PATH . 'includes/' . str_replace( '\\', '/', $relative ) . '.php';
        if ( file_exists( $file ) ) {
            require_once $file;
        }
    }
}
