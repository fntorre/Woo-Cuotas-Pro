<?php

$badge = $installments['badge_text'] ?? get_option('wcl_badge_text', 'sin interés');
$financing_legend = $installments['financing_legend'] ?? get_option('wcl_financing_legend', '');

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

<?php if ($financing_legend): ?>
<div class="wcl-legend">
    <?php echo esc_html($financing_legend); ?>
</div>
<?php endif; ?>
</div>

</div>
