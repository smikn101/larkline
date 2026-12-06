/**
 * Larkline: listing fields.
 *
 * The fields on a listing's edit screen: sale, location, the property, photos and
 * where it shows. Registers each field, draws the box first in the main column and
 * saves it. Needs "Larkline: listings, agents and neighbourhoods".
 */

add_action( 'init', 'larkline_listing_fields_register', 6 );
function larkline_listing_fields_register() {
	$fields = array(
		'listing_price'         => array( 'integer', 0, 'absint' ),
		'listing_status'        => array( 'string', 'For sale', 'larkline_listing_fields_status' ),
		'listing_agent'         => array( 'integer', 0, 'larkline_listing_fields_agent' ),
		'listing_cross_streets' => array( 'string', '', 'sanitize_text_field' ),
		'listing_beds'          => array( 'string', '', 'larkline_listing_fields_whole' ),
		'listing_baths'         => array( 'string', '', 'larkline_listing_fields_half' ),
		'listing_sqft'          => array( 'integer', 0, 'absint' ),
		'listing_gallery'       => array( 'string', '', 'larkline_listing_fields_ids' ),
		'listing_featured'      => array( 'boolean', false, 'rest_sanitize_boolean' ),
		'listing_on_home'       => array( 'boolean', false, 'rest_sanitize_boolean' ),
		'listing_lat'           => array( 'number', 0, 'larkline_listing_fields_coord' ),
		'listing_lng'           => array( 'number', 0, 'larkline_listing_fields_coord' ),
	);
	foreach ( $fields as $key => $field ) {
		register_post_meta(
			'listing',
			$key,
			array(
				'type'              => $field[0],
				'default'           => $field[1],
				'single'            => true,
				'sanitize_callback' => $field[2],
				'auth_callback'     => 'larkline_fields_auth',
				'show_in_rest'      => true,
			)
		);
	}
}

function larkline_listing_fields_status( $value ) {
	$value = sanitize_text_field( (string) $value );
	return in_array( $value, array( 'For sale', 'Under contract', 'Sold' ), true ) ? $value : 'For sale';
}

function larkline_listing_fields_agent( $value ) {
	$value = absint( $value );
	return $value && 'agent' === get_post_type( $value ) ? $value : 0;
}

function larkline_listing_fields_coord( $value ) {
	$value = trim( (string) $value );
	return '' === $value || ! is_numeric( $value ) ? 0 : round( (float) $value, 5 );
}

function larkline_listing_fields_whole( $value ) {
	return '' === trim( (string) $value ) ? '' : (string) absint( $value );
}

function larkline_listing_fields_half( $value ) {
	return '' === trim( (string) $value ) ? '' : (string) ( floor( abs( (float) $value ) * 2 ) / 2 );
}

function larkline_listing_fields_ids( $value ) {
	return implode( ',', array_filter( array_map( 'absint', explode( ',', (string) $value ) ) ) );
}

add_action( 'add_meta_boxes', 'larkline_listing_fields_box', 1 );
function larkline_listing_fields_box() {
	add_meta_box( 'larkline_listing_details', 'Listing details', 'larkline_listing_fields_draw', 'listing', 'normal', 'high' );
}

add_filter( 'get_user_option_meta-box-order_listing', 'larkline_listing_fields_first' );
function larkline_listing_fields_first( $order ) {
	return larkline_fields_box_first( $order, 'larkline_listing_details' );
}

function larkline_listing_fields_draw( $post ) {
	larkline_fields_nonce( 'listing' );
	$m      = function ( $key ) use ( $post ) {
		return get_post_meta( $post->ID, $key, true );
	};
	$number = function ( $key, $step, $placeholder = '' ) use ( $m ) {
		$value = $m( $key );
		printf( '<input type="number" min="0" step="%3$s" name="%1$s" id="%1$s" value="%2$s" placeholder="%4$s">', esc_attr( $key ), esc_attr( $value ? $value : '' ), esc_attr( $step ), esc_attr( $placeholder ) );
	};
	$coord  = function ( $key, $placeholder ) use ( $m ) {
		$value = (float) $m( $key );
		printf( '<input type="text" inputmode="decimal" name="%1$s" id="%1$s" value="%2$s" placeholder="%3$s">', esc_attr( $key ), esc_attr( $value ? $value : '' ), esc_attr( $placeholder ) );
	};
	$ids    = array_filter( array_map( 'absint', explode( ',', (string) $m( 'listing_gallery' ) ) ) );
	?>
	<div class="lkf">
		<section class="lkf-section">
			<h3 class="lkf-section-title">Sale</h3>
			<div class="lkf-row" style="--cols:minmax(9rem,13rem) minmax(9rem,12rem) minmax(12rem,18rem)">
				<div class="lkf-field"><?php larkline_fields_label( 'listing_price', 'Price (CAD)', true ); $number( 'listing_price', '1000', '2195000' ); larkline_fields_help( 'Whole dollars, no commas' ); ?></div>
				<div class="lkf-field"><?php larkline_fields_label( 'listing_status', 'Status', true ); larkline_fields_select( 'listing_status', array( 'For sale' => 'For sale', 'Under contract' => 'Under contract', 'Sold' => 'Sold' ), $m( 'listing_status' ) ); ?></div>
				<div class="lkf-field"><?php larkline_fields_label( 'listing_agent', 'Agent', true ); larkline_fields_select( 'listing_agent', larkline_fields_agents(), $m( 'listing_agent' ), 'Choose an agent' ); ?></div>
			</div>
		</section>

		<section class="lkf-section">
			<h3 class="lkf-section-title">Location</h3>
			<div class="lkf-row" style="--cols:minmax(11rem,15rem) minmax(14rem,26rem)">
				<div class="lkf-field"><?php larkline_fields_label( 'listing_neighbourhood', 'Neighbourhood', true ); larkline_fields_select( 'listing_neighbourhood', larkline_fields_terms( 'neighbourhood' ), larkline_fields_term( 'neighbourhood', $post->ID ), 'Choose' ); ?></div>
				<div class="lkf-field"><?php larkline_fields_label( 'listing_cross_streets', 'Cross streets' ); ?><input type="text" name="listing_cross_streets" id="listing_cross_streets" value="<?php echo esc_attr( $m( 'listing_cross_streets' ) ); ?>" placeholder="Water St &amp; Abbott St"><?php larkline_fields_help( 'Never a house number' ); ?></div>
			</div>
			<div class="lkf-row" style="--cols:minmax(9rem,12rem) minmax(9rem,12rem)">
				<div class="lkf-field"><?php larkline_fields_label( 'listing_lat', 'Map pin latitude' ); $coord( 'listing_lat', '49.2840' ); ?></div>
				<div class="lkf-field"><?php larkline_fields_label( 'listing_lng', 'Map pin longitude' ); $coord( 'listing_lng', '-123.1070' ); ?></div>
			</div>
			<p class="lkf-help">Put the pin on the cross streets, never on the house. In Google Maps or OpenStreetMap, right-click the corner to copy its two numbers. Leave both empty to keep it off the map.</p>
		</section>

		<section class="lkf-section">
			<h3 class="lkf-section-title">The property</h3>
			<div class="lkf-row" style="--cols:minmax(10rem,14rem) minmax(6rem,8rem) minmax(6rem,8rem) minmax(8rem,10rem)">
				<div class="lkf-field"><?php larkline_fields_label( 'listing_home_type', 'Property type' ); larkline_fields_select( 'listing_home_type', larkline_fields_terms( 'home_type' ), larkline_fields_term( 'home_type', $post->ID ), 'Choose' ); ?></div>
				<div class="lkf-field"><?php larkline_fields_label( 'listing_beds', 'Bedrooms' ); $number( 'listing_beds', '1' ); ?></div>
				<div class="lkf-field"><?php larkline_fields_label( 'listing_baths', 'Bathrooms' ); $number( 'listing_baths', '0.5' ); ?></div>
				<div class="lkf-field"><?php larkline_fields_label( 'listing_sqft', 'Size (sq ft)' ); $number( 'listing_sqft', '1' ); ?></div>
			</div>
		</section>

		<section class="lkf-section">
			<h3 class="lkf-section-title">Photos</h3>
			<div class="lkf-field lkf-block" data-lkf-gallery>
				<span class="lkf-label" id="listing_gallery_label">More photos</span>
				<p class="lkf-help">The featured image is the main photo. Up to four more show next to it, in this order. Drag to reorder.</p>
				<ul class="lkf-gallery" aria-labelledby="listing_gallery_label"<?php echo $ids ? '' : ' hidden'; ?>><?php
				foreach ( $ids as $id ) {
					$src = wp_get_attachment_image_url( $id, 'thumbnail' );
					if ( ! $src ) {
						continue;
					}
					printf(
						'<li class="lkf-gallery-item" data-id="%1$d"><img src="%2$s" alt="%3$s"><button type="button" class="lkf-icon-button" data-lkf-remove aria-label="Remove photo"><span class="dashicons dashicons-no-alt" aria-hidden="true"></span></button></li>',
						(int) $id,
						esc_url( $src ),
						esc_attr( get_post_meta( $id, '_wp_attachment_image_alt', true ) )
					);
				}
				?></ul>
				<p class="lkf-empty"<?php echo $ids ? ' hidden' : ''; ?>>No extra photos yet.</p>
				<input type="hidden" name="listing_gallery" id="listing_gallery" value="<?php echo esc_attr( implode( ',', $ids ) ); ?>">
				<div class="lkf-actions"><button type="button" class="button" data-lkf-choose>Choose photos</button></div>
			</div>
		</section>

		<section class="lkf-section">
			<h3 class="lkf-section-title">Where it shows</h3>
			<div class="lkf-checks">
				<?php
				larkline_fields_checkbox( 'listing_featured', 'Featured (large card)', $m( 'listing_featured' ) );
				larkline_fields_checkbox( 'listing_on_home', 'Show on the homepage', $m( 'listing_on_home' ) );
				?>
			</div>
		</section>
	</div>
	<?php
}

add_action( 'save_post_listing', 'larkline_listing_fields_save' );
function larkline_listing_fields_save( $post_id ) {
	if ( ! function_exists( 'larkline_fields_can_save' ) || ! larkline_fields_can_save( $post_id, 'listing' ) ) {
		return;
	}
	larkline_fields_save_meta( $post_id, array( 'listing_price', 'listing_status', 'listing_agent', 'listing_cross_streets', 'listing_beds', 'listing_baths', 'listing_sqft', 'listing_gallery', 'listing_featured', 'listing_on_home', 'listing_lat', 'listing_lng' ) );
	larkline_fields_save_terms( $post_id, 'listing_neighbourhood', 'neighbourhood' );
	larkline_fields_save_terms( $post_id, 'listing_home_type', 'home_type' );
}
