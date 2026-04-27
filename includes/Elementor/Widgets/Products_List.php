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
use NKDigital\CommerceDisplay\Elementor\Helpers\Categories_Helper;

class Products_List extends Widget_Base {

    public function get_name(): string      { return 'nkcd_products_list'; }
    public function get_title(): string     { return esc_html__( 'Products List', 'nk-commerce-display' ); }
    public function get_icon(): string      { return 'eicon-editor-list-ul'; }
    public function get_categories(): array { return [ 'nk-commerce-display' ]; }
    public function get_keywords(): array   { return [ 'nk', 'products', 'list', 'woocommerce' ]; }

    public function get_style_depends(): array { return [ 'nkcd-list' ]; }

    protected function register_controls(): void {

        /* ─── TAB CONTENT ─── */

        $this->start_controls_section( 'section_source', [
            'label' => esc_html__( 'Source produits', 'nk-commerce-display' ),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'source', [
            'label'   => esc_html__( 'Source', 'nk-commerce-display' ),
            'type'    => Controls_Manager::SELECT,
            'default' => 'category',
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
            'min'     => 1,
            'max'     => 100,
            'default' => 10,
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
                'random'     => esc_html__( 'Aléatoire', 'nk-commerce-display' ),
            ],
        ] );

        $this->add_control( 'pagination', [
            'label'        => esc_html__( 'Pagination', 'nk-commerce-display' ),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => '',
        ] );

        $this->add_control( 'per_page', [
            'label'     => esc_html__( 'Produits par page', 'nk-commerce-display' ),
            'type'      => Controls_Manager::NUMBER,
            'min'       => 5,
            'max'       => 50,
            'default'   => 10,
            'condition' => [ 'pagination' => 'yes' ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'section_layout', [
            'label' => esc_html__( 'Layout', 'nk-commerce-display' ),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'img_width', [
            'label'     => esc_html__( 'Largeur image (px)', 'nk-commerce-display' ),
            'type'      => Controls_Manager::SLIDER,
            'range'     => [ 'px' => [ 'min' => 60, 'max' => 200 ] ],
            'default'   => [ 'size' => 120 ],
            'selectors' => [ '{{WRAPPER}} .nkcd-list__img' => 'width: {{SIZE}}px; min-width: {{SIZE}}px;' ],
        ] );

        $this->add_control( 'row_height', [
            'label'     => esc_html__( 'Hauteur ligne (px)', 'nk-commerce-display' ),
            'type'      => Controls_Manager::SLIDER,
            'range'     => [ 'px' => [ 'min' => 80, 'max' => 200 ] ],
            'default'   => [ 'size' => 120 ],
            'selectors' => [ '{{WRAPPER}} .nkcd-list__item' => 'min-height: {{SIZE}}px;' ],
        ] );

        $this->add_control( 'vertical_align', [
            'label'     => esc_html__( 'Alignement vertical', 'nk-commerce-display' ),
            'type'      => Controls_Manager::SELECT,
            'default'   => 'center',
            'options'   => [
                'flex-start' => esc_html__( 'Haut', 'nk-commerce-display' ),
                'center'     => esc_html__( 'Centré', 'nk-commerce-display' ),
                'flex-end'   => esc_html__( 'Bas', 'nk-commerce-display' ),
            ],
            'selectors' => [ '{{WRAPPER}} .nkcd-list__item' => 'align-items: {{VALUE}};' ],
        ] );

        $this->add_control( 'divider', [
            'label'        => esc_html__( 'Séparateur entre lignes', 'nk-commerce-display' ),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'divider_color', [
            'label'     => esc_html__( 'Couleur séparateur', 'nk-commerce-display' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#e5e5e5',
            'selectors' => [ '{{WRAPPER}} .nkcd-list__item + .nkcd-list__item' => 'border-top-color: {{VALUE}};' ],
            'condition' => [ 'divider' => 'yes' ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'section_content', [
            'label' => esc_html__( 'Contenu', 'nk-commerce-display' ),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'show_price', [
            'label'        => esc_html__( 'Afficher prix', 'nk-commerce-display' ),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'show_desc', [
            'label'        => esc_html__( 'Afficher description courte', 'nk-commerce-display' ),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'desc_words', [
            'label'     => esc_html__( 'Longueur description (mots)', 'nk-commerce-display' ),
            'type'      => Controls_Manager::NUMBER,
            'min'       => 10,
            'max'       => 50,
            'default'   => 20,
            'condition' => [ 'show_desc' => 'yes' ],
        ] );

        $this->add_control( 'show_btn', [
            'label'        => esc_html__( 'Afficher bouton', 'nk-commerce-display' ),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'btn_text', [
            'label'     => esc_html__( 'Texte bouton', 'nk-commerce-display' ),
            'type'      => Controls_Manager::TEXT,
            'default'   => esc_html__( 'Voir produit', 'nk-commerce-display' ),
            'condition' => [ 'show_btn' => 'yes' ],
        ] );

        $this->end_controls_section();

        /* ─── TAB STYLE ─── */

        $this->start_controls_section( 'section_style_item', [
            'label' => esc_html__( 'Item', 'nk-commerce-display' ),
            'tab'   => Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'hover_effect', [
            'label'   => esc_html__( 'Effet hover', 'nk-commerce-display' ),
            'type'    => Controls_Manager::SELECT,
            'default' => 'shadow',
            'options' => [
                'none'   => esc_html__( 'Aucun', 'nk-commerce-display' ),
                'shadow' => esc_html__( 'Ombre', 'nk-commerce-display' ),
                'lift'   => esc_html__( 'Élévation', 'nk-commerce-display' ),
                'zoom'   => esc_html__( 'Zoom image', 'nk-commerce-display' ),
            ],
        ] );

        $this->add_control( 'item_bg', [
            'label'     => esc_html__( 'Fond', 'nk-commerce-display' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#ffffff',
            'selectors' => [ '{{WRAPPER}} .nkcd-list__item' => 'background: {{VALUE}};' ],
        ] );

        $this->add_control( 'item_bg_hover', [
            'label'     => esc_html__( 'Fond hover', 'nk-commerce-display' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#f8fafc',
            'selectors' => [ '{{WRAPPER}} .nkcd-list__item:hover' => 'background: {{VALUE}};' ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'section_style_text', [
            'label' => esc_html__( 'Typographie', 'nk-commerce-display' ),
            'tab'   => Controls_Manager::TAB_STYLE,
        ] );

        $this->add_group_control( Group_Control_Typography::get_type(), [
            'name'     => 'title_typo',
            'label'    => esc_html__( 'Titre', 'nk-commerce-display' ),
            'selector' => '{{WRAPPER}} .nkcd-list__title',
        ] );

        $this->add_control( 'title_color', [
            'label'     => esc_html__( 'Couleur titre', 'nk-commerce-display' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#1a1a1a',
            'selectors' => [ '{{WRAPPER}} .nkcd-list__title' => 'color: {{VALUE}};' ],
        ] );

        $this->add_control( 'price_color', [
            'label'     => esc_html__( 'Couleur prix', 'nk-commerce-display' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#DF0A0A',
            'selectors' => [ '{{WRAPPER}} .nkcd-list__price' => 'color: {{VALUE}};' ],
        ] );

        $this->add_control( 'btn_color', [
            'label'     => esc_html__( 'Couleur texte bouton', 'nk-commerce-display' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#ffffff',
            'selectors' => [ '{{WRAPPER}} .nkcd-list__btn' => 'color: {{VALUE}};' ],
            'condition' => [ 'show_btn' => 'yes' ],
        ] );

        $this->add_control( 'btn_bg', [
            'label'     => esc_html__( 'Fond bouton', 'nk-commerce-display' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#DF0A0A',
            'selectors' => [ '{{WRAPPER}} .nkcd-list__btn' => 'background: {{VALUE}};' ],
            'condition' => [ 'show_btn' => 'yes' ],
        ] );

        $this->end_controls_section();
    }

    protected function render(): void {
        $s = $this->get_settings_for_display();

        $cats = Categories_Helper::normalize_value( $s['cat'] ?? [] );

        $products = Product_Query::get( apply_filters( 'nkcd_list_query_args', [
            'source'  => $s['source'],
            'cat'     => implode( ',', $cats ),
            'ids'     => $s['ids'] ?? '',
            'number'  => $s['number'],
            'orderby' => $s['orderby'],
            'order'   => 'DESC',
        ] ) );

        if ( empty( $products ) ) {
            echo '<p class="nkcd-no-products">' . esc_html__( 'Aucun produit trouvé.', 'nk-commerce-display' ) . '</p>';
            return;
        }

        $show_divider  = ( $s['divider'] ?? 'yes' ) === 'yes';
        $hover_effect  = sanitize_key( $s['hover_effect'] ?? 'shadow' );
        $btn_text      = wp_kses_post( $s['btn_text'] ?? __( 'Voir produit', 'nk-commerce-display' ) );
        $desc_words    = absint( $s['desc_words'] ?? 20 );

        // Pagination
        $use_pagination = ( $s['pagination'] ?? '' ) === 'yes';
        $per_page       = absint( $s['per_page'] ?? 10 );
        $current_page   = max( 1, (int) ( $_GET['nkcd_list_page_' . $this->get_id()] ?? 1 ) );
        if ( $use_pagination ) {
            $total   = count( $products );
            $pages   = (int) ceil( $total / $per_page );
            $offset  = ( $current_page - 1 ) * $per_page;
            $products = array_slice( $products, $offset, $per_page );
        }

        echo '<div class="nkcd-list nkcd-list--hover-' . esc_attr( $hover_effect ) . '">';

        foreach ( $products as $product ) {
            $url = esc_url( $product->get_permalink() );
            echo '<div class="nkcd-list__item">';
            echo '<a href="' . $url . '" class="nkcd-list__img-wrap" tabindex="-1" aria-hidden="true">';
            echo $product->get_image( 'thumbnail', [ 'class' => 'nkcd-list__img', 'loading' => 'lazy' ] );
            echo '</a>';
            echo '<div class="nkcd-list__body">';
            echo '<h3 class="nkcd-list__title"><a href="' . $url . '">' . esc_html( $product->get_name() ) . '</a></h3>';

            if ( ( $s['show_price'] ?? 'yes' ) === 'yes' ) {
                echo '<div class="nkcd-list__price">' . wp_kses_post( $product->get_price_html() ) . '</div>';
            }

            if ( ( $s['show_desc'] ?? 'yes' ) === 'yes' ) {
                $desc = wp_trim_words( wp_strip_all_tags( $product->get_short_description() ), $desc_words );
                if ( $desc ) {
                    echo '<p class="nkcd-list__desc">' . esc_html( $desc ) . '</p>';
                }
            }

            if ( ( $s['show_btn'] ?? 'yes' ) === 'yes' ) {
                echo '<a href="' . $url . '" class="nkcd-list__btn">' . esc_html( $btn_text ) . '</a>';
            }

            echo '</div>';
            echo '</div>';
        }

        echo '</div>';

        // Pagination HTML
        if ( $use_pagination && isset( $pages ) && $pages > 1 ) {
            $page_key = 'nkcd_list_page_' . $this->get_id();
            echo '<nav class="nkcd-list__pagination" aria-label="' . esc_attr__( 'Navigation produits', 'nk-commerce-display' ) . '">';
            for ( $i = 1; $i <= $pages; $i++ ) {
                $link  = add_query_arg( $page_key, $i );
                $class = $i === $current_page ? 'nkcd-page-btn nkcd-page-btn--active' : 'nkcd-page-btn';
                echo '<a href="' . esc_url( $link ) . '" class="' . esc_attr( $class ) . '" aria-label="' . esc_attr( sprintf( __( 'Page %d', 'nk-commerce-display' ), $i ) ) . '">' . $i . '</a>';
            }
            echo '</nav>';
        }
    }
}
