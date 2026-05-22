<?php

class WCL_Calculator {

    public static function get_installments($product_id, $price) {

        $qty = get_post_meta($product_id, '_wcl_installments_qty', true);
        $interest = get_post_meta($product_id, '_wcl_installments_interest', true);

        if (!$qty) {
            $qty = get_option('wcl_installments_qty', 6);
        }

        if ($interest === '') {
            $interest = get_option('wcl_installments_interest', 0);
        }

        $categories = wp_get_post_terms($product_id, 'product_cat');

        if (!empty($categories)) {

            foreach ($categories as $cat) {

                $rule_qty = get_option('wcl_cat_' . $cat->term_id . '_qty');
                $rule_interest = get_option('wcl_cat_' . $cat->term_id . '_interest');

                if ($rule_qty) {
                    $qty = $rule_qty;
                }

                if ($rule_interest !== false && $rule_interest !== '') {
                    $interest = $rule_interest;
                }
            }
        }

        $final_price = $price;

        if ($interest > 0) {
            $final_price += ($price * ($interest / 100));
        }

        return [
            'qty' => $qty,
            'interest' => $interest,
            'installment_value' => $final_price / $qty
        ];
    }
}
