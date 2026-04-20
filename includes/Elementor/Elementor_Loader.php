<?php
declare(strict_types=1);

namespace NKDigital\CommerceDisplay\Elementor;

if ( ! defined( 'ABSPATH' ) ) { exit; }

use NKDigital\CommerceDisplay\WhiteLabel\Branding;

class Elementor_Loader {

    public function init(): void {
        if ( ! did_action( 'elementor/loaded' ) && ! defined( 'ELEMENTOR_VERSION' ) ) {
            add_action( 'elementor/loaded', [ $this, 'setup' ] );
            return;
        }
        $this->setup();
    }

    public function setup(): void {
        add_action( 'elementor/elements/categories_registered', [ $this, 'register_category' ] );
        add_action( 'elementor/widgets/register',               [ $this, 'register_widgets' ] );
    }

    public function register_category( \Elementor\Elements_Manager $manager ): void {
        $manager->add_category( 'nk-commerce-display', [
            'title' => esc_html( Branding::name() ),
            'icon'  => 'eicon-product-related',
        ] );
    }

    public function register_widgets( \Elementor\Widgets_Manager $manager ): void {
        require_once NKCD_PATH . 'includes/Elementor/Widgets/Products_Grid.php';
        $manager->register( new Widgets\Products_Grid() );
    }
}
