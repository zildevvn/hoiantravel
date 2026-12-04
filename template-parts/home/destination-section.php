<?php
$heading = get_field('heading_destination_home');
$badge = get_field('badge_destination_home');
$button = get_field('btn_destination_home');
$desc = get_field('desc_destination_home');
$action = get_field('action_destination_home');
$list_destinations = get_field('list_destination_home');



$args = [
    'taxonomy' => 'tour_locations',
    'hide_empty' => false,
];

if (!empty($list_destinations)) {
    $args['include'] = $list_destinations;
    $args['orderby'] = 'include';
}

$terms = get_terms($args);
?>
<?php if (!is_wp_error($terms) && !empty($terms)): ?>
    <section class="ha-section destination-section" id="destination-hub-section">
        <div aria-hidden="true" class="destination-section__ambient">
            <div class="destination-section__ribbon"
                style="background: linear-gradient(90deg, rgb(30, 77, 72), rgb(223, 161, 40), rgb(30, 77, 72));">
                <?php echo ha_svg_icon('indochine-ribbon'); ?>
            </div>

            <div class="destination-section__vignette" style="box-shadow: rgba(36, 28, 26, 0.06) 0px 0px 100px inset;">
            </div>
            <?php echo ha_svg_icon('destination-lanterns'); ?>
            <div class="destination-section__watermark">
                <?php echo ha_svg_icon('chua-cau-bridge'); ?>
            </div>
        </div>

        <div class="container">
            <div class="destination-section__intro">
                <?php if (!empty($badge)): ?>
                    <div class="ha-badge">
                        <span class="ha-badge__icon" aria-hidden="true"><?php echo ha_svg_icon('location'); ?></span>
                        <span class="ha-badge__text"><?= $badge ?></span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($heading)): ?>
                    <h2> <?= $heading ?> </h2>
                <?php endif; ?>

                <?php if (!empty($desc)): ?>
                    <p class="mt-3">
                        <?= $desc ?>
                    </p>
                <?php endif; ?>
            </div>

            <?php
            $first_term = $terms[0];

            // Determine initial preview image: use first term with a valid image if available
            $first_image_url = '';
            $first_image_alt = '';
            foreach ($terms as $t) {
                $img = function_exists('get_field') ? get_field('image', $t) : null;

                // echo "<pre>";
                // echo print_r($img);
                // echo "</pre>";
        
                // echo "<br/>";
                // echo $img['alt'];
        

                $url = '';
                if (is_array($img)) {
                    $url = !empty($img['sizes']['large'])
                        ? $img['sizes']['large']
                        : (!empty($img['url']) ? $img['url'] : '');
                    // echo $img['sizes']['large'];
                    // echo "th1";
                } elseif (is_numeric($img)) {
                    $url = wp_get_attachment_image_url((int) $img, 'full');
                    echo "th2";
                } elseif (is_string($img)) {
                    $url = $img;
                }
                if (!empty($url)) {
                    $first_image_url = $url;
                    $first_image_alt = $img['alt'];
                    // echo "<br/>";
                    // echo $first_image_alt;
                    // echo "<br/>";
                    // echo $first_image_url;
                    // echo "th3";
                    break;
                }
            }

            if (empty($first_image_url)) {
                $first_image_url = 'https://lh3.googleusercontent.com/aida/AEtjO1XOa-2n3kfHFEN18NvbixXY_CUXbTZlchtFKuZ-Ja-QQ9mUlW2KQxBaqTTzcly6J6Kv57UarQeCKZRgofffJ957OZjFM3TMVs_1j37Mm1oaIjqFNoaTOfnd_CXU_znxbClN4kyX5ukJCniJpfQu3QFFgkldP4Crk4CxGZWb5phrVKjGnJ7JRoCTV8uTpRJlt6A6ZrfqlH3-y-qfPv8v6SAa50PlKEajY7gKOfJkrQ';
            }

            $first_custom_link = function_exists('get_field') ? get_field('custom_link_page', $first_term) : '';
            $first_term_link = !empty($first_custom_link) ? $first_custom_link : get_term_link($first_term);
            if (is_wp_error($first_term_link)) {
                $first_term_link = '#';
            }

            $first_tour_count = isset($first_term->count) ? (int) $first_term->count : 0;
            $first_badge_text = sprintf(_n('%d TOUR', '%d TOURS', $first_tour_count, 'hoiantravel'), $first_tour_count);
            $first_cta_text = $first_tour_count > 0
                ? sprintf(__('Browse all %d private & small group itineraries →', 'hoiantravel'), $first_tour_count)
                : __('Browse all private & small group itineraries →', 'hoiantravel');
            ?>

            <!-- 2-COLUMN EDITORIAL & SHOWCASE GRID -->
            <div class="destination-section__grid">
                <!-- LEFT COLUMN: The Editorial Destination List -->
                <div class="destination-section__list" id="destinations-editorial-list" role="tablist"
                    aria-orientation="vertical" aria-label="<?php esc_attr_e('Destinations List', 'hoiantravel'); ?>">
                    <?php foreach ($terms as $index => $term): ?>
                        <?php
                        $is_active = ($index === 0);

                        $term_image = function_exists('get_field') ? get_field('image', $term) : null;
                        $term_image_url = '';
                        if (is_array($term_image)) {
                            $term_image_url = !empty($term_image['url']) ? $term_image['url'] : (!empty($term_image['sizes']['large']) ? $term_image['sizes']['large'] : '');
                        } elseif (is_numeric($term_image)) {
                            $term_image_url = wp_get_attachment_image_url((int) $term_image, 'full');
                        } elseif (is_string($term_image)) {
                            $term_image_url = $term_image;
                        }

                        $custom_link = function_exists('get_field') ? get_field('custom_link_page', $term) : '';
                        $term_link = !empty($custom_link) ? $custom_link : get_term_link($term);
                        if (is_wp_error($term_link)) {
                            $term_link = '#';
                        }

                        $tour_count = isset($term->count) ? (int) $term->count : 0;
                        $tours_badge = sprintf(_n('%d Tour Available', '%d Tours Available', $tour_count, 'hoiantravel'), $tour_count);
                        $preview_badge = sprintf(_n('%d TOUR', '%d TOURS', $tour_count, 'hoiantravel'), $tour_count);
                        $cta_text = $tour_count > 0
                            ? sprintf(__('Browse all %d private & small group itineraries →', 'hoiantravel'), $tour_count)
                            : __('Browse all private & small group itineraries →', 'hoiantravel');
                        ?>
                        <div class="destination-row <?= $is_active ? 'active is-active' : '' ?>"
                            id="destination-tab-<?= esc_attr($term->term_id) ?>" data-term-id="<?= esc_attr($term->term_id) ?>"
                            data-dest="<?= esc_attr($term->slug) ?>" data-image="<?= esc_url($term_image_url) ?>"
                            data-title="<?= esc_attr($term->name) ?>" data-desc="<?= esc_attr($term->description) ?>"
                            data-badge="<?= esc_attr($preview_badge) ?>" data-cta="<?= esc_attr($cta_text) ?>"
                            data-link="<?= esc_url($term_link) ?>" tabindex="<?= $is_active ? '0' : '-1' ?>" role="tab"
                            aria-selected="<?= $is_active ? 'true' : 'false' ?>" aria-label="<?= esc_attr($term->name) ?>"
                            aria-controls="destination-preview-card">
                            <div class="dest-info">
                                <span class="dest-number"><?= esc_html(str_pad($index + 1, 2, '0', STR_PAD_LEFT)) ?></span>
                                <div class="dest-content">
                                    <h3 class="dest-title h4"><?= esc_html($term->name) ?></h3>
                                </div>
                            </div>
                            <div class="dest-meta">
                                <span class="dest-badge"><?= esc_html($tours_badge) ?></span>
                                <a href="<?= esc_url($first_term_link) ?>" class="dest-arrow"
                                    aria-label="read more <?= esc_attr($term->name) ?>">
                                    <?php echo ha_svg_icon('dest-arrow'); ?>
                                </a>

                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- RIGHT COLUMN: High-Resolution Showcase Card -->
                <div class="destination-section__preview">
                    <div class="destination-preview-card" id="destination-preview-card" role="tabpanel"
                        aria-labelledby="destination-tab-<?= esc_attr($first_term->term_id) ?>" tabindex="0">
                        <img alt="<?= esc_attr($first_image_alt) ?>" class="destination-preview-card__image"
                            id="preview-image" src="<?= esc_url($first_image_url) ?>" />
                        <div class="destination-preview-card__overlay"></div>
                        <!-- Top Badges -->
                        <div class="destination-preview-card__badges">
                            <span class="destination-preview-card__badge-count"
                                id="preview-badge"><?= esc_html($first_badge_text) ?></span>
                        </div>
                        <!-- Bottom Content -->
                        <div class="destination-preview-card__content">
                            <h3 class="destination-preview-card__title h4" id="preview-title">
                                <?= esc_html($first_term->name) ?>
                            </h3>

                            <a class="destination-preview-card__cta" href="<?= esc_url($first_term_link) ?>"
                                id="preview-cta">
                                <?= esc_html($first_cta_text) ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>


            <!-- BOTTOM INVITATION BAR: LUXURY CONCIERGE & CUSTOM ITINERARY -->
            <div class="destination-section__invitation">
                <div class="destination-section__invitation-box">
                    <!-- Left Content: Icon Accent + Question & Description -->
                    <div class="destination-section__invitation-content">
                        <div class="destination-section__invitation-icon" aria-hidden="true">
                            <?php echo ha_svg_icon('feature-compass'); ?>
                        </div>
                        <div class="destination-section__invitation-text">
                            <?php
                            $action_title = "Can't find your exact spot?";
                            $action_desc = "Our local travel concierges craft bespoke private itineraries tailored to your schedule and personal style.";

                            if (!empty($action)) {
                                $clean_action = trim(wp_strip_all_tags($action));
                                if (strpos($clean_action, '?') !== false) {
                                    $parts = explode('?', $clean_action, 2);
                                    $action_title = trim($parts[0]) . '?';
                                    $action_desc = trim($parts[1]);
                                } elseif (strpos($clean_action, "\n") !== false) {
                                    $parts = explode("\n", $clean_action, 2);
                                    $action_title = trim($parts[0]);
                                    $action_desc = trim($parts[1]);
                                } else {
                                    $action_title = $clean_action;
                                    $action_desc = '';
                                }
                            }
                            ?>
                            <h3 class="destination-section__invitation-title">
                                <?= esc_html($action_title); ?>
                            </h3>
                            <?php if (!empty($action_desc)): ?>
                                <p class="destination-section__invitation-desc">
                                    <?= esc_html($action_desc); ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Right Content: CTA Button -->
                    <?php if (!empty($button)): ?>
                        <div class="destination-section__invitation-action">
                            <a href="<?= esc_url($button['url'] ?? '#'); ?>"
                                target="<?= esc_attr(!empty($button['target']) ? $button['target'] : '_self'); ?>"
                                class="ha-button">
                                <?= esc_html($button['title'] ?? 'Request a Custom Itinerary'); ?>
                                <?php echo ha_svg_icon('arrow_next'); ?>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>