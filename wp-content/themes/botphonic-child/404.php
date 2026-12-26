<?php
/**
 * The template for displaying 404 pages.
 *
 * Standalone one-screen layout: no theme header/footer. wp_head() and
 * wp_footer() are kept so the title, meta and robots output still work.
 *
 * @package Botphonic_Child
 */

defined('ABSPATH') || exit;
$request_path = isset($_SERVER['REQUEST_URI'])
	? esc_html(wp_parse_url(wp_unslash($_SERVER['REQUEST_URI']), PHP_URL_PATH))
	: '';

// Waveform: lively on the left, flat on the right (the call "dropping").
$bars = [10, 18, 30, 22, 38, 26, 14, 34, 42, 24, 16, 30, 20, 12, 6, 3, 3, 3, 3, 3, 3, 3];
?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="bp-err-html">
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class('bp-err-page'); ?>>
<?php wp_body_open(); ?>

<main id="main" class="bp-err bp-err--404">
	<a class="bp-err__brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?>">
		<?php echo has_custom_logo() ? wp_kses_post(get_custom_logo()) : esc_html(get_bloginfo('name')); ?>
	</a>

	<div class="bp-err__inner">
		<div class="bp-err__copy">
			<span class="bp-err__pill"><i aria-hidden="true"></i>Page not found</span>
			<p class="bp-err__code" aria-hidden="true">404</p>
			<h1 class="bp-err__title">We couldn&rsquo;t find that page</h1>
			<p class="bp-err__text">The link may be mistyped, or the page may have moved. Head back home or jump to one of our most visited pages.</p>
			<div class="bp-err__actions">
				<a class="bp-err__btn" href="<?php echo esc_url(home_url('/')); ?>">Back to homepage</a>
				<a class="bp-err__ghost" href="<?php echo esc_url(home_url('/contact/')); ?>">Talk to our team</a>
			</div>
		</div>
		<div class="bp-err__card" role="img" aria-label="A phone call from Botphonic AI that has ended">
			<div class="bp-err__card-head">
				<span class="bp-err__avatar" aria-hidden="true">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg>
				</span>
				<span class="bp-err__who">
					<strong>Botphonic AI</strong>
					<span>Call ended</span>
				</span>
				<span class="bp-err__time">00:00</span>
			</div>
			<div class="bp-err__wave" aria-hidden="true">
				<?php foreach ($bars as $i => $h): ?>
						<span style="--h:<?php echo (int) $h; ?>px;--i:<?php echo (int) $i; ?>"></span>
				<?php endforeach; ?>
			</div>
			<p class="bp-err__bubble">I couldn&rsquo;t reach that page. Let me take you somewhere useful.</p>
			<div class="bp-err__card-foot">
				<span>Page not found</span>
				<?php if ($request_path): ?>
						<code><?php echo $request_path; // Escaped above. ?></code>
				<?php endif; ?>
			</div>
		</div>
	</div>
</main>

<?php wp_footer(); ?>
</body>
</html>