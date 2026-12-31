<?php
/**
 * Empty Search State Template Part
 *
 * Shared between search.php and AJAX search tab filtering.
 *
 * @package hoiantravel
 */

$search_query = isset($args['search_query']) ? trim((string) $args['search_query']) : trim(get_search_query());
$current_type = isset($args['current_type']) ? sanitize_key((string) $args['current_type']) : 'all';
$all_count    = isset($args['all_count']) ? (int) $args['all_count'] : 0;

$type_labels = [
	'tours' => __('Tours', 'hoiantravel'),
	'cars'  => __('Private Cars', 'hoiantravel'),
	'post'  => __('Articles', 'hoiantravel'),
];
$is_filtered_empty = ($search_query !== '' && $current_type !== 'all' && $all_count > 0 && isset($type_labels[$current_type]));
$all_results_url   = add_query_arg(['s' => $search_query], home_url('/'));

$popular_searches = [
	__('My Son Sanctuary', 'hoiantravel'),
	__('Ba Na Hills', 'hoiantravel'),
	__('Hue Imperial City', 'hoiantravel'),
	__('Private Car', 'hoiantravel'),
	__('Basket Boat', 'hoiantravel'),
	__('Cooking Class', 'hoiantravel'),
];
?>
<div class="search-empty-state">
	<div class="search-empty-state__card">
		<div class="search-empty-state__content">
			<div class="search-empty-state__icon" aria-hidden="true">
				<?= ha_svg_icon('search-empty'); ?>
			</div>

			<?php if ($is_filtered_empty): ?>
				<h2 class="ha-heading search-empty-state__title">
					<?php
					printf(
						esc_html__('No %s Found for Your Search', 'hoiantravel'),
						esc_html($type_labels[$current_type])
					);
					?>
				</h2>
				<p class="search-empty-state__desc">
					<?php
					printf(
						esc_html__('There are no matching %1$s for', 'hoiantravel'),
						esc_html(strtolower($type_labels[$current_type]))
					);
					?>
					<span class="search-empty-state__keyword">&ldquo;<?php echo esc_html($search_query); ?>&rdquo;</span>.
				</p>
				<p class="search-empty-state__subdesc">
					<?php
					printf(
						esc_html__('However, we found %s matching result(s) in other categories.', 'hoiantravel'),
						'<strong>' . esc_html(number_format_i18n($all_count)) . '</strong>'
					);
					?>
				</p>

				<div class="search-empty-state__actions">
					<a href="<?php echo esc_url($all_results_url); ?>"
						class="ha-button ha-search-empty-view-all"
						data-search-type="all">
						<?= ha_svg_icon('search-icon'); ?>
						<span>
							<?php
							printf(
								esc_html__('View All %s Results', 'hoiantravel'),
								esc_html(number_format_i18n($all_count))
							);
							?>
						</span>
					</a>
				</div>
			<?php else: ?>
				<?php if (!empty($search_query)): ?>
					<h2 class="ha-heading search-empty-state__title">
						<?php esc_html_e('No Matching Results Found', 'hoiantravel'); ?>
					</h2>
					<p class="search-empty-state__desc">
						<?php esc_html_e("We couldn't find any tours, transfers, or articles matching", 'hoiantravel'); ?>
						<span class="search-empty-state__keyword">&ldquo;<?php echo esc_html($search_query); ?>&rdquo;</span>.
					</p>
					<p class="search-empty-state__subdesc">
						<?php esc_html_e('Please check your spelling, try a broader destination keyword, or pick a popular search below.', 'hoiantravel'); ?>
					</p>
				<?php else: ?>
					<h2 class="ha-heading search-empty-state__title">
						<?php esc_html_e('Discover Hoi An & Central Vietnam', 'hoiantravel'); ?>
					</h2>
					<p class="search-empty-state__desc">
						<?php esc_html_e('Enter a keyword to search across our handcrafted tours, private car transfers, and local travel guides.', 'hoiantravel'); ?>
					</p>
				<?php endif; ?>

				<!-- Inline Retry Search Form inside Empty State -->
				<div class="search-empty-state__retry-form">
					<form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" class="modern-search-form modern-search-form--light">
						<div class="input-group">
							<label for="ha-empty-search-input" class="visually-hidden">
								<?php esc_html_e('Try another search keyword', 'hoiantravel'); ?>
							</label>
							<span class="search-icon" aria-hidden="true">
								<?= ha_svg_icon('search-icon'); ?>
							</span>
							<input
								type="search"
								id="ha-empty-search-input"
								name="s"
								placeholder="<?php esc_attr_e('Try "Hoi An", "Hue", "My Son", "Coconut Boat"...', 'hoiantravel'); ?>"
								value=""
								autocomplete="off"
								required
							/>
							<button type="submit" class="ha-button ha-button--primary search-submit">
								<span><?php esc_html_e('Search Again', 'hoiantravel'); ?></span>
								<?= ha_svg_icon('arrow-right'); ?>
							</button>
						</div>
					</form>
				</div>

				<!-- Popular Searches Quick Chips -->
				<div class="search-empty-state__popular" aria-label="<?php esc_attr_e('Popular searches', 'hoiantravel'); ?>">
					<span class="search-empty-state__popular-label"><?php esc_html_e('Popular:', 'hoiantravel'); ?></span>
					<div class="search-empty-state__chips">
						<?php foreach ($popular_searches as $term): ?>
							<a href="<?php echo esc_url(add_query_arg(['s' => $term], home_url('/'))); ?>" class="search-empty-state__chip">
								<?php echo esc_html($term); ?>
							</a>
						<?php endforeach; ?>
					</div>
				</div>

				<div class="search-empty-state__tips" aria-label="<?php esc_attr_e('Search suggestions', 'hoiantravel'); ?>">
					<div class="search-empty-state__tip-card">
						<?= ha_svg_icon('check-simple'); ?>
						<span><?php esc_html_e('Check your spelling', 'hoiantravel'); ?></span>
					</div>
					<div class="search-empty-state__tip-card">
						<?= ha_svg_icon('check-simple'); ?>
						<span><?php esc_html_e('Use shorter keywords', 'hoiantravel'); ?></span>
					</div>
					<div class="search-empty-state__tip-card">
						<?= ha_svg_icon('check-simple'); ?>
						<span><?php esc_html_e('Search by destination', 'hoiantravel'); ?></span>
					</div>
					<div class="search-empty-state__tip-card">
						<?= ha_svg_icon('check-simple'); ?>
						<span><?php esc_html_e('Browse popular tours', 'hoiantravel'); ?></span>
					</div>
				</div>

				<div class="search-empty-state__actions">
					<a href="<?php echo esc_url(home_url('/hoi-an-tours/')); ?>" class="ha-button">
						<?= ha_svg_icon('feature-compass'); ?>
						<span><?php esc_html_e('Explore All Tours', 'hoiantravel'); ?></span>
					</a>
					<a href="<?php echo esc_url(home_url('/')); ?>" class="ha-button search-empty-state__btn-secondary">
						<?= ha_svg_icon('arrow-left'); ?>
						<span><?php esc_html_e('Back to Home', 'hoiantravel'); ?></span>
					</a>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<?php if (!$is_filtered_empty): ?>
		<?php
		$popular_tours = new WP_Query([
			'post_type'      => 'tours',
			'posts_per_page' => 3,
			'post_status'    => 'publish',
			'orderby'        => 'date',
			'order'          => 'DESC',
		]);
		if ($popular_tours->have_posts()):
			?>
			<div class="search-recommendations">
				<header class="search-recommendations__header">
					<span class="ha-badge">
						<span class="ha-badge__icon" aria-hidden="true"><?= ha_svg_icon('feature-lantern'); ?></span>
						<span class="ha-badge__text"><?php esc_html_e('Curated Experiences', 'hoiantravel'); ?></span>
					</span>
					<h3 class="ha-heading search-recommendations__title">
						<?php esc_html_e('You Might Also Like', 'hoiantravel'); ?>
					</h3>
				</header>

				<div class="ha-results-search-section__list">
					<?php
					while ($popular_tours->have_posts()):
						$popular_tours->the_post();
						if (function_exists('ha_item_tour')) {
							ha_item_tour();
						}
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</div>
		<?php endif; ?>
	<?php endif; ?>
</div>
