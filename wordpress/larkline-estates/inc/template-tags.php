<?php
/**
 * Template helpers. Listings, agents and neighbourhoods come from the site
 * snippets; every helper checks that they exist first, so a switched-off
 * snippet never breaks a page.
 *
 * @package Larkline_Estates
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether the listing post type from the snippets is available.
 *
 * @return bool
 */
function larkline_has_listings() {
	return post_type_exists( 'listing' );
}

/**
 * Whether the agent post type from the snippets is available.
 *
 * @return bool
 */
function larkline_has_agents() {
	return post_type_exists( 'agent' );
}

/**
 * Everything a template needs about one listing.
 *
 * @param int $post_id Listing ID.
 * @return array
 */
function larkline_listing( $post_id ) {
	$hood  = taxonomy_exists( 'neighbourhood' ) ? get_the_terms( $post_id, 'neighbourhood' ) : false;
	$type  = taxonomy_exists( 'home_type' ) ? get_the_terms( $post_id, 'home_type' ) : false;
	$ids   = array_filter( array_map( 'absint', explode( ',', (string) get_post_meta( $post_id, 'listing_gallery', true ) ) ) );
	$agent = (int) get_post_meta( $post_id, 'listing_agent', true );

	return array(
		'id'       => $post_id,
		'title'    => get_the_title( $post_id ),
		'url'      => get_permalink( $post_id ),
		'price'    => (int) get_post_meta( $post_id, 'listing_price', true ),
		'status'   => (string) get_post_meta( $post_id, 'listing_status', true ),
		'beds'     => (string) get_post_meta( $post_id, 'listing_beds', true ),
		'baths'    => (string) get_post_meta( $post_id, 'listing_baths', true ),
		'sqft'     => (int) get_post_meta( $post_id, 'listing_sqft', true ),
		'cross'    => (string) get_post_meta( $post_id, 'listing_cross_streets', true ),
		'featured' => (bool) get_post_meta( $post_id, 'listing_featured', true ),
		'agent'    => $agent && 'agent' === get_post_type( $agent ) ? $agent : 0,
		'hood'     => $hood && ! is_wp_error( $hood ) ? $hood[0] : null,
		'type'     => $type && ! is_wp_error( $type ) ? $type[0] : null,
		'gallery'  => $ids,
	);
}

/**
 * Everything a template needs about one agent.
 *
 * @param int $post_id Agent ID.
 * @return array
 */
function larkline_agent( $post_id ) {
	$name  = get_the_title( $post_id );
	$parts = explode( ' ', trim( $name ) );
	$hoods = taxonomy_exists( 'neighbourhood' ) ? get_the_terms( $post_id, 'neighbourhood' ) : false;

	return array(
		'id'       => $post_id,
		'name'     => $name,
		'first'    => $parts[0],
		'url'      => get_permalink( $post_id ),
		'role'     => (string) get_post_meta( $post_id, 'agent_role', true ),
		'phone'    => (string) get_post_meta( $post_id, 'agent_phone', true ),
		'whatsapp' => (string) get_post_meta( $post_id, 'agent_whatsapp', true ),
		'email'    => (string) get_post_meta( $post_id, 'agent_email', true ),
		'line'     => (string) get_post_meta( $post_id, 'agent_line', true ),
		'hoods'    => $hoods && ! is_wp_error( $hoods ) ? $hoods : array(),
	);
}

/**
 * A price as Vancouver buyers read it: $2,195,000.
 *
 * @param int $amount Whole dollars.
 * @return string
 */
function larkline_price( $amount ) {
	return '$' . number_format_i18n( (int) $amount );
}

/**
 * The badge style for a listing status.
 *
 * @param string $status Status value.
 * @return string
 */
function larkline_status_class( $status ) {
	if ( 'Sold' === $status ) {
		return 'pcl-badge-3 badge-sold';
	}
	if ( 'Under contract' === $status ) {
		return 'pcl-badge-4 badge-contract';
	}
	return 'pcl-badge-2 badge-sale';
}

/**
 * Digits only, for tel: links.
 *
 * @param string $phone Phone number as written.
 * @return string
 */
function larkline_tel( $phone ) {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', $phone );
}

/**
 * WhatsApp link for a number written as 604-555-0111.
 *
 * @param string $phone Phone number.
 * @return string
 */
function larkline_whatsapp( $phone ) {
	$digits = preg_replace( '/[^0-9]/', '', $phone );
	if ( 10 === strlen( $digits ) ) {
		$digits = '1' . $digits;
	}
	return 'https://wa.me/' . $digits;
}

/**
 * The neighbourhood guide page for a neighbourhood term, when one exists.
 *
 * Guides are child pages of the Neighbourhoods page with the same slug as the term.
 *
 * @param WP_Term|null $term Term.
 * @return WP_Post|null
 */
function larkline_guide_for_term( $term ) {
	if ( ! $term ) {
		return null;
	}
	$page = get_page_by_path( 'neighbourhoods/' . $term->slug );
	return $page && 'publish' === $page->post_status ? $page : null;
}

/**
 * The neighbourhood term that matches a guide page.
 *
 * @param int $page_id Guide page ID.
 * @return WP_Term|null
 */
function larkline_term_for_guide( $page_id ) {
	if ( ! taxonomy_exists( 'neighbourhood' ) ) {
		return null;
	}
	$term = get_term_by( 'slug', get_post_field( 'post_name', $page_id ), 'neighbourhood' );
	return $term instanceof WP_Term ? $term : null;
}

/**
 * Where a neighbourhood link goes: its guide, or its properties archive.
 *
 * @param WP_Term $term Term.
 * @return string
 */
function larkline_hood_url( $term ) {
	$guide = larkline_guide_for_term( $term );
	if ( $guide ) {
		return get_permalink( $guide );
	}
	$link = get_term_link( $term );
	return is_wp_error( $link ) ? add_query_arg( 'area', $term->slug, larkline_page_url( 'properties' ) ) : $link;
}

/**
 * The URL of a page by its path, with the homepage as fallback.
 *
 * @param string $path Page path.
 * @return string
 */
function larkline_page_url( $path ) {
	$page = get_page_by_path( $path );
	return $page ? get_permalink( $page ) : home_url( '/' );
}

/**
 * Listings, newest first unless menu order is set.
 *
 * @param array $args Extra WP_Query arguments.
 * @return WP_Post[]
 */
function larkline_listings( $args = array() ) {
	if ( ! larkline_has_listings() ) {
		return array();
	}
	return get_posts(
		wp_parse_args(
			$args,
			array(
				'post_type'      => 'listing',
				'posts_per_page' => -1,
				'orderby'        => array(
					'menu_order' => 'ASC',
					'date'       => 'DESC',
				),
			)
		)
	);
}

/**
 * The agents, in menu order.
 *
 * @return WP_Post[]
 */
function larkline_agents() {
	if ( ! larkline_has_agents() ) {
		return array();
	}
	return get_posts(
		array(
			'post_type'      => 'agent',
			'posts_per_page' => -1,
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
		)
	);
}

/**
 * The published neighbourhood guide pages.
 *
 * @return WP_Post[]
 */
function larkline_guides() {
	$parent = get_page_by_path( 'neighbourhoods' );
	if ( ! $parent ) {
		return array();
	}
	return get_pages(
		array(
			'parent'      => $parent->ID,
			'sort_column' => 'menu_order',
			'post_status' => 'publish',
		)
	);
}

/**
 * The agent who covers a neighbourhood guide page.
 *
 * @param int $page_id Guide page ID.
 * @return int Agent ID or 0.
 */
function larkline_guide_agent( $page_id ) {
	$agent = (int) get_post_meta( $page_id, 'guide_agent', true );
	return $agent && 'agent' === get_post_type( $agent ) ? $agent : 0;
}

/**
 * Starting coordinates for a neighbourhood, shown as a small label. Each one is its own
 * Pencilino field (global.coords.{slug}), so these are only the first values.
 *
 * @param string $slug Neighbourhood slug.
 * @return string
 */
function larkline_hood_coords( $slug ) {
	$coords = array(
		'gastown'        => '49.284° N, 123.109° W',
		'yaletown'       => '49.275° N, 123.121° W',
		'west-end'       => '49.285° N, 123.134° W',
		'strathcona'     => '49.277° N, 123.090° W',
		'kitsilano'      => '49.268° N, 123.168° W',
		'mount-pleasant' => '49.263° N, 123.100° W',
		'coal-harbour'   => '49.290° N, 123.122° W',
		'kerrisdale'     => '49.234° N, 123.155° W',
		'fairview'       => '49.264° N, 123.129° W',
		'downtown'       => '49.281° N, 123.117° W',
		'olympic-village' => '49.270° N, 123.110° W',
		'the-drive'      => '49.270° N, 123.070° W',
	);
	return isset( $coords[ $slug ] ) ? $coords[ $slug ] : '49.28° N, 123.12° W';
}

/**
 * The colour class for a neighbourhood. Each neighbourhood with its own colour has a
 * --hood value in the stylesheet; the rest use the brand colour.
 *
 * @param string $slug Neighbourhood slug.
 * @return string
 */
function larkline_hood_class( $slug ) {
	return 'hood-' . sanitize_html_class( $slug );
}

/**
 * The office phone, email and address from Settings > Business details
 * (the larkline_business option). The values below are only used until it is saved.
 *
 * @param string $key phone, email, street, city, postcode or map_url.
 * @return string
 */
function larkline_business( $key ) {
	$defaults = array(
		'phone'    => '604-555-0100',
		'email'    => 'hello@larkline.example',
		'street'   => 'Water Street, Gastown',
		'city'     => 'Vancouver, BC, Canada',
		'postcode' => '',
		'map_url'  => '',
	);
	$values   = wp_parse_args( (array) get_option( 'larkline_business', array() ), $defaults );
	return isset( $values[ $key ] ) ? (string) $values[ $key ] : '';
}

/**
 * Marks business details as managed in Settings > Business details, so Pencilino sends editors there.
 *
 * @param string $fields Comma-separated keys, such as 'phone' or 'street,city,postcode'.
 * @param string $class  Extra class for the wrapper.
 */
function larkline_business_region_open( $fields, $class = '' ) {
	$names = array_map(
		function ( $key ) {
			return 'name:larkline_business[' . trim( $key ) . ']';
		},
		explode( ',', $fields )
	);
	larkline_region_open( 'wordpress', admin_url( 'admin.php?page=larkline-business' ), implode( ',', $names ), __( 'Edit in Business details', 'larkline-estates' ), $class );
}
