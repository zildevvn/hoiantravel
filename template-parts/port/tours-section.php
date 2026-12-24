<?php
/**
 * Port Template - Port Tours Section (taxonomy: tour_cats = port-tours)
 *
 * Displayed between about-section and destination-section.
 *
 * @package hoiantravel
 */

$heading = function_exists('get_field') ? get_field('hd_tours_port_tpl') : '';
$sub_hd  = function_exists('get_field') ? get_field('sub_hd_tours_port_tpl') : '';

$display_heading = !empty($heading) ? $heading : __('Port Tours & Shore Excursions', 'hoiantravel');
$display_sub_hd  = !empty($sub_hd) ? $sub_hd : __('Handpicked private & small-group shore excursions departing directly from Central Vietnam ports with guaranteed on-time ship return.', 'hoiantravel');

$tours_query = new WP_Query([
    'post_type'           => 'tours',
    'post_status'         => 'publish',
    'posts_per_page'      => 6,
    'ignore_sticky_posts' => true,
    'no_found_rows'       => true,
    'tax_query'           => [
        [
            'taxonomy' => 'tour_cats',
            'field'    => 'slug',
            'terms'    => 'port-tours',
        ],
    ],
]);

$term_link = get_term_link('port-tours', 'tour_cats');
$view_all_url = (!is_wp_error($term_link) && is_string($term_link)) ? $term_link : home_url('/hoi-an-tours/');

if ($tours_query->have_posts()):
    ?>
    <section id="port-tours-section" class="ha-section port-tours-section"
        aria-label="<?php esc_attr_e('Port Tours & Shore Excursions', 'hoiantravel'); ?>">
        <div class="container">
            <div class="port-tours-section__header text-center mx-auto">
                <div class="port-tours-section__badge-wrap">
                    <span class="ha-badge">
                        <span class="ha-badge__icon" aria-hidden="true">
                            <?= ha_svg_icon('feature-compass'); ?>
                        </span>
                        <span><?php esc_html_e('Shore Excursions', 'hoiantravel'); ?></span>
                    </span>
                </div>

                <h2 class="port-tours-section__title ha-heading">
                    <?= esc_html($display_heading); ?>
                </h2>

                <div class="port-tours-section__divider" aria-hidden="true"></div>

                <?php if (!empty($display_sub_hd)): ?>
                    <p class="port-tours-section__subtitle">
                        <?= esc_html($display_sub_hd); ?>
                    </p>
                <?php endif; ?>
            </div>

            <div class="port-tours-section__grid">
                <?php
                while ($tours_query->have_posts()):
                    $tours_query->the_post();
                    ?>
                    <div class="port-tours-section__col">
                        <?php ha_item_tour(); ?>
                    </div>
                <?php
                endwhile;
                wp_reset_postdata();
                ?>
            </div>

            <div class="port-tours-section__action">
                <a href="<?= esc_url($view_all_url); ?>" class="ha-button">
                    <span><?php esc_html_e('View All Port Tours', 'hoiantravel'); ?></span>
                    <?= ha_svg_icon('arrow_next'); ?>
                </a>
            </div>
        </div>
    </section>
<?php endif; ?>
<?php wp_reset_postdata(); ?>
