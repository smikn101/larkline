/**
 * Larkline: valuation requests.
 *
 * Sends each new valuation request to the agent who covers the chosen
 * neighbourhood, and adds a "Followed up" status to Fluent Forms entries so
 * the office can see which requests still need a call. Independent of the theme.
 */

/* The valuation form is the Fluent Forms form whose ID is saved in this option. */
function larkline_site_valuation_form_id() {
	return (int) get_option( 'larkline_valuation_form' );
}

/* A "Followed up" status next to Unread, Read and Favorites. */
add_filter( 'fluentform/entry_statuses_core', 'larkline_site_followed_up_status', 10, 2 );
function larkline_site_followed_up_status( $statuses, $form_id = false ) {
	$statuses['followed_up'] = 'Followed up';
	return $statuses;
}

/* Email the agent for the neighbourhood as soon as a request comes in. */
add_action( 'fluentform/submission_inserted', 'larkline_site_route_valuation', 20, 3 );
function larkline_site_route_valuation( $entry_id, $form_data, $form ) {
	if ( ! $form || (int) $form->id !== larkline_site_valuation_form_id() || ! post_type_exists( 'agent' ) ) {
		return;
	}

	$hood_name = isset( $form_data['neighbourhood'] ) ? sanitize_text_field( $form_data['neighbourhood'] ) : '';
	$term      = $hood_name ? get_term_by( 'name', $hood_name, 'neighbourhood' ) : false;
	$agents    = $term ? get_posts(
		array(
			'post_type'      => 'agent',
			'posts_per_page' => 5,
			'tax_query'      => array(
				array(
					'taxonomy' => 'neighbourhood',
					'terms'    => $term->term_id,
				),
			),
		)
	) : array();

	$to = array();
	foreach ( $agents as $agent ) {
		$email = sanitize_email( get_post_meta( $agent->ID, 'agent_email', true ) );
		if ( $email ) {
			$to[] = $email;
		}
	}
	if ( ! $to ) {
		$to[] = get_option( 'admin_email' );
	}

	$labels = array(
		'neighbourhood'  => 'Neighbourhood',
		'property_type'  => 'Property type',
		'cross_streets'  => 'Cross streets',
		'bedrooms'       => 'Bedrooms',
		'bathrooms'      => 'Bathrooms',
		'size_sqft'      => 'Size (sq ft)',
		'timing'         => 'Thinking of selling',
		'full_name'      => 'Name',
		'phone'          => 'Phone',
		'email'          => 'Email',
		'contact_method' => 'Best way to reach them',
	);
	$lines = array();
	foreach ( $labels as $key => $label ) {
		if ( isset( $form_data[ $key ] ) && '' !== $form_data[ $key ] ) {
			$lines[] = $label . ': ' . sanitize_text_field( is_array( $form_data[ $key ] ) ? implode( ', ', $form_data[ $key ] ) : $form_data[ $key ] );
		}
	}
	$lines[] = '';
	$lines[] = 'Open the request and mark it Followed up once you have called:';
	$lines[] = admin_url( 'admin.php?page=fluent_forms&route=entries&form_id=' . (int) $form->id . '#/entries/' . (int) $entry_id );

	wp_mail(
		$to,
		sprintf( 'New valuation request: %s', $hood_name ? $hood_name : 'neighbourhood not chosen' ),
		implode( "\n", $lines )
	);
}
