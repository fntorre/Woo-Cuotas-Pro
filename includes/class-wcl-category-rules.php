<?php

class WCL_Category_Rules {

    public function __construct() {

        add_action('product_cat_add_form_fields', [$this, 'fields']);
        add_action('product_cat_edit_form_fields', [$this, 'edit_fields']);
        add_action('created_product_cat', [$this, 'save']);
        add_action('edited_product_cat', [$this, 'save']);
    }

    public function fields() {
        ?>
        <div class="form-field">
            <label>Cuotas</label>
            <input type="number" name="wcl_cat_qty">
        </div>

        <div class="form-field">
            <label>Interés</label>
            <input type="number" name="wcl_cat_interest">
        </div>
        <?php
    }

    public function edit_fields($term) {

        $qty = get_option('wcl_cat_' . $term->term_id . '_qty');
        $interest = get_option('wcl_cat_' . $term->term_id . '_interest');

        ?>
        <tr class="form-field">
            <th>Cuotas</th>
            <td>
                <input type="number" name="wcl_cat_qty" value="<?php echo esc_attr($qty); ?>">
            </td>
        </tr>

        <tr class="form-field">
            <th>Interés</th>
            <td>
                <input type="number" name="wcl_cat_interest" value="<?php echo esc_attr($interest); ?>">
            </td>
        </tr>
        <?php
    }

    public function save($term_id) {

        update_option(
            'wcl_cat_' . $term_id . '_qty',
            sanitize_text_field($_POST['wcl_cat_qty'] ?? '')
        );

        update_option(
            'wcl_cat_' . $term_id . '_interest',
            sanitize_text_field($_POST['wcl_cat_interest'] ?? '')
        );
    }
}
