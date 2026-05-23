<?php

class WCL_Product_Meta {

    public function __construct() {

        add_action(
            'woocommerce_product_options_general_product_data',
            [$this, 'fields']
        );

        add_action(
            'woocommerce_process_product_meta',
            [$this, 'save']
        );
    }

    public function fields() {

        woocommerce_wp_text_input([
            'id' => '_wcl_installments_qty',
            'label' => 'Cuotas',
            'type' => 'number'
        ]);

        woocommerce_wp_text_input([
            'id' => '_wcl_installments_interest',
            'label' => 'Interés (%)',
            'type' => 'number'
        ]);

        woocommerce_wp_text_input([
            'id' => '_wcl_badge_text',
            'label' => 'Texto badge (ej: "sin interés")',
            'placeholder' => 'Dejar vacío para usar global',
            'description' => 'Dejar vacío para usar la configuración global'
        ]);

        woocommerce_wp_text_input([
            'id' => '_wcl_financing_legend',
            'label' => 'Leyenda financiación',
            'placeholder' => 'Dejar vacío para usar global',
            'description' => 'Dejar vacío para usar la configuración global'
        ]);
    }

    public function save($post_id) {

        update_post_meta(
            $post_id,
            '_wcl_installments_qty',
            sanitize_text_field($_POST['_wcl_installments_qty'] ?? '')
        );

        update_post_meta(
            $post_id,
            '_wcl_installments_interest',
            sanitize_text_field($_POST['_wcl_installments_interest'] ?? '')
        );

        update_post_meta(
            $post_id,
            '_wcl_badge_text',
            sanitize_text_field($_POST['_wcl_badge_text'] ?? '')
        );

        update_post_meta(
            $post_id,
            '_wcl_financing_legend',
            sanitize_text_field($_POST['_wcl_financing_legend'] ?? '')
        );
    }
}
