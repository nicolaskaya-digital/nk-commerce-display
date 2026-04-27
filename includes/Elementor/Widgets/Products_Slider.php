<?php
declare(strict_types=1);

namespace NKDigital\CommerceDisplay\Elementor\Widgets;

if ( ! defined( 'ABSPATH' ) ) { exit; }

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Box_Shadow;
use NKDigital\CommerceDisplay\Helpers\Product_Query;
use NKDigital\CommerceDisplay\Helpers\Template_Part;
use NKDigital\CommerceDisplay\Elementor\Helpers\Categories_Helper;

class Products_Slider extends Widget_Base {

    public function get_name(): string      { return 'nkcd_products_slider'; }
    public function get_title(): string     { return esc_html__( 'Products Slider', 'nk-commerce-display' ); }
    public function get_icon(): string      { return 'eicon-product-related'; }
    public function get_categories(): array { return [ 'nk-commerce-display' ]; }
    public function get_keywords(): array   { return [ 'nk', 'products', 'slider', 'carousel', 'woocommerce' ]; }

    public function get_script_depends(): array { return [ 'splide', 'nkcd-slider' ]; }
    public function get_style_depends(): array  { return [ 'splide', 'nkcd-slider' ]; }

    protected function register_controls(): void {

        /* ─── TAB CONTENT ─── */

        $this->start_controls_section( 'section_source', [
            'label' => esc_html__( 'Source produits', 'nk-commerce-display' ),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'source', [
            'label'   => esc_html__( 'Source', 'nk-commerce-display' ),
            'type'    => Controls_Manager::SELECT,
            'default' => 'featured',
            'options' => [
                'all'      => esc_html__( 'Tous', 'nk-commerce-display' ),
                'category' => esc_html__( 'Catégorie', 'nk-commerce-display' ),
                'featured' => esc_html__( 'En vedette', 'nk-commerce-display' ),
                'sale'     => esc_html__( 'En promotion', 'nk-commerce-display' ),
                'recent'   => esc_html__( 'Récents', 'nk-commerce-display' ),
                'ids'      => esc_html__( 'IDs spécifiques', 'nk-commerce-display' ),
            ],
        ] );

        $this->add_control( 'cat', [
            'label'       => esc_html__( 'Catégories WooCommerce', 'nk-commerce-display' ),
            'type'        => Controls_Manager::SELECT2,
            'multiple'    => true,
            'options'     => Categories_Helper::get_options(),
            'label_block' => true,
            'description' => esc_html__( 'Sélectionnez les catégories à afficher.', 'nk-commerce-display' ),
            'condition'   => [ 'source' => 'category' ],
        ] );

        $this->add_control( 'ids', [
            'label'     => esc_html__( 'IDs produits (virgule)', 'nk-commerce-display' ),
            'type'      => Controls_Manager::TEXTAREA,
            'rows'      => 2,
            'condition' => [ 'source' => 'ids' ],
        ] );

        $this->add_control( 'number', [
            'label'   => esc_html__( 'Nombre de produits', 'nk-commerce-display' ),
            'type'    => Controls_Manager::NUMBER,
            'min'     => 3,
            'max'     => 30,
            'default' => 8,
        ] );

        $this->add_control( 'orderby', [
            'label'   => esc_html__( 'Trier par', 'nk-commerce-display' ),
            'type'    => Controls_Manager::SELECT,
            'default' => 'date',
            'options' => [
                'date'       => esc_html__( 'Date', 'nk-commerce-display' ),
                'price'      => esc_html__( 'Prix', 'nk-commerce-display' ),
                'popularity' => esc_html__( 'Popularité', 'nk-commerce-display' ),
                'random'     => esc_html__( 'Aléatoire', 'nk-commerce-display' ),
            ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'section_layout', [
            'label' => esc_html__( 'Layout', 'nk-commerce-display' ),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_responsive_control( 'slides_desktop', [
            'label'          => esc_html__( 'Slides visibles — Desktop', 'nk-commerce-display' ),
            'type'           => Controls_Manager::NUMBER,
            'min'            => 1,
            'max'            => 6,
            'default'        => 4,
            'tablet_default' => 3,
            'mobile_default' => 1,
        ] );

        $this->add_control( 'gap', [
            'label'   => esc_html__( 'Espacement entre slides (px)', 'nk-commerce-display' ),
            'type'    => Controls_Manager::SLIDER,
            'range'   => [ 'px' => [ 'min' => 0, 'max' => 50 ] ],
            'default' => [ 'size' => 20 ],
        ] );

        $this->add_control( 'card_radius', [
            'label'      => esc_html__( 'Rayon card (px)', 'nk-commerce-display' ),
            'type'       => Controls_Manager::SLIDER,
            'range'      => [ 'px' => [ 'min' => 0, 'max' => 32 ] ],
            'default'    => [ 'size' => 8 ],
            'selectors'  => [ '{{WRAPPER}} .nkcd-slider .nkcd-card' => 'border-radius: {{SIZE}}px;' ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'section_nav', [
            'label' => esc_html__( 'Navigation', 'nk-commerce-display' ),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'arrows', [
            'label'        => esc_html__( 'Flèches', 'nk-commerce-display' ),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'pagination', [
            'label'        => esc_html__( 'Pagination (dots)', 'nk-commerce-display' ),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'autoplay', [
            'label'        => esc_html__( 'Autoplay', 'nk-commerce-display' ),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => '',
        ] );

        $this->add_control( 'autoplay_delay', [
            'label'     => esc_html__( 'Délai autoplay (ms)', 'nk-commerce-display' ),
            'type'      => Controls_Manager::NUMBER,
            'min'       => 1000,
            'max'       => 10000,
            'step'      => 500,
            'default'   => 3000,
            'condition' => [ 'autoplay' => 'yes' ],
        ] );

        $this->add_control( 'pause_on_hover', [
            'label'        => esc_html__( 'Pause au survol', 'nk-commerce-display' ),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
            'condition'    => [ 'autoplay' => 'yes' ],
        ] );

        $this->end_controls_section();

        /* ─── TAB STYLE ─── */

        $this->start_controls_section( 'section_style_nav', [
            'label' => esc_html__( 'Couleurs navigation', 'nk-commerce-display' ),
            'tab'   => Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'arrow_color', [
            'label'     => esc_html__( 'Couleur flèches', 'nk-commerce-display' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#DF0A0A',
            'selectors' => [
                '{{WRAPPER}} .splide__arrow svg' => 'fill: {{VALUE}};',
                '{{WRAPPER}} .splide__arrow'     => 'color: {{VALUE}};',
            ],
            'condition' => [ 'arrows' => 'yes' ],
        ] );

        $this->add_control( 'dot_color', [
            'label'     => esc_html__( 'Couleur dot actif', 'nk-commerce-display' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#DF0A0A',
            'selectors' => [ '{{WRAPPER}} .splide__pagination__page.is-active' => 'background: {{VALUE}};' ],
            'condition' => [ 'pagination' => 'yes' ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'section_style_card', [
            'label' => esc_html__( 'Card', 'nk-commerce-display' ),
            'tab'   => Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'card_bg', [
            'label'     => esc_html__( 'Fond card', 'nk-commerce-display' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#ffffff',
            'selectors' => [ '{{WRAPPER}} .nkcd-slider .nkcd-card' => 'background: {{VALUE}};' ],
        ] );

        $this->add_group_control( Group_Control_Box_Shadow::get_type(), [
            'name'     => 'card_shadow',
            'selector' => '{{WRAPPER}} .nkcd-slider .nkcd-card',
        ] );

        $this->add_control( 'title_color', [
            'label'     => esc_html__( 'Couleur titre', 'nk-commerce-display' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#1a1a1a',
            'selectors' => [ '{{WRAPPER}} .nkcd-slider .nkcd-card__title' => 'color: {{VALUE}};' ],
        ] );

        $this->add_control( 'price_color', [
            'label'     => esc_html__( 'Couleur prix', 'nk-commerce-display' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#DF0A0A',
            'selectors' => [ '{{WRAPPER}} .nkcd-slider .nkcd-card__price' => 'color: {{VALUE}};' ],
        ] );

        $this->end_controls_section();
    }

    protected function render(): void {
        $s = $this->get_settings_for_display();

        $cats = Categories_Helper::normalize_value( $s['cat'] ?? [] );

        $products = Product_Query::get( [
            'source'  => $s['source'],
            'cat'     => implode( ',', $cats ),
            'ids'     => $s['ids'] ?? '',
            'number'  => $s['number'],
            'orderby' => $s['orderby'],
            'order'   => 'DESC',
        ] );

        if ( empty( $products ) ) {
            echo '<p class="nkcd-no-products">' . esc_html__( 'Aucun produit trouvé.', 'nk-commerce-display' ) . '</p>';
            return;
        }

        $slider_id    = 'nkcd-slider-' . $this->get_id();
        $slides_d     = absint( $s['slides_desktop'] ?? 4 );
        $slides_t     = absint( $s['slides_desktop_tablet'] ?? 3 );
        $slides_m     = absint( $s['slides_desktop_mobile'] ?? 1 );
        $gap          = absint( $s['gap']['size'] ?? 20 );
        $arrows       = ( $s['arrows'] ?? 'yes' ) === 'yes' ? 'true' : 'false';
        $pagination   = ( $s['pagination'] ?? 'yes' ) === 'yes' ? 'true' : 'false';
        $autoplay     = ( $s['autoplay'] ?? '' ) === 'yes' ? 'true' : 'false';
        $delay        = absint( $s['autoplay_delay'] ?? 3000 );
        $pause        = ( $s['pause_on_hover'] ?? 'yes' ) === 'yes' ? 'true' : 'false';

        $config = wp_json_encode( apply_filters( 'nkcd_slider_query_args', [
            'type'        => 'loop',
            'perPage'     => $slides_d,
            'perMove'     => 1,
            'gap'         => $gap . 'px',
            'arrows'      => $arrows === 'true',
            'pagination'  => $pagination === 'true',
            'autoplay'    => $autoplay === 'true',
            'interval'    => $delay,
            'pauseOnHover'=> $pause === 'true',
            'breakpoints' => [
                1024 => [ 'perPage' => $slides_t ],
                768  => [ 'perPage' => $slides_m ],
            ],
            'accessibility' => true,
            'i18n' => [
                'prev' => __( 'Précédent', 'nk-commerce-display' ),
                'next' => __( 'Suivant', 'nk-commerce-display' ),
            ],
        ] ) );

        ?>
        <div class="nkcd-slider-wrap">
            <div id="<?= esc_attr( $slider_id ) ?>"
                 class="nkcd-slider splide"
                 data-splide="<?= esc_attr( $config ) ?>">
                <div class="splide__track">
                    <ul class="splide__list">
                        <?php foreach ( $products as $product ) : ?>
                        <li class="splide__slide">
                            <div class="nkcd-card nkcd-card--slider">
                                <?php
                                $thumb_url = $product->get_image_id()
                                    ? get_the_post_thumbnail_url( $product->get_id(), 'woocommerce_thumbnail' )
                                    : wc_placeholder_img_src( 'woocommerce_thumbnail' );
                                ?>
                                <div class="nkcd-card__image-wrap">
                                    <a href="<?= esc_url( $product->get_permalink() ) ?>" tabindex="-1" aria-hidden="true">
                                        <img src="<?= esc_url( $thumb_url ) ?>" alt="<?= esc_attr( $product->get_name() ) ?>" class="nkcd-card__img" loading="lazy">
                                    </a>
                                </div>
                                <div class="nkcd-card__body">
                                    <h3 class="nkcd-card__title">
                                        <a href="<?= esc_url( $product->get_permalink() ) ?>"><?= esc_html( $product->get_name() ) ?></a>
                                    </h3>
                                    <div class="nkcd-card__price"><?= wp_kses_post( $product->get_price_html() ) ?></div>
                                    <a href="<?= esc_url( $product->get_permalink() ) ?>"
                                       class="nkcd-btn-atc nkcd-btn-atc--view">
                                        <?= esc_html__( 'Voir le produit', 'nk-commerce-display' ) ?>
                                    </a>
                                </div>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
        <?php
    }
}
