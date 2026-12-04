<?php
/**
 * Shared renderer for the Industry and Use Case page templates.
 *
 * Loaded through get_template_part() with `$args['family']` set by
 * page-industry.php / page-use-case.php.
 *
 * @package BotphonicChild
 */

defined('ABSPATH') || exit;

$botphonic_solution_family = isset($args['family']) ? (string) $args['family'] : botphonic_solution_family();
if (!in_array($botphonic_solution_family, array('industry', 'use-case'), true)) {
	$botphonic_solution_family = 'industry';
}

get_header();
?>

<div class="main-wrapper bps-page bps-page--<?php echo esc_attr($botphonic_solution_family); ?>" id="page-wrapper">
	<main class="site-main bps-page__main" id="main">
		<?php while (have_posts()) : ?>
			<?php the_post(); ?>
			<article id="post-<?php the_ID(); ?>" <?php post_class('bps-page__article'); ?>>
				<?php the_content(); ?>
				<?php
				wp_link_pages(
					array(
						'before' => '<nav class="page-links" aria-label="' . esc_attr__('Page', 'botphonic') . '">',
						'after'  => '</nav>',
					)
				);
				?>
			</article>
			<?php
			// Blog guides and customer stories for this page (inc/function-solution-pages.php).
			$bps_related = function_exists('botphonic_solution_related_links') ? botphonic_solution_related_links(get_the_ID()) : array();
			if ($bps_related) :
				$bps_only_guides = !array_diff(wp_list_pluck($bps_related, 'type'), array(__('Guide', 'botphonic')));
				?>
				<section class="bps-related" aria-labelledby="bps-related-title">
					<div class="bps-related__inner">
						<h2 class="bps-related__title" id="bps-related-title"><?php echo esc_html($bps_only_guides ? __('Related guides', 'botphonic') : __('Guides and case studies', 'botphonic')); ?></h2>
						<ul class="bps-related__list">
							<?php foreach ($bps_related as $bps_link) : ?>
								<li class="bps-related__item">
									<a class="bps-related__link" href="<?php echo esc_url($bps_link['url']); ?>">
										<span class="bps-related__type"><?php echo esc_html($bps_link['type']); ?></span>
										<span class="bps-related__name"><?php echo esc_html($bps_link['title']); ?></span>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				</section>
			<?php endif; ?>
		<?php endwhile; ?>
	</main>
</div><!-- #page-wrapper -->

<?php get_footer(); ?>
