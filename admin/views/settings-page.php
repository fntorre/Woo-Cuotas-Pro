<div class="wrap">

<h1>WooCuotas PRO</h1>

<form method="post" action="options.php">

<?php settings_fields('wcl_settings_group'); ?>

<table class="form-table">

<tr>
<th>Cuotas globales</th>
<td>
<input type="number" name="wcl_installments_qty"
value="<?php echo esc_attr(get_option('wcl_installments_qty', 6)); ?>">
</td>
</tr>

<tr>
<th>Interés global</th>
<td>
<input type="number" step="0.01" name="wcl_installments_interest"
value="<?php echo esc_attr(get_option('wcl_installments_interest', 0)); ?>">
</td>
</tr>

<tr>
<th>Mostrar en vitrinas</th>
<td>
<select name="wcl_show_loop">
<option value="yes" <?php selected(get_option('wcl_show_loop'), 'yes'); ?>>Sí</option>
<option value="no" <?php selected(get_option('wcl_show_loop'), 'no'); ?>>No</option>
</select>
</td>
</tr>

<tr>
<th>Texto badge</th>
<td>
<input type="text" name="wcl_badge_text"
value="<?php echo esc_attr(get_option('wcl_badge_text', 'sin interés')); ?>">
</td>
</tr>

<tr>
<th>Leyenda financiación</th>
<td>
<input
    type="text"
    name="wcl_financing_legend"
    value="<?php echo esc_attr(get_option('wcl_financing_legend', '')); ?>"
    class="regular-text"
>
<p class="description">
Texto opcional debajo de las cuotas
</p>
</td>
</tr>

</table>

<?php submit_button(); ?>

</form>

<hr>

<h2>Reglas por Precio</h2>

<p>Define cuotas automáticas según el precio del producto. Ejemplo: 12 cuotas sin interés a partir de $500.000</p>

<table class="widefat">
    <thead>
        <tr>
            <th>Precio mínimo</th>
            <th>Cuotas</th>
            <th>Interés (%)</th>
            <th>Texto badge</th>
            <th>Leyenda financiación</th>
            <th>Acción</th>
        </tr>
    </thead>
    <tbody id="wcl-price-rules-list">
        <?php
        if (class_exists('WCL_Price_Rules')) {
            $rules = WCL_Price_Rules::get_rules();
            foreach ($rules as $index => $rule):
        ?>
        <tr class="wcl-rule-row" data-index="<?php echo $index; ?>">
            <td><?php echo wc_price($rule['min_price']); ?></td>
            <td><?php echo $rule['qty']; ?> cuotas</td>
            <td><?php echo $rule['interest']; ?>%</td>
            <td><?php echo esc_html($rule['badge_text'] ?? '(global)'); ?></td>
            <td><?php echo esc_html($rule['financing_legend'] ?? '(global)'); ?></td>
            <td>
                <button type="button" class="button button-small wcl-delete-rule" data-index="<?php echo $index; ?>">
                    Eliminar
                </button>
            </td>
        </tr>
        <?php
            endforeach;
        }
        ?>
    </tbody>
</table>

<br>

<fieldset class="wcl-add-rule">
    <legend>Agregar nueva regla</legend>
    <table>
        <tr>
            <th><label for="wcl_min_price">Precio mínimo</label></th>
            <td>
                <input type="number" id="wcl_min_price" name="wcl_min_price" placeholder="500000" min="0" step="1000">
            </td>
        </tr>
        <tr>
            <th><label for="wcl_rule_qty">Cuotas</label></th>
            <td>
                <input type="number" id="wcl_rule_qty" name="wcl_rule_qty" placeholder="12" min="1">
            </td>
        </tr>
        <tr>
            <th><label for="wcl_rule_interest">Interés (%)</label></th>
            <td>
                <input type="number" id="wcl_rule_interest" name="wcl_rule_interest" placeholder="0" min="0" step="0.01">
            </td>
        </tr>
        <tr>
            <th><label for="wcl_rule_badge_text">Texto badge</label></th>
            <td>
                <input type="text" id="wcl_rule_badge_text" name="wcl_rule_badge_text" placeholder="ej: sin interés (dejar vacío para usar global)">
            </td>
        </tr>
        <tr>
            <th><label for="wcl_rule_financing_legend">Leyenda financiación</label></th>
            <td>
                <input type="text" id="wcl_rule_financing_legend" name="wcl_rule_financing_legend" placeholder="dejar vacío para usar global">
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <button type="button" id="wcl-add-rule-btn" class="button button-primary">
                    Agregar regla
                </button>
            </td>
        </tr>
    </table>
</fieldset>

<hr>

<h2>Features PRO activas</h2>

<ul>
<li>Reglas por precio</li>
<li>Reglas por categoría</li>
<li>Override por producto</li>
<li>Shortcodes</li>
<li>Configuración vitrinas</li>
<li>Badges dinámicos</li>
</ul>

</div>

<script>
jQuery(function($) {
    const nonce = '<?php echo wp_create_nonce('wcl_price_rules_nonce'); ?>';

    $('#wcl-add-rule-btn').on('click', function(e) {
        e.preventDefault();

        const minPrice = $('#wcl_min_price').val();
        const qty = $('#wcl_rule_qty').val();
        const interest = $('#wcl_rule_interest').val() || 0;
        const badgeText = $('#wcl_rule_badge_text').val() || '';
        const financingLegend = $('#wcl_rule_financing_legend').val() || '';

        if (!minPrice || !qty) {
            alert('Por favor completa precio mínimo y cuotas');
            return;
        }

        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wcl_save_price_rule',
                nonce: nonce,
                min_price: minPrice,
                qty: qty,
                interest: interest,
                badge_text: badgeText,
                financing_legend: financingLegend
            },
            success: function(response) {
                if (response.success) {
                    location.reload();
                } else {
                    alert('Error: ' + response.data);
                }
            },
            error: function() {
                alert('Error al guardar la regla');
            }
        });
    });

    $(document).on('click', '.wcl-delete-rule', function(e) {
        e.preventDefault();

        if (!confirm('¿Estás seguro de que quieres eliminar esta regla?')) {
            return;
        }

        const index = $(this).data('index');
        const row = $(this).closest('.wcl-rule-row');

        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'wcl_delete_price_rule',
                nonce: nonce,
                index: index
            },
            success: function(response) {
                if (response.success) {
                    row.fadeOut(function() {
                        $(this).remove();
                    });
                } else {
                    alert('Error: ' + response.data);
                }
            },
            error: function() {
                alert('Error al eliminar la regla');
            }
        });
    });
});
</script>

<style>
.wcl-add-rule {
    background: #f9f9f9;
    border: 1px solid #ddd;
    padding: 20px;
    margin: 20px 0;
}

.wcl-add-rule legend {
    padding: 10px 0;
    font-weight: bold;
    font-size: 14px;
}

.wcl-add-rule table {
    width: 100%;
}

.wcl-add-rule th {
    text-align: left;
    padding: 10px 10px 10px 0;
    width: 200px;
}

.wcl-add-rule td {
    padding: 10px 0;
}

.wcl-add-rule input[type="number"] {
    width: 300px;
}
</style>

