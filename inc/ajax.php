<?php
/**
 * AJAX Handlers for Hoi An Travel Theme
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('wp_ajax_ha_ajax_filter_tours', 'ha_ajax_filter_tours_handler');
add_action('wp_ajax_nopriv_ha_ajax_filter_tours', 'ha_ajax_filter_tours_handler');

function ha_ajax_filter_tours_handler()
{
    check_ajax_referer('ha_filter_tours', 'nonce');

    $s = isset($_POST['s']) ? sanitize_text_field(wp_unslash($_POST['s'])) : '';
    $tour_cat = isset($_POST['tour_cat']) ? sanitize_text_field(wp_unslash($_POST['tour_cat'])) : 'all';
    $pax_min = isset($_POST['pax_min']) ? intval($_POST['pax_min']) : 1;
    $pax_max = isset($_POST['pax_max']) ? intval($_POST['pax_max']) : 50;
    $price_min = isset($_POST['price_min']) ? max(0, min(500, floatval($_POST['price_min']))) : 0;
    $price_max = isset($_POST['price_max']) ? max(0, min(500, floatval($_POST['price_max']))) : 500;
    $sort = isset($_POST['sort']) ? sanitize_text_field(wp_unslash($_POST['sort'])) : 'default';
    $paged = isset($_POST['paged']) ? max(1, intval($_POST['paged'])) : 1;

    $args = array(
        'post_type' => 'tours',
        'post_status' => 'publish',
        'posts_per_page' => 12,
        'paged' => $paged,
    );

    // Search query
    if (!empty($s)) {
        $args['s'] = $s;
    }

    // Taxonomy filter
    if (!empty($tour_cat) && $tour_cat !== 'all') {
        if (is_numeric($tour_cat)) {
            $args['tax_query'] = array(
                array(
                    'taxonomy' => 'tour_cats',
                    'field' => 'term_id',
                    'terms' => intval($tour_cat),
                ),
            );
        } else {
            $args['tax_query'] = array(
                array(
                    'taxonomy' => 'tour_cats',
                    'field' => 'slug',
                    'terms' => $tour_cat,
                ),
            );
        }
    }

    // Meta query for price
    $meta_query = array('relation' => 'AND');

    if ($price_max >= 0 && $price_max >= $price_min) {
        $meta_query[] = array(
            'key' => 'price_tour',
            'value' => array($price_min, $price_max),
            'type' => 'NUMERIC',
            'compare' => 'BETWEEN',
        );
    }

    if (count($meta_query) > 1) {
        $args['meta_query'] = $meta_query;
    }

    // Sorting
    switch ($sort) {
        case 'price_low':
            $args['meta_key'] = 'price_tour';
            $args['orderby'] = 'meta_value_num';
            $args['order'] = 'ASC';
            break;
        case 'price_high':
            $args['meta_key'] = 'price_tour';
            $args['orderby'] = 'meta_value_num';
            $args['order'] = 'DESC';
            break;
        case 'newest':
            $args['orderby'] = 'date';
            $args['order'] = 'DESC';
            break;
        case 'title_az':
            $args['orderby'] = 'title';
            $args['order'] = 'ASC';
            break;
        default:
            $args['orderby'] = 'menu_order date';
            $args['order'] = 'DESC';
            break;
    }

    $query = new WP_Query($args);

    ob_start();
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            ha_item_tour();
        }
        wp_reset_postdata();
    }
    $html = ob_get_clean();

    ob_start();
    ha_pagination($paged, $query->max_num_pages);
    $pagination = ob_get_clean();

    wp_send_json_success(array(
        'html' => $html,
        'pagination' => $pagination,
        'count' => $query->found_posts,
        'current_page' => $paged,
        'max_pages' => $query->max_num_pages,
    ));
}

add_action('wp_ajax_ha_ajax_filter_cars', 'ha_ajax_filter_cars_handler');
add_action('wp_ajax_nopriv_ha_ajax_filter_cars', 'ha_ajax_filter_cars_handler');

function ha_ajax_filter_cars_handler()
{
    check_ajax_referer('ha_filter_cars', 'nonce');

    $s = isset($_POST['s']) ? sanitize_text_field(wp_unslash($_POST['s'])) : '';
    $car_cat = isset($_POST['car_cat']) ? sanitize_text_field(wp_unslash($_POST['car_cat'])) : (isset($_POST['tour_cat']) ? sanitize_text_field(wp_unslash($_POST['tour_cat'])) : 'all');
    $pax_min = isset($_POST['pax_min']) ? intval($_POST['pax_min']) : 1;
    $pax_max = isset($_POST['pax_max']) ? intval($_POST['pax_max']) : 50;
    $price_min = isset($_POST['price_min']) ? max(0, min(500, floatval($_POST['price_min']))) : 0;
    $price_max = isset($_POST['price_max']) ? max(0, min(500, floatval($_POST['price_max']))) : 500;
    $sort = isset($_POST['sort']) ? sanitize_text_field(wp_unslash($_POST['sort'])) : 'default';
    $paged = isset($_POST['paged']) ? max(1, intval($_POST['paged'])) : 1;

    $args = array(
        'post_type' => 'cars',
        'post_status' => 'publish',
        'posts_per_page' => 9,
        'paged' => $paged,
    );

    // Search query
    if (!empty($s)) {
        $args['s'] = $s;
    }

    // Taxonomy filter (car_category or fallback to tour_cats)
    if (!empty($car_cat) && $car_cat !== 'all') {
        $tax_to_use = taxonomy_exists('car_category') ? 'car_category' : 'tour_cats';
        if ($tax_to_use === 'car_category') {
            $term_check = is_numeric($car_cat) ? get_term(intval($car_cat), 'car_category') : get_term_by('slug', $car_cat, 'car_category');
            if (!$term_check || is_wp_error($term_check)) {
                $tax_to_use = 'tour_cats';
            }
        }

        $args['tax_query'] = array(
            array(
                'taxonomy' => $tax_to_use,
                'field' => is_numeric($car_cat) ? 'term_id' : 'slug',
                'terms' => is_numeric($car_cat) ? intval($car_cat) : $car_cat,
            ),
        );
    }

    // Meta query for price
    $meta_query = array('relation' => 'AND');

    if ($price_max >= 0 && $price_max >= $price_min) {
        $meta_query[] = array(
            'key' => 'price_car',
            'value' => array($price_min, $price_max),
            'type' => 'NUMERIC',
            'compare' => 'BETWEEN',
        );
    }

    if (count($meta_query) > 1) {
        $args['meta_query'] = $meta_query;
    }

    // Sorting
    switch ($sort) {
        case 'price_low':
            $args['meta_key'] = 'price_car';
            $args['orderby'] = 'meta_value_num';
            $args['order'] = 'ASC';
            break;
        case 'price_high':
            $args['meta_key'] = 'price_car';
            $args['orderby'] = 'meta_value_num';
            $args['order'] = 'DESC';
            break;
        case 'newest':
            $args['orderby'] = 'date';
            $args['order'] = 'DESC';
            break;
        case 'title_az':
            $args['orderby'] = 'title';
            $args['order'] = 'ASC';
            break;
        default:
            $args['orderby'] = 'menu_order date';
            $args['order'] = 'DESC';
            break;
    }

    $query = new WP_Query($args);

    ob_start();
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            ha_item_car();
        }
        wp_reset_postdata();
    }
    $html = ob_get_clean();

    ob_start();
    ha_pagination($paged, $query->max_num_pages);
    $pagination = ob_get_clean();

    wp_send_json_success(array(
        'html' => $html,
        'pagination' => $pagination,
        'count' => $query->found_posts,
        'current_page' => $paged,
        'max_pages' => $query->max_num_pages,
    ));
}

add_action('wp_ajax_ha_ajax_filter_posts', 'ha_ajax_filter_posts_handler');
add_action('wp_ajax_nopriv_ha_ajax_filter_posts', 'ha_ajax_filter_posts_handler');

function ha_ajax_filter_posts_handler()
{
    check_ajax_referer('ha_filter_posts', 'nonce');

    $s = isset($_POST['s']) ? sanitize_text_field(wp_unslash($_POST['s'])) : '';
    $category = isset($_POST['category']) ? sanitize_text_field(wp_unslash($_POST['category'])) : (isset($_POST['post_cat']) ? sanitize_text_field(wp_unslash($_POST['post_cat'])) : 'all');
    $paged = isset($_POST['paged']) ? max(1, intval($_POST['paged'])) : 1;

    $args = array(
        'post_type' => 'post',
        'post_status' => 'publish',
        'posts_per_page' => 12,
        'paged' => $paged,
    );

    // Search query
    if (!empty($s)) {
        $args['s'] = $s;
    }

    // Taxonomy filter
    $selected_term = null;
    if (!empty($category) && $category !== 'all') {
        if (is_numeric($category)) {
            $selected_term = get_term(intval($category), 'category');
        } else {
            $selected_term = get_term_by('slug', $category, 'category');
        }

        if ($selected_term && !is_wp_error($selected_term)) {
            $args['tax_query'] = array(
                array(
                    'taxonomy' => 'category',
                    'field' => 'term_id',
                    'terms' => $selected_term->term_id,
                ),
            );
        }
    }

    $query = new WP_Query($args);

    ob_start();
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            ha_item_post();
        }
        wp_reset_postdata();
    }
    $html = ob_get_clean();

    ob_start();
    $pagination_args = [];
    if (!empty($s)) {
        $pagination_args['s'] = $s;
    }
    if ($selected_term) {
        $pagination_args['category'] = $selected_term->slug;
    }
    ha_pagination($paged, $query->max_num_pages, $pagination_args);
    $pagination = ob_get_clean();

    wp_send_json_success(array(
        'html' => $html,
        'pagination' => $pagination,
        'count' => $query->found_posts,
        'current_page' => $paged,
        'max_pages' => $query->max_num_pages,
        'category_name' => $selected_term ? $selected_term->name : '',
    ));
}

/**
 * AJAX: Filter Search Results by Post Type & Pagination
 */
add_action('wp_ajax_ha_ajax_filter_search', 'ha_ajax_filter_search_handler');
add_action('wp_ajax_nopriv_ha_ajax_filter_search', 'ha_ajax_filter_search_handler');
function ha_ajax_filter_search_handler()
{
    $search_query = isset($_POST['s']) ? trim(sanitize_text_field(wp_unslash($_POST['s']))) : '';
    $type = isset($_POST['type']) ? sanitize_key(wp_unslash($_POST['type'])) : 'all';
    $paged = isset($_POST['paged']) ? max(1, intval($_POST['paged'])) : 1;

    $allowed_types = array('tours', 'cars', 'post');
    $post_type = in_array($type, $allowed_types, true) ? array($type) : $allowed_types;
    $normalized_type = in_array($type, $allowed_types, true) ? $type : 'all';

    if ($search_query === '') {
        wp_send_json_error(array('message' => __('Missing search keyword.', 'hoiantravel')));
    }

    $per_page = (int) get_option('posts_per_page', 10);
    if ($per_page <= 0) {
        $per_page = 10;
    }

    $query = new WP_Query(array(
        'post_type'          => $post_type,
        'post_status'        => 'publish',
        'posts_per_page'     => $per_page,
        'paged'              => $paged,
        's'                  => $search_query,
        'ha_advanced_search' => true,
    ));

    ob_start();
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $item_type = get_post_type();

            if ($item_type === 'tours' && function_exists('ha_item_tour')) {
                ha_item_tour();
            } elseif ($item_type === 'cars' && function_exists('ha_item_car')) {
                ha_item_car();
            } elseif (function_exists('ha_post_item')) {
                ha_post_item();
            }
        }
        wp_reset_postdata();
    }
    $html = ob_get_clean();

    $total_results = (int) $query->found_posts;
    $start = ($paged - 1) * $per_page + 1;
    $end = min($paged * $per_page, $total_results);

    ob_start();
    if ($total_results > $per_page) {
        printf(
            esc_html__('Showing %1$s–%2$s of %3$s results for', 'hoiantravel'),
            '<strong>' . esc_html(number_format_i18n($start)) . '</strong>',
            '<strong>' . esc_html(number_format_i18n($end)) . '</strong>',
            '<strong>' . esc_html(number_format_i18n($total_results)) . '</strong>'
        );
    } else {
        printf(
            _n(
                'Showing %s result for',
                'Showing %s results for',
                $total_results,
                'hoiantravel'
            ),
            '<strong>' . esc_html(number_format_i18n($total_results)) . '</strong>'
        );
    }
    echo ' <span class="ha-results-search-section__query">&ldquo;' . esc_html($search_query) . '&rdquo;</span>';
    $summary_html = ob_get_clean();

    ob_start();
    $pagination_args = array('s' => $search_query);
    if ($normalized_type !== 'all') {
        $pagination_args['type'] = $normalized_type;
    }
    if (function_exists('ha_pagination')) {
        ha_pagination($paged, $query->max_num_pages, $pagination_args);
    }
    $pagination = ob_get_clean();

    $empty_html = '';
    if ($total_results === 0) {
        $type_counts = function_exists('ha_get_search_type_counts') ? ha_get_search_type_counts($search_query) : array('all' => 0);
        ob_start();
        get_template_part('template-parts/search-empty-state', null, array(
            'search_query' => $search_query,
            'current_type' => $normalized_type,
            'all_count'    => isset($type_counts['all']) ? (int) $type_counts['all'] : 0,
        ));
        $empty_html = ob_get_clean();
    }

    wp_send_json_success(array(
        'html'         => $html,
        'pagination'   => $pagination,
        'summary_html' => $summary_html,
        'empty_html'   => $empty_html,
        'count'        => $total_results,
        'current_page' => $paged,
        'max_pages'    => (int) $query->max_num_pages,
        'type'         => $normalized_type,
    ));
}

/**
 * AJAX: Check Tour Options Availability
 */
/**
 * AJAX: Return a fresh non-cached tour_options_nonce for cached pages.
 */
add_action('wp_ajax_ha_ajax_get_nonce', 'ha_ajax_get_nonce_handler');
add_action('wp_ajax_nopriv_ha_ajax_get_nonce', 'ha_ajax_get_nonce_handler');
function ha_ajax_get_nonce_handler()
{
    nocache_headers();
    wp_send_json_success(array(
        'nonce' => wp_create_nonce('tour_options_nonce'),
    ));
}

/**
 * Verify tour_options_nonce with optional same-origin fallback for read-only lookups
 * and fresh_nonce payload for transparent client retry when HTML page cache holds stale nonces.
 *
 * @param bool $allow_same_origin_readonly Allow same-origin POST for read-only availability checks.
 * @return void
 */
function ha_verify_tour_options_nonce($allow_same_origin_readonly = false)
{
    $nonce = isset($_POST['nonce']) ? sanitize_text_field(wp_unslash($_POST['nonce'])) : '';
    if ($nonce !== '' && wp_verify_nonce($nonce, 'tour_options_nonce')) {
        return;
    }

    if ($allow_same_origin_readonly && isset($_SERVER['REQUEST_METHOD']) && strtoupper((string) $_SERVER['REQUEST_METHOD']) === 'POST') {
        $site_host = strtolower((string) wp_parse_url(home_url(), PHP_URL_HOST));
        $origin_host = !empty($_SERVER['HTTP_ORIGIN']) ? strtolower((string) wp_parse_url(sanitize_text_field(wp_unslash($_SERVER['HTTP_ORIGIN'])), PHP_URL_HOST)) : '';
        $referer_host = !empty($_SERVER['HTTP_REFERER']) ? strtolower((string) wp_parse_url(sanitize_text_field(wp_unslash($_SERVER['HTTP_REFERER'])), PHP_URL_HOST)) : '';

        if ($site_host !== '' && ($origin_host === $site_host || $referer_host === $site_host)) {
            return;
        }
    }

    nocache_headers();
    wp_send_json_error(array(
        'code'        => 'nonce_expired',
        'fresh_nonce' => wp_create_nonce('tour_options_nonce'),
        'message'     => __('Security check failed. Please refresh the page and try again.', 'ha'),
    ));
}

add_action('wp_ajax_ha_ajax_check_availability', 'ha_ajax_check_availability_handler');
add_action('wp_ajax_nopriv_ha_ajax_check_availability', 'ha_ajax_check_availability_handler');
function ha_ajax_check_availability_handler()
{
    ha_verify_tour_options_nonce(true);

    $post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;
    $date = isset($_POST['date']) ? sanitize_text_field(wp_unslash($_POST['date'])) : '';
    $adults = isset($_POST['adults']) ? intval($_POST['adults']) : 1;
    $children = isset($_POST['children']) ? intval($_POST['children']) : 0;

    if (!$post_id) {
        wp_send_json_error(array('message' => __('Invalid tour.', 'ha')));
    }

    if (!empty($date) && strtotime($date) < strtotime(current_time('Y-m-d'))) {
        wp_send_json_error(array('message' => __('Please select today or a future date.', 'ha')));
    }

    if ($adults < 0 || $children < 0) {
        wp_send_json_error(array('message' => __('Invalid participant count.', 'ha')));
    }

    $total_pax = $adults + $children;
    if ($total_pax < 1 || $total_pax > 50) {
        wp_send_json_error(array('message' => __('Total number of guests must be between 1 and 50.', 'ha')));
    }

    global $post;
    $post = get_post($post_id);
    if (!$post) {
        wp_send_json_error(array('message' => __('Tour not found.', 'ha')));
    }
    setup_postdata($post);

    $tour_options = get_field('tour_options', $post_id);

    if (empty($tour_options)) {
        wp_reset_postdata();
        wp_send_json_success(array(
            'html' => '',
            'count' => 0,
        ));
    }

    ob_start();
    get_template_part('template-parts/single-tour/tour-options');
    $html = ob_get_clean();

    wp_reset_postdata();

    wp_send_json_success(array(
        'html' => $html,
        'count' => count($tour_options),
    ));
}

/**
 * AJAX: Process Tour Booking Session
 */
add_action('wp_ajax_ha_ajax_process_booking', 'ha_ajax_process_booking_handler');
add_action('wp_ajax_nopriv_ha_ajax_process_booking', 'ha_ajax_process_booking_handler');
function ha_ajax_process_booking_handler()
{
    ha_verify_tour_options_nonce(false);

    $post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;
    $option_id = isset($_POST['option_id']) ? intval($_POST['option_id']) : -1;
    $date = isset($_POST['date']) ? sanitize_text_field(wp_unslash($_POST['date'])) : '';
    $adults = isset($_POST['adults']) ? intval($_POST['adults']) : 1;
    $children = isset($_POST['children']) ? intval($_POST['children']) : 0;

    if (!$post_id || $option_id < 0 || empty($date)) {
        wp_send_json_error(array('message' => __('Invalid booking details.', 'ha')));
    }

    if (strtotime($date) < strtotime(current_time('Y-m-d'))) {
        wp_send_json_error(array('message' => __('Please select today or a future date.', 'ha')));
    }

    if ($adults < 0 || $children < 0) {
        wp_send_json_error(array('message' => __('Invalid participant count.', 'ha')));
    }

    $total_pax = $adults + $children;
    if ($total_pax < 1 || $total_pax > 50) {
        wp_send_json_error(array('message' => __('Total number of guests must be between 1 and 50.', 'ha')));
    }

    $post = get_post($post_id);
    if (!$post) {
        wp_send_json_error(array('message' => __('Tour not found.', 'ha')));
    }

    $tour_options = get_field('tour_options', $post_id);
    if (empty($tour_options) || !isset($tour_options[$option_id])) {
        wp_send_json_error(array('message' => __('Selected tour option is not available.', 'ha')));
    }

    $selected_option = $tour_options[$option_id];
    $token = bin2hex(random_bytes(16));
    $booking_data = array(
        'tour_id' => $post_id,
        'option_id' => $option_id,
        'option_name' => $selected_option['name'] ?? '',
        'date' => $date,
        'date_visit' => $date,
        'adults' => $adults,
        'children' => $children,
        'created_at' => current_time('mysql'),
    );

    set_transient('ha_booking_' . $token, $booking_data, HOUR_IN_SECONDS);

    // Backup token in cookie for resilient recovery
    if (!headers_sent()) {
        $cookie_path = defined('COOKIEPATH') && COOKIEPATH ? COOKIEPATH : '/';
        $cookie_domain = defined('COOKIE_DOMAIN') ? COOKIE_DOMAIN : '';
        setcookie('ha_booking_token', $token, time() + HOUR_IN_SECONDS, $cookie_path, $cookie_domain, is_ssl(), false);
    }

    $checkout_url = home_url('/checkout/');
    $checkout_pages = get_pages(array(
        'meta_key' => '_wp_page_template',
        'meta_value' => 'checkout-template.php',
        'number' => 1,
    ));
    if (empty($checkout_pages)) {
        $page_by_path = get_page_by_path('checkout');
        if ($page_by_path) {
            $checkout_pages = array($page_by_path);
        }
    }
    if (!empty($checkout_pages)) {
        $checkout_url = get_permalink($checkout_pages[0]->ID);
    }

    $checkout_url = trailingslashit($checkout_url);

    wp_send_json_success(array(
        'redirect_url' => add_query_arg('token', $token, $checkout_url),
        'token' => $token,
    ));
}

/**
 * AJAX: Check Car Options Availability
 */
add_action('wp_ajax_ha_ajax_check_car_availability', 'ha_ajax_check_car_availability_handler');
add_action('wp_ajax_nopriv_ha_ajax_check_car_availability', 'ha_ajax_check_car_availability_handler');
function ha_ajax_check_car_availability_handler()
{
    ha_verify_tour_options_nonce(true);

    $post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;
    $date = isset($_POST['date']) ? sanitize_text_field(wp_unslash($_POST['date'])) : '';
    $adults = isset($_POST['adults']) ? intval($_POST['adults']) : 1;
    $children = isset($_POST['children']) ? intval($_POST['children']) : 0;

    if (!$post_id) {
        wp_send_json_error(array('message' => __('Invalid car selected.', 'ha')));
    }

    if (!empty($date) && strtotime($date) < strtotime(current_time('Y-m-d'))) {
        wp_send_json_error(array('message' => __('Please select today or a future date.', 'ha')));
    }

    if ($adults < 1) {
        wp_send_json_error(array('message' => __('At least 1 adult passenger is required.', 'ha')));
    }

    if ($children < 0) {
        wp_send_json_error(array('message' => __('Invalid children count.', 'ha')));
    }

    $total_passengers = $adults + $children;
    if ($total_passengers < 1) {
        wp_send_json_error(array('message' => __('Total number of passengers must be at least 1.', 'ha')));
    }

    $post = get_post($post_id);
    if (!$post || $post->post_type !== 'cars') {
        wp_send_json_error(array('message' => __('Car not found.', 'ha')));
    }

    $car_options = get_field('option_car', $post_id);

    if (empty($car_options) || !is_array($car_options)) {
        wp_send_json_success(array(
            'html' => '',
            'count' => 0,
            'total_options' => 0,
        ));
    }

    // Count suitable options where total_passengers <= max passenger capacity
    $suitable_count = 0;
    foreach ($car_options as $option) {
        $vehicle_type = isset($option['type']) ? intval($option['type']) : 0;
        $capacity = function_exists('ha_get_car_max_passengers') ? ha_get_car_max_passengers($vehicle_type) : $vehicle_type;
        if ($total_passengers <= $capacity) {
            $suitable_count++;
        }
    }

    ob_start();
    get_template_part('template-parts/single-car/car-options', null, array(
        'post_id' => $post_id,
        'date' => $date,
        'adults' => $adults,
        'children' => $children,
        'total_passengers' => $total_passengers,
        'options' => $car_options,
        'suitable_count' => $suitable_count,
    ));
    $html = ob_get_clean();

    wp_send_json_success(array(
        'html' => $html,
        'count' => $suitable_count,
        'total_options' => count($car_options),
        'total_passengers' => $total_passengers,
    ));
}

/**
 * AJAX: Process Car Booking Session
 */
add_action('wp_ajax_ha_ajax_process_car_booking', 'ha_ajax_process_car_booking_handler');
add_action('wp_ajax_nopriv_ha_ajax_process_car_booking', 'ha_ajax_process_car_booking_handler');
function ha_ajax_process_car_booking_handler()
{
    ha_verify_tour_options_nonce(false);

    $post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;
    $option_id = isset($_POST['option_id']) ? intval($_POST['option_id']) : -1;
    $date = isset($_POST['date']) ? sanitize_text_field(wp_unslash($_POST['date'])) : '';
    $adults = isset($_POST['adults']) ? intval($_POST['adults']) : 1;
    $children = isset($_POST['children']) ? intval($_POST['children']) : 0;

    if (!$post_id || $option_id < 0 || empty($date)) {
        wp_send_json_error(array('message' => __('Invalid car booking details.', 'ha')));
    }

    if (strtotime($date) < strtotime(current_time('Y-m-d'))) {
        wp_send_json_error(array('message' => __('Please select today or a future date.', 'ha')));
    }

    if ($adults < 1) {
        wp_send_json_error(array('message' => __('At least 1 adult passenger is required.', 'ha')));
    }

    if ($children < 0) {
        wp_send_json_error(array('message' => __('Invalid children count.', 'ha')));
    }

    $total_passengers = $adults + $children;
    if ($total_passengers < 1) {
        wp_send_json_error(array('message' => __('Total number of passengers must be at least 1.', 'ha')));
    }

    $post = get_post($post_id);
    if (!$post || $post->post_type !== 'cars') {
        wp_send_json_error(array('message' => __('Car not found.', 'ha')));
    }

    $car_options = get_field('option_car', $post_id);
    if (empty($car_options) || !isset($car_options[$option_id])) {
        wp_send_json_error(array('message' => __('Selected vehicle option is not available.', 'ha')));
    }

    $selected_option = $car_options[$option_id];
    $vehicle_type = isset($selected_option['type']) ? intval($selected_option['type']) : 0;
    $capacity = function_exists('ha_get_car_max_passengers') ? ha_get_car_max_passengers($vehicle_type) : $vehicle_type;

    // Strict Capacity Validation: total passengers must not exceed vehicle passenger capacity
    if ($total_passengers > $capacity) {
        wp_send_json_error(array(
            'message' => sprintf(
                __('This vehicle (%s) can accommodate at most %d passengers. You have %d passengers. Please choose a larger vehicle.', 'ha'),
                ha_get_car_type_label($vehicle_type),
                $capacity,
                $total_passengers
            )
        ));
    }

    // Server-side Price Calculation: strictly per vehicle, NEVER multiplied by passenger count
    $price = !empty($selected_option['price']) ? floatval(str_replace(',', '', (string) $selected_option['price'])) : 0;
    $total_price = $price;

    $token = bin2hex(random_bytes(16));
    $booking_data = array(
        'booking_type' => 'cars',
        'tour_id' => $post_id,
        'car_id' => $post_id,
        'option_id' => $option_id,
        'option_name' => !empty($selected_option['name']) ? $selected_option['name'] : ha_get_car_type_label($vehicle_type),
        'vehicle_type' => $vehicle_type,
        'date' => $date,
        'date_visit' => $date,
        'adults' => $adults,
        'children' => $children,
        'total_pax' => $total_passengers,
        'total_passengers' => $total_passengers,
        'price' => $total_price,
        'total_price' => $total_price,
        'created_at' => current_time('mysql'),
    );

    set_transient('ha_booking_' . $token, $booking_data, HOUR_IN_SECONDS);

    // Backup token in cookie for resilient recovery
    if (!headers_sent()) {
        $cookie_path = defined('COOKIEPATH') && COOKIEPATH ? COOKIEPATH : '/';
        $cookie_domain = defined('COOKIE_DOMAIN') ? COOKIE_DOMAIN : '';
        setcookie('ha_booking_token', $token, time() + HOUR_IN_SECONDS, $cookie_path, $cookie_domain, is_ssl(), false);
    }

    $checkout_url = home_url('/checkout/');
    $checkout_pages = get_pages(array(
        'meta_key' => '_wp_page_template',
        'meta_value' => 'checkout-template.php',
        'number' => 1,
    ));
    if (empty($checkout_pages)) {
        $page_by_path = get_page_by_path('checkout');
        if ($page_by_path) {
            $checkout_pages = array($page_by_path);
        }
    }
    if (!empty($checkout_pages)) {
        $checkout_url = get_permalink($checkout_pages[0]->ID);
    }

    $checkout_url = trailingslashit($checkout_url);

    wp_send_json_success(array(
        'redirect_url' => add_query_arg('token', $token, $checkout_url),
        'token' => $token,
    ));
}

/**
 * AJAX: Submit Tour Checkout Booking
 */
add_action('wp_ajax_ha_ajax_submit_checkout', 'ha_ajax_submit_checkout_handler');
add_action('wp_ajax_nopriv_ha_ajax_submit_checkout', 'ha_ajax_submit_checkout_handler');
function ha_ajax_submit_checkout_handler()
{
    ha_verify_tour_options_nonce(false);

    $token = isset($_POST['booking_token']) ? sanitize_text_field(wp_unslash($_POST['booking_token'])) : '';
    if (empty($token) && isset($_COOKIE['ha_booking_token'])) {
        $token = sanitize_text_field(wp_unslash($_COOKIE['ha_booking_token']));
    }

    if (empty($token)) {
        wp_send_json_error(array('message' => __('Invalid booking session. Please return to the tour page and select your option again.', 'ha')));
    }

    $booking_data = get_transient('ha_booking_' . $token);
    if (!$booking_data || !is_array($booking_data)) {
        wp_send_json_error(array('message' => __('Your booking session has expired or is invalid. Please return to the tour page and try again.', 'ha')));
    }

    // Extract and sanitize customer info
    $customer_name = isset($_POST['customer_name']) ? sanitize_text_field(wp_unslash($_POST['customer_name'])) : '';
    $customer_email = isset($_POST['customer_email']) ? sanitize_email(wp_unslash($_POST['customer_email'])) : '';
    $customer_phone = isset($_POST['customer_phone']) ? sanitize_text_field(wp_unslash($_POST['customer_phone'])) : '';
    $customer_pickup = isset($_POST['customer_pickup']) ? sanitize_text_field(wp_unslash($_POST['customer_pickup'])) : '';
    $customer_dropoff = isset($_POST['customer_dropoff']) ? sanitize_text_field(wp_unslash($_POST['customer_dropoff'])) : '';
    $customer_country = isset($_POST['customer_country']) ? sanitize_text_field(wp_unslash($_POST['customer_country'])) : '';
    $customer_messages = isset($_POST['customer_messages']) ? sanitize_textarea_field(wp_unslash($_POST['customer_messages'])) : '';
    $payment_method = isset($_POST['payment_method']) ? sanitize_text_field(wp_unslash($_POST['payment_method'])) : 'pay_on_arrival';

    if (empty($customer_name) || empty($customer_email) || empty($customer_phone) || empty($customer_pickup) || empty($customer_dropoff)) {
        wp_send_json_error(array('message' => __('Please fill in all required fields.', 'ha')));
    }

    if (!is_email($customer_email)) {
        wp_send_json_error(array('message' => __('Please enter a valid email address.', 'ha')));
    }

    // Re-validate tour & option details from DB
    $tour_id = isset($booking_data['tour_id']) ? intval($booking_data['tour_id']) : 0;
    $option_id = isset($booking_data['option_id']) ? intval($booking_data['option_id']) : 0;
    $tour = get_post($tour_id);

    if (!$tour) {
        wp_send_json_error(array('message' => __('The selected tour or vehicle is no longer available.', 'ha')));
    }

    $is_car_booking = (isset($booking_data['booking_type']) && $booking_data['booking_type'] === 'cars') || ($tour->post_type === 'cars');

    $adults = isset($booking_data['adults']) ? max(1, intval($booking_data['adults'])) : 1;
    $children = isset($booking_data['children']) ? max(0, intval($booking_data['children'])) : 0;
    $total_pax = $adults + $children;

    if ($is_car_booking) {
        $car_options = get_field('option_car', $tour_id);
        if (empty($car_options) || !isset($car_options[$option_id])) {
            wp_send_json_error(array('message' => __('The selected vehicle option is no longer available.', 'ha')));
        }

        $selected_option = $car_options[$option_id];
        $capacity = isset($selected_option['type']) ? intval($selected_option['type']) : 0;

        // Strict Server Capacity Check
        if ($total_pax > $capacity) {
            wp_send_json_error(array(
                'message' => sprintf(
                    __('Total passengers (%d) exceed vehicle capacity (%d). Please return and select a suitable vehicle.', 'ha'),
                    $total_pax,
                    $capacity
                )
            ));
        }

        // Price is calculated strictly per vehicle/option
        $pricing = ha_calculate_car_price($selected_option, $adults, $children, $tour_id);
        $price_per_person = $pricing['price'];
        $total_price = $pricing['total_price'];
        $is_price_available = $pricing['is_price_available'];
    } else {
        $tour_options = get_field('tour_options', $tour_id);
        if (empty($tour_options) || !isset($tour_options[$option_id])) {
            wp_send_json_error(array('message' => __('The selected tour option is no longer available.', 'ha')));
        }

        $selected_option = $tour_options[$option_id];
        $pricing = ha_calculate_tour_price($selected_option, $adults, $children, $tour_id);
        $price_per_person = $pricing['price_per_person'];
        $total_price = $pricing['total_price'];
        $is_price_available = $pricing['is_price_available'];
    }

    // Prevent duplicate booking submission server-side
    $existing_booking = get_posts(array(
        'post_type' => 'tour_booking',
        'meta_key' => 'booking_token',
        'meta_value' => $token,
        'post_status' => 'any',
        'fields' => 'ids',
        'posts_per_page' => 1,
    ));

    if (!empty($existing_booking)) {
        delete_transient('ha_booking_' . $token);
        wp_send_json_error(array('message' => __('This booking has already been processed successfully.', 'ha')));
    }

    // Generate Booking Reference
    $booking_ref = 'HA-' . strtoupper(substr(uniqid(), -6));

    // Save Booking to Database (Custom Post Type)
    $booking_post_id = wp_insert_post(array(
        'post_title' => $booking_ref,
        'post_status' => 'publish',
        'post_type' => 'tour_booking',
    ), true);

    if (is_wp_error($booking_post_id) || empty($booking_post_id)) {
        wp_send_json_error(array('message' => __('Failed to save booking. Please try again or contact support.', 'ha')));
    }

    // Customer Info Meta
    update_post_meta($booking_post_id, 'customer_name', $customer_name);
    update_post_meta($booking_post_id, 'customer_email', $customer_email);
    update_post_meta($booking_post_id, 'customer_phone', $customer_phone);
    update_post_meta($booking_post_id, 'customer_pickup', $customer_pickup);
    update_post_meta($booking_post_id, 'customer_dropoff', $customer_dropoff);
    update_post_meta($booking_post_id, 'customer_country', $customer_country);
    update_post_meta($booking_post_id, 'customer_address', $customer_country);
    update_post_meta($booking_post_id, 'customer_messages', $customer_messages);
    update_post_meta($booking_post_id, 'payment_method', $payment_method);

    // Tour / Car Info Meta
    $booking_type = $is_car_booking ? 'cars' : (get_post_type($tour_id) ?: 'tours');
    update_post_meta($booking_post_id, 'booking_type', $booking_type);
    update_post_meta($booking_post_id, 'tour_id', $tour_id);
    update_post_meta($booking_post_id, 'booking_token', $token);
    update_post_meta($booking_post_id, 'option_name', $selected_option['name'] ?? '');
    update_post_meta($booking_post_id, 'date', $booking_data['date']);
    if (!$is_car_booking && !empty($selected_option['starting_time'])) {
        update_post_meta($booking_post_id, 'starting_time', $selected_option['starting_time']);
    }
    update_post_meta($booking_post_id, 'adults', $adults);
    update_post_meta($booking_post_id, 'children', $children);
    update_post_meta($booking_post_id, 'total_pax', $total_pax);
    update_post_meta($booking_post_id, 'price_per_person', $price_per_person);
    update_post_meta($booking_post_id, 'total_price', $total_price);

    $payment_method_label = $payment_method === 'bank_transfer' ? 'Bank Transfer' : 'Pay on Arrival';
    $formatted_date = date('F j, Y', strtotime($booking_data['date']));
    $formatted_price = ha_format_price($total_price);
    $service_label = $is_car_booking ? 'Private Car Transfer' : 'Tour';
    $option_label = $is_car_booking ? 'Vehicle Option' : 'Tour Option';

    // HTML Email Styling
    $table_style = 'width: 100%; max-width: 600px; border-collapse: collapse; margin-bottom: 20px; font-family: Arial, sans-serif; font-size: 14px;';
    $th_style = 'padding: 12px; border: 1px solid #e7e5e4; background-color: #FAF8F5; text-align: left; font-weight: bold; width: 35%; color: #19232B;';
    $td_style = 'padding: 12px; border: 1px solid #e7e5e4; color: #555; text-align: left;';
    $h2_style = 'color: #C24A2D; font-family: Arial, sans-serif; font-size: 24px; border-bottom: 2px solid #DFA128; padding-bottom: 10px; margin-bottom: 20px;';
    $h3_style = 'color: #19232B; font-family: Arial, sans-serif; font-size: 18px; margin-top: 30px; margin-bottom: 15px;';

    // 1. Admin Email
    $tour_title_plain = !empty($tour->post_title) ? wp_strip_all_tags($tour->post_title) : '';
    $tour_title_html  = !empty($tour->post_title) ? esc_html($tour->post_title) : '';
    $admin_email = get_field('booking_notification_email', 'option') ?: get_option('admin_email');
    $subject_admin = ($is_car_booking ? 'New Car Booking: ' : 'New Tour Booking: ') . ($tour_title_plain ? "{$tour_title_plain} - " : '') . $booking_ref;

    $message_admin = "<div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; color: #333;'>";
    $message_admin .= "<h2 style='{$h2_style}'>" . ($is_car_booking ? 'New Car Booking Request' : 'New Tour Booking Request') . ($tour_title_html ? ": {$tour_title_html} ({$booking_ref})" : ": {$booking_ref}") . "</h2>";
    $message_admin .= "<h3 style='{$h3_style}'>Customer Information</h3>";
    $message_admin .= "<table style='{$table_style}'>";
    $message_admin .= "<tr><th style='{$th_style}'>Name</th><td style='{$td_style}'>" . esc_html($customer_name) . "</td></tr>";
    $message_admin .= "<tr><th style='{$th_style}'>Email</th><td style='{$td_style}'><a href='mailto:" . esc_attr($customer_email) . "'>" . esc_html($customer_email) . "</a></td></tr>";
    $message_admin .= "<tr><th style='{$th_style}'>Phone</th><td style='{$td_style}'>" . esc_html($customer_phone) . "</td></tr>";
    $message_admin .= "<tr><th style='{$th_style}'>Pick-up</th><td style='{$td_style}'>" . esc_html($customer_pickup) . "</td></tr>";
    $message_admin .= "<tr><th style='{$th_style}'>Drop-off</th><td style='{$td_style}'>" . esc_html($customer_dropoff) . "</td></tr>";
    if (!empty($customer_country)) {
        $message_admin .= "<tr><th style='{$th_style}'>Country</th><td style='{$td_style}'>" . esc_html($customer_country) . "</td></tr>";
    }
    if (!empty($customer_messages)) {
        $message_admin .= "<tr><th style='{$th_style}'>Messages</th><td style='{$td_style}'>" . nl2br(esc_html($customer_messages)) . "</td></tr>";
    }
    $message_admin .= "<tr><th style='{$th_style}'>Payment Method</th><td style='{$td_style}'>" . esc_html($payment_method_label) . "</td></tr>";
    $message_admin .= "</table>";

    $message_admin .= "<h3 style='{$h3_style}'>Booking Details</h3>";
    $message_admin .= "<table style='{$table_style}'>";
    $message_admin .= "<tr><th style='{$th_style}'>{$service_label}</th><td style='{$td_style}'><strong>" . esc_html($tour->post_title) . "</strong></td></tr>";
    $message_admin .= "<tr><th style='{$th_style}'>{$option_label}</th><td style='{$td_style}'>" . esc_html($selected_option['name'] ?? '') . "</td></tr>";
    $message_admin .= "<tr><th style='{$th_style}'>Date</th><td style='{$td_style}'>" . esc_html($formatted_date) . "</td></tr>";
    if (!$is_car_booking && !empty($selected_option['starting_time'])) {
        $message_admin .= "<tr><th style='{$th_style}'>Starting Time</th><td style='{$td_style}'>" . esc_html($selected_option['starting_time']) . "</td></tr>";
    }
    $message_admin .= "<tr><th style='{$th_style}'>Passengers</th><td style='{$td_style}'>{$total_pax} ({$adults} Adults, {$children} Children)</td></tr>";
    $message_admin .= "<tr><th style='{$th_style}'>Total Price</th><td style='{$td_style}'><strong style='color: #C24A2D; font-size: 16px;'>" . esc_html($formatted_price) . ($is_car_booking ? ' (Vehicle Total)' : '') . "</strong></td></tr>";
    $message_admin .= "</table>";
    $message_admin .= "</div>";

    $headers = array('Content-Type: text/html; charset=UTF-8');
    wp_mail($admin_email, $subject_admin, $message_admin, $headers);

    // 2. Customer Confirmation Email
    if (is_email($customer_email)) {
        $subject_customer = ($is_car_booking ? 'Car Booking Confirmation: ' : 'Booking Confirmation: ') . ($tour_title_plain ? "{$tour_title_plain} - " : '') . $booking_ref . ' - Hoi An Travel';

        $message_customer = "<div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; color: #333;'>";
        $message_customer .= "<h2 style='{$h2_style}'>" . ($is_car_booking ? 'Car Booking Confirmation' : 'Booking Confirmation') . ($tour_title_html ? ": {$tour_title_html} ({$booking_ref})" : ": {$booking_ref}") . "</h2>";
        $message_customer .= "<p style='font-size: 15px; line-height: 1.6; color: #555;'>Dear <strong>" . esc_html($customer_name) . "</strong>,</p>";
        $message_customer .= "<p style='font-size: 15px; line-height: 1.6; color: #555;'>Thank you for choosing Hoi An Travel! We have received your booking details and our team will contact you shortly to confirm your reservation.</p>";

        $message_customer .= "<h3 style='{$h3_style}'>Your Booking Summary</h3>";
        $message_customer .= "<table style='{$table_style}'>";
        $message_customer .= "<tr><th style='{$th_style}'>{$service_label}</th><td style='{$td_style}'><strong>" . esc_html($tour->post_title) . "</strong></td></tr>";
        $message_customer .= "<tr><th style='{$th_style}'>{$option_label}</th><td style='{$td_style}'>" . esc_html($selected_option['name'] ?? '') . "</td></tr>";
        $message_customer .= "<tr><th style='{$th_style}'>Date</th><td style='{$td_style}'>" . esc_html($formatted_date) . "</td></tr>";
        if (!$is_car_booking && !empty($selected_option['starting_time'])) {
            $message_customer .= "<tr><th style='{$th_style}'>Starting Time</th><td style='{$td_style}'>" . esc_html($selected_option['starting_time']) . "</td></tr>";
        }
        $message_customer .= "<tr><th style='{$th_style}'>Passengers</th><td style='{$td_style}'>{$total_pax} ({$adults} Adults, {$children} Children)</td></tr>";
        $message_customer .= "<tr><th style='{$th_style}'>Pick-up Location</th><td style='{$td_style}'>" . esc_html($customer_pickup) . "</td></tr>";
        $message_customer .= "<tr><th style='{$th_style}'>Drop-off Location</th><td style='{$td_style}'>" . esc_html($customer_dropoff) . "</td></tr>";
        if (!empty($customer_country)) {
            $message_customer .= "<tr><th style='{$th_style}'>Country</th><td style='{$td_style}'>" . esc_html($customer_country) . "</td></tr>";
        }
        $message_customer .= "<tr><th style='{$th_style}'>Total Price</th><td style='{$td_style}'><strong style='color: #C24A2D; font-size: 16px;'>" . esc_html($formatted_price) . ($is_car_booking ? ' (Vehicle Total)' : '') . "</strong></td></tr>";
        $message_customer .= "<tr><th style='{$th_style}'>Payment Method</th><td style='{$td_style}'>" . esc_html($payment_method_label) . "</td></tr>";
        $message_customer .= "</table>";
        $message_customer .= "<p style='font-size: 15px; line-height: 1.6; color: #555;'>Thank you for your booking request! We have received your booking details and our team will contact you shortly to confirm your reservation.</p>";

        $message_customer .= "<h3 style='{$h3_style}'>Your Booking Summary</h3>";
        $message_customer .= "<table style='{$table_style}'>";
        $message_customer .= "<tr><th style='{$th_style}'>Tour</th><td style='{$td_style}'><strong>" . esc_html($tour->post_title) . "</strong></td></tr>";
        $message_customer .= "<tr><th style='{$th_style}'>Option</th><td style='{$td_style}'>" . esc_html($selected_option['name'] ?? '') . "</td></tr>";
        $message_customer .= "<tr><th style='{$th_style}'>Date</th><td style='{$td_style}'>" . esc_html($formatted_date) . "</td></tr>";
        if (!empty($selected_option['starting_time'])) {
            $message_customer .= "<tr><th style='{$th_style}'>Starting Time</th><td style='{$td_style}'>" . esc_html($selected_option['starting_time']) . "</td></tr>";
        }
        $message_customer .= "<tr><th style='{$th_style}'>Participants</th><td style='{$td_style}'>{$total_pax} ({$adults} Adults, {$children} Children)</td></tr>";
        $message_customer .= "<tr><th style='{$th_style}'>Pick-up Location</th><td style='{$td_style}'>" . esc_html($customer_pickup) . "</td></tr>";
        $message_customer .= "<tr><th style='{$th_style}'>Drop-off Location</th><td style='{$td_style}'>" . esc_html($customer_dropoff) . "</td></tr>";
        if (!empty($customer_country)) {
            $message_customer .= "<tr><th style='{$th_style}'>Country</th><td style='{$td_style}'>" . esc_html($customer_country) . "</td></tr>";
        }
        $message_customer .= "<tr><th style='{$th_style}'>Total Price</th><td style='{$td_style}'><strong style='color: #C24A2D; font-size: 16px;'>" . esc_html($formatted_price) . "</strong></td></tr>";
        $message_customer .= "<tr><th style='{$th_style}'>Payment Method</th><td style='{$td_style}'>" . esc_html($payment_method_label) . "</td></tr>";
        $message_customer .= "</table>";

        $message_customer .= "<p style='font-size: 14px; color: #888; margin-top: 30px; border-top: 1px solid #eee; padding-top: 15px;'>If you have any questions or wish to make changes, please reply directly to this email or reach us via WhatsApp.</p>";
        $message_customer .= "</div>";

        wp_mail($customer_email, $subject_customer, $message_customer, $headers);
    }

    // Clean up session transient & cookie
    delete_transient('ha_booking_' . $token);
    if (!headers_sent()) {
        $cookie_path = defined('COOKIEPATH') && COOKIEPATH ? COOKIEPATH : '/';
        $cookie_domain = defined('COOKIE_DOMAIN') ? COOKIE_DOMAIN : '';
        setcookie('ha_booking_token', '', time() - 3600, $cookie_path, $cookie_domain, is_ssl(), false);
    }

    wp_send_json_success(array(
        'message' => __('Booking submitted successfully.', 'ha'),
        'reference' => $booking_ref,
        'date' => $formatted_date,
        'payment_method' => $payment_method_label,
        'status' => __('Pending Confirmation', 'ha'),
        'country' => $customer_country,
    ));
}

