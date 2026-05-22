<?php

class WCL_Frontend {

    public function __construct() {

        add_action('wp_enqueue_scripts', [$this, 'assets']);

        add_action(
            'woocommerce_single_product_summary',
            [$this, 'render'],
            11
        );

        if (get_option('wcl_show_loop', 'yes') === 'yes') {

            // Mostrar en vitrinas justo debajo del precio principal
            add_action(
                'woocommerce_after_shop_loop_item_title',
                [$this, 'render'],
                11
            );
        }

        add_shortcode('wcl_installments', [$this, 'shortcode']);
    }

    public function assets() {

        wp_enqueue_style(
            'wcl-style',
            WCL_URL . 'public/assets/style.css',
            [],
            WCL_VERSION
        );
    }

    public function render() {

        global $product;

        if (!$product) {
            return;
        }

        $price = (float) $product->get_price();

        if (!$price) {
            return;
        }

        $installments = WCL_Calculator::get_installments(
            $product->get_id(),
            $price
        );

        include WCL_PATH . 'public/templates/installments.php';
    }

    public function shortcode($atts) {

        ob_start();

        $this->render();

        return ob_get_clean();
    }
}
