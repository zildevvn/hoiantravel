<?php
function vm_table_of_content_shortcode()
{
    return '<div id="vm-table-of-content"></div>';
}
add_shortcode('vm_table_of_content', 'vm_table_of_content_shortcode');


/**
 * Reusable CTA Box Shortcode for consultation and quotes.
 *
 * Usage:
 * [ha_cta_box heading="Plan Your Hoi An Trip" items="Free itinerary advice|Transparent USD pricing|24/7 local support" wa_text="Chat on WhatsApp" btn_text="Get Free Quote" btn_url="/contact/"]
 *
 * @param array  $atts    Shortcode attributes.
 * @param string $content Optional enclosed content for list items.
 * @return string
 */
function ha_cta_box_shortcode($atts, $content = null)
{
    $atts = shortcode_atts(
        [
            'heading' => __('Need a Custom Quote or Local Advice?', 'hoiantravel'),
            'title' => '',
            'items' => '',
            'wa_text' => __('Chat on WhatsApp', 'hoiantravel'),
            'wa_phone' => '',
            'wa_message' => '',
            'btn_text' => __('Request Free Quote', 'hoiantravel'),
            'btn_url' => '',
            'btn_target' => '_self',
        ],
        $atts,
        'ha_cta_box'
    );

    $heading = trim((string) ($atts['title'] !== '' ? $atts['title'] : $atts['heading']));

    // Resolve list items from `items` attribute (pipe-separated) or enclosed content.
    $list_items = [];
    if (trim((string) $atts['items']) !== '') {
        $raw_items = explode('|', (string) $atts['items']);
        foreach ($raw_items as $item) {
            $clean = trim(wp_strip_all_tags($item));
            if ($clean !== '') {
                $list_items[] = $clean;
            }
        }
    } elseif (!empty($content)) {
        $content_str = do_shortcode((string) $content);
        if (preg_match_all('/<li[^>]*>(.*?)<\/li>/is', $content_str, $matches) && !empty($matches[1])) {
            foreach ($matches[1] as $li_html) {
                $clean = trim(wp_strip_all_tags($li_html));
                if ($clean !== '') {
                    $list_items[] = $clean;
                }
            }
        } else {
            $lines = preg_split('/\r\n|\r|\n/', wp_strip_all_tags($content_str));
            if (is_array($lines)) {
                foreach ($lines as $line) {
                    $clean = trim(ltrim($line, "-*• \t"));
                    if ($clean !== '') {
                        $list_items[] = $clean;
                    }
                }
            }
        }
    }

    // Build WhatsApp URL from wa_phone attr or ACF Theme Option `phone`.
    $raw_phone = trim((string) $atts['wa_phone']);
    if ($raw_phone === '' && function_exists('get_field')) {
        $raw_phone = (string) get_field('phone', 'option');
    }
    $clean_digits = preg_replace('/\D/', '', $raw_phone);
    if ($clean_digits !== '' && strpos($clean_digits, '0') === 0) {
        $clean_digits = '84' . substr($clean_digits, 1);
    }
    $whatsapp_url = 'https://wa.me/' . ($clean_digits !== '' ? $clean_digits : '84901971515');
    if (trim((string) $atts['wa_message']) !== '') {
        $whatsapp_url = add_query_arg('text', rawurlencode(trim((string) $atts['wa_message'])), $whatsapp_url);
    }

    $btn_text = trim((string) $atts['btn_text']);
    $btn_url = trim((string) $atts['btn_url']);
    $btn_target = in_array($atts['btn_target'], ['_self', '_blank'], true) ? $atts['btn_target'] : '_self';
    $show_btn2 = ($btn_url !== 'none' && $btn_text !== '' && ($btn_url !== '' || ($btn_url = home_url('/contact/'))));

    ob_start();
    ?>
    <aside class="ha-cta-box" aria-label="<?php echo esc_attr($heading); ?>">
        <div class="ha-cta-box__content">
            <?php if ($heading !== ''): ?>
                <h4 class="ha-cta-box__heading h3"><?php echo esc_html($heading); ?></h4>
            <?php endif; ?>

            <?php if (!empty($list_items)): ?>
                <ul class="ha-cta-box__list">
                    <?php foreach ($list_items as $item_text): ?>
                        <li class="ha-cta-box__item">
                            <span class="ha-cta-box__check" aria-hidden="true">
                                <?php echo function_exists('ha_svg_icon') ? ha_svg_icon('check') : '&#10003;'; ?>
                            </span>
                            <span><?php echo esc_html($item_text); ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <div class="ha-cta-box__actions">
            <a href="<?php echo esc_url($whatsapp_url); ?>" class="ha-button ha-cta-box__btn--whatsapp" target="_blank"
                rel="noopener noreferrer">
                <?php echo function_exists('ha_svg_icon') ? ha_svg_icon('whatsapp', 'stroke="#fff"') : ''; ?>
                <?php echo esc_html($atts['wa_text']); ?>
            </a>

            <?php if ($show_btn2): ?>
                <a href="<?php echo esc_url($btn_url); ?>" class="ha-button ha-cta-box__btn--primary"
                    target="<?php echo esc_attr($btn_target); ?>" <?php echo $btn_target === '_blank' ? 'rel="noopener noreferrer"' : ''; ?>>
                    <?php echo esc_html($btn_text); ?>
                    <?php echo function_exists('ha_svg_icon') ? ha_svg_icon('arrow-right') : ''; ?>
                </a>
            <?php endif; ?>
        </div>
    </aside>
    <?php
    return trim((string) ob_get_clean());
}
add_shortcode('ha_cta_box', 'ha_cta_box_shortcode');


function ha_recommended_shortcode()
{
    $heading = get_field('heading_recommended_ss');
    $desc = get_field('desc_recommended_ss');
    $img = get_field('img_recommended_ss');
    $post_type = get_field('post_type_recommended_ss');
    $posts_per_page = get_field('posts_per_page_secommended_ss');
    $cate_post = get_field('categories_recommended_ss');
    $cate_tour = get_field('cate_tour_recommended_ss');
    $locations_tour = get_field('locations_tour_recommended_ss');
    $cate_car = get_field('cate_car_recommended_ss');
    $post_custom = get_field('custom_posts_recommended_ss');
    $cars_custom = get_field('custom_cars_recommended_ss');
    $tours_custom = get_field('custom_tours_recommended_ss');

    $img_url = is_array($img) ? (string) ($img['url'] ?? '') : (string) $img;
    $img_alt = is_array($img) && !empty($img['alt']) ? (string) $img['alt'] : (string) ($heading ?: 'Recommended Tour');
    $has_img = trim($img_url) !== '';

    // Normalize post type ('posts' from ACF -> 'post' in WP_Query).
    $raw_pt = is_string($post_type) ? trim(strtolower($post_type)) : '';
    if ($raw_pt === 'posts') {
        $raw_pt = 'post';
    }
    $allowed_pts = ['post', 'tours', 'cars'];
    $wp_post_type = in_array($raw_pt, $allowed_pts, true) ? $raw_pt : '';

    $recommended_items = [];
    if ($wp_post_type !== '') {
        $custom_raw = [];
        if ($wp_post_type === 'post') {
            $custom_raw = $post_custom;
        } elseif ($wp_post_type === 'cars') {
            $custom_raw = $cars_custom;
        } elseif ($wp_post_type === 'tours') {
            $custom_raw = $tours_custom;
        }

        $custom_ids = [];
        if (!empty($custom_raw) && is_array($custom_raw)) {
            $custom_ids = array_values(array_unique(array_filter(array_map(static function ($item) {
                return is_object($item) && isset($item->ID) ? (int) $item->ID : (int) $item;
            }, $custom_raw))));
        }

        $query_args = [
            'post_type'           => $wp_post_type,
            'post_status'         => 'publish',
            'ignore_sticky_posts' => true,
            'no_found_rows'       => true,
        ];

        if (!empty($custom_ids)) {
            $query_args['post__in']       = $custom_ids;
            $query_args['orderby']        = 'post__in';
            $query_args['posts_per_page'] = count($custom_ids);
        } else {
            $limit = is_numeric($posts_per_page) ? (int) $posts_per_page : 1;
            if ($limit === 0) {
                $limit = 1;
            }
            $query_args['posts_per_page'] = $limit;

            $tax_query = [];
            if ($wp_post_type === 'post' && !empty($cate_post)) {
                $tax_query[] = [
                    'taxonomy' => 'category',
                    'field'    => 'term_id',
                    'terms'    => array_filter(array_map('intval', (array) $cate_post)),
                ];
            } elseif ($wp_post_type === 'tours') {
                if (!empty($cate_tour)) {
                    $tax_query[] = [
                        'taxonomy' => 'tour_cats',
                        'field'    => 'term_id',
                        'terms'    => array_filter(array_map('intval', (array) $cate_tour)),
                    ];
                }
                if (!empty($locations_tour)) {
                    $tax_query[] = [
                        'taxonomy' => 'tour_locations',
                        'field'    => 'term_id',
                        'terms'    => array_filter(array_map('intval', (array) $locations_tour)),
                    ];
                }
            } elseif ($wp_post_type === 'cars' && !empty($cate_car)) {
                $tax_query[] = [
                    'taxonomy' => 'car_category',
                    'field'    => 'term_id',
                    'terms'    => array_filter(array_map('intval', (array) $cate_car)),
                ];
            }

            if (!empty($tax_query)) {
                if (count($tax_query) > 1) {
                    $tax_query['relation'] = 'AND';
                }
                $query_args['tax_query'] = $tax_query;
            }
        }

        $rec_query = new WP_Query($query_args);
        if ($rec_query->have_posts()) {
            $currency = function_exists('ha_get_currency') ? ha_get_currency() : (function_exists('get_field') ? get_field('currency', 'option') : 'USD');

            $resolve_tax_labels = static function ($pid, $taxonomy, $selected_ids) {
                $terms = get_the_terms($pid, $taxonomy);
                if (empty($terms) || is_wp_error($terms)) {
                    return [];
                }
                $selected_ids = array_filter(array_map('intval', (array) $selected_ids));
                if (!empty($selected_ids)) {
                    $matched = [];
                    foreach ($terms as $t) {
                        if (in_array((int) $t->term_id, $selected_ids, true)) {
                            $matched[] = $t->name;
                        }
                    }
                    if (!empty($matched)) {
                        return $matched;
                    }
                }
                return [$terms[0]->name];
            };

            while ($rec_query->have_posts()) {
                $rec_query->the_post();
                $pid = get_the_ID();
                $meta_parts = [];

                if ($wp_post_type === 'tours') {
                    $meta_parts = array_merge(
                        $meta_parts,
                        $resolve_tax_labels($pid, 'tour_cats', $cate_tour),
                        $resolve_tax_labels($pid, 'tour_locations', $locations_tour)
                    );
                    $time_val = function_exists('get_field') ? trim((string) get_field('time_tour', $pid)) : '';
                    if ($time_val !== '') {
                        $meta_parts[] = $time_val;
                    }
                    $price_val = function_exists('get_field') ? get_field('price_tour', $pid) : '';
                    if (!empty($price_val) && function_exists('ha_format_price')) {
                        $meta_parts[] = __('From', 'hoiantravel') . ' ' . ha_format_price($price_val, $currency);
                    }
                } elseif ($wp_post_type === 'cars') {
                    $meta_parts = array_merge(
                        $meta_parts,
                        $resolve_tax_labels($pid, 'car_category', $cate_car)
                    );
                    $time_val = function_exists('get_field') ? trim((string) get_field('time_car', $pid)) : '';
                    if ($time_val !== '') {
                        $meta_parts[] = $time_val;
                    }
                    $price_val = function_exists('get_field') ? get_field('price_car', $pid) : '';
                    if (!empty($price_val) && function_exists('ha_format_price')) {
                        $meta_parts[] = __('From', 'hoiantravel') . ' ' . ha_format_price($price_val, $currency);
                    }
                } else {
                    $meta_parts = array_merge(
                        $meta_parts,
                        $resolve_tax_labels($pid, 'category', $cate_post)
                    );
                }

                $meta_parts = array_values(array_unique(array_filter($meta_parts)));

                if (empty($meta_parts)) {
                    $excerpt = wp_trim_words(wp_strip_all_tags((string) get_the_excerpt($pid)), 14, '...');
                    if ($excerpt !== '') {
                        $meta_parts[] = $excerpt;
                    }
                }

                $recommended_items[] = [
                    'title' => get_the_title($pid),
                    'url' => get_permalink($pid),
                    'meta' => implode(' • ', $meta_parts),
                ];
            }
            wp_reset_postdata();
        }
    }

    ob_start();
    ?>
    <aside class="ha-recommended-ss<?php echo $has_img ? '' : ' ha-recommended-ss--no-media'; ?>"
        aria-label="<?php echo esc_attr($heading ?: 'Recommended Tour'); ?>">
        <?php if ($has_img): ?>
            <div class="ha-recommended-ss__media">
                <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($img_alt); ?>" loading="lazy" />
                <span class="ha-recommended-ss__top-badge">
                    <span aria-hidden="true">
                        <?php echo function_exists('ha_svg_icon') ? ha_svg_icon('award') : ''; ?>
                    </span>
                    <span>Top Rated</span>
                </span>
            </div>
        <?php endif; ?>

        <div class="ha-recommended-ss__body">
            <div class="ha-recommended-ss__meta">
                <span class="ha-recommended-ss__tag">RECOMMENDED TOUR</span>
                <span class="ha-recommended-ss__rating">
                    <span aria-hidden="true">
                        <?php echo function_exists('ha_svg_icon') ? ha_svg_icon('star') : ''; ?>
                    </span>
                    <span>4.9/5 (over 2,700 TripAdvisor Reviews)</span>
                </span>
            </div>

            <?php if (!empty($heading)): ?>
                <h3 class="ha-recommended-ss__title">
                    <?php echo esc_html($heading); ?>
                </h3>
            <?php endif; ?>

            <?php if (!empty($desc)): ?>
                <p class="ha-recommended-ss__desc">
                    <?php echo nl2br(esc_html($desc)); ?>
                </p>
            <?php endif; ?>

            <?php if (!empty($recommended_items)): ?>
                <div class="ha-recommended-ss__cards">
                    <?php foreach ($recommended_items as $rec_item): ?>
                        <a href="<?php echo esc_url($rec_item['url']); ?>" class="ha-recommended-ss__card-link">
                            <div class="ha-recommended-ss__card-info">
                                <strong class="ha-recommended-ss__card-title">
                                    <?php echo esc_html($rec_item['title']); ?>
                                </strong>
                                <?php if (!empty($rec_item['meta'])): ?>
                                    <span class="ha-recommended-ss__card-meta">
                                        <?php echo esc_html($rec_item['meta']); ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <span class="ha-recommended-ss__card-arrow" aria-hidden="true">
                                <?php echo function_exists('ha_svg_icon') ? ha_svg_icon('arrow-right') : '&rarr;'; ?>
                            </span>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="ha-recommended-ss__actions">
                <button type="button" class="ha-button ha-recommended-ss__btn ha-recommended-ss__btn--primary"
                    data-ha-modal-open="ha-recommended-booking-modal">
                    <span class="ha-recommended-ss__btn-icon" aria-hidden="true">
                        <?php echo function_exists('ha_svg_icon') ? ha_svg_icon('calendar') : ''; ?>
                    </span>
                    <span><?php esc_html_e('Book Now', 'hoiantravel'); ?></span>
                </button>

                <a href="https://wa.me/84901971515" class="ha-button ha-cta-box__btn--whatsapp ha-recommended-ss__btn"
                    target="_blank" rel="noopener noreferrer">
                    <span class="ha-recommended-ss__btn-icon" aria-hidden="true">
                        <?php echo function_exists('ha_svg_icon') ? ha_svg_icon('whatsapp', 'stroke="#fff"') : ''; ?>
                    </span>
                    <span>Chat on WhatsApp</span>
                </a>
            </div>
        </div>
    </aside>
    <?php
    if (function_exists('ha_register_booking_modal')) {
        ha_register_booking_modal('ha-recommended-booking-modal', __('Book Now', 'hoiantravel'), 1);
    }
    return trim((string) ob_get_clean());
}
add_shortcode('ha_recommended', 'ha_recommended_shortcode');