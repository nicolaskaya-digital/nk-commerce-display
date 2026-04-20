<?php
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) { exit; }

$options = [
    'nkcd_license_key', 'nkcd_license_status', 'nkcd_license_activated_at', 'nkcd_license_domain',
    'nkcd_branding_name', 'nkcd_branding_logo_url', 'nkcd_branding_color_primary',
    'nkcd_branding_color_dark', 'nkcd_branding_support_url',
];
foreach ( $options as $opt ) {
    delete_option( $opt );
}
