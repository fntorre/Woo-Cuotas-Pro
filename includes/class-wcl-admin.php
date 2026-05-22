<?php

class WCL_Admin {

    public function __construct() {

        add_action('admin_menu', [$this, 'menu']);
        add_action('admin_init', [$this, 'settings']);
    }

    public function menu() {

        add_submenu_page(
            'woocommerce',
            'Woo Cuotas LATAM PRO',
            'Cuotas LATAM PRO',
            'manage_options',
            'woo-cuotas-latam',
            [$this, 'page']
        );
    }

    public function settings() {

        register_setting('wcl_settings_group', 'wcl_installments_qty');
        register_setting('wcl_settings_group', 'wcl_installments_interest');
        register_setting('wcl_settings_group', 'wcl_show_loop');
        register_setting('wcl_settings_group', 'wcl_badge_text');
        register_setting( 'wcl_settings_group', 'wcl_financing_legend');
    }

    public function page() {

        include WCL_PATH . 'admin/views/settings-page.php';
    }
}
