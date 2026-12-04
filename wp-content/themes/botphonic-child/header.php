<?php

/**
 * The header for our theme
 *
 * Displays all of the <head> section and everything up till <div id="content">
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<link rel="profile" href="http://gmpg.org/xfn/11">
	<?php
	// Preload the featured image only on the templates that show it as the
	// hero, at the size each one renders (single.php and
	// single-success-stories.php use 'full', single-alternatives.php 'large').
	// Pages, hubs and integration templates either don't show it or render
	// their own srcset, so a preload there would fetch an unused copy.
	$bp_preload_size = '';
	$preload_media = '';
	if (function_exists('botphonic_is_blog_single_view') && botphonic_is_blog_single_view()) {
		$bp_preload_size = 'full';
		$preload_media = ' media="(min-width: 768px)"';
	} elseif (function_exists('botphonic_is_alt_single_view') && botphonic_is_alt_single_view()) {
		$bp_preload_size = 'large';
	} elseif (function_exists('botphonic_is_story_single_view') && botphonic_is_story_single_view()) {
		$bp_preload_size = 'full';
	}
	if ('' !== $bp_preload_size && has_post_thumbnail()) {
		$thumb_id = get_post_thumbnail_id();
		$image_src = wp_get_attachment_image_url($thumb_id, $bp_preload_size);
		$image_srcset = wp_get_attachment_image_srcset($thumb_id, $bp_preload_size);
		$image_sizes = wp_get_attachment_image_sizes($thumb_id, $bp_preload_size);

		if ($image_src) {
			echo sprintf(
				'<link rel="preload" as="image" href="%s" imagesrcset="%s" imagesizes="%s" fetchpriority="high"%s>' . "\n",
				esc_url($image_src),
				esc_attr($image_srcset),
				esc_attr($image_sizes),
				$preload_media // Literal, built above.
			);
		}
	}
	?>
	<link rel="preload" href="<?php echo get_template_directory_uri(); ?>/css/theme.min.css" as="style">
	<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/theme.min.css">

	<link rel="preconnect" href="https://www.google-analytics.com" crossorigin>
	<link rel="dns-prefetch" href="//www.google-analytics.com">

	<?php
	// Google Ads (AW-17195576956) loads through the GTM container below, so
	// gtag.js isn't loaded twice. The gtag() stub keeps consent-mode and
	// conversion calls working.
	?>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag() { dataLayer.push(arguments); }
	</script>

	<script async>
		(function (w, d, s, l, i) {
			w[l] = w[l] || [];
			w[l].push({ 'gtm.start': new Date().getTime(), event: 'gtm.js' });
			var f = d.getElementsByTagName(s)[0],
				j = d.createElement(s),
				dl = l != 'dataLayer' ? '&l=' + l : '';
			j.async = true;
			j.src = 'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
			f.parentNode.insertBefore(j, f);
		})(window, document, 'script', 'dataLayer', 'GTM-KCWJMQZW');
	</script>
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?> <?php understrap_body_attributes(); ?>>
	<?php do_action('wp_body_open'); ?>
	<div class="site" id="page">
		<?php get_template_part('template-parts/header/site-header'); ?>