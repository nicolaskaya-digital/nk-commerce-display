<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** @var WC_Product $product */

$product_id  = $product->get_id();
$is_in_stock = $product->is_in_stock();
$atc_url     = $product->add_to_cart_url();
$atc_text    = $is_in_stock
    ? esc_html__( 'Ajouter au panier', 'nk-commerce-display' )
    : esc_html__( 'Rupture de stock', 'nk-commerce-display' );

$btn_class = implode( ' ', array_filter( [
    'nkcd-btn-atc',
    ! $is_in_stock ? 'nkcd-btn-atc--disabled' : '',
    $product->is_type( 'simple' ) ? 'nkcd-btn-atc--ajax' : '',
] ) );
?>
<a href="<?php echo esc_url( $atc_url ); ?>"
   class="<?php echo esc_attr( $btn_class ); ?>"
   data-product-id="<?php echo esc_attr( $product_id ); ?>"
   aria-label="<?php echo esc_attr( $atc_text . ' : ' . $product->get_name() ); ?>"
   aria-disabled="<?php echo $is_in_stock ? 'false' : 'true'; ?>"
   <?php echo ! $is_in_stock ? 'disabled' : ''; ?>>
    <span class="nkcd-btn-atc__label"><?php echo esc_html( $atc_text ); ?></span>
    <span class="nkcd-btn-atc__spinner" aria-hidden="true"></span>
    <span class="nkcd-btn-atc__check" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="20 6 9 17 4 12" class="nkcd-check-path"></polyline>
        </svg>
    </span>
</a>
