<?php

/**
 * SEO
 * Loaded from functions.php via $botphonic_includes.
 *
 * Yoast Open Graph type, author archive post types, and internal pages
 * that return 404 to visitors who cannot edit pages.
 */

function botphonic_custom_og_type($og_type)
{

	$website_pages = array(
		2027,
	);

	if (is_page($website_pages)) {
		return 'website';
	}

	return $og_type;
}
add_filter('wpseo_opengraph_type', 'botphonic_custom_og_type');

add_filter('wpseo_author_archive_post_types', function ($post_types) {
	$post_types = (array) $post_types;
	$alt_type = defined('BOTPHONIC_ALT_SLUG') ? BOTPHONIC_ALT_SLUG : 'alternatives';
	if (!in_array($alt_type, $post_types, true)) {
		$post_types[] = $alt_type;
	}
	return $post_types;
});

function botphonic_internal_page_ids()
{
	return array(
		1488,  // /nindex/ test page.
		16965, // /cta-templates-library-with-code/ (temp-cta.php).
	);
}

add_action('template_redirect', function () {
	if (!is_page(botphonic_internal_page_ids()) || current_user_can('edit_pages')) {
		return;
	}

	global $wp_query;
	$wp_query->set_404();
	status_header(404);
	nocache_headers();
}, 1);
