<?php
declare(strict_types=1);

namespace NKDigital\CommerceDisplay\Shortcodes;

if ( ! defined( 'ABSPATH' ) ) { exit; }

class Shortcode_Manager {

    public function init(): void {
        add_shortcode( 'nkcd_products_grid', [ new Products_Grid_Shortcode(), 'render' ] );
    }
}
