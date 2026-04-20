<?php
declare(strict_types=1);

namespace NKDigital\CommerceDisplay\Helpers;

if ( ! defined( 'ABSPATH' ) ) { exit; }

class Product_Query {

    public static function get( array $args ): array {
        $source   = $args['source']   ?? 'all';
        $number   = absint( $args['number'] ?? 12 );
        $orderby  = sanitize_key( $args['orderby'] ?? 'date' );
        $order    = in_array( strtoupper( $args['order'] ?? 'DESC' ), [ 'ASC', 'DESC' ] ) ? strtoupper( $args['order'] ) : 'DESC';

        $query_args = [
            'post_type'      => 'product',
            'post_status'    => 'publish',
            'posts_per_page' => $number,
            'orderby'        => self::map_orderby( $orderby ),
            'order'          => $order,
            'fields'         => 'ids',
        ];

        switch ( $source ) {
            case 'category':
                $cats = array_filter( array_map( 'sanitize_title', explode( ',', $args['cat'] ?? '' ) ) );
                if ( $cats ) {
                    $query_args['tax_query'] = [ [
                        'taxonomy' => 'product_cat',
                        'field'    => 'slug',
                        'terms'    => $cats,
                    ] ];
                }
                break;

            case 'tag':
                $tags = array_filter( array_map( 'sanitize_title', explode( ',', $args['tag'] ?? '' ) ) );
                if ( $tags ) {
                    $query_args['tax_query'] = [ [
                        'taxonomy' => 'product_tag',
                        'field'    => 'slug',
                        'terms'    => $tags,
                    ] ];
                }
                break;

            case 'ids':
                $ids = array_filter( array_map( 'absint', explode( ',', $args['ids'] ?? '' ) ) );
                if ( $ids ) {
                    $query_args['post__in'] = $ids;
                    $query_args['orderby']  = 'post__in';
                }
                break;

            case 'featured':
                $query_args['tax_query'] = [ [
                    'taxonomy' => 'product_visibility',
                    'field'    => 'name',
                    'terms'    => 'featured',
                ] ];
                break;

            case 'sale':
                $query_args['post__in'] = array_merge( [ 0 ], wc_get_product_ids_on_sale() );
                break;

            case 'recent':
                $query_args['orderby'] = 'date';
                $query_args['order']   = 'DESC';
                break;
        }

        $query    = new \WP_Query( $query_args );
        $products = [];

        foreach ( $query->posts as $id ) {
            $product = wc_get_product( $id );
            if ( $product instanceof \WC_Product ) {
                $products[] = $product;
            }
        }

        wp_reset_postdata();
        return $products;
    }

    private static function map_orderby( string $key ): string {
        $map = [
            'date'       => 'date',
            'title'      => 'title',
            'price'      => 'meta_value_num',
            'popularity' => 'meta_value_num',
            'rating'     => 'meta_value_num',
            'random'     => 'rand',
            'menu_order' => 'menu_order',
        ];
        return $map[ $key ] ?? 'date';
    }
}
