<?php
$title = get_the_title();
$image = get_the_post_thumbnail_url();
$image_id = get_post_thumbnail_id();
$desc = get_the_content() ?? '';
$alt = get_post_meta($image_id, '_wp_attachment_image_alt', true);
$cta = [
    'text' => __('Book Now', 'hoiantravel'),
    'modal_id' => 'ha-tours-booking-modal',
];
ha_hero_section_shared($title, $image, $desc, $alt, $cta);
?>

<div id="ha-tours-booking-modal" class="ha-booking-modal" role="dialog" aria-modal="true"
    aria-labelledby="ha-tours-booking-modal-title" aria-hidden="true" hidden>
    <div class="ha-booking-modal__backdrop" data-ha-modal-close></div>
    <div class="ha-booking-modal__dialog">
        <div class="ha-booking-modal__header">
            <h3 id="ha-tours-booking-modal-title" class="ha-booking-modal__title">
                <?php esc_html_e('Book Tour Now', 'hoiantravel'); ?>
            </h3>
            <button type="button" id="ha-tours-booking-modal-close" class="ha-booking-modal__close"
                aria-label="<?php esc_attr_e('Close modal', 'hoiantravel'); ?>" data-ha-modal-close>&times;</button>
        </div>
        <div class="ha-booking-modal__body">
            <?php echo do_shortcode('[gravityform id="3" title="false" description="false" ajax="true"]'); ?>
        </div>
    </div>
</div>