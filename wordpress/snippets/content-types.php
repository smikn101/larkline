/**
 * Larkline: listings, agents and neighbourhoods.
 *
 * Post types, taxonomies, fields with their meta boxes, and the Agent role,
 * so each agent can edit only their own listings. Independent of the theme.
 */

add_action( 'init', 'larkline_site_register_content', 5 );
function larkline_site_register_content() {
	register_post_type(
		'listing',
		array(
			'labels'          => array(
				'name'          => 'Listings',
				'singular_name' => 'Listing',
				'add_new_item'  => 'Add listing',
				'edit_item'     => 'Edit listing',
				'all_items'     => 'All listings',
				'menu_name'     => 'Listings',
			),
			'public'          => true,
			'has_archive'     => false,
			'menu_icon'       => 'dashicons-admin-home',
			'menu_position'   => 5,
			'rewrite'         => array( 'slug' => 'properties', 'with_front' => false ),
			'supports'        => array( 'title', 'editor', 'excerpt', 'thumbnail', 'author', 'page-attributes', 'custom-fields' ),
			'show_in_rest'    => true,
			'capability_type' => array( 'listing', 'listings' ),
			'map_meta_cap'    => true,
		)
	);

	register_post_type(
		'agent',
		array(
			'labels'        => array(
				'name'          => 'Agents',
				'singular_name' => 'Agent',
				'add_new_item'  => 'Add agent',
				'edit_item'     => 'Edit agent',
				'all_items'     => 'All agents',
			),
			'public'        => true,
			'has_archive'   => false,
			'menu_icon'     => 'dashicons-groups',
			'menu_position' => 6,
			'rewrite'       => array( 'slug' => 'team', 'with_front' => false ),
			'supports'      => array( 'title', 'thumbnail', 'page-attributes', 'custom-fields' ),
			'show_in_rest'  => true,
		)
	);

	register_taxonomy(
		'neighbourhood',
		array( 'listing', 'agent', 'post' ),
		array(
			'labels'            => array(
				'name'          => 'Neighbourhoods',
				'singular_name' => 'Neighbourhood',
			),
			'public'            => true,
			'hierarchical'      => false,
			'show_admin_column' => true,
			'show_in_rest'      => false,
			'meta_box_cb'       => false,
			'rewrite'           => false,
			'query_var'         => false,
			'capabilities'      => array(
				'manage_terms' => 'manage_categories',
				'edit_terms'   => 'manage_categories',
				'delete_terms' => 'manage_categories',
				'assign_terms' => 'edit_posts',
			),
		)
	);

	register_taxonomy(
		'home_type',
		array( 'listing' ),
		array(
			'labels'            => array(
				'name'          => 'Home types',
				'singular_name' => 'Home type',
			),
			'public'            => true,
			'hierarchical'      => false,
			'show_admin_column' => true,
			'show_in_rest'      => false,
			'meta_box_cb'       => false,
			'rewrite'           => false,
			'query_var'         => false,
		)
	);

	$listing_meta = array(
		'listing_price'         => 'integer',
		'listing_status'        => 'string',
		'listing_beds'          => 'string',
		'listing_baths'         => 'string',
		'listing_sqft'          => 'integer',
		'listing_cross_streets' => 'string',
		'listing_agent'         => 'integer',
		'listing_featured'      => 'boolean',
		'listing_on_home'       => 'boolean',
		'listing_gallery'       => 'string',
	);
	foreach ( $listing_meta as $key => $type ) {
		register_post_meta(
			'listing',
			$key,
			array(
				'type'          => $type,
				'single'        => true,
				'show_in_rest'  => true,
				'auth_callback' => function ( $allowed, $meta_key, $post_id ) {
					return current_user_can( 'edit_post', $post_id );
				},
			)
		);
	}

	foreach ( array( 'agent_role', 'agent_phone', 'agent_whatsapp', 'agent_email', 'agent_line' ) as $key ) {
		register_post_meta(
			'agent',
			$key,
			array(
				'type'          => 'string',
				'single'        => true,
				'show_in_rest'  => true,
				'auth_callback' => function ( $allowed, $meta_key, $post_id ) {
					return current_user_can( 'edit_post', $post_id );
				},
			)
		);
	}

	register_post_meta(
		'page',
		'guide_agent',
		array(
			'type'          => 'integer',
			'single'        => true,
			'show_in_rest'  => true,
			'auth_callback' => function ( $allowed, $meta_key, $post_id ) {
				return current_user_can( 'edit_post', $post_id );
			},
		)
	);

	add_post_type_support( 'page', 'excerpt' );
}

/* The statuses a listing can have. */
function larkline_site_statuses() {
	return array( 'For sale', 'Under contract', 'Sold' );
}

/* Roles: admins and editors manage every listing; an Agent manages only their own. */
add_action( 'init', 'larkline_site_roles', 20 );
function larkline_site_roles() {
	if ( '2' === get_option( 'larkline_site_roles_version' ) ) {
		return;
	}
	$all = array( 'edit_listings', 'edit_others_listings', 'edit_published_listings', 'edit_private_listings', 'publish_listings', 'read_private_listings', 'delete_listings', 'delete_others_listings', 'delete_published_listings', 'delete_private_listings' );
	foreach ( array( 'administrator', 'editor' ) as $role_name ) {
		$role = get_role( $role_name );
		if ( $role ) {
			foreach ( $all as $cap ) {
				$role->add_cap( $cap );
			}
		}
	}
	remove_role( 'larkline_agent' );
	add_role(
		'larkline_agent',
		'Agent',
		array(
			'read'                      => true,
			'upload_files'              => true,
			'edit_listings'             => true,
			'edit_published_listings'   => true,
			'publish_listings'          => true,
			'delete_listings'           => true,
			'delete_published_listings' => true,
		)
	);
	update_option( 'larkline_site_roles_version', '2' );
}

/* Meta boxes. Each input's name matches its field, so Pencilino can point straight at it. */
add_action( 'add_meta_boxes', 'larkline_site_meta_boxes', 10, 2 );
function larkline_site_meta_boxes( $post_type, $post ) {
	if ( 'listing' === $post_type ) {
		add_meta_box( 'larkline_listing_details', 'Listing details', 'larkline_site_listing_box', 'listing', 'normal', 'high' );
	}
	if ( 'agent' === $post_type ) {
		add_meta_box( 'larkline_agent_details', 'Agent details', 'larkline_site_agent_box', 'agent', 'normal', 'high' );
	}
	if ( 'post' === $post_type ) {
		add_meta_box( 'larkline_post_hoods', 'Neighbourhoods in this article', 'larkline_site_post_box', 'post', 'side' );
	}
	if ( 'page' === $post_type && $post && 'page-templates/template-neighbourhood.php' === get_page_template_slug( $post ) ) {
		add_meta_box( 'larkline_guide_details', 'Neighbourhood guide', 'larkline_site_guide_box', 'page', 'side' );
	}
}

function larkline_site_term_choice( $taxonomy, $post_id ) {
	$terms = get_the_terms( $post_id, $taxonomy );
	return $terms && ! is_wp_error( $terms ) ? $terms[0]->term_id : 0;
}

function larkline_site_select( $name, $options, $current, $empty = '' ) {
	printf( '<select name="%1$s" id="%1$s" style="width:100%%">', esc_attr( $name ) );
	if ( $empty ) {
		printf( '<option value="">%s</option>', esc_html( $empty ) );
	}
	foreach ( $options as $value => $label ) {
		printf( '<option value="%s"%s>%s</option>', esc_attr( $value ), selected( (string) $current, (string) $value, false ), esc_html( $label ) );
	}
	echo '</select>';
}

function larkline_site_listing_box( $post ) {
	wp_nonce_field( 'larkline_site_save', 'larkline_site_nonce' );
	$m      = function ( $key ) use ( $post ) {
		return get_post_meta( $post->ID, $key, true );
	};
	$hoods  = wp_list_pluck( get_terms( array( 'taxonomy' => 'neighbourhood', 'hide_empty' => false ) ), 'name', 'term_id' );
	$types  = wp_list_pluck( get_terms( array( 'taxonomy' => 'home_type', 'hide_empty' => false ) ), 'name', 'term_id' );
	$agents = wp_list_pluck( get_posts( array( 'post_type' => 'agent', 'posts_per_page' => -1, 'orderby' => 'menu_order', 'order' => 'ASC' ) ), 'post_title', 'ID' );
	$row    = '<p><label for="%1$s"><strong>%2$s</strong></label><br>';
	echo '<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(14rem,1fr));gap:0 1.5rem">';
	printf( $row, 'listing_price', 'Price (CAD, whole dollars)' );
	printf( '<input type="number" min="0" step="1000" name="listing_price" id="listing_price" value="%s" style="width:100%%"></p>', esc_attr( $m( 'listing_price' ) ) );
	printf( $row, 'listing_status', 'Status' );
	larkline_site_select( 'listing_status', array_combine( larkline_site_statuses(), larkline_site_statuses() ), $m( 'listing_status' ) );
	echo '</p>';
	printf( $row, 'listing_neighbourhood', 'Neighbourhood' );
	larkline_site_select( 'listing_neighbourhood', $hoods, larkline_site_term_choice( 'neighbourhood', $post->ID ), 'Choose' );
	echo '</p>';
	printf( $row, 'listing_cross_streets', 'Cross streets (no house number)' );
	printf( '<input type="text" name="listing_cross_streets" id="listing_cross_streets" value="%s" style="width:100%%"></p>', esc_attr( $m( 'listing_cross_streets' ) ) );
	printf( $row, 'listing_home_type', 'Home type' );
	larkline_site_select( 'listing_home_type', $types, larkline_site_term_choice( 'home_type', $post->ID ), 'Choose' );
	echo '</p>';
	printf( $row, 'listing_agent', 'Agent' );
	larkline_site_select( 'listing_agent', $agents, $m( 'listing_agent' ), 'Choose' );
	echo '</p>';
	foreach ( array( 'listing_beds' => 'Bedrooms', 'listing_baths' => 'Bathrooms', 'listing_sqft' => 'Size (sq ft)' ) as $key => $label ) {
		printf( $row, $key, $label );
		printf( '<input type="number" min="0" step="%3$s" name="%1$s" id="%1$s" value="%2$s" style="width:100%%"></p>', esc_attr( $key ), esc_attr( $m( $key ) ), 'listing_baths' === $key ? '0.5' : '1' );
	}
	echo '</div>';
	printf( '<p><label><input type="checkbox" name="listing_featured" value="1"%s> <strong>Featured home</strong> (shown as a large card)</label></p>', checked( $m( 'listing_featured' ), true, false ) );
	printf( '<p><label><input type="checkbox" name="listing_on_home" value="1"%s> <strong>Show on the homepage</strong></label></p>', checked( $m( 'listing_on_home' ), true, false ) );
	printf( '<p><label for="listing_gallery"><strong>More photos</strong></label><br><input type="text" name="listing_gallery" id="listing_gallery" value="%s" style="width:70%%" placeholder="Image IDs, separated by commas"> <button type="button" class="button" id="larkline-gallery-pick">Choose photos</button></p>', esc_attr( $m( 'listing_gallery' ) ) );
	echo '<p class="description">The featured image is the main photo. Up to four more photos show next to it.</p>';
}

function larkline_site_agent_box( $post ) {
	wp_nonce_field( 'larkline_site_save', 'larkline_site_nonce' );
	$fields = array(
		'agent_role'     => 'Job title',
		'agent_phone'    => 'Phone',
		'agent_whatsapp' => 'WhatsApp number',
		'agent_email'    => 'Email',
	);
	echo '<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(14rem,1fr));gap:0 1.5rem">';
	foreach ( $fields as $key => $label ) {
		printf( '<p><label for="%1$s"><strong>%2$s</strong></label><br><input type="%4$s" name="%1$s" id="%1$s" value="%3$s" style="width:100%%"></p>', esc_attr( $key ), esc_html( $label ), esc_attr( get_post_meta( $post->ID, $key, true ) ), 'agent_email' === $key ? 'email' : 'text' );
	}
	echo '</div>';
	printf( '<p><label for="agent_line"><strong>Personal line</strong> (one or two sentences, in their own words)</label><br><textarea name="agent_line" id="agent_line" rows="3" style="width:100%%">%s</textarea></p>', esc_textarea( get_post_meta( $post->ID, 'agent_line', true ) ) );
	echo '<p><strong>Neighbourhoods</strong></p><p>';
	$current = wp_list_pluck( (array) get_the_terms( $post->ID, 'neighbourhood' ), 'term_id' );
	foreach ( get_terms( array( 'taxonomy' => 'neighbourhood', 'hide_empty' => false ) ) as $term ) {
		printf( '<label style="display:inline-block;margin:0 1rem .5rem 0"><input type="checkbox" name="agent_neighbourhoods[]" value="%d"%s> %s</label>', (int) $term->term_id, checked( in_array( $term->term_id, $current, true ), true, false ), esc_html( $term->name ) );
	}
	echo '</p><p class="description">The portrait is the featured image.</p>';
}

function larkline_site_post_box( $post ) {
	wp_nonce_field( 'larkline_site_save', 'larkline_site_nonce' );
	$current = wp_list_pluck( (array) get_the_terms( $post->ID, 'neighbourhood' ), 'term_id' );
	echo '<p class="description">The agents for these neighbourhoods are shown under the article.</p>';
	foreach ( get_terms( array( 'taxonomy' => 'neighbourhood', 'hide_empty' => false ) ) as $term ) {
		printf( '<label style="display:block"><input type="checkbox" name="post_neighbourhoods[]" value="%d"%s> %s</label>', (int) $term->term_id, checked( in_array( $term->term_id, $current, true ), true, false ), esc_html( $term->name ) );
	}
}

function larkline_site_guide_box( $post ) {
	wp_nonce_field( 'larkline_site_save', 'larkline_site_nonce' );
	$agents = wp_list_pluck( get_posts( array( 'post_type' => 'agent', 'posts_per_page' => -1, 'orderby' => 'menu_order', 'order' => 'ASC' ) ), 'post_title', 'ID' );
	echo '<p><label for="guide_agent"><strong>Agent for this neighbourhood</strong></label><br>';
	larkline_site_select( 'guide_agent', $agents, get_post_meta( $post->ID, 'guide_agent', true ), 'Choose' );
	echo '</p><p class="description">The page slug matches the neighbourhood, so its homes appear on the guide. The featured image is the hero photo and the tile on the homepage. The excerpt is the short line on the tile.</p>';
}

add_action( 'save_post', 'larkline_site_save', 10, 2 );
function larkline_site_save( $post_id, $post ) {
	if ( ! isset( $_POST['larkline_site_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['larkline_site_nonce'] ) ), 'larkline_site_save' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$in = function ( $key ) {
		return isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : null; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- Sanitised per field below.
	};

	if ( 'listing' === $post->post_type ) {
		update_post_meta( $post_id, 'listing_price', absint( $in( 'listing_price' ) ) );
		$status = sanitize_text_field( (string) $in( 'listing_status' ) );
		update_post_meta( $post_id, 'listing_status', in_array( $status, larkline_site_statuses(), true ) ? $status : 'For sale' );
		update_post_meta( $post_id, 'listing_cross_streets', sanitize_text_field( (string) $in( 'listing_cross_streets' ) ) );
		update_post_meta( $post_id, 'listing_beds', (string) absint( $in( 'listing_beds' ) ) );
		update_post_meta( $post_id, 'listing_baths', (string) ( floor( (float) $in( 'listing_baths' ) * 2 ) / 2 ) );
		update_post_meta( $post_id, 'listing_sqft', absint( $in( 'listing_sqft' ) ) );
		$agent = absint( $in( 'listing_agent' ) );
		update_post_meta( $post_id, 'listing_agent', 'agent' === get_post_type( $agent ) ? $agent : 0 );
		update_post_meta( $post_id, 'listing_featured', (bool) $in( 'listing_featured' ) );
		update_post_meta( $post_id, 'listing_on_home', (bool) $in( 'listing_on_home' ) );
		update_post_meta( $post_id, 'listing_gallery', implode( ',', array_filter( array_map( 'absint', explode( ',', (string) $in( 'listing_gallery' ) ) ) ) ) );
		wp_set_object_terms( $post_id, absint( $in( 'listing_neighbourhood' ) ) ? array( absint( $in( 'listing_neighbourhood' ) ) ) : array(), 'neighbourhood' );
		wp_set_object_terms( $post_id, absint( $in( 'listing_home_type' ) ) ? array( absint( $in( 'listing_home_type' ) ) ) : array(), 'home_type' );
	}

	if ( 'agent' === $post->post_type ) {
		foreach ( array( 'agent_role', 'agent_phone', 'agent_whatsapp' ) as $key ) {
			update_post_meta( $post_id, $key, sanitize_text_field( (string) $in( $key ) ) );
		}
		update_post_meta( $post_id, 'agent_email', sanitize_email( (string) $in( 'agent_email' ) ) );
		update_post_meta( $post_id, 'agent_line', sanitize_textarea_field( (string) $in( 'agent_line' ) ) );
		wp_set_object_terms( $post_id, array_map( 'absint', (array) $in( 'agent_neighbourhoods' ) ), 'neighbourhood' );
	}

	if ( 'post' === $post->post_type ) {
		wp_set_object_terms( $post_id, array_map( 'absint', (array) $in( 'post_neighbourhoods' ) ), 'neighbourhood' );
	}

	if ( 'page' === $post->post_type && null !== $in( 'guide_agent' ) ) {
		$agent = absint( $in( 'guide_agent' ) );
		update_post_meta( $post_id, 'guide_agent', 'agent' === get_post_type( $agent ) ? $agent : 0 );
	}
}

/* The photo picker for the listing gallery. */
add_action( 'admin_enqueue_scripts', 'larkline_site_gallery_picker' );
function larkline_site_gallery_picker( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) || 'listing' !== get_post_type() ) {
		return;
	}
	wp_enqueue_media();
	wp_add_inline_script(
		'media-editor',
		"jQuery(function($){var f;$(document).on('click','#larkline-gallery-pick',function(e){e.preventDefault();if(!f){f=wp.media({title:'Listing photos',multiple:true,library:{type:'image'}});f.on('select',function(){var ids=f.state().get('selection').map(function(a){return a.id;});$('#listing_gallery').val(ids.join(','));});}f.open();});});"
	);
}

/* Agents see only their own listings in the admin list. */
add_action( 'pre_get_posts', 'larkline_site_own_listings' );
function larkline_site_own_listings( $query ) {
	if ( is_admin() && $query->is_main_query() && 'listing' === $query->get( 'post_type' ) && ! current_user_can( 'edit_others_listings' ) ) {
		$query->set( 'author', get_current_user_id() );
	}
}
