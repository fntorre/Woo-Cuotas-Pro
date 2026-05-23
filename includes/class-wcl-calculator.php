<?php

class WCL_Calculator {

    public static function get_installments($product_id, $price) {

        $qty = get_post_meta($product_id, '_wcl_installments_qty', true);
        $interest = get_post_meta($product_id, '_wcl_installments_interest', true);
        $badge_text = get_post_meta($product_id, '_wcl_badge_text', true);
        $financing_legend = get_post_meta($product_id, '_wcl_financing_legend', true);

        // 1. Buscar regla de precio que aplique
        $price_rule_qty = null;
        $price_rule_interest = null;
        $price_rule_badge_text = null;
        $price_rule_financing_legend = null;
        
        if (class_exists('WCL_Price_Rules')) {
            $price_rules = WCL_Price_Rules::get_rules();
            
            foreach ($price_rules as $rule) {
                if ($price >= $rule['min_price']) {
                    $price_rule_qty = $rule['qty'];
                    $price_rule_interest = $rule['interest'];
                    $price_rule_badge_text = $rule['badge_text'] ?? '';
                    $price_rule_financing_legend = $rule['financing_legend'] ?? '';
                    break; // Las reglas están ordenadas descendentes por precio
                }
            }
        }

        // 2. Si no hay override del producto, aplicar regla de precio
        if (!$qty && $price_rule_qty !== null) {
            $qty = $price_rule_qty;
        }

        if ($interest === '' && $price_rule_interest !== null) {
            $interest = $price_rule_interest;
        }

        if (!$badge_text && $price_rule_badge_text) {
            $badge_text = $price_rule_badge_text;
        }

        if (!$financing_legend && $price_rule_financing_legend) {
            $financing_legend = $price_rule_financing_legend;
        }

        // 3. Si no hay regla de precio, usar default global
        if (!$qty) {
            $qty = get_option('wcl_installments_qty', 6);
        }

        if ($interest === '') {
            $interest = get_option('wcl_installments_interest', 0);
        }

        // 4. Reglas por categoría (override de todo lo anterior si existen)
        $categories = wp_get_post_terms($product_id, 'product_cat');

        if (!empty($categories)) {

            foreach ($categories as $cat) {

                $rule_qty = get_option('wcl_cat_' . $cat->term_id . '_qty');
                $rule_interest = get_option('wcl_cat_' . $cat->term_id . '_interest');
                $rule_badge_text = get_option('wcl_cat_' . $cat->term_id . '_badge_text');
                $rule_financing_legend = get_option('wcl_cat_' . $cat->term_id . '_financing_legend');

                if ($rule_qty) {
                    $qty = $rule_qty;
                }

                if ($rule_interest !== false && $rule_interest !== '') {
                    $interest = $rule_interest;
                }

                if ($rule_badge_text) {
                    $badge_text = $rule_badge_text;
                }

                if ($rule_financing_legend) {
                    $financing_legend = $rule_financing_legend;
                }
            }
        }

        // 5. Fallback a configuración global si no hay valor específico
        if (!$badge_text) {
            $badge_text = get_option('wcl_badge_text', 'sin interés');
        }

        if (!$financing_legend) {
            $financing_legend = get_option('wcl_financing_legend', '');
        }

        $final_price = $price;

        if ($interest > 0) {
            $final_price += ($price * ($interest / 100));
        }

        return [
            'qty' => $qty,
            'interest' => $interest,
            'installment_value' => $final_price / $qty,
            'badge_text' => $badge_text,
            'financing_legend' => $financing_legend
        ];
    }
}
