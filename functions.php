<?php
/**
 * Ardian Tailwind Classic functions and definitions
 *
 * @package ardian-tailwind-classic
 */

if ( ! function_exists( 'ardian_tailwind_classic_setup' ) ) :
	function ardian_tailwind_classic_setup() {

		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );

		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
			)
		);

		add_theme_support( 'align-wide' );

		register_nav_menus(
			array(
				'primary' => esc_html__( 'Primary Menu', 'ardian-tailwind-classic' ),
				'footer'  => esc_html__( 'Footer Menu', 'ardian-tailwind-classic' ),
			)
		);
	}
endif;
add_action( 'after_setup_theme', 'ardian_tailwind_classic_setup' );

/**
 * Enqueue scripts and styles with cache-busting.
 */
function ardian_tailwind_classic_scripts() {

	$css_path = get_template_directory() . '/dist/css/app.css';
	$js_path  = get_template_directory() . '/dist/js/app.js';

	$css_uri = get_template_directory_uri() . '/dist/css/app.css';
	$js_uri  = get_template_directory_uri() . '/dist/js/app.js';

	// Enqueue CSS if exists
	if ( file_exists( $css_path ) ) {
		wp_enqueue_style(
			'ardian-tailwind-classic-style',
			$css_uri,
			array(),
			filemtime( $css_path )
		);
	}

	// Enqueue JS if exists
	if ( file_exists( $js_path ) ) {
		wp_enqueue_script(
			'ardian-tailwind-classic-script',
			$js_uri,
			array(),
			filemtime( $js_path ),
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'ardian_tailwind_classic_scripts' );

/**
 * Add defer to main script
 */
add_filter( 'script_loader_tag', function ( $tag, $handle ) {
	if ( 'ardian-tailwind-classic-script' === $handle ) {
		return str_replace( '<script ', '<script defer ', $tag );
	}
	return $tag;
}, 10, 2 );
