<?php
declare(strict_types=1);

namespace NKDigital\CommerceDisplay\Shortcodes;

if ( ! defined( 'ABSPATH' ) ) { exit; }

use NKDigital\CommerceDisplay\Helpers\Product_Query;
use NKDigital\CommerceDisplay\Helpers\Template_Part;

class Products_Grid_Shortcode {

    public function render( array $atts ): string {
        $a = shortcode_atts( [
            'source'           => 'all',
            'cat'              => '',
            'tag'              => '',
            'ids'              => '',
            'number'           => 12,
            'orderby'          => 'date',
            'order'            => 'DESC',
            'columns_desktop'  => 4,
            'columns_tablet'   => 3,
            'columns_mobile'   => 2,
            'gap'              => 24,
            'show_image'       => 'yes',
            'image_ratio'      => '1/1',
            'hover_effect'     => 'zoom',
            'show_title'       => 'yes',
            'title_clamp'      => 2,
            'show_price'       => 'yes',
            'show_rating'      => 'no',
            'show_description' => 'no',
            'desc_clamp'       => 2,
            'show_category'    => 'no',
            'show_add_to_cart' => 'yes',
            'show_badge_sale'  => 'yes',
            'show_badge_new'   => 'yes',
            'show_badge_stock' => 'yes',
            'new_days'         => 14,
            'badge_position'   => 'TL',
        ], $atts, 'nkcd_products_grid' );

        $products = Product_Query::get( [
            'source'  => sanitize_key( $a['source'] ),
            'cat'     => sanitize_text_field( $a['cat'] ),
            'tag'     => sanitize_text_field( $a['tag'] ),
            'ids'     => sanitize_text_field( $a['ids'] ),
            'number'  => absint( $a['number'] ),
            'orderby' => sanitize_key( $a['orderby'] ),
            'order'   => strtoupper( sanitize_key( $a['order'] ) ),
        ] );

        if ( empty( $products ) ) {
            return '<p class="nkcd-no-products">' . esc_html__( 'Aucun produit trouvé.', 'nk-commerce-display' ) . '</p>';
        }

        $gap          = absint( $a['gap'] );
        $grid_style   = "--nkcd-cols-desktop:{$a['columns_desktop']};--nkcd-cols-tablet:{$a['columns_tablet']};--nkcd-cols-mobile:{$a['columns_mobile']};--nkcd-gap:{$gap}px;";

        $settings = [
            'show_image'       => $a['show_image'],
            'image_ratio'      => $a['image_ratio'],
            'show_title'       => $a['show_title'],
            'title_clamp'      => absint( $a['title_clamp'] ),
            'show_price'       => $a['show_price'],
            'show_rating'      => $a['show_rating'],
            'show_description' => $a['show_description'],
            'desc_clamp'       => absint( $a['desc_clamp'] ),
            'show_category'    => $a['show_category'],
            'show_add_to_cart' => $a['show_add_to_cart'],
            'show_badge_sale'  => $a['show_badge_sale'],
            'show_badge_new'   => $a['show_badge_new'],
            'show_badge_stock' => $a['show_badge_stock'],
            'new_days'         => absint( $a['new_days'] ),
        ];

        ob_start();
        echo '<div class="nkcd-products-grid" style="' . esc_attr( $grid_style ) . '">';
        foreach ( $products as $i => $product ) {
            echo Template_Part::get( 'parts/product-card', [
                'product'        => $product,
                'settings'       => $settings,
                'stagger_index'  => $i,
                'hover_effect'   => sanitize_key( $a['hover_effect'] ),
                'badge_position' => sanitize_key( $a['badge_position'] ),
            ] );
        }
        echo '</div>';
        return ob_get_clean() ?: '';
    }
}
