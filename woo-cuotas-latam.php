<?php
/**
 * Plugin Name: Woo Cuotas LATAM PRO
 * Description: Cuotas y financiación avanzada para WooCommerce LATAM.
 * Version: 2.0.0
 * Author: Nico
 * Text Domain: woo-cuotas-latam
 */

if (!defined('ABSPATH')) {
    exit;
}

define('WCL_VERSION', '2.1.0');
define('WCL_PATH', plugin_dir_path(__FILE__));
define('WCL_URL', plugin_dir_url(__FILE__));

require_once WCL_PATH . 'includes/class-wcl-loader.php';

function wcl_init_plugin() {
    $plugin = new WCL_Loader();
    $plugin->init();
}

add_action('plugins_loaded', 'wcl_init_plugin');
