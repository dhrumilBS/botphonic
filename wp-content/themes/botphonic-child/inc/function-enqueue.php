<?php
// Theme asset enqueueing.
if (!function_exists('botphonic_child_asset_ver')) {
	function botphonic_child_asset_ver($relative_path)
	{
		$absolute = get_stylesheet_directory() . $relative_path;
		return file_exists($absolute) ? (string) filemtime($absolute) : '1';
	}
}

// Shared landing styles handle.
if (!defined('BOTPHONIC_LANDING_STYLE')) {
	define('BOTPHONIC_LANDING_STYLE', 'botphonic-common-landing');
}

// Shared TOC script handle.
if (!defined('BOTPHONIC_TOC_SCRIPT')) {
	define('BOTPHONIC_TOC_SCRIPT', 'botphonic-toc');
}

add_action('admin_enqueue_scripts', 'my_enqueue_admin');
function my_enqueue_admin()
{
	// Manrope in editor.
	$font_deps = array();

	if (defined('BOTPHONIC_FONT_HANDLE') && defined('BOTPHONIC_FONT_SRC')) {
		wp_enqueue_style(BOTPHONIC_FONT_HANDLE, BOTPHONIC_FONT_SRC, array(), botphonic_child_asset_ver('/assets/css/fonts.css'));
		$font_deps[] = BOTPHONIC_FONT_HANDLE;
	}
	wp_enqueue_style('my-admin-theme', get_stylesheet_directory_uri() . '/assets/css/admin-style.css', $font_deps, botphonic_child_asset_ver('/assets/css/admin-style.css'));
	wp_enqueue_script('admin-script', get_stylesheet_directory_uri() . '/assets/js/admin-script.js', ['wp-data'], botphonic_child_asset_ver('/assets/js/admin-script.js'), true);
}

/*
 * jQuery Migrate only restores APIs that jQuery 3 removed, and no front-end
 * script on the site uses them, so the front end skips that blocking request.
 * Admin screens and the Elementor preview keep it.
 */
add_action('wp_default_scripts', 'botphonic_front_end_without_jquery_migrate');
function botphonic_front_end_without_jquery_migrate($scripts)
{
	if (is_admin() || isset($_GET['elementor-preview']) || empty($scripts->registered['jquery'])) {
		return;
	}

	$jquery = $scripts->registered['jquery'];
	$jquery->deps = array_values(array_diff((array) $jquery->deps, array('jquery-migrate')));
}

/*
 * Cookie Notice starts its banner on window load, so its script doesn't need
 * to block rendering. The inline cnArgs settings still print before it.
 * Priority 20: the plugin enqueues the script at 10.
 */
add_action('wp_enqueue_scripts', 'botphonic_defer_cookie_notice', 20);
function botphonic_defer_cookie_notice()
{
	if (wp_script_is('cookie-notice-front', 'registered')) {
		wp_script_add_data('cookie-notice-front', 'strategy', 'defer');
	}
}

/*
 * Contact Form 7 (and CF7 Redirect, which follows it) load their CSS and JS
 * on every page. Load them only where a form renders: post content or
 * Elementor data with a CF7 shortcode, the theme templates that print a form,
 * and the integration pages. If a form renders anywhere else, the
 * do_shortcode_tag fallback enqueues the assets late (CSS then prints in the
 * footer) so the form still works.
 */
if (!function_exists('botphonic_request_has_cf7_form')) {
	function botphonic_request_has_cf7_form()
	{
		static $has_form = null;

		if (null !== $has_form) {
			return $has_form;
		}

		if (isset($_GET['elementor-preview'])) {
			return $has_form = true;
		}

		// Theme templates that call do_shortcode('[contact-form-7 …]').
		$form_templates = array('temp-contact.php', 'temp-cold-mail.php', 'temp-usa.php', 'temp-white-label-email.php');
		$templates = array();
		if (is_singular()) {
			$templates[] = wp_basename((string) get_page_template_slug(get_queried_object_id()));
		}
		if (!empty($GLOBALS['template']) && is_string($GLOBALS['template'])) {
			$templates[] = wp_basename($GLOBALS['template']);
		}
		if (array_intersect($templates, $form_templates)) {
			return $has_form = true;
		}

		// Integration pages print the sign-up form in the hero.
		if (function_exists('botphonic_integration_active_key') && '' !== botphonic_integration_active_key()) {
			return $has_form = true;
		}

		$has_form = false;
		$post = is_singular() ? get_queried_object() : null;
		if ($post instanceof WP_Post) {
			$sources = array((string) $post->post_content, (string) get_post_meta($post->ID, '_elementor_data', true));
			foreach ($sources as $source) {
				if (false !== strpos($source, '[contact-form') || false !== strpos($source, 'contact-form-7') || false !== strpos($source, 'wpcf7')) {
					$has_form = true;
					break;
				}
			}
		}

		return $has_form;
	}
}

add_filter('wpcf7_load_js', 'botphonic_cf7_load_assets');
add_filter('wpcf7_load_css', 'botphonic_cf7_load_assets');
function botphonic_cf7_load_assets($load)
{
	if (!$load || is_admin()) {
		return $load;
	}

	return botphonic_request_has_cf7_form() ? $load : false;
}

add_filter('do_shortcode_tag', 'botphonic_cf7_late_assets', 10, 2);
function botphonic_cf7_late_assets($output, $tag)
{
	if (('contact-form-7' !== $tag && 'contact-form' !== $tag) || is_admin()) {
		return $output;
	}

	if (function_exists('wpcf7_enqueue_scripts') && !wp_script_is('contact-form-7')) {
		wpcf7_enqueue_scripts();
	}
	if (function_exists('wpcf7_enqueue_styles') && !wp_style_is('contact-form-7')) {
		wpcf7_enqueue_styles();
	}

	return $output;
}

add_filter('style_loader_src', 'apply_global_asset_version', 9999, 2);
add_filter('script_loader_src', 'apply_global_asset_version', 9999, 2);
function apply_global_asset_version($src, $handle)
{
	if (empty($_GET['ver']) || !current_user_can('manage_options')) {
		return $src;
	}

	$version = sanitize_text_field(wp_unslash($_GET['ver']));
	$src = remove_query_arg('ver', $src);
	$src = add_query_arg('ver', $version, $src);

	return $src;
}

add_action('wp_enqueue_scripts', 'enqueue_child_theme_style', 25);
function enqueue_child_theme_style()
{
	wp_dequeue_style('understrap-styles');
	wp_deregister_style('classic-theme-styles');
	wp_deregister_style('global-styles');

	// Brand tokens (colors, radii, shadows, fonts). Every theme stylesheet uses them.
	wp_enqueue_style('botphonic-brand', get_stylesheet_directory_uri() . '/assets/css/brand.css', [], botphonic_child_asset_ver('/assets/css/brand.css'));

	// Child theme stylesheet.
	wp_enqueue_style('dtbwp_css_child', get_stylesheet_directory_uri() . '/style.css', ['botphonic-brand'], botphonic_child_asset_ver('/style.css'));

	// Shared landing design system.
	wp_enqueue_style(BOTPHONIC_LANDING_STYLE, get_stylesheet_directory_uri() . '/assets/css/common-landing.css', [], botphonic_child_asset_ver('/assets/css/common-landing.css'));

	wp_enqueue_style('hfe', get_stylesheet_directory_uri() . '/assets/css/hfe.css', [BOTPHONIC_LANDING_STYLE], botphonic_child_asset_ver('/assets/css/hfe.css'));
	wp_enqueue_script('botphonic-utm', get_stylesheet_directory_uri() . '/assets/js/utm.js', [], botphonic_child_asset_ver('/assets/js/utm.js'), true);
	wp_enqueue_script('custom', get_stylesheet_directory_uri() . '/assets/js/custom.js', [], botphonic_child_asset_ver('/assets/js/custom.js'), true);

	// Swiper 11.2.10, self-hosted (was the jsDelivr swiper@11 range).
	wp_register_style('swiper-css', get_stylesheet_directory_uri() . '/assets/vendor/swiper/swiper-bundle.min.css', [], '11.2.10');
	wp_register_script('swiper-js', get_stylesheet_directory_uri() . '/assets/vendor/swiper/swiper-bundle.min.js', [], '11.2.10', true);

	wp_register_style('intl-tel', 'https://cdn.jsdelivr.net/npm/intl-tel-input@19.5.3/build/css/intlTelInput.css', [], '19.5.3');
	wp_register_script('intl-tel', 'https://cdn.jsdelivr.net/npm/intl-tel-input@19.5.3/build/js/intlTelInput.min.js', ['jquery'], '19.5.3', true);

	wp_register_style('iconbox', get_stylesheet_directory_uri() . '/assets/css/iconbox.css', [], botphonic_child_asset_ver('/assets/css/iconbox.css'));

	wp_register_style('calculator', get_stylesheet_directory_uri() . '/assets/css/roi-calculator.css', [], botphonic_child_asset_ver('/assets/css/roi-calculator.css'));
	wp_register_script('calculator', get_stylesheet_directory_uri() . '/assets/js/roi-calculator.js', [], botphonic_child_asset_ver('/assets/js/roi-calculator.js'), true);

	wp_register_style('jv', get_stylesheet_directory_uri() . '/assets/css/jv.css', [], botphonic_child_asset_ver('/assets/css/jv.css'));
	wp_register_script('success-story-swiper', get_stylesheet_directory_uri() . '/assets/js/success-story-swiper.js', ['swiper-js', 'jquery'], botphonic_child_asset_ver('/assets/js/success-story-swiper.js'), true);

	wp_register_style('marketplace', get_stylesheet_directory_uri() . '/assets/css/marketplace.css', ['swiper-css'], botphonic_child_asset_ver('/assets/css/marketplace.css'));
	wp_register_script('marketplace', get_stylesheet_directory_uri() . '/assets/js/marketplace.js', ['swiper-js'], botphonic_child_asset_ver('/assets/js/marketplace.js'), true);

	wp_register_script('botphonic-bootstrap-5-3-8', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js', [], '5.3.8', true);
	wp_register_style('ai-voice-agents', get_stylesheet_directory_uri() . '/assets/css/ai-voice-agents.css', [], botphonic_child_asset_ver('/assets/css/ai-voice-agents.css'));
	wp_register_script('ai-voice-agents', get_stylesheet_directory_uri() . '/assets/js/ai-voice-agents.js', ['botphonic-bootstrap-5-3-8'], botphonic_child_asset_ver('/assets/js/ai-voice-agents.js'), true);

	wp_register_style('agent-studio', get_stylesheet_directory_uri() . '/assets/css/agent-studio.css', [], botphonic_child_asset_ver('/assets/css/agent-studio.css'));
	wp_register_script('agent-studio', get_stylesheet_directory_uri() . '/assets/js/agent-studio.js', [], botphonic_child_asset_ver('/assets/js/agent-studio.js'), true);
	wp_register_style('multilingual', get_stylesheet_directory_uri() . '/assets/css/multilingual.css', [], botphonic_child_asset_ver('/assets/css/multilingual.css'));
	wp_register_style('enrichment', get_stylesheet_directory_uri() . '/assets/css/enrichment.css', [], botphonic_child_asset_ver('/assets/css/enrichment.css'));
	wp_register_style('sitemap-css', get_stylesheet_directory_uri() . '/assets/css/sitemap.css', [], botphonic_child_asset_ver('/assets/css/sitemap.css'));
	wp_register_script('sitemap-js', get_stylesheet_directory_uri() . '/assets/js/sitemap.js', [], botphonic_child_asset_ver('/assets/js/sitemap.js'), true);
	wp_register_style('usa-style', get_stylesheet_directory_uri() . '/assets/css/usa.css', [], botphonic_child_asset_ver('/assets/css/usa.css'));

	wp_register_style('pricing', get_stylesheet_directory_uri() . '/assets/css/pricing.css', array(BOTPHONIC_LANDING_STYLE), botphonic_child_asset_ver('/assets/css/pricing.css'));
	wp_register_script('pricing', get_stylesheet_directory_uri() . '/assets/js/pricing.js', array(), botphonic_child_asset_ver('/assets/js/pricing.js'), true);

	// Shared FAQ assets.
	$uses_common_faq = is_page_template('temp-pricings.php')
		|| is_page_template('temp-new-home-page.php')
		|| is_page_template('temp-about-us.php')
		|| (function_exists('botphonic_is_alt_single_view') && botphonic_is_alt_single_view());

	if ($uses_common_faq) {
		if (wp_style_is('botphonic-faqs-css', 'registered')) {
			wp_enqueue_style('botphonic-faqs-css');
		}
		if (wp_script_is('botphonic-faqs-js', 'registered')) {
			wp_enqueue_script('botphonic-faqs-js');
		}
	}
	unset($uses_common_faq);

	// Mail product assets.
	wp_register_style('personalize', get_stylesheet_directory_uri() . '/assets/css/personalize.css', array(), botphonic_child_asset_ver('/assets/css/personalize.css'));
	wp_register_script('personalize', get_stylesheet_directory_uri() . '/assets/js/personalize.js', array(), botphonic_child_asset_ver('/assets/js/personalize.js'), true);
	wp_register_style('unified', get_stylesheet_directory_uri() . '/assets/css/unified.css', array(), botphonic_child_asset_ver('/assets/css/unified.css'));

	// Cold Email page.
	if (is_page_template('temp-cold-mail.php') || is_page_template('temp-white-label-email.php')) {
		wp_enqueue_style('cold-mail', get_stylesheet_directory_uri() . '/assets/css/cold-mail.css', [BOTPHONIC_LANDING_STYLE], botphonic_child_asset_ver('/assets/css/cold-mail.css'));
		if (is_page_template('temp-cold-mail.php')) {
			wp_enqueue_script('cold-mail', get_stylesheet_directory_uri() . '/assets/js/cold-mail.js', [], botphonic_child_asset_ver('/assets/js/cold-mail.js'), true);
		}
	}

	if (is_page_template('temp-new-home-page.php')) {
		wp_enqueue_style('new-home-page', get_stylesheet_directory_uri() . '/assets/css/new-home-page.css', [BOTPHONIC_LANDING_STYLE], botphonic_child_asset_ver('/assets/css/new-home-page.css'));
		wp_enqueue_script('new-home-page', get_stylesheet_directory_uri() . '/assets/js/new-home-page.js', [], botphonic_child_asset_ver('/assets/js/new-home-page.js'), true);
	}

	if (is_page_template('temp-about-us.php')) {
		wp_enqueue_style('about-us', get_stylesheet_directory_uri() . '/assets/css/about-us.css', [BOTPHONIC_LANDING_STYLE], botphonic_child_asset_ver('/assets/css/about-us.css'));
		wp_enqueue_script('about-us', get_stylesheet_directory_uri() . '/assets/js/about-us.js', [], botphonic_child_asset_ver('/assets/js/about-us.js'), true);
	}

	// Hub pages (Products, Solutions, Industries) load their assets in inc/function-hub-pages.php.

	// In-content CTA blocks.
	if (is_single() || is_page_template('temp-cta.php')) {
		wp_enqueue_style('cta', get_stylesheet_directory_uri() . '/assets/css/cta.css', [], botphonic_child_asset_ver('/assets/css/cta.css'));
	}

	// CTA gallery blog styles.
	if (is_page_template('temp-cta.php') && defined('BOTPHONIC_BLOG_STYLE')) {
		wp_enqueue_style(BOTPHONIC_BLOG_STYLE, get_stylesheet_directory_uri() . '/assets/css/blog.css', [BOTPHONIC_LANDING_STYLE], botphonic_child_asset_ver('/assets/css/blog.css'));
	}

	// Shared TOC script.
	if (
		(function_exists('botphonic_is_blog_single_view') && botphonic_is_blog_single_view())
		|| (function_exists('botphonic_is_story_single_view') && botphonic_is_story_single_view())
		|| (function_exists('botphonic_is_alt_single_view') && botphonic_is_alt_single_view())
	) {
		wp_enqueue_script(BOTPHONIC_TOC_SCRIPT, get_stylesheet_directory_uri() . '/assets/js/toc.js', [], botphonic_child_asset_ver('/assets/js/toc.js'), true);
	}

	// Blog styles and script.
	if (function_exists('botphonic_is_blog_view') && botphonic_is_blog_view()) {
		wp_enqueue_style(BOTPHONIC_BLOG_STYLE, get_stylesheet_directory_uri() . '/assets/css/blog.css', [BOTPHONIC_LANDING_STYLE], botphonic_child_asset_ver('/assets/css/blog.css'));
		wp_enqueue_script(BOTPHONIC_BLOG_STYLE, get_stylesheet_directory_uri() . '/assets/js/blog.js', [], botphonic_child_asset_ver('/assets/js/blog.js'), true);
	}

	// Author archive styles.
	if (is_author()) {
		wp_enqueue_style('botphonic-author', get_stylesheet_directory_uri() . '/assets/css/author.css', [BOTPHONIC_BLOG_STYLE], botphonic_child_asset_ver('/assets/css/author.css'));

		if (function_exists('botphonic_author_counts')) {
			$author_counts = botphonic_author_counts(get_queried_object_id());
			if (defined('BOTPHONIC_ALT_STYLE') && !empty($author_counts[defined('BOTPHONIC_ALT_SLUG') ? BOTPHONIC_ALT_SLUG : 'alternatives'])) {
				wp_enqueue_style(BOTPHONIC_ALT_STYLE, get_stylesheet_directory_uri() . '/assets/css/alternatives.css', [BOTPHONIC_BLOG_STYLE], botphonic_child_asset_ver('/assets/css/alternatives.css'));
			}

			if (defined('BOTPHONIC_STORY_STYLE') && !empty($author_counts[defined('CUSTOME_STORY_SLUG') ? CUSTOME_STORY_SLUG : 'success-stories'])) {
				wp_enqueue_style(BOTPHONIC_STORY_STYLE, get_stylesheet_directory_uri() . '/assets/css/success-stories.css', [BOTPHONIC_BLOG_STYLE], botphonic_child_asset_ver('/assets/css/success-stories.css'));
			}

			unset($author_counts);
		}
	}

	// Customer stories assets.
	if (function_exists('botphonic_is_story_view') && botphonic_is_story_view()) {
		wp_enqueue_style(BOTPHONIC_BLOG_STYLE, get_stylesheet_directory_uri() . '/assets/css/blog.css', [BOTPHONIC_LANDING_STYLE], botphonic_child_asset_ver('/assets/css/blog.css'));
		wp_enqueue_script(BOTPHONIC_BLOG_STYLE, get_stylesheet_directory_uri() . '/assets/js/blog.js', [], botphonic_child_asset_ver('/assets/js/blog.js'), true);
		wp_enqueue_style(BOTPHONIC_STORY_STYLE, get_stylesheet_directory_uri() . '/assets/css/success-stories.css', [BOTPHONIC_BLOG_STYLE], botphonic_child_asset_ver('/assets/css/success-stories.css'));
		wp_enqueue_script(BOTPHONIC_STORY_STYLE, get_stylesheet_directory_uri() . '/assets/js/success-stories.js', [], botphonic_child_asset_ver('/assets/js/success-stories.js'), true);
	}

	// Alternatives comparison assets.
	if (function_exists('botphonic_is_alt_view') && botphonic_is_alt_view()) {
		wp_enqueue_style(BOTPHONIC_BLOG_STYLE, get_stylesheet_directory_uri() . '/assets/css/blog.css', [BOTPHONIC_LANDING_STYLE], botphonic_child_asset_ver('/assets/css/blog.css'));
		wp_enqueue_style(BOTPHONIC_ALT_STYLE, get_stylesheet_directory_uri() . '/assets/css/alternatives.css', [BOTPHONIC_BLOG_STYLE], botphonic_child_asset_ver('/assets/css/alternatives.css'));
		if (botphonic_is_alt_single_view()) {
			wp_enqueue_script(BOTPHONIC_ALT_STYLE, get_stylesheet_directory_uri() . '/assets/js/alternatives.js', [], botphonic_child_asset_ver('/assets/js/alternatives.js'), true);
		}
	}

	// Solution pages styles.
	if (function_exists('botphonic_is_solution_page') && botphonic_is_solution_page()) {
		wp_enqueue_style(BOTPHONIC_SOLUTION_STYLE, get_stylesheet_directory_uri() . '/assets/css/solution-pages.css', [BOTPHONIC_LANDING_STYLE], botphonic_child_asset_ver('/assets/css/solution-pages.css'));
	}

	// USA child pages.
	if (!is_page()) {
		return;
	}

	$current_page = get_queried_object();
	if ($current_page instanceof WP_Post && $current_page->post_parent) {
		$parent = get_post($current_page->post_parent);
		if ($parent && $parent->post_name === 'usa') {
			wp_enqueue_style('usa-style');
		}
	}
}


// Modern template assets.
add_action('wp_enqueue_scripts', 'botphonic_enqueue_modern_template_assets', 99);
function botphonic_enqueue_modern_template_assets()
{
	$template_key = botphonic_get_current_template_key();
	if ('' === $template_key) {
		return;
	}

	switch ($template_key) {
		case 'agent-studio':
			wp_enqueue_style('agent-studio');
			wp_enqueue_script('agent-studio');
			break;

		case 'ai-voice-agents':
			wp_enqueue_style('ai-voice-agents');
			wp_enqueue_script('botphonic-bootstrap-5-3-8');
			wp_enqueue_script('ai-voice-agents');
			break;

		case 'jv':
			wp_enqueue_style('jv');
			break;

		case 'marketplace':
			wp_enqueue_style('swiper-css');
			wp_enqueue_style('marketplace');
			wp_enqueue_script('swiper-js');
			wp_enqueue_script('marketplace');
			break;

		case 'multilingual':
			wp_enqueue_style('multilingual');
			// multilingual.js intentionally empty.
			break;

		case 'personalize-mail':
			wp_enqueue_style('personalize');
			break;

		case 'prospect-enrichment':
			wp_enqueue_style('enrichment');
			break;

		case 'sitemap':
			wp_enqueue_style('sitemap-css');
			wp_enqueue_script('sitemap-js');
			break;

		case 'unified-mail':
			wp_enqueue_style('unified');
			break;

		case 'usa':
			wp_enqueue_style('usa-style');
			wp_enqueue_style('swiper-css');
			wp_enqueue_script('swiper-js');
			wp_enqueue_script('success-story-swiper');
			break;
	}
	wp_enqueue_style(BOTPHONIC_MODERN_STYLE, get_stylesheet_directory_uri() . '/assets/css/template-modernization.css', [BOTPHONIC_LANDING_STYLE], botphonic_child_asset_ver('/assets/css/template-modernization.css'));
}

/* ---- Fonts (Manrope, self-hosted) ---- */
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

/* ---- Page templates that load their own assets ---- */

/**
 * Pricing page (temp-pricings.php). The files are registered in
 * enqueue_child_theme_style(); the template adds the plan data (BP_PRICING)
 * on the same priority, after this runs.
 */
add_action('wp_enqueue_scripts', 'botphonic_enqueue_pricing_page', 30);
function botphonic_enqueue_pricing_page()
{
	if (!is_page_template('temp-pricings.php')) {
		return;
	}
	wp_enqueue_style('pricing');
	wp_enqueue_script('pricing');
}

/**
 * Ecommerce landing page (template-ecommerce-landing.php).
 * Priority 100 keeps its stylesheet after the theme's own.
 */
add_action('wp_enqueue_scripts', 'botphonic_enqueue_ecommerce_landing', 100);
function botphonic_enqueue_ecommerce_landing()
{
	if (!is_page_template('template-ecommerce-landing.php')) {
		return;
	}
	wp_enqueue_style('botphonic-ecommerce-landing', get_stylesheet_directory_uri() . '/assets/css/ecommerce-landing.css', array(), botphonic_child_asset_ver('/assets/css/ecommerce-landing.css'));
	wp_enqueue_script('botphonic-ecommerce-landing', get_stylesheet_directory_uri() . '/assets/js/ecommerce-landing.js', array(), botphonic_child_asset_ver('/assets/js/ecommerce-landing.js'), true);
}

/* ---- Small page stylesheets (moved out of inline <style> blocks) ---- */
// Priority 100 keeps them after the shared stylesheets, where the inline blocks used to sit.
add_action('wp_enqueue_scripts', 'botphonic_enqueue_small_page_styles', 100);
function botphonic_enqueue_small_page_styles()
{
	$sheets = array();
	if (is_404() || (function_exists('botphonic_is_410_request') && botphonic_is_410_request())) {
		$sheets[] = 'error-page';
	}
	if (is_page_template('temp-legal-page.php')) {
		$sheets[] = 'legal';
	}
	if (is_page('disclaimer')) {
		wp_enqueue_style('jv');
		$sheets[] = 'disclaimer';
	}
	if (is_page_template('thank-you.php')) {
		$sheets[] = 'thank-you';
	}
	if (is_page('nindex')) {
		$sheets[] = 'nindex';
	}
	foreach ($sheets as $sheet) {
		$path = '/assets/css/' . $sheet . '.css';
		wp_enqueue_style('botphonic-' . $sheet, get_stylesheet_directory_uri() . $path, array(), botphonic_child_asset_ver($path));
	}
}
