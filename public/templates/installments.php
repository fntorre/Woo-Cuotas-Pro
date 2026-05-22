<?php

$badge = get_option('wcl_badge_text', 'sin interés');

$text = sprintf(
    'Hasta %dx de %s %s',
    $installments['qty'],
    wc_price($installments['installment_value']),
    $badge
);
?>

<div class="wcl-installments-box">

<!-- <div class="wcl-badge">
CUOTAS
</div> -->

<div class="wcl-installments-text">
<?php echo wp_kses_post($text); ?>
<?php
$legend = get_option('wcl_financing_legend', '');
?>

<?php if ($legend): ?>
<div class="wcl-legend">
    <?php echo esc_html($legend); ?>
</div>
<?php endif; ?>
</div>

</div>
