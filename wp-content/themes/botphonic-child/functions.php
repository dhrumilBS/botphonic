<?php

/**
 * Botphonic child theme bootstrap.
 *
 * This file only defines constants and loads the feature files in inc/.
 * Put new code in the inc/ file for its feature, not here.
 *
 *  1. Constants
 *  2. Includes
 *
 * Where things live:
 *   inc/function-helpers.php     botphonic_customer_count() and other shared helpers
 *   inc/function-enqueue.php     all CSS/JS (incl. fonts and page templates)
 *   inc/function-shortcodes.php  loads shortcodes/*.php
 *   inc/function-seo.php         Open Graph type, author archives, internal pages
 *   inc/function-media.php       image titles on upload, Gravatar alt text
 *   inc/function-admin.php       admin bar toggle, Pages list image column
 *   inc/function-cf7-spam.php    Contact Form 7 spam rules and duplicate-email guard
 *   inc/function-pages.php       About and Contact page assets and FAQs
 */

/* ---- 1. Constants ---- */
if (!defined('CUSTOME_STORY_SLUG')) {
	define('CUSTOME_STORY_SLUG', 'success-stories');
}
if (!defined('BOTPHONIC_ALT_SLUG')) {
	define('BOTPHONIC_ALT_SLUG', 'alternatives');
}

if (!defined('BOTPHONIC_CUSTOMER_COUNT')) {
	define('BOTPHONIC_CUSTOMER_COUNT', 700);
}

if (!defined('BOTPHONIC_FONT_HANDLE')) {
	define('BOTPHONIC_FONT_HANDLE', 'botphonic-manrope');
}

if (!defined('BOTPHONIC_FONT_SRC')) {
	define('BOTPHONIC_FONT_SRC', get_stylesheet_directory_uri() . '/assets/css/fonts.css');
}

if (!defined('BOTPHONIC_DUP_MESSAGE')) {
	define('BOTPHONIC_DUP_MESSAGE', 'You have already signed up with this email. Please try again later or use a different email.');
}

if (!defined('BOTPHONIC_ABOUT_TEMPLATE')) {
	define('BOTPHONIC_ABOUT_TEMPLATE', 'template-about.php');
}

if (!defined('BOTPHONIC_CONTACT_TEMPLATE')) {
	define('BOTPHONIC_CONTACT_TEMPLATE', 'temp-contact.php');
}

/* ---- 2. Includes ---- */
$botphonic_includes = array(
	// Shared helpers first: templates and other includes call them.
	'function-helpers.php',
	'function-blog.php',
	'acf-blog-review.php',
	'function-blog-redirect.php',
	'function-author.php',
	'function-story.php',
	'function-alternative.php',
	'acf-alternatives.php',
	'function-solution-pages.php',
	'function-integration-pages.php',
	'function-hub-pages.php',
	'function-modern-templates.php',
	'function-enqueue.php',
	'function-header.php',
	'function-widget.php',
	'function-cpt.php',
	'function-breadcrumb.php',
	'function-schema.php',
	'function-search.php',
	'function-cf7-spam.php',
	'function-410-gone.php',
	'function-shortcodes.php',
	'function-seo.php',
	'function-media.php',
	'function-admin.php',
	'function-pages.php',
);

foreach ($botphonic_includes as $botphonic_include) {
	$botphonic_include_path = get_stylesheet_directory() . '/inc/' . $botphonic_include;
	if (is_readable($botphonic_include_path)) {
		require_once $botphonic_include_path;
	} elseif (defined('WP_DEBUG') && WP_DEBUG) {
		error_log('Botphonic child theme: missing include ' . $botphonic_include_path);
	}
}
unset($botphonic_includes, $botphonic_include, $botphonic_include_path);
