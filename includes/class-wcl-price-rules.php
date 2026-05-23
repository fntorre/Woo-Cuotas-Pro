<?php

class WCL_Price_Rules {

    const OPTION_KEY = 'wcl_price_rules';

    public function __construct() {

        add_action('wp_ajax_wcl_save_price_rule', [$this, 'ajax_save_rule']);
        add_action('wp_ajax_wcl_delete_price_rule', [$this, 'ajax_delete_rule']);
    }

    public static function get_rules() {

        $rules = get_option(self::OPTION_KEY, '[]');
        $decoded = json_decode($rules, true);
        
        return is_array($decoded) ? $decoded : [];
    }

    public static function save_rules($rules) {

        update_option(self::OPTION_KEY, json_encode($rules));
    }

    public static function add_rule($min_price, $qty, $interest = 0, $badge_text = '', $financing_legend = '') {

        $rules = self::get_rules();
        
        $rules[] = [
            'min_price' => (float) $min_price,
            'qty' => (int) $qty,
            'interest' => (float) $interest,
            'badge_text' => sanitize_text_field($badge_text),
            'financing_legend' => sanitize_text_field($financing_legend)
        ];

        // Ordenar por precio mínimo (descendente) para buscar más fácilmente
        usort($rules, function($a, $b) {
            return $b['min_price'] <=> $a['min_price'];
        });

        self::save_rules($rules);
    }

    public static function delete_rule($index) {

        $rules = self::get_rules();
        
        if (isset($rules[$index])) {
            unset($rules[$index]);
            $rules = array_values($rules); // Re-indexar
            self::save_rules($rules);
        }
    }

    public function ajax_save_rule() {

        check_ajax_referer('wcl_price_rules_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error('Permisos insuficientes');
        }

        $min_price = isset($_POST['min_price']) ? sanitize_text_field($_POST['min_price']) : 0;
        $qty = isset($_POST['qty']) ? sanitize_text_field($_POST['qty']) : 0;
        $interest = isset($_POST['interest']) ? sanitize_text_field($_POST['interest']) : 0;
        $badge_text = isset($_POST['badge_text']) ? sanitize_text_field($_POST['badge_text']) : '';
        $financing_legend = isset($_POST['financing_legend']) ? sanitize_text_field($_POST['financing_legend']) : '';

        if ($min_price < 0 || $qty <= 0) {
            wp_send_json_error('Valores inválidos');
        }

        self::add_rule($min_price, $qty, $interest, $badge_text, $financing_legend);

        wp_send_json_success([
            'rules' => self::get_rules(),
            'message' => 'Regla guardada correctamente'
        ]);
    }

    public function ajax_delete_rule() {

        check_ajax_referer('wcl_price_rules_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error('Permisos insuficientes');
        }

        $index = isset($_POST['index']) ? sanitize_text_field($_POST['index']) : null;

        if ($index === null) {
            wp_send_json_error('Índice no proporcionado');
        }

        self::delete_rule($index);

        wp_send_json_success([
            'rules' => self::get_rules(),
            'message' => 'Regla eliminada correctamente'
        ]);
    }
}
