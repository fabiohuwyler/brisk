<?php
/**
 * Brisk functions and definitions.
 *
 * @package Brisk
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme setup.
 */
function brisk_setup() {
	add_editor_style( 'assets/css/theme.css' );
	load_theme_textdomain( 'brisk', get_template_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'brisk_setup' );

/**
 * Front-end styles.
 */
function brisk_enqueue_styles() {
	$version = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'brisk-theme', get_template_directory_uri() . '/assets/css/theme.css', array(), $version );
}
add_action( 'wp_enqueue_scripts', 'brisk_enqueue_styles' );

/**
 * Block style variations.
 */
function brisk_register_block_styles() {
	register_block_style(
		'core/group',
		array(
			'name'  => 'brisk-marquee',
			'label' => __( 'Ticker', 'brisk' ),
		)
	);
	register_block_style(
		'core/group',
		array(
			'name'  => 'brisk-card',
			'label' => __( 'Outlined card', 'brisk' ),
		)
	);
	register_block_style(
		'core/paragraph',
		array(
			'name'  => 'brisk-label',
			'label' => __( 'Section label', 'brisk' ),
		)
	);
	register_block_style(
		'core/separator',
		array(
			'name'  => 'brisk-thick',
			'label' => __( 'Thick', 'brisk' ),
		)
	);
	register_block_style(
		'core/list',
		array(
			'name'  => 'brisk-ruled',
			'label' => __( 'Ruled', 'brisk' ),
		)
	);
}
add_action( 'init', 'brisk_register_block_styles' );

/**
 * Pattern category.
 */
function brisk_register_pattern_categories() {
	register_block_pattern_category(
		'brisk',
		array(
			'label'       => __( 'Brisk', 'brisk' ),
			'description' => __( 'Sections for a Brisk one-page site.', 'brisk' ),
		)
	);
}
add_action( 'init', 'brisk_register_pattern_categories' );
