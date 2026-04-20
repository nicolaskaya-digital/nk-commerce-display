<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

use NKDigital\CommerceDisplay\Helpers\Template_Part;

/** @var WC_Product $product */
/** @var array $settings */
/** @var int $stagger_index */
/** @var string $hover_effect */
/** @var string $badge_position */

$product_id  = $product->get_id();
$permalink   = get_permalink( $product_id );
$title       = $product->get_name();
$is_on_sale  = $product->is_on_sale();
$is_in_stock = $product->is_in_stock();

$badge_pos_classes = [
    'TL' => 'nkcd-badges--tl',
    'TR' => 'nkcd-badges--tr',
    'BL' => 'nkcd-badges--bl',
    'BR' => 'nkcd-badges--br',
];
$badge_class = $badge_pos_classes[ $badge_position ] ?? 'nkcd-badges--tl';

$hover_class = 'nkcd-card--hover-' . $hover_effect;
$stagger_ms  = $stagger_index * 80;

$card_classes = implode( ' ', array_filter( [
    'nkcd-card',
    $hover_class,
    'nkcd-animate-in',
] ) );
?>
<article class="<?php echo esc_attr( $card_classes ); ?>"
         style="--nkcd-stagger-delay:<?php echo (int) $stagger_ms; ?>ms"
         data-product-id="<?php echo esc_attr( $product_id ); ?>">

    <?php if ( ( $settings['show_image'] ?? 'yes' ) === 'yes' ) : ?>
        <a href="<?php echo esc_url( $permalink ); ?>" class="nkcd-card__image-link" aria-label="<?php echo esc_attr( $title ); ?>">
            <div class="nkcd-card__image-wrap" style="aspect-ratio:<?php echo esc_attr( $settings['image_ratio'] ?? '1/1' ); ?>">
                <?php echo $product->get_image( 'woocommerce_thumbnail', [ 'class' => 'nkcd-card__img', 'loading' => 'lazy' ] ); ?>
                <div class="nkcd-card__image-overlay" aria-hidden="true"></div>
            </div>
        </a>
    <?php endif; ?>

    <?php
    $show_sale  = ( $settings['show_badge_sale']  ?? 'yes' ) === 'yes';
    $show_new   = ( $settings['show_badge_new']   ?? 'yes' ) === 'yes';
    $show_stock = ( $settings['show_badge_stock'] ?? 'yes' ) === 'yes';
    $has_badge  = ( $show_sale && $is_on_sale ) || ( $show_new ) || ( $show_stock && ! $is_in_stock );

    if ( $has_badge ) :
    ?>
    <div class="nkcd-badges <?php echo esc_attr( $badge_class ); ?>" aria-hidden="true">
        <?php
        if ( $show_sale && $is_on_sale ) {
            echo Template_Part::get( 'parts/product-badge', [ 'type' => 'sale', 'product' => $product ] );
        }
        if ( $show_new ) {
            $new_days   = absint( $settings['new_days'] ?? 14 );
            $date_created = $product->get_date_created();
            if ( $date_created ) {
                $diff = ( time() - $date_created->getTimestamp() ) / DAY_IN_SECONDS;
                if ( $diff <= $new_days ) {
                    echo Template_Part::get( 'parts/product-badge', [ 'type' => 'new', 'product' => $product ] );
                }
            }
        }
        if ( $show_stock && ! $is_in_stock ) {
            echo Template_Part::get( 'parts/product-badge', [ 'type' => 'stock', 'product' => $product ] );
        }
        ?>
    </div>
    <?php endif; ?>

    <div class="nkcd-card__body">

        <?php if ( ( $settings['show_category'] ?? '' ) === 'yes' ) : ?>
            <?php
            $cats = get_the_terms( $product_id, 'product_cat' );
            if ( $cats && ! is_wp_error( $cats ) ) :
                $cat = reset( $cats );
            ?>
            <span class="nkcd-card__category"><?php echo esc_html( $cat->name ); ?></span>
            <?php endif; ?>
        <?php endif; ?>

        <?php if ( ( $settings['show_title'] ?? 'yes' ) === 'yes' ) : ?>
            <h3 class="nkcd-card__title">
                <a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $title ); ?></a>
            </h3>
        <?php endif; ?>

        <?php if ( ( $settings['show_rating'] ?? '' ) === 'yes' ) : ?>
            <?php echo Template_Part::get( 'parts/product-price', [ 'product' => $product, 'type' => 'rating' ] ); ?>
        <?php endif; ?>

        <?php if ( ( $settings['show_price'] ?? 'yes' ) === 'yes' ) : ?>
            <div class="nkcd-card__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
        <?php endif; ?>

        <?php if ( ( $settings['show_description'] ?? '' ) === 'yes' ) :
            $desc = $product->get_short_description();
            $clamp = absint( $settings['desc_clamp'] ?? 2 );
        ?>
            <p class="nkcd-card__desc" style="-webkit-line-clamp:<?php echo $clamp; ?>;line-clamp:<?php echo $clamp; ?>">
                <?php echo wp_kses_post( $desc ); ?>
            </p>
        <?php endif; ?>

        <?php if ( ( $settings['show_add_to_cart'] ?? 'yes' ) === 'yes' ) : ?>
            <?php echo Template_Part::get( 'parts/product-button', [ 'product' => $product ] ); ?>
        <?php endif; ?>

    </div>
</article>
