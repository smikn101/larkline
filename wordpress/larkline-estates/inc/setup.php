<?php
/**
 * Theme setup: supports, menus, assets, body classes, editor and the Customizer.
 *
 * @package Larkline_Estates
 */

defined( 'ABSPATH' ) || exit;

/**
 * Theme supports and menu locations.
 */
function larkline_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );

	register_nav_menus(
		array(
			'primary'        => __( 'Primary navigation', 'larkline-estates' ),
			'footer'         => __( 'Footer: explore', 'larkline-estates' ),
			'footer-streets' => __( 'Footer: neighbourhoods', 'larkline-estates' ),
		)
	);
}
add_action( 'after_setup_theme', 'larkline_setup' );

/**
 * Styles and scripts.
 */
function larkline_assets() {
	$dir = get_template_directory();
	$uri = get_template_directory_uri();

	wp_enqueue_style( 'larkline-main', $uri . '/assets/css/main.css', array(), (string) filemtime( $dir . '/assets/css/main.css' ) );
	wp_enqueue_script( 'larkline-site', $uri . '/assets/js/site.js', array(), (string) filemtime( $dir . '/assets/js/site.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
}
add_action( 'wp_enqueue_scripts', 'larkline_assets' );

/**
 * Preload the two fonts every page uses first.
 */
function larkline_preload_fonts() {
	$uri = get_template_directory_uri() . '/assets/fonts/';
	foreach ( array( 'newsreader-latin-400-normal.woff2', 'dm-sans-latin-400-normal.woff2' ) as $file ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( $uri . $file ) );
	}
}
add_action( 'wp_head', 'larkline_preload_fonts', 1 );

/**
 * Mark the document as scripted before first paint, so reveal effects never hide content without JS.
 */
function larkline_js_class() {
	wp_print_inline_script_tag( 'document.documentElement.classList.add("js");' );
}
add_action( 'wp_head', 'larkline_js_class', 0 );

/**
 * Page-type body classes, and the dark body that shows behind the footer reveal.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function larkline_body_classes( $classes ) {
	$classes[] = 'pcl-bg-dark-1';

	if ( is_front_page() ) {
		$classes[] = 'is-home';
	} elseif ( is_singular( 'listing' ) ) {
		$classes[] = 'is-listing';
	} elseif ( is_singular( 'agent' ) ) {
		$classes[] = 'is-agent';
	} elseif ( is_page_template( 'page-templates/template-neighbourhood.php' ) ) {
		$classes[] = 'is-guide';
		$classes[] = larkline_hood_class( get_post_field( 'post_name', get_queried_object_id() ) );
	}

	return $classes;
}
add_filter( 'body_class', 'larkline_body_classes' );

/**
 * Page templates and pages that are built from Pencilino fields have no block content,
 * so the content editor is hidden for them.
 */
function larkline_hide_editor_for_template_pages() {
	if ( ! is_admin() ) {
		return;
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Reading the post being edited.
	$post_id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0;
	if ( ! $post_id || 'page' !== get_post_type( $post_id ) ) {
		return;
	}

	$template_pages = array( (int) get_option( 'page_on_front' ), (int) get_option( 'page_for_posts' ) );
	$template       = get_page_template_slug( $post_id );

	if ( in_array( $post_id, $template_pages, true ) || 0 === strpos( (string) $template, 'page-templates/' ) || 'brand-guide' === get_post_field( 'post_name', $post_id ) ) {
		remove_post_type_support( 'page', 'editor' );
	}
}
add_action( 'init', 'larkline_hide_editor_for_template_pages', 99 );

/**
 * Customizer: the video behind the "Why Larkline" section on the homepage.
 *
 * The video lives in the Media Library. Pencilino has no video field, so the
 * client swaps it here, in Appearance > Customize > Homepage video.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function larkline_customize( $wp_customize ) {
	$wp_customize->add_section(
		'larkline_home',
		array(
			'title'    => __( 'Homepage video', 'larkline-estates' ),
			'priority' => 160,
		)
	);
	$wp_customize->add_setting(
		'larkline_scrub_video',
		array(
			'type'              => 'theme_mod',
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'larkline_scrub_video',
			array(
				'label'       => __( 'Scroll video', 'larkline-estates' ),
				'description' => __( 'A short MP4, under 5 MB, encoded with a keyframe every few frames so it scrubs smoothly.', 'larkline-estates' ),
				'section'     => 'larkline_home',
				'mime_type'   => 'video',
			)
		)
	);
}
add_action( 'customize_register', 'larkline_customize' );

/**
 * Links to a part of the home page (#team, #valuation) are not "the current page",
 * so WordPress should not mark them as current on the home page.
 *
 * @param array    $atts Link attributes.
 * @param WP_Post  $item Menu item.
 * @return array
 */
function larkline_menu_hash_links( $atts, $item ) {
	if ( 'custom' === $item->type && false !== strpos( (string) $item->url, '#' ) ) {
		unset( $atts['aria-current'] );
	}
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'larkline_menu_hash_links', 10, 2 );

/**
 * Keep the thank-you page out of search results, so a visit to it only ever means a submitted request.
 *
 * @param array $robots Robots directives.
 * @return array
 */
function larkline_noindex_thank_you( $robots ) {
	if ( is_page_template( 'page-templates/template-thank-you.php' ) ) {
		$robots['noindex']  = true;
		$robots['nofollow'] = true;
		unset( $robots['max-image-preview'] );
	}
	return $robots;
}
add_filter( 'wp_robots', 'larkline_noindex_thank_you' );
