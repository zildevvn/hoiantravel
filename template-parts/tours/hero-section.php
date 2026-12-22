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

if (function_exists('ha_register_booking_modal')) {
    ha_register_booking_modal('ha-tours-booking-modal', __('Book Tour Now', 'hoiantravel'), 3);
}

?>