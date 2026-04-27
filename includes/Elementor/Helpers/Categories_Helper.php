<?php
declare(strict_types=1);

namespace NKDigital\CommerceDisplay\Elementor\Helpers;

if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * Categories_Helper — fournit la liste dynamique des catégories WooCommerce
 * pour les contrôles SELECT2 des widgets Elementor NKCD.
 *
 * @package NKDigital\CommerceDisplay
 * @since   1.2.0
 */
class Categories_Helper
{
    /**
     * Retourne un tableau [ slug => nom ] de toutes les catégories WooCommerce.
     * Les sous-catégories sont préfixées de "— " pour la lisibilité.
     *
     * @return array<string, string>
     */
    public static function get_options(): array
    {
        if ( ! function_exists( 'get_terms' ) ) {
            return [];
        }

        $terms = get_terms( [
            'taxonomy'   => 'product_cat',
            'hide_empty' => false,
            'orderby'    => 'name',
            'order'      => 'ASC',
        ] );

        if ( is_wp_error( $terms ) || empty( $terms ) ) {
            return [];
        }

        $options = [];
        foreach ( $terms as $term ) {
            $prefix               = ( $term->parent > 0 ) ? '— ' : '';
            $options[ $term->slug ] = $prefix . html_entity_decode( $term->name, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
        }

        return $options;
    }

    /**
     * Normalise la valeur du contrôle SELECT2 (array) ou TEXT legacy (string CSV).
     * Toujours retourner un array de slugs nettoyés.
     *
     * @param mixed $value
     * @return string[]
     */
    public static function normalize_value( $value ): array
    {
        if ( is_array( $value ) ) {
            return array_values( array_filter( array_map( 'sanitize_title', $value ) ) );
        }

        if ( is_string( $value ) && $value !== '' ) {
            return array_values( array_filter( array_map( 'sanitize_title', explode( ',', $value ) ) ) );
        }

        return [];
    }
}
