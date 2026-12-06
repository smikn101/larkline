<?php
/**
 * The Properties page: filters, results and map.
 *
 * The page renders on the server from the address (so filtered links can be shared
 * and work without JavaScript), and assets/js/properties.js asks the endpoint below
 * for new results as visitors change the filters.
 *
 * Address keys: area, type, status (comma-separated slugs), min, max, beds, baths,
 * agent (slug), sort (featured, low, high, beds), view (grid, map). The older
 * n= key from earlier links still works as area.
 *
 * @package Larkline_Estates
 */

defined( 'ABSPATH' ) || exit;

/**
 * The statuses a listing can have, by slug.
 *
 * @return array
 */
function larkline_properties_statuses() {
	return array(
		'for-sale'       => 'For sale',
		'under-contract' => 'Under contract',
		'sold'           => 'Sold',
	);
}

/**
 * Every published listing, as template data, in menu order.
 *
 * @return array[]
 */
function larkline_properties_all() {
	static $all = null;
	if ( null === $all ) {
		$all = array_map(
			function ( $post ) {
				return larkline_listing( $post->ID );
			},
			larkline_listings()
		);
	}
	return $all;
}

/**
 * The price range of the slider: the listings' lowest and highest prices,
 * rounded out to the nearest 50,000.
 *
 * @return int[] min, max.
 */
function larkline_properties_price_bounds() {
	$prices = array_filter( wp_list_pluck( larkline_properties_all(), 'price' ) );
	if ( ! $prices ) {
		return array( 0, 1000000 );
	}
	$min = (int) ( floor( min( $prices ) / 50000 ) * 50000 );
	$max = (int) ( ceil( max( $prices ) / 50000 ) * 50000 );
	return array( $min, max( $max, $min + 50000 ) );
}

/**
 * Read the filters from the address or an endpoint request.
 *
 * @param array $src Raw values, such as $_GET.
 * @return array
 */
function larkline_properties_filters( $src ) {
	$list = function ( $key ) use ( $src ) {
		if ( ! isset( $src[ $key ] ) ) {
			return array();
		}
		$raw = is_array( $src[ $key ] ) ? $src[ $key ] : explode( ',', (string) $src[ $key ] );
		return array_values( array_unique( array_filter( array_map( 'sanitize_title', array_map( 'wp_unslash', $raw ) ) ) ) );
	};
	list( $lo, $hi ) = larkline_properties_price_bounds();

	$f = array(
		'area'   => $list( 'area' ),
		'type'   => $list( 'type' ),
		'status' => array_values( array_intersect( $list( 'status' ), array_keys( larkline_properties_statuses() ) ) ),
		'min'    => isset( $src['min'] ) ? max( $lo, min( $hi, absint( $src['min'] ) ) ) : $lo,
		'max'    => isset( $src['max'] ) ? max( $lo, min( $hi, absint( $src['max'] ) ) ) : $hi,
		'beds'   => isset( $src['beds'] ) ? min( 5, absint( $src['beds'] ) ) : 0,
		'baths'  => isset( $src['baths'] ) ? min( 5, absint( $src['baths'] ) ) : 0,
		'agent'  => isset( $src['agent'] ) ? sanitize_title( wp_unslash( $src['agent'] ) ) : '',
		'sort'   => isset( $src['sort'] ) && in_array( $src['sort'], array( 'featured', 'low', 'high', 'beds' ), true ) ? $src['sort'] : 'featured',
		'view'   => isset( $src['view'] ) && 'map' === $src['view'] ? 'map' : 'grid',
	);
	if ( ! $f['area'] && isset( $src['n'] ) ) {
		$f['area'] = $list( 'n' );
	}
	if ( $f['min'] > $f['max'] ) {
		list( $f['min'], $f['max'] ) = array( $f['max'], $f['min'] );
	}
	return $f;
}

/**
 * The listings that match the filters, sorted.
 *
 * @param array $f Filters from larkline_properties_filters().
 * @return array[]
 */
function larkline_properties_results( $f ) {
	list( , $hi ) = larkline_properties_price_bounds();
	$out          = array();
	foreach ( larkline_properties_all() as $i => $l ) {
		$agent = $l['agent'] ? get_post_field( 'post_name', $l['agent'] ) : '';
		if ( $f['area'] && ! ( $l['hood'] && in_array( $l['hood']->slug, $f['area'], true ) ) ) {
			continue;
		}
		if ( $f['type'] && ! ( $l['type'] && in_array( $l['type']->slug, $f['type'], true ) ) ) {
			continue;
		}
		if ( $f['status'] && ! in_array( sanitize_title( $l['status'] ), $f['status'], true ) ) {
			continue;
		}
		if ( $l['price'] < $f['min'] || ( $f['max'] < $hi && $l['price'] > $f['max'] ) ) {
			continue;
		}
		if ( (float) $l['beds'] < $f['beds'] || (float) $l['baths'] < $f['baths'] ) {
			continue;
		}
		if ( $f['agent'] && $agent !== $f['agent'] ) {
			continue;
		}
		$l['order'] = $i;
		$out[]      = $l;
	}
	usort(
		$out,
		function ( $a, $b ) use ( $f ) {
			switch ( $f['sort'] ) {
				case 'low':
					return $a['price'] <=> $b['price'];
				case 'high':
					return $b['price'] <=> $a['price'];
				case 'beds':
					return array( (float) $b['beds'], $a['order'] ) <=> array( (float) $a['beds'], $b['order'] );
				default:
					return array( (int) $b['featured'], $a['order'] ) <=> array( (int) $a['featured'], $b['order'] );
			}
		}
	);
	return $out;
}

/**
 * The cards for a set of results, the same cards as on the homepage.
 *
 * @param array[] $results Listings.
 * @return string
 */
function larkline_properties_cards( $results ) {
	ob_start();
	foreach ( larkline_properties_layout( $results ) as $l ) {
		get_template_part(
			'template-parts/components/listing-card',
			null,
			array(
				'id'      => $l['id'],
				'variant' => $l['wide'] ? 'feature' : 'regular',
			)
		);
	}
	return ob_get_clean();
}

/**
 * Arrange results in the homepage rhythm: a regular card then a wide featured
 * card, a full row of regular cards, a featured card then a regular one, another
 * full row, and again. Regular cards keep their sorted order; featured cards take
 * the next wide spot. Without featured cards, every row is three regular cards.
 *
 * @param array[] $results Sorted listings.
 * @return array[] The listings in grid order, each with a 'wide' flag.
 */
function larkline_properties_layout( $results ) {
	$wide    = array_values( array_filter( $results, function ( $l ) { return $l['featured']; } ) );
	$regular = array_values( array_filter( $results, function ( $l ) { return ! $l['featured']; } ) );
	$out     = array();
	$row     = 0;
	$take    = function ( &$list, $flag ) use ( &$out ) {
		$l         = array_shift( $list );
		$l['wide'] = $flag;
		$out[]     = $l;
	};
	while ( $wide || $regular ) {
		$feature_row = 0 === $row % 2 && $wide;
		if ( $feature_row ) {
			$left = 0 === $row % 4;
			if ( $left && $regular ) {
				$take( $regular, false );
			}
			$take( $wide, true );
			if ( ! $left && $regular ) {
				$take( $regular, false );
			}
		} else {
			for ( $i = 0; $i < 3 && ( $regular || $wide ); $i++ ) {
				$regular ? $take( $regular, false ) : $take( $wide, false );
			}
		}
		$row++;
	}
	return $out;
}

/**
 * Map pins for a set of results. Listings without a map position are left off.
 *
 * @param array[] $results Listings.
 * @return array[]
 */
function larkline_properties_pins( $results ) {
	$pins = array();
	foreach ( $results as $l ) {
		$lat = (float) get_post_meta( $l['id'], 'listing_lat', true );
		$lng = (float) get_post_meta( $l['id'], 'listing_lng', true );
		if ( ! $lat || ! $lng ) {
			continue;
		}
		$pins[] = array(
			'id'     => $l['id'],
			'lat'    => $lat,
			'lng'    => $lng,
			'title'  => $l['title'],
			'url'    => $l['url'],
			'cross'  => $l['cross'],
			'price'  => $l['price'],
			'label'  => larkline_price( $l['price'] ),
			'status' => $l['status'],
			'badge'  => larkline_status_class( $l['status'] ),
			'hood'   => $l['hood'] ? larkline_hood_class( $l['hood']->slug ) : '',
			'img'    => (string) get_the_post_thumbnail_url( $l['id'], 'medium' ),
		);
	}
	return $pins;
}

/* The endpoint the filters call: /wp-json/larkline/v1/properties */
add_action( 'rest_api_init', 'larkline_properties_route' );
function larkline_properties_route() {
	register_rest_route(
		'larkline/v1',
		'/properties',
		array(
			'methods'             => 'GET',
			'permission_callback' => '__return_true',
			'callback'            => function ( WP_REST_Request $request ) {
				$f       = larkline_properties_filters( $request->get_query_params() );
				$results = larkline_properties_results( $f );
				$res     = new WP_REST_Response(
					array(
						'count' => count( $results ),
						'html'  => larkline_properties_cards( $results ),
						'pins'  => larkline_properties_pins( $results ),
					)
				);
				$res->header( 'Cache-Control', 'no-store' );
				return $res;
			},
		)
	);
}

/**
 * Whether the current view is the Properties page or one of its archives.
 *
 * @return bool
 */
function larkline_is_properties_view() {
	return is_page_template( 'page-templates/template-homes.php' ) || is_tax( array( 'neighbourhood', 'home_type' ) );
}

/* The script and its settings, only on the Properties views. */
add_action( 'wp_enqueue_scripts', 'larkline_properties_assets', 20 );
function larkline_properties_assets() {
	if ( ! larkline_is_properties_view() ) {
		return;
	}
	$dir = get_template_directory();
	wp_enqueue_script( 'larkline-properties', get_template_directory_uri() . '/assets/js/properties.js', array(), (string) filemtime( $dir . '/assets/js/properties.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	list( $lo, $hi ) = larkline_properties_price_bounds();
	wp_localize_script(
		'larkline-properties',
		'larklineProperties',
		array(
			'endpoint' => esc_url_raw( rest_url( 'larkline/v1/properties' ) ),
			'nonce'    => is_user_logged_in() ? wp_create_nonce( 'wp_rest' ) : '',
			'base'     => esc_url_raw( larkline_page_url( 'properties' ) ),
			'min'      => $lo,
			'max'      => $hi,
		)
	);
}
