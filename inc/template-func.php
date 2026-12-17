<?php

function ha_breadcrumbs($title)
{
    ?>
    <nav class="ha-breadcrumbs d-inline-flex align-items-center mb-0"
        aria-label="<?php esc_attr_e('Breadcrumbs', 'hoiantravel'); ?>">
        <a href="<?= esc_url(home_url('/')); ?>" class="ha-breadcrumbs__link">
            <span class="ha-breadcrumbs__icon" aria-hidden="true"><?= ha_svg_icon('home'); ?></span>
            <span>Home</span>
        </a>
        <span class="ha-breadcrumbs__sep" aria-hidden="true">
            <?= ha_svg_icon('chevrons-right'); ?>
        </span>

        <?php if (is_singular('tours') || is_tax('tour_cats') || is_tax('tour_locations')): ?>
            <a href="<?= esc_url(home_url('/hoi-an-tours/')); ?>" class="ha-breadcrumbs__link">Tours</a>
            <span class="ha-breadcrumbs__sep" aria-hidden="true">
                <?= ha_svg_icon('chevrons-right'); ?>
            </span>
        <?php endif; ?>

        <?php if (is_singular('cars')): ?>
            <a href="<?= esc_url(home_url('/hoi-an-car-rental/')); ?>" class="ha-breadcrumbs__link">Cars</a>
            <span class="ha-breadcrumbs__sep" aria-hidden="true">
                <?= ha_svg_icon('chevrons-right'); ?>
            </span>
        <?php endif; ?>

        <?php if (is_singular('post') || is_category() || is_tag()): ?>
            <a href="<?= esc_url(home_url('/hoi-an-travel-guide/')); ?>" class="ha-breadcrumbs__link">Blog</a>
            <span class="ha-breadcrumbs__sep" aria-hidden="true">
                <?= ha_svg_icon('chevrons-right'); ?>
            </span>
        <?php endif; ?>

        <span class="ha-breadcrumbs__current"><?= esc_html($title); ?></span>
    </nav>
<?php }

function ha_hero_section_shared($title = '', $image = '', $desc = '', $alt = '', $cta = [])
{
    $has_image = !empty($image);
    ?>
    <section
        class="ha-section hero-section-shared<?= $has_image ? ' hero-section-shared--has-image' : ' hero-section-shared--no-image'; ?>">
        <div class="ha-section__bg hero-section-shared__bg">
            <?php if ($has_image): ?>
                <img src="<?= esc_url($image); ?>" alt="<?= esc_attr($alt); ?>" loading="eager" />
            <?php else: ?>
                <div class="hero-section-shared__fallback-pattern" aria-hidden="true">
                    <?= ha_svg_icon('about-watermark'); ?>
                </div>
            <?php endif; ?>
            <div class="hero-section-shared__overlay"></div>
            <div class="hero-section-shared__glow"></div>
        </div>

        <div class="container hero-section-shared__container">
            <div class="hero-section-shared__box">
                <div class="hero-section-shared__breadcrumbs-wrap">
                    <?php ha_breadcrumbs($title); ?>
                </div>

                <h1 class="ha-heading hero-section-shared__title">
                    <?= esc_html($title); ?>
                </h1>

                <?php if (!empty($desc)): ?>
                    <div class="hero-section-shared__desc">
                        <?= wp_kses_post($desc); ?>
                    </div>
                <?php endif; ?>

                <?php if (is_singular('post')): ?>
                    <div class="hero-section-shared__ratings">
                        <?php if (function_exists('kk_star_ratings')): ?>
                            <?= kk_star_ratings(); ?>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($cta) && is_array($cta) && !empty($cta['text'])): ?>
                    <div class="hero-section-shared__actions">
                        <?php if (!empty($cta['modal_id'])): ?>
                        <button type="button"
                                class="ha-button hero-section-shared__cta"
                                data-ha-modal-open="<?= esc_attr($cta['modal_id']); ?>"
                                aria-haspopup="dialog">
                            <?= esc_html($cta['text']); ?>
                            <span aria-hidden="true"><?= ha_svg_icon('arrow-right'); ?></span>
                        </button>
                        <?php elseif (!empty($cta['url'])): ?>
                            <a href="<?= esc_url($cta['url']); ?>"
                               class="ha-button hero-section-shared__cta"
                               <?php if (!empty($cta['target'])): ?>target="<?= esc_attr($cta['target']); ?>"<?php endif; ?>>
                                <?= esc_html($cta['text']); ?>
                                <?= ha_svg_icon('arrow-right'); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="hero-section-shared__ribbon" aria-hidden="true">
            <?= ha_svg_icon('indochine-ribbon'); ?>
        </div>
    </section>
<?php }

if (!function_exists('vm_breadcrumbs')) {
    function vm_breadcrumbs($title)
    {
        ha_breadcrumbs($title);
    }
}

if (!function_exists('vm_hero_section_shared')) {
    function vm_hero_section_shared($title = '', $image = '', $desc = '')
    {
        ha_hero_section_shared($title, $image, $desc);
    }
}


if (!function_exists('vm_breadcrumbs')) {
    function vm_breadcrumbs($title)
    {
        ha_breadcrumbs($title);
    }
}

if (!function_exists('vm_hero_section_shared')) {
    function vm_hero_section_shared($title = '', $image = '', $desc = '')
    {
        ha_hero_section_shared($title, $image, $desc);
    }
}

function ha_item_tour()
{
    $post_id = get_the_ID();

    $tour_types = ($post_id && get_post_type($post_id) === 'tours') ? get_the_terms($post_id, 'tour_type') : [];
    $type_names = (!empty($tour_types) && !is_wp_error($tour_types))
        ? array_unique(array_filter(array_map('trim', wp_list_pluck($tour_types, 'name'))))
        : [];
    $type_label = !empty($type_names) ? implode(', ', $type_names) : '';

    $tour_locs = $post_id ? get_the_terms($post_id, 'tour_locations') : [];
    $loc_name = (!empty($tour_locs) && !is_wp_error($tour_locs)) ? implode(', ', wp_list_pluck($tour_locs, 'name')) : '';
    $price = get_field('price_tour');
    $currency = function_exists('ha_get_currency') ? ha_get_currency() : get_field('currency', 'option');
    $has_valid_price = !empty($price) && (!is_numeric($price) || (float) $price > 0);
    $formatted_price = $has_valid_price ? ha_format_price($price, $currency) : ha_format_price('', $currency);

    $thumb_url = get_the_post_thumbnail_url(get_the_ID(), 'large');
    if (empty($thumb_url)) {
        $upload_dir = wp_upload_dir();
        $fallback_rel = '/2026/11/feature-hoi-an-tour-1024x683.webp';
        if (!empty($upload_dir['basedir']) && file_exists($upload_dir['basedir'] . $fallback_rel)) {
            $thumb_url = $upload_dir['baseurl'] . $fallback_rel;
        }
    }

    ?>
    <a href="<?= the_permalink(); ?>" class="tour-card" aria-label="read more <?php the_title() ?>">

        <div class="tour-card__media">
            <?php if (!empty($thumb_url)): ?>
                <img src="<?= esc_url($thumb_url); ?>" alt="<?= esc_attr('image for ' . get_the_title()); ?>"
                    class="tour-card__img" width="380" height="260" loading="lazy" />
            <?php endif; ?>

            <?php if ($type_label !== ''): ?>
                <div class="tour-card__duration"><?= esc_html($type_label); ?></div>
            <?php endif; ?>
        </div>

        <?php
        // Rating data: same post meta source as kk-star-ratings (count_default / ratings_default),
        // falling back to the legacy keys overridden in inc/hooks.php.
        $kk_count = (int) get_post_meta(get_the_ID(), '_kksr_count_default', true);
        $kk_ratings = (float) get_post_meta(get_the_ID(), '_kksr_ratings_default', true);
        if ($kk_count <= 0) {
            $kk_count = (int) get_post_meta(get_the_ID(), '_kksr_casts', true);
            $kk_ratings = (float) get_post_meta(get_the_ID(), '_kksr_ratings', true);
        }
        $kk_score = $kk_count > 0 ? round(min($kk_ratings / $kk_count, 5), 1, PHP_ROUND_HALF_DOWN) : 0;
        ?>
        <div class="tour-card__body">
            <div>
                <div class="tour-card__meta">
                    <span class="tour-card__location">
                        <?php if (!empty($loc_name)): ?>
                            <?php echo ha_svg_icon('location'); ?>
                            <span class="tour-card__location-text"><?= esc_html($loc_name); ?></span>
                        <?php endif; ?>
                    </span>
                    <?php if ($kk_count > 0): ?>
                        <span class="tour-card__rating">
                            <span class="tour-card__rating-star" aria-hidden="true">★</span>
                            <span class="tour-card__rating-score"><?= esc_html($kk_score); ?>/5</span>
                            <span class="tour-card__rating-count">(<?= esc_html(number_format_i18n($kk_count)); ?>)</span>
                        </span>
                    <?php endif; ?>
                </div>
                <h3 class="tour-card__title h5">
                    <?php the_title() ?>
                </h3>
                <div class="tour-card__highlights">
                    <span class="tour-card__highlight-item">
                        <?php echo ha_svg_icon('guide'); ?>
                        <span>English Guide</span>
                    </span>
                    <span class="tour-card__highlight-item">
                        <?php echo ha_svg_icon('pickup'); ?>
                        <span>Pickup Incl.</span>
                    </span>
                </div>
            </div>

            <div class="tour-card__footer">
                <div class="tour-card__price-box">
                    <?php if ($has_valid_price): ?>
                        <span class="tour-card__price-label">From</span>
                    <?php endif; ?>
                    <span class="tour-card__price-val"><?= esc_html($formatted_price); ?></span>
                </div>
                <button class="ha-button" type="button">
                    Book Tour
                    <?php echo ha_svg_icon('arrow_next'); ?>
                </button>
            </div>
        </div>
    </a>
    <?php
}

if (!function_exists('vm_item_tour')) {
    function vm_item_tour($wrapper_class = '')
    {
        ha_item_tour();
    }
}


function ha_item_car()
{
    $location = get_field('location_car');
    $time = get_field('time_car');
    $price = get_field('price_car');
    $pick_up = get_field('pick_up_car');
    $currency = get_field('currency', 'option');
    $route_display = !empty($location) ? preg_replace('/\s*[-–—]\s*/u', ' ➔ ', $location) : '';

    ?>
    <a href="<?= the_permalink(); ?>" class="car-card" aria-label="read more <?php the_title() ?>">

        <div>
            <div class="car-card__media">
                <img src="<?= get_the_post_thumbnail_url(); ?>" alt="image for <?= the_title(); ?>" width="380"
                    height="260" />

                <div class="car-card__duration">
                    <?= $time; ?>
                </div>
            </div>

            <?php if (!empty($route_display)): ?>
                <div class="car-card__route-wrap">
                    <span class="car-card__route"><?= esc_html($route_display); ?></span>
                </div>
            <?php endif; ?>

            <h3 class="car-card__title h5">
                <?php the_title() ?>
            </h3>

            <div class="car-card__specs">
                <div class="car-card__spec-item" title="Modern Fleet (Sedan, SUV &amp; Van)">
                    <?= ha_svg_icon('car'); ?>
                    <span>Modern Fleet (Sedan, SUV &amp; Van)</span>
                </div>
                <div class="car-card__spec-item"
                    title="<?= !empty($pick_up) ? esc_attr($pick_up) : 'Door-to-Door Service'; ?>">
                    <?= ha_svg_icon('door'); ?>
                    <span><?= !empty($pick_up) ? esc_html($pick_up) : 'Door-to-Door Service'; ?></span>
                </div>
                <div class="car-card__spec-item" title="English-Speaking Driver">
                    <?= ha_svg_icon('guide'); ?>
                    <span>English-Speaking Driver</span>
                </div>
                <div class="car-card__spec-item" title="Free Cold Water &amp; Wi-Fi">
                    <?= ha_svg_icon('wifi'); ?>
                    <span>Free Cold Water &amp; Wi-Fi</span>
                </div>
            </div>
        </div>

        <div class="car-card__footer">
            <div class="car-card__price-box">
                <span class="car-card__price-label">From</span>
                <span class="car-card__price-val">
                    <?= esc_html(ha_format_price($price, $currency)); ?>
                </span>
            </div>
            <button class="ha-button" type="button">

                Book Car
                <?= ha_svg_icon('arrow-right'); ?>
            </button>
        </div>
    </a>
<?php }

function ha_item_post($post_id = null)
{
    $post_id = $post_id ? $post_id : get_the_ID();
    if (!$post_id) {
        return;
    }

    $permalink = get_permalink($post_id);
    $title = get_the_title($post_id);

    $thumb_url = has_post_thumbnail($post_id)
        ? get_the_post_thumbnail_url($post_id, 'large')
        : '';

    if (empty($thumb_url)) {
        $thumb_url = 'https://lh3.googleusercontent.com/aida/AEtjO1XOa-2n3kfHFEN18NvbixXY_CUXbTZlchtFKuZ-Ja-QQ9mUlW2KQxBaqTTzcly6J6Kv57UarQeCKZRgofffJ957OZjFM3TMVs_1j37Mm1oaIjqFNoaTOfnd_CXU_znxbClN4kyX5ukJCniJpfQu3QFFgkldP4Crk4CxGZWb5phrVKjGnJ7JRoCTV8uTpRJlt6A6ZrfqlH3-y-qfPv8v6SAa50PlKEajY7gKOfJkrQ';
    }

    $categories = get_the_category($post_id);
    $category = (!empty($categories) && !is_wp_error($categories)) ? $categories[0] : null;
    $cat_name = $category ? $category->name : __('Travel Insights', 'hoiantravel');
    $cat_link = $category ? get_category_link($category->term_id) : '#';

    $date_formatted = get_the_date('M j, Y', $post_id);
    $date_iso = get_the_date('c', $post_id);

    $author_id = get_post_field('post_author', $post_id);
    $author_name = get_the_author_meta('display_name', $author_id) ?: __('Hoi An Insider', 'hoiantravel');
    $author_link = get_author_posts_url($author_id);
    ?>
    <article <?php post_class('ha-post-card', $post_id); ?>>
        <div class="ha-post-card__media-wrap">
            <a href="<?= esc_url($permalink); ?>" class="ha-post-card__media" tabindex="-1" aria-hidden="true">
                <img src="<?= esc_url($thumb_url); ?>" alt="<?= esc_attr($title); ?>" loading="lazy" width="400"
                    height="250" />
                <span class="ha-post-card__overlay" aria-hidden="true"></span>
            </a>

            <?php if (!empty($cat_name)): ?>
                <a href="<?= esc_url($cat_link); ?>" class="ha-post-card__badge">
                    <?= esc_html($cat_name); ?>
                </a>
            <?php endif; ?>
        </div>

        <div class="ha-post-card__body">
            <h3 class="ha-post-card__title h5">
                <a href="<?= esc_url($permalink); ?>" title="<?= esc_attr($title); ?>">
                    <?= esc_html($title); ?>
                </a>
            </h3>

            <div class="ha-post-card__divider" aria-hidden="true"></div>

            <div class="ha-post-card__meta">
                <div class="ha-post-card__meta-item ha-post-card__meta-item--date">
                    <span class="ha-post-card__meta-icon" aria-hidden="true">
                        <?= ha_svg_icon('calendar'); ?>
                    </span>
                    <time datetime="<?= esc_attr($date_iso); ?>" class="ha-post-card__meta-text">
                        <?= esc_html($date_formatted); ?>
                    </time>
                </div>

                <span class="ha-post-card__meta-separator" aria-hidden="true"></span>

                <div class="ha-post-card__meta-item ha-post-card__meta-item--author">
                    <span class="ha-post-card__meta-icon" aria-hidden="true">
                        <?= ha_svg_icon('user'); ?>
                    </span>
                    <a href="<?= esc_url($author_link); ?>" class="ha-post-card__meta-text">
                        <?= esc_html($author_name); ?>
                    </a>
                </div>
            </div>

            <div class="ha-post-card__action">
                <a href="<?= esc_url($permalink); ?>" class="ha-post-card__read-more ha-button"
                    aria-label="<?= esc_attr(sprintf(__('Read more about %s', 'hoiantravel'), $title)); ?>">
                    <?= esc_html__('Read More', 'hoiantravel'); ?>
                    <?= ha_svg_icon('arrow-right'); ?>
                </a>
            </div>
        </div>
    </article>
    <?php
}

if (!function_exists('ha_post_item')) {
    function ha_post_item($post_id = null)
    {
        ha_item_post($post_id);
    }
}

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

/**
 * Render valid FAQPage JSON-LD schema from an ACF FAQ repeater array.
 *
 * @param array  $faqs         Array of FAQ items with 'question' and 'answer' keys.
 * @param string $question_key Key name for question text.
 * @param string $answer_key   Key name for answer HTML/text.
 * @return void
 */
function ha_render_faq_schema($faqs, $question_key = 'question', $answer_key = 'answer')
{
    if (empty($faqs) || !is_array($faqs)) {
        return;
    }

    $entities = [];
    foreach ($faqs as $item) {
        if (!is_array($item)) {
            continue;
        }
        $q = isset($item[$question_key]) ? trim(wp_strip_all_tags((string) $item[$question_key])) : '';
        $a = isset($item[$answer_key]) ? trim(wp_kses_post((string) $item[$answer_key])) : '';

        if ($q === '' || trim(wp_strip_all_tags($a)) === '') {
            continue;
        }

        $entities[] = [
            '@type'          => 'Question',
            'name'           => $q,
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text'  => $a,
            ],
        ];
    }

    if (empty($entities)) {
        return;
    }

    $schema = [
        '@context'   => 'https://schema.org',
        '@type'      => 'FAQPage',
        'mainEntity' => $entities,
    ];

    echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
}

/**
 * Register a Gravity Forms booking modal to be rendered once in wp_footer.
 *
 * @param string $modal_id Unique HTML ID for the modal.
 * @param string $title    Modal header title.
 * @param int    $gf_id    Gravity Forms ID.
 * @return array
 */
function ha_booking_modal_registry($register = null)
{
    static $modals = [];
    if (is_array($register) && !empty($register['id']) && !empty($register['gf_id'])) {
        $modals[$register['id']] = $register;
    }
    return $modals;
}

/**
 * Helper to register a shared booking modal from any template part.
 *
 * @param string $modal_id Unique modal DOM ID.
 * @param string $title    Modal heading text.
 * @param int    $gf_id    Gravity Forms ID.
 * @return void
 */
function ha_register_booking_modal($modal_id, $title, $gf_id)
{
    ha_booking_modal_registry([
        'id'    => sanitize_key($modal_id),
        'title' => (string) $title,
        'gf_id' => absint($gf_id),
    ]);
}

/**
 * Render all registered booking modals once at the end of <body>.
 *
 * @return void
 */
function ha_render_registered_booking_modals()
{
    $modals = ha_booking_modal_registry();
    if (empty($modals)) {
        return;
    }

    foreach ($modals as $modal) {
        $modal_id = $modal['id'];
        $title    = $modal['title'];
        $gf_id    = $modal['gf_id'];
        ?>
        <div id="<?= esc_attr($modal_id); ?>" class="ha-booking-modal" role="dialog" aria-modal="true"
            aria-labelledby="<?= esc_attr($modal_id); ?>-title" aria-hidden="true" hidden>
            <div class="ha-booking-modal__backdrop" data-ha-modal-close></div>
            <div class="ha-booking-modal__dialog">
                <div class="ha-booking-modal__header">
                    <h3 id="<?= esc_attr($modal_id); ?>-title" class="ha-booking-modal__title">
                        <?= esc_html($title); ?>
                    </h3>
                    <button type="button" id="<?= esc_attr($modal_id); ?>-close" class="ha-booking-modal__close"
                        aria-label="<?php esc_attr_e('Close modal', 'hoiantravel'); ?>" data-ha-modal-close>&times;</button>
                </div>
                <div class="ha-booking-modal__body">
                    <?= do_shortcode(sprintf('[gravityform id="%d" title="false" description="false" ajax="true"]', $gf_id)); ?>
                </div>
            </div>
        </div>
        <?php
    }
}
add_action('wp_footer', 'ha_render_registered_booking_modals', 20);