<?php

/**
 * SHORTCODES
 * Loaded from functions.php via $botphonic_includes.
 *
 * Loads every file in shortcodes/ and shortcodes/usa/. Each file
 * registers its own shortcode.
 */

function botphonic_child_load_shortcodes()
{
	$shortcode_dirs = array(
		get_stylesheet_directory() . '/shortcodes/',
		get_stylesheet_directory() . '/shortcodes/usa/',
	);

	foreach ($shortcode_dirs as $shortcode_dir) {
		if (!is_dir($shortcode_dir)) {
			continue;
		}

		$files = glob($shortcode_dir . '*.php');
		if (empty($files)) {
			continue;
		}

		foreach ($files as $shortcode_file) {
			include_once $shortcode_file;
		}
	}
}
add_action('init', 'botphonic_child_load_shortcodes');
