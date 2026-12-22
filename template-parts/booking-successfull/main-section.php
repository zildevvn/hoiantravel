<?php
$phone        = function_exists('get_field') ? (string) get_field('phone', 'option') : '';
$clean_digits = preg_replace('/\D/', '', $phone);
if ($clean_digits !== '' && strpos($clean_digits, '0') === 0) {
    $clean_digits = '84' . substr($clean_digits, 1);
}
$whatsapp_url = 'https://wa.me/' . ($clean_digits !== '' ? $clean_digits : '84901971515');
?>
<section class="ha-section main-section">
    <div class="container">
        <h2 class="h3">Request Was Submitted Successfully</h2>
        <p>Thank You For Sending Your Booking! This does not mean your booking is approved, but we simply have received
            it. Please wait for the email to confirm this booking. After submitting the booking form, you would receive
            our reply email as soon as possible. Should you not receive it, please check your Junk mail inbox.</p>
        <p class="mb-0">In case you have any questions or experience problems while booking, you can email directly to
            <a href="mailto:vmtravelhoian@gmail.com">vmtravelhoian@gmail.com</a> or chat with us at the chat box on the
            website, or <a href="<?php echo esc_url($whatsapp_url); ?>" target="_blank" rel="noopener noreferrer">WhatsApp us</a>.
        </p>

        <div class="main-section__actions">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="ha-button">
                <?php echo function_exists('ha_svg_icon') ? ha_svg_icon('home') : ''; ?>
                <span><?php esc_html_e('Back to Home', 'hoiantravel'); ?></span>
            </a>
            <a href="<?php echo esc_url($whatsapp_url); ?>" class="ha-button ha-cta-box__btn--whatsapp" target="_blank"
                rel="noopener noreferrer">
                <?php echo function_exists('ha_svg_icon') ? ha_svg_icon('whatsapp', 'stroke="#fff"') : ''; ?>
                <span><?php esc_html_e('Chat on WhatsApp', 'hoiantravel'); ?></span>
            </a>
        </div>
    </div>
</section>