<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @package Vanguard_History
 */

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function vanguard_history_body_classes( $classes ) {
	// Adds a class of hfeed to non-singular pages.
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}

	// Adds a class of no-sidebar when there is no sidebar present.
	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'no-sidebar';
	}

	return $classes;
}
add_filter( 'body_class', 'vanguard_history_body_classes' );

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function vanguard_history_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'vanguard_history_pingback_header' );

/**
 * Adds the ordinal suffix to a placement, for example 1 becomes 1st.
 *
 * Anything other than a positive whole number is returned unchanged.
 *
 * @param mixed $placement Placement as entered in the custom field.
 * @return string
 */
function vanguard_history_ordinal( $placement ) {
	$placement = trim( (string) $placement );

	if ( ! ctype_digit( $placement ) || 0 === (int) $placement ) {
		return $placement;
	}

	// 11, 12 and 13 end in "th", unlike 1, 2 and 3.
	$last_two = (int) $placement % 100;
	if ( $last_two >= 11 && $last_two <= 13 ) {
		return $placement . 'th';
	}

	$suffixes = array(
		1 => 'st',
		2 => 'nd',
		3 => 'rd',
	);

	return $placement . ( $suffixes[ $last_two % 10 ] ?? 'th' );
}
