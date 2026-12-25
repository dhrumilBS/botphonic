<?php

if (!function_exists('botphonic_user_schema_id')) {
	function botphonic_user_schema_id($user)
	{
		$user = $user instanceof WP_User ? $user : get_userdata((int) $user);
		if (!$user) {
			return '';
		}

		return trailingslashit(home_url()) . '#/schema/person/' . wp_hash($user->user_login . $user->ID);
	}
}

if (!function_exists('botphonic_person_schema_id')) {
	function botphonic_person_schema_id($slug)
	{
		$id = botphonic_user_schema_id(get_user_by('slug', $slug));

		return '' !== $id ? $id : home_url('/#/schema/person/' . $slug);
	}
}

if (!function_exists('botphonic_leadership_people')) {
	function botphonic_leadership_people()
	{
		$org_id = home_url('/#organization');

		return array(
			array(
				'@type' => 'Person',
				'@id' => botphonic_person_schema_id('bharat-godhani'),
				'name' => 'Bharat Godhani',
				'jobTitle' => 'Founder & CEO',
				'worksFor' => array('@id' => $org_id),
				'url' => home_url('/blog/author/bharat-godhani/'),
				'sameAs' => array('https://www.linkedin.com/in/bharat-godhani/'),
				'description' => 'Founder and CEO of Botphonic, which he founded in 2025. Over thirteen years building Bigscal, he has overseen more than 1,000 software projects across 25 countries. He designed Botphonic\'s end-to-end architecture and leads its product direction.',
				'knowsAbout' => array(
					'Voice AI',
					'Call automation',
					'Inbound calls',
					'Outbound calls',
					'Software architecture',
				),
			),
			array(
				'@type' => 'Person',
				'@id' => botphonic_person_schema_id('tosif-saiyad'),
				'name' => 'Tosif Saiyad',
				'jobTitle' => 'Chief Technology Officer',
				'worksFor' => array('@id' => $org_id),
				'url' => home_url('/blog/author/tosif-saiyad/'),
				'sameAs' => array('https://www.linkedin.com/in/tosif-saiyad-30a184140/'),
				'description' => 'CTO of Botphonic, leading engineering of its AI voice agents. In software development since 2014, with a background in backend development, APIs, cloud infrastructure and real-time applications. Led the work that brought Botphonic\'s response latency to about 300 milliseconds.',
				'knowsAbout' => array(
					'Voice AI',
					'Telephony',
					'Real-time applications',
					'APIs and integrations',
					'Cloud infrastructure',
				),
			),
		);
	}
}

add_filter('wpseo_schema_graph', function ($graph, $context) {

	foreach ($graph as &$node) {
		$types = isset($node['@type']) ? (array) $node['@type'] : [];
		if (in_array('Organization', $types, true)) {
			$node['description'] = 'Botphonic is an AI-powered call assistant platform that helps businesses automate and scale customer communication with smart voice technology.';
			$node['email'] = 'contact@botphonic.ai';

			$node['founder'] = [
				'@id' => botphonic_person_schema_id('bharat-godhani'),
			];
			$node['foundingDate'] = '2025';

			$node['address'] = [
				'@type' => 'PostalAddress',
				'streetAddress' => '1915, 447 Broadway, 2nd Floor',
				'addressLocality' => 'New York',
				'addressRegion' => 'NY',
				'postalCode' => '10013',
				'addressCountry' => 'US',
			];

			break;
		}
	}
	unset($node);

	$present = array();
	foreach ($graph as $index => $node) {
		if (!empty($node['@id'])) {
			$present[$node['@id']] = $index;
		}
	}
	foreach (botphonic_leadership_people() as $person) {
		if (!isset($present[$person['@id']])) {
			$graph[] = $person;
			continue;
		}

		$index = $present[$person['@id']];
		foreach ($person as $key => $value) {
			if ('sameAs' === $key) {
				$graph[$index]['sameAs'] = array_values(array_unique(array_merge((array) ($graph[$index]['sameAs'] ?? array()), (array) $value)));
			} elseif (empty($graph[$index][$key])) {
				$graph[$index][$key] = $value;
			}
		}
	}

	return $graph;
}, 10, 2);

add_filter('wpseo_schema_graph', function ($graph) {

	if (!function_exists('botphonic_is_alt_archive_view') || !botphonic_is_alt_archive_view() || is_search()) {
		return $graph;
	}

	$items = array();
	$position = 0;

	$alt_posts = (array) $GLOBALS['wp_query']->posts;

	if (!is_paged() && function_exists('botphonic_alt_legacy_posts')) {
		$alt_posts = array_merge($alt_posts, botphonic_alt_legacy_posts());
	}

	foreach ($alt_posts as $alt_post) {
		$items[] = array(
			'@type' => 'ListItem',
			'position' => ++$position,
			'url' => get_permalink($alt_post),
			'name' => wp_strip_all_tags(get_the_title($alt_post)),
		);
	}

	if (!$items) {
		return $graph;
	}

	foreach ($graph as &$node) {
		$types = isset($node['@type']) ? (array) $node['@type'] : array();

		if (!in_array('CollectionPage', $types, true)) {
			continue;
		}

		$list_id = $node['@id'] . '#itemlist';
		$node['about'] = array('@id' => home_url('/#organization'));
		$node['mainEntity'] = array('@id' => $list_id);

		$graph[] = array(
			'@type' => 'ItemList',
			'@id' => $list_id,
			'name' => __('Botphonic comparison guides', 'botphonic'),
			'numberOfItems' => count($items),
			'itemListOrder' => 'https://schema.org/ItemListOrderDescending',
			'itemListElement' => $items,
		);
		break;
	}
	unset($node);

	return $graph;
}, 30);

add_filter('wpseo_schema_article_type', function ($type, $indexable) {

	$article_post_types = array();
	if (function_exists('botphonic_alt_post_type')) {
		$article_post_types[] = botphonic_alt_post_type();
	}
	if (function_exists('botphonic_story_post_type')) {
		$article_post_types[] = botphonic_story_post_type();
	}

	if (
		'None' === $type
		&& isset($indexable->object_sub_type)
		&& in_array($indexable->object_sub_type, $article_post_types, true)
	) {
		return 'Article';
	}

	return $type;
}, 10, 2);

add_filter('wpseo_schema_article', function ($data) {

	if (function_exists('botphonic_is_alt_single_view') && botphonic_is_alt_single_view()) {
		unset($data['wordCount']);
	}

	if (function_exists('botphonic_is_story_single_view') && botphonic_is_story_single_view()) {
		$data['author'] = array('@id' => home_url('/#organization'));
	}

	return $data;
});

add_filter('wpseo_schema_needs_author', function ($is_needed) {

	if (function_exists('botphonic_is_story_single_view') && botphonic_is_story_single_view()) {
		return false;
	}

	return $is_needed;
});

function botphonic_schema_decode_entities($value)
{
	if (is_array($value)) {
		foreach ($value as $key => $item) {
			$value[$key] = botphonic_schema_decode_entities($item);
		}
		return $value;
	}

	if (!is_string($value) || false === strpos($value, '&')) {
		return $value;
	}

	return preg_replace_callback(
		'/&(?:#\d+|#x[0-9a-f]+|[a-z][a-z0-9]*);/i',
		static function ($match) {
			$char = html_entity_decode($match[0], ENT_QUOTES | ENT_HTML5, 'UTF-8');
			return ('<' === $char || '>' === $char) ? $match[0] : $char;
		},
		$value
	);
}
add_filter('wpseo_schema_graph', 'botphonic_schema_decode_entities', 999);

add_action('after_setup_theme', function () {
	remove_filter('understrap_body_attributes', 'understrap_default_body_attributes');
});

add_filter('post_class', function ($classes) {
	return array_values(array_diff($classes, array('hentry')));
});

if (!function_exists('botphonic_graph_has_type')) {
	function botphonic_graph_has_type($graph, $type)
	{
		foreach ((array) $graph as $node) {
			$types = isset($node['@type']) ? (array) $node['@type'] : array();
			if (in_array($type, $types, true)) {
				return true;
			}
		}
		return false;
	}
}

add_filter('wpseo_schema_graph', function ($data) {

	if (!is_singular())
		return $data;

	global $post;
	if (!$post)
		return $data;

	$content = $post->post_content;
	$video_id = null;
	$video_patterns = array(
		'~<iframe[^>]+youtube(?:-nocookie)?\.com/embed/([A-Za-z0-9_-]{11})~i',
		'~\[embed[^\]]*\]\s*https?://(?:www\.|m\.)?(?:youtube\.com/(?:watch\?(?:[^\s\[]*&)?v=|shorts/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})~i',
		'~^\s*https?://(?:www\.|m\.)?(?:youtube\.com/(?:watch\?(?:\S*&)?v=|shorts/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})\S*\s*$~mi',
	);
	foreach ($video_patterns as $video_pattern) {
		if (preg_match($video_pattern, $content, $matches)) {
			$video_id = $matches[1];
			break;
		}
	}

	if (!$video_id)
		return $data;

	if (botphonic_graph_has_type($data, 'VideoObject')) {
		return $data;
	}

	$video_url = "https://www.youtube.com/watch?v={$video_id}";
	$embed_url = "https://www.youtube.com/embed/{$video_id}";
	$thumbnail = "https://i.ytimg.com/vi/{$video_id}/hqdefault.jpg";
	$post_title = get_the_title($post);
	$description = has_excerpt($post->ID)
		? wp_strip_all_tags(get_the_excerpt($post))
		: wp_trim_words(wp_strip_all_tags($post->post_content), 30);

	$data[] = [
		'@type' => 'VideoObject',
		'@id' => get_permalink($post) . '#video',
		'name' => $post_title,
		'description' => $description,
		'thumbnailUrl' => [$thumbnail],
		'uploadDate' => get_the_date('c', $post),
		'contentUrl' => $video_url,
		'embedUrl' => $embed_url,
		'mainEntityOfPage' => [
			'@id' => get_permalink($post) . '#webpage',
		],
		'publisher' => [
			'@id' => home_url('/#organization'),
		],
	];

	return $data;
}, 10, 1);

add_filter('wpseo_schema_graph', function ($graph, $context) {

	if (!is_page(23537)) {
		return $graph;
	}
	foreach ($graph as $node) {
		if (($node['@id'] ?? '') === home_url('/#product')) {
			return $graph;
		}
	}

	$pricing_url = get_permalink(2027);
	if (!$pricing_url) {
		$pricing_url = home_url('/pricing/');
	}

	$graph[] = [
		'@type' => 'Product',
		'@id' => home_url('/#product'),
		'name' => 'Botphonic AI Voice Agent',
		'description' => 'Botphonic picks up in under 300 ms, holds a natural conversation, books the appointment, updates your CRM and sends your team a summary. One AI phone agent for inbound answering, outbound campaigns and full call-center workloads.',
		'url' => home_url('/'),
		'image' => content_url('/uploads/2025/04/botPhonic-See-AI-in-action.webp'),
		'brand' => [
			'@type' => 'Brand',
			'name' => 'Botphonic',
		],
		'category' => 'AI voice agent software',
		'offers' => [
			'@type' => 'Offer',
			'price' => '0.12',
			'priceCurrency' => 'USD',
			'availability' => 'https://schema.org/InStock',
			'url' => $pricing_url,
			'seller' => [
				'@id' => home_url('/#organization'),
			],
			'priceSpecification' => [
				'@type' => 'UnitPriceSpecification',
				'price' => '0.12',
				'priceCurrency' => 'USD',
				'unitCode' => 'MIN',
				'unitText' => 'minute',
			],
		],
		'mainEntityOfPage' => [
			'@id' => is_object($context) && !empty($context->main_schema_id) ? (string) $context->main_schema_id : home_url('/'),
		],
	];

	if (botphonic_graph_has_type($graph, 'FAQPage')) {
		return $graph;
	}

	$graph[] = [
		'@type' => 'FAQPage',
		'@id' => home_url('/#faq'),
		'mainEntity' => [
			[
				'@type' => 'Question',
				'name' => 'What is an AI voice agent?',
				'acceptedAnswer' => [
					'@type' => 'Answer',
					'text' => "An AI voice agent is software that holds a real phone conversation on your behalf. It answers or places calls, understands what the caller wants, takes an action such as booking an appointment or updating a CRM record, and hands your team a summary. Botphonic's agents respond in under 300 ms so the conversation feels natural.",
				],
			],
			[
				'@type' => 'Question',
				'name' => 'How is an AI answering service different from a human answering service?',
				'acceptedAnswer' => [
					'@type' => 'Answer',
					'text' => 'A human answering service takes messages and passes them on. An AI answering service like Botphonic answers instantly, 24/7, handles unlimited simultaneous calls, books directly into your calendar and updates your CRM, at a per-minute cost that is a fraction of staffed services.',
				],
			],
			[
				'@type' => 'Question',
				'name' => 'Can the AI receptionist book appointments into my calendar?',
				'acceptedAnswer' => [
					'@type' => 'Answer',
					'text' => 'Yes. The AI receptionist checks live availability in Google Calendar, Outlook or your scheduling tool, offers open slots to the caller, confirms the booking and sends a confirmation. It also updates the contact record in Salesforce, HubSpot or Zoho.',
				],
			],
			[
				'@type' => 'Question',
				'name' => 'Can Botphonic make outbound calls as well as answer them?',
				'acceptedAnswer' => [
					'@type' => 'Answer',
					'text' => 'Yes. The same AI phone agent runs outbound campaigns: lead follow-up, appointment reminders, payment reminders, surveys and re-engagement. Batch calling runs thousands of calls in parallel with branded caller ID and TCPA-compliant controls.',
				],
			],
			[
				'@type' => 'Question',
				'name' => 'Does it work with my existing phone system?',
				'acceptedAnswer' => [
					'@type' => 'Answer',
					'text' => 'Yes. Botphonic connects over SIP trunking to Twilio, Telnyx, Plivo and most VoIP providers, so you keep your current numbers. You can also buy new local or toll-free numbers inside the platform.',
				],
			],
			[
				'@type' => 'Question',
				'name' => 'Which languages does the AI voice agent speak?',
				'acceptedAnswer' => [
					'@type' => 'Answer',
					'text' => 'Botphonic speaks 50+ languages and switches language mid-call when the caller does. This includes English variants, Spanish, French, German, Arabic, Hindi, Gujarati, Marathi, Tamil and other Indian languages.',
				],
			],
			[
				'@type' => 'Question',
				'name' => 'Is Botphonic HIPAA and PCI DSS compliant?',
				'acceptedAnswer' => [
					'@type' => 'Answer',
					'text' => 'Botphonic is built for regulated calls: HIPAA-ready workflows for healthcare, PCI DSS-compliant payment capture, GDPR-aligned data handling, SOC 2 Type II ready controls, continuous penetration testing, encryption in transit and at rest, and role-based access to recordings and transcripts.',
				],
			],
			[
				'@type' => 'Question',
				'name' => 'How much does an AI call center cost?',
				'acceptedAnswer' => [
					'@type' => 'Answer',
					'text' => 'Botphonic is priced at $0.12 per minute of talk time, with no seat licenses and no minimum call volume. Every plan starts with a 14-day free trial.',
				],
			],
		],
	];

	return $graph;
}, 20, 2);

add_filter('wpseo_schema_webpage_type', function ($type) {
	if (!is_page_template(BOTPHONIC_ABOUT_TEMPLATE)) {
		return $type;
	}
	$types = (array) $type;
	if (!in_array('AboutPage', $types, true)) {
		$types[] = 'AboutPage';
	}
	return $types;
});

add_filter('wpseo_schema_graph', function ($graph, $context) {

	if (!is_page_template(BOTPHONIC_ABOUT_TEMPLATE)) {
		return $graph;
	}

	$org_id = home_url('/#organization');

	$bharat_id = botphonic_person_schema_id('bharat-godhani');
	$tosif_id = botphonic_person_schema_id('tosif-saiyad');
	$page_url = get_permalink();

	foreach ($graph as $node) {
		if (($node['@id'] ?? '') === $bharat_id) {
			return $graph;
		}
	}

	foreach ($graph as $i => $node) {
		if (($node['@id'] ?? '') === $org_id) {
			if (empty($node['foundingDate'])) {
				$graph[$i]['foundingDate'] = '2025';
			}
			if (empty($node['founder'])) {
				$graph[$i]['founder'] = array('@id' => $bharat_id);
			}
			break;
		}
	}

	$graph[] = array(
		'@type' => 'Person',
		'@id' => $bharat_id,
		'name' => 'Bharat Godhani',
		'jobTitle' => 'Founder & CEO',
		'worksFor' => array('@id' => $org_id),
		'url' => home_url('/blog/author/bharat-godhani/'),
		'sameAs' => array('https://www.linkedin.com/in/bharat-godhani/'),
	);
	$graph[] = array(
		'@type' => 'Person',
		'@id' => $tosif_id,
		'name' => 'Tosif Saiyad',
		'jobTitle' => 'Chief Technology Officer',
		'worksFor' => array('@id' => $org_id),
		'url' => home_url('/blog/author/tosif-saiyad/'),
		'sameAs' => array('https://www.linkedin.com/in/tosif-saiyad-30a184140/'),
	);

	if (botphonic_graph_has_type($graph, 'FAQPage') || !function_exists('botphonic_about_faq_items')) {
		return $graph;
	}

	$questions = array();
	foreach (botphonic_about_faq_items() as $item) {
		$questions[] = array(
			'@type' => 'Question',
			'name' => $item['q'],
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text' => $item['a'],
			),
		);
	}

	$graph[] = array(
		'@type' => 'FAQPage',
		'@id' => trailingslashit($page_url) . '#faq',
		'mainEntity' => $questions,
	);

	return $graph;
}, 20, 2);

add_filter('wpseo_schema_webpage_type', function ($type) {
	if (!is_page_template(BOTPHONIC_CONTACT_TEMPLATE)) {
		return $type;
	}
	$types = (array) $type;
	if (!in_array('ContactPage', $types, true)) {
		$types[] = 'ContactPage';
	}
	return $types;
});

add_filter('wpseo_schema_graph', function ($graph, $context) {

	if (!is_page_template(BOTPHONIC_CONTACT_TEMPLATE)) {
		return $graph;
	}

	$org_id = home_url('/#organization');

	foreach ($graph as $i => $node) {
		if (($node['@id'] ?? '') !== $org_id) {
			continue;
		}
		if (empty($node['contactPoint'])) {
			$graph[$i]['contactPoint'] = array(
				array(
					'@type' => 'ContactPoint',
					'contactType' => 'sales',
					'email' => 'contact@botphonic.ai',
					'url' => get_permalink(),
					'availableLanguage' => 'English',
				),
				array(
					'@type' => 'ContactPoint',
					'contactType' => 'customer support',
					'email' => 'contact@botphonic.ai',
					'url' => 'https://docs.botphonic.ai/',
					'availableLanguage' => 'English',
				),
			);
		}
		break;
	}

	return $graph;
}, 20, 2);

/**
 * Ecommerce landing page: FAQPage built from the same list the page prints
 * (botphonic_ecommerce_faq_items() in inc/function-pages.php).
 */
add_filter('wpseo_schema_graph', function ($graph, $context) {
	if (!is_page_template('template-ecommerce-landing.php') || !function_exists('botphonic_ecommerce_faq_items')) {
		return $graph;
	}
	if (botphonic_graph_has_type($graph, 'FAQPage')) {
		return $graph;
	}

	$questions = array();
	foreach (botphonic_ecommerce_faq_items() as $group) {
		foreach ($group['items'] as $item) {
			$questions[] = array(
				'@type' => 'Question',
				'name' => $item['q'],
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text' => $item['a'],
				),
			);
		}
	}

	$graph[] = array(
		'@type' => 'FAQPage',
		'@id' => trailingslashit(get_permalink()) . '#faq',
		'mainEntity' => $questions,
	);

	return $graph;
}, 20, 2);
