<?php

/**
 * ABOUT AND CONTACT PAGES
 * Loaded from functions.php via $botphonic_includes.
 *
 * Assets and FAQ content for template-about.php and temp-contact.php,
 * and the FAQ content for template-ecommerce-landing.php.
 * The FAQ functions also feed the FAQPage schema (inc/function-schema.php).
 */

/* ---- About page (template-about.php) ---- */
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

/* ---- Contact page (temp-contact.php) ---- */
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

/* ---- Ecommerce landing page (template-ecommerce-landing.php) ---- */
if (!function_exists('botphonic_ecommerce_faq_items')) {
	/**
	 * Ecommerce landing page FAQ, grouped. The template prints it and
	 * inc/function-schema.php sends the same text to Yoast as FAQPage schema.
	 *
	 * @return array[] Each group: 'title' and 'items' (each item: 'q', 'a').
	 */
	function botphonic_ecommerce_faq_items()
	{
		return array(
			array(
				'title' => 'Setting it up',
				'items' => array(
					array('q' => 'Does it work with Shopify?', 'a' => 'Yes, through Shopify’s API. It isn’t a one-click app, so you’ll need someone comfortable with API settings. By default, Shopify only shares the last 60 days of orders. Older ones need extra approval from Shopify.'),
					array('q' => 'Does it work with WooCommerce?', 'a' => 'Yes, through WooCommerce’s API, so it can look up orders. WooCommerce doesn’t keep track of abandoned carts by itself. For cart calls, you’ll need a cart plugin that can pass them on.'),
					array('q' => 'Can it make calls before my store’s connected?', 'a' => 'Yes. Upload a list of recent buyers, or of shoppers who agreed to calls. You don’t need a developer for that.'),
					array('q' => 'Can I keep my phone number?', 'a' => 'Yes. If it’s with Twilio, Telnyx, Plivo or Exotel, connect it directly. If it’s with another provider, check whether they can forward calls to your Botphonic number, and test it with a real call. Don’t cancel or move anything first.'),
					array('q' => 'Does it create tickets in our helpdesk?', 'a' => 'Not out of the box. There’s no ready-made link to Gorgias or Zendesk. It can send each call’s details to another system or a Google Sheet, so someone technical can turn them into tickets.'),
				),
			),
			array(
				'title' => 'On the phone',
				'items' => array(
					array('q' => 'Is this an AI receptionist or an answering service?', 'a' => 'It does the job of both: it answers your store’s calls day and night. It’s AI, not a person, and it also makes calls about abandoned carts and feedback.'),
					array('q' => 'Will customers know it’s AI?', 'a' => 'They will if you say so in the greeting, and you should. You write the greeting. Callers can ask for a person once you’ve set up a transfer.'),
					array('q' => 'Do shoppers have to agree to cart calls?', 'a' => 'In the US, yes. You need a shopper’s written consent before an AI voice calls to sell them something. A clearly worded, optional checkbox at checkout is one way to ask. Rules differ by country, and feedback calls have rules too, so check yours with a lawyer first.'),
					array('q' => 'Does it know what was in the cart?', 'a' => 'Not by default. Your store sends the shopper’s name, email and phone number. The agent asks what they were looking at, then answers from your pages.'),
					array('q' => 'Is there a feedback page my customers log in to?', 'a' => 'No. Customers give feedback by talking, on a call the agent makes or one they make to you. Your team sees the answers in a Google Sheet or your own system.'),
					array('q' => 'What happens if my store’s system is down?', 'a' => 'The lookup fails, and the agent says the line you wrote for that moment. A good one is: “I can’t see orders right now. Can I take your number and have someone call you?”'),
					array('q' => 'How many calls can it take at once?', 'a' => 'Between 5 and 15, depending on your plan. If you need more, ask us about Enterprise.'),
				),
			),
			array(
				'title' => 'Payments and data',
				'items' => array(
					array('q' => 'Can it take payments or issue refunds?', 'a' => 'We’d have it do neither. It can text a link to your own checkout, and refund decisions stay with your team.'),
					array('q' => 'Are calls recorded, and is customer data safe?', 'a' => 'You can switch recordings and transcripts on or off. Data is encrypted while it’s sent and stored, and isn’t used to train AI without your explicit consent. Many places require you to tell people they’re being recorded, so put it in the greeting.'),
					array('q' => 'What if I want to stop?', 'a' => 'Cancel during the 14-day trial and you won’t be charged for a plan. The $1 card check comes back within 48 hours. Starter and Pro have no setup fee or long-term contract.'),
				),
			),
		);
	}
}
