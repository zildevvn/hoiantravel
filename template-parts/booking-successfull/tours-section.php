<?php
/**
 * Booking Successfull - Recommended Tours Carousel Section
 *
 * Displayed below main-section after a customer submits a booking/contact form.
 * Reuses .tour-swiper + tourSwiper() JS and ha_item_tour() card template.
 *
 * @package hoiantravel
 */

$exclude_tour_id = isset($_GET['tour_id']) ? absint($_GET['tour_id']) : 0;

$args = [
    'post_type' => 'tours',
    'post_status' => 'publish',
    'posts_per_page' => 6,
    'ignore_sticky_posts' => true,
    'no_found_rows' => true,
];

if ($exclude_tour_id > 0) {
    $args['post__not_in'] = [$exclude_tour_id];
}

$tours_query = new WP_Query($args);
$total_tours = (int) $tours_query->post_count;

if ($tours_query->have_posts()):
    ?>
    <section class="ha-section booking-successfull-tours" id="booking-successfull-tours"
        aria-label="<?php esc_attr_e('Explore More Experiences in Hoi An', 'hoiantravel'); ?>">
        <div class="container">
            <div class="booking-successfull-tours__header">
                <div class="booking-successfull-tours__header-content">
                    <h2 class="ha-heading booking-successfull-tours__title mb-0">
                        <?php esc_html_e('Explore More Experiences in Hoi An', 'hoiantravel'); ?>
                    </h2>

                    <p class="booking-successfull-tours__subtitle">
                        <?php esc_html_e('While our concierge prepares your confirmation, discover other handpicked local tours & activities.', 'hoiantravel'); ?>
                    </p>
                </div>

                <?php if ($total_tours > 1): ?>
                    <div class="booking-successfull-tours__nav">
                        <span class="booking-successfull-tours__nav-counter tour-swiper-counter">
                            <?php echo esc_html(sprintf('01 / %02d', $total_tours)); ?>
                        </span>
                        <div class="booking-successfull-tours__nav-buttons">
                            <button class="swiper-prev tour-swiper-prev" type="button"
                                aria-label="<?php esc_attr_e('Previous tours', 'hoiantravel'); ?>">
                                <?php echo ha_svg_icon('arrow_prev'); ?>
                            </button>
                            <button class="swiper-next tour-swiper-next" type="button"
                                aria-label="<?php esc_attr_e('Next tours', 'hoiantravel'); ?>">
                                <?php echo ha_svg_icon('arrow_next'); ?>
                            </button>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <div class="swiper tour-swiper overflow-visible">
                <div class="swiper-wrapper">
                    <?php
                    while ($tours_query->have_posts()):
                        $tours_query->the_post();
                        ?>
                        <div class="swiper-slide">
                            <?php ha_item_tour(); ?>
                        </div>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                    ?>
                </div>
            </div>

            <div class="booking-successfull-tours__action">
                <a class="ha-button" href="<?php echo esc_url(home_url('/hoi-an-tours/')); ?>">
                    <?php esc_html_e('View All Tours', 'hoiantravel'); ?>
                    <?php echo ha_svg_icon('arrow_next'); ?>
                </a>
            </div>
        </div>
    </section>
<?php endif; ?>
<?php wp_reset_postdata(); ?>