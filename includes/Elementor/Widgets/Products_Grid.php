<?php
declare(strict_types=1);

namespace NKDigital\CommerceDisplay\Elementor\Widgets;

if ( ! defined( 'ABSPATH' ) ) { exit; }

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Border;
use NKDigital\CommerceDisplay\Helpers\Product_Query;
use NKDigital\CommerceDisplay\Helpers\Template_Part;
use NKDigital\CommerceDisplay\Elementor\Helpers\Categories_Helper;

class Products_Grid extends Widget_Base {

    public function get_name(): string        { return 'nkcd_products_grid'; }
    public function get_title(): string       { return esc_html__( 'Products Grid', 'nk-commerce-display' ); }
    public function get_icon(): string        { return 'eicon-product-related'; }
    public function get_categories(): array   { return [ 'nk-commerce-display' ]; }
    public function get_keywords(): array     { return [ 'nk', 'products', 'grid', 'woocommerce', 'shop' ]; }

    protected function register_controls(): void {
        /* ─── TAB CONTENT ─── */

        // Section Source
        $this->start_controls_section( 'section_source', [
            'label' => esc_html__( 'Source produits', 'nk-commerce-display' ),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'source', [
            'label'   => esc_html__( 'Source', 'nk-commerce-display' ),
            'type'    => Controls_Manager::SELECT,
            'default' => 'all',
            'options' => [
                'all'      => esc_html__( 'Tous', 'nk-commerce-display' ),
                'category' => esc_html__( 'Catégorie', 'nk-commerce-display' ),
                'tag'      => esc_html__( 'Tag', 'nk-commerce-display' ),
                'ids'      => esc_html__( 'IDs spécifiques', 'nk-commerce-display' ),
                'featured' => esc_html__( 'En vedette', 'nk-commerce-display' ),
                'recent'   => esc_html__( 'Récents', 'nk-commerce-display' ),
                'sale'     => esc_html__( 'En promotion', 'nk-commerce-display' ),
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

        $this->add_control( 'tag', [
            'label'     => esc_html__( 'Tags (slugs, virgule)', 'nk-commerce-display' ),
            'type'      => Controls_Manager::TEXT,
            'condition' => [ 'source' => 'tag' ],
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
            'min'     => 1,
            'max'     => 50,
            'default' => 12,
        ] );

        $this->add_control( 'orderby', [
            'label'   => esc_html__( 'Trier par', 'nk-commerce-display' ),
            'type'    => Controls_Manager::SELECT,
            'default' => 'date',
            'options' => [
                'date'       => esc_html__( 'Date', 'nk-commerce-display' ),
                'title'      => esc_html__( 'Titre', 'nk-commerce-display' ),
                'price'      => esc_html__( 'Prix', 'nk-commerce-display' ),
                'popularity' => esc_html__( 'Popularité', 'nk-commerce-display' ),
                'rating'     => esc_html__( 'Note', 'nk-commerce-display' ),
                'random'     => esc_html__( 'Aléatoire', 'nk-commerce-display' ),
                'menu_order' => esc_html__( 'Ordre menu', 'nk-commerce-display' ),
            ],
        ] );

        $this->add_control( 'order', [
            'label'   => esc_html__( 'Ordre', 'nk-commerce-display' ),
            'type'    => Controls_Manager::SELECT,
            'default' => 'DESC',
            'options' => [
                'DESC' => esc_html__( 'Décroissant', 'nk-commerce-display' ),
                'ASC'  => esc_html__( 'Croissant', 'nk-commerce-display' ),
            ],
        ] );

        $this->end_controls_section();

        // Section Layout
        $this->start_controls_section( 'section_layout', [
            'label' => esc_html__( 'Mise en page', 'nk-commerce-display' ),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_responsive_control( 'columns', [
            'label'          => esc_html__( 'Colonnes', 'nk-commerce-display' ),
            'type'           => Controls_Manager::NUMBER,
            'min'            => 1,
            'max'            => 6,
            'default'        => 4,
            'tablet_default' => 3,
            'mobile_default' => 2,
            'selectors'      => [
                '{{WRAPPER}} .nkcd-products-grid' => '--nkcd-cols-desktop: {{VALUE}}; --nkcd-cols-tablet: {{VALUE}}; --nkcd-cols-mobile: {{VALUE}};',
            ],
        ] );

        $this->add_control( 'gap', [
            'label'     => esc_html__( 'Espacement (px)', 'nk-commerce-display' ),
            'type'      => Controls_Manager::SLIDER,
            'range'     => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
            'default'   => [ 'size' => 24 ],
            'selectors' => [ '{{WRAPPER}} .nkcd-products-grid' => '--nkcd-gap: {{SIZE}}px;' ],
        ] );

        $this->end_controls_section();

        // Section Card Elements
        $this->start_controls_section( 'section_card_elements', [
            'label' => esc_html__( 'Card — Éléments', 'nk-commerce-display' ),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'show_image', [
            'label'        => esc_html__( 'Afficher image', 'nk-commerce-display' ),
            'type'         => Controls_Manager::SWITCHER,
            'label_on'     => esc_html__( 'Oui', 'nk-commerce-display' ),
            'label_off'    => esc_html__( 'Non', 'nk-commerce-display' ),
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'image_ratio', [
            'label'     => esc_html__( 'Ratio image', 'nk-commerce-display' ),
            'type'      => Controls_Manager::SELECT,
            'default'   => '1/1',
            'options'   => [
                '1/1'   => '1:1',
                '4/5'   => '4:5',
                '4/3'   => '4:3',
                '16/9'  => '16:9',
                'auto'  => esc_html__( 'Auto', 'nk-commerce-display' ),
            ],
            'condition' => [ 'show_image' => 'yes' ],
            'selectors' => [ '{{WRAPPER}} .nkcd-card__image-wrap' => 'aspect-ratio: {{VALUE}};' ],
        ] );

        $this->add_control( 'hover_effect', [
            'label'     => esc_html__( 'Effet hover image', 'nk-commerce-display' ),
            'type'      => Controls_Manager::SELECT,
            'default'   => 'zoom',
            'options'   => [
                'zoom'  => esc_html__( 'Zoom', 'nk-commerce-display' ),
                'fade'  => esc_html__( 'Fondu overlay', 'nk-commerce-display' ),
                'none'  => esc_html__( 'Aucun', 'nk-commerce-display' ),
            ],
            'condition' => [ 'show_image' => 'yes' ],
        ] );

        $this->add_control( 'show_title', [
            'label'        => esc_html__( 'Afficher titre', 'nk-commerce-display' ),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'title_clamp', [
            'label'     => esc_html__( 'Lignes titre (clamp)', 'nk-commerce-display' ),
            'type'      => Controls_Manager::NUMBER,
            'min'       => 1,
            'max'       => 4,
            'default'   => 2,
            'condition' => [ 'show_title' => 'yes' ],
            'selectors' => [
                '{{WRAPPER}} .nkcd-card__title' => '-webkit-line-clamp: {{VALUE}}; line-clamp: {{VALUE}};',
            ],
        ] );

        $this->add_control( 'show_price', [
            'label'        => esc_html__( 'Afficher prix', 'nk-commerce-display' ),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'show_rating', [
            'label'        => esc_html__( 'Afficher rating', 'nk-commerce-display' ),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => '',
        ] );

        $this->add_control( 'show_description', [
            'label'        => esc_html__( 'Afficher description courte', 'nk-commerce-display' ),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => '',
        ] );

        $this->add_control( 'desc_clamp', [
            'label'     => esc_html__( 'Lignes description (clamp)', 'nk-commerce-display' ),
            'type'      => Controls_Manager::NUMBER,
            'min'       => 1,
            'max'       => 4,
            'default'   => 2,
            'condition' => [ 'show_description' => 'yes' ],
        ] );

        $this->add_control( 'show_category', [
            'label'        => esc_html__( 'Afficher catégorie', 'nk-commerce-display' ),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => '',
        ] );

        $this->add_control( 'show_add_to_cart', [
            'label'        => esc_html__( 'Afficher bouton panier', 'nk-commerce-display' ),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'show_badge_sale', [
            'label'        => esc_html__( 'Badge Promo', 'nk-commerce-display' ),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'show_badge_new', [
            'label'        => esc_html__( 'Badge Nouveau', 'nk-commerce-display' ),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'new_days', [
            'label'     => esc_html__( 'Durée badge Nouveau (jours)', 'nk-commerce-display' ),
            'type'      => Controls_Manager::NUMBER,
            'min'       => 1,
            'max'       => 90,
            'default'   => 14,
            'condition' => [ 'show_badge_new' => 'yes' ],
        ] );

        $this->add_control( 'show_badge_stock', [
            'label'        => esc_html__( 'Badge Rupture', 'nk-commerce-display' ),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'badge_position', [
            'label'   => esc_html__( 'Position badges', 'nk-commerce-display' ),
            'type'    => Controls_Manager::SELECT,
            'default' => 'TL',
            'options' => [
                'TL' => esc_html__( 'Haut gauche', 'nk-commerce-display' ),
                'TR' => esc_html__( 'Haut droite', 'nk-commerce-display' ),
                'BL' => esc_html__( 'Bas gauche', 'nk-commerce-display' ),
                'BR' => esc_html__( 'Bas droite', 'nk-commerce-display' ),
            ],
        ] );

        $this->end_controls_section();

        /* ─── TAB STYLE ─── */

        // Section Card Style
        $this->start_controls_section( 'section_style_card', [
            'label' => esc_html__( 'Card', 'nk-commerce-display' ),
            'tab'   => Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'card_bg', [
            'label'     => esc_html__( 'Arrière-plan', 'nk-commerce-display' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#ffffff',
            'selectors' => [ '{{WRAPPER}} .nkcd-card' => 'background: {{VALUE}};' ],
        ] );

        $this->add_responsive_control( 'card_padding', [
            'label'      => esc_html__( 'Padding contenu', 'nk-commerce-display' ),
            'type'       => Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px' ],
            'default'    => [ 'top' => '16', 'right' => '16', 'bottom' => '16', 'left' => '16', 'unit' => 'px', 'isLinked' => true ],
            'selectors'  => [ '{{WRAPPER}} .nkcd-card__body' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ] );

        $this->add_control( 'card_radius', [
            'label'      => esc_html__( 'Rayon bordure', 'nk-commerce-display' ),
            'type'       => Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px' ],
            'default'    => [ 'top' => '12', 'right' => '12', 'bottom' => '12', 'left' => '12', 'unit' => 'px', 'isLinked' => true ],
            'selectors'  => [ '{{WRAPPER}} .nkcd-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ] );

        $this->add_group_control( Group_Control_Box_Shadow::get_type(), [
            'name'     => 'card_shadow',
            'selector' => '{{WRAPPER}} .nkcd-card',
        ] );

        $this->add_control( 'card_translate_hover', [
            'label'     => esc_html__( 'Déplacement hover (px)', 'nk-commerce-display' ),
            'type'      => Controls_Manager::NUMBER,
            'default'   => -4,
            'selectors' => [ '{{WRAPPER}} .nkcd-card:hover' => 'transform: translateY({{VALUE}}px);' ],
        ] );

        $this->add_control( 'card_transition', [
            'label'     => esc_html__( 'Durée transition (ms)', 'nk-commerce-display' ),
            'type'      => Controls_Manager::NUMBER,
            'default'   => 250,
            'selectors' => [ '{{WRAPPER}} .nkcd-card' => 'transition-duration: {{VALUE}}ms;' ],
        ] );

        $this->end_controls_section();

        // Section Titre Style
        $this->start_controls_section( 'section_style_title', [
            'label'     => esc_html__( 'Titre', 'nk-commerce-display' ),
            'tab'       => Controls_Manager::TAB_STYLE,
            'condition' => [ 'show_title' => 'yes' ],
        ] );

        $this->add_group_control( Group_Control_Typography::get_type(), [
            'name'     => 'title_typo',
            'selector' => '{{WRAPPER}} .nkcd-card__title',
        ] );

        $this->add_control( 'title_color', [
            'label'     => esc_html__( 'Couleur', 'nk-commerce-display' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#1a1a1a',
            'selectors' => [ '{{WRAPPER}} .nkcd-card__title' => 'color: {{VALUE}};' ],
        ] );

        $this->add_control( 'title_color_hover', [
            'label'     => esc_html__( 'Couleur hover', 'nk-commerce-display' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#DF0A0A',
            'selectors' => [ '{{WRAPPER}} .nkcd-card:hover .nkcd-card__title' => 'color: {{VALUE}};' ],
        ] );

        $this->end_controls_section();

        // Section Prix Style
        $this->start_controls_section( 'section_style_price', [
            'label'     => esc_html__( 'Prix', 'nk-commerce-display' ),
            'tab'       => Controls_Manager::TAB_STYLE,
            'condition' => [ 'show_price' => 'yes' ],
        ] );

        $this->add_group_control( Group_Control_Typography::get_type(), [
            'name'     => 'price_typo',
            'selector' => '{{WRAPPER}} .nkcd-card__price',
        ] );

        $this->add_control( 'price_color', [
            'label'     => esc_html__( 'Couleur prix', 'nk-commerce-display' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#1a1a1a',
            'selectors' => [ '{{WRAPPER}} .nkcd-card__price' => 'color: {{VALUE}};' ],
        ] );

        $this->add_control( 'price_sale_color', [
            'label'     => esc_html__( 'Couleur prix promo', 'nk-commerce-display' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#DF0A0A',
            'selectors' => [ '{{WRAPPER}} .nkcd-card__price ins' => 'color: {{VALUE}};' ],
        ] );

        $this->end_controls_section();

        // Section Bouton Style
        $this->start_controls_section( 'section_style_button', [
            'label'     => esc_html__( 'Bouton panier', 'nk-commerce-display' ),
            'tab'       => Controls_Manager::TAB_STYLE,
            'condition' => [ 'show_add_to_cart' => 'yes' ],
        ] );

        $this->add_group_control( Group_Control_Typography::get_type(), [
            'name'     => 'btn_typo',
            'selector' => '{{WRAPPER}} .nkcd-btn-atc',
        ] );

        $this->add_control( 'btn_color', [
            'label'     => esc_html__( 'Couleur texte', 'nk-commerce-display' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#ffffff',
            'selectors' => [ '{{WRAPPER}} .nkcd-btn-atc' => 'color: {{VALUE}};' ],
        ] );

        $this->add_control( 'btn_bg', [
            'label'     => esc_html__( 'Arrière-plan', 'nk-commerce-display' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#DF0A0A',
            'selectors' => [ '{{WRAPPER}} .nkcd-btn-atc' => 'background: {{VALUE}};' ],
        ] );

        $this->add_control( 'btn_bg_hover', [
            'label'     => esc_html__( 'Arrière-plan hover', 'nk-commerce-display' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#0F0D1D',
            'selectors' => [ '{{WRAPPER}} .nkcd-btn-atc:hover' => 'background: {{VALUE}};' ],
        ] );

        $this->add_control( 'btn_radius', [
            'label'      => esc_html__( 'Rayon bordure', 'nk-commerce-display' ),
            'type'       => Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px' ],
            'default'    => [ 'top' => '8', 'right' => '8', 'bottom' => '8', 'left' => '8', 'unit' => 'px', 'isLinked' => true ],
            'selectors'  => [ '{{WRAPPER}} .nkcd-btn-atc' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ] );

        $this->end_controls_section();
    }

    protected function render(): void {
        $s = $this->get_settings_for_display();

        $cats = Categories_Helper::normalize_value( $s['cat'] ?? [] );

        $products = Product_Query::get( [
            'source'  => $s['source'],
            'cat'     => implode( ',', $cats ),
            'tag'     => $s['tag'] ?? '',
            'ids'     => $s['ids'] ?? '',
            'number'  => $s['number'],
            'orderby' => $s['orderby'],
            'order'   => $s['order'],
        ] );

        if ( empty( $products ) ) {
            echo '<p class="nkcd-no-products">' . esc_html__( 'Aucun produit trouvé.', 'nk-commerce-display' ) . '</p>';
            return;
        }

        $cols_desktop = absint( $s['columns'] ?? 4 );
        $cols_tablet  = absint( $s['columns_tablet'] ?? 3 );
        $cols_mobile  = absint( $s['columns_mobile'] ?? 2 );
        $gap          = absint( $s['gap']['size'] ?? 24 );
        $hover        = sanitize_key( $s['hover_effect'] ?? 'zoom' );
        $badge_pos    = sanitize_key( $s['badge_position'] ?? 'TL' );

        $grid_style = implode( ';', [
            "--nkcd-cols-desktop:{$cols_desktop}",
            "--nkcd-cols-tablet:{$cols_tablet}",
            "--nkcd-cols-mobile:{$cols_mobile}",
            "--nkcd-gap:{$gap}px",
        ] );

        echo '<div class="nkcd-products-grid" style="' . esc_attr( $grid_style ) . '">';

        foreach ( $products as $index => $product ) {
            echo Template_Part::get( 'parts/product-card', [
                'product'          => $product,
                'settings'         => $s,
                'stagger_index'    => $index,
                'hover_effect'     => $hover,
                'badge_position'   => $badge_pos,
            ] );
        }

        echo '</div>';
    }
}
