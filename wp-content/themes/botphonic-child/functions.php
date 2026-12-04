<?php

/**
 * Botphonic child theme bootstrap.
 *
 * TABLE OF CONTENTS (search "---- N." to jump to a section)
 *  1. Constants
 *  2. Includes
 *  3. Helpers
 *  4. Fonts
 *  5. Shortcodes + admin bar
 *  6. SEO: Open Graph, author archives, internal pages
 *  7. Media
 *  8. Admin UI
 *  9. CF7: duplicate email guard (24 hours)
 * 10. About page (template-about.php)
 * 11. Contact page (temp-contact.php)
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

/* ---- 3. Helpers ---- */
function botphonic_customer_count()
{
	return number_format_i18n(BOTPHONIC_CUSTOMER_COUNT) . '+';
}

/* ---- 4. Fonts ---- */
function botphonic_font_ver()
{
	return botphonic_child_asset_ver('/assets/css/fonts.css');
}

function botphonic_enqueue_global_fonts()
{
	wp_enqueue_style(BOTPHONIC_FONT_HANDLE, BOTPHONIC_FONT_SRC, array(), botphonic_font_ver());
}
add_action('wp_enqueue_scripts', 'botphonic_enqueue_global_fonts');

function botphonic_font_preload($resources)
{
	$resources[] = array(
		'href' => get_stylesheet_directory_uri() . '/assets/fonts/manrope/manrope-latin.woff2',
		'as' => 'font',
		'type' => 'font/woff2',
		'crossorigin' => 'anonymous',
	);

	return $resources;
}
add_filter('wp_preload_resources', 'botphonic_font_preload');

function botphonic_enqueue_login_fonts()
{
	wp_enqueue_style(BOTPHONIC_FONT_HANDLE, BOTPHONIC_FONT_SRC, array(), botphonic_font_ver());
	wp_add_inline_style(
		BOTPHONIC_FONT_HANDLE,
		'body.login, body.login input, body.login button, body.login label, body.login a { font-family: "Manrope", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif; }'
	);
}
add_action('login_enqueue_scripts', 'botphonic_enqueue_login_fonts');

/* ---- 5. Shortcodes + admin bar ---- */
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

function botphonic_child_toggle_admin_bar()
{
	if (is_user_logged_in() && isset($_GET['h']) && $_GET['h'] === 'true') {
		add_filter('show_admin_bar', '__return_true');
	} else {
		add_filter('show_admin_bar', '__return_false');
	}
}
add_action('init', 'botphonic_child_toggle_admin_bar');

/* ---- 6. SEO: Open Graph, author archives, internal pages ---- */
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

/* ---- 7. Media ---- */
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

/* ---- 8. Admin UI ---- */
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

/* ---- 9. CF7: duplicate email guard (24 hours) ---- */
function botphonic_dup_form_ids()
{
	return array(3104);
}

if (!function_exists('cf7_normalize_email')) {
	function cf7_normalize_email($email_raw)
	{
		return strtolower(trim((string) $email_raw));
	}
}

function botphonic_email_transient_key($email)
{
	return 'botphonic_dup_' . md5(cf7_normalize_email($email));
}

add_action('wpcf7_before_send_mail', function ($contact_form) {
	$ids = botphonic_dup_form_ids();
	if (!empty($ids) && !in_array((int) $contact_form->id(), $ids, true)) {
		return;
	}

	if (!class_exists('WPCF7_Submission')) {
		return;
	}

	$submission = WPCF7_Submission::get_instance();
	if (!$submission) {
		return;
	}

	$data = $submission->get_posted_data();
	$email = (isset($data['your-email']) && is_string($data['your-email']))
		? cf7_normalize_email($data['your-email'])
		: '';

	if ($email !== '' && is_email($email)) {
		set_transient(botphonic_email_transient_key($email), 1, DAY_IN_SECONDS);
	}
});

add_filter('wpcf7_validate_email*', 'botphonic_validate_duplicate_email', 25, 2);
add_filter('wpcf7_validate_email', 'botphonic_validate_duplicate_email', 25, 2);

function botphonic_validate_duplicate_email($result, $tag)
{
	global $botphonic_duplicate_email_flag;

	if (!class_exists('WPCF7_ContactForm') || $tag->name !== 'your-email') {
		return $result;
	}

	$ids = botphonic_dup_form_ids();
	if (!empty($ids)) {
		$form = WPCF7_ContactForm::get_current();
		if (!$form || !in_array((int) $form->id(), $ids, true)) {
			return $result;
		}
	}

	$invalid = method_exists($result, 'get_invalid_fields') ? $result->get_invalid_fields() : array();
	if (isset($invalid[$tag->name])) {
		return $result;
	}

	$email = cf7_normalize_email(isset($_POST['your-email']) ? wp_unslash($_POST['your-email']) : '');
	if ($email === '' || !is_email($email)) {
		return $result;
	}

	if (get_transient(botphonic_email_transient_key($email)) || cf7_email_exists_last_24_hours($email)) {
		$result->invalidate($tag, BOTPHONIC_DUP_MESSAGE);
		$botphonic_duplicate_email_flag = true;
	}

	return $result;
}

if (!function_exists('cf7_email_exists_last_24_hours')) {
	function cf7_email_exists_last_24_hours($email)
	{
		global $wpdb;
		$table = $wpdb->prefix . 'cf7_data_entry';

		if ($wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $table)) !== $table) {
			return false;
		}

		$email = cf7_normalize_email($email);
		$since = date('Y-m-d H:i:s', current_time('timestamp') - DAY_IN_SECONDS);

		$recent_ids = $wpdb->get_col($wpdb->prepare(
			"SELECT data_id FROM {$table} WHERE name = 'submit_time' AND value >= %s",
			$since
		));

		if (empty($recent_ids)) {
			return false;
		}

		$placeholders = implode(',', array_fill(0, count($recent_ids), '%d'));
		$emails = $wpdb->get_col($wpdb->prepare(
			"SELECT value FROM {$table} WHERE name = 'your-email' AND data_id IN ($placeholders)",
			$recent_ids
		));

		foreach ($emails as $stored) {
			if (cf7_normalize_email($stored) === $email) {
				return true;
			}
		}

		return false;
	}
}

add_filter('wpcf7_feedback_response', function ($response, $result) {
	global $botphonic_duplicate_email_flag;

	if (($response['status'] ?? '') === 'validation_failed' && !empty($botphonic_duplicate_email_flag)) {
		$response['message'] = BOTPHONIC_DUP_MESSAGE;
	}

	return $response;
}, 10, 2);

/* ---- 10. About page (template-about.php) ---- */
function botphonic_about_enqueue_assets()
{
	if (!is_page_template(BOTPHONIC_ABOUT_TEMPLATE)) {
		return;
	}

	$dir = get_stylesheet_directory();
	$uri = get_stylesheet_directory_uri();

	$common_handle = '';
	$wp_styles = wp_styles();
	foreach ((array) $wp_styles->registered as $handle => $style) {
		if (!empty($style->src) && false !== strpos((string) $style->src, 'common-landing.css')) {
			$common_handle = $handle;
			break;
		}
	}
	if ('' === $common_handle && file_exists($dir . '/assets/css/common-landing.css')) {
		$common_handle = 'botphonic-common-landing';
		wp_register_style($common_handle, $uri . '/assets/css/common-landing.css', array(), (string) filemtime($dir . '/assets/css/common-landing.css'));
	}
	if ('' !== $common_handle) {
		wp_enqueue_style($common_handle);
	}

	if (file_exists($dir . '/assets/css/about.css')) {
		wp_enqueue_style(
			'botphonic-about',
			$uri . '/assets/css/about.css',
			'' !== $common_handle ? array($common_handle) : array(),
			(string) filemtime($dir . '/assets/css/about.css')
		);
	}

	if (file_exists($dir . '/assets/js/about.js')) {
		wp_enqueue_script(
			'botphonic-about',
			$uri . '/assets/js/about.js',
			array(),
			(string) filemtime($dir . '/assets/js/about.js'),
			array('in_footer' => true, 'strategy' => 'defer')
		);
	}
}
add_action('wp_enqueue_scripts', 'botphonic_about_enqueue_assets', 20);

if (!function_exists('botphonic_about_faq_items')) {
	function botphonic_about_faq_items()
	{
		return array(
			array('q' => 'What is Botphonic?', 'a' => 'Botphonic is an AI voice agent platform for businesses. Its agents answer inbound calls, place outbound calls, book appointments, update your CRM and send your team a summary, 24/7 and in 50+ languages, with a response time under 300 milliseconds.',),
			array('q' => 'Who founded Botphonic?', 'a' => 'Botphonic was founded in 2025 by Bharat Godhani, its founder and CEO. Before Botphonic, Bharat spent 13 years building Bigscal, a software company with more than 200 developers that has delivered over 1,000 projects in 25 countries. Tosif Saiyad is Botphonic’s CTO and leads its engineering.',),
			array('q' => 'Who uses Botphonic?', 'a' => 'More than ' . number_format_i18n(BOTPHONIC_CUSTOMER_COUNT) . ' businesses, including healthcare practices and hospitals, real estate teams, lenders, insurers, contact centers and agencies. Customers include Healthray, Superworks and Ashok One Hospital.',),
			array('q' => 'Will an AI voice agent replace my staff?', 'a' => 'No. Botphonic takes over routine calls like booking, reminders and common questions, and hands frustrated, urgent or complex callers to a person with full context. Your team keeps the conversations that need a human.',),
			array('q' => 'How is Botphonic different from an IVR or answering service?', 'a' => 'An IVR makes callers press buttons, and most answering services just take a message. Botphonic holds a natural conversation and completes the task on the call: it books into your live calendar, updates your CRM and follows up automatically.',),
			array('q' => 'Is Botphonic secure and compliant?', 'a' => 'Botphonic is built for regulated calls, with HIPAA-ready healthcare workflows and a BAA for HIPAA workloads, PCI DSS-compliant payment capture, GDPR-aligned data handling, SOC 2 Type II ready controls, TCPA outbound controls, encryption in transit and at rest, and role-based access.',),
			array('q' => 'How much does Botphonic cost?', 'a' => 'Starter is $12 a month billed yearly ($15 billed monthly) for 100 talk minutes and 5 concurrent calls. Pro is $36 a month billed yearly ($45 billed monthly) for 300 minutes and 10 concurrent calls. You can also pay as you go from a $75 prepaid credit wallet at $0.13 per talk minute, with no subscription, and Enterprise pricing is based on your volume and compliance needs. There are no per-seat fees, and no setup fee or long-term contract on Starter or Pro.',),
			array('q' => 'Is there a free trial?', 'a' => 'Yes. Every plan starts with a 14-day free trial that includes 20 free minutes. A $1 card verification charge is refunded within 48 hours, nothing else is billed until day 15, and you can cancel anytime before then.',),
			array('q' => 'How quickly can I go live?', 'a' => 'Most businesses go live in minutes: connect a number, add your FAQs and pick a voice. A voice-AI engineer is available if you want help tuning the agent or connecting your systems.',),
		);
	}
}

/* ---- 11. Contact page (temp-contact.php) ---- */
function botphonic_contact_enqueue_assets()
{
	if (!is_page_template(BOTPHONIC_CONTACT_TEMPLATE)) {
		return;
	}

	$dir = get_stylesheet_directory();
	$uri = get_stylesheet_directory_uri();

	wp_enqueue_style('intl-tel');
	if (wp_style_is('botphonic-faqs-css', 'registered')) {
		wp_enqueue_style('botphonic-faqs-css');
	}

	if (file_exists($dir . '/assets/css/contact.css')) {
		wp_enqueue_style(
			'botphonic-contact',
			$uri . '/assets/css/contact.css',
			wp_style_is(BOTPHONIC_LANDING_STYLE, 'registered') ? array(BOTPHONIC_LANDING_STYLE) : array(),
			(string) filemtime($dir . '/assets/css/contact.css')
		);
	}

	if (file_exists($dir . '/assets/js/contact.js')) {
		wp_enqueue_script(
			'botphonic-contact',
			$uri . '/assets/js/contact.js',
			wp_script_is('intl-tel', 'registered') ? array('intl-tel') : array(),
			(string) filemtime($dir . '/assets/js/contact.js'),
			array('in_footer' => true, 'strategy' => 'defer')
		);
	}
}
add_action('wp_enqueue_scripts', 'botphonic_contact_enqueue_assets', 30);

if (!function_exists('botphonic_contact_faq_items')) {
	function botphonic_contact_faq_items()
	{
		return array(
			array('q' => 'How do I contact Botphonic?', 'a' => 'Fill in the form on this page to request a free demo, email contact@botphonic.ai, or book a 20-minute call with our team at a time that suits you. Existing customers can also find setup and integration guides at docs.botphonic.ai.',),
			array('q' => 'How quickly will I hear back?', 'a' => 'Our team replies within one business day, by email or phone, to agree a time for your demo.',),
			array('q' => 'Is the demo free?', 'a' => 'Yes. The demo is free and there is no obligation to buy. We run a Botphonic AI voice agent on your own use case, show the integrations you need and give you pricing for your call volume.',),
			array('q' => 'Can I try Botphonic without talking to sales?', 'a' => 'Yes. Every plan starts with a 14-day free trial that includes 20 free minutes. A $1 card verification charge is refunded within 48 hours, and you can cancel anytime before the trial ends.',),
			array('q' => 'What should I include in my message?', 'a' => 'The more we know, the more useful your demo will be: your monthly call volume, which calls you want to automate (for example support, lead qualification or appointment booking), the CRM, calendar or phone system you use, the languages your callers speak, and any compliance needs such as HIPAA or PCI DSS.',),
			array('q' => 'I am already a customer. Where do I get support?', 'a' => 'Log in to your Botphonic dashboard at app.botphonic.ai to manage agents, numbers and billing, and use the documentation at docs.botphonic.ai for setup and integration guides. For anything else, email contact@botphonic.ai from the address on your account.',),
			array('q' => 'How much does Botphonic cost?', 'a' => 'Starter is $12 a month billed yearly ($15 billed monthly) for 100 talk minutes and 5 concurrent calls. Pro is $36 a month billed yearly ($45 billed monthly) for 300 minutes and 10 concurrent calls. You can also pay as you go from a $75 prepaid credit wallet at $0.13 per talk minute. Enterprise pricing is based on your volume and compliance needs.',),
			array('q' => 'Do you work with agencies and resellers?', 'a' => 'Yes. Through the Botphonic partner program, agencies and resellers can offer AI voice agents to their clients under their own brand, with volume pricing for growing client portfolios. Apply on the Become a Partner page.',),
		);
	}
}