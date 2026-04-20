<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** @var string $type sale|new|stock */
$labels = [
    'sale'  => esc_html__( 'Promo', 'nk-commerce-display' ),
    'new'   => esc_html__( 'Nouveau', 'nk-commerce-display' ),
    'stock' => esc_html__( 'Rupture', 'nk-commerce-display' ),
];
$label = $labels[ $type ] ?? '';
if ( ! $label ) { return; }
?>
<span class="nkcd-badge nkcd-badge--<?php echo esc_attr( $type ); ?>"><?php echo esc_html( $label ); ?></span>
