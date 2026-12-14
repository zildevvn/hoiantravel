<?php
/**
 * Global Floating WhatsApp Button (Bottom Left)
 *
 * @package hoiantravel
 */

$phone        = function_exists('get_field') ? get_field('phone', 'option') : '';
$clean_digits = preg_replace('/\D/', '', (string) $phone);
if ('' !== $clean_digits && 0 === strpos($clean_digits, '0')) {
    $clean_digits = '84' . substr($clean_digits, 1);
}
$whatsapp_url = 'https://wa.me/' . ($clean_digits ? $clean_digits : '84901971515');
?>
<a href="<?php echo esc_url($whatsapp_url); ?>"
   id="ha-whatsapp-float"
   class="ha-whatsapp-float"
   target="_blank"
   rel="noopener noreferrer"
   aria-label="<?php esc_attr_e('Chat on WhatsApp', 'hoiantravel'); ?>"
   title="<?php esc_attr_e('Chat on WhatsApp', 'hoiantravel'); ?>">
    <span class="ha-whatsapp-float__icon" aria-hidden="true">
        <?= ha_svg_icon('whatsapp'); ?>
    </span>
    <span class="ha-whatsapp-float__tooltip" aria-hidden="true">
        <?php esc_html_e('WhatsApp', 'hoiantravel'); ?>
    </span>
</a>
