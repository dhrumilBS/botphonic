<?php

/**
 * MEDIA
 * Loaded from functions.php via $botphonic_includes.
 *
 * Clean image titles on upload, and author names as Gravatar alt text.
 */

function botphonic_update_image_meta_upon_image_upload($post_ID)
{
	if (!wp_attachment_is_image($post_ID)) {
		return;
	}

	$attachment = get_post($post_ID);
	if (!$attachment) {
		return;
	}

	$raw_title = $attachment->post_title;
	$my_image_title = ucwords(str_replace(['-', '_'], ' ', $raw_title));
	$acronym_map = [
		'Ai ' => 'AI ',
		'Api ' => 'API ',
		'Crm ' => 'CRM ',
		'Seo ' => 'SEO ',
		'Usa ' => 'USA ',
		'Uk ' => 'UK ',
		'Roi ' => 'ROI ',
		'Saas ' => 'SaaS ',
	];
	$my_image_title = trim(str_replace(array_keys($acronym_map), array_values($acronym_map), $my_image_title . ' '));

	wp_update_post(['ID' => $post_ID, 'post_title' => $my_image_title]);
}
add_action('add_attachment', 'botphonic_update_image_meta_upon_image_upload');

function botphonic_force_gravatar_alt_to_author($avatar, $id_or_email)
{
	if (empty($avatar) || !is_string($avatar)) {
		return $avatar;
	}

	$user = false;

	if (is_numeric($id_or_email)) {
		$user = get_user_by('id', (int) $id_or_email);
	} elseif ($id_or_email instanceof WP_User) {
		$user = $id_or_email;
	} elseif ($id_or_email instanceof WP_Post) {
		$user = get_user_by('id', (int) $id_or_email->post_author);
	} elseif ($id_or_email instanceof WP_Comment) {
		if (!empty($id_or_email->user_id)) {
			$user = get_user_by('id', (int) $id_or_email->user_id);
		} elseif (!empty($id_or_email->comment_author_email)) {
			$user = get_user_by('email', $id_or_email->comment_author_email);
		}
	} elseif (is_string($id_or_email) && is_email($id_or_email)) {
		$user = get_user_by('email', $id_or_email);
	}

	$name = ($user && !empty($user->display_name)) ? $user->display_name : 'Author';
	$updated = preg_replace('/alt=(["\']).*?\1/', 'alt="' . esc_attr($name) . '"', $avatar);

	return (null === $updated) ? $avatar : $updated;
}
add_filter('get_avatar', 'botphonic_force_gravatar_alt_to_author', 10, 2);
