<?php
/**
 * Vanguard History Theme Customizer
 *
 * @package Vanguard_History
 */

/**
 * Default introduction for the Year Stories archive.
 *
 * @return string
 */
function vanguard_history_default_year_stories_intro() {
	return __( 'Explore firsthand accounts of past years, told by those who lived them.', 'vanguard-history' );
}

/**
 * Register theme settings and preview support in the Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function vanguard_history_customize_register( $wp_customize ) {
	$wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
	$wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';

	$wp_customize->add_section(
		'year_stories',
		array(
			'title' => __( 'Year Stories', 'vanguard-history' ),
		)
	);
	$wp_customize->add_setting(
		'year_stories_intro',
		array(
			'default'           => vanguard_history_default_year_stories_intro(),
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'year_stories_intro',
		array(
			'label'       => __( 'Archive introduction', 'vanguard-history' ),
			'description' => __( 'Shown above the year lists. Leave blank to hide the introduction.', 'vanguard-history' ),
			'section'     => 'year_stories',
			'type'        => 'textarea',
		)
	);

	if ( isset( $wp_customize->selective_refresh ) ) {
		$wp_customize->selective_refresh->add_partial(
			'blogname',
			array(
				'selector'        => '.site-title a',
				'render_callback' => 'vanguard_history_customize_partial_blogname',
			)
		);
		$wp_customize->selective_refresh->add_partial(
			'blogdescription',
			array(
				'selector'        => '.site-description',
				'render_callback' => 'vanguard_history_customize_partial_blogdescription',
			)
		);
	}
}
add_action( 'customize_register', 'vanguard_history_customize_register' );

/**
 * Render the site title for the selective refresh partial.
 *
 * @return void
 */
function vanguard_history_customize_partial_blogname() {
	bloginfo( 'name' );
}

/**
 * Render the site tagline for the selective refresh partial.
 *
 * @return void
 */
function vanguard_history_customize_partial_blogdescription() {
	bloginfo( 'description' );
}

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
function vanguard_history_customize_preview_js() {
	wp_enqueue_script( 'vanguard-history-customizer', get_template_directory_uri() . '/js/customizer.js', array( 'customize-preview' ), _S_VERSION, true );
}
add_action( 'customize_preview_init', 'vanguard_history_customize_preview_js' );
