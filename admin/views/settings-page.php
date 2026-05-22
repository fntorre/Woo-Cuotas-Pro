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

<h2>Features PRO activas</h2>

<ul>
<li>Reglas por categoría</li>
<li>Override por producto</li>
<li>Shortcodes</li>
<li>Configuración vitrinas</li>
<li>Badges dinámicos</li>
</ul>

</div>
