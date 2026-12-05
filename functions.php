<?php
/**
 * XO Sage Events child theme functions.
 *
 * @package XO_Sageevents
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue the compiled child stylesheet after xo-dna-main.
 */
function xo_sageevents_enqueue_styles(): void {
	$relative = '/assets/css/main.css';
	$path     = get_stylesheet_directory() . $relative;

	if ( ! file_exists( $path ) ) {
		return;
	}

	wp_enqueue_style(
		'xo-sageevents-main',
		get_stylesheet_directory_uri() . $relative,
		wp_style_is( 'xo-dna-main', 'registered' ) ? array( 'xo-dna-main' ) : array(),
		(string) filemtime( $path )
	);
}
add_action( 'wp_enqueue_scripts', 'xo_sageevents_enqueue_styles', 20 );

/**
 * Load the same stylesheet in the block editor so patterns preview as they render.
 */
function xo_sageevents_editor_styles(): void {
	add_editor_style( 'assets/css/main.css' );
}
add_action( 'after_setup_theme', 'xo_sageevents_editor_styles', 20 );

/**
 * Child-theme patterns live in the "Theme" category (see xo-dna/_docs/block-patterns.md).
 */
function xo_sageevents_register_pattern_categories(): void {
	register_block_pattern_category(
		'theme',
		array( 'label' => __( 'Theme', 'xo-sageevents' ) )
	);
}
add_action( 'init', 'xo_sageevents_register_pattern_categories' );

/**
 * Section color presets. Colors live in child CSS tokens so they can change
 * in one place (assets/css/src/tokens.css).
 */
add_filter(
	'xo_dna_section_presets',
	function ( $presets ) {
		$presets['sage']  = array( 'label' => 'Sage (dark green)', 'css' => true );
		$presets['cream'] = array( 'label' => 'Cream', 'css' => true );
		$presets['leaf']  = array( 'label' => 'Leaf (light green)', 'css' => true );
		return $presets;
	}
);

/**
 * Theme image URL helper for patterns.
 *
 * @param string $file File name in assets/images.
 */
function xo_sageevents_image( string $file ): string {
	return esc_url( get_stylesheet_directory_uri() . '/assets/images/' . $file );
}

require_once get_stylesheet_directory() . '/includes/catering-form.php';
