<?php

/**
 * ADMIN UI
 * Loaded from functions.php via $botphonic_includes.
 *
 * Admin bar visibility (shown only with ?h=true for logged-in users)
 * and the featured image column on the Pages list.
 */

function botphonic_child_toggle_admin_bar()
{
	if (is_user_logged_in() && isset($_GET['h']) && $_GET['h'] === 'true') {
		add_filter('show_admin_bar', '__return_true');
	} else {
		add_filter('show_admin_bar', '__return_false');
	}
}
add_action('init', 'botphonic_child_toggle_admin_bar');

add_filter('manage_page_posts_columns', function ($columns) {
	return array_merge($columns, ['thumb-img' => __('Image', 'botphonic')]);
});

add_action('manage_page_posts_custom_column', function ($column_key, $post_id) {
	if ($column_key === 'thumb-img') {
		$feat_image = wp_get_attachment_url(get_post_thumbnail_id($post_id));
		if ($feat_image) {
			echo '<img src="' . esc_url($feat_image) . '" width="80" height="45" alt="' . esc_attr(get_the_title($post_id)) . '" />';
		} else {
			echo 'Not Set';
		}
	}
}, 10, 2);
