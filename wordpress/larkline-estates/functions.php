<?php
/**
 * Larkline Estates theme.
 *
 * The theme owns the design. Listings, agents, neighbourhoods and the valuation
 * form handling live in FluentSnippets, so a redesign never takes them away.
 *
 * @package Larkline_Estates
 */

defined( 'ABSPATH' ) || exit;

define( 'LARKLINE_VERSION', '1.0.0' );

require get_template_directory() . '/inc/pencilino.php';
require get_template_directory() . '/inc/setup.php';
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/properties.php';

/**
 * The attachment ID of one of the theme's starting images, imported into the
 * Media Library when the site was built. Used only as a Pencilino default.
 *
 * @param string $key Image key.
 * @return int
 */
function larkline_media( $key ) {
	$media = get_option( 'larkline_media', array() );
	return is_array( $media ) && isset( $media[ $key ] ) ? (int) $media[ $key ] : 0;
}
