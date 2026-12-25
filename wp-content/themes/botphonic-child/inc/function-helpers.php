<?php

/**
 * HELPERS
 * Loaded from functions.php via $botphonic_includes.
 *
 * Small functions used by templates across the theme.
 */

function botphonic_customer_count()
{
	return number_format_i18n(BOTPHONIC_CUSTOMER_COUNT) . '+';
}
