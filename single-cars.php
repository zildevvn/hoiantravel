<?php
/**
 * The template for displaying single cars
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 * @package hoiantravel
 */

get_header();
?>

<main id="primary" class="site-main single-car-page">
    <?php get_template_part('template-parts/single-car/hero-section'); ?>
    <?php get_template_part('template-parts/single-car/main-section'); ?>
    <div id="ha-car-options-container" data-post-id="<?php echo get_the_ID(); ?>"></div>
    <?php get_template_part('template-parts/single-car/related-cars'); ?>
</main>

<!-- Book Now Gravity Forms (ID 4) Modal -->
<div id="ha-car-booking-modal" class="ha-booking-modal" role="dialog" aria-modal="true"
    aria-labelledby="ha-car-booking-modal-title" aria-hidden="true" hidden>
    <div class="ha-booking-modal__backdrop" data-ha-modal-close></div>
    <div class="ha-booking-modal__dialog">
        <div class="ha-booking-modal__header">
            <h3 id="ha-car-booking-modal-title" class="ha-booking-modal__title">
                <?php esc_html_e('Book Car Now', 'hoiantravel'); ?>
            </h3>
            <button type="button" id="ha-car-booking-modal-close" class="ha-booking-modal__close"
                aria-label="<?php esc_attr_e('Close modal', 'hoiantravel'); ?>" data-ha-modal-close>&times;</button>
        </div>
        <div class="ha-booking-modal__body">
            <?php echo do_shortcode('[gravityform id="4" title="false" description="false" ajax="true"]'); ?>
        </div>
    </div>
</div>

<?php
get_footer();

