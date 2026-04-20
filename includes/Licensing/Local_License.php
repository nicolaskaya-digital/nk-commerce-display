<?php
declare(strict_types=1);

namespace NKDigital\CommerceDisplay\Licensing;

if ( ! defined( 'ABSPATH' ) ) { exit; }

class Local_License {

    private const SECRET = 'nkcd-local-secret-2026-NK-Digital';
    private const PREFIX = 'NKCD-';

    public static function generate( string $domain, string $client_name ): string {
        $raw  = hash_hmac( 'sha256', $domain . '|' . $client_name, self::SECRET );
        $hex  = strtoupper( substr( $raw, 0, 16 ) );
        return self::PREFIX . implode( '-', str_split( $hex, 4 ) );
    }

    public static function validate( string $key ): array {
        $stored = get_option( 'nkcd_license_key', '' );
        $status = get_option( 'nkcd_license_status', 'not_activated' );

        if ( empty( $key ) ) {
            return [ 'valid' => false, 'status' => 'not_activated' ];
        }

        if ( ! preg_match( '/^NKCD-[A-F0-9]{4}-[A-F0-9]{4}-[A-F0-9]{4}-[A-F0-9]{4}$/', $key ) ) {
            return [ 'valid' => false, 'status' => 'invalid' ];
        }

        if ( $key === $stored && $status === 'active' ) {
            return [ 'valid' => true, 'status' => 'active' ];
        }

        return [ 'valid' => false, 'status' => $status ];
    }

    public static function activate( string $key ): array {
        $result = self::validate( $key );
        if ( $result['status'] === 'invalid' ) {
            return $result;
        }
        update_option( 'nkcd_license_key', sanitize_text_field( $key ) );
        update_option( 'nkcd_license_status', 'active' );
        update_option( 'nkcd_license_activated_at', current_time( 'mysql' ) );
        update_option( 'nkcd_license_domain', home_url() );
        return [ 'valid' => true, 'status' => 'active' ];
    }

    public static function deactivate(): void {
        update_option( 'nkcd_license_status', 'not_activated' );
    }

    public static function is_active(): bool {
        return get_option( 'nkcd_license_status' ) === 'active';
    }
}
