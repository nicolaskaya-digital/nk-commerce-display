<?php
declare(strict_types=1);

namespace NKDigital\CommerceDisplay\Elementor\Widgets;

if ( ! defined( 'ABSPATH' ) ) { exit; }

use Elementor\Widget_Base;
use NKDigital\CommerceDisplay\Elementor\Helpers\Categories_Helper;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Box_Shadow;

class Categories_Grid extends Widget_Base {

    public function get_name(): string      { return 'nkcd_categories_grid'; }
    public function get_title(): string     { return esc_html__( 'Categories Grid', 'nk-commerce-display' ); }
    public function get_icon(): string      { return 'eicon-product-categories'; }
    public function get_categories(): array { return [ 'nk-commerce-display' ]; }
    public function get_keywords(): array   { return [ 'nk', 'categories', 'grid', 'woocommerce' ]; }

    public function get_style_depends(): array { return [ 'nkcd-categories-grid' ]; }

    protected function register_controls(): void {

        /* ─── TAB CONTENT ─── */

        $this->start_controls_section( 'section_source', [
            'label' => esc_html__( 'Catégories', 'nk-commerce-display' ),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'cat_scope', [
            'label'   => esc_html__( 'Afficher', 'nk-commerce-display' ),
            'type'    => Controls_Manager::SELECT,
            'default' => 'top',
            'options' => [
                'top' => esc_html__( 'Catégories racines uniquement', 'nk-commerce-display' ),
                'all' => esc_html__( 'Toutes les catégories', 'nk-commerce-display' ),
                'ids' => esc_html__( 'IDs spécifiques', 'nk-commerce-display' ),
            ],
        ] );

        $this->add_control( 'cat_slugs', [
            'label'       => esc_html__( 'Catégories WooCommerce', 'nk-commerce-display' ),
            'type'        => Controls_Manager::SELECT2,
            'multiple'    => true,
            'options'     => Categories_Helper::get_options(),
            'label_block' => true,
            'description' => esc_html__( 'Sélectionnez les catégories à afficher.', 'nk-commerce-display' ),
            'condition'   => [ 'cat_scope' => 'ids' ],
        ] );

        $this->add_control( 'hide_empty', [
            'label'        => esc_html__( 'Masquer catégories vides', 'nk-commerce-display' ),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'orderby', [
            'label'   => esc_html__( 'Trier par', 'nk-commerce-display' ),
            'type'    => Controls_Manager::SELECT,
            'default' => 'name',
            'options' => [
                'name'       => esc_html__( 'Nom', 'nk-commerce-display' ),
                'count'      => esc_html__( 'Nb produits', 'nk-commerce-display' ),
                'menu_order' => esc_html__( 'Ordre menu', 'nk-commerce-display' ),
                'id'         => esc_html__( 'ID', 'nk-commerce-display' ),
            ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'section_layout', [
            'label' => esc_html__( 'Layout', 'nk-commerce-display' ),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_responsive_control( 'columns', [
            'label'          => esc_html__( 'Colonnes', 'nk-commerce-display' ),
            'type'           => Controls_Manager::NUMBER,
            'min'            => 2,
            'max'            => 6,
            'default'        => 4,
            'tablet_default' => 3,
            'mobile_default' => 2,
            'selectors'      => [
                '{{WRAPPER}} .nkcd-cat-grid' => '--nkcd-cat-cols: {{VALUE}};',
            ],
        ] );

        $this->add_control( 'gap', [
            'label'     => esc_html__( 'Espacement (px)', 'nk-commerce-display' ),
            'type'      => Controls_Manager::SLIDER,
            'range'     => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
            'default'   => [ 'size' => 20 ],
            'selectors' => [ '{{WRAPPER}} .nkcd-cat-grid' => '--nkcd-cat-gap: {{SIZE}}px;' ],
        ] );

        $this->add_control( 'image_ratio', [
            'label'   => esc_html__( 'Ratio image', 'nk-commerce-display' ),
            'type'    => Controls_Manager::SELECT,
            'default' => '1/1',
            'options' => [
                '1/1'  => '1:1',
                '4/3'  => '4:3',
                '16/9' => '16:9',
                '3/4'  => '3:4',
            ],
            'selectors' => [ '{{WRAPPER}} .nkcd-cat-card__img-wrap' => 'aspect-ratio: {{VALUE}};' ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'section_content', [
            'label' => esc_html__( 'Contenu', 'nk-commerce-display' ),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'show_image', [
            'label'        => esc_html__( 'Afficher image', 'nk-commerce-display' ),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'show_name', [
            'label'        => esc_html__( 'Afficher nom', 'nk-commerce-display' ),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'show_desc', [
            'label'        => esc_html__( 'Afficher description courte', 'nk-commerce-display' ),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => '',
        ] );

        $this->add_control( 'show_count', [
            'label'        => esc_html__( 'Afficher nombre produits', 'nk-commerce-display' ),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'count_format', [
            'label'       => esc_html__( 'Format compteur', 'nk-commerce-display' ),
            'type'        => Controls_Manager::TEXT,
            'default'     => esc_html__( '{count} produits', 'nk-commerce-display' ),
            'description' => esc_html__( 'Utilisez {count} comme placeholder.', 'nk-commerce-display' ),
            'condition'   => [ 'show_count' => 'yes' ],
        ] );

        $this->add_control( 'card_style', [
            'label'   => esc_html__( 'Style card', 'nk-commerce-display' ),
            'type'    => Controls_Manager::SELECT,
            'default' => 'overlay',
            'options' => [
                'overlay' => esc_html__( 'Texte en overlay sur image', 'nk-commerce-display' ),
                'below'   => esc_html__( 'Texte sous image', 'nk-commerce-display' ),
            ],
        ] );

        $this->end_controls_section();

        /* ─── TAB STYLE ─── */

        $this->start_controls_section( 'section_style_card', [
            'label' => esc_html__( 'Card', 'nk-commerce-display' ),
            'tab'   => Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'hover_effect', [
            'label'   => esc_html__( 'Effet hover', 'nk-commerce-display' ),
            'type'    => Controls_Manager::SELECT,
            'default' => 'scale',
            'options' => [
                'none'  => esc_html__( 'Aucun', 'nk-commerce-display' ),
                'scale' => esc_html__( 'Zoom', 'nk-commerce-display' ),
                'fade'  => esc_html__( 'Fondu', 'nk-commerce-display' ),
                'lift'  => esc_html__( 'Élévation', 'nk-commerce-display' ),
            ],
        ] );

        $this->add_control( 'overlay_color', [
            'label'     => esc_html__( 'Couleur overlay', 'nk-commerce-display' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => 'rgba(15,13,29,0.55)',
            'selectors' => [ '{{WRAPPER}} .nkcd-cat-card__overlay' => 'background: {{VALUE}};' ],
            'condition' => [ 'card_style' => 'overlay' ],
        ] );

        $this->add_control( 'card_radius', [
            'label'      => esc_html__( 'Rayon (px)', 'nk-commerce-display' ),
            'type'       => Controls_Manager::SLIDER,
            'range'      => [ 'px' => [ 'min' => 0, 'max' => 32 ] ],
            'default'    => [ 'size' => 12 ],
            'selectors'  => [ '{{WRAPPER}} .nkcd-cat-card' => 'border-radius: {{SIZE}}px;' ],
        ] );

        $this->add_group_control( Group_Control_Box_Shadow::get_type(), [
            'name'     => 'card_shadow',
            'selector' => '{{WRAPPER}} .nkcd-cat-card',
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'section_style_text', [
            'label' => esc_html__( 'Texte', 'nk-commerce-display' ),
            'tab'   => Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'name_color', [
            'label'     => esc_html__( 'Couleur nom', 'nk-commerce-display' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#ffffff',
            'selectors' => [ '{{WRAPPER}} .nkcd-cat-card__name' => 'color: {{VALUE}};' ],
            'condition' => [ 'card_style' => 'overlay' ],
        ] );

        $this->add_control( 'name_color_below', [
            'label'     => esc_html__( 'Couleur nom', 'nk-commerce-display' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#1a1a1a',
            'selectors' => [ '{{WRAPPER}} .nkcd-cat-card__name' => 'color: {{VALUE}};' ],
            'condition' => [ 'card_style' => 'below' ],
        ] );

        $this->add_group_control( Group_Control_Typography::get_type(), [
            'name'     => 'name_typo',
            'label'    => esc_html__( 'Typographie nom', 'nk-commerce-display' ),
            'selector' => '{{WRAPPER}} .nkcd-cat-card__name',
        ] );

        $this->add_control( 'count_color', [
            'label'     => esc_html__( 'Couleur compteur', 'nk-commerce-display' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => 'rgba(255,255,255,0.8)',
            'selectors' => [ '{{WRAPPER}} .nkcd-cat-card__count' => 'color: {{VALUE}};' ],
            'condition' => [ 'show_count' => 'yes' ],
        ] );

        $this->end_controls_section();
    }

    protected function render(): void {
        $s = $this->get_settings_for_display();

        $scope      = $s['cat_scope'] ?? 'top';
        $hide_empty = ( $s['hide_empty'] ?? 'yes' ) === 'yes';

        $term_args = apply_filters( 'nkcd_categories_query_args', [
            'taxonomy'   => 'product_cat',
            'hide_empty' => $hide_empty,
            'orderby'    => $s['orderby'] ?? 'name',
            'order'      => 'ASC',
        ] );

        if ( $scope === 'top' ) {
            $term_args['parent'] = 0;
        } elseif ( $scope === 'ids' ) {
            $slugs = Categories_Helper::normalize_value( $s['cat_slugs'] ?? [] );
            if ( $slugs ) {
                $term_args['slug'] = $slugs;
            }
        }

        $terms = get_terms( $term_args );

        if ( is_wp_error( $terms ) || empty( $terms ) ) {
            echo '<p class="nkcd-no-products">' . esc_html__( 'Aucune catégorie trouvée.', 'nk-commerce-display' ) . '</p>';
            return;
        }

        $card_style   = sanitize_key( $s['card_style'] ?? 'overlay' );
        $hover_effect = sanitize_key( $s['hover_effect'] ?? 'scale' );
        $count_fmt    = $s['count_format'] ?? '{count} produits';
        $cols_d       = absint( $s['columns'] ?? 4 );
        $cols_t       = absint( $s['columns_tablet'] ?? 3 );
        $cols_m       = absint( $s['columns_mobile'] ?? 2 );

        echo '<div class="nkcd-cat-grid nkcd-cat-grid--' . esc_attr( $card_style ) . ' nkcd-cat-grid--hover-' . esc_attr( $hover_effect ) . '"';
        echo ' style="--nkcd-cat-cols:' . $cols_d . '; --nkcd-cat-cols-tablet:' . $cols_t . '; --nkcd-cat-cols-mobile:' . $cols_m . ';">';

        foreach ( $terms as $term ) {
            $url          = esc_url( get_term_link( $term ) );
            $thumb_id     = get_term_meta( $term->term_id, 'thumbnail_id', true );
            $img_html     = $thumb_id
                ? wp_get_attachment_image( (int) $thumb_id, 'medium', false, [ 'class' => 'nkcd-cat-card__img', 'loading' => 'lazy', 'alt' => esc_attr( $term->name ) ] )
                : '<img class="nkcd-cat-card__img nkcd-cat-card__img--placeholder" src="' . esc_url( wc_placeholder_img_src( 'medium' ) ) . '" alt="' . esc_attr( $term->name ) . '" loading="lazy">';

            echo '<a href="' . $url . '" class="nkcd-cat-card" aria-label="' . esc_attr( $term->name ) . '">';

            if ( ( $s['show_image'] ?? 'yes' ) === 'yes' ) {
                echo '<div class="nkcd-cat-card__img-wrap">' . $img_html . '</div>';
            }

            if ( $card_style === 'overlay' ) {
                echo '<div class="nkcd-cat-card__overlay" aria-hidden="true"></div>';
                echo '<div class="nkcd-cat-card__text">';
            } else {
                echo '<div class="nkcd-cat-card__text nkcd-cat-card__text--below">';
            }

            if ( ( $s['show_name'] ?? 'yes' ) === 'yes' ) {
                echo '<span class="nkcd-cat-card__name">' . esc_html( $term->name ) . '</span>';
            }

            if ( ( $s['show_count'] ?? 'yes' ) === 'yes' ) {
                $label = str_replace( '{count}', (string) $term->count, esc_html( $count_fmt ) );
                echo '<span class="nkcd-cat-card__count">' . esc_html( $label ) . '</span>';
            }

            if ( ( $s['show_desc'] ?? '' ) === 'yes' && $term->description ) {
                echo '<p class="nkcd-cat-card__desc">' . esc_html( wp_trim_words( $term->description, 10 ) ) . '</p>';
            }

            echo '</div>';
            echo '</a>';
        }

        echo '</div>';
    }
}
