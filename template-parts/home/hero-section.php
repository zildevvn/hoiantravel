<?php

$sliders = get_field('sliders_hero_home');
?>
<?php if (!empty($sliders)): ?>
    <?php
    $slider_count = count($sliders);
    ?>
    
    <section class="ha-section hero-section">
        <div class="hero-section__sliders swiper">
            <div class="swiper-wrapper">
                <?php foreach ($sliders as $index => $slider): ?>
                    <?php $heading_tag = ($index === 0) ? 'h1' : 'h2'; ?>
                    <div class="swiper-slide hero-slider-item" data-title="<?= esc_attr($slider['title'] ?? '') ?>">
                        <div class="hero-slider-item__bg">
                            <img src="<?= $slider['image']['url'] ?>" alt="<?= $slider['image']['alt'] ?>" fetchpriority="high" loading="eager" decoding="async" 
                                width="1920" height="1200"
                            />
                        </div>
                        <div class="container">
                            <div class="hero-slider-item__content">
                                <<?= $heading_tag ?> class="h1"><?= $slider['heading'] ?></<?= $heading_tag ?>>
                                <p><?= $slider['desc'] ?></p>
                                <div class="hero-slider-item__action d-flex align-items-center gap-3 flex-wrap">
                                    <button type="button"
                                        class="ha-button"
                                        data-ha-modal-open="ha-tours-booking-modal"
                                        aria-haspopup="dialog">
                                        <?php esc_html_e('Book Now', 'hoiantravel'); ?>
                                        <span aria-hidden="true"><?php echo ha_svg_icon('arrow_next'); ?></span>
                                    </button>

                                    <?php if (!empty($slider['button']['url']) && !empty($slider['button']['title'])):
                                        $btn_target = !empty($slider['button']['target']) ? $slider['button']['target'] : '_self';
                                        $btn_rel    = ($btn_target === '_blank') ? ' rel="noopener noreferrer"' : '';
                                    ?>
                                        <a href="<?php echo esc_url($slider['button']['url']); ?>"
                                        target="<?php echo esc_attr($btn_target); ?>"<?php echo $btn_rel; ?>
                                        class="ha-button ha-button--outline">
                                            <?php echo esc_html($slider['button']['title']); ?>
                                            <span aria-hidden="true"><?php echo ha_svg_icon('arrow_next'); ?></span>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if ($slider_count > 1): ?>
                <div class="hero-slider-controls">
                    <div class="hero-slider-controls__inner">
                        <!-- Left: Slide Information -->
                        <div class="hero-slider-controls__info">
                            <div class="hero-slider-controls__counter">
                                <span class="hero-slider-controls__current">01</span>
                                <span class="hero-slider-controls__sep">/</span>
                                <span class="hero-slider-controls__total"><?= sprintf('%02d', $slider_count) ?></span>
                            </div>
                            <div class="hero-slider-controls__title"><?= esc_html($sliders[0]['title'] ?? '') ?></div>
                        </div>

                        <!-- Center: Segmented Progress -->
                        <div class="hero-slider-controls__progress" role="group" aria-label="<?php esc_attr_e('Slide progress', 'hoiantravel'); ?>">
                            <?php for ($i = 0; $i < $slider_count; $i++): ?>
                                <button type="button" class="hero-slider-progress-segment <?= $i === 0 ? 'is-active' : '' ?>"
                                    data-index="<?= $i ?>"
                                    aria-label="<?= esc_attr(sprintf(__('Go to slide %d', 'hoiantravel'), $i + 1)) ?>"
                                    <?= $i === 0 ? 'aria-current="true"' : '' ?>>
                                    <span class="hero-slider-progress-segment__fill" aria-hidden="true"></span>
                                </button>
                            <?php endfor; ?>
                        </div>

                        <!-- Right: Navigation -->
                        <div class="hero-slider-controls__nav">
                            <button type="button" class="hero-slider-nav-btn hero-slider-nav-btn--prev"
                                aria-label="Previous slide">
                                <?php echo ha_svg_icon('arrow_prev'); ?>
                            </button>
                            <button type="button" class="hero-slider-nav-btn hero-slider-nav-btn--next" aria-label="Next slide">
                                <?php echo ha_svg_icon('arrow_next'); ?>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <?php
    if (function_exists('ha_register_booking_modal')) {
        ha_register_booking_modal('ha-tours-booking-modal', __('Book Tour Now', 'hoiantravel'), 1);
    }
    ?>
<?php endif; ?>