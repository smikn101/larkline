<?php
/**
 * Larkline: no file editing.
 *
 * Switches off the theme and plugin file editors in the dashboard. Turn the
 * snippet off to bring them back.
 */

if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
	define( 'DISALLOW_FILE_EDIT', true );
}
add_filter(
	'map_meta_cap',
	function ( $caps, $cap ) {
		if ( in_array( $cap, array( 'edit_themes', 'edit_plugins', 'edit_files' ), true ) ) {
			return array( 'do_not_allow' );
		}
		return $caps;
	},
	10,
	2
);
